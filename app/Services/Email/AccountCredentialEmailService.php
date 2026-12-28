<?php

namespace App\Services\Email;

use App\Jobs\SendZohoCpaasEmailJob;
use App\Models\EmailLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AccountCredentialEmailService
{
    public const PASSWORD_PLACEHOLDER = '__TG_ENCRYPTED_INITIAL_PASSWORD__';

    /**
     * Queue a role-specific credential email with the initial password encrypted
     * in EmailLog.encrypted_credential_payload and never stored in plaintext in
     * email_logs.html_body, text_body, activity_logs, or queue job payloads.
     */
    public function queueCredentialEmail(
        User $user,
        string $accountType,
        string $initialPassword,
        ?Model $related = null
    ): ?EmailLog {
        $idempotencyKey = 'account-credentials:' . $user->id . ':' . strtolower(trim($user->email));
        $existing = EmailLog::where('idempotency_key', $idempotencyKey)->first();
        if ($existing) {
            return $existing;
        }

        // Always use the unified public portal login URL; never expose the secret Admin URL.
        $portalLoginUrl = route('login');
        $supportEmail = config('zoho_cpaas.reply_to', 'info@techgoogly.com');

        $subject = "Your Tech Googly {$accountType} Portal Account Credentials";

        $bodyHtml = '<p>Your Tech Googly <strong>' . e($accountType) . '</strong> portal account has been created.</p>'
            . '<p>Use the credentials below to sign in immediately at the Tech Googly Portal:</p>'
            . '<p><strong>Login Instructions:</strong> Visit the Portal Login URL below, enter your Login Email and Initial Password, and sign in. '
            . 'You may optionally change your password anytime from your account profile after signing in.</p>'
            . '<p style="color:#B45309;font-size:12px;"><strong>Security Notice:</strong> Please keep these credentials private and do not share them with anyone.</p>';

        $details = [
            'Account Holder' => $user->name,
            'Account Type' => $accountType,
            'Portal Login URL' => $portalLoginUrl,
            'Login Email' => $user->email,
            'Initial Password' => self::PASSWORD_PLACEHOLDER,
            'Support Contact' => $supportEmail,
        ];

        $renderedHtml = view('emails.layouts.techgoogly', [
            'subject' => $subject,
            'greeting' => "Hello {$user->name},",
            'bodyHtml' => $bodyHtml,
            'ctaText' => 'Sign In to Portal',
            'ctaUrl' => $portalLoginUrl,
            'details' => $details,
            'supportEmail' => $supportEmail,
        ])->render();

        $textBody = "Hello {$user->name},\n\n"
            . "Your Tech Googly {$accountType} portal account is ready.\n"
            . "Portal Login URL: {$portalLoginUrl}\n"
            . "Login Email: {$user->email}\n"
            . "Initial Password: " . self::PASSWORD_PLACEHOLDER . "\n\n"
            . "You may change your password after signing in. Keep your credentials private.\n";

        $log = EmailLog::create([
            'idempotency_key' => $idempotencyKey,
            'event_key' => 'account_credentials',
            'recipient_email' => $user->email,
            'recipient_name' => $user->name,
            'subject' => $subject,
            'html_body' => $renderedHtml,
            'text_body' => $textBody,
            'encrypted_credential_payload' => [
                'initial_password' => $initialPassword,
            ],
            'status' => 'queued',
            'attempts' => 0,
            'provider' => 'zoho_cpaas',
            'related_type' => $related?->getMorphClass() ?? $user->getMorphClass(),
            'related_id' => $related?->getKey() ?? $user->id,
            'sent_by_user_id' => Auth::id(),
            'queued_at' => now(),
        ]);

        SendZohoCpaasEmailJob::dispatch($log->id);

        return $log;
    }
}
