<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $title;

    public string $messageBody;

    public ?string $actionUrl;

    public string $actionText;

    public string $type;

    public string $orgName;

    public ?string $orgAddress;

    public ?string $orgPhone;

    public ?string $orgEmail;

    public function __construct(
        string $title,
        string $messageBody,
        ?string $actionUrl = null,
        string $actionText = 'View Details',
        string $type = 'info'
    ) {
        $this->title = $title;
        $this->messageBody = $messageBody;
        $this->actionUrl = $actionUrl;
        $this->actionText = $actionText;
        $this->type = $type;
        $this->orgName = setting('org_name', 'VICOBA') ?: 'VICOBA';
        $this->orgAddress = setting('org_address');
        $this->orgPhone = setting('org_phone');
        $this->orgEmail = setting('org_email');
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->title);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.notification');
    }
}
