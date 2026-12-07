<?php

namespace App\Mail;

use App\Models\ShortLink;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LinkExpiredMail extends Mailable
{
    use Queueable, SerializesModels;

    public ShortLink $shortLink;
    public string $reason;

    /**
     * Create a new message instance.
     */
    public function __construct(ShortLink $shortLink, string $reason = 'Masa aktif tautan telah berakhir.')
    {
        $this->shortLink = $shortLink;
        $this->reason = $reason;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pemberitahuan: Tautan taut.in (' . $this->shortLink->code . ') Telah Hangus',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.link-expired',
            with: [
                'shortLink' => $this->shortLink,
                'reason' => $this->reason,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
