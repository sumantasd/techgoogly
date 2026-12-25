@extends('admin.layouts.app')
@section('title', 'Team Members CMS')
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Team Members CMS</h1>
            <p class="text-xs text-slate-500 mt-1">Manage team profiles, portraits, biographies, social links, display order, and active status for the Company page.</p>
        </div>
        <a href="{{ route('admin.cms.team-members.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold transition shadow-xs">
            <span>+ Add Team Member</span>
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-mono uppercase text-[10px]">
                    <tr>
                        <th class="px-6 py-3.5">Order</th>
                        <th class="px-6 py-3.5">Photo</th>
                        <th class="px-6 py-3.5">Name &amp; Designation</th>
                        <th class="px-6 py-3.5">Links</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($teamMembers as $member)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4 font-mono font-bold text-slate-500">#{{ $member->sort_order }}</td>
                            <td class="px-6 py-4">
                                <div class="w-12 h-12 rounded-xl border border-slate-200 bg-slate-50 overflow-hidden flex items-center justify-center">
                                    @if($member->photo_url)
                                        <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-xs font-extrabold text-slate-400">{{ collect(explode(' ', $member->name))->map(fn($p) => substr($p, 0, 1))->take(2)->implode('') }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-900">{{ $member->name }}</div>
                                <div class="text-[11px] text-slate-500">{{ $member->designation }}</div>
                            </td>
                            <td class="px-6 py-4 space-y-1">
                                @if($member->linkedin_url)
                                    <div><a href="{{ $member->linkedin_url }}" target="_blank" rel="noopener noreferrer" class="text-violet-700 hover:underline font-mono">LinkedIn</a></div>
                                @endif
                                @if($member->social_url)
                                    <div><a href="{{ $member->social_url }}" target="_blank" rel="noopener noreferrer" class="text-slate-600 hover:underline font-mono">Social</a></div>
                                @endif
                                @if(!$member->linkedin_url && !$member->social_url)
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <form action="{{ route('admin.cms.team-members.toggle', $member) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase transition {{ $member->is_active ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                        {{ $member->is_active ? 'Active' : 'Disabled' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.cms.team-members.edit', $member) }}" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">Edit</a>
                                    <form action="{{ route('admin.cms.team-members.destroy', $member) }}" method="POST" onsubmit="return confirm('Delete this team member?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-400">No team members added yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($teamMembers->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $teamMembers->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
