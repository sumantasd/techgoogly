@extends('admin.layouts.app')

@section('title', 'Payment Gateway Settings')
@section('breadcrumb', 'Gateway Settings')

@section('content')
<div class="max-w-4xl space-y-6">
    @if(session('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-bold text-emerald-800">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs font-bold text-red-800">{{ session('error') }}</div>
    @endif

    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm">
        <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Payment Gateway Settings</h1>
        <p class="text-xs text-slate-500 mt-1">Configure Razorpay or PhonePe. Credentials are encrypted with Laravel Crypt and masked in the UI.</p>

        @php
            $activeGw = $gateways->firstWhere('is_active', true);
            $onlineEnabled = $gateways->contains('is_enabled', true);
        @endphp

        <form method="POST" action="{{ route('admin.payment-gateway.settings.update') }}" class="space-y-6 mt-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4 rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3]">
                <div>
                    <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Active Gateway Provider</label>
                    <select name="active_gateway" class="w-full px-3 py-2.5 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">
                        @foreach($gateways as $gw)
                            <option value="{{ $gw->gateway_code }}" @selected($activeGw?->gateway_code === $gw->gateway_code)>{{ $gw->display_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center pt-5">
                    <label class="inline-flex items-center gap-2 text-xs font-bold text-[#0B1F3A] cursor-pointer">
                        <input type="checkbox" name="online_payments_enabled" value="1" @checked($onlineEnabled) class="rounded border-slate-300 text-[#F4511E]">
                        <span>Enable Online Payments in Customer Portal</span>
                    </label>
                </div>
            </div>

            @foreach($gateways as $gw)
                @php
                    $masked = $gw->maskedCredentials();
                    $badCreds = $gw->hasUndecryptableCredentials();
                    $badWebhook = $gw->hasUndecryptableWebhookSecret();
                    $safeWebhook = $gw->safeWebhookSecret();
                @endphp
                <div class="rounded-2xl border {{ ($badCreds || $badWebhook) ? 'border-amber-300 bg-amber-50/20' : 'border-[#E8ECF3]' }} p-5 space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-base font-extrabold text-[#0B1F3A]">{{ $gw->display_name }}</h2>
                            <div class="text-[11px] text-slate-400">Webhook URL: <span class="font-mono">{{ url('/webhooks/payments/' . $gw->gateway_code) }}</span></div>
                        </div>
                        <div class="flex items-center gap-2">
                            <select name="gateways[{{ $gw->gateway_code }}][mode]" class="px-3 py-1.5 rounded-xl border border-[#E8ECF3] text-xs font-bold">
                                <option value="test" @selected($gw->mode === 'test')>Test / Sandbox</option>
                                <option value="live" @selected($gw->mode === 'live')>Live Production</option>
                            </select>
                        </div>
                    </div>

                    @if($badCreds || $badWebhook)
                        <div class="rounded-xl bg-amber-50 border border-amber-200 px-3.5 py-2.5 text-xs text-amber-900 font-semibold">
                            {{ $gw->display_name }}: Stored {{ $badCreds && $badWebhook ? 'API credentials and webhook secret' : ($badCreds ? 'API credentials' : 'webhook secret') }} could not be decrypted with the current application key. Please re-enter the affected value(s) below and save.
                        </div>
                    @endif

                    @if($gw->gateway_code === 'razorpay')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Key ID <span class="text-slate-400">({{ $masked['key_id'] ?? 'Not set' }})</span></label>
                                <input type="text" name="gateways[razorpay][credentials][key_id]" placeholder="Leave blank to keep existing" class="w-full px-3 py-2 rounded-xl border border-[#E8ECF3] text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Key Secret <span class="text-slate-400">({{ $masked['key_secret'] ?? 'Not set' }})</span></label>
                                <input type="password" name="gateways[razorpay][credentials][key_secret]" placeholder="Leave blank to keep existing" class="w-full px-3 py-2 rounded-xl border border-[#E8ECF3] text-xs">
                            </div>
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Merchant ID <span class="text-slate-400">({{ $masked['merchant_id'] ?? 'Not set' }})</span></label>
                                <input type="text" name="gateways[phonepe][credentials][merchant_id]" placeholder="Leave blank to keep existing" class="w-full px-3 py-2 rounded-xl border border-[#E8ECF3] text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Salt Key <span class="text-slate-400">({{ $masked['salt_key'] ?? 'Not set' }})</span></label>
                                <input type="password" name="gateways[phonepe][credentials][salt_key]" placeholder="Leave blank to keep existing" class="w-full px-3 py-2 rounded-xl border border-[#E8ECF3] text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Salt Index <span class="text-slate-400">({{ $masked['salt_index'] ?? '1' }})</span></label>
                                <input type="text" name="gateways[phonepe][credentials][salt_index]" placeholder="1" class="w-full px-3 py-2 rounded-xl border border-[#E8ECF3] text-xs">
                            </div>
                        </div>
                    @endif

                    <div>
                        <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">
                            Webhook Secret
                            <span class="{{ $badWebhook ? 'text-amber-700' : 'text-slate-400' }}">
                                ({{ $badWebhook ? 'Re-entry required' : \App\Models\PaymentGatewayConfig::maskValue($safeWebhook) }})
                            </span>
                        </label>
                        <input type="password" name="gateways[{{ $gw->gateway_code }}][webhook_secret]" placeholder="Leave blank to keep existing" class="w-full px-3 py-2 rounded-xl border border-[#E8ECF3] text-xs">
                    </div>

                    @if($gw->last_tested_at)
                        <div class="text-[11px] {{ $gw->last_test_status === 'passed' ? 'text-emerald-600' : 'text-red-600' }}">
                            Last test ({{ $gw->last_tested_at->diffForHumans() }}): {{ $gw->last_test_message }}
                        </div>
                    @endif
                </div>
            @endforeach

            <div class="flex items-center justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#d94315] text-white text-xs font-extrabold cursor-pointer">Save Gateway Settings</button>
            </div>
        </form>

        <div class="mt-4 pt-4 border-t border-[#E8ECF3] flex flex-wrap gap-3">
            @foreach($gateways as $gw)
                <form method="POST" action="{{ route('admin.payment-gateway.settings.test', $gw) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] hover:bg-slate-200 text-xs font-bold text-[#0B1F3A] cursor-pointer">
                        Test {{ $gw->display_name }} Config
                    </button>
                </form>
            @endforeach
        </div>
    </div>
</div>
@endsection
