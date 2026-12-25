<?php

namespace App\Services\Email;

use App\Jobs\SendZohoCpaasEmailJob;
use App\Models\ActivityLog;
use App\Models\EmailEventRule;
use App\Models\EmailLog;
use App\Models\EmailTemplate;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class TransactionalEmailService
{
    public function queueEventEmail(
        string $eventKey,
        string $recipientEmail,
        string $recipientName,
        array $variables = [],
        ?string $idempotencyKey = null,
        ?Model $related = null,
        array $cc = [],
        array $bcc = [],
        array $attachments = []
    ): ?EmailLog {
        $rule = EmailEventRule::where('event_key', $eventKey)->first();
        if ($rule && !$rule->is_enabled) {
            return null;
        }

        if ($idempotencyKey !== null) {
            $existing = EmailLog::where('idempotency_key', $idempotencyKey)->first();
            if ($existing) {
                return $existing;
            }
        }

        $template = EmailTemplate::where('event_key', $eventKey)->where('is_active', true)->first();

        $subject = $this->interpolate($template?->subject ?? ($variables['subject'] ?? 'Tech Googly Notification'), $variables);
        $bodyContent = $this->interpolate($template?->html_body ?? ($variables['body'] ?? ''), $variables);
        $textBody = $this->interpolate($template?->text_body ?? strip_tags($bodyContent), $variables);

        $renderedHtml = view('emails.layouts.techgoogly', [
            'subject' => $subject,
            'greeting' => $variables['greeting'] ?? "Hello {$recipientName},",
            'bodyHtml' => $bodyContent,
            'ctaText' => $variables['cta_text'] ?? null,
            'ctaUrl' => $variables['cta_url'] ?? null,
            'details' => $variables['details'] ?? [],
            'supportEmail' => config('zoho_cpaas.reply_to', 'info@techgoogly.com'),
        ])->render();

        $ccList = array_values(array_unique(array_filter(array_merge($template?->cc_emails ?? [], $cc))));
        $bccList = array_values(array_unique(array_filter(array_merge($template?->bcc_emails ?? [], $bcc))));

        $log = EmailLog::create([
            'idempotency_key' => $idempotencyKey,
            'event_key' => $eventKey,
            'email_template_id' => $template?->id,
            'recipient_email' => $recipientEmail,
            'recipient_name' => $recipientName,
            'cc_emails' => empty($ccList) ? null : $ccList,
            'bcc_emails' => empty($bccList) ? null : $bccList,
            'subject' => $subject,
            'html_body' => $renderedHtml,
            'text_body' => $textBody,
            'status' => 'queued',
            'attempts' => 0,
            'provider' => 'zoho_cpaas',
            'related_type' => $related?->getMorphClass(),
            'related_id' => $related?->getKey(),
            'sent_by_user_id' => Auth::id(),
            'queued_at' => now(),
        ]);

        SendZohoCpaasEmailJob::dispatch($log->id, $attachments);

        return $log;
    }

    /**
     * Payment notifications must ONLY be triggered after verified server-side confirmation or verified webhook.
     */
    public function queueVerifiedPaymentNotification(
        string $eventKey,
        int $paymentId,
        bool $verifiedServerSide,
        string $recipientEmail,
        string $recipientName,
        array $variables = [],
        ?Model $related = null
    ): ?EmailLog {
        if (!$verifiedServerSide) {
            ActivityLog::record('payment_email_blocked_unverified', 'email', "Blocked unverified payment email ({$eventKey}) for payment #{$paymentId}");
            return null;
        }

        $idempotencyKey = "payment:{$paymentId}:{$eventKey}:" . strtolower(trim($recipientEmail));

        return $this->queueEventEmail(
            $eventKey,
            $recipientEmail,
            $recipientName,
            $variables,
            $idempotencyKey,
            $related
        );
    }

    private function interpolate(string $template, array $variables): string
    {
        foreach ($variables as $key => $value) {
            if (is_scalar($value)) {
                $template = str_replace('{{' . $key . '}}', e((string) $value), $template);
                $template = str_replace('{{ ' . $key . ' }}', e((string) $value), $template);
            }
        }
        return $template;
    }
}
