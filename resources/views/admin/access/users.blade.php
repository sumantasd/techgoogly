@extends('admin.layouts.app')

@section('title', 'Users & Access Control')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Users &amp; Access Control</h1>
            <p class="text-sm text-slate-500">Manage Admin, Staff, Partner, and Customer accounts, role assignments, and invitations.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.access.roles.index') }}" class="px-4 py-2 rounded-xl bg-white border border-[#E8ECF3] text-xs font-bold text-[#0B1F3A] hover:border-[#F4511E] transition">Roles &amp; Permissions</a>
            <a href="{{ route('admin.access.activity-logs') }}" class="px-4 py-2 rounded-xl bg-white border border-[#E8ECF3] text-xs font-bold text-[#0B1F3A] hover:border-[#F4511E] transition">Security Logs</a>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <!-- Create User Card -->
    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm">
        <h2 class="text-base font-extrabold text-[#0B1F3A] mb-4">Create User / Send Portal Invitation</h2>
        <form method="POST" action="{{ route('admin.access.users.store') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Full Name</label>
                <input type="text" name="name" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Email</label>
                <input type="email" name="email" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Role</label>
                <select name="role_slug" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
                    @foreach($roles as $role)
                        <option value="{{ $role->slug }}">{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Password (optional if inviting)</label>
                <input type="password" name="password" minlength="8" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm" placeholder="Leave blank to invite">
            </div>
            <div>
                <button type="submit" class="w-full px-4 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold transition">
                    Create Account
                </button>
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-2xl border border-[#E8ECF3] shadow-sm overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#E8ECF3] bg-[#F5F6FC] text-[11px] font-extrabold uppercase tracking-wider text-slate-600">
                    <th class="px-4 py-3">User</th>
                    <th class="px-4 py-3">Roles</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Last Login</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E8ECF3] text-sm">
                @foreach($users as $u)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="font-bold text-[#0B1F3A]">{{ $u->name }}</div>
                            <div class="text-xs text-slate-500">{{ $u->email }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.access.users.roles', $u) }}" class="flex flex-wrap items-center gap-2">
                                @csrf
                                @method('PUT')
                                @foreach($roles as $role)
                                    <label class="inline-flex items-center gap-1 text-xs bg-[#F5F6FC] px-2 py-1 rounded-lg border border-[#E8ECF3]">
                                        <input type="checkbox" name="role_slugs[]" value="{{ $role->slug }}" {{ $u->hasRole($role->slug) ? 'checked' : '' }}>
                                        <span>{{ $role->name }}</span>
                                    </label>
                                @endforeach
                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-[#0B1F3A] text-white text-[11px] font-bold hover:bg-[#F4511E]">Save</button>
                            </form>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $u->isActiveAccount() ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                {{ $u->isActiveAccount() ? ($u->status ?? 'active') : 'suspended' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-500">
                            {{ $u->last_login_at ? $u->last_login_at->diffForHumans() : 'Never' }}
                        </td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <form method="POST" action="{{ route('admin.access.users.invite', $u) }}" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg border border-[#E8ECF3] text-xs font-bold text-[#0B1F3A] hover:border-[#F4511E]">Send Invite</button>
                            </form>
                            <form method="POST" action="{{ route('admin.access.users.toggle-status', $u) }}" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg border border-[#E8ECF3] text-xs font-bold {{ $u->is_active ? 'text-red-600' : 'text-emerald-700' }}">
                                    {{ $u->is_active ? 'Suspend' : 'Activate' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
