<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CustomerResetPasswordEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $customer;

    public $url;

    public function __construct($customer, $url)
    {
        $this->customer = $customer;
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
            view: 'emails.customer_reset_password',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
