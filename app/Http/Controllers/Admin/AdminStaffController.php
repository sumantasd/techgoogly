<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\StaffProfile;
use App\Models\User;
use App\Services\PortalInvitationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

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
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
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
            'send_invite' => ['nullable', 'boolean'],
        ]);

        $role = Role::where('slug', $data['role_slug'])->firstOrFail();
        $sendInvite = $request->boolean('send_invite', true);

        [$user, $staff] = DB::transaction(function () use ($data, $role, $sendInvite) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'role' => $role->name,
                'status' => $sendInvite ? 'invited' : 'active',
                'is_active' => in_array($data['employment_status'], ['active', 'probation', 'on_leave'], true),
                'password' => Hash::make(Str::random(32)),
            ]);
            $user->roles()->sync([$role->id]);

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
