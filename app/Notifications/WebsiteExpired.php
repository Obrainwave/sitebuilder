<?php

namespace App\Notifications;

use App\Models\Website;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WebsiteExpired extends Notification implements ShouldQueue
{
    use Queueable;

    protected $website;

    /**
     * Create a new notification instance.
     */
    public function __construct(Website $website)
    {
        $this->website = $website;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Website Expired: ' . $this->website->name)
            ->line('Your website "' . $this->website->name . '" has expired.')
            ->line('Expiry Date: ' . ($this->website->expiry_date ? $this->website->expiry_date->format('F j, Y') : 'N/A'))
            ->line('The website is no longer accessible. Please contact an administrator to reactivate it.')
            ->action('Contact Support', url('/'))
            ->line('Thank you for using our service!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'website_expired',
            'website_id' => $this->website->id,
            'website_name' => $this->website->name,
            'website_subdomain' => $this->website->subdomain,
            'expiry_date' => $this->website->expiry_date ? $this->website->expiry_date->toDateString() : null,
            'message' => 'Your website "' . $this->website->name . '" has expired and is no longer accessible.',
            'url' => '/websites/' . $this->website->id,
        ];
    }
}
