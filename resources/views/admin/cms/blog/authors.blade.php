@extends('admin.layouts.app')
@section('title', 'Journal Authors')
@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 flex items-center justify-between shadow-xs">
        <div>
            <span class="text-[11px] font-extrabold uppercase tracking-widest text-[#F4511E]">Insights &amp; Journal</span>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1">Article Authors (Admin &amp; Staff Directory)</h1>
            <p class="text-xs text-slate-500 mt-1">Authors are linked directly to existing Admin and Staff accounts without duplicating user records.</p>
        </div>
        <a href="{{ route('admin.staff.index') }}" class="px-4 py-2.5 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold">Manage Staff Directory</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3">Name</th>
                        <th class="px-6 py-3">Email</th>
                        <th class="px-6 py-3">Role</th>
                        <th class="px-6 py-3">Articles Authored</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($authors as $author)
                        <tr>
                            <td class="px-6 py-3.5 font-bold text-[#0B1F3A]">{{ $author->name }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $author->email }}</td>
                            <td class="px-6 py-3.5"><span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 font-bold text-[10px]">{{ $author->role }}</span></td>
                            <td class="px-6 py-3.5 font-bold text-[#F4511E]">{{ $author->posts_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
