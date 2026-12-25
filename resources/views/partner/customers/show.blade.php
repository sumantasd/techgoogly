@extends('layouts.partner')

@section('title', 'Customer Details')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <div class="text-xs font-mono text-slate-400">{{ $customer->customer_code }}</div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">{{ $customer->company_name ?: $customer->contact_name }}</h1>
            <p class="text-sm text-slate-500">{{ $customer->contact_name }} &bull; {{ $customer->email }} &bull; {{ $customer->phone ?: 'No phone' }}</p>
        </div>
        <a href="{{ route('partner.customers.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold">Back</a>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm space-y-2 text-xs">
            <h2 class="text-base font-extrabold text-[#0B1F3A] mb-2">Customer Summary</h2>
            <div><span class="text-slate-500">Approval Status:</span> <span class="font-bold">{{ $customer->approval_status }}</span></div>
            <div><span class="text-slate-500">Account Status:</span> <span class="font-bold">{{ $customer->status }}</span></div>
            <div><span class="text-slate-500">Portal Access:</span> <span class="font-bold">{{ $customer->login_status }}</span></div>
            <div><span class="text-slate-500">Location:</span> <span class="font-bold">{{ collect([$customer->city, $customer->country])->filter()->implode(', ') ?: 'N/A' }}</span></div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm space-y-3">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Projects ({{ $customer->projects->count() }})</h2>
            @forelse($customer->projects as $proj)
                <div class="p-3 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] flex justify-between text-xs">
                    <div>
                        <div class="font-bold text-[#0B1F3A]">{{ $proj->title }}</div>
                        <div class="text-slate-500">{{ $proj->project_code }} &bull; {{ $proj->status }}</div>
                    </div>
                    <span class="font-extrabold text-[#F4511E]">{{ $proj->progress_percent }}%</span>
                </div>
            @empty
                <p class="text-xs text-slate-400">No projects assigned yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
