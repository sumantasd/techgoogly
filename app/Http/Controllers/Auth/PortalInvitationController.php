<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\UserInvitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PortalInvitationController extends Controller
{
    public function showSetupForm(string $token)
    {
        $invitation = UserInvitation::with('user')
            ->where('token_hash', hash('sha256', $token))
            ->first();

        if (!$invitation || !$invitation->isValid() || !$invitation->user) {
            return view('auth.setup-password', [
                'valid' => false,
                'token' => $token,
                'email' => null,
            ]);
        }

        return view('auth.setup-password', [
            'valid' => true,
            'token' => $token,
            'email' => $invitation->email,
            'userName' => $invitation->user->name,
        ]);
    }

    public function completeSetup(Request $request)
    {
        $request->validate([
            'token' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $invitation = UserInvitation::with('user')
            ->where('token_hash', hash('sha256', $request->token))
            ->first();

        if (!$invitation || !$invitation->isValid() || !$invitation->user) {
            return back()->withErrors([
                'token' => 'This invitation link is invalid or has already expired.',
            ]);
        }

        $user = $invitation->user;
        $user->forceFill([
            'password' => Hash::make($request->password),
            'status' => 'active',
            'is_active' => true,
            'email_verified_at' => $user->email_verified_at ?? now(),
            'invite_accepted_at' => now(),
        ])->save();

        $invitation->forceFill(['accepted_at' => now()])->save();

        if ($user->customer) {
            $user->customer->update(['login_status' => 'active']);
        }

        ActivityLog::record('invitation_accepted', 'auth', 'Account setup completed via invitation for ' . $user->email, $user, [], $user->id);

        if (config('zoho_cpaas.enabled')) {
            app(\App\Services\Email\TransactionalEmailService::class)->queueEventEmail(
                'password_setup_completed',
                $user->email,
                $user->name,
                ['cta_text' => 'Sign In to Portal', 'cta_url' => route('login')],
                'pw-setup:' . $invitation->id,
                $user
            );
        }

        return redirect()->route('login')->with('status', 'Your password has been set. Please sign in to access your portal.');
    }
}
