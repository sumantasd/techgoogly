@extends('admin.layouts.app')

@section('title', 'Staff Profile')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="text-xs font-mono text-slate-400">{{ $staff->employee_code }}</div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">{{ $staff->user->name ?? 'Staff Member' }}</h1>
            <p class="text-sm text-slate-500">{{ $staff->designation ?: 'Team Member' }} &bull; {{ $staff->department ?: 'General' }} &bull; {{ $staff->work_email ?: $staff->user->email }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.staff.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Back</a>
            @if(auth()->user()->hasPermission('staff.update'))
                <a href="{{ route('admin.staff.edit', $staff) }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Edit</a>
                <form method="POST" action="{{ route('admin.staff.toggle-status', $staff) }}" onsubmit="return confirm('Change employment status?')">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold">
                        {{ in_array($staff->employment_status, ['active', 'probation', 'on_leave'], true) ? 'Mark Resigned' : 'Reactivate' }}
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-2.5 shadow-sm text-xs">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Employment Details</h2>
            <div><span class="text-slate-500">Status:</span> <span class="font-bold uppercase">{{ str_replace('_', ' ', $staff->employment_status) }}</span></div>
            <div><span class="text-slate-500">Role:</span> <span class="font-bold">{{ $staff->user->roles->pluck('name')->implode(', ') }}</span></div>
            <div><span class="text-slate-500">Joining Date:</span> <span class="font-bold">{{ $staff->joining_date?->format('d M Y') ?: '—' }}</span></div>
            <div><span class="text-slate-500">Reporting To:</span> <span class="font-bold">{{ $staff->reportingTo->name ?? '—' }}</span></div>
            <div><span class="text-slate-500">Phone:</span> <span class="font-bold">{{ $staff->phone ?: '—' }}</span></div>
            <div><span class="text-slate-500">Emergency Contact:</span> <span class="font-bold">{{ $staff->emergency_contact ?: '—' }}</span></div>
            @if($staff->responsibilities)
                <div class="pt-2 border-t border-[#E8ECF3]">
                    <div class="text-slate-500 mb-1 font-bold">Responsibilities</div>
                    <p class="text-slate-700 whitespace-pre-line">{{ $staff->responsibilities }}</p>
                </div>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-3 shadow-sm">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Assigned Customers ({{ $staff->assignedCustomers->count() }})</h2>
            @forelse($staff->assignedCustomers as $cust)
                <a href="{{ route('admin.customers.show', $cust) }}" class="block p-3 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] hover:border-[#F4511E] text-xs transition">
                    <div class="font-bold text-[#0B1F3A]">{{ $cust->company_name ?: $cust->contact_name }}</div>
                    <div class="text-slate-500">{{ $cust->customer_code }} &bull; {{ $cust->status }}</div>
                </a>
            @empty
                <p class="text-xs text-slate-400">No customers assigned to this staff member.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-3 shadow-sm">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Staff Activity History</h2>
            @forelse($activities as $act)
                <div class="text-xs border-b border-[#E8ECF3] pb-2">
                    <div class="font-semibold text-[#0B1F3A]">{{ $act->description }}</div>
                    <div class="text-slate-400">{{ $act->created_at?->diffForHumans() }}</div>
                </div>
            @empty
                <p class="text-xs text-slate-400">No activity recorded yet.</p>
            @endforelse
        </div>
    </div>

    @include('admin.partials.notes-and-documents', [
        'record' => $staff,
        'type' => 'staff',
        'canEdit' => auth()->user()->hasPermission('staff.update'),
    ])
</div>
@endsection
