@extends('admin.layouts.app')

@section('title', 'Security & Activity Logs')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Security &amp; Activity Logs</h1>
            <p class="text-sm text-slate-500">Audit trail of logins, failed attempts, role/permission updates, and unauthorized access blocks.</p>
        </div>
        <a href="{{ route('admin.access.users.index') }}" class="px-4 py-2 rounded-xl bg-white border border-[#E8ECF3] text-xs font-bold text-[#0B1F3A]">Back to Users</a>
    </div>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] shadow-sm overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#E8ECF3] bg-[#F5F6FC] text-[11px] font-extrabold uppercase tracking-wider text-slate-600">
                    <th class="px-4 py-3">Timestamp</th>
                    <th class="px-4 py-3">User</th>
                    <th class="px-4 py-3">Module / Action</th>
                    <th class="px-4 py-3">Description</th>
                    <th class="px-4 py-3">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E8ECF3] text-xs">
                @foreach($logs as $log)
                    <tr>
                        <td class="px-4 py-3 text-slate-500 whitespace-nowrap">{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                        <td class="px-4 py-3 font-semibold text-[#0B1F3A]">{{ $log->user?->email ?? 'Guest' }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded bg-[#F5F6FC] border border-[#E8ECF3] font-mono">{{ $log->module }}.{{ $log->action }}</span>
                        </td>
                        <td class="px-4 py-3 text-slate-700">{{ $log->description }}</td>
                        <td class="px-4 py-3 font-mono text-slate-500">{{ $log->ip_address }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div>{{ $logs->links() }}</div>
</div>
@endsection
