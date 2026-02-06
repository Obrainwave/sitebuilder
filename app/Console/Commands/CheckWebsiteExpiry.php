<?php

namespace App\Console\Commands;

use App\Models\Website;
use App\Notifications\WebsiteExpired;
use Illuminate\Console\Command;

class CheckWebsiteExpiry extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'websites:check-expiry';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check and update expired websites';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for expired websites...');

        $expiredCount = 0;
        $websites = Website::whereNotNull('expiry_date')
            ->where('is_active', true)
            ->where('is_expired', false)
            ->with('user')
            ->get();

        foreach ($websites as $website) {
            if ($website->isExpired()) {
                $website->update([
                    'is_expired' => true,
                    'is_active' => false,
                ]);

                // Send notification to website owner
                if ($website->user) {
                    $website->user->notify(new WebsiteExpired($website));
                }

                // Also notify admins
                $admins = \App\Models\User::whereHas('role', function ($query) {
                    $query->where('slug', 'admin');
                })->where('is_active', true)->get();

                foreach ($admins as $admin) {
                    $admin->notify(new WebsiteExpired($website));
                }

                $expiredCount++;
                $this->line("Website '{$website->name}' (subdomain: {$website->subdomain}) has expired and been deactivated.");
            }
        }

        if ($expiredCount > 0) {
            $this->info("Deactivated {$expiredCount} expired website(s).");
        } else {
            $this->info('No expired websites found.');
        }

        return Command::SUCCESS;
    }
}
