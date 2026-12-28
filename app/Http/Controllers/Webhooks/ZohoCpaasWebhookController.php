<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\EmailLog;
use Illuminate\Http\Request;

class ZohoCpaasWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $webhookKey = trim((string) config('zoho_cpaas.webhook_key', ''));
        $rawBody = $request->getContent();
        $header = (string) ($request->header('producer-signature') ?? '');

        if ($webhookKey === '' || $header === '') {
            return response()->json(['error' => 'Unauthorized webhook signature'], 403);
        }

        // Parse producer-signature header (supports ts=...,s=... or raw hex/base64 HMAC-SHA256)
        $providedSig = $header;
        if (str_contains($header, 's=')) {
            parse_str(str_replace(',', '&', str_replace(';', '&', $header)), $parts);
            $providedSig = (string) ($parts['s'] ?? $parts['sig'] ?? '');
        }

        $expectedHex = hash_hmac('sha256', $rawBody, $webhookKey);
        $expectedBase64 = base64_encode(hash_hmac('sha256', $rawBody, $webhookKey, true));

        if (!hash_equals($expectedHex, $providedSig) && !hash_equals($expectedBase64, $providedSig)) {
            return response()->json(['error' => 'Invalid webhook signature'], 403);
        }

        $payload = $request->json()->all();
        $eventName = strtolower((string) ($payload['event_name'][0] ?? $payload['event'] ?? ''));
        $requestId = (string) ($payload['event_message'][0]['request_id'] ?? $payload['request_id'] ?? '');

        if ($requestId === '') {
            return response()->json(['status' => 'ignored'], 200);
        }

        $log = EmailLog::where('provider_request_id', $requestId)->first();
        if (!$log) {
            return response()->json(['status' => 'not_found'], 200);
        }

        if (str_contains($eventName, 'bounce')) {
            $reason = (string) ($payload['event_message'][0]['event_data'][0]['details'][0]['reason'] ?? 'Email bounced');
            $log->forceFill([
                'status' => 'bounced',
                'bounced_at' => now(),
                'error_message' => $reason,
            ])->save();
            ActivityLog::record('email_bounced', 'email', "Email {$log->id} bounced ({$eventName})", $log);
        } elseif (in_array($eventName, ['delivered', 'email_delivered', 'email_open', 'hard_delivered'], true)) {
            $log->forceFill([
                'status' => 'delivered',
                'delivered_at' => $log->delivered_at ?? now(),
                'error_message' => null,
            ])->save();
        }

        return response()->json(['status' => 'processed', 'email_log_id' => $log->id]);
    }
}
