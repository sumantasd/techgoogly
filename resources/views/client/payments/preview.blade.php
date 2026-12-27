@extends('layouts.client')

@section('title', 'Payment Summary')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">{{ $title }}</h1>
            <p class="text-xs text-slate-500 mt-1">{{ $subtitle }}</p>
        </div>
        <a href="{{ $backRoute }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Back</a>
    </div>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm space-y-5">
        <h2 class="text-sm font-extrabold text-[#0B1F3A] uppercase tracking-wider">Payment Breakdown</h2>

        <div class="space-y-3 text-sm">
            <div class="flex items-center justify-between">
                <span class="text-slate-600">Original Amount</span>
                <span class="font-bold text-[#0B1F3A]">{{ $currency }} {{ number_format($breakdown['base_amount'], 2) }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-slate-600">Platform Fee</span>
                <span class="font-semibold text-slate-700">{{ $currency }} {{ number_format($breakdown['platform_fee_amount'], 2) }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-slate-600">GST on Platform Fee ({{ number_format($breakdown['gst_rate'], 2) }}%)</span>
                <span class="font-semibold text-slate-700">{{ $currency }} {{ number_format($breakdown['platform_fee_gst_amount'], 2) }}</span>
            </div>
            <div class="pt-3 border-t border-[#E8ECF3] flex items-center justify-between text-base">
                <span class="font-extrabold text-[#0B1F3A]">Final Payable Amount</span>
                <span class="font-extrabold text-[#F4511E]">{{ $currency }} {{ number_format($breakdown['total_payable_amount'], 2) }}</span>
            </div>
        </div>

        @if($activeGateway)
            <div class="rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] px-4 py-3 text-xs text-slate-600 flex items-center justify-between">
                <span>Active Payment Gateway: <strong class="text-[#0B1F3A]">{{ $activeGateway->display_name }}</strong></span>
                <span class="px-2 py-0.5 rounded-full bg-white border border-[#E8ECF3] font-bold uppercase text-[10px]">{{ $activeGateway->mode }} mode</span>
            </div>

            <form method="POST" action="{{ $postRoute }}">
                @csrf
                <button type="submit" class="w-full py-3 rounded-xl bg-[#F4511E] hover:bg-[#d94315] text-white font-extrabold text-sm transition cursor-pointer">
                    Proceed to Secure Checkout ({{ $currency }} {{ number_format($breakdown['total_payable_amount'], 2) }})
                </button>
            </form>
        @else
            <div class="rounded-xl bg-amber-50 border border-amber-200 px-4 py-3 text-xs text-amber-800 font-semibold">
                Online payments are currently disabled. Please contact Tech Googly finance support or pay via bank transfer.
            </div>
        @endif
    </div>
</div>
@endsection
