<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use App\Models\UserInvitation;
use App\Notifications\PortalInvitationNotification;
use App\Services\Email\TransactionalEmailService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PortalInvitationService
{
    public function activeInvitationFor(User $user): ?UserInvitation
    {
        return UserInvitation::where('user_id', $user->id)
            ->whereNull('accepted_at')
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();
    }

    public function createAndSend(
        User $user,
        string $purpose = 'account_setup',
        int $expiresHours = 48,
        bool $forceResend = false
    ): array {
        $existing = $this->activeInvitationFor($user);
        if ($existing && !$forceResend) {
            return [
                'invitation' => $existing,
                'token' => null,
                'setup_url' => null,
                'mail_dispatched' => false,
                'duplicate_blocked' => true,
            ];
        }

        // Invalidate any prior unused invitations for this user when issuing a fresh/resent invite
        UserInvitation::where('user_id', $user->id)
            ->whereNull('accepted_at')
            ->update(['expires_at' => now()]);

        $plainToken = Str::random(64);
        $tokenHash = hash('sha256', $plainToken);

        $invitation = UserInvitation::create([
            'user_id' => $user->id,
            'email' => $user->email,
            'token_hash' => $tokenHash,
            'purpose' => $purpose,
            'expires_at' => now()->addHours($expiresHours),
            'invited_by' => Auth::id(),
        ]);

        $user->forceFill([
            'invited_at' => now(),
            'status' => ($user->status === 'active' && $user->invite_accepted_at) ? 'active' : 'invited',
        ])->save();

        $setupUrl = route('portal.setup-password', ['token' => $plainToken]);
        $roleLabel = $user->isPartner() ? 'Partner' : ($user->isCustomer() ? 'Client' : 'Staff');
        $companyName = $user->customer?->company_name ?: ($user->partner?->company_name ?? null);
        $supportEmail = \App\Models\SiteSetting::where('group', 'general')->where('key', 'contact_email')->value('value')
            ?: config('zoho_cpaas.reply_to', 'info@techgoogly.com');

        $details = array_filter([
            'Account Holder' => $user->name,
            'Company' => $companyName,
            'Portal Login URL' => route('login'),
            'Link Expires' => $invitation->expires_at->format('d M Y, h:i A') . " ({$expiresHours} hours)",
            'Support Contact' => $supportEmail,
        ]);

        $mailDispatched = false;
        $smtpConfigured = config('mail.default') !== 'log';
        if (config('zoho_cpaas.enabled')) {
            app(TransactionalEmailService::class)->queueEventEmail(
                'account_invitation',
                $user->email,
                $user->name,
                [
                    'role_label' => $roleLabel,
                    'expires_hours' => $expiresHours,
                    'company_name' => $companyName ?? '',
                    'portal_url' => route('login'),
                    'cta_text' => 'Set Up Your Password',
                    'cta_url' => $setupUrl,
                    'details' => $details,
                ],
                'invite:' . $invitation->id,
                $invitation
            );
            $mailDispatched = true;
        } else {
            try {
                $user->notify(new PortalInvitationNotification($setupUrl, $roleLabel, $expiresHours));
                $mailDispatched = $smtpConfigured;
            } catch (\Throwable $e) {
                ActivityLog::record('invitation_email_failed', 'auth', 'Failed to dispatch invitation email for user #' . $user->id . ': ' . $e->getMessage(), $user);
            }
        }

        ActivityLog::record('invitation_created', 'auth', "Created {$purpose} invitation for {$user->email}", $user, [
            'purpose' => $purpose,
            'mail_dispatched' => $mailDispatched,
            'smtp_configured' => $smtpConfigured,
        ]);

        return [
            'invitation' => $invitation,
            'token' => $plainToken,
            'setup_url' => $setupUrl,
            'mail_dispatched' => $mailDispatched,
            'duplicate_blocked' => false,
        ];
    }
}
