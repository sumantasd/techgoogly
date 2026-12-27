@extends('admin.layouts.app')

@section('title', 'Communication & Email Logs')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Communication &amp; Zoho CPaaS Email Center</h1>
        <p class="text-sm text-slate-500">Manage Zoho CPaaS REST API status, test emails, templates, event rules, and queued delivery logs.</p>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <!-- Provider Status & Stats -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm space-y-3 text-xs">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-extrabold text-[#0B1F3A]">Zoho CPaaS Provider Status</h2>
                <span class="px-3 py-1 rounded-full font-bold {{ $statusSummary['configured'] ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                    {{ $statusSummary['configured'] ? 'Configured & Enabled' : ($statusSummary['enabled'] ? 'Enabled (Missing Credentials)' : 'Disabled (ZOHO_CPAAS_ENABLED=false)') }}
                </span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                <div><span class="text-slate-500">Endpoint:</span> <span class="font-mono font-semibold text-[#0B1F3A]">{{ $statusSummary['api_url'] }}</span></div>
                <div><span class="text-slate-500">API Token:</span> <span class="font-bold">{{ $statusSummary['token_present'] ? 'Configured (Hidden)' : 'Not Set' }}</span></div>
                <div><span class="text-slate-500">Sender:</span> <span class="font-semibold">{{ $statusSummary['from_name'] }} &lt;{{ $statusSummary['from_email'] }}&gt;</span></div>
                <div><span class="text-slate-500">Reply-To / Queue:</span> <span class="font-semibold">{{ $statusSummary['reply_to'] }} &bull; {{ $statusSummary['queue_driver'] }}</span></div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm space-y-3">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Send Test Email</h2>
            <form method="POST" action="{{ route('admin.communications.test') }}" class="space-y-3">
                @csrf
                <input type="email" name="test_email" required placeholder="recipient@example.com" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
                <input type="text" name="subject" placeholder="Optional subject" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold transition">Send Test Email</button>
            </form>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-7 gap-3">
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-4"><div class="text-xs text-slate-500">Total Logged</div><div class="text-2xl font-extrabold text-[#0B1F3A]">{{ $stats['total'] }}</div></div>
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-4"><div class="text-xs text-slate-500">Queued</div><div class="text-2xl font-extrabold text-amber-600">{{ $stats['queued'] }}</div></div>
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-4"><div class="text-xs text-slate-500">Processing</div><div class="text-2xl font-extrabold text-sky-600">{{ $stats['processing'] ?? 0 }}</div></div>
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-4"><div class="text-xs text-slate-500">API Accepted</div><div class="text-2xl font-extrabold text-indigo-600">{{ $stats['accepted'] }}</div></div>
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-4"><div class="text-xs text-slate-500">Delivered</div><div class="text-2xl font-extrabold text-emerald-600">{{ $stats['delivered'] ?? 0 }}</div></div>
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-4"><div class="text-xs text-slate-500">Bounced</div><div class="text-2xl font-extrabold text-orange-600">{{ $stats['bounced'] ?? 0 }}</div></div>
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-4"><div class="text-xs text-slate-500">Failed</div><div class="text-2xl font-extrabold text-red-600">{{ $stats['failed'] }}</div></div>
    </div>

    @if(isset($queueSummary) && $queueSummary['connection'] === 'database' && $queueSummary['pending_jobs'] > 0)
        <div class="rounded-2xl bg-amber-50 border border-amber-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-amber-900">
            <div>
                <strong>Queue Worker Notice:</strong>
                <span class="font-mono font-bold">{{ $queueSummary['pending_jobs'] }}</span> job(s) are waiting in the database queue (`QUEUE_CONNECTION=database`). Start a worker (`php artisan queue:work --tries=4`) or run them manually.
                @if($queueSummary['failed_jobs'] > 0)
                    <span class="text-red-700 font-bold ml-1">Failed jobs table: {{ $queueSummary['failed_jobs'] }}.</span>
                @endif
            </div>
            <form method="POST" action="{{ route('admin.communications.process-queue') }}">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#0B1F3A] hover:bg-[#172B45] text-white font-bold text-xs whitespace-nowrap cursor-pointer">
                    Process Pending Queue
                </button>
            </form>
        </div>
    @endif

    <!-- Delivery Logs -->
    <div id="logs" class="bg-white rounded-2xl border border-[#E8ECF3] shadow-sm overflow-x-auto">
        <div class="p-4 border-b border-[#E8ECF3] flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Email Delivery Logs</h2>
            <form method="GET" class="flex gap-2">
                <select name="status" class="rounded-lg border border-[#E8ECF3] px-2.5 py-1.5 text-xs">
                    <option value="">All Statuses</option>
                    @foreach(['queued' => 'Queued', 'sending' => 'Processing', 'accepted' => 'API Accepted', 'delivered' => 'Delivered', 'bounced' => 'Bounced', 'failed' => 'Failed', 'skipped' => 'Skipped'] as $sVal => $sLabel)
                        <option value="{{ $sVal }}" @selected(request('status') === $sVal)>{{ $sLabel }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#0B1F3A] text-white text-xs font-bold">Filter</button>
            </form>
        </div>
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-[#E8ECF3] bg-[#F5F6FC] text-slate-600 uppercase">
                    <th class="px-4 py-3">Event &amp; Recipient</th>
                    <th class="px-4 py-3">Subject</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Provider Request ID</th>
                    <th class="px-4 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E8ECF3]">
                @forelse($logs as $log)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="font-mono text-[11px] text-[#F4511E]">{{ $log->event_key }}</div>
                            <div class="font-bold text-[#0B1F3A]">{{ $log->recipient_email }}</div>
                        </td>
                        <td class="px-4 py-3 text-slate-700">{{ $log->subject }}</td>
                        <td class="px-4 py-3">
                            @php
                                $statusLabel = match ($log->status) {
                                    'accepted' => 'API Accepted',
                                    'delivered' => 'Delivered',
                                    'bounced' => 'Bounced',
                                    'sending' => 'Processing',
                                    'queued' => 'Queued',
                                    'failed' => 'Failed',
                                    default => ucfirst((string) $log->status),
                                };
                                $statusClass = match ($log->status) {
                                    'delivered' => 'bg-emerald-50 text-emerald-700',
                                    'accepted' => 'bg-indigo-50 text-indigo-700',
                                    'bounced' => 'bg-orange-50 text-orange-700',
                                    'failed' => 'bg-red-50 text-red-700',
                                    'sending' => 'bg-sky-50 text-sky-700',
                                    default => 'bg-amber-50 text-amber-700',
                                };
                            @endphp
                            <span class="px-2 py-0.5 rounded-full font-bold {{ $statusClass }}">
                                {{ $statusLabel }} &bull; Attempts: {{ $log->attempts }}
                            </span>
                            @if($log->error_message)
                                <div class="text-[11px] text-red-600 mt-1">{{ $log->error_message }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-mono text-[11px] text-slate-500">{{ $log->provider_request_id ?? '—' }}</td>
                        <td class="px-4 py-3 text-right">
                            @if(in_array($log->status, ['failed', 'skipped'], true))
                                <form method="POST" action="{{ route('admin.communications.retry', $log) }}">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 rounded-lg bg-[#0B1F3A] text-white font-bold hover:bg-[#F4511E]">Retry</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">No email logs recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $logs->links() }}</div>

    <!-- Event Rules & Templates -->
    <div id="rules" class="bg-white rounded-2xl border border-[#E8ECF3] shadow-sm overflow-x-auto">
        <div class="p-4 border-b border-[#E8ECF3]">
            <h2 class="text-base font-extrabold text-[#0B1F3A]">Notification Event Rules &amp; Templates</h2>
        </div>
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-[#E8ECF3] bg-[#F5F6FC] text-slate-600 uppercase">
                    <th class="px-4 py-3">Event</th>
                    <th class="px-4 py-3">Module Status</th>
                    <th class="px-4 py-3">Recipients &amp; Toggle</th>
                    <th class="px-4 py-3 text-right">Template</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E8ECF3]">
                @php $tplByKey = $templates->keyBy('event_key'); @endphp
                @foreach($rules as $rule)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="font-bold text-[#0B1F3A]">{{ $rule->label }}</div>
                            <div class="font-mono text-[11px] text-slate-400">{{ $rule->category }}.{{ $rule->event_key }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full font-bold {{ $rule->is_implemented ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $rule->is_implemented ? 'Active Module' : 'Prepared (Future Phase)' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.communications.rules.update', $rule) }}" class="flex flex-wrap items-center gap-3">
                                @csrf
                                @method('PUT')
                                <label class="inline-flex items-center gap-1"><input type="checkbox" name="is_enabled" value="1" @checked($rule->is_enabled)> Enabled</label>
                                <label class="inline-flex items-center gap-1"><input type="checkbox" name="notify_customer" value="1" @checked($rule->notify_customer)> Customer</label>
                                <label class="inline-flex items-center gap-1"><input type="checkbox" name="notify_partner" value="1" @checked($rule->notify_partner)> Partner</label>
                                <label class="inline-flex items-center gap-1"><input type="checkbox" name="notify_admin" value="1" @checked($rule->notify_admin)> Admin</label>
                                <button type="submit" class="px-2.5 py-1 rounded bg-[#0B1F3A] text-white font-bold">Save</button>
                            </form>
                        </td>
                        <td class="px-4 py-3 text-right">
                            @if($tpl = $tplByKey->get($rule->event_key))
                                <a href="{{ route('admin.communications.templates.edit', $tpl) }}" class="px-3 py-1 rounded-lg border border-[#E8ECF3] font-bold text-[#0B1F3A] hover:border-[#F4511E]">Edit Template</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
