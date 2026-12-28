@extends('admin.layouts.app')

@section('title', 'Profile & System Settings')

@section('content')

    <!-- Header Section -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-2">
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Admin Profile &amp; Settings</h1>
        <p class="text-xs sm:text-sm text-slate-500">Manage administrator account credentials, roles, and security authentication preferences.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Profile Info Form -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-5">
            <h2 class="text-lg font-extrabold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <span>👤</span>
                <span>Administrator Details</span>
            </h2>

            <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-4 text-xs">
                @csrf
                <div class="space-y-1.5">
                    <label for="name" class="block font-bold text-slate-700 uppercase font-mono">Administrator Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-300 font-medium text-slate-900 focus:outline-none focus:border-[#0B1F3A] text-sm">
                </div>

                <div class="space-y-1.5">
                    <label for="email" class="block font-bold text-slate-700 uppercase font-mono">Admin Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-300 font-medium text-slate-900 focus:outline-none focus:border-[#0B1F3A] text-sm">
                </div>

                <div class="space-y-1.5">
                    <label class="block font-bold text-slate-700 uppercase font-mono">Assigned Role &amp; Permissions</label>
                    <input type="text" value="{{ $user->role }} (Full Access)" disabled class="w-full px-4 py-3 rounded-xl bg-slate-100 border border-slate-200 font-mono text-slate-500 text-xs">
                </div>

                <div class="pt-2">
                    <button type="submit" class="px-5 py-3 rounded-xl bg-[#F4511E] hover:bg-[#D93D0E] text-white font-extrabold text-xs shadow transition">
                        Update Profile Details
                    </button>
                </div>
            </form>
        </div>

        <!-- Change Password Form -->
        <div id="password" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-5">
            <h2 class="text-lg font-extrabold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                <span>🔒</span>
                <span>Change Account Password</span>
            </h2>

            <form method="POST" action="{{ route('admin.password.update.account') }}" class="space-y-4 text-xs">
                @csrf
                <div class="space-y-1.5">
                    <label for="current_password" class="block font-bold text-slate-700 uppercase font-mono">Current Password</label>
                    <input type="password" id="current_password" name="current_password" required placeholder="••••••••••••" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-300 font-medium text-slate-900 focus:outline-none focus:border-[#0B1F3A] text-sm">
                </div>

                <div class="space-y-1.5">
                    <label for="password" class="block font-bold text-slate-700 uppercase font-mono">New Password</label>
                    <input type="password" id="password" name="password" required placeholder="••••••••••••" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-300 font-medium text-slate-900 focus:outline-none focus:border-[#0B1F3A] text-sm">
                </div>

                <div class="space-y-1.5">
                    <label for="password_confirmation" class="block font-bold text-slate-700 uppercase font-mono">Confirm New Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="••••••••••••" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-300 font-medium text-slate-900 focus:outline-none focus:border-[#0B1F3A] text-sm">
                </div>

                <div class="pt-2">
                    <button type="submit" class="px-5 py-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-xs shadow transition">
                        Update Account Password
                    </button>
                </div>
            </form>
        </div>

    </div>

    @if(auth()->user()->isAdmin())
    <!-- Active Administrator Users Table -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-4">
        <h2 class="text-lg font-extrabold text-slate-900 border-b border-slate-100 pb-3 flex items-center justify-between">
            <span>Registered Administrator Users</span>
            <span class="text-xs font-mono text-slate-400 font-bold">ROLES &amp; PERMISSIONS</span>
        </h2>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-400 uppercase font-mono font-bold">
                        <th class="py-3 px-4">User Name</th>
                        <th class="py-3 px-4">Email</th>
                        <th class="py-3 px-4">Role</th>
                        <th class="py-3 px-4 text-right">Created Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @foreach($allUsers as $u)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-4 font-bold text-slate-900">{{ $u->name }}</td>
                            <td class="py-3.5 px-4 font-mono text-slate-600">{{ $u->email }}</td>
                            <td class="py-3.5 px-4"><span class="px-2.5 py-1 rounded-full bg-orange-100 text-[#0B1F3A] font-mono font-bold text-[10px]">{{ $u->role }}</span></td>
                            <td class="py-3.5 px-4 text-right font-mono text-slate-400">{{ $u->created_at->format('M d, Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

@endsection
