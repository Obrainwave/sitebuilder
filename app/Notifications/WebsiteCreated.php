<?php

namespace App\Notifications;

use App\Models\Website;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WebsiteCreated extends Notification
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
            ->subject('New Website Created: ' . $this->website->name)
            ->line('A new website has been created and assigned to you.')
            ->line('Website: ' . $this->website->name)
            ->line('Subdomain: ' . $this->website->subdomain)
            ->action('View Website', url('/websites/' . $this->website->id . '/pages'))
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
            'type' => 'website_created',
            'website_id' => $this->website->id,
            'website_name' => $this->website->name,
            'website_subdomain' => $this->website->subdomain,
            'message' => 'A new website "' . $this->website->name . '" has been created and assigned to you.',
            'url' => '/websites/' . $this->website->id . '/pages',
        ];
    }
}
