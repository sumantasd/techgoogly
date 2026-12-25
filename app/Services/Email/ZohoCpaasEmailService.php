<?php

namespace App\Services\Email;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class ZohoCpaasEmailService
{
    public function isConfigured(): bool
    {
        return (bool) config('zoho_cpaas.enabled')
            && !empty(config('zoho_cpaas.api_url'))
            && !empty(config('zoho_cpaas.api_token'))
            && !empty(config('zoho_cpaas.from_email'));
    }

    /**
     * Send an email via Zoho CPaaS REST API.
     * Distinguishes API acceptance (accepted = true + provider_request_id) from downstream inbox delivery.
     */
    public function send(array $payload): array
    {
        if (!$this->isConfigured()) {
            return [
                'accepted' => false,
                'retryable' => false,
                'http_status' => null,
                'request_id' => null,
                'response' => null,
                'error' => 'Zoho CPaaS is disabled or missing API URL / token configuration.',
            ];
        }

        $apiUrl = $this->resolveEndpoint((string) config('zoho_cpaas.api_url'));

        if (app()->environment('testing')) {
            Http::preventStrayRequests();
        }

        $authHeader = $this->buildAuthHeader((string) config('zoho_cpaas.api_token'));
        $timeout = max(5, (int) config('zoho_cpaas.timeout', 30));

        $toList = [];
        foreach (($payload['to'] ?? []) as $recipient) {
            if (!empty($recipient['email'])) {
                $toList[] = [
                    'email_address' => [
                        'address' => $recipient['email'],
                        'name' => $recipient['name'] ?? $recipient['email'],
                    ],
                ];
            }
        }

        if (empty($toList)) {
            return [
                'accepted' => false,
                'retryable' => false,
                'http_status' => null,
                'request_id' => null,
                'response' => null,
                'error' => 'At least one valid recipient email address is required.',
            ];
        }

        $body = [
            'from' => [
                'address' => $payload['from_email'] ?? config('zoho_cpaas.from_email'),
                'name' => $payload['from_name'] ?? config('zoho_cpaas.from_name'),
            ],
            'to' => $toList,
            'reply_to' => [
                [
                    'address' => $payload['reply_to'] ?? config('zoho_cpaas.reply_to'),
                ],
            ],
            'subject' => (string) ($payload['subject'] ?? ''),
            'htmlbody' => (string) ($payload['html_body'] ?? ''),
        ];

        if (!empty($payload['text_body'])) {
            $body['textbody'] = (string) $payload['text_body'];
        }

        if (!empty($payload['cc'])) {
            $body['cc'] = array_map(fn ($e) => ['email_address' => ['address' => $e]], (array) $payload['cc']);
        }

        if (!empty($payload['bcc'])) {
            $body['bcc'] = array_map(fn ($e) => ['email_address' => ['address' => $e]], (array) $payload['bcc']);
        }

        if (!empty($payload['attachments'])) {
            $encodedAttachments = [];
            foreach ($payload['attachments'] as $att) {
                $path = $att['path'] ?? null;
                if ($path && is_file($path) && is_readable($path)) {
                    $encodedAttachments[] = [
                        'name' => $att['name'] ?? basename($path),
                        'content' => base64_encode((string) file_get_contents($path)),
                        'mime_type' => $att['mime_type'] ?? (mime_content_type($path) ?: 'application/octet-stream'),
                    ];
                }
            }
            if (!empty($encodedAttachments)) {
                $body['attachments'] = $encodedAttachments;
            }
        }

        try {
            $response = Http::timeout($timeout)
                ->connectTimeout(min(10, $timeout))
                ->withHeaders([
                    'Authorization' => $authHeader,
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ])
                ->post($apiUrl, $body);

            $status = $response->status();
            $json = $response->json();
            $sanitizedResponse = is_array($json) ? $this->sanitizeResponse($json) : ['raw' => mb_substr($response->body(), 0, 500)];

            if ($response->successful()) {
                $requestId = $json['request_id']
                    ?? ($json['data'][0]['request_id'] ?? null)
                    ?? ($json['message_id'] ?? null);

                return [
                    'accepted' => true,
                    'retryable' => false,
                    'http_status' => $status,
                    'request_id' => $requestId,
                    'response' => $sanitizedResponse,
                    'error' => null,
                ];
            }

            $retryable = $status === 429 || $status >= 500;
            $errorMsg = $json['message'] ?? ($json['error']['message'] ?? "Zoho CPaaS HTTP {$status}");

            return [
                'accepted' => false,
                'retryable' => $retryable,
                'http_status' => $status,
                'request_id' => $json['request_id'] ?? null,
                'response' => $sanitizedResponse,
                'error' => $errorMsg,
            ];
        } catch (ConnectionException $e) {
            return [
                'accepted' => false,
                'retryable' => true,
                'http_status' => null,
                'request_id' => null,
                'response' => null,
                'error' => 'Network/timeout error: ' . $e->getMessage(),
            ];
        } catch (\Throwable $e) {
            return [
                'accepted' => false,
                'retryable' => false,
                'http_status' => null,
                'request_id' => null,
                'response' => null,
                'error' => 'Unexpected email transport error: ' . $e->getMessage(),
            ];
        }
    }

    public function resolveEndpoint(string $configuredUrl): string
    {
        $trimmed = rtrim(trim($configuredUrl), '/');
        if ($trimmed === '') {
            return '';
        }

        if (str_ends_with(strtolower($trimmed), '/v1.1/email')) {
            return $trimmed;
        }

        return $trimmed . '/v1.1/email';
    }

    public function buildAuthHeader(string $rawToken): string
    {
        $stripped = trim((string) preg_replace('/^zoho-enczapikey\s+/i', '', trim($rawToken)));
        return 'Zoho-enczapikey ' . $stripped;
    }

    private function sanitizeResponse(array $json): array
    {
        unset($json['token'], $json['api_key'], $json['authorization']);
        return $json;
    }
}
