<?php

namespace App\Notifications;

use App\Models\Website;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WebsiteExpiring extends Notification implements ShouldQueue
{
    use Queueable;

    protected $website;
    protected $daysUntilExpiry;

    /**
     * Create a new notification instance.
     */
    public function __construct(Website $website, int $daysUntilExpiry)
    {
        $this->website = $website;
        $this->daysUntilExpiry = $daysUntilExpiry;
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
        $daysText = $this->daysUntilExpiry === 1 ? 'day' : 'days';
        
        return (new MailMessage)
            ->subject('Website Expiring Soon: ' . $this->website->name)
            ->line('Your website "' . $this->website->name . '" will expire in ' . $this->daysUntilExpiry . ' ' . $daysText . '.')
            ->line('Expiry Date: ' . $this->website->expiry_date->format('F j, Y'))
            ->line('Please contact an administrator to extend your website\'s expiry date.')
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
        $daysText = $this->daysUntilExpiry === 1 ? 'day' : 'days';
        
        return [
            'type' => 'website_expiring',
            'website_id' => $this->website->id,
            'website_name' => $this->website->name,
            'website_subdomain' => $this->website->subdomain,
            'expiry_date' => $this->website->expiry_date->toDateString(),
            'days_until_expiry' => $this->daysUntilExpiry,
            'message' => 'Your website "' . $this->website->name . '" will expire in ' . $this->daysUntilExpiry . ' ' . $daysText . '.',
            'url' => '/websites/' . $this->website->id . '/pages',
        ];
    }
}
