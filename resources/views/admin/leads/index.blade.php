@extends('admin.layouts.app')

@section('title', 'Leads & Enquiries')

@section('content')

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Leads &amp; Enquiries Manager</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Track, filter, and manage prospect enquiries from your website &amp; AI Visitor Agent.</p>
        </div>

        <button onclick="document.getElementById('addLeadModal').classList.remove('hidden')" class="px-5 py-3 rounded-xl bg-violet-700 hover:bg-violet-800 text-white font-extrabold text-xs shadow-lg shadow-violet-200 transition flex items-center gap-2 cursor-pointer">
            <span>+ Log New Lead</span>
        </button>
    </div>

    <!-- Filters & Search Bar -->
    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.leads.index') }}" class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search by name, email, company..." class="px-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 focus:outline-none focus:border-violet-600 w-full sm:w-64">
            
            <select name="status" onchange="this.form.submit()" class="px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 focus:outline-none focus:border-violet-600">
                <option value="">All Statuses</option>
                <option value="New" {{ $status === 'New' ? 'selected' : '' }}>New</option>
                <option value="In Progress" {{ $status === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                <option value="Qualified" {{ $status === 'Qualified' ? 'selected' : '' }}>Qualified</option>
                <option value="Closed" {{ $status === 'Closed' ? 'selected' : '' }}>Closed</option>
            </select>

            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white font-bold text-xs hover:bg-slate-800 transition">Filter</button>
        </form>

        <div class="text-xs text-slate-500 font-mono">
            Showing <strong class="text-slate-900">{{ $leads->total() }}</strong> total record(s)
        </div>
    </div>

    <!-- Leads Table -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">
        @if($leads->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-400 uppercase font-mono font-bold">
                            <th class="py-3 px-4">Prospect Name</th>
                            <th class="py-3 px-4">Company</th>
                            <th class="py-3 px-4">Contact Email</th>
                            <th class="py-3 px-4">Service Interest</th>
                            <th class="py-3 px-4">Source</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                        @foreach($leads as $lead)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3.5 px-4 font-bold text-slate-900">
                                    <div>{{ $lead->name }}</div>
                                    @if($lead->phone)<div class="text-[10px] font-mono text-slate-400">{{ $lead->phone }}</div>@endif
                                </td>
                                <td class="py-3.5 px-4">{{ $lead->company ?? '—' }}</td>
                                <td class="py-3.5 px-4 font-mono text-slate-600">{{ $lead->email }}</td>
                                <td class="py-3.5 px-4"><span class="px-2.5 py-1 rounded bg-slate-100 text-slate-700 font-semibold">{{ $lead->service_interest ?? 'General' }}</span></td>
                                <td class="py-3.5 px-4 font-mono text-slate-500">{{ $lead->source }}</td>
                                <td class="py-3.5 px-4">
                                    <form method="POST" action="{{ route('admin.leads.status', $lead->id) }}">
                                        @csrf
                                        <select name="status" onchange="this.form.submit()" class="px-2.5 py-1 rounded-full text-[10px] font-mono font-bold uppercase cursor-pointer border {{ $lead->status === 'New' ? 'bg-emerald-50 text-emerald-800 border-emerald-300' : ($lead->status === 'In Progress' ? 'bg-amber-50 text-amber-800 border-amber-300' : 'bg-slate-100 text-slate-700 border-slate-300') }}">
                                            <option value="New" {{ $lead->status === 'New' ? 'selected' : '' }}>New</option>
                                            <option value="In Progress" {{ $lead->status === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                            <option value="Qualified" {{ $lead->status === 'Qualified' ? 'selected' : '' }}>Qualified</option>
                                            <option value="Closed" {{ $lead->status === 'Closed' ? 'selected' : '' }}>Closed</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <span class="font-mono text-[10px] text-slate-400">{{ $lead->created_at->format('M d, Y') }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pt-4 border-t border-slate-100">
                {{ $leads->links() }}
            </div>
        @else
            <!-- PROFESSIONAL EMPTY STATE -->
            <div class="py-16 text-center space-y-4 bg-slate-50 rounded-2xl border border-dashed border-slate-300 p-8">
                <div class="w-12 h-12 rounded-2xl bg-violet-50 text-violet-700 font-extrabold text-xl mx-auto flex items-center justify-center">
                    📫
                </div>
                <h3 class="text-base font-extrabold text-slate-900">No leads recorded yet</h3>
                <p class="text-slate-500 text-xs max-w-sm mx-auto leading-relaxed">
                    Start receiving client enquiries from your Tech Googly website contact forms and AI visitor agent.
                </p>
                <div class="pt-2">
                    <button onclick="document.getElementById('addLeadModal').classList.remove('hidden')" class="px-5 py-2.5 rounded-xl bg-violet-700 hover:bg-violet-800 text-white font-bold text-xs shadow transition">
                        + Add Manual Lead
                    </button>
                </div>
            </div>
        @endif
    </div>

    <!-- LOG NEW LEAD MODAL -->
    <div id="addLeadModal" class="hidden fixed inset-0 z-[999] bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="w-full max-w-lg bg-white rounded-3xl border border-slate-200 shadow-2xl p-6 sm:p-8 space-y-5">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-lg font-extrabold text-slate-900">Log New Prospect Lead</h3>
                <button onclick="document.getElementById('addLeadModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 font-bold text-sm">✕</button>
            </div>

            <form method="POST" action="{{ route('admin.leads.store') }}" class="space-y-4 text-xs">
                @csrf
                <div class="space-y-1">
                    <label class="block font-bold text-slate-700 uppercase font-mono">Prospect Name *</label>
                    <input type="text" name="name" required placeholder="Alex Morgan" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 font-medium focus:outline-none focus:border-violet-600">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label class="block font-bold text-slate-700 uppercase font-mono">Email Address *</label>
                        <input type="email" name="email" required placeholder="alex@company.com" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 font-medium focus:outline-none focus:border-violet-600">
                    </div>
                    <div class="space-y-1">
                        <label class="block font-bold text-slate-700 uppercase font-mono">Company</label>
                        <input type="text" name="company" placeholder="Acme Corp" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 font-medium focus:outline-none focus:border-violet-600">
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="block font-bold text-slate-700 uppercase font-mono">Service Interest</label>
                    <select name="service_interest" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 font-medium focus:outline-none focus:border-violet-600">
                        <option value="Autonomous AI Agents">Autonomous AI Agents</option>
                        <option value="Custom Software Engineering">Custom Software Engineering</option>
                        <option value="RAG & Knowledge Systems">RAG &amp; Knowledge Systems</option>
                        <option value="Enterprise CRM & ERP Systems">Enterprise CRM &amp; ERP Systems</option>
                        <option value="Website Development & Platforms">Website Development &amp; Platforms</option>
                    </select>
                </div>

                <div class="space-y-1">
                    <label class="block font-bold text-slate-700 uppercase font-mono">Message / Notes</label>
                    <textarea name="message" rows="3" placeholder="Client inquiry details..." class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 font-medium focus:outline-none focus:border-violet-600"></textarea>
                </div>

                <div class="pt-2 flex items-center justify-end gap-3">
                    <button type="button" onclick="document.getElementById('addLeadModal').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold hover:bg-slate-200">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-violet-700 text-white font-bold hover:bg-violet-800 shadow">Save Lead</button>
                </div>
            </form>
        </div>
    </div>

@endsection
