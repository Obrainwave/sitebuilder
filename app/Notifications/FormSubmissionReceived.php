<?php

namespace App\Notifications;

use App\Models\Form;
use App\Models\FormSubmission;
use App\Models\Website;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class FormSubmissionReceived extends Notification implements ShouldQueue
{
    use Queueable;

    protected $form;
    protected $submission;
    protected $website;

    /**
     * Create a new notification instance.
     */
    public function __construct(Form $form, FormSubmission $submission, Website $website)
    {
        $this->form = $form;
        $this->submission = $submission;
        $this->website = $website;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        // This notification is only for in-app, email is handled separately
        return (new MailMessage)
            ->subject('New Form Submission: ' . $this->form->name)
            ->line('A new submission has been received for the form "' . $this->form->name . '".')
            ->action('View Submission', url('/websites/' . $this->website->id . '/forms/' . $this->form->id . '/submissions/' . $this->submission->id));
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'form_submission',
            'form_id' => $this->form->id,
            'form_name' => $this->form->name,
            'submission_id' => $this->submission->id,
            'website_id' => $this->website->id,
            'website_name' => $this->website->name,
            'message' => 'New submission received for form "' . $this->form->name . '" on website "' . $this->website->name . '".',
            'url' => '/websites/' . $this->website->id . '/forms/' . $this->form->id . '/submissions/' . $this->submission->id,
        ];
    }
}
