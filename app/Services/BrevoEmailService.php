<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BrevoEmailService
{
    protected $apiKey;
    protected $senderEmail;
    protected $senderName;

    public function __construct()
    {
        $this->apiKey = config('services.brevo.api_key');
        $this->senderEmail = config('services.brevo.sender_email') ?? config('mail.from.address');
        $this->senderName = config('services.brevo.sender_name') ?? config('mail.from.name');

        if (!$this->apiKey) {
            Log::warning('Brevo API key is not configured.');
        }
    }

    /**
     * Send an email using Brevo API.
     *
     * @param string|array $to Email address or array of ['email' => '...', 'name' => '...']
     * @param string $subject Email subject
     * @param string $view Blade view name
     * @param array $data Data for the view
     * @param array $attachments Array of attachments (optional)
     * @return array|bool Response from Brevo or false on failure
     */
    public function send($to, string $subject, string $view, array $data = [], array $attachments = [])
    {
        if (!$this->apiKey) {
            return false;
        }

        try {
            // Render HTML content
            $htmlContent = view($view, $data)->render();

            // Format recipient
            $recipient = [];
            if (is_array($to)) {
                $recipient[] = $to;
            } else {
                $recipient[] = ['email' => $to];
            }

            // Prepare payload
            $payload = [
                'sender' => [
                    'name' => $this->senderName,
                    'email' => $this->senderEmail,
                ],
                'to' => $recipient,
                'subject' => $subject,
                'htmlContent' => $htmlContent,
            ];

            // Add attachments if any
            if (!empty($attachments)) {
                $payload['attachment'] = $attachments;
            }

            // Send request
            $response = Http::withHeaders([
                'accept' => 'application/json',
                'api-key' => $this->apiKey,
                'content-type' => 'application/json',
            ])->post('https://api.brevo.com/v3/smtp/email', $payload);

            if ($response->successful()) {
                return $response->json();
            } else {
                Log::error('Brevo API Error: ' . $response->body());
                return false;
            }
        } catch (\Exception $e) {
            Log::error('Brevo Email Service Exception: ' . $e->getMessage());
            return false;
        }
    }
}
