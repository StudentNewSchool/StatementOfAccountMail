<?php

namespace App\Mail;

use App\Models\Account;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class StatementOfAccountMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public Account $account;

    public function __construct(Account $account)
    {
        $this->account = $account;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(
                config('mail.from.address'),
                config('mail.from.name')
            ),
            subject: 'Statement of Account'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.soa',
            with: [
                'account' => $this->account
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }

    // Optional debug
    public function build()
    {
        Log::info('Sending SOA email', [
            'to' => $this->account->customer->email,
            'from' => config('mail.from')
        ]);

        return $this;
    }
}
