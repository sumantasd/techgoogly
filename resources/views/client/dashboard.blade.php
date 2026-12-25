@extends('layouts.client')

@section('title', 'Client Dashboard')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-3xl border border-[#E8ECF3] p-6 sm:p-8 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#F4511E]">Client Portal</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A]">Welcome, {{ $user->name }}</h1>
            @if($customer)
                <p class="text-sm text-slate-500">{{ $customer->company_name ?: $customer->contact_name }} ({{ $customer->customer_code }})</p>
            @endif
        </div>
        <div class="flex items-center gap-3">
            <span class="px-3 py-1.5 rounded-full text-xs font-bold {{ $user->isActiveAccount() ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                Account: {{ $user->isActiveAccount() ? 'Active' : 'Suspended' }}
            </span>
            <a href="{{ route('client.profile.edit') }}" class="px-4 py-2 rounded-full border border-[#E8ECF3] text-xs font-bold text-[#0B1F3A] hover:border-[#F4511E]">Manage Profile</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Real Projects Overview -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm space-y-4">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">My Projects ({{ $projects->count() }})</h2>
            @forelse($projects as $proj)
                <div class="p-4 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] space-y-2">
                    <div class="flex justify-between items-center">
                        <div class="font-bold text-sm text-[#0B1F3A]">{{ $proj->title }}</div>
                        <span class="text-xs font-extrabold text-[#F4511E]">{{ $proj->progress_percent }}%</span>
                    </div>
                    <div class="text-xs text-slate-500">{{ $proj->project_code }} &bull; Status: {{ $proj->status }}</div>
                </div>
            @empty
                <p class="text-sm text-slate-500">No active projects are linked to your account yet.</p>
            @endforelse
        </div>

        <!-- Recent Updates -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm space-y-4">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Recent Updates</h2>
            @forelse($recentUpdates as $upd)
                <div class="text-xs border-b border-[#E8ECF3] pb-2 flex justify-between gap-4">
                    <span class="font-semibold text-[#0B1F3A]">{{ $upd->description }}</span>
                    <span class="text-slate-400 shrink-0">{{ $upd->created_at?->diffForHumans() }}</span>
                </div>
            @empty
                <p class="text-sm text-slate-500">No recent updates yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
