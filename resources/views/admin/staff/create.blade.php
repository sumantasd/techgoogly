@extends('admin.layouts.app')

@section('title', 'Add Staff Member')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Add Staff Member</h1>
            <p class="text-sm text-slate-500">Create an employee profile and link a role-based portal account.</p>
        </div>
        <a href="{{ route('admin.staff.index') }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Back</a>
    </div>

    <form method="POST" action="{{ route('admin.staff.store') }}" class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4 shadow-sm">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Full Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Login Email *</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">RBAC Role *</label>
                <select name="role_slug" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm bg-white">
                    @foreach($roles as $role)
                        <option value="{{ $role->slug }}" @selected(old('role_slug', 'staff') === $role->slug)>{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Department</label>
                <input type="text" name="department" value="{{ old('department') }}" placeholder="e.g. Engineering, Design, Operations" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Designation</label>
                <input type="text" name="designation" value="{{ old('designation') }}" placeholder="e.g. Senior Laravel Developer" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Joining Date</label>
                <input type="date" name="joining_date" value="{{ old('joining_date', now()->toDateString()) }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Employment Status *</label>
                <select name="employment_status" required class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm bg-white">
                    @foreach(['active' => 'Active', 'probation' => 'Probation', 'on_leave' => 'On Leave', 'resigned' => 'Resigned', 'terminated' => 'Terminated'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('employment_status', 'active') === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Reporting Manager</label>
                <select name="reporting_to_user_id" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm bg-white">
                    <option value="">-- None --</option>
                    @foreach($managers as $mgr)
                        <option value="{{ $mgr->id }}" @selected((int) old('reporting_to_user_id') === (int) $mgr->id)>{{ $mgr->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Emergency Contact</label>
                <input type="text" name="emergency_contact" value="{{ old('emergency_contact') }}" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1">Assigned Responsibilities</label>
            <textarea name="responsibilities" rows="3" class="w-full rounded-xl border border-[#E8ECF3] px-3 py-2 text-sm">{{ old('responsibilities') }}</textarea>
        </div>

        <label class="flex items-center gap-2 text-sm font-semibold text-[#0B1F3A]">
            <input type="checkbox" name="send_invite" value="1" checked>
            <span>Send account setup invitation email immediately</span>
        </label>

        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-sm font-bold transition">Create Staff Profile</button>
    </form>
</div>
@endsection
