<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ChannelPartner;
use App\Models\Customer;
use App\Models\EmailLog;
use App\Models\Role;
use App\Models\User;
use App\Services\PortalInvitationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminCustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::with(['user', 'assignedStaff', 'activePartners'])
            ->withCount(['projects', 'activePartners']);

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('customer_code', 'like', "%{$search}%")
                    ->orWhere('company_name', 'like', "%{$search}%")
                    ->orWhere('contact_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($lifecycle = $request->input('lifecycle_stage')) {
            $query->where('lifecycle_stage', $lifecycle);
        }
        if ($approval = $request->input('approval_status')) {
            $query->where('approval_status', $approval);
        }
        if ($loginStatus = $request->input('login_status')) {
            $query->where('login_status', $loginStatus);
        }
        if ($staffId = $request->input('assigned_staff_id')) {
            $query->where('assigned_staff_id', $staffId);
        }
        if ($partnerId = $request->input('partner_id')) {
            $query->whereHas('activePartners', fn ($q) => $q->where('channel_partners.id', $partnerId));
        }

        $customers = $query->latest('id')->paginate(15)->withQueryString();
        $partners = ChannelPartner::orderBy('company_name')->get(['id', 'company_name', 'partner_code']);
        $staffUsers = $this->internalStaffUsers();

        return view('admin.customers.index', compact('customers', 'partners', 'staffUsers'));
    }

    public function create()
    {
        $partners = ChannelPartner::where('status', 'active')->orderBy('company_name')->get();
        $staffUsers = $this->internalStaffUsers();
        return view('admin.customers.create', compact('partners', 'staffUsers'));
    }

    public function store(Request $request, PortalInvitationService $invitations)
    {
        $enableLogin = $request->boolean('enable_login');
        if ($enableLogin && !$request->filled('login_email') && $request->filled('email')) {
            $request->merge(['login_email' => trim((string) $request->input('email'))]);
        }

        $rules = [
            'company_name' => ['nullable', 'string', 'max:255'],
            'industry' => ['nullable', 'string', 'max:120'],
            'contact_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:customers,email'],
            'phone' => ['required', 'string', 'max:30'],
            'alternate_phone' => ['nullable', 'string', 'max:30'],
            'gstin' => ['nullable', 'string', 'max:30'],
            'billing_address' => ['nullable', 'string', 'max:1000'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'lifecycle_stage' => ['nullable', Rule::in(['onboarding', 'active', 'at_risk', 'churned', 'archived'])],
            'assigned_staff_id' => ['nullable', Rule::exists('users', 'id')],
            'partner_id' => ['nullable', Rule::exists('channel_partners', 'id')],
            'enable_login' => ['nullable', 'boolean'],
        ];

        if ($enableLogin) {
            $rules['login_email'] = ['required', 'email', 'max:255', 'unique:users,email'];
            $rules['portal_password'] = ['required', 'string', 'confirmed', Password::min(8)->mixedCase()->numbers()];
        }

        $data = $request->validate($rules, [
            'phone.required' => 'Mobile Number is required.',
            'login_email.required' => 'Customer Login Email is required when portal login is enabled.',
            'login_email.unique' => 'A portal user with this login email already exists.',
            'portal_password.required' => 'Temporary Password is required when portal login is enabled.',
        ]);

        $customer = DB::transaction(function () use ($data, $request, $enableLogin) {
            $userId = null;
            if ($enableLogin) {
                $customerRole = Role::where('slug', 'customer')->firstOrFail();
                $user = User::create([
                    'name' => $data['contact_name'],
                    'email' => $data['login_email'],
                    'phone' => $data['phone'],
                    'role' => $customerRole->name,
                    'status' => 'active',
                    'is_active' => true,
                    'email_verified_at' => now(),
                    'password' => Hash::make($data['portal_password']),
                ]);
                $user->roles()->sync([$customerRole->id]);
                $userId = $user->id;
            }

            $customer = Customer::create([
                'customer_code' => Customer::generateCode(),
                'user_id' => $userId,
                'assigned_staff_id' => $data['assigned_staff_id'] ?? null,
                'company_name' => $data['company_name'] ?? null,
                'industry' => $data['industry'] ?? null,
                'contact_name' => $data['contact_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'alternate_phone' => $data['alternate_phone'] ?? null,
                'gstin' => $data['gstin'] ?? null,
                'billing_address' => $data['billing_address'] ?? null,
                'city' => $data['city'] ?? null,
                'state' => $data['state'] ?? null,
                'country' => $data['country'] ?? null,
                'notes' => $data['notes'] ?? null,
                'login_status' => $enableLogin ? 'active' : 'none',
                'status' => 'active',
                'lifecycle_stage' => $data['lifecycle_stage'] ?? 'onboarding',
                'approval_status' => 'approved',
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
                'created_by_user_id' => $request->user()->id,
            ]);

            if (!empty($data['partner_id'])) {
                $customer->partners()->attach($data['partner_id'], [
                    'relationship_type' => 'primary',
                    'is_active' => true,
                    'assigned_by' => $request->user()->id,
                    'assigned_at' => now(),
                ]);
            }

            return $customer;
        });

        ActivityLog::record('customer_created', 'customers', "Created customer {$customer->customer_code} ({$customer->contact_name})", $customer);

        if (config('zoho_cpaas.enabled')) {
            $emailSvc = app(\App\Services\Email\TransactionalEmailService::class);
            $emailSvc->queueEventEmail(
                'customer_created',
                $customer->email,
                $customer->contact_name,
                [
                    'company_name' => $customer->company_name ?: $customer->contact_name,
                    'customer_code' => $customer->customer_code,
                ],
                'customer-created:' . $customer->id,
                $customer
            );
            $adminEmail = config('zoho_cpaas.admin_alert_email', 'info@techgoogly.com');
            $emailSvc->queueEventEmail(
                'admin_new_customer',
                $adminEmail,
                'Tech Googly Admin',
                [
                    'company_name' => $customer->company_name ?: $customer->contact_name,
                    'customer_code' => $customer->customer_code,
                    'contact_name' => $customer->contact_name,
                ],
                'admin-new-customer:' . $customer->id,
                $customer
            );
        }

        if ($enableLogin && $customer->user) {
            app(\App\Services\Email\AccountCredentialEmailService::class)->queueCredentialEmail(
                $customer->user,
                'Customer',
                $data['portal_password'],
                $customer
            );

            return redirect()->route('admin.customers.show', $customer)
                ->with('success', "Customer {$customer->customer_code} created with active portal login. Credentials email queued.");
        }

        return redirect()->route('admin.customers.show', $customer)->with('success', "Customer {$customer->customer_code} created.");
    }

    public function show(Customer $customer, PortalInvitationService $invitations)
    {
        $customer->load([
            'user',
            'assignedStaff',
            'approver',
            'activePartners',
            'partners' => fn ($q) => $q->orderByDesc('partner_customer.assigned_at'),
            'projects.service',
            'businessNotes.author',
            'businessDocuments.uploader',
        ]);

        $partners = ChannelPartner::where('status', 'active')->orderBy('company_name')->get();
        $staffUsers = $this->internalStaffUsers();
        $activeInvitation = $customer->user ? $invitations->activeInvitationFor($customer->user) : null;

        $activities = ActivityLog::with('user')
            ->where(function ($q) use ($customer) {
                $q->where(function ($sub) use ($customer) {
                    $sub->where('subject_type', $customer->getMorphClass())
                        ->where('subject_id', $customer->id);
                });
                if ($customer->user_id) {
                    $q->orWhere('user_id', $customer->user_id);
                }
            })
            ->latest()
            ->take(25)
            ->get();

        $emailLogs = EmailLog::where('recipient_email', $customer->email)
            ->orWhere(function ($q) use ($customer) {
                $q->where('related_type', $customer->getMorphClass())
                    ->where('related_id', $customer->id);
            })
            ->latest('id')
            ->take(15)
            ->get();

        return view('admin.customers.show', compact('customer', 'partners', 'staffUsers', 'activeInvitation', 'activities', 'emailLogs'));
    }

    public function edit(Customer $customer)
    {
        $staffUsers = $this->internalStaffUsers();
        return view('admin.customers.edit', compact('customer', 'staffUsers'));
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'company_name' => ['nullable', 'string', 'max:255'],
            'industry' => ['nullable', 'string', 'max:120'],
            'contact_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('customers', 'email')->ignore($customer->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'alternate_phone' => ['nullable', 'string', 'max:30'],
            'gstin' => ['nullable', 'string', 'max:30'],
            'billing_address' => ['nullable', 'string', 'max:1000'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'lifecycle_stage' => ['nullable', Rule::in(['onboarding', 'active', 'at_risk', 'churned', 'archived'])],
            'assigned_staff_id' => ['nullable', Rule::exists('users', 'id')],
        ]);

        $customer->update($data);

        ActivityLog::record('customer_updated', 'customers', "Updated customer {$customer->customer_code}", $customer);

        return redirect()->route('admin.customers.show', $customer)->with('success', 'Customer details updated.');
    }

    private function internalStaffUsers()
    {
        return User::where('is_active', true)
            ->whereHas('roles', fn ($q) => $q->whereNotIn('slug', ['partner', 'customer']))
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'role']);
    }

    public function toggleStatus(Customer $customer)
    {
        $newStatus = $customer->status === 'active' ? 'inactive' : 'active';
        $customer->update(['status' => $newStatus]);

        if ($customer->user) {
            $customer->user->forceFill([
                'is_active' => $newStatus === 'active',
                'status' => $newStatus === 'active' ? ($customer->user->invite_accepted_at ? 'active' : 'invited') : 'suspended',
            ])->save();
        }

        ActivityLog::record('customer_status_changed', 'customers', "Customer {$customer->customer_code} marked {$newStatus}", $customer, ['status' => $newStatus]);

        return back()->with('success', "Customer is now {$newStatus}.");
    }

    public function approve(Request $request, Customer $customer)
    {
        $customer->update([
            'approval_status' => 'approved',
            'status' => 'active',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
        ]);

        ActivityLog::record('customer_approved', 'customers', "Approved partner-submitted customer {$customer->customer_code}", $customer);

        return back()->with('success', "Customer {$customer->customer_code} has been approved and activated.");
    }

    public function invite(Request $request, Customer $customer, PortalInvitationService $invitations)
    {
        return $this->issueCustomerInvite($customer, $invitations, $request->boolean('resend'));
    }

    private function issueCustomerInvite(Customer $customer, PortalInvitationService $invitations, bool $forceResend)
    {
        $user = $customer->user;
        if (!$user) {
            $existingUser = User::where('email', $customer->email)->first();
            if ($existingUser) {
                return back()->with('error', "A user account with email {$customer->email} already exists and cannot be auto-linked.");
            }

            $customerRole = Role::where('slug', 'customer')->firstOrFail();
            $user = User::create([
                'name' => $customer->contact_name,
                'email' => $customer->email,
                'phone' => $customer->phone,
                'role' => $customerRole->name,
                'status' => 'invited',
                'is_active' => true,
                'password' => Hash::make(Str::random(32)),
            ]);
            $user->roles()->sync([$customerRole->id]);
            $customer->update(['user_id' => $user->id]);
        }

        $res = $invitations->createAndSend($user, 'customer_invite', 48, $forceResend);
        if (!empty($res['duplicate_blocked'])) {
            return back()->with('error', 'An active invitation already exists for this customer. Use "Resend Invitation" to issue a new token.');
        }

        $customer->update([
            'login_status' => 'invited',
            'login_requested_by_partner' => false,
        ]);

        $msg = "Invitation generated for {$user->email}. Setup link: {$res['setup_url']}";
        if (empty($res['mail_dispatched'])) {
            $msg .= ' (Note: SMTP is not configured; mailer is set to "' . config('mail.default') . '", so email was not delivered externally.)';
        }

        return redirect()->route('admin.customers.show', $customer)->with('success', $msg);
    }

    public function assignPartner(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'partner_id' => ['required', Rule::exists('channel_partners', 'id')],
            'mode' => ['required', Rule::in(['replace_primary', 'add_authorized'])],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($data, $customer, $request) {
            if ($data['mode'] === 'replace_primary') {
                DB::table('partner_customer')
                    ->where('customer_id', $customer->id)
                    ->where('relationship_type', 'primary')
                    ->where('is_active', true)
                    ->update([
                        'is_active' => false,
                        'revoked_at' => now(),
                        'updated_at' => now(),
                    ]);
            } else {
                // Prevent duplicate active row for the same partner
                $alreadyActive = DB::table('partner_customer')
                    ->where('customer_id', $customer->id)
                    ->where('partner_id', $data['partner_id'])
                    ->where('is_active', true)
                    ->exists();
                if ($alreadyActive) {
                    return;
                }
            }

            DB::table('partner_customer')->insert([
                'partner_id' => $data['partner_id'],
                'customer_id' => $customer->id,
                'relationship_type' => $data['mode'] === 'replace_primary' ? 'primary' : 'authorized',
                'notes' => $data['notes'] ?? null,
                'is_active' => true,
                'assigned_by' => $request->user()->id,
                'assigned_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        ActivityLog::record('customer_partner_assigned', 'customers', "Assigned partner #{$data['partner_id']} ({$data['mode']}) to {$customer->customer_code}", $customer, $data);

        $assignedPartner = \App\Models\ChannelPartner::find($data['partner_id']);
        if ($assignedPartner?->email) {
            app(\App\Services\Email\TransactionalEmailService::class)->queueEventEmail(
                'partner_customer_assigned',
                $assignedPartner->email,
                $assignedPartner->contact_name ?: $assignedPartner->company_name,
                [
                    'company_name' => $customer->company_name ?: $customer->contact_name,
                    'customer_code' => $customer->customer_code,
                    'cta_text' => 'View Customer',
                    'cta_url' => route('partner.customers.show', $customer),
                ],
                'partner-customer-assigned:' . $customer->id . ':' . $assignedPartner->id,
                $customer
            );
        }

        return back()->with('success', 'Partner assignment updated while preserving full assignment history.');
    }

    public function revokePartner(Request $request, Customer $customer, int $assignmentId)
    {
        $updated = DB::table('partner_customer')
            ->where('id', $assignmentId)
            ->where('customer_id', $customer->id)
            ->where('is_active', true)
            ->update([
                'is_active' => false,
                'revoked_at' => now(),
                'updated_at' => now(),
            ]);

        if ($updated) {
            ActivityLog::record('customer_partner_revoked', 'customers', "Revoked partner assignment #{$assignmentId} on {$customer->customer_code}", $customer);
        }

        return back()->with('success', 'Partner access revoked (historical record preserved).');
    }
}
