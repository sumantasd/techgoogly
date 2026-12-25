@extends('admin.layouts.app')

@section('title', 'Customer Details')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="text-xs font-mono text-slate-400">{{ $customer->customer_code ?? '#' . $customer->id }}</div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">{{ $customer->company_name ?: $customer->contact_name }}</h1>
            <p class="text-sm text-slate-500">{{ $customer->contact_name }} &bull; {{ $customer->email }} &bull; {{ $customer->phone ?: 'No phone' }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.customers.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Back</a>
            @if(auth()->user()->hasPermission('customers.update'))
                <a href="{{ route('admin.customers.edit', $customer) }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Edit</a>
                @if($customer->approval_status === 'pending_approval')
                    <form method="POST" action="{{ route('admin.customers.approve', $customer) }}" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold">Approve Customer</button>
                    </form>
                @endif
                <form method="POST" action="{{ route('admin.customers.toggle-status', $customer) }}" class="inline" onsubmit="return confirm('Change customer status?')">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold">
                        {{ $customer->status === 'active' ? 'Deactivate' : 'Activate' }}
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
        <!-- Profile & Account Status -->
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4 shadow-sm">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Account &amp; Invitation Status</h2>
            <div class="space-y-2 text-xs">
                <div><span class="text-slate-500">Status:</span> <span class="font-bold">{{ $customer->status }}</span></div>
                <div><span class="text-slate-500">Lifecycle Stage:</span> <span class="font-bold uppercase">{{ str_replace('_', ' ', $customer->lifecycle_stage ?? 'onboarding') }}</span></div>
                <div><span class="text-slate-500">Assigned Staff:</span> <span class="font-bold">{{ $customer->assignedStaff->name ?? 'Unassigned' }}</span></div>
                <div><span class="text-slate-500">Approval:</span> <span class="font-bold">{{ $customer->approval_status }}</span></div>
                <div><span class="text-slate-500">Portal Login:</span> <span class="font-bold">{{ $customer->login_status }}</span></div>
                @if($activeInvitation)
                    <div class="text-amber-700 font-semibold">Active invitation expires {{ $activeInvitation->expires_at->diffForHumans() }}</div>
                @endif
            </div>

            @if(auth()->user()->hasPermission('customers.manage_login'))
                <div class="pt-2 border-t border-[#E8ECF3] flex flex-wrap gap-2">
                    @if(!$activeInvitation && $customer->login_status !== 'active')
                        <form method="POST" action="{{ route('admin.customers.invite', $customer) }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-xl bg-[#F4511E] text-white text-xs font-bold">Send Portal Invitation</button>
                        </form>
                    @elseif($customer->login_status !== 'active')
                        <form method="POST" action="{{ route('admin.customers.invite', $customer) }}">
                            @csrf
                            <input type="hidden" name="resend" value="1">
                            <button type="submit" class="px-4 py-2 rounded-xl bg-[#F4511E] text-white text-xs font-bold">Resend Invitation</button>
                        </form>
                    @endif
                </div>
            @endif
        </div>

        <!-- Partner Assignment & History -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4 shadow-sm">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Partner Assignment &amp; History</h2>

            @if(auth()->user()->hasPermission('customers.assign_partner'))
                <form method="POST" action="{{ route('admin.customers.assign-partner', $customer) }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end bg-[#F5F6FC] p-4 rounded-xl border border-[#E8ECF3]">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Channel Partner</label>
                        <select name="partner_id" required class="w-full rounded-lg border border-[#E8ECF3] px-2.5 py-2 text-xs bg-white">
                            @foreach($partners as $p)
                                <option value="{{ $p->id }}">{{ $p->company_name }} ({{ $p->partner_code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Assignment Mode</label>
                        <select name="mode" required class="w-full rounded-lg border border-[#E8ECF3] px-2.5 py-2 text-xs bg-white">
                            <option value="replace_primary">Set / Reassign Primary</option>
                            <option value="add_authorized">Authorize Additional Partner</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Notes</label>
                        <input type="text" name="notes" class="w-full rounded-lg border border-[#E8ECF3] px-2.5 py-2 text-xs bg-white" placeholder="Optional reason">
                    </div>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-[#0B1F3A] text-white text-xs font-bold hover:bg-[#F4511E] transition">Assign Partner</button>
                </form>
            @endif

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-[#E8ECF3] text-slate-500 uppercase">
                            <th class="py-2">Partner</th>
                            <th class="py-2">Type</th>
                            <th class="py-2">Assigned</th>
                            <th class="py-2">Status</th>
                            <th class="py-2 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E8ECF3]">
                        @forelse($customer->partners as $p)
                            <tr>
                                <td class="py-2 font-bold text-[#0B1F3A]">{{ $p->company_name }} ({{ $p->partner_code }})</td>
                                <td class="py-2">{{ $p->pivot->relationship_type }}</td>
                                <td class="py-2 text-slate-500">{{ $p->pivot->assigned_at }}</td>
                                <td class="py-2">
                                    <span class="px-2 py-0.5 rounded-full font-bold {{ $p->pivot->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $p->pivot->is_active ? 'Active' : 'Historical' }}
                                    </span>
                                </td>
                                <td class="py-2 text-right">
                                    @if($p->pivot->is_active && auth()->user()->hasPermission('customers.assign_partner'))
                                        <form method="POST" action="{{ route('admin.customers.revoke-partner', [$customer, $p->pivot->id]) }}">
                                            @csrf
                                            <button type="submit" class="text-red-600 font-bold hover:underline">Revoke</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-4 text-slate-400 text-center">No partner assignments yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Projects Summary & Activity History -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm space-y-3">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Projects Summary ({{ $customer->projects->count() }})</h2>
            @forelse($customer->projects as $proj)
                <div class="p-3 rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] flex justify-between items-center text-xs">
                    <div>
                        <div class="font-bold text-[#0B1F3A]">{{ $proj->title }}</div>
                        <div class="text-slate-500">{{ $proj->project_code }} &bull; {{ $proj->status }}</div>
                    </div>
                    <span class="font-extrabold text-[#F4511E]">{{ $proj->progress_percent }}%</span>
                </div>
            @empty
                <p class="text-xs text-slate-400">No projects linked to this customer yet.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm space-y-3">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Recent Activity</h2>
            @forelse($activities as $act)
                <div class="text-xs border-b border-[#E8ECF3] pb-2">
                    <div class="font-semibold text-[#0B1F3A]">{{ $act->description }}</div>
                    <div class="text-slate-400">{{ $act->created_at?->diffForHumans() }}</div>
                </div>
            @empty
                <p class="text-xs text-slate-400">No recorded activity yet.</p>
            @endforelse
        </div>
    </div>

    @include('admin.partials.notes-and-documents', [
        'record' => $customer,
        'type' => 'customer',
        'canEdit' => auth()->user()->hasPermission('customers.update'),
        'emailLogs' => $emailLogs,
    ])
</div>
@endsection
