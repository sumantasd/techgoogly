@extends('admin.layouts.app')
@section('title', 'Navigation CMS')
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Navigation &amp; Mega Menu CMS</h1>
            <p class="text-xs text-slate-500 mt-1">Manage header, mega menu, and footer links.</p>
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-mono uppercase text-[10px]">
                    <tr>
                        <th class="px-6 py-3.5">Menu Label</th>
                        <th class="px-6 py-3.5">Target URL</th>
                        <th class="px-6 py-3.5">Menu Location</th>
                        <th class="px-6 py-3.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($items as $item)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4 font-bold text-slate-900">{{ $item->label }}</td>
                            <td class="px-6 py-4 font-mono text-slate-500 text-[11px]">{{ $item->url ?? $item->route_name }}</td>
                            <td class="px-6 py-4 font-medium text-slate-600 capitalize">{{ $item->menu_location }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-800">{{ $item->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-6 py-8 text-center text-slate-400">No custom navigation items found. Mega menu powered dynamically by Service Categories.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
