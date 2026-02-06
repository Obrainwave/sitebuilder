<?php

namespace App\Providers;

use App\Mail\Transports\BrevoTransport;
use Illuminate\Mail\MailManager;
use Illuminate\Support\ServiceProvider;

class BrevoMailServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->app->resolving(MailManager::class, function (MailManager $manager) {
            $manager->extend('brevo', function (array $config) {
                $apiKey = $config['api_key'] ?? config('services.brevo.api_key');
                
                if (!$apiKey) {
                    throw new \InvalidArgumentException('Brevo API key is required');
                }

                return new BrevoTransport($apiKey);
            });
        });
    }
}
