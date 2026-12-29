<?php

namespace App\Http\Controllers;

use App\Models\Vcard;
use App\Support\SiteAnalytics;
use App\Support\SiteData;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class VcardController extends Controller
{
    public function show(Request $request, Vcard $vcard): View
    {
        abort_unless($vcard->is_active, 404);

        SiteAnalytics::recordVcardView($request, $vcard);

        return view('pages.vcard', [
            'vcard' => $vcard,
            'brands' => SiteData::brands(),
        ]);
    }

    public function downloadVcf(Vcard $vcard): Response
    {
        abort_unless($vcard->is_active, 404);

        $companyName = SiteData::setting('company_name', 'id', 'PT INDRACO GLOBAL INDONESIA');
        $officePhone = $this->sanitizePhone(SiteData::setting('phone', 'id', ''));
        $address = SiteData::setting('address', 'id', '');
        $website = SiteData::setting('url', 'id', rtrim((string) config('app.url'), '/'));

        [$firstName, $lastName] = $this->splitName($vcard->full_name);

        $lines = [
            'BEGIN:VCARD',
            'VERSION:3.0',
            'N:'.$this->escapeVcf($lastName).';'.$this->escapeVcf($firstName).';;;',
            'FN:'.$this->escapeVcf($vcard->full_name),
            'NICKNAME:'.$this->escapeVcf($vcard->short_name),
            'ORG:'.$this->escapeVcf($companyName),
            'TITLE:'.$this->escapeVcf($vcard->job_title),
            'TEL;TYPE=CELL,VOICE:'.$this->sanitizePhone($vcard->phone),
        ];

        if ($officePhone !== '') {
            $lines[] = 'TEL;TYPE=WORK,VOICE:'.$officePhone;
        }

        $lines[] = 'EMAIL;TYPE=WORK,INTERNET:'.$this->escapeVcf($vcard->email);

        if ($address !== '') {
            $lines[] = 'ADR;TYPE=WORK:;;'.$this->escapeVcf($address).';;;;';
        }

        if ($website !== '') {
            $lines[] = 'URL:'.$this->escapeVcf($website);
        }

        $lines[] = 'REV:'.now()->utc()->format('Ymd\THis\Z');
        $lines[] = 'END:VCARD';

        $folded = array_map(fn (string $line): string => $this->foldVcfLine($line), $lines);
        $content = implode("\r\n", $folded)."\r\n";
        $safeFilename = preg_replace('/[^a-z0-9\-]/', '', strtolower($vcard->slug)) ?: 'contact';

        return response($content, 200, [
            'Content-Type' => 'text/vcard; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$safeFilename.'.vcf"',
            'X-Content-Type-Options' => 'nosniff',
            'X-Robots-Tag' => 'noindex, nofollow',
        ]);
    }

    /**
     * Split a full name into [firstName, lastName] for structured vCard N field.
     *
     * @return array{0: string, 1: string}
     */
    private function splitName(string $fullName): array
    {
        $parts = preg_split('/\s+/', trim($fullName)) ?: [];
        if (count($parts) <= 1) {
            return [$parts[0] ?? '', ''];
        }

        $first = array_shift($parts);

        return [$first, implode(' ', $parts)];
    }

    private function escapeVcf(string $value): string
    {
        $clean = str_replace(["\r\n", "\r", "\n"], ' ', trim($value));

        return str_replace(['\\', ';', ','], ['\\\\', '\;', '\,'], $clean);
    }

    private function sanitizePhone(string $value): string
    {
        $clean = preg_replace('/[^0-9+\-\s()]/', '', trim($value)) ?? '';

        return trim($clean);
    }

    /**
     * Fold a vCard content line to max 75 octets per RFC 2425 / RFC 2426 without splitting multi-byte UTF-8 chars.
     */
    private function foldVcfLine(string $line): string
    {
        if (strlen($line) <= 75) {
            return $line;
        }

        $chunks = [];
        $current = '';
        $limit = 75;
        $chars = preg_split('//u', $line, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        foreach ($chars as $char) {
            if (strlen($current.$char) > $limit) {
                $chunks[] = $current;
                $current = $char;
                $limit = 74; // continuation line has 1 leading space octet
            } else {
                $current .= $char;
            }
        }

        if ($current !== '') {
            $chunks[] = $current;
        }

        return implode("\r\n ", $chunks);
    }
}
