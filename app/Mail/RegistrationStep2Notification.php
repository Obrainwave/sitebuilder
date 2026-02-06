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

class RegistrationStep2Notification extends Mailable
{
    use Queueable, SerializesModels;

    public $website;
    public $themePage;
    public $submission;
    public $data;
    public $step1Submission;
    public $step1Data;

    /**
     * Create a new message instance.
     */
    public function __construct(Website $website, ThemePage $themePage, FormSubmission $submission, $step1Submission = null)
    {
        $this->website = $website;
        $this->themePage = $themePage;
        $this->submission = $submission;
        $this->data = $submission->data;
        $this->step1Submission = $step1Submission;
        $this->step1Data = $step1Submission ? $step1Submission->data : null;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Registration - Step 2 - ' . ($this->themePage->title ?? 'Home Page') . ' - ' . $this->website->name,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.registration-step2',
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
