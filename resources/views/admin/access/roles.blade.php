@extends('admin.layouts.app')

@section('title', 'Roles & Permissions')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A]">Roles &amp; Permissions Matrix</h1>
            <p class="text-sm text-slate-500">Configure granular module permissions per role. Admin retains full access by default.</p>
        </div>
        <a href="{{ route('admin.access.users.index') }}" class="px-4 py-2 rounded-xl bg-white border border-[#E8ECF3] text-xs font-bold text-[#0B1F3A]">Back to Users</a>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="space-y-6">
        @foreach($roles as $role)
            <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 shadow-sm">
                <form method="POST" action="{{ route('admin.access.roles.permissions', $role) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="flex items-center justify-between border-b border-[#E8ECF3] pb-3">
                        <div>
                            <h2 class="text-lg font-extrabold text-[#0B1F3A]">{{ $role->name }} <span class="text-xs font-mono text-slate-400">({{ $role->slug }})</span></h2>
                            <p class="text-xs text-slate-500">{{ $role->description }}</p>
                        </div>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold transition">
                            Save {{ $role->name }} Permissions
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        @foreach($permissions as $module => $perms)
                            <div class="rounded-xl bg-[#F5F6FC] border border-[#E8ECF3] p-3 space-y-2">
                                <div class="text-xs font-extrabold uppercase tracking-wider text-[#0B1F3A]">{{ $module }}</div>
                                @foreach($perms as $perm)
                                    <label class="flex items-center gap-2 text-xs text-slate-700">
                                        <input type="checkbox" name="permissions[]" value="{{ $perm->id }}" {{ $role->permissions->contains('id', $perm->id) ? 'checked' : '' }}>
                                        <span>{{ $perm->slug }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </form>
            </div>
        @endforeach
    </div>
</div>
@endsection
