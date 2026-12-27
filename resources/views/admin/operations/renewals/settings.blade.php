@extends('admin.layouts.app')
@section('title', 'Renewal Reminder & Billing Settings')
@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between bg-white rounded-3xl p-6 border border-[#E8ECF3] shadow-xs">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Renewal Reminder &amp; Billing Settings</h1>
            <p class="text-xs text-slate-500 mt-0.5">Configure automated reminder intervals, service types, and maintenance auto-invoicing.</p>
        </div>
        <a href="{{ route('admin.renewals.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] text-xs font-bold text-[#0B1F3A]">&larr; Back</a>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-semibold text-emerald-800">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.renewals.settings.update') }}" class="bg-white rounded-3xl border border-[#E8ECF3] p-6 sm:p-8 shadow-xs space-y-5 text-xs">
        @csrf
        <div class="flex flex-wrap gap-6">
            <label class="inline-flex items-center gap-2 font-bold text-[#0B1F3A]">
                <input type="checkbox" name="enabled" value="1" @checked($settings->enabled)>
                <span>Enable Automated Renewal Reminders</span>
            </label>
            <label class="inline-flex items-center gap-2 font-bold text-[#0B1F3A]">
                <input type="checkbox" name="auto_create_maintenance_invoice" value="1" @checked($settings->auto_create_maintenance_invoice)>
                <span>Auto-Generate Invoices for Maintenance Billing Cycles</span>
            </label>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Before Due Intervals (Days, comma-separated)</label>
                <input type="text" name="before_intervals_text" value="{{ implode(', ', $settings->before_intervals ?? [30, 15, 7, 3, 0]) }}" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-mono">
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Overdue Intervals (Days, comma-separated)</label>
                <input type="text" name="after_intervals_text" value="{{ implode(', ', $settings->after_intervals ?? [1, 3, 7]) }}" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-mono">
            </div>
            <div class="space-y-1.5">
                <label class="block font-bold text-[#0B1F3A] uppercase text-[11px]">Recurring Overdue Every (Days)</label>
                <input type="number" min="1" max="90" name="recurring_overdue_every_days" value="{{ $settings->recurring_overdue_every_days ?? 7 }}" class="w-full h-10 rounded-xl border border-[#E8ECF3] bg-[#F5F6FC] px-3.5 text-sm font-mono">
            </div>
        </div>

        <div class="space-y-2">
            <div class="font-bold text-[#0B1F3A] uppercase text-[11px]">Enabled Service Reminder Types</div>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 p-4 rounded-2xl bg-[#F5F6FC] border border-[#E8ECF3]">
                @foreach(($settings->enabled_service_types ?? []) as $typeKey => $isOn)
                    <label class="inline-flex items-center gap-2 font-semibold text-[#0B1F3A]">
                        <input type="checkbox" name="enabled_service_types[]" value="{{ $typeKey }}" @checked($isOn)>
                        <span class="capitalize">{{ str_replace('_', ' ', $typeKey) }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#D93D0E] text-white font-extrabold cursor-pointer">Save Settings</button>
        </div>
    </form>
</div>
@endsection
