<?php

namespace App\Mail;

use App\Models\ContactMessage;
use App\Support\SiteData;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactMessageReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public readonly ContactMessage $contactMessage) {}

    public function envelope(): Envelope
    {
        $siteName = SiteData::setting('app_name') ?: 'INDRACO GLOBAL INDONESIA';
        $replyTo = filter_var($this->contactMessage->email, FILTER_VALIDATE_EMAIL)
            ? [new Address($this->contactMessage->email, $this->contactMessage->name)]
            : [];

        return new Envelope(
            subject: '['.$siteName.'] Pesan Kontak Baru: '.$this->contactMessage->title,
            replyTo: $replyTo,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-message-received',
            with: [
                'contactMessage' => $this->contactMessage,
                'companyName' => SiteData::setting('company_name') ?: 'PT INDRACO GLOBAL INDONESIA',
                'adminUrl' => route('admin.contact-messages.show', $this->contactMessage),
            ],
        );
    }
}
