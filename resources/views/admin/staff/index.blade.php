@extends('admin.layouts.app')

@section('title', 'Staff Directory')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Staff Directory</h1>
            <p class="text-sm text-slate-500">Manage internal employees, departments, designations, and assigned responsibilities.</p>
        </div>
        @if(auth()->user()->hasPermission('staff.create'))
            <a href="{{ route('admin.staff.create') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold transition shadow-sm">
                + Add Staff Member
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    <form method="GET" class="bg-white rounded-2xl border border-[#E8ECF3] p-4 grid grid-cols-1 sm:grid-cols-4 gap-3 shadow-sm">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search code, name, email, role..." class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs">
        <select name="department" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs bg-white">
            <option value="">All Departments</option>
            @foreach($departments as $dept)
                <option value="{{ $dept }}" @selected(request('department') === $dept)>{{ $dept }}</option>
            @endforeach
        </select>
        <select name="employment_status" class="rounded-xl border border-[#E8ECF3] px-3 py-2 text-xs bg-white">
            <option value="">All Statuses</option>
            @foreach(['active' => 'Active', 'probation' => 'Probation', 'on_leave' => 'On Leave', 'resigned' => 'Resigned', 'terminated' => 'Terminated'] as $k => $v)
                <option value="{{ $k }}" @selected(request('employment_status') === $k)>{{ $v }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold">Filter</button>
            <a href="{{ route('admin.staff.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] text-xs font-bold text-slate-600">Reset</a>
        </div>
    </form>

    <div class="bg-white rounded-2xl border border-[#E8ECF3] overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F5F6FC] text-[11px] uppercase text-slate-500 border-b border-[#E8ECF3]">
                    <tr>
                        <th class="px-4 py-3">Employee</th>
                        <th class="px-4 py-3">Department &amp; Role</th>
                        <th class="px-4 py-3">Contact</th>
                        <th class="px-4 py-3">Assigned Customers</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8ECF3]">
                    @forelse($staffList as $staff)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3">
                                <div class="font-mono text-[11px] text-slate-400">{{ $staff->employee_code }}</div>
                                <div class="font-bold text-[#0B1F3A]">{{ $staff->user->name ?? 'Unlinked' }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-[#0B1F3A]">{{ $staff->designation ?: '—' }}</div>
                                <div class="text-slate-500">{{ $staff->department ?: 'General' }} &bull; {{ $staff->user->roles->pluck('name')->implode(', ') }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div>{{ $staff->work_email ?: $staff->user->email }}</div>
                                <div class="text-slate-500">{{ $staff->phone ?: 'No phone' }}</div>
                            </td>
                            <td class="px-4 py-3 font-bold text-[#0B1F3A]">{{ $staff->assigned_customers_count }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $staff->employment_status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ str_replace('_', ' ', $staff->employment_status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a href="{{ route('admin.staff.show', $staff) }}" class="text-[#F4511E] font-bold hover:underline">View</a>
                                @if(auth()->user()->hasPermission('staff.update'))
                                    <a href="{{ route('admin.staff.edit', $staff) }}" class="text-[#0B1F3A] font-bold hover:underline">Edit</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-400">No staff profiles created yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($staffList->hasPages())
            <div class="p-4 border-t border-[#E8ECF3]">{{ $staffList->links() }}</div>
        @endif
    </div>
</div>
@endsection
