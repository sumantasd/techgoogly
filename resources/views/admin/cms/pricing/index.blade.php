@extends('admin.layouts.app')
@section('title', 'Pricing CMS')
@section('content')
<div class="space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Pricing Architecture CMS (4 Groups • 20 Services • 60 Packages)</h1>
            <p class="text-xs text-slate-500 mt-1">Manage Low, Medium &amp; High dual-currency packages per service plus General Enterprise Pods.</p>
        </div>
        <a href="{{ route('admin.cms.pricing.create') }}" class="px-4 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-700 text-white text-xs font-bold shadow-xs transition shrink-0">+ New Package</a>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold">{{ session('error') }}</div>
    @endif

    {{-- 4 GROUP × 5 SERVICE × 3 TIER CONFIGURATION MATRIX --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-5">
        @foreach($matrix as $gKey => $group)
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
                <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                    <h2 class="text-sm font-extrabold text-slate-900">{{ $group['label'] }}</h2>
                    <span class="text-[11px] font-bold text-slate-500">5 Services &times; 3 Tiers</span>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach($group['services'] as $sSlug => $svc)
                        <div class="px-5 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                            <span class="font-bold text-slate-800">{{ $svc['name'] }}</span>
                            <div class="flex flex-wrap items-center gap-1.5">
                                @foreach(['low' => 'LOW', 'medium' => 'MED', 'high' => 'HIGH'] as $tKey => $tLbl)
                                    @php $pkg = $svc['tiers'][$tKey] ?? null; @endphp
                                    @if($pkg)
                                        <a href="{{ route('admin.cms.pricing.edit', $pkg) }}"
                                           title="{{ $pkg->name }} ({{ $pkg->formatted_usd }} / {{ $pkg->formatted_inr }})"
                                           class="px-2.5 py-1 rounded-lg text-[10px] font-extrabold {{ $pkg->status === 'published' && $pkg->has_complete_currency ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                            {{ $tLbl }}: {{ $pkg->status === 'published' ? ($pkg->has_complete_currency ? 'Configured' : 'Needs INR/USD') : 'Draft' }}
                                        </a>
                                    @else
                                        <a href="{{ route('admin.cms.pricing.create', ['service_slug' => $sSlug, 'tier_level' => $tKey]) }}"
                                           class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-slate-100 text-slate-500 hover:bg-violet-100 hover:text-violet-700">
                                            + {{ $tLbl }}
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    {{-- FILTERS --}}
    <form method="GET" action="{{ route('admin.cms.pricing.index') }}" class="bg-white p-4 rounded-2xl border border-slate-200 flex flex-wrap items-center gap-3">
        <select name="service_group" onchange="this.form.submit()" class="rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-700">
            <option value="">All Service Groups</option>
            <option value="universal" @selected(request('service_group') === 'universal')>Main Universal Pricing</option>
            <option value="general" @selected(request('service_group') === 'general')>General (Enterprise Pods)</option>
            @foreach($groups as $gKey => $g)
                <option value="{{ $gKey }}" @selected(request('service_group') === $gKey)>{{ $g['label'] }}</option>
            @endforeach
        </select>
        <select name="service_slug" onchange="this.form.submit()" class="rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-700">
            <option value="">All 20 Services</option>
            @foreach($serviceMap as $sSlug => $sInfo)
                <option value="{{ $sSlug }}" @selected(request('service_slug') === $sSlug)>{{ $sInfo['label'] }}</option>
            @endforeach
        </select>
        <select name="tier_level" onchange="this.form.submit()" class="rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-700">
            <option value="">All Tiers</option>
            @foreach($tiers as $tKey => $tLabel)
                <option value="{{ $tKey }}" @selected(request('tier_level') === $tKey)>{{ $tLabel }}</option>
            @endforeach
        </select>
        @if(request()->hasAny(['service_group', 'service_slug', 'tier_level']))
            <a href="{{ route('admin.cms.pricing.index') }}" class="text-xs font-bold text-violet-600 hover:underline">Reset Filters</a>
        @endif
    </form>

    <form id="reorder-form" action="{{ route('admin.cms.pricing.reorder') }}" method="POST" class="hidden">@csrf</form>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-mono uppercase text-[10px]">
                    <tr>
                        <th class="px-4 py-3.5 w-20">Order</th>
                        <th class="px-6 py-3.5">Package Name</th>
                        <th class="px-6 py-3.5">Service / Tier</th>
                        <th class="px-6 py-3.5">USD / INR Pricing</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($plans as $plan)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-4 py-4">
                                <input type="number" min="0" form="reorder-form" name="orders[{{ $plan->id }}]" value="{{ $plan->sort_order }}" class="w-14 rounded-lg border border-slate-200 px-2 py-1 text-center font-mono text-xs">
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-900">
                                {{ $plan->name }}
                                @if($plan->is_featured)
                                    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">Recommended</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-600 font-medium">
                                <div>{{ $plan->category_label }}</div>
                                @if($plan->tier_level)
                                    <span class="text-[10px] font-bold uppercase text-violet-600">{{ strtoupper($plan->tier_level) }} Tier</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-mono text-xs">
                                <div class="font-bold text-violet-700">{{ $plan->formatted_usd }}</div>
                                <div class="font-bold {{ $plan->has_complete_currency ? 'text-emerald-700' : 'text-amber-700' }}">{{ $plan->formatted_inr }}</div>
                                @if(!$plan->has_complete_currency)
                                    <span class="inline-block mt-0.5 px-2 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-bold">Incomplete Currency</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <form action="{{ route('admin.cms.pricing.toggle', $plan) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $plan->status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $plan->status }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.cms.pricing.show', $plan) }}" class="text-slate-600 hover:underline font-bold">View</a>
                                <a href="{{ route('admin.cms.pricing.edit', $plan) }}" class="text-violet-600 hover:underline font-bold">Edit</a>
                                <form action="{{ route('admin.cms.pricing.duplicate', $plan) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-sky-600 hover:underline font-bold">Duplicate</button>
                                </form>
                                <form action="{{ route('admin.cms.pricing.destroy', $plan) }}" method="POST" class="inline" onsubmit="return confirm('Delete this pricing package?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline font-bold">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-8 text-center text-slate-400">No pricing packages found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-3 bg-slate-50 border-t border-slate-200 flex items-center justify-between">
            <button type="submit" form="reorder-form" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold">Save Order</button>
            <div>{{ $plans->links() }}</div>
        </div>
    </div>
</div>
@endsection
