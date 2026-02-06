<?php

namespace App\Mail\Transports;

use Symfony\Component\Mailer\Transport\AbstractTransport;
use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mime\Email;

class BrevoTransport extends AbstractTransport
{
    protected $apiKey;
    protected $apiUrl = 'https://api.brevo.com/v3/smtp/email';

    public function __construct($apiKey)
    {
        $this->apiKey = $apiKey;
    }

    protected function doSend(SentMessage $message): void
    {
        $email = $message->getOriginalMessage();
        
        // Build payload according to Brevo API documentation
        // https://developers.brevo.com/docs/send-a-transactional-email
        $payload = [
            'sender' => [
                'name' => $this->getSenderName($email),
                'email' => $this->getSenderEmail($email),
            ],
            'to' => $this->getRecipients($email, 'to'),
            'subject' => $email->getSubject() ?: '',
        ];

        // Add HTML content if available (Brevo requires either htmlContent, textContent, or templateId)
        $htmlBody = $email->getHtmlBody();
        if ($htmlBody) {
            $payload['htmlContent'] = $htmlBody;
        }

        // Add text content if available (fallback if no HTML)
        $textBody = $email->getTextBody();
        if ($textBody && !$htmlBody) {
            $payload['textContent'] = $textBody;
        } elseif ($textBody) {
            // Include both if available
            $payload['textContent'] = $textBody;
        }

        // Add CC recipients if any
        $ccRecipients = $this->getRecipients($email, 'cc');
        if (!empty($ccRecipients)) {
            $payload['cc'] = $ccRecipients;
        }

        // Add BCC recipients if any
        $bccRecipients = $this->getRecipients($email, 'bcc');
        if (!empty($bccRecipients)) {
            $payload['bcc'] = $bccRecipients;
        }

        // Handle attachments (Brevo API format: array of objects with 'name' and 'content' (base64))
        $attachments = $this->getAttachments($email);
        if (!empty($attachments)) {
            $payload['attachment'] = $attachments;
        }

        // Add replyTo if available
        $replyTo = $email->getReplyTo();
        if (count($replyTo) > 0) {
            $payload['replyTo'] = [
                'email' => $replyTo[0]->getAddress(),
                'name' => $replyTo[0]->getName() ?: '',
            ];
        }

        // Send request to Brevo API according to documentation
        // Headers: accept, api-key, content-type
        $response = Http::withHeaders([
            'accept' => 'application/json',
            'api-key' => $this->apiKey,
            'content-type' => 'application/json',
        ])->post($this->apiUrl, $payload);

        if (!$response->successful()) {
            $errorBody = $response->body();
            $statusCode = $response->status();
            throw new \Exception("Brevo API error (HTTP {$statusCode}): {$errorBody}");
        }
    }

    public function __toString(): string
    {
        return 'brevo';
    }

    protected function getSenderName(Email $email): string
    {
        $from = $email->getFrom();
        if (count($from) > 0) {
            return $from[0]->getName() ?: '';
        }
        return '';
    }

    protected function getSenderEmail(Email $email): string
    {
        $from = $email->getFrom();
        if (count($from) > 0) {
            return $from[0]->getAddress();
        }
        return config('mail.from.address');
    }

    protected function getRecipients(Email $email, string $type): array
    {
        $recipients = [];
        
        switch ($type) {
            case 'to':
                $addresses = $email->getTo();
                break;
            case 'cc':
                $addresses = $email->getCc();
                break;
            case 'bcc':
                $addresses = $email->getBcc();
                break;
            default:
                $addresses = [];
        }

        foreach ($addresses as $address) {
            $recipients[] = [
                'email' => $address->getAddress(),
                'name' => $address->getName() ?: '',
            ];
        }

        return $recipients;
    }

    protected function getAttachments(Email $email): array
    {
        $attachments = [];
        
        foreach ($email->getAttachments() as $attachment) {
            $body = $attachment->getBody();
            
            // Handle different body types
            if (is_resource($body)) {
                $content = stream_get_contents($body);
                rewind($body);
            } elseif (is_string($body)) {
                $content = $body;
            } else {
                // Try to get content from stream
                $content = stream_get_contents($body);
            }

            $attachments[] = [
                'name' => $attachment->getFilename() ?: 'attachment',
                'content' => base64_encode($content),
            ];
        }

        return $attachments;
    }
}
