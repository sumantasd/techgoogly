@extends('admin.layouts.app')

@section('title', 'KYC Profiles')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Customer KYC Management</h1>
            <p class="text-sm text-slate-500">Review, verify, reject, or request additional information for customer KYC profiles.</p>
        </div>
        <a href="{{ route('admin.kyc.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A] hover:bg-slate-50">
            ← KYC Dashboard
        </a>
    </div>

    <!-- Filters -->
    <form method="GET" action="{{ route('admin.kyc.index') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
        <select name="status" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            <option value="">All Statuses</option>
            <option value="pending_review" @selected(request('status') === 'pending_review')>Pending Review</option>
            @foreach(\App\Models\CustomerKycProfile::STATUSES as $k => $label)
                <option value="{{ $k }}" @selected(request('status') === $k)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="kyc_type" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            <option value="">All Types</option>
            <option value="individual" @selected(request('kyc_type') === 'individual')>Individual</option>
            <option value="business" @selected(request('kyc_type') === 'business')>Business</option>
        </select>
        <select name="customer_id" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            <option value="">All Customers</option>
            @foreach($customers as $c)
                <option value="{{ $c->id }}" @selected((string) request('customer_id') === (string) $c->id)>{{ $c->company_name ?: $c->contact_name }}</option>
            @endforeach
        </select>
        <select name="reviewer_id" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            <option value="">All Reviewers</option>
            @foreach($reviewers as $rev)
                <option value="{{ $rev->id }}" @selected((string) request('reviewer_id') === (string) $rev->id)>{{ $rev->name }}</option>
            @endforeach
        </select>
        <input type="date" name="submitted_from" value="{{ request('submitted_from') }}" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
        <div class="flex gap-2">
            <button type="submit" class="flex-1 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold px-4 py-2 cursor-pointer">Filter</button>
            <a href="{{ route('admin.kyc.index') }}" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs font-bold text-slate-600 flex items-center">Reset</a>
        </div>
    </form>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-bold">Customer</th>
                        <th class="px-5 py-3 font-bold">KYC Type</th>
                        <th class="px-5 py-3 font-bold">Masked PAN</th>
                        <th class="px-5 py-3 font-bold">Status</th>
                        <th class="px-5 py-3 font-bold">Reviewer</th>
                        <th class="px-5 py-3 font-bold">Submitted</th>
                        <th class="px-5 py-3 font-bold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($profiles as $profile)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5">
                                <p class="font-bold text-[#0B1F3A]">{{ $profile->customer?->company_name ?: $profile->customer?->contact_name }}</p>
                                <p class="text-xs text-slate-400">{{ $profile->customer?->email }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs font-semibold capitalize">{{ $profile->kyc_type }}</td>
                            <td class="px-5 py-3.5 text-xs font-mono text-slate-600">{{ $profile->pan_masked ?? '—' }}</td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100 text-[#0B1F3A]">{{ $profile->statusLabel() }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-600">{{ $profile->assignedReviewer?->name ?? 'Unassigned' }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-500">{{ $profile->submitted_at?->format('d M Y') ?? '—' }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('admin.kyc.show', $profile) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-[#F4511E]/10 text-[#F4511E] text-xs font-bold hover:bg-[#F4511E] hover:text-white transition">
                                    Inspect
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-sm text-slate-400">No KYC profiles match the selected filters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($profiles->hasPages())
            <div class="px-5 py-4 border-t border-[#E8ECF3]">
                {{ $profiles->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
