@extends('admin.layouts.app')

@section('title', 'Edit Staff Profile')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <div class="text-xs font-mono text-slate-400">{{ $staff->employee_code }}</div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Edit Staff Profile</h1>
        </div>
        <a href="{{ route('admin.staff.show', $staff) }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Back</a>
    </div>

    <form method="POST" action="{{ route('admin.staff.update', $staff) }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4 shadow-sm">
        @csrf
        @method('PUT')
        @php $currentRole = $staff->user->roles->first()?->slug ?? 'staff'; @endphp
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Full Name *</label>
                <input type="text" name="name" value="{{ old('name', $staff->user->name) }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $staff->phone) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">RBAC Role *</label>
                <select name="role_slug" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm bg-white">
                    @foreach($roles as $role)
                        <option value="{{ $role->slug }}" @selected(old('role_slug', $currentRole) === $role->slug)>{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Department</label>
                <input type="text" name="department" value="{{ old('department', $staff->department) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Designation</label>
                <input type="text" name="designation" value="{{ old('designation', $staff->designation) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Joining Date</label>
                <input type="date" name="joining_date" value="{{ old('joining_date', $staff->joining_date?->format('Y-m-d')) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Employment Status *</label>
                <select name="employment_status" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm bg-white">
                    @foreach(['active' => 'Active', 'probation' => 'Probation', 'on_leave' => 'On Leave', 'resigned' => 'Resigned', 'terminated' => 'Terminated'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('employment_status', $staff->employment_status) === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Reporting Manager</label>
                <select name="reporting_to_user_id" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm bg-white">
                    <option value="">-- None --</option>
                    @foreach($managers as $mgr)
                        <option value="{{ $mgr->id }}" @selected((int) old('reporting_to_user_id', $staff->reporting_to_user_id) === (int) $mgr->id)>{{ $mgr->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Assigned Responsibilities</label>
            <textarea name="responsibilities" rows="3" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">{{ old('responsibilities', $staff->responsibilities) }}</textarea>
        </div>

        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-sm font-bold transition">Save Changes</button>
    </form>
</div>
@endsection
