@extends('layouts.partner')

@section('title', 'Create Support Ticket')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('partner.tickets.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">← Back to Support Tickets</a>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] mt-1">Create Support Ticket</h1>
            <p class="text-sm text-slate-500">Reach Tech Googly Support for billing, renewals, onboarding, or technical assistance.</p>
        </div>
    </div>

    @if($errors->any())
        <div class="rounded-2xl bg-red-50 border border-red-200 p-4 text-sm text-red-700 space-y-1">
            @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('partner.tickets.store') }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-[#E8ECF3] p-5 sm:p-6 shadow-xs space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1.5">Subject <span class="text-red-500">*</span></label>
            <input type="text" name="subject" value="{{ old('subject') }}" required placeholder="Brief summary of your request..."
                   class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#0B1F3A] focus:outline-none">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Category <span class="text-red-500">*</span></label>
                <select name="category" required class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm bg-white">
                    @foreach(\App\Models\SupportTicket::CATEGORIES as $k => $label)
                        <option value="{{ $k }}" @selected(old('category') === $k)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Priority <span class="text-red-500">*</span></label>
                <select name="priority" required class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm bg-white">
                    @foreach(\App\Models\SupportTicket::PRIORITIES as $k => $label)
                        <option value="{{ $k }}" @selected(old('priority', 'normal') === $k)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Related Customer (Optional)</label>
                <select name="customer_id" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm bg-white">
                    <option value="">General Partner Request</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}" @selected((string) old('customer_id') === (string) $c->id)>{{ $c->company_name ?: $c->contact_name }} ({{ $c->customer_code }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Related Project (Optional)</label>
                <select name="project_id" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm bg-white">
                    <option value="">None</option>
                    @foreach($projects as $p)
                        <option value="{{ $p->id }}" @selected((string) old('project_id') === (string) $p->id)>{{ $p->project_code }} — {{ $p->title }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1.5">Description <span class="text-red-500">*</span></label>
            <textarea name="description" rows="5" required placeholder="Provide full details so our team can assist quickly..."
                      class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#0B1F3A] focus:outline-none">{{ old('description') }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-600 mb-1.5">Attachments (Optional, max 5MB each)</label>
            <input type="file" name="attachments[]" multiple class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#F5F6FC] file:text-[#0B1F3A]">
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('partner.tickets.index') }}" class="px-5 py-2.5 rounded-xl border border-[#E8ECF3] text-xs font-bold text-slate-600">Cancel</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold shadow-sm transition cursor-pointer">Submit Ticket</button>
        </div>
    </form>
</div>
@endsection
