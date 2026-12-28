@extends('admin.layouts.app')

@section('title', 'Add Staff Member')

@section('content')
<div class="max-w-5xl mx-auto space-y-6"
     x-data="{
        enableLogin: {{ old('enable_login', true) ? 'true' : 'false' }},
        contactEmail: @js(old('email', '')),
        loginEmail: @js(old('login_email', '')),
        loginEmailEdited: {{ old('login_email') && old('login_email') !== old('email') ? 'true' : 'false' }},
        password: '',
        passwordConfirm: '',
        showPassword: false,
        syncLoginEmail() {
            if (!this.loginEmailEdited) {
                this.loginEmail = this.contactEmail;
            }
        },
        generatePassword() {
            const upper = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
            const lower = 'abcdefghijkmnopqrstuvwxyz';
            const digits = '23456789';
            const symbols = '!@#$%&*?';
            const all = upper + lower + digits + symbols;
            const pick = (str) => str[Math.floor(Math.random() * str.length)];
            let pwd = pick(upper) + pick(lower) + pick(digits) + pick(symbols);
            for (let i = 4; i < 14; i++) pwd += pick(all);
            pwd = pwd.split('').sort(() => Math.random() - 0.5).join('');
            this.password = pwd;
            this.passwordConfirm = pwd;
            this.showPassword = true;
        }
     }">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">HR &amp; Staff Management</div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-0.5">Add Staff Member</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Create an employee profile, assign RBAC role permissions, and configure Staff Portal login credentials.</p>
        </div>
        <a href="{{ route('admin.staff.index') }}" class="px-4 py-2.5 rounded-xl border border-[#E8ECF3] bg-white hover:bg-slate-50 text-xs font-bold text-[#0B1F3A] transition w-fit">
            ← Back to Staff
        </a>
    </div>

    @if($errors->any())
        <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-xs sm:text-sm text-rose-700 space-y-1">
            <div class="font-bold text-rose-800">Please fix the following validation issues:</div>
            @foreach($errors->all() as $e)
                <div>&bull; {{ $e }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.staff.store') }}" class="space-y-6">
        @csrf

        <!-- A. Employee & Role Information -->
        <div class="bg-white rounded-3xl border border-[#E8ECF3] p-6 sm:p-7 shadow-xs space-y-5">
            <div class="border-b border-[#E8ECF3] pb-3.5">
                <h2 class="text-sm font-extrabold text-[#0B1F3A] uppercase tracking-wider">A. Employee &amp; Role Information</h2>
                <p class="text-[11px] text-slate-500 mt-0.5">Identity, department, and role-based access control assignment.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Full Name <span class="text-rose-600">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Ananya Roy"
                           class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                </div>

                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Work Email <span class="text-rose-600">*</span></label>
                    <input type="email" name="email" x-model="contactEmail" @input="syncLoginEmail()" required placeholder="staff@techgoogly.com"
                           class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                </div>

                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Phone</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="+91 9830011223"
                           class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                </div>

                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">RBAC Role <span class="text-rose-600">*</span></label>
                    <select name="role_slug" required class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A]">
                        @foreach($roles as $role)
                            <option value="{{ $role->slug }}" @selected(old('role_slug', 'staff') === $role->slug)>{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Department</label>
                    <input type="text" name="department" value="{{ old('department') }}" placeholder="e.g. Engineering, Design, Operations"
                           class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A]">
                </div>

                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Designation</label>
                    <input type="text" name="designation" value="{{ old('designation') }}" placeholder="e.g. Senior Laravel Developer"
                           class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A]">
                </div>
            </div>
        </div>

        <!-- B. Employment & Reporting -->
        <div class="bg-white rounded-3xl border border-[#E8ECF3] p-6 sm:p-7 shadow-xs space-y-5">
            <div class="border-b border-[#E8ECF3] pb-3.5">
                <h2 class="text-sm font-extrabold text-[#0B1F3A] uppercase tracking-wider">B. Employment &amp; Reporting</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Joining Date</label>
                    <input type="date" name="joining_date" value="{{ old('joining_date', now()->toDateString()) }}"
                           class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A]">
                </div>

                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Employment Status <span class="text-rose-600">*</span></label>
                    <select name="employment_status" required class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A]">
                        @foreach(['active' => 'Active', 'probation' => 'Probation', 'on_leave' => 'On Leave', 'resigned' => 'Resigned', 'terminated' => 'Terminated'] as $k => $v)
                            <option value="{{ $k }}" @selected(old('employment_status', 'active') === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Reporting Manager</label>
                    <select name="reporting_to_user_id" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A]">
                        <option value="">-- None --</option>
                        @foreach($managers as $mgr)
                            <option value="{{ $mgr->id }}" @selected((int) old('reporting_to_user_id') === (int) $mgr->id)>{{ $mgr->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Emergency Contact</label>
                    <input type="text" name="emergency_contact" value="{{ old('emergency_contact') }}"
                           class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A]">
                </div>

                <div class="md:col-span-2 space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Assigned Responsibilities</label>
                    <textarea name="responsibilities" rows="3" class="w-full rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 py-2.5 text-sm font-medium text-[#0B1F3A]">{{ old('responsibilities') }}</textarea>
                </div>
            </div>
        </div>

        <!-- C. Staff Portal Login Configuration -->
        <div class="bg-white rounded-3xl border border-[#E8ECF3] p-6 sm:p-7 shadow-xs space-y-5">
            <label class="flex items-start gap-3 cursor-pointer select-none">
                <input type="checkbox" name="enable_login" value="1" x-model="enableLogin"
                       class="mt-0.5 h-4 w-4 rounded border-slate-300 text-[#F4511E] focus:ring-[#F4511E]">
                <div>
                    <div class="text-sm font-extrabold text-[#0B1F3A]">Configure Staff Portal Login</div>
                    <div class="text-xs text-slate-500 mt-0.5">Set the initial password and send the Staff Portal credentials email.</div>
                </div>
            </label>

            <div x-show="enableLogin" x-cloak class="pt-4 border-t border-[#E8ECF3] space-y-4">
                <div class="rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] p-4 sm:p-5 space-y-4 text-xs">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#E8ECF3] pb-3">
                        <div>
                            <h3 class="text-xs font-extrabold text-[#0B1F3A] uppercase tracking-wider">Login Configuration</h3>
                            <p class="text-[11px] text-slate-500 mt-0.5">Staff will sign in at <span class="font-mono">/login</span> with their assigned RBAC permissions.</p>
                        </div>
                        <button type="button" @click="generatePassword()"
                                class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#0B1F3A] hover:bg-[#172B45] text-white text-xs font-bold transition cursor-pointer">
                            Generate Secure Password
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="space-y-1.5">
                            <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Login Email <span class="text-rose-600">*</span></label>
                            <input type="email" name="login_email" x-model="loginEmail" @input="loginEmailEdited = true"
                                   :required="enableLogin" :disabled="!enableLogin" placeholder="staff@techgoogly.com"
                                   class="w-full h-10 rounded-xl border {{ $errors->has('login_email') ? 'border-rose-400' : 'border-[#E8ECF3]' }} bg-white px-3.5 text-sm font-medium text-[#0B1F3A]">
                        </div>

                        <div class="space-y-1.5">
                            <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Initial Password <span class="text-rose-600">*</span></label>
                            <div class="relative">
                                <input :type="showPassword ? 'text' : 'password'" name="portal_password" x-model="password"
                                       :required="enableLogin" :disabled="!enableLogin" autocomplete="new-password" placeholder="Min 8 chars, mixed case & number"
                                       class="w-full h-10 rounded-xl border {{ $errors->has('portal_password') ? 'border-rose-400' : 'border-[#E8ECF3]' }} bg-white pl-3.5 pr-16 text-sm font-mono text-[#0B1F3A]">
                                <button type="button" @click="showPassword = !showPassword"
                                        class="absolute right-2 top-1.5 px-2 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-[10px] font-bold text-[#0B1F3A] cursor-pointer"
                                        x-text="showPassword ? 'Hide' : 'Show'"></button>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Confirm Password <span class="text-rose-600">*</span></label>
                            <input :type="showPassword ? 'text' : 'password'" name="portal_password_confirmation" x-model="passwordConfirm"
                                   :required="enableLogin" :disabled="!enableLogin" autocomplete="new-password" placeholder="Re-enter initial password"
                                   class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-white px-3.5 text-sm font-mono text-[#0B1F3A]">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-end gap-3">
            <a href="{{ route('admin.staff.index') }}" class="px-5 py-2.5 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-slate-600">Cancel</a>
            <button type="submit" class="px-7 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold shadow-sm cursor-pointer transition">
                Create Staff Profile
            </button>
        </div>
    </form>
</div>
@endsection
