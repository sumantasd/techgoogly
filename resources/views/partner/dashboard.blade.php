@extends('layouts.partner')

@section('title', 'Partner Dashboard')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#F4511E]">Partner Portal</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A]">Welcome, {{ $user->name }}</h1>
            @if($partner)
                <p class="text-sm text-slate-500">{{ $partner->company_name }} ({{ $partner->partner_code }})</p>
            @endif
        </div>
        <a href="{{ route('partner.customers.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold shadow-sm transition">
            <span>+ Submit New Customer</span>
        </a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-5">
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Assigned Customers</div>
            <div class="text-3xl font-extrabold text-[#0B1F3A] mt-2">{{ $customerCount }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Active Customers</div>
            <div class="text-3xl font-extrabold text-emerald-600 mt-2">{{ $activeCustomerCount }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Assigned Projects</div>
            <div class="text-3xl font-extrabold text-[#F4511E] mt-2">{{ $assignedProjectCount }}</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm space-y-3">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Recent Customer Activity</h2>
            <a href="{{ route('partner.customers.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">View My Customers &rarr;</a>
        </div>
        @forelse($recentActivities as $act)
            <div class="text-xs border-b border-[#E8ECF3] pb-2 flex justify-between gap-4">
                <span class="font-semibold text-[#0B1F3A]">{{ $act->description }}</span>
                <span class="text-slate-400 shrink-0">{{ $act->created_at?->diffForHumans() }}</span>
            </div>
        @empty
            <p class="text-sm text-slate-500">No recent customer activity yet.</p>
        @endforelse
    </div>
</div>
@endsection
