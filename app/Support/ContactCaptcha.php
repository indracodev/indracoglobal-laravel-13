<?php

namespace App\Support;

use Illuminate\Http\Request;

class ContactCaptcha
{
    public const string SESSION_ANSWER_KEY = 'contact_captcha.answer';

    public const string SESSION_QUESTION_KEY = 'contact_captcha.question';

    public const string SESSION_VERIFIED_KEY = 'contact_captcha.verified';

    public const string SESSION_EXPIRES_KEY = 'contact_captcha.expires_at';

    private const int TTL_SECONDS = 1800;

    /**
     * Retrieve current active challenge or generate a new one for the session.
     *
     * @return array{question: string, svg: string, verified: bool}
     */
    public static function current(Request $request): array
    {
        $session = $request->session();
        $expiresAt = (int) $session->get(self::SESSION_EXPIRES_KEY, 0);
        $question = $session->get(self::SESSION_QUESTION_KEY);
        $answer = $session->get(self::SESSION_ANSWER_KEY);

        if (
            ! is_string($question)
            || ! is_string($answer)
            || $question === ''
            || $answer === ''
            || $expiresAt <= now()->timestamp
        ) {
            return self::refresh($request);
        }

        return [
            'question' => $question,
            'svg' => self::renderSvg($question),
            'verified' => (bool) $session->get(self::SESSION_VERIFIED_KEY, false),
        ];
    }

    /**
     * Generate a brand-new math challenge and store only the expected answer in session.
     *
     * @return array{question: string, svg: string, verified: bool}
     */
    public static function refresh(Request $request): array
    {
        $useSubtraction = random_int(0, 1) === 1;

        if ($useSubtraction) {
            $a = random_int(8, 25);
            $b = random_int(2, $a - 1);
            $question = "{$a} − {$b} = ?";
            $answer = (string) ($a - $b);
        } else {
            $a = random_int(3, 19);
            $b = random_int(2, 15);
            $question = "{$a} + {$b} = ?";
            $answer = (string) ($a + $b);
        }

        $request->session()->put([
            self::SESSION_QUESTION_KEY => $question,
            self::SESSION_ANSWER_KEY => $answer,
            self::SESSION_VERIFIED_KEY => false,
            self::SESSION_EXPIRES_KEY => now()->timestamp + self::TTL_SECONDS,
        ]);

        return [
            'question' => $question,
            'svg' => self::renderSvg($question),
            'verified' => false,
        ];
    }

    /**
     * Verify a user-submitted answer against the active session challenge.
     * Automatically rotates the challenge on failure to prevent online brute-force.
     */
    public static function verify(Request $request, ?string $submitted): bool
    {
        $session = $request->session();
        $expiresAt = (int) $session->get(self::SESSION_EXPIRES_KEY, 0);
        $expected = $session->get(self::SESSION_ANSWER_KEY);

        if (! is_string($expected) || $expected === '' || $expiresAt <= now()->timestamp) {
            self::refresh($request);

            return false;
        }

        $normalized = trim((string) $submitted);
        if ($normalized === '' || ! hash_equals($expected, $normalized)) {
            self::refresh($request);

            return false;
        }

        $session->put(self::SESSION_VERIFIED_KEY, true);

        return true;
    }

    /**
     * Check whether the current session is already verified or matches the provided answer.
     */
    public static function isSatisfied(Request $request, ?string $submitted = null): bool
    {
        $session = $request->session();
        $expiresAt = (int) $session->get(self::SESSION_EXPIRES_KEY, 0);

        if ($expiresAt <= now()->timestamp) {
            return false;
        }

        if ((bool) $session->get(self::SESSION_VERIFIED_KEY, false)) {
            return true;
        }

        return self::verify($request, $submitted);
    }

    /**
     * Invalidate the session challenge after a successful contact form submission.
     */
    public static function consume(Request $request): void
    {
        $request->session()->forget([
            self::SESSION_QUESTION_KEY,
            self::SESSION_ANSWER_KEY,
            self::SESSION_VERIFIED_KEY,
            self::SESSION_EXPIRES_KEY,
        ]);
    }

    /**
     * Render a clean, theme-adaptive, screen-reader accessible inline SVG badge for the challenge.
     */
    private static function renderSvg(string $question): string
    {
        $escaped = htmlspecialchars($question, ENT_QUOTES | ENT_XML1, 'UTF-8');
        $ariaLabel = htmlspecialchars(
            __('ui.contact.captcha_svg_label', ['question' => $question]),
            ENT_QUOTES | ENT_XML1,
            'UTF-8',
        );
        $y1 = random_int(8, 16);
        $y2 = random_int(26, 36);
        $y3 = random_int(12, 30);
        $rot = random_int(-3, 3);

        return '<svg xmlns="http://www.w3.org/2000/svg" width="140" height="40" viewBox="0 0 140 40" role="img" aria-label="'.$ariaLabel.'">'
            .'<title>'.$ariaLabel.'</title>'
            .'<line x1="6" y1="'.$y1.'" x2="134" y2="'.$y2.'" stroke="currentColor" stroke-opacity="0.16" stroke-width="1.2"/>'
            .'<line x1="12" y1="'.$y2.'" x2="128" y2="'.$y3.'" stroke="currentColor" stroke-opacity="0.14" stroke-width="1"/>'
            .'<text x="70" y="26" text-anchor="middle" font-family="ui-monospace, SFMono-Regular, Menlo, monospace" font-size="18" font-weight="700" letter-spacing="1.5" fill="currentColor" transform="rotate('.$rot.' 70 20)">'
            .$escaped
            .'</text>'
            .'</svg>';
    }
}
