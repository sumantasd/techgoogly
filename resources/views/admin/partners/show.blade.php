@extends('admin.layouts.app')

@section('title', 'Channel Partner Details')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="text-xs font-mono text-slate-400">{{ $partner->partner_code }}</div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">{{ $partner->company_name }}</h1>
            <p class="text-sm text-slate-500">{{ $partner->contact_name }} &bull; {{ $partner->email }} &bull; {{ $partner->phone ?: 'No phone' }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.partners.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Back</a>
            @if(auth()->user()->hasPermission('partners.update'))
                <a href="{{ route('admin.partners.edit', $partner) }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Edit</a>
                @if(($partner->verification_status ?? 'pending') !== 'verified')
                    <form method="POST" action="{{ route('admin.partners.verify', $partner) }}" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold">Verify Partner</button>
                    </form>
                @endif
                @if(($partner->verification_status ?? 'pending') !== 'rejected')
                    <form method="POST" action="{{ route('admin.partners.reject', $partner) }}" class="inline" onsubmit="return confirm('Mark partner as rejected?')">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-xl bg-red-600 text-white text-xs font-bold">Reject</button>
                    </form>
                @endif
                <form method="POST" action="{{ route('admin.partners.toggle-status', $partner) }}" class="inline" onsubmit="return confirm('Change partner status?')">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold">
                        {{ $partner->status === 'active' ? 'Deactivate' : 'Activate' }}
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 break-all">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-3 shadow-sm text-xs">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Partner Account &amp; Commission</h2>
            <div><span class="text-slate-500">Status:</span> <span class="font-bold">{{ $partner->status }}</span></div>
            <div><span class="text-slate-500">Verification:</span> <span class="font-bold uppercase">{{ $partner->verification_status ?? 'pending' }}</span></div>
            <div><span class="text-slate-500">Referral Code:</span> <span class="font-mono font-bold text-[#F4511E]">{{ $partner->referral_code ?? 'Not generated' }}</span></div>
            <div><span class="text-slate-500">Commission Config:</span> <span class="font-bold">{{ strtoupper($partner->commission_type ?? 'none') }} {{ ($partner->commission_type ?? 'none') === 'percentage' ? ($partner->commission_rate . '%') : (($partner->commission_type ?? 'none') === 'fixed' ? ('₹' . number_format((float) $partner->commission_rate, 2)) : '') }}</span></div>
            <div><span class="text-slate-500">Assigned Customers:</span> <span class="font-bold">{{ $partner->activeCustomers->count() }}</span></div>
            <div><span class="text-slate-500">Projects:</span> <span class="font-bold">{{ $partner->projects->count() }}</span></div>
            <div><span class="text-slate-500">Portal Login:</span> <span class="font-bold">{{ $partner->user ? $partner->user->status : 'Not created' }}</span></div>
            @if($activeInvitation)
                <div class="text-amber-700 font-semibold">Active invitation expires {{ $activeInvitation->expires_at->diffForHumans() }}</div>
            @endif

            @if(auth()->user()->hasPermission('partners.update'))
                <div class="pt-3 border-t border-[#E8ECF3]">
                    @if(!$activeInvitation && (!$partner->user || $partner->user->status !== 'active'))
                        <form method="POST" action="{{ route('admin.partners.invite', $partner) }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-xl bg-[#F4511E] text-white text-xs font-bold">Send Partner Invitation</button>
                        </form>
                    @elseif(!$partner->user || $partner->user->status !== 'active')
                        <form method="POST" action="{{ route('admin.partners.invite', $partner) }}">
                            @csrf
                            <input type="hidden" name="resend" value="1">
                            <button type="submit" class="px-4 py-2 rounded-xl bg-[#F4511E] text-white text-xs font-bold">Resend Invitation</button>
                        </form>
                    @endif
                </div>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-3 shadow-sm">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Assigned Customers ({{ $partner->activeCustomers->count() }})</h2>
            @forelse($partner->activeCustomers as $c)
                <a href="{{ route('admin.customers.show', $c) }}" class="block p-3 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] hover:border-[#F4511E] text-xs transition">
                    <div class="font-bold text-[#0B1F3A]">{{ $c->company_name ?: $c->contact_name }}</div>
                    <div class="text-slate-500">{{ $c->customer_code }} &bull; {{ $c->pivot->relationship_type }}</div>
                </a>
            @empty
                <p class="text-xs text-slate-400">No customers assigned yet.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-3 shadow-sm">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Recent Activity</h2>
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
        'record' => $partner,
        'type' => 'partner',
        'canEdit' => auth()->user()->hasPermission('partners.update'),
        'emailLogs' => $emailLogs,
    ])
</div>
@endsection
