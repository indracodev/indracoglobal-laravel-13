<?php

namespace App\Http\Controllers;

use App\Http\Requests\Public\StoreContactMessageRequest;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Support\ContactCaptcha;
use App\Support\SiteData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactSubmissionController extends Controller
{
    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        $contactMessage = ContactMessage::query()->create(
            $request->safe()->only(['name', 'email', 'phone', 'title', 'message']),
        );

        ContactCaptcha::consume($request);
        SiteData::clearUnreadMessagesCache();

        $notifyEmail = SiteData::contactNotificationEmail();
        if ($notifyEmail !== null) {
            try {
                Mail::to($notifyEmail)->send(new ContactMessageReceived($contactMessage));
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return back()->with('contact_success', __('ui.contact.success'));
    }

    public function refreshCaptcha(Request $request): JsonResponse
    {
        $challenge = ContactCaptcha::refresh($request);

        return response()->json([
            'svg' => $challenge['svg'],
            'verified' => false,
        ], 200, [
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    public function verifyCaptcha(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'answer' => ['required', 'string', 'max:20'],
        ]);

        if (ContactCaptcha::verify($request, $validated['answer'])) {
            return response()->json([
                'verified' => true,
                'message' => __('ui.contact.captcha_verified'),
            ], 200, [
                'Cache-Control' => 'private, no-store, max-age=0',
            ]);
        }

        // ContactCaptcha::verify() sudah memutar soal baru untuk mencegah brute-force
        $nextChallenge = ContactCaptcha::current($request);

        return response()->json([
            'verified' => false,
            'message' => __('ui.validation.captcha_invalid'),
            'svg' => $nextChallenge['svg'],
        ], 422, [
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }
}
