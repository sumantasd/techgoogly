@extends('admin.layouts.app')

@section('title', 'Leads & Enquiries')

@section('content')

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Leads &amp; Enquiries Manager</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Track, filter, and manage prospect enquiries from your website &amp; AI Visitor Agent.</p>
        </div>

        <button onclick="document.getElementById('addLeadModal').classList.remove('hidden')" class="px-5 py-3 rounded-xl bg-[#F4511E] hover:bg-[#D93D0E] text-white font-extrabold text-xs shadow-lg shadow-orange-200/40 transition flex items-center gap-2 cursor-pointer">
            <span>+ Log New Lead</span>
        </button>
    </div>

    <!-- Filters & Search Bar -->
    <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.leads.index') }}" class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search by name, mobile, email, company..." class="px-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 focus:outline-none focus:border-[#0B1F3A] w-full sm:w-64">
            
            <select name="status" onchange="this.form.submit()" class="px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 focus:outline-none focus:border-[#0B1F3A]">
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
                                <td class="py-3.5 px-4 font-mono text-slate-600">{{ $lead->email ?: '—' }}</td>
                                <td class="py-3.5 px-4">
                                    @if($lead->service_interest)
                                        <span class="px-2.5 py-1 rounded bg-slate-100 text-slate-700 font-semibold">{{ $lead->service_interest }}</span>
                                        @if(!empty($serviceCategoryMap[$lead->service_interest]))
                                            <div class="text-[10px] text-slate-400 mt-0.5">{{ $serviceCategoryMap[$lead->service_interest] }}</div>
                                        @endif
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>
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
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <span class="font-mono text-[10px] text-slate-400">{{ $lead->created_at->format('M d, Y') }}</span>
                                        <button type="button"
                                                data-lead="{{ json_encode(['id' => $lead->id, 'name' => $lead->name, 'phone' => $lead->phone, 'email' => $lead->email, 'company' => $lead->company, 'service_interest' => $lead->service_interest, 'message' => $lead->message]) }}"
                                                onclick="openEditLeadModal(JSON.parse(this.dataset.lead))"
                                                class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-[#0B1F3A] text-slate-700 hover:text-white font-bold text-[10px] transition cursor-pointer">
                                            Edit
                                        </button>
                                    </div>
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
                <div class="w-12 h-12 rounded-2xl bg-orange-50 text-[#F4511E] font-extrabold text-xl mx-auto flex items-center justify-center">
                    📫
                </div>
                <h3 class="text-base font-extrabold text-slate-900">No leads recorded yet</h3>
                <p class="text-slate-500 text-xs max-w-sm mx-auto leading-relaxed">
                    Start receiving client enquiries from your Tech Googly website contact forms and AI visitor agent.
                </p>
                <div class="pt-2">
                    <button onclick="document.getElementById('addLeadModal').classList.remove('hidden')" class="px-5 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-xs shadow transition">
                        + Add Manual Lead
                    </button>
                </div>
            </div>
        @endif
    </div>

    @php
        $isCreateError = $errors->any() && old('_form_mode', 'create') === 'create';
        $isEditError = $errors->any() && old('_form_mode') === 'edit';
    @endphp

    <!-- LOG NEW LEAD MODAL -->
    <div id="addLeadModal" class="{{ $isCreateError ? '' : 'hidden' }} fixed inset-0 z-[999] bg-[#0B1F3A]/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="w-full max-w-lg bg-white rounded-3xl border border-[#E8ECF3] shadow-2xl p-6 sm:p-8 space-y-5 max-h-[92vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-[#E8ECF3] pb-3">
                <div>
                    <h3 class="text-lg font-extrabold text-[#0B1F3A]">Log New Prospect Lead</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Fields marked with <span class="text-rose-600 font-bold">*</span> are required.</p>
                </div>
                <button type="button" onclick="document.getElementById('addLeadModal').classList.add('hidden')" class="text-slate-400 hover:text-[#0B1F3A] font-bold text-sm px-2 py-1 rounded-lg hover:bg-[#F5F6FC] cursor-pointer" aria-label="Close modal">✕</button>
            </div>

            <form method="POST" action="{{ route('admin.leads.store') }}" class="space-y-4 text-xs">
                @csrf
                <input type="hidden" name="_form_mode" value="create">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="space-y-1">
                        <label for="lead_name" class="block font-bold text-[#172B45] uppercase tracking-wider text-[11px]">
                            Prospect Name <span class="text-rose-600">*</span>
                        </label>
                        <input type="text" id="lead_name" name="name" value="{{ $isCreateError ? old('name') : '' }}" required placeholder="e.g. Rajesh Sharma"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-[#F5F6FC] border {{ $isCreateError && $errors->has('name') ? 'border-rose-400' : 'border-[#E8ECF3]' }} font-medium text-[#172B45] focus:outline-none focus:border-[#0B1F3A]">
                        @if($isCreateError)
                            @error('name')<p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>@enderror
                        @endif
                    </div>

                    <div class="space-y-1">
                        <label for="lead_phone" class="block font-bold text-[#172B45] uppercase tracking-wider text-[11px]">
                            Mobile Number <span class="text-rose-600">*</span>
                        </label>
                        <input type="tel" id="lead_phone" name="phone" value="{{ $isCreateError ? old('phone') : '' }}" required
                               inputmode="tel" pattern="^(\+91[\s\-]?)?[6-9][0-9]{9}$"
                               title="Enter a valid 10-digit Indian mobile number (optional +91)"
                               placeholder="+91 9876543210"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-[#F5F6FC] border {{ $isCreateError && $errors->has('phone') ? 'border-rose-400' : 'border-[#E8ECF3]' }} font-medium text-[#172B45] focus:outline-none focus:border-[#0B1F3A]">
                        @if($isCreateError)
                            @error('phone')<p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>@enderror
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="space-y-1">
                        <label for="lead_email" class="block font-bold text-[#172B45] uppercase tracking-wider text-[11px]">
                            Email Address <span class="text-slate-400 font-normal normal-case">(Optional)</span>
                        </label>
                        <input type="email" id="lead_email" name="email" value="{{ $isCreateError ? old('email') : '' }}" placeholder="name@company.com"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-[#F5F6FC] border {{ $isCreateError && $errors->has('email') ? 'border-rose-400' : 'border-[#E8ECF3]' }} font-medium text-[#172B45] focus:outline-none focus:border-[#0B1F3A]">
                        @if($isCreateError)
                            @error('email')<p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>@enderror
                        @endif
                    </div>

                    <div class="space-y-1">
                        <label for="lead_company" class="block font-bold text-[#172B45] uppercase tracking-wider text-[11px]">
                            Company <span class="text-slate-400 font-normal normal-case">(Optional)</span>
                        </label>
                        <input type="text" id="lead_company" name="company" value="{{ $isCreateError ? old('company') : '' }}" placeholder="Acme Pvt. Ltd."
                               class="w-full px-3.5 py-2.5 rounded-xl bg-[#F5F6FC] border {{ $isCreateError && $errors->has('company') ? 'border-rose-400' : 'border-[#E8ECF3]' }} font-medium text-[#172B45] focus:outline-none focus:border-[#0B1F3A]">
                        @if($isCreateError)
                            @error('company')<p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>@enderror
                        @endif
                    </div>
                </div>

                <div class="space-y-1">
                    <label for="lead_service" class="block font-bold text-[#172B45] uppercase tracking-wider text-[11px]">
                        Service Interest <span class="text-slate-400 font-normal normal-case">(Optional)</span>
                    </label>
                    <select id="lead_service" name="service_interest"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-[#F5F6FC] border {{ $isCreateError && $errors->has('service_interest') ? 'border-rose-400' : 'border-[#E8ECF3]' }} font-medium text-[#172B45] focus:outline-none focus:border-[#0B1F3A]">
                        <option value="">-- Select Service (Optional) --</option>
                        @foreach($serviceGroups as $group)
                            <optgroup label="{{ $group['category'] }}">
                                @foreach($group['services'] as $srv)
                                    <option value="{{ $srv['title'] }}" @selected($isCreateError && old('service_interest') === $srv['title'])>{{ $srv['title'] }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    @if($isCreateError)
                        @error('service_interest')<p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>@enderror
                    @endif
                </div>

                <div class="space-y-1">
                    <label for="lead_message" class="block font-bold text-[#172B45] uppercase tracking-wider text-[11px]">
                        Message / Notes <span class="text-slate-400 font-normal normal-case">(Optional)</span>
                    </label>
                    <textarea id="lead_message" name="message" rows="3" placeholder="Client inquiry details, timeline, or requirements..."
                              class="w-full px-3.5 py-2.5 rounded-xl bg-[#F5F6FC] border {{ $isCreateError && $errors->has('message') ? 'border-rose-400' : 'border-[#E8ECF3]' }} font-medium text-[#172B45] focus:outline-none focus:border-[#0B1F3A]">{{ $isCreateError ? old('message') : '' }}</textarea>
                    @if($isCreateError)
                        @error('message')<p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>@enderror
                    @endif
                </div>

                <div class="pt-2 flex items-center justify-end gap-3 border-t border-[#E8ECF3]">
                    <button type="button" onclick="document.getElementById('addLeadModal').classList.add('hidden')" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-bold hover:bg-slate-200 cursor-pointer">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#F4511E] text-white font-bold hover:bg-[#D93D0E] shadow-sm cursor-pointer">Save Lead</button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT LEAD MODAL -->
    <div id="editLeadModal" class="{{ $isEditError ? '' : 'hidden' }} fixed inset-0 z-[999] bg-[#0B1F3A]/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="w-full max-w-lg bg-white rounded-3xl border border-[#E8ECF3] shadow-2xl p-6 sm:p-8 space-y-5 max-h-[92vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-[#E8ECF3] pb-3">
                <div>
                    <h3 class="text-lg font-extrabold text-[#0B1F3A]">Edit Prospect Lead</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Fields marked with <span class="text-rose-600 font-bold">*</span> are required.</p>
                </div>
                <button type="button" onclick="document.getElementById('editLeadModal').classList.add('hidden')" class="text-slate-400 hover:text-[#0B1F3A] font-bold text-sm px-2 py-1 rounded-lg hover:bg-[#F5F6FC] cursor-pointer" aria-label="Close edit modal">✕</button>
            </div>

            <form id="editLeadForm" method="POST" action="{{ $isEditError && old('_edit_lead_id') ? route('admin.leads.update', old('_edit_lead_id')) : '#' }}" class="space-y-4 text-xs">
                @csrf
                @method('PUT')
                <input type="hidden" name="_form_mode" value="edit">
                <input type="hidden" id="edit_lead_id" name="_edit_lead_id" value="{{ $isEditError ? old('_edit_lead_id') : '' }}">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="space-y-1">
                        <label for="edit_lead_name" class="block font-bold text-[#172B45] uppercase tracking-wider text-[11px]">
                            Prospect Name <span class="text-rose-600">*</span>
                        </label>
                        <input type="text" id="edit_lead_name" name="name" value="{{ $isEditError ? old('name') : '' }}" required placeholder="e.g. Rajesh Sharma"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-[#F5F6FC] border {{ $isEditError && $errors->has('name') ? 'border-rose-400' : 'border-[#E8ECF3]' }} font-medium text-[#172B45] focus:outline-none focus:border-[#0B1F3A]">
                        @if($isEditError)
                            @error('name')<p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>@enderror
                        @endif
                    </div>

                    <div class="space-y-1">
                        <label for="edit_lead_phone" class="block font-bold text-[#172B45] uppercase tracking-wider text-[11px]">
                            Mobile Number <span class="text-rose-600">*</span>
                        </label>
                        <input type="tel" id="edit_lead_phone" name="phone" value="{{ $isEditError ? old('phone') : '' }}" required
                               inputmode="tel" pattern="^(\+91[\s\-]?)?[6-9][0-9]{9}$"
                               title="Enter a valid 10-digit Indian mobile number (optional +91)"
                               placeholder="+91 9876543210"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-[#F5F6FC] border {{ $isEditError && $errors->has('phone') ? 'border-rose-400' : 'border-[#E8ECF3]' }} font-medium text-[#172B45] focus:outline-none focus:border-[#0B1F3A]">
                        @if($isEditError)
                            @error('phone')<p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>@enderror
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="space-y-1">
                        <label for="edit_lead_email" class="block font-bold text-[#172B45] uppercase tracking-wider text-[11px]">
                            Email Address <span class="text-slate-400 font-normal normal-case">(Optional)</span>
                        </label>
                        <input type="email" id="edit_lead_email" name="email" value="{{ $isEditError ? old('email') : '' }}" placeholder="name@company.com"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-[#F5F6FC] border {{ $isEditError && $errors->has('email') ? 'border-rose-400' : 'border-[#E8ECF3]' }} font-medium text-[#172B45] focus:outline-none focus:border-[#0B1F3A]">
                        @if($isEditError)
                            @error('email')<p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>@enderror
                        @endif
                    </div>

                    <div class="space-y-1">
                        <label for="edit_lead_company" class="block font-bold text-[#172B45] uppercase tracking-wider text-[11px]">
                            Company <span class="text-slate-400 font-normal normal-case">(Optional)</span>
                        </label>
                        <input type="text" id="edit_lead_company" name="company" value="{{ $isEditError ? old('company') : '' }}" placeholder="Acme Pvt. Ltd."
                               class="w-full px-3.5 py-2.5 rounded-xl bg-[#F5F6FC] border {{ $isEditError && $errors->has('company') ? 'border-rose-400' : 'border-[#E8ECF3]' }} font-medium text-[#172B45] focus:outline-none focus:border-[#0B1F3A]">
                        @if($isEditError)
                            @error('company')<p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>@enderror
                        @endif
                    </div>
                </div>

                <div class="space-y-1">
                    <label for="edit_lead_service" class="block font-bold text-[#172B45] uppercase tracking-wider text-[11px]">
                        Service Interest <span class="text-slate-400 font-normal normal-case">(Optional)</span>
                    </label>
                    <select id="edit_lead_service" name="service_interest"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-[#F5F6FC] border {{ $isEditError && $errors->has('service_interest') ? 'border-rose-400' : 'border-[#E8ECF3]' }} font-medium text-[#172B45] focus:outline-none focus:border-[#0B1F3A]">
                        <option value="">-- Select Service (Optional) --</option>
                        @foreach($serviceGroups as $group)
                            <optgroup label="{{ $group['category'] }}">
                                @foreach($group['services'] as $srv)
                                    <option value="{{ $srv['title'] }}" @selected($isEditError && old('service_interest') === $srv['title'])>{{ $srv['title'] }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    @if($isEditError)
                        @error('service_interest')<p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>@enderror
                    @endif
                </div>

                <div class="space-y-1">
                    <label for="edit_lead_message" class="block font-bold text-[#172B45] uppercase tracking-wider text-[11px]">
                        Message / Notes <span class="text-slate-400 font-normal normal-case">(Optional)</span>
                    </label>
                    <textarea id="edit_lead_message" name="message" rows="3" placeholder="Client inquiry details, timeline, or requirements..."
                              class="w-full px-3.5 py-2.5 rounded-xl bg-[#F5F6FC] border {{ $isEditError && $errors->has('message') ? 'border-rose-400' : 'border-[#E8ECF3]' }} font-medium text-[#172B45] focus:outline-none focus:border-[#0B1F3A]">{{ $isEditError ? old('message') : '' }}</textarea>
                    @if($isEditError)
                        @error('message')<p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>@enderror
                    @endif
                </div>

                <div class="pt-2 flex items-center justify-end gap-3 border-t border-[#E8ECF3]">
                    <button type="button" onclick="document.getElementById('editLeadModal').classList.add('hidden')" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-bold hover:bg-slate-200 cursor-pointer">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0B1F3A] text-white font-bold hover:bg-[#172B45] shadow-sm cursor-pointer">Update Lead</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditLeadModal(lead) {
            const form = document.getElementById('editLeadForm');
            form.action = "{{ url('/admin/leads') }}/" + lead.id;
            document.getElementById('edit_lead_id').value = lead.id || '';
            document.getElementById('edit_lead_name').value = lead.name || '';
            document.getElementById('edit_lead_phone').value = lead.phone || '';
            document.getElementById('edit_lead_email').value = lead.email || '';
            document.getElementById('edit_lead_company').value = lead.company || '';
            document.getElementById('edit_lead_message').value = lead.message || '';

            const select = document.getElementById('edit_lead_service');
            const legacyOpt = select.querySelector('option[data-legacy="1"]');
            if (legacyOpt) legacyOpt.remove();

            const targetService = lead.service_interest || '';
            if (targetService && !Array.from(select.options).some(o => o.value === targetService)) {
                const opt = document.createElement('option');
                opt.value = targetService;
                opt.textContent = targetService + ' (Existing)';
                opt.setAttribute('data-legacy', '1');
                select.appendChild(opt);
            }
            select.value = targetService;

            document.getElementById('editLeadModal').classList.remove('hidden');
        }
    </script>

@endsection
