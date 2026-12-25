@extends('admin.layouts.app')
@section('title', 'Client Logos CMS')
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Client Logos CMS</h1>
            <p class="text-xs text-slate-500 mt-1">Manage homepage client logos, display order, optional website URLs, and active status.</p>
        </div>
        <a href="{{ route('admin.cms.client-logos.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold transition shadow-xs">
            <span>+ Add Client Logo</span>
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
                        <th class="px-6 py-3.5">Logo</th>
                        <th class="px-6 py-3.5">Client Name</th>
                        <th class="px-6 py-3.5">Website URL</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($clientLogos as $logo)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4 font-mono font-bold text-slate-500">#{{ $logo->sort_order }}</td>
                            <td class="px-6 py-4">
                                <div class="w-24 h-12 rounded-xl border border-slate-200 bg-white p-1.5 flex items-center justify-center">
                                    <img src="{{ $logo->logo_url }}" alt="{{ $logo->name }}" class="max-h-full max-w-full object-contain">
                                </div>
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-900">{{ $logo->name }}</td>
                            <td class="px-6 py-4">
                                @if($logo->website_url)
                                    <a href="{{ $logo->website_url }}" target="_blank" rel="noopener noreferrer" class="text-violet-700 hover:underline font-mono">{{ $logo->website_url }}</a>
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <form action="{{ route('admin.cms.client-logos.toggle', $logo) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase transition {{ $logo->is_active ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                        {{ $logo->is_active ? 'Active' : 'Disabled' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.cms.client-logos.edit', $logo) }}" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">Edit</a>
                                    <form action="{{ route('admin.cms.client-logos.destroy', $logo) }}" method="POST" onsubmit="return confirm('Delete this client logo?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-8 text-center text-slate-400">No client logos found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($clientLogos->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $clientLogos->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
