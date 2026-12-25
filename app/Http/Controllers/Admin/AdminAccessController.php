<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\PortalInvitationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminAccessController extends Controller
{
    public function usersIndex()
    {
        $users = User::with(['roles', 'directPermissions'])->orderBy('id')->get();
        $roles = Role::orderBy('id')->get();
        $permissions = Permission::orderBy('module')->orderBy('id')->get()->groupBy('module');

        return view('admin.access.users', compact('users', 'roles', 'permissions'));
    }

    public function storeUser(Request $request, PortalInvitationService $invitations)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'role_slug' => ['required', Rule::exists('roles', 'slug')],
            'password' => ['nullable', 'string', 'min:8'],
            'send_invite' => ['nullable', 'boolean'],
        ]);

        $role = Role::where('slug', $data['role_slug'])->firstOrFail();
        $sendInvite = $request->boolean('send_invite', empty($data['password']));

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'role' => $role->name,
            'status' => $sendInvite ? 'invited' : 'active',
            'is_active' => true,
            'password' => Hash::make($data['password'] ?? Str::random(32)),
        ]);

        $user->roles()->sync([$role->id]);

        ActivityLog::record('user_created', 'rbac', "Created user {$user->email} with role {$role->slug}", $user, ['role' => $role->slug]);

        if ($sendInvite) {
            $invitations->createAndSend($user, 'account_setup');
        }

        return back()->with('success', "User {$user->email} created with role {$role->name}.");
    }

    public function updateUserRoles(Request $request, User $user)
    {
        $data = $request->validate([
            'role_slugs' => ['required', 'array', 'min:1'],
            'role_slugs.*' => ['string', Rule::exists('roles', 'slug')],
            'direct_permissions' => ['nullable', 'array'],
            'direct_permissions.*' => ['integer', Rule::exists('permissions', 'id')],
        ]);

        $roleIds = Role::whereIn('slug', $data['role_slugs'])->pluck('id')->all();
        $primaryRole = Role::whereIn('id', $roleIds)->first();

        $user->roles()->sync($roleIds);
        if ($primaryRole) {
            $user->forceFill(['role' => $primaryRole->name])->save();
        }

        $directSync = [];
        foreach (($data['direct_permissions'] ?? []) as $permId) {
            $directSync[(int) $permId] = ['is_granted' => true];
        }
        $user->directPermissions()->sync($directSync);

        ActivityLog::record(
            'user_roles_updated',
            'rbac',
            "Updated roles/permissions for {$user->email}",
            $user,
            ['roles' => $data['role_slugs'], 'direct_permission_ids' => array_keys($directSync)]
        );

        return back()->with('success', "Updated roles and permissions for {$user->name}.");
    }

    public function toggleUserStatus(Request $request, User $user)
    {
        if ((int) $user->id === (int) $request->user()->id) {
            return back()->with('error', 'You cannot deactivate your own active Admin account.');
        }

        $newActive = !$user->is_active;
        $user->forceFill([
            'is_active' => $newActive,
            'status' => $newActive ? 'active' : 'suspended',
        ])->save();

        ActivityLog::record(
            $newActive ? 'user_activated' : 'user_deactivated',
            'rbac',
            ($newActive ? 'Activated' : 'Deactivated') . " user {$user->email}",
            $user
        );

        return back()->with('success', "User {$user->name} is now " . ($newActive ? 'active' : 'suspended') . '.');
    }

    public function sendUserInvite(User $user, PortalInvitationService $invitations)
    {
        $res = $invitations->createAndSend($user, 'account_setup');
        return back()->with('success', "Invitation generated for {$user->email}. Setup URL: {$res['setup_url']}");
    }

    public function rolesIndex()
    {
        $roles = Role::with('permissions')->orderBy('id')->get();
        $permissions = Permission::orderBy('module')->orderBy('id')->get()->groupBy('module');

        return view('admin.access.roles', compact('roles', 'permissions'));
    }

    public function updateRolePermissions(Request $request, Role $role)
    {
        $data = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', Rule::exists('permissions', 'id')],
        ]);

        $permIds = array_map('intval', $data['permissions'] ?? []);
        $role->permissions()->sync($permIds);

        ActivityLog::record(
            'role_permissions_updated',
            'rbac',
            "Updated permissions for role {$role->slug}",
            $role,
            ['permission_count' => count($permIds)]
        );

        return back()->with('success', "Updated permissions for role {$role->name}.");
    }

    public function activityLogs()
    {
        $logs = ActivityLog::with('user')->latest()->paginate(40);
        return view('admin.access.activity-logs', compact('logs'));
    }
}
