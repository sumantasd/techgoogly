@extends('admin.layouts.app')
@section('title', 'Testimonials CMS')
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Testimonials CMS</h1>
            <p class="text-xs text-slate-500 mt-1">Manage client reviews, star ratings, and company logos.</p>
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-mono uppercase text-[10px]">
                    <tr>
                        <th class="px-6 py-3.5">Client Name</th>
                        <th class="px-6 py-3.5">Company & Role</th>
                        <th class="px-6 py-3.5">Rating</th>
                        <th class="px-6 py-3.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($testimonials as $t)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4 font-bold text-slate-900">{{ $t->client_name }}</td>
                            <td class="px-6 py-4 text-slate-600 font-medium">{{ $t->company }} ({{ $t->designation }})</td>
                            <td class="px-6 py-4 font-mono font-bold text-amber-500">{{ str_repeat('★', $t->rating) }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-800">{{ $t->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-6 py-8 text-center text-slate-400">No testimonials found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
