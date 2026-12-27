@extends('layouts.client')

@section('title', 'Create Support Ticket')

@section('content')
<div class="max-w-3xl space-y-6">
    <div>
        <a href="{{ route('client.tickets.index') }}" class="text-xs font-bold text-[#F4511E] hover:underline">← Back to Support Tickets</a>
        <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1">Create Support Ticket</h1>
        <p class="text-sm text-slate-500">Describe your issue or request and attach any relevant screenshots or documents.</p>
    </div>

    @if($errors->any())
        <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('client.tickets.store') }}" enctype="multipart/form-data"
          class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-5 shadow-xs">
        @csrf

        <div>
            <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Subject <span class="text-red-500">*</span></label>
            <input type="text" name="subject" value="{{ old('subject') }}" required placeholder="Brief summary of your issue or request"
                   class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#F4511E] focus:outline-none">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Category <span class="text-red-500">*</span></label>
                <select name="category" required class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#F4511E] focus:outline-none">
                    @foreach(\App\Models\SupportTicket::CATEGORIES as $k => $label)
                        <option value="{{ $k }}" @selected(old('category') === $k)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Priority <span class="text-red-500">*</span></label>
                <select name="priority" required class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#F4511E] focus:outline-none">
                    @foreach(\App\Models\SupportTicket::PRIORITIES as $k => $label)
                        <option value="{{ $k }}" @selected(old('priority', 'normal') === $k)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Related Project (Optional)</label>
                <select name="project_id" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
                    <option value="">None</option>
                    @foreach($projects as $p)
                        <option value="{{ $p->id }}" @selected((string) old('project_id') === (string) $p->id)>{{ $p->project_code }} — {{ $p->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Related Invoice (Optional)</label>
                <select name="invoice_id" class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm">
                    <option value="">None</option>
                    @foreach($invoices as $inv)
                        <option value="{{ $inv->id }}" @selected((string) old('invoice_id') === (string) $inv->id)>{{ $inv->invoice_number }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Description <span class="text-red-500">*</span></label>
            <textarea name="description" rows="5" required placeholder="Provide steps to reproduce, URLs, or detailed requirements..."
                      class="w-full rounded-xl border border-[#E8ECF3] px-3.5 py-2.5 text-sm focus:border-[#F4511E] focus:outline-none">{{ old('description') }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold text-[#0B1F3A] mb-1">Attachments (Optional)</label>
            <input type="file" name="attachments[]" multiple accept=".pdf,.jpg,.jpeg,.png,.webp,.txt,.zip,.doc,.docx"
                   class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#0B1F3A] file:text-white">
            <p class="text-[11px] text-slate-400 mt-1">PDF, images, TXT, ZIP, DOC/DOCX up to 5 MB per file.</p>
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('client.tickets.index') }}" class="px-5 py-2.5 rounded-xl border border-[#E8ECF3] text-xs font-bold text-slate-600">Cancel</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#F4511E] hover:bg-[#E04312] text-white text-xs font-bold shadow-sm cursor-pointer">
                Submit Support Ticket
            </button>
        </div>
    </form>
</div>
@endsection
