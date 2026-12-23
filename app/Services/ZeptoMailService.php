<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ZeptoMailService
{
    protected string $url = 'https://api.zeptomail.com/v1.1/email';
    protected string $apiKey;
    protected string $fromEmail;

    public function __construct()
    {
        $this->apiKey    = config('services.zeptomail.api_key');
        $this->fromEmail = config('services.zeptomail.from_email');
    }

    /**
     * Send email via ZeptoMail API
     *
     * @param  string       $subject
     * @param  string       $bodyHtml
     * @param  array        $recipientList       ['email1@example.com', ...]
     * @param  array        $cc                  optional
     * @param  array        $bcc                 optional
     * @param  array        $staticAttachments   absolute file paths
     * @param  array        $fileAttachments     absolute file paths
     * @return bool
     */
    public function send(
        string $subject,
        string $bodyHtml,
        array $recipientList,
        array $cc = [],
        array $bcc = [],
        array $staticAttachments = [],
        array $fileAttachments = [],
        ?string $replyToEmail = null,
        ?string $replyToName = null
    ): bool {
        $payload = [
            'from'     => ['address' => $this->fromEmail],
            'to'       => array_map(fn($email) => ['email_address' => ['address' => $email]], $recipientList),
            'subject'  => $subject,
            'htmlbody' => $bodyHtml,
            'textbody' => strip_tags($bodyHtml),
        ];
        if (!empty($replyToEmail)) {
            $payload['reply_to'] = [
                [
                    'address' => $replyToEmail,
                    'name'    => $replyToName ?? '',
                ]
            ];
        }
        if (!empty($cc)) {
            $payload['cc'] = array_map(fn($email) => ['email_address' => ['address' => $email]], $cc);
        }

        if (!empty($bcc)) {
            $payload['bcc'] = array_map(fn($email) => ['email_address' => ['address' => $email]], $bcc);
        }

        $attachments = [];

        // Static attachments
        foreach ($staticAttachments as $filePath) {
            $attachment = $this->prepareAttachment($filePath);
            if ($attachment) {
                $attachments[] = $attachment;
            }
        }

        // File attachments
        foreach ($fileAttachments as $filePath) {
            if (empty($filePath)) {
                continue;
            }
            $attachment = $this->prepareAttachment($filePath);
            if ($attachment) {
                $attachments[] = $attachment;
            }
        }

        if (!empty($attachments)) {
            $payload['attachments'] = $attachments;
        }

        try {
            $response = Http::withHeaders([
                'accept'        => 'application/json',
                'content-type'  => 'application/json',
                'authorization' => $this->apiKey,
            ])->post($this->url, $payload);

            if (in_array($response->status(), [200, 201])) {
                return true;
            }

            Log::error('ZeptoMail error response', ['response' => $response->body()]);
            return false;

        } catch (\Throwable $e) {
            Log::error('ZeptoMail exception', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Read a file and return attachment array for ZeptoMail payload
     */
    protected function prepareAttachment(string $filePath): ?array
    {
        if (!file_exists($filePath)) {
            Log::error('ZeptoMail attachment file not found', ['path' => $filePath]);
            return null;
        }

        try {
            $mimeType = mime_content_type($filePath) ?: 'application/octet-stream';

            return [
                'name'      => basename($filePath),
                'content'   => base64_encode(file_get_contents($filePath)),
                'mime_type' => $mimeType,
            ];
        } catch (\Throwable $e) {
            Log::error('ZeptoMail attachment error', [
                'path'  => $filePath,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }
}
