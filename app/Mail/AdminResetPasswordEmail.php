<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminResetPasswordEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $admin;

    public $url;

    public function __construct($admin, $url)
    {
        $this->admin = $admin;
        $this->url = $url;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reset Your Password - Sammer Store',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin_reset_password',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
