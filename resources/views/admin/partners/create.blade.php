@extends('admin.layouts.app')

@section('title', 'Create Channel Partner')

@section('content')
<div class="max-w-5xl mx-auto space-y-6"
     x-data="{
        enableLogin: {{ old('enable_login') ? 'true' : 'false' }},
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
            <div class="text-[11px] font-bold uppercase tracking-wider text-[#F4511E]">Partner Management</div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-0.5">Create Channel Partner</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Onboard a channel partner, configure commission terms, and optionally provision Partner Portal access.</p>
        </div>
        <a href="{{ route('admin.partners.index') }}" class="px-4 py-2.5 rounded-xl border border-[#E8ECF3] bg-white hover:bg-slate-50 text-xs font-bold text-[#0B1F3A] transition w-fit">
            ← Back to Partners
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

    <form method="POST" action="{{ route('admin.partners.store') }}" class="space-y-6">
        @csrf

        <!-- A. Partner Information -->
        <div class="bg-white rounded-3xl border border-[#E8ECF3] p-6 sm:p-7 shadow-xs space-y-5">
            <div class="border-b border-[#E8ECF3] pb-3.5">
                <h2 class="text-sm font-extrabold text-[#0B1F3A] uppercase tracking-wider">A. Partner Information</h2>
                <p class="text-[11px] text-slate-500 mt-0.5">Business identity, primary contact, and tax registration details.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Partner Company Name <span class="text-rose-600">*</span></label>
                    <input type="text" name="company_name" value="{{ old('company_name') }}" required placeholder="e.g. Apex Digital Solutions"
                           class="w-full h-10 rounded-xl border {{ $errors->has('company_name') ? 'border-rose-400' : 'border-[#E8ECF3]' }} bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                </div>

                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Contact Person Name <span class="text-rose-600">*</span></label>
                    <input type="text" name="contact_name" value="{{ old('contact_name') }}" required placeholder="e.g. Riya Chatterjee"
                           class="w-full h-10 rounded-xl border {{ $errors->has('contact_name') ? 'border-rose-400' : 'border-[#E8ECF3]' }} bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                </div>

                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Email <span class="text-rose-600">*</span></label>
                    <input type="email" name="email" x-model="contactEmail" @input="syncLoginEmail()" required placeholder="partner@company.com"
                           class="w-full h-10 rounded-xl border {{ $errors->has('email') ? 'border-rose-400' : 'border-[#E8ECF3]' }} bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                </div>

                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Phone</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="+91 9830011223"
                           class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                </div>

                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">PAN / GSTIN</label>
                    <input type="text" name="pan_gstin" value="{{ old('pan_gstin') }}" placeholder="Optional PAN or GSTIN"
                           class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A] uppercase focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                </div>

                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Website URL</label>
                    <input type="url" name="website_url" value="{{ old('website_url') }}" placeholder="https://partnerwebsite.com"
                           class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                </div>
            </div>
        </div>

        <!-- B. Address Information -->
        <div class="bg-white rounded-3xl border border-[#E8ECF3] p-6 sm:p-7 shadow-xs space-y-5">
            <div class="border-b border-[#E8ECF3] pb-3.5">
                <h2 class="text-sm font-extrabold text-[#0B1F3A] uppercase tracking-wider">B. Address Information</h2>
                <p class="text-[11px] text-slate-500 mt-0.5">Registered office and correspondence address.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                <div class="md:col-span-2 space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Address Line 1</label>
                    <input type="text" name="address_line_1" value="{{ old('address_line_1') }}" placeholder="Street address, building, floor"
                           class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                </div>
                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Address Line 2</label>
                    <input type="text" name="address_line_2" value="{{ old('address_line_2') }}" placeholder="Suite, landmark"
                           class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                </div>
                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">City</label>
                    <input type="text" name="city" value="{{ old('city') }}" placeholder="e.g. Kolkata"
                           class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                </div>
                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">State</label>
                    <input type="text" name="state" value="{{ old('state') }}" placeholder="e.g. West Bengal"
                           class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1.5">
                        <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">PIN Code</label>
                        <input type="text" name="pin_code" value="{{ old('pin_code') }}" placeholder="700001"
                               class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                    </div>
                    <div class="space-y-1.5">
                        <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Country</label>
                        <input type="text" name="country" value="{{ old('country', 'India') }}"
                               class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                    </div>
                </div>
            </div>
        </div>

        <!-- C. Commission & Referral Settings -->
        <div class="bg-white rounded-3xl border border-[#E8ECF3] p-6 sm:p-7 shadow-xs space-y-5">
            <div class="border-b border-[#E8ECF3] pb-3.5">
                <h2 class="text-sm font-extrabold text-[#0B1F3A] uppercase tracking-wider">C. Commission &amp; Referral Settings</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Commission Type</label>
                    <select name="commission_type" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A]">
                        <option value="none" @selected(old('commission_type') === 'none')>None</option>
                        <option value="percentage" @selected(old('commission_type', 'percentage') === 'percentage')>Percentage (%)</option>
                        <option value="fixed" @selected(old('commission_type') === 'fixed')>Fixed Amount (₹)</option>
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Commission Rate</label>
                    <input type="number" step="0.01" min="0" name="commission_rate" value="{{ old('commission_rate', 10) }}"
                           class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A]">
                </div>
                <div class="flex items-end pb-2">
                    <label class="flex items-center gap-2 text-xs font-bold text-[#0B1F3A] cursor-pointer">
                        <input type="checkbox" name="can_request_customer_login" value="1" @checked(old('can_request_customer_login')) class="h-4 w-4 rounded border-slate-300 text-[#F4511E]">
                        <span>Allow customer login requests</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- D. Partner Portal Login Configuration -->
        <div class="bg-white rounded-3xl border border-[#E8ECF3] p-6 sm:p-7 shadow-xs space-y-5">
            <label class="flex items-start gap-3 cursor-pointer select-none">
                <input type="checkbox" name="enable_login" value="1" x-model="enableLogin"
                       class="mt-0.5 h-4 w-4 rounded border-slate-300 text-[#F4511E] focus:ring-[#F4511E]">
                <div>
                    <div class="text-sm font-extrabold text-[#0B1F3A]">Create Partner Portal Login</div>
                    <div class="text-xs text-slate-500 mt-0.5">Provision an active Partner Portal account and email their login credentials securely.</div>
                </div>
            </label>

            <div x-show="enableLogin" x-cloak class="pt-4 border-t border-[#E8ECF3] space-y-4">
                <div class="rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] p-4 sm:p-5 space-y-4 text-xs">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#E8ECF3] pb-3">
                        <div>
                            <h3 class="text-xs font-extrabold text-[#0B1F3A] uppercase tracking-wider">Partner Portal Login Configuration</h3>
                            <p class="text-[11px] text-slate-500 mt-0.5">Partner can log in immediately at <span class="font-mono">/login</span> using these credentials.</p>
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
                                   :required="enableLogin" :disabled="!enableLogin" placeholder="partner@company.com"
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
            <a href="{{ route('admin.partners.index') }}" class="px-5 py-2.5 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-slate-600">Cancel</a>
            <button type="submit" class="px-7 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold shadow-sm cursor-pointer transition">
                Create Channel Partner
            </button>
        </div>
    </form>
</div>
@endsection
