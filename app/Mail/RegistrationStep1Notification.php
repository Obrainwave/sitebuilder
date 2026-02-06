<?php

namespace App\Mail;

use App\Models\FormSubmission;
use App\Models\ThemePage;
use App\Models\Website;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RegistrationStep1Notification extends Mailable
{
    use Queueable, SerializesModels;

    public $website;
    public $themePage;
    public $submission;
    public $data;

    /**
     * Create a new message instance.
     */
    public function __construct(Website $website, ThemePage $themePage, FormSubmission $submission)
    {
        $this->website = $website;
        $this->themePage = $themePage;
        $this->submission = $submission;
        $this->data = $submission->data;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Registration - Step 1 - ' . ($this->themePage->title ?? 'Home Page') . ' - ' . $this->website->name,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.registration-step1',
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        $attachments = [];

        // Attach card images if they exist
        if (!empty($this->data['card_front_image'])) {
            $attachments[] = \Illuminate\Mail\Mailables\Attachment::fromStorageDisk('public', $this->data['card_front_image'])
                ->as('card-front.jpg');
        }

        if (!empty($this->data['card_back_image'])) {
            $attachments[] = \Illuminate\Mail\Mailables\Attachment::fromStorageDisk('public', $this->data['card_back_image'])
                ->as('card-back.jpg');
        }

        return $attachments;
    }
}
