<?php

namespace App\Jobs;

use App\Models\ActivityLog;
use App\Models\EmailLog;
use App\Services\Email\ZohoCpaasEmailService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendZohoCpaasEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 4;
    public int $timeout = 60;
    public array $backoff = [30, 120, 300];

    public function __construct(
        public int $emailLogId,
        public array $attachments = []
    ) {
    }

    public function handle(ZohoCpaasEmailService $zoho): void
    {
        $log = EmailLog::find($this->emailLogId);
        if (!$log || in_array($log->status, ['accepted', 'delivered'], true)) {
            return;
        }

        $log->forceFill([
            'status' => 'sending',
            'attempts' => $log->attempts + 1,
        ])->save();

        if (!$zoho->isConfigured()) {
            $log->forceFill([
                'status' => 'skipped',
                'error_message' => 'Zoho CPaaS is disabled or missing API configuration.',
            ])->save();
            return;
        }

        $result = $zoho->send([
            'to' => [['email' => $log->recipient_email, 'name' => $log->recipient_name]],
            'cc' => $log->cc_emails ?? [],
            'bcc' => $log->bcc_emails ?? [],
            'subject' => $log->subject,
            'html_body' => $log->html_body,
            'text_body' => $log->text_body,
            'attachments' => $this->attachments,
        ]);

        if ($result['accepted']) {
            $log->forceFill([
                'status' => 'accepted',
                'provider_request_id' => $result['request_id'],
                'provider_http_status' => $result['http_status'],
                'provider_response' => $result['response'],
                'error_message' => null,
                'accepted_at' => now(),
            ])->save();
            return;
        }

        $log->forceFill([
            'status' => 'failed',
            'provider_request_id' => $result['request_id'],
            'provider_http_status' => $result['http_status'],
            'provider_response' => $result['response'],
            'error_message' => $result['error'],
            'failed_at' => now(),
        ])->save();

        if (!empty($result['retryable']) && $this->attempts() < $this->tries) {
            throw new \RuntimeException($result['error'] ?? 'Retryable Zoho CPaaS error');
        }
    }

    public function failed(\Throwable $exception): void
    {
        $log = EmailLog::find($this->emailLogId);
        if ($log && $log->status !== 'accepted') {
            $log->forceFill([
                'status' => 'failed',
                'error_message' => $exception->getMessage(),
                'failed_at' => now(),
            ])->save();
        }

        ActivityLog::record('email_job_failed', 'email', "Email log #{$this->emailLogId} failed permanently: " . $exception->getMessage(), $log);
    }
}
