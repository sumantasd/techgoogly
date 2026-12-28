@extends('layouts.client')

@section('title', 'Secure Checkout — ' . $transaction->transaction_uid)

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    @if(session('error'))
        <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs font-semibold text-red-700">{{ session('error') }}</div>
    @endif

    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm space-y-5">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-xs font-mono text-slate-400">{{ $transaction->transaction_uid }} &bull; {{ strtoupper($transaction->gateway_code) }}</div>
                <h1 class="text-xl font-extrabold text-[#0B1F3A]">Complete Your Payment</h1>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase bg-[#F5F6FC] text-[#0B1F3A]">{{ $transaction->status }}</span>
        </div>

        <div class="space-y-2.5 text-sm border-y border-[#E8ECF3] py-4">
            <div class="flex justify-between">
                <span class="text-slate-600">Original Amount</span>
                <span class="font-bold">{{ $transaction->currency }} {{ number_format((float) $transaction->base_amount, 2) }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-600">Platform Fee</span>
                <span class="font-semibold">{{ $transaction->currency }} {{ number_format((float) $transaction->platform_fee_amount, 2) }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-600">GST on Platform Fee</span>
                <span class="font-semibold">{{ $transaction->currency }} {{ number_format((float) $transaction->platform_fee_gst_amount, 2) }}</span>
            </div>
            <div class="flex justify-between text-base pt-2 border-t border-[#E8ECF3]">
                <span class="font-extrabold text-[#0B1F3A]">Total Payable</span>
                <span class="font-extrabold text-[#F4511E]">{{ $transaction->currency }} {{ number_format((float) $transaction->total_amount, 2) }}</span>
            </div>
        </div>

        @if($transaction->status === 'captured' || ($transaction->invoice && ($transaction->invoice->status === 'paid' || (float) $transaction->invoice->balance_due <= 0)))
            <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-bold text-emerald-800">
                Payment verified and settled!
                <a href="{{ route('client.payments.index') }}" class="underline ml-2">View Payment History &amp; Receipts</a>
            </div>
        @elseif($transaction->status === 'failed' || $transaction->status === 'abandoned')
            <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs font-semibold text-red-700">
                {{ $transaction->failure_reason ?: 'Payment was not completed.' }}
            </div>
        @else
            <div class="text-xs text-slate-500">
                Gateway Order ID: <span class="font-mono font-bold text-[#0B1F3A]">{{ $transaction->gateway_order_id }}</span>
            </div>

            @if($transaction->gateway_code === 'razorpay' && !empty($transaction->checkout_payload['key_id']))
                <div id="client-rzp-error-box" class="hidden rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs font-semibold text-red-700"></div>
                <button type="button" id="rzp-pay-btn"
                        class="w-full py-3 rounded-xl bg-[#F4511E] hover:bg-[#d94315] text-white font-extrabold text-sm transition cursor-pointer">
                    Pay with Razorpay
                </button>
                <form id="rzp-callback-form" method="POST" action="{{ route('client.payments.callback', $transaction) }}" class="hidden">
                    @csrf
                    <input type="hidden" name="razorpay_order_id" id="rzp_order_id">
                    <input type="hidden" name="razorpay_payment_id" id="rzp_payment_id">
                    <input type="hidden" name="razorpay_signature" id="rzp_signature">
                </form>
                <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
                <script>
                    document.getElementById('rzp-pay-btn')?.addEventListener('click', function () {
                        var errBox = document.getElementById('client-rzp-error-box');
                        if (typeof Razorpay === 'undefined') {
                            if (errBox) { errBox.textContent = 'Unable to load Razorpay Checkout SDK. Please refresh and retry.'; errBox.classList.remove('hidden'); }
                            return;
                        }
                        var payload = @json($transaction->checkout_payload);
                        var rzp = new Razorpay({
                            key: payload.key_id,
                            amount: payload.amount,
                            currency: payload.currency || 'INR',
                            name: payload.name || 'Tech Googly',
                            description: payload.description || '',
                            order_id: payload.order_id,
                            prefill: payload.prefill || {},
                            theme: { color: '#F4511E' },
                            handler: function (response) {
                                document.getElementById('rzp_order_id').value = response.razorpay_order_id;
                                document.getElementById('rzp_payment_id').value = response.razorpay_payment_id;
                                document.getElementById('rzp_signature').value = response.razorpay_signature;
                                document.getElementById('rzp-callback-form').submit();
                            }
                        });
                        rzp.on('payment.failed', function (resp) {
                            if (errBox) { errBox.textContent = resp?.error?.description || 'Razorpay payment failed. Please try again.'; errBox.classList.remove('hidden'); }
                        });
                        rzp.open();
                    });
                </script>
            @elseif($transaction->gateway_code === 'phonepe' && !empty($transaction->checkout_payload['redirect_url']))
                <a href="{{ $transaction->checkout_payload['redirect_url'] }}"
                   class="block text-center w-full py-3 rounded-xl bg-[#F4511E] hover:bg-[#d94315] text-white font-extrabold text-sm transition">
                    Continue to PhonePe Payment Page
                </a>
            @endif

            <form method="POST" action="{{ route('client.payments.cancel', $transaction) }}">
                @csrf
                <input type="hidden" name="status" value="abandoned">
                <button type="submit" class="w-full py-2.5 rounded-xl border border-[#E8ECF3] text-xs font-bold text-slate-600 hover:bg-slate-50 cursor-pointer">
                    Cancel &amp; Return
                </button>
            </form>
        @endif
    </div>
</div>
@endsection
