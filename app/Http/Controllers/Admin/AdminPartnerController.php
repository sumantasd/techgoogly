<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ChannelPartner;
use App\Models\EmailLog;
use App\Models\Role;
use App\Models\User;
use App\Services\Email\AccountCredentialEmailService;
use App\Services\PortalInvitationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminPartnerController extends Controller
{
    public function index(Request $request)
    {
        $query = ChannelPartner::with(['user'])
            ->withCount(['activeCustomers', 'projects']);

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('partner_code', 'like', "%{$search}%")
                    ->orWhere('company_name', 'like', "%{$search}%")
                    ->orWhere('contact_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($verification = $request->input('verification_status')) {
            $query->where('verification_status', $verification);
        }

        $partners = $query->latest('id')->paginate(15)->withQueryString();

        return view('admin.partners.index', compact('partners'));
    }

    public function create()
    {
        return view('admin.partners.create');
    }

    public function store(Request $request, PortalInvitationService $invitations)
    {
        $enableLogin = $request->boolean('enable_login') || $request->boolean('send_invite');
        if ($enableLogin && !$request->filled('login_email') && $request->filled('email')) {
            $request->merge(['login_email' => trim((string) $request->input('email'))]);
        }

        $rules = [
            'company_name' => ['required', 'string', 'max:255'],
            'contact_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:channel_partners,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'pan_gstin' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:1000'],
            'address_line_1' => ['nullable', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'pin_code' => ['nullable', 'string', 'max:20'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'can_request_customer_login' => ['nullable', 'boolean'],
            'commission_type' => ['nullable', Rule::in(['none', 'percentage', 'fixed'])],
            'commission_rate' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'commission_notes' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'enable_login' => ['nullable', 'boolean'],
            'send_invite' => ['nullable', 'boolean'],
        ];

        $hasPassword = $request->filled('portal_password');
        if ($enableLogin && ($request->boolean('enable_login') || $hasPassword)) {
            $rules['login_email'] = ['required', 'email', 'max:255', 'unique:users,email'];
            $rules['portal_password'] = ['required', 'string', 'confirmed', Password::min(8)->mixedCase()->numbers()];
        }

        $data = $request->validate($rules, [
            'login_email.unique' => 'A portal user with this login email already exists.',
        ]);

        $composedAddress = $data['address'] ?? collect([
            $data['address_line_1'] ?? null,
            $data['address_line_2'] ?? null,
            !empty($data['pin_code']) ? 'PIN: ' . $data['pin_code'] : null,
        ])->filter()->implode(', ');

        [$partner, $createdUser] = DB::transaction(function () use ($data, $request, $composedAddress, $hasPassword) {
            $user = null;
            if ($request->boolean('enable_login') && $hasPassword) {
                $partnerRole = Role::where('slug', 'partner')->firstOrFail();
                $user = User::create([
                    'name' => $data['contact_name'],
                    'email' => $data['login_email'],
                    'phone' => $data['phone'] ?? null,
                    'role' => $partnerRole->name,
                    'status' => 'active',
                    'is_active' => true,
                    'email_verified_at' => now(),
                    'password' => Hash::make($data['portal_password']),
                ]);
                $user->roles()->sync([$partnerRole->id]);
            }

            $partnerCode = ChannelPartner::generateCode();
            $partner = ChannelPartner::create([
                'user_id' => $user?->id,
                'partner_code' => $partnerCode,
                'referral_code' => ChannelPartner::generateReferralCode($partnerCode),
                'company_name' => $data['company_name'],
                'contact_name' => $data['contact_name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'pan_gstin' => $data['pan_gstin'] ?? null,
                'address' => $composedAddress ?: null,
                'city' => $data['city'] ?? null,
                'state' => $data['state'] ?? null,
                'country' => $data['country'] ?? null,
                'website_url' => $data['website_url'] ?? null,
                'can_request_customer_login' => $request->boolean('can_request_customer_login'),
                'commission_type' => $data['commission_type'] ?? 'none',
                'commission_rate' => $data['commission_rate'] ?? 0,
                'commission_notes' => $data['commission_notes'] ?? null,
                'notes' => $data['notes'] ?? null,
                'status' => 'active',
                'verification_status' => 'verified',
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
                'created_by' => $request->user()->id,
            ]);

            return [$partner, $user];
        });

        ActivityLog::record('partner_created', 'partners', "Created channel partner {$partner->partner_code} ({$partner->company_name})", $partner);

        if (config('zoho_cpaas.enabled')) {
            app(\App\Services\Email\TransactionalEmailService::class)->queueEventEmail(
                'partner_created',
                $partner->email,
                $partner->contact_name,
                [
                    'company_name' => $partner->company_name,
                    'partner_code' => $partner->partner_code,
                ],
                'partner-created:' . $partner->id,
                $partner
            );
        }

        if ($createdUser && $hasPassword) {
            app(AccountCredentialEmailService::class)->queueCredentialEmail(
                $createdUser,
                'Channel Partner',
                $data['portal_password'],
                $partner
            );

            return redirect()->route('admin.partners.show', $partner)
                ->with('success', "Channel Partner {$partner->partner_code} created with active portal login. Credentials email queued.");
        }

        if ($request->boolean('send_invite')) {
            return $this->issuePartnerInvite($partner, $invitations, false);
        }

        return redirect()->route('admin.partners.show', $partner)->with('success', "Channel Partner {$partner->partner_code} created.");
    }

    public function show(ChannelPartner $partner, PortalInvitationService $invitations)
    {
        $partner->load([
            'user',
            'verifier',
            'activeCustomers',
            'projects.customer',
            'businessNotes.author',
            'businessDocuments.uploader',
        ]);

        $activeInvitation = $partner->user ? $invitations->activeInvitationFor($partner->user) : null;

        $activities = ActivityLog::with('user')
            ->where(function ($q) use ($partner) {
                $q->where(function ($sub) use ($partner) {
                    $sub->where('subject_type', $partner->getMorphClass())
                        ->where('subject_id', $partner->id);
                });
                if ($partner->user_id) {
                    $q->orWhere('user_id', $partner->user_id);
                }
            })
            ->latest()
            ->take(25)
            ->get();

        $emailLogs = EmailLog::where('recipient_email', $partner->email)
            ->orWhere(function ($q) use ($partner) {
                $q->where('related_type', $partner->getMorphClass())
                    ->where('related_id', $partner->id);
            })
            ->latest('id')
            ->take(15)
            ->get();

        return view('admin.partners.show', compact('partner', 'activeInvitation', 'activities', 'emailLogs'));
    }

    public function edit(ChannelPartner $partner)
    {
        return view('admin.partners.edit', compact('partner'));
    }

    public function update(Request $request, ChannelPartner $partner)
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'contact_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('channel_partners', 'email')->ignore($partner->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'pan_gstin' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:1000'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'can_request_customer_login' => ['nullable', 'boolean'],
            'commission_type' => ['nullable', Rule::in(['none', 'percentage', 'fixed'])],
            'commission_rate' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'commission_notes' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $data['can_request_customer_login'] = $request->boolean('can_request_customer_login');
        if (empty($partner->referral_code)) {
            $data['referral_code'] = ChannelPartner::generateReferralCode($partner->partner_code);
        }
        $partner->update($data);

        ActivityLog::record('partner_updated', 'partners', "Updated channel partner {$partner->partner_code}", $partner);

        return redirect()->route('admin.partners.show', $partner)->with('success', 'Channel Partner details updated.');
    }

    public function verify(Request $request, ChannelPartner $partner)
    {
        $partner->update([
            'verification_status' => 'verified',
            'status' => 'active',
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
            'referral_code' => $partner->referral_code ?: ChannelPartner::generateReferralCode($partner->partner_code),
        ]);

        ActivityLog::record('partner_verified', 'partners', "Verified channel partner {$partner->partner_code}", $partner);

        return back()->with('success', "Partner {$partner->partner_code} has been verified.");
    }

    public function reject(Request $request, ChannelPartner $partner)
    {
        $partner->update([
            'verification_status' => 'rejected',
            'status' => 'inactive',
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);

        ActivityLog::record('partner_rejected', 'partners', "Rejected channel partner {$partner->partner_code}", $partner);

        return back()->with('success', "Partner {$partner->partner_code} marked as rejected.");
    }

    public function toggleStatus(ChannelPartner $partner)
    {
        $newStatus = $partner->status === 'active' ? 'inactive' : 'active';
        $partner->update(['status' => $newStatus]);

        if ($partner->user) {
            $partner->user->forceFill([
                'is_active' => $newStatus === 'active',
                'status' => $newStatus === 'active' ? ($partner->user->invite_accepted_at ? 'active' : 'invited') : 'suspended',
            ])->save();
        }

        ActivityLog::record('partner_status_changed', 'partners', "Channel Partner {$partner->partner_code} marked {$newStatus}", $partner, ['status' => $newStatus]);

        return back()->with('success', "Channel Partner is now {$newStatus}.");
    }

    public function invite(Request $request, ChannelPartner $partner, PortalInvitationService $invitations)
    {
        return $this->issuePartnerInvite($partner, $invitations, $request->boolean('resend'));
    }

    private function issuePartnerInvite(ChannelPartner $partner, PortalInvitationService $invitations, bool $forceResend)
    {
        $user = $partner->user;
        if (!$user) {
            $existingUser = User::where('email', $partner->email)->first();
            if ($existingUser) {
                return back()->with('error', "A user account with email {$partner->email} already exists and cannot be auto-linked.");
            }

            $partnerRole = Role::where('slug', 'partner')->firstOrFail();
            $user = User::create([
                'name' => $partner->contact_name,
                'email' => $partner->email,
                'phone' => $partner->phone,
                'role' => $partnerRole->name,
                'status' => 'invited',
                'is_active' => true,
                'password' => Hash::make(Str::random(32)),
            ]);
            $user->roles()->sync([$partnerRole->id]);
            $partner->update(['user_id' => $user->id]);
        }

        $res = $invitations->createAndSend($user, 'partner_invite', 48, $forceResend);
        if (!empty($res['duplicate_blocked'])) {
            return back()->with('error', 'An active invitation already exists for this partner. Use "Resend Invitation" to issue a new token.');
        }

        $msg = "Invitation generated for {$partner->email}. Setup link: {$res['setup_url']}";
        if (empty($res['mail_dispatched'])) {
            $msg .= ' (Note: SMTP is not configured; mailer is set to "' . config('mail.default') . '", so email was not delivered externally.)';
        }

        return redirect()->route('admin.partners.show', $partner)->with('success', $msg);
    }
}
