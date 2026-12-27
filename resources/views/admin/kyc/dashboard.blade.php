@extends('admin.layouts.app')

@section('title', 'KYC Dashboard')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">KYC Management Dashboard</h1>
            <p class="text-sm text-slate-500">Overview of customer identity &amp; business verification requests.</p>
        </div>
        <a href="{{ route('admin.kyc.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0B1F3A] hover:bg-[#16345C] text-white text-xs font-bold transition">
            View All KYC Profiles →
        </a>
    </div>

    <!-- KPI Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <a href="{{ route('admin.kyc.index') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-5 hover:border-[#0B1F3A]/30 transition">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Profiles</p>
            <p class="text-2xl font-extrabold text-[#0B1F3A] mt-2">{{ $stats['total'] }}</p>
        </a>
        <a href="{{ route('admin.kyc.index', ['status' => 'pending_review']) }}" class="bg-white rounded-2xl border border-blue-200 p-5 hover:shadow-xs transition">
            <p class="text-xs font-bold uppercase tracking-wider text-blue-600">Pending Review</p>
            <p class="text-2xl font-extrabold text-[#0B1F3A] mt-2">{{ $stats['pending_review'] }}</p>
        </a>
        <a href="{{ route('admin.kyc.index', ['status' => 'more_info_required']) }}" class="bg-white rounded-2xl border border-amber-200 p-5 hover:shadow-xs transition">
            <p class="text-xs font-bold uppercase tracking-wider text-amber-600">More Info Required</p>
            <p class="text-2xl font-extrabold text-[#0B1F3A] mt-2">{{ $stats['more_info'] }}</p>
        </a>
        <a href="{{ route('admin.kyc.index', ['status' => 'verified']) }}" class="bg-white rounded-2xl border border-emerald-200 p-5 hover:shadow-xs transition">
            <p class="text-xs font-bold uppercase tracking-wider text-emerald-600">Verified</p>
            <p class="text-2xl font-extrabold text-[#0B1F3A] mt-2">{{ $stats['verified'] }}</p>
        </a>
        <a href="{{ route('admin.kyc.index', ['status' => 'rejected']) }}" class="bg-white rounded-2xl border border-red-200 p-5 hover:shadow-xs transition">
            <p class="text-xs font-bold uppercase tracking-wider text-red-600">Rejected</p>
            <p class="text-2xl font-extrabold text-[#0B1F3A] mt-2">{{ $stats['rejected'] }}</p>
        </a>
    </div>

    <!-- Recent Submissions -->
    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E8ECF3] flex items-center justify-between">
            <h2 class="text-sm font-extrabold text-[#0B1F3A]">Recent KYC Submissions</h2>
            <a href="{{ route('admin.kyc.index', ['status' => 'pending_review']) }}" class="text-xs font-bold text-[#F4511E] hover:underline">Filter Pending</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-bold">Customer</th>
                        <th class="px-5 py-3 font-bold">Type</th>
                        <th class="px-5 py-3 font-bold">Status</th>
                        <th class="px-5 py-3 font-bold">Reviewer</th>
                        <th class="px-5 py-3 font-bold">Submitted</th>
                        <th class="px-5 py-3 font-bold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($recent as $item)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5">
                                <p class="font-bold text-[#0B1F3A]">{{ $item->customer?->company_name ?: $item->customer?->contact_name }}</p>
                                <p class="text-xs text-slate-400">{{ $item->customer?->customer_code }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs font-semibold capitalize">{{ $item->kyc_type }}</td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100 text-[#0B1F3A]">{{ $item->statusLabel() }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-600">{{ $item->assignedReviewer?->name ?? 'Unassigned' }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-500">{{ $item->submitted_at?->format('d M Y, h:i A') ?? '—' }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('admin.kyc.show', $item) }}" class="text-xs font-bold text-[#F4511E] hover:underline">Review →</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-slate-400">No KYC submissions yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
