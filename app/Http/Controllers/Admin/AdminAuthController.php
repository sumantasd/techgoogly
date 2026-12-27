<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use App\Notifications\PortalPasswordResetNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminAuthController extends Controller
{
    public function showLoginForm(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->isActiveAccount()) {
                return redirect()->route($user->dashboardRouteName());
            }
            Auth::logout();
        }

        if ($request->routeIs('admin.login')) {
            return view('admin.login');
        }

        return view('auth.portal-login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            if (!$user->isActiveAccount()) {
                ActivityLog::record('login_blocked_inactive', 'auth', 'Blocked login for inactive/suspended user: ' . $user->email, $user, [], $user->id);
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Your account is currently inactive or suspended. Please contact Tech Googly Support.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();
            $user->forceFill(['last_login_at' => now()])->save();

            ActivityLog::record('login_success', 'auth', 'User signed in: ' . $user->email, $user, ['role' => $user->normalizedLegacyRole() ?? 'user'], $user->id);

            $defaultRoute = route($user->dashboardRouteName());
            return redirect()->intended($defaultRoute);
        }

        ActivityLog::record(
            'login_failed',
            'auth',
            'Failed login attempt for email: ' . $request->input('email'),
            null,
            ['email' => $request->input('email')],
            null,
            false
        );

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        $isAdminPortal = $request->routeIs('admin.logout')
            || ($user && in_array($user->normalizedLegacyRole(), ['admin', 'staff'], true));

        if ($user) {
            ActivityLog::record('logout', 'auth', 'User signed out: ' . $user->email, $user, [], $user->id);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($isAdminPortal && \Illuminate\Support\Facades\Route::has('admin.login')) {
            return redirect()->route('admin.login');
        }

        return redirect()->route('login');
    }

    public function showForgotPasswordForm()
    {
        return view('admin.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if ($user && $user->isActiveAccount()) {
            $token = Str::random(64);
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $user->email],
                ['token' => Hash::make($token), 'created_at' => now()]
            );

            $resetUrl = route('admin.password.reset', ['token' => $token, 'email' => $user->email]);
            if (config('zoho_cpaas.enabled')) {
                app(\App\Services\Email\TransactionalEmailService::class)->queueEventEmail(
                    'password_reset_requested',
                    $user->email,
                    $user->name,
                    [
                        'expires_minutes' => 60,
                        'cta_text' => 'Reset Password',
                        'cta_url' => $resetUrl,
                    ],
                    'pw-reset:' . $user->id . ':' . now()->format('YmdHi'),
                    $user
                );
                ActivityLog::record('password_reset_requested', 'auth', 'Password reset email queued via Zoho CPaaS for ' . $user->email, $user, [], $user->id);
            } else {
                try {
                    $user->notify(new PortalPasswordResetNotification($resetUrl, 60));
                    ActivityLog::record('password_reset_requested', 'auth', 'Password reset email dispatched for ' . $user->email, $user, [], $user->id);
                } catch (\Throwable $e) {
                    ActivityLog::record('password_reset_email_failed', 'auth', 'Failed to send password reset email for ' . $user->email, $user, [], $user->id);
                }
            }
        }

        return back()->with('status', 'If an account exists with that email, a password reset link has been dispatched.');
    }

    public function showResetPasswordForm(Request $request, ?string $token = null)
    {
        return view('admin.reset-password', ['token' => $token, 'email' => $request->email]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:8',
        ]);

        $record = DB::table('password_reset_tokens')->where('email', $request->email)->first();

        if (!$record) {
            return back()->withErrors(['email' => 'Invalid password reset token or email address.']);
        }

        if ($record->created_at && Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->withErrors(['email' => 'This password reset link has expired. Please request a new one.']);
        }

        if (Hash::check($request->token, $record->token)) {
            $user = User::where('email', $request->email)->first();
            if ($user) {
                $user->update(['password' => Hash::make($request->password)]);
                DB::table('password_reset_tokens')->where('email', $request->email)->delete();

                ActivityLog::record('password_reset_completed', 'auth', 'Password reset completed for ' . $user->email, $user, [], $user->id);

                $redirectRoute = (in_array($user->normalizedLegacyRole(), ['admin', 'staff'], true) && \Illuminate\Support\Facades\Route::has('admin.login'))
                    ? 'admin.login'
                    : 'login';

                return redirect()->route($redirectRoute)->with('status', 'Password reset successfully! Please sign in with your new credentials.');
            }
        }

        return back()->withErrors(['email' => 'Invalid password reset token or email address.']);
    }
}
