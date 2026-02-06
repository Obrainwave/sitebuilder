<?php

namespace App\Console\Commands;

use App\Models\Website;
use App\Notifications\WebsiteExpiring;
use Illuminate\Console\Command;

class CheckWebsiteExpiring extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'websites:check-expiring';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for websites expiring soon and send warnings';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for websites expiring soon...');

        $warningDays = [30, 14, 7, 3, 1]; // Days before expiry to send warnings
        $notifiedCount = 0;

        foreach ($warningDays as $days) {
            $expiryDate = now()->addDays($days)->format('Y-m-d');
            
            $websites = Website::whereNotNull('expiry_date')
                ->whereDate('expiry_date', $expiryDate)
                ->where('is_active', true)
                ->where('is_expired', false)
                ->with('user')
                ->get();

            foreach ($websites as $website) {
                if (!$website->user) {
                    continue;
                }

                // Check if we've already notified for this day threshold
                $existingNotification = $website->user->notifications()
                    ->where('type', 'App\Notifications\WebsiteExpiring')
                    ->whereJsonContains('data->days_until_expiry', $days)
                    ->whereJsonContains('data->website_id', $website->id)
                    ->where('created_at', '>=', now()->subDay())
                    ->exists();

                if (!$existingNotification) {
                    $website->user->notify(new WebsiteExpiring($website, $days));
                    $notifiedCount++;
                    $this->line("Sent {$days}-day expiry warning for website '{$website->name}' to user {$website->user->name}.");
                }
            }
        }

        if ($notifiedCount > 0) {
            $this->info("Sent {$notifiedCount} expiry warning(s).");
        } else {
            $this->info('No websites expiring soon found.');
        }

        return Command::SUCCESS;
    }
}
