<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\StaffProfile;
use App\Models\User;
use App\Services\Email\AccountCredentialEmailService;
use App\Services\PortalInvitationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminStaffController extends Controller
{
    public function index(Request $request)
    {
        $query = StaffProfile::with(['user.roles', 'reportingTo'])
            ->withCount('assignedCustomers');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('employee_code', 'like', "%{$search}%")
                    ->orWhere('department', 'like', "%{$search}%")
                    ->orWhere('designation', 'like', "%{$search}%")
                    ->orWhere('work_email', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->input('employment_status')) {
            $query->where('employment_status', $status);
        }
        if ($dept = $request->input('department')) {
            $query->where('department', $dept);
        }

        $staffList = $query->latest('id')->paginate(15)->withQueryString();
        $departments = StaffProfile::whereNotNull('department')->distinct()->orderBy('department')->pluck('department');

        return view('admin.staff.index', compact('staffList', 'departments'));
    }

    public function create()
    {
        $roles = Role::whereNotIn('slug', ['partner', 'customer'])->orderBy('id')->get();
        $managers = User::where('is_active', true)
            ->whereHas('roles', fn ($q) => $q->whereNotIn('slug', ['partner', 'customer']))
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view('admin.staff.create', compact('roles', 'managers'));
    }

    public function store(Request $request, PortalInvitationService $invitations)
    {
        $enableLogin = $request->boolean('enable_login', true);
        if (!$request->filled('login_email') && $request->filled('email')) {
            $request->merge(['login_email' => trim((string) $request->input('email'))]);
        }

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'login_email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'role_slug' => ['required', Rule::exists('roles', 'slug')->whereNotIn('slug', ['partner', 'customer'])],
            'department' => ['nullable', 'string', 'max:120'],
            'designation' => ['nullable', 'string', 'max:120'],
            'joining_date' => ['nullable', 'date'],
            'employment_status' => ['required', Rule::in(['active', 'probation', 'on_leave', 'resigned', 'terminated'])],
            'work_email' => ['nullable', 'email', 'max:255'],
            'emergency_contact' => ['nullable', 'string', 'max:120'],
            'reporting_to_user_id' => ['nullable', Rule::exists('users', 'id')],
            'responsibilities' => ['nullable', 'string', 'max:3000'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'enable_login' => ['nullable', 'boolean'],
            'send_invite' => ['nullable', 'boolean'],
        ];

        $hasPassword = $request->filled('portal_password');
        if ($enableLogin || $hasPassword) {
            $rules['portal_password'] = ['required', 'string', 'confirmed', Password::min(8)->mixedCase()->numbers()];
        }

        $data = $request->validate($rules, [
            'login_email.unique' => 'A portal user with this login email already exists.',
        ]);

        $role = Role::where('slug', $data['role_slug'])->firstOrFail();
        $staffBaseRole = Role::where('slug', 'staff')->first();
        $sendInvite = !$hasPassword && $request->boolean('send_invite');

        [$user, $staff] = DB::transaction(function () use ($data, $role, $staffBaseRole, $sendInvite, $hasPassword) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['login_email'],
                'phone' => $data['phone'] ?? null,
                'role' => $role->name,
                'status' => $hasPassword ? 'active' : ($sendInvite ? 'invited' : 'active'),
                'is_active' => in_array($data['employment_status'], ['active', 'probation', 'on_leave'], true),
                'email_verified_at' => $hasPassword ? now() : null,
                'password' => Hash::make($hasPassword ? $data['portal_password'] : Str::random(32)),
            ]);

            $roleIds = [$role->id];
            if ($staffBaseRole && !in_array($role->slug, ['admin', 'super_admin', 'staff'], true)) {
                $roleIds[] = $staffBaseRole->id;
            }
            $user->roles()->sync(array_values(array_unique($roleIds)));

            $staff = StaffProfile::create([
                'user_id' => $user->id,
                'employee_code' => StaffProfile::generateCode(),
                'department' => $data['department'] ?? null,
                'designation' => $data['designation'] ?? $role->name,
                'joining_date' => $data['joining_date'] ?? now()->toDateString(),
                'employment_status' => $data['employment_status'],
                'work_email' => $data['work_email'] ?? $data['email'],
                'phone' => $data['phone'] ?? null,
                'emergency_contact' => $data['emergency_contact'] ?? null,
                'reporting_to_user_id' => $data['reporting_to_user_id'] ?? null,
                'responsibilities' => $data['responsibilities'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            return [$user, $staff];
        });

        ActivityLog::record('staff_created', 'staff', "Created staff profile {$staff->employee_code} ({$user->name})", $staff, ['role' => $role->slug]);

        if ($hasPassword) {
            app(AccountCredentialEmailService::class)->queueCredentialEmail(
                $user,
                'Staff',
                $data['portal_password'],
                $staff
            );

            return redirect()->route('admin.staff.show', $staff)
                ->with('success', "Staff member {$staff->employee_code} created. Credentials email queued.");
        }

        if ($sendInvite) {
            $invitations->createAndSend($user, 'account_setup');
        }

        return redirect()->route('admin.staff.show', $staff)->with('success', "Staff member {$staff->employee_code} created.");
    }

    public function show(StaffProfile $staff)
    {
        $staff->load([
            'user.roles',
            'reportingTo',
            'assignedCustomers',
            'businessNotes.author',
            'businessDocuments.uploader',
        ]);

        $activities = ActivityLog::with('user')
            ->where(function ($q) use ($staff) {
                $q->where(function ($sub) use ($staff) {
                    $sub->where('subject_type', $staff->getMorphClass())
                        ->where('subject_id', $staff->id);
                })->orWhere('user_id', $staff->user_id);
            })
            ->latest()
            ->take(25)
            ->get();

        return view('admin.staff.show', compact('staff', 'activities'));
    }

    public function edit(StaffProfile $staff)
    {
        $staff->load('user.roles');
        $roles = Role::whereNotIn('slug', ['partner', 'customer'])->orderBy('id')->get();
        $managers = User::where('is_active', true)
            ->where('id', '!=', $staff->user_id)
            ->whereHas('roles', fn ($q) => $q->whereNotIn('slug', ['partner', 'customer']))
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return view('admin.staff.edit', compact('staff', 'roles', 'managers'));
    }

    public function update(Request $request, StaffProfile $staff)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'role_slug' => ['required', Rule::exists('roles', 'slug')->whereNotIn('slug', ['partner', 'customer'])],
            'department' => ['nullable', 'string', 'max:120'],
            'designation' => ['nullable', 'string', 'max:120'],
            'joining_date' => ['nullable', 'date'],
            'employment_status' => ['required', Rule::in(['active', 'probation', 'on_leave', 'resigned', 'terminated'])],
            'work_email' => ['nullable', 'email', 'max:255'],
            'emergency_contact' => ['nullable', 'string', 'max:120'],
            'reporting_to_user_id' => ['nullable', Rule::exists('users', 'id')],
            'responsibilities' => ['nullable', 'string', 'max:3000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $role = Role::where('slug', $data['role_slug'])->firstOrFail();

        DB::transaction(function () use ($data, $staff, $role) {
            $isActive = in_array($data['employment_status'], ['active', 'probation', 'on_leave'], true);

            $staff->user->forceFill([
                'name' => $data['name'],
                'phone' => $data['phone'] ?? null,
                'role' => $role->name,
                'is_active' => $isActive,
                'status' => $isActive ? ($staff->user->invite_accepted_at ? 'active' : 'invited') : 'suspended',
            ])->save();

            $staff->user->roles()->sync([$role->id]);

            $staff->update([
                'department' => $data['department'] ?? null,
                'designation' => $data['designation'] ?? null,
                'joining_date' => $data['joining_date'] ?? null,
                'employment_status' => $data['employment_status'],
                'work_email' => $data['work_email'] ?? null,
                'phone' => $data['phone'] ?? null,
                'emergency_contact' => $data['emergency_contact'] ?? null,
                'reporting_to_user_id' => $data['reporting_to_user_id'] ?? null,
                'responsibilities' => $data['responsibilities'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);
        });

        ActivityLog::record('staff_updated', 'staff', "Updated staff profile {$staff->employee_code}", $staff);

        return redirect()->route('admin.staff.show', $staff)->with('success', 'Staff profile updated.');
    }

    public function toggleStatus(Request $request, StaffProfile $staff)
    {
        if ((int) $staff->user_id === (int) $request->user()->id) {
            return back()->with('error', 'You cannot deactivate your own active account.');
        }

        $newEmployment = in_array($staff->employment_status, ['active', 'probation', 'on_leave'], true)
            ? 'resigned'
            : 'active';

        $isActive = $newEmployment === 'active';

        $staff->update(['employment_status' => $newEmployment]);
        $staff->user->forceFill([
            'is_active' => $isActive,
            'status' => $isActive ? ($staff->user->invite_accepted_at ? 'active' : 'invited') : 'suspended',
        ])->save();

        ActivityLog::record('staff_status_changed', 'staff', "Staff {$staff->employee_code} status changed to {$newEmployment}", $staff);

        return back()->with('success', "Staff employment status updated to {$newEmployment}.");
    }
}
