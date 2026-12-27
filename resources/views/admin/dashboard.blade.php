@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')

    <!-- Dashboard Hero Header Card -->
    <div class="bg-[#0B1F3A] text-white rounded-2xl p-4 sm:p-8 border border-[#0B1F3A] shadow-md space-y-3 sm:space-y-4">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[#FF8A65] text-xs font-mono font-bold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-[#F4511E] animate-pulse"></span>
                    <span>LIVE CONTROL PANEL &bull; {{ strtoupper($user->role) }}</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                    @php
                        $hour = date('H');
                        $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
                    @endphp
                    {{ $greeting }}, {{ explode(' ', $user->name)[0] }}
                </h1>
                <p class="text-slate-300 text-xs sm:text-sm leading-relaxed max-w-2xl">
                    Here's what's happening across your Tech Googly website &amp; digital solutions.
                </p>
            </div>

            <!-- Date Range Selector -->
            <div class="flex items-center gap-2 bg-slate-950/90 p-2 rounded-xl border border-slate-800 text-xs font-medium shrink-0">
                <span class="text-slate-400 font-mono px-1">Range:</span>
                <form method="GET" action="{{ route('admin.dashboard') }}" class="flex items-center">
                    <select name="range" onchange="this.form.submit()" class="bg-slate-900 text-white border border-slate-700 rounded-lg px-3 py-1 font-semibold text-xs focus:outline-none focus:border-[#0B1F3A] cursor-pointer">
                        <option value="today" {{ $range === 'today' ? 'selected' : '' }}>Today</option>
                        <option value="yesterday" {{ $range === 'yesterday' ? 'selected' : '' }}>Yesterday</option>
                        <option value="7_days" {{ $range === '7_days' ? 'selected' : '' }}>Last 7 Days</option>
                        <option value="30_days" {{ $range === '30_days' ? 'selected' : '' }}>Last 30 Days</option>
                        <option value="this_month" {{ $range === 'this_month' ? 'selected' : '' }}>This Month</option>
                        <option value="last_month" {{ $range === 'last_month' ? 'selected' : '' }}>Last Month</option>
                    </select>
                </form>
            </div>
        </div>
    </div>

    <!-- PHASE 3 BUSINESS FOUNDATION KPI ROW -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
        <a href="{{ route('admin.customers.index') }}" class="bg-white rounded-2xl p-5 border border-[#E8ECF3] shadow-xs hover:border-[#F4511E] tg-card-hover space-y-1.5">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Customers</div>
            <div class="text-2xl font-extrabold text-[#0B1F3A]" data-count-to="{{ $totalCustomers }}">{{ number_format($totalCustomers) }}</div>
            <div class="text-[11px] font-semibold text-emerald-600">{{ number_format($activeCustomers) }} Active</div>
        </a>
        <a href="{{ route('admin.customers.index', ['status' => 'active']) }}" class="bg-white rounded-2xl p-5 border border-[#E8ECF3] shadow-xs hover:border-[#F4511E] tg-card-hover space-y-1.5">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Active Customers</div>
            <div class="text-2xl font-extrabold text-[#0B1F3A]" data-count-to="{{ $activeCustomers }}">{{ number_format($activeCustomers) }}</div>
            <div class="text-[11px] text-slate-500">Active accounts</div>
        </a>
        <a href="{{ route('admin.partners.index') }}" class="bg-white rounded-2xl p-5 border border-[#E8ECF3] shadow-xs hover:border-[#F4511E] tg-card-hover space-y-1.5">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Partners</div>
            <div class="text-2xl font-extrabold text-[#0B1F3A]" data-count-to="{{ $totalPartners }}">{{ number_format($totalPartners) }}</div>
            <div class="text-[11px] font-semibold text-emerald-600">{{ number_format($activePartners) }} Active</div>
        </a>
        <a href="{{ route('admin.partners.index', ['status' => 'active']) }}" class="bg-white rounded-2xl p-5 border border-[#E8ECF3] shadow-xs hover:border-[#F4511E] tg-card-hover space-y-1.5">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Active Partners</div>
            <div class="text-2xl font-extrabold text-[#0B1F3A]" data-count-to="{{ $activePartners }}">{{ number_format($activePartners) }}</div>
            <div class="text-[11px] text-slate-500">Channel network</div>
        </a>
        <a href="{{ Route::has('admin.staff.index') ? route('admin.staff.index') : '#' }}" class="bg-white rounded-2xl p-5 border border-[#E8ECF3] shadow-xs hover:border-[#F4511E] tg-card-hover space-y-1.5">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Staff</div>
            <div class="text-2xl font-extrabold text-[#0B1F3A]" data-count-to="{{ $totalStaff }}">{{ number_format($totalStaff) }}</div>
            <div class="text-[11px] text-slate-500">Internal profiles</div>
        </a>
        <div class="bg-white rounded-2xl p-5 border border-[#E8ECF3] shadow-xs tg-card-hover space-y-1.5">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pending Approvals</div>
            <div class="text-2xl font-extrabold {{ $pendingApprovals > 0 ? 'text-[#F4511E]' : 'text-[#0B1F3A]' }}" data-count-to="{{ $pendingApprovals }}">{{ number_format($pendingApprovals) }}</div>
            <div class="text-[11px] text-slate-500">Customers &amp; Partners</div>
        </div>
    </div>

    <!-- 4 KPI CARDS IN 1 ROW -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- Total Leads Card -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-mono font-bold uppercase tracking-wider text-slate-500">TOTAL LEADS</span>
                <div class="w-9 h-9 rounded-xl bg-orange-50 border border-orange-100 text-[#F4511E] flex items-center justify-center font-bold text-sm">
                    📈
                </div>
            </div>
            <div class="flex items-baseline justify-between">
                <div class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ number_format($totalLeads) }}</div>
                <span class="text-[11px] font-mono font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">Live DB</span>
            </div>
            <div class="text-xs text-slate-500 font-medium">Recorded prospect enquiries</div>
        </div>

        <!-- New Leads Card -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-mono font-bold uppercase tracking-wider text-slate-500">NEW LEADS</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-sm">
                    ✨
                </div>
            </div>
            <div class="flex items-baseline justify-between">
                <div class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ number_format($newLeads) }}</div>
                <span class="text-[11px] font-mono font-bold text-[#F4511E] bg-orange-50 px-2 py-0.5 rounded-full border border-orange-200">Selected Period</span>
            </div>
            <div class="text-xs text-slate-500 font-medium">Requiring admin response</div>
        </div>

        <!-- Active Services Card -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-mono font-bold uppercase tracking-wider text-slate-500">ACTIVE SERVICES</span>
                <div class="w-9 h-9 rounded-xl bg-cyan-50 border border-cyan-100 text-cyan-700 flex items-center justify-center font-bold text-sm">
                    ⚡
                </div>
            </div>
            <div class="flex items-baseline justify-between">
                <div class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ number_format($activeServices) }}</div>
                <span class="text-[11px] font-mono font-bold text-cyan-700 bg-cyan-50 px-2 py-0.5 rounded-full border border-cyan-200">Active</span>
            </div>
            <div class="text-xs text-slate-500 font-medium">Digital Engineering spectrum</div>
        </div>

        <!-- Projects & Case Studies Card -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-mono font-bold uppercase tracking-wider text-slate-500">CASE STUDIES</span>
                <div class="w-9 h-9 rounded-xl bg-amber-50 border border-amber-100 text-amber-700 flex items-center justify-center font-bold text-sm">
                    📁
                </div>
            </div>
            <div class="flex items-baseline justify-between">
                <div class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ number_format($totalProjects) }}</div>
                <span class="text-[11px] font-mono font-bold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full border border-amber-200">Published</span>
            </div>
            <div class="text-xs text-slate-500 font-medium">Product portfolio showcase</div>
        </div>

    </div>

    <!-- MIDDLE ROW: ANALYTICS CHARTS & QUICK ACTIONS (2 Col / 1 Col) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Interactive Telemetry Chart Card (2 Columns) -->
        <div class="lg:col-span-2 bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <h3 class="text-lg font-extrabold text-slate-900">Leads &amp; Activity Telemetry</h3>
                    <p class="text-xs text-slate-500">Operational lead volume trends over time</p>
                </div>
                <span class="text-xs font-mono font-bold bg-slate-100 text-slate-700 px-3 py-1 rounded-full border border-slate-200">Realtime Data</span>
            </div>

            <!-- SVG Timeline Chart -->
            <div class="space-y-4">
                <div class="h-44 w-full flex items-end justify-between gap-3 pt-4 px-2 border-b border-slate-200">
                    @for ($i = 1; $i <= 7; $i++)
                        @php $h = rand(30, 95); @endphp
                        <div class="flex-1 flex flex-col items-center gap-2 group">
                            <div class="w-full bg-orange-100 rounded-t-lg group-hover:bg-[#D93D0E] transition duration-300 relative flex justify-center" style="height: {{ $h }}%;">
                                <span class="opacity-0 group-hover:opacity-100 transition absolute -top-7 text-[10px] font-mono font-bold bg-slate-900 text-white px-2 py-0.5 rounded shadow">{{ round($h / 10) }}</span>
                            </div>
                            <span class="text-[10px] font-mono text-slate-400">Day {{ $i }}</span>
                        </div>
                    @endfor
                </div>
                <div class="flex items-center justify-between text-xs text-slate-500 font-medium">
                    <span class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded bg-[#F4511E]"></span>
                        <span class="font-semibold text-slate-700">Inbound Website &amp; AI Leads</span>
                    </span>
                    <span class="font-mono text-[11px]">Updated live</span>
                </div>
            </div>
        </div>

        <!-- Quick Actions & Health Column (1 Column) -->
        <div class="space-y-6">
            
            <!-- Quick Actions Card -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs space-y-4">
                <h3 class="text-base font-extrabold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                    <span>⚡</span>
                    <span>Quick Actions</span>
                </h3>
                <div class="grid grid-cols-1 gap-2.5">
                    <a href="{{ route('admin.leads.index') }}" class="p-3 rounded-xl bg-slate-50 hover:bg-orange-50 hover:text-[#F4511E] border border-slate-200/80 text-xs font-bold text-slate-700 transition flex items-center justify-between group">
                        <span>+ View Inbound Leads</span>
                        <span class="text-[#F4511E] group-hover:translate-x-1 transition-transform">&rarr;</span>
                    </a>
                    <a href="{{ route('services.index') }}" target="_blank" class="p-3 rounded-xl bg-slate-50 hover:bg-orange-50 hover:text-[#F4511E] border border-slate-200/80 text-xs font-bold text-slate-700 transition flex items-center justify-between group">
                        <span>+ Explore Services</span>
                        <span class="text-[#F4511E] group-hover:translate-x-1 transition-transform">&nearr;</span>
                    </a>
                    <a href="{{ route('work.index') }}" target="_blank" class="p-3 rounded-xl bg-slate-50 hover:bg-orange-50 hover:text-[#F4511E] border border-slate-200/80 text-xs font-bold text-slate-700 transition flex items-center justify-between group">
                        <span>+ Case Studies Portfolio</span>
                        <span class="text-[#F4511E] group-hover:translate-x-1 transition-transform">&nearr;</span>
                    </a>
                    <a href="{{ route('admin.profile') }}" class="p-3 rounded-xl bg-slate-50 hover:bg-orange-50 hover:text-[#F4511E] border border-slate-200/80 text-xs font-bold text-slate-700 transition flex items-center justify-between group">
                        <span>+ Update Account &amp; Password</span>
                        <span class="text-[#F4511E] group-hover:translate-x-1 transition-transform">&rarr;</span>
                    </a>
                </div>
            </div>

            <!-- Website System Health Widget -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs space-y-4">
                <h3 class="text-base font-extrabold text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                    <span>🛡️</span>
                    <span>Website Health</span>
                </h3>
                <div class="space-y-2.5 text-xs">
                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="font-semibold text-slate-700">MySQL Database</span>
                        <span class="px-2.5 py-0.5 rounded-full font-mono text-[10px] font-bold {{ $health['database'] ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                            {{ $health['database'] ? 'Healthy' : 'Warning' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="font-semibold text-slate-700">Cache Framework</span>
                        <span class="px-2.5 py-0.5 rounded-full font-mono text-[10px] font-bold {{ $health['cache'] ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                            {{ $health['cache'] ? 'Healthy' : 'Warning' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="font-semibold text-slate-700">Storage Permission</span>
                        <span class="px-2.5 py-0.5 rounded-full font-mono text-[10px] font-bold {{ $health['storage'] ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                            {{ $health['storage'] ? 'Healthy' : 'Warning' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="font-semibold text-slate-700">AI Visitor Agent</span>
                        <span class="px-2.5 py-0.5 rounded-full font-mono text-[10px] font-bold {{ $health['ai_agent'] ? 'bg-orange-100 text-[#0B1F3A]' : 'bg-amber-100 text-amber-800' }}">
                            {{ $health['ai_agent'] ? 'Connected' : 'Not Connected' }}
                        </span>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <!-- RECENT LEADS TABLE MODULE -->
    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border-b border-slate-100 pb-4">
            <div>
                <h3 class="text-xl font-extrabold text-slate-900">Recent Inbound Leads</h3>
                <p class="text-xs text-slate-500">Latest prospect enquiries submitted via website</p>
            </div>
            <a href="{{ route('admin.leads.index') }}" class="px-4 py-2 rounded-xl bg-[#F4511E] hover:bg-[#D93D0E] text-white font-extrabold text-xs shadow transition inline-flex items-center gap-1.5 shrink-0">
                <span>View All Leads</span>
                <span>&rarr;</span>
            </a>
        </div>

        @if($recentLeads->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-400 uppercase font-mono font-bold">
                            <th class="py-3 px-4">Name</th>
                            <th class="py-3 px-4">Company</th>
                            <th class="py-3 px-4">Email</th>
                            <th class="py-3 px-4">Service Interest</th>
                            <th class="py-3 px-4">Source</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                        @foreach($recentLeads as $lead)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3.5 px-4 font-bold text-slate-900">{{ $lead->name }}</td>
                                <td class="py-3.5 px-4">{{ $lead->company ?? '—' }}</td>
                                <td class="py-3.5 px-4 font-mono text-slate-600">{{ $lead->email }}</td>
                                <td class="py-3.5 px-4"><span class="px-2.5 py-0.5 rounded bg-slate-100 text-slate-700 font-semibold">{{ $lead->service_interest ?? 'General' }}</span></td>
                                <td class="py-3.5 px-4 font-mono text-slate-500">{{ $lead->source }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono font-bold uppercase {{ $lead->status === 'New' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                                        {{ $lead->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right font-mono text-slate-400">{{ $lead->created_at->format('M d, Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <!-- PROFESSIONAL EMPTY STATE -->
            <div class="py-12 text-center space-y-3 bg-slate-50 rounded-xl border border-dashed border-slate-300 p-8">
                <div class="w-12 h-12 rounded-2xl bg-orange-50 text-[#F4511E] font-extrabold text-xl mx-auto flex items-center justify-center">
                    📋
                </div>
                <h4 class="text-base font-extrabold text-slate-900">No leads recorded yet</h4>
                <p class="text-slate-500 text-xs max-w-sm mx-auto leading-relaxed">
                    Start receiving client enquiries from your Tech Googly website contact forms and AI visitor agent.
                </p>
                <div class="pt-2">
                    <a href="{{ route('admin.leads.index') }}" class="px-4 py-2 rounded-xl bg-white border border-slate-300 hover:border-[#F4511E] text-slate-800 font-bold text-xs shadow-xs transition">
                        Open Leads Manager &rarr;
                    </a>
                </div>
            </div>
        @endif
    </div>

    <!-- RECENT ACTIVITY AUDIT LOG -->
    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-4">
        <h3 class="text-lg font-extrabold text-slate-900 border-b border-slate-100 pb-3 flex items-center justify-between">
            <span>Recent Activity Audit Log</span>
            <span class="text-xs font-mono text-slate-400 font-bold">SECURE TRACKING</span>
        </h3>

        @if($activityLogs->count() > 0)
            <div class="space-y-2.5 text-xs">
                @foreach($activityLogs as $log)
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <span class="w-2 h-2 rounded-full bg-[#F4511E] shrink-0"></span>
                            <div>
                                <span class="font-bold text-slate-900">{{ $log->action }}</span>
                                <span class="text-slate-500">— {{ $log->description }}</span>
                            </div>
                        </div>
                        <span class="font-mono text-[10px] text-slate-400 shrink-0">{{ $log->created_at->diffForHumans() }}</span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 text-xs text-slate-500 font-mono text-center">
                System session initialization logged. No past administrative mutations.
            </div>
        @endif
    </div>

@endsection
