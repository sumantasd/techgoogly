@extends('admin.layouts.app')

@section('title', 'Create Customer')

@section('content')
@php
    $initialEnableLogin = (bool) old('enable_login', false);
@endphp
<div class="max-w-5xl mx-auto space-y-6"
     x-data="customerCreateForm({
        enableLogin: {{ $initialEnableLogin ? 'true' : 'false' }},
        contactEmail: @js(old('email', '')),
        loginEmail: @js(old('login_email', '')),
     })">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 border border-[#E8ECF3] shadow-xs">
        <div>
            <div class="text-[11px] font-mono font-bold uppercase tracking-wider text-[#F4511E]">CRM &amp; Client Onboarding</div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-0.5 tracking-tight">Create Customer</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Register a new client organization and optionally provision secure Customer Portal access.</p>
        </div>
        <a href="{{ route('admin.customers.index') }}"
           class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] hover:bg-slate-200/70 text-xs font-bold text-[#0B1F3A] transition self-start sm:self-auto">
            &larr; Back to Customers
        </a>
    </div>

    @if($errors->any())
        <div class="rounded-2xl bg-rose-50 border border-rose-200 px-5 py-4 text-xs text-rose-800 space-y-1">
            <div class="font-extrabold uppercase tracking-wider text-rose-900">Please fix the following errors:</div>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.customers.store') }}" class="space-y-6">
        @csrf

        <!-- A. Company Information -->
        <div class="bg-white rounded-3xl border border-[#E8ECF3] p-6 sm:p-7 shadow-xs space-y-5">
            <div class="border-b border-[#E8ECF3] pb-3.5 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-extrabold text-[#0B1F3A] uppercase tracking-wider">A. Company Information</h2>
                    <p class="text-[11px] text-slate-500 mt-0.5">Organization identity and tax registration details.</p>
                </div>
                <span class="text-[11px] text-slate-400">Required fields marked <span class="text-rose-600 font-bold">*</span></span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                <div class="space-y-1.5">
                    <label for="cust_company" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Company Name</label>
                    <input type="text" id="cust_company" name="company_name" value="{{ old('company_name') }}" placeholder="e.g. Apex Retail Pvt Ltd"
                           class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                    @error('company_name')<p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>@enderror
                </div>

                <div class="space-y-1.5">
                    <label for="cust_industry" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Industry</label>
                    <input type="text" id="cust_industry" name="industry" value="{{ old('industry') }}" placeholder="e.g. E-Commerce, Healthcare, SaaS"
                           class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                    @error('industry')<p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>@enderror
                </div>

                <div class="space-y-1.5">
                    <label for="cust_gstin" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">GSTIN</label>
                    <input type="text" id="cust_gstin" name="gstin" value="{{ old('gstin') }}" placeholder="e.g. 19AABCA1234D1Z5"
                           class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-mono font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                    @error('gstin')<p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <!-- B. Primary Contact Information -->
        <div class="bg-white rounded-3xl border border-[#E8ECF3] p-6 sm:p-7 shadow-xs space-y-5">
            <div class="border-b border-[#E8ECF3] pb-3.5">
                <h2 class="text-sm font-extrabold text-[#0B1F3A] uppercase tracking-wider">B. Primary Contact Information</h2>
                <p class="text-[11px] text-slate-500 mt-0.5">Point of contact for proposals, invoices, and portal notifications.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div class="space-y-1.5">
                    <label for="cust_contact_name" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">
                        Primary Contact Name <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" id="cust_contact_name" name="contact_name" value="{{ old('contact_name') }}" required placeholder="e.g. Arjun Sen"
                           class="w-full h-10 rounded-xl border {{ $errors->has('contact_name') ? 'border-rose-400' : 'border-[#E8ECF3]' }} bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                    @error('contact_name')<p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>@enderror
                </div>

                <div class="space-y-1.5">
                    <label for="cust_email" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">
                        Email <span class="text-rose-600">*</span>
                    </label>
                    <input type="email" id="cust_email" name="email" x-model="contactEmail" @input="syncLoginEmail()" required placeholder="contact@company.com"
                           class="w-full h-10 rounded-xl border {{ $errors->has('email') ? 'border-rose-400' : 'border-[#E8ECF3]' }} bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                    @error('email')<p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>@enderror
                </div>

                <div class="space-y-1.5">
                    <label for="cust_phone" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">
                        Mobile Number <span class="text-rose-600">*</span>
                    </label>
                    <input type="tel" id="cust_phone" name="phone" value="{{ old('phone') }}" required placeholder="+91 9830011223"
                           class="w-full h-10 rounded-xl border {{ $errors->has('phone') ? 'border-rose-400' : 'border-[#E8ECF3]' }} bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                    @error('phone')<p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>@enderror
                </div>

                <div class="space-y-1.5">
                    <label for="cust_alt_phone" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">
                        Alternate Phone <span class="text-slate-400 font-normal normal-case">(Optional)</span>
                    </label>
                    <input type="tel" id="cust_alt_phone" name="alternate_phone" value="{{ old('alternate_phone') }}" placeholder="Optional secondary number"
                           class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                    @error('alternate_phone')<p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>

        <!-- C. Address Information -->
        <div class="bg-white rounded-3xl border border-[#E8ECF3] p-6 sm:p-7 shadow-xs space-y-5">
            <div class="border-b border-[#E8ECF3] pb-3.5">
                <h2 class="text-sm font-extrabold text-[#0B1F3A] uppercase tracking-wider">C. Address Information</h2>
                <p class="text-[11px] text-slate-500 mt-0.5">Location and billing address used on quotations and GST invoices.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                <div class="space-y-1.5">
                    <label for="cust_city" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">City</label>
                    <input type="text" id="cust_city" name="city" value="{{ old('city') }}" placeholder="e.g. Kolkata"
                           class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                </div>

                <div class="space-y-1.5">
                    <label for="cust_state" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">State</label>
                    <input type="text" id="cust_state" name="state" value="{{ old('state') }}" placeholder="e.g. West Bengal"
                           class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                </div>

                <div class="space-y-1.5">
                    <label for="cust_country" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Country</label>
                    <input type="text" id="cust_country" name="country" value="{{ old('country', 'India') }}"
                           class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                </div>

                <div class="md:col-span-3 space-y-1.5">
                    <label for="cust_billing_address" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Billing Address</label>
                    <textarea id="cust_billing_address" name="billing_address" rows="2" placeholder="Street address, suite, landmark, PIN code..."
                              class="w-full rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 py-2.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">{{ old('billing_address') }}</textarea>
                </div>
            </div>
        </div>

        <!-- D. Business Relationship & E. Internal Information -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-3xl border border-[#E8ECF3] p-6 sm:p-7 shadow-xs space-y-5">
                <div class="border-b border-[#E8ECF3] pb-3.5">
                    <h2 class="text-sm font-extrabold text-[#0B1F3A] uppercase tracking-wider">D. Business Relationship</h2>
                    <p class="text-[11px] text-slate-500 mt-0.5">Channel partner attribution and internal account owner.</p>
                </div>

                <div class="space-y-4 text-xs">
                    <div class="space-y-1.5">
                        <label for="cust_partner" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Assign Primary Partner</label>
                        <select id="cust_partner" name="partner_id"
                                class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                            <option value="">Direct Tech Googly Client</option>
                            @foreach($partners as $p)
                                <option value="{{ $p->id }}" @selected((int) old('partner_id') === (int) $p->id)>
                                    {{ $p->company_name }} ({{ $p->partner_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    @if(isset($staffUsers) && $staffUsers->count() > 0)
                        <div class="space-y-1.5">
                            <label for="cust_staff" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Assigned Staff (Optional)</label>
                            <select id="cust_staff" name="assigned_staff_id"
                                    class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">
                                <option value="">-- Unassigned --</option>
                                @foreach($staffUsers as $staff)
                                    <option value="{{ $staff->id }}" @selected((int) old('assigned_staff_id') === (int) $staff->id)>
                                        {{ $staff->name }} ({{ $staff->role }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-[#E8ECF3] p-6 sm:p-7 shadow-xs space-y-5">
                <div class="border-b border-[#E8ECF3] pb-3.5">
                    <h2 class="text-sm font-extrabold text-[#0B1F3A] uppercase tracking-wider">E. Internal Information</h2>
                    <p class="text-[11px] text-slate-500 mt-0.5">Private CRM remarks visible only to internal staff.</p>
                </div>

                <div class="space-y-1.5 text-xs">
                    <label for="cust_notes" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">Internal Notes</label>
                    <textarea id="cust_notes" name="notes" rows="4" placeholder="Account context, onboarding requirements, or commercial notes..."
                              class="w-full rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 py-2.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A] focus:bg-white transition">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Portal Login & Account Configuration -->
        <div class="bg-white rounded-3xl border border-[#E8ECF3] p-6 sm:p-7 shadow-xs space-y-5">
            <label class="flex items-start gap-3 cursor-pointer select-none">
                <input type="checkbox" name="enable_login" value="1" x-model="enableLogin"
                       class="mt-0.5 h-4 w-4 rounded border-slate-300 text-[#F4511E] focus:ring-[#F4511E]">
                <div>
                    <div class="text-sm font-extrabold text-[#0B1F3A]">Enable Customer Portal Login</div>
                    <div class="text-xs text-slate-500 mt-0.5">Provision a secure Customer Portal account and send a single-use password setup invitation email.</div>
                </div>
            </label>

            <div x-show="enableLogin" x-cloak class="pt-4 border-t border-[#E8ECF3] space-y-4">
                <div class="rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3] p-4 sm:p-5 space-y-4 text-xs">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#E8ECF3] pb-3">
                        <div>
                            <h3 class="text-xs font-extrabold text-[#0B1F3A] uppercase tracking-wider">Portal Account Configuration</h3>
                            <p class="text-[11px] text-slate-500 mt-0.5">Passwords are encrypted with Laravel Hash and never sent over email.</p>
                        </div>
                        <button type="button" @click="generatePassword()"
                                class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#0B1F3A] hover:bg-[#172B45] text-white text-xs font-bold transition cursor-pointer">
                            Generate Secure Password
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="space-y-1.5">
                            <label for="cust_login_email" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">
                                Customer Login Email <span class="text-rose-600">*</span>
                            </label>
                            <input type="email" id="cust_login_email" name="login_email" x-model="loginEmail"
                                   @input="loginEmailEdited = true" :required="enableLogin" :disabled="!enableLogin"
                                   placeholder="login@company.com"
                                   class="w-full h-10 rounded-xl border {{ $errors->has('login_email') ? 'border-rose-400' : 'border-[#E8ECF3]' }} bg-white px-3.5 text-sm font-medium text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A]">
                            @error('login_email')<p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>@enderror
                        </div>

                        <div class="space-y-1.5">
                            <label for="cust_portal_password" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">
                                Temporary Password <span class="text-rose-600">*</span>
                            </label>
                            <div class="relative">
                                <input :type="showPassword ? 'text' : 'password'" id="cust_portal_password" name="portal_password"
                                       x-model="password" :required="enableLogin" :disabled="!enableLogin"
                                       autocomplete="new-password" placeholder="Min 8 chars, mixed case &amp; number"
                                       class="w-full h-10 rounded-xl border {{ $errors->has('portal_password') ? 'border-rose-400' : 'border-[#E8ECF3]' }} bg-white pl-3.5 pr-16 text-sm font-mono text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A]">
                                <button type="button" @click="showPassword = !showPassword"
                                        class="absolute right-2 top-1.5 px-2 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-[10px] font-bold text-[#0B1F3A] cursor-pointer"
                                        x-text="showPassword ? 'Hide' : 'Show'"></button>
                            </div>
                            @error('portal_password')<p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>@enderror
                        </div>

                        <div class="space-y-1.5">
                            <label for="cust_portal_password_confirm" class="block font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px]">
                                Confirm Password <span class="text-rose-600">*</span>
                            </label>
                            <input :type="showPassword ? 'text' : 'password'" id="cust_portal_password_confirm" name="portal_password_confirmation"
                                   x-model="passwordConfirm" :required="enableLogin" :disabled="!enableLogin"
                                   autocomplete="new-password" placeholder="Re-enter temporary password"
                                   class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-white px-3.5 text-sm font-mono text-[#0B1F3A] focus:outline-none focus:border-[#0B1F3A]">
                        </div>
                    </div>

                    <div class="rounded-xl bg-amber-50 border border-amber-200 px-3.5 py-2.5 text-[11px] text-amber-900">
                        <strong>Security Policy:</strong> Passwords are stored strictly as hashes and never written to application logs or plain queue payloads. The customer receives their login URL, login email, and initial password via encrypted transactional delivery.
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Bar -->
        <div class="bg-white rounded-3xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-3">
            <span class="text-xs text-slate-500">Customer will be created with <strong class="text-[#0B1F3A]">Active</strong> status and approved portal eligibility.</span>
            <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
                <a href="{{ route('admin.customers.index') }}" class="px-5 py-2.5 rounded-xl border border-[#E8ECF3] bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700 transition">Cancel</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#D93D0E] text-white text-xs sm:text-sm font-extrabold shadow-lg shadow-orange-200/40 transition cursor-pointer">
                    Create Customer
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    function customerCreateForm(initial) {
        return {
            enableLogin: Boolean(initial.enableLogin),
            contactEmail: initial.contactEmail || '',
            loginEmail: initial.loginEmail || initial.contactEmail || '',
            loginEmailEdited: Boolean(initial.loginEmail && initial.loginEmail !== initial.contactEmail),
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
                const symbols = '!@#$%^&*';
                const all = upper + lower + digits + symbols;
                const arr = new Uint32Array(14);
                window.crypto.getRandomValues(arr);

                const chars = [
                    upper[arr[0] % upper.length],
                    lower[arr[1] % lower.length],
                    digits[arr[2] % digits.length],
                    symbols[arr[3] % symbols.length],
                ];
                for (let i = 4; i < 14; i++) {
                    chars.push(all[arr[i] % all.length]);
                }
                for (let i = chars.length - 1; i > 0; i--) {
                    const j = arr[i % arr.length] % (i + 1);
                    [chars[i], chars[j]] = [chars[j], chars[i]];
                }
                const generated = chars.join('');
                this.password = generated;
                this.passwordConfirm = generated;
                this.showPassword = true;
            }
        };
    }
</script>
@endsection
