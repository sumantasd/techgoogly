@extends('admin.layouts.app')

@section('title', $quotation->quotation_number)

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="text-xs font-mono text-slate-400">{{ $quotation->quotation_number }} &bull; <span class="px-2 py-0.5 rounded-full bg-[#F5F6FC] text-[#0B1F3A] font-bold">{{ strtoupper($quotation->statusLabel()) }}</span></div>
            <h1 class="text-2xl font-extrabold text-[#0B1F3A] mt-1">{{ $quotation->title }}</h1>
            <p class="text-sm text-slate-500">{{ $quotation->customer->company_name ?: $quotation->customer->contact_name }} &bull; {{ $quotation->customer->email }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.quotations.pdf', ['quotation' => $quotation, 'preview' => 1]) }}" target="_blank" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white hover:bg-[#F5F6FC] text-xs font-bold text-[#0B1F3A]">Preview PDF</a>
            <a href="{{ route('admin.quotations.pdf', $quotation) }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white hover:bg-[#F5F6FC] text-xs font-bold text-[#0B1F3A]">Download PDF</a>
            @if($quotation->isEditable() && auth()->user()?->can('update', $quotation))
                <a href="{{ route('admin.quotations.edit', $quotation) }}" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white text-xs font-bold text-[#0B1F3A]">Edit</a>
            @endif
            @can('send', $quotation)
                <form method="POST" action="{{ route('admin.quotations.send', $quotation) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-bold cursor-pointer">Send via Email</button>
                </form>
            @endcan
            @if($quotation->canConvertToProject() && auth()->user()?->can('convert', $quotation))
                <a href="{{ route('admin.quotations.convert-project.form', $quotation) }}" class="px-4 py-2 rounded-xl bg-[#F4511E] hover:bg-[#d94315] text-white text-xs font-bold">
                    Convert to Project
                </a>
            @endif
            @if($quotation->canConvertToInvoice() && auth()->user()?->can('convert', $quotation))
                <form method="POST" action="{{ route('admin.quotations.convert', $quotation) }}" onsubmit="return confirm('Convert directly to a single flat invoice instead of a milestone project?');">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl border border-[#E8ECF3] bg-white hover:bg-slate-50 text-[#0B1F3A] text-xs font-bold cursor-pointer">Convert to Invoice</button>
                </form>
            @endif
            @if($quotation->convertedProject || $quotation->project)
                @php $linkedProj = $quotation->convertedProject ?? $quotation->project; @endphp
                <a href="{{ route('admin.projects.show', $linkedProj) }}" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold">View Project {{ $linkedProj->project_code }}</a>
            @endif
            @if($quotation->invoice)
                <a href="{{ route('admin.invoices.show', $quotation->invoice) }}" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold">View Invoice {{ $quotation->invoice->invoice_number }}</a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
    @endif

    @if($quotation->isPendingApproval() && auth()->user()?->can('approve', $quotation))
        <div class="bg-white rounded-2xl border border-amber-200 bg-amber-50/40 p-5 shadow-sm">
            <div class="text-xs font-extrabold text-[#0B1F3A] uppercase tracking-wider">Pending Customer Approval — Manual Admin Approval</div>
            <p class="text-xs text-slate-600 mt-1">If the customer approved offline (email/call), confirm below to mark this quotation as Approved by Admin.</p>
            <form method="POST" action="{{ route('admin.quotations.approve', $quotation) }}" class="mt-3 flex flex-col sm:flex-row sm:items-center gap-3"
                  onsubmit="return confirm('Confirm manual Admin approval for {{ $quotation->quotation_number }}?');">
                @csrf
                <label class="inline-flex items-center gap-2 text-xs font-bold text-[#0B1F3A] cursor-pointer">
                    <input type="checkbox" name="confirm_approval" value="1" required class="rounded border-slate-300 text-[#F4511E]">
                    <span>I confirm customer approval</span>
                </label>
                <input type="text" name="approval_notes" placeholder="Approval reference / notes (optional)" class="flex-1 rounded-xl border border-[#E8ECF3] bg-white px-3 py-2 text-xs">
                <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold cursor-pointer">Approve Quotation</button>
            </form>
        </div>
    @endif

    @if($quotation->approved_at || $quotation->responded_at || $quotation->status === 'rejected')
        <div class="bg-white rounded-2xl border border-[#E8ECF3] p-5 shadow-sm text-xs space-y-1.5">
            <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Approval History</div>
            <div class="font-bold text-[#0B1F3A]">
                Status: {{ $quotation->statusLabel() }}
                @if($quotation->approval_method)
                    &bull; Method: {{ ucfirst($quotation->approval_method) }}
                @endif
            </div>
            @if($quotation->approver || $quotation->responder)
                <div class="text-slate-600">
                    Actor: <span class="font-semibold">{{ ($quotation->approver ?? $quotation->responder)?->name }}</span>
                    @if($quotation->approved_at ?? $quotation->responded_at)
                        on {{ ($quotation->approved_at ?? $quotation->responded_at)->format('d M Y, h:i A') }}
                    @endif
                </div>
            @endif
            @if($quotation->approval_notes)
                <div class="text-slate-600">Notes: {{ $quotation->approval_notes }}</div>
            @endif
            @if($quotation->rejection_reason)
                <div class="text-red-600 font-semibold">Rejection Reason: {{ $quotation->rejection_reason }}</div>
            @endif
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-[#E8ECF3] p-6 space-y-4 shadow-sm text-xs">
        <table class="w-full text-left">
            <thead class="text-[11px] uppercase text-slate-400 border-b border-[#E8ECF3]">
                <tr>
                    <th class="py-2">Item</th>
                    <th class="py-2 text-right">Qty</th>
                    <th class="py-2 text-right">Unit Price</th>
                    <th class="py-2 text-right">Line Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E8ECF3]">
                @foreach($quotation->items as $item)
                    <tr>
                        <td class="py-3 font-bold text-[#0B1F3A]">{{ $item->item_name }} <div class="font-normal text-slate-500">{{ $item->description }}</div></td>
                        <td class="py-3 text-right">{{ $item->quantity }}</td>
                        <td class="py-3 text-right">{{ $quotation->currency }} {{ number_format((float) $item->unit_price, 2) }}</td>
                        <td class="py-3 text-right font-bold">{{ $quotation->currency }} {{ number_format((float) $item->line_total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="max-w-xs ml-auto space-y-1.5 pt-3 border-t border-[#E8ECF3]">
            <div class="flex justify-between"><span>Subtotal</span><span class="font-bold">{{ $quotation->currency }} {{ number_format((float) $quotation->subtotal, 2) }}</span></div>
            @if((float) $quotation->discount_amount > 0)
                <div class="flex justify-between text-emerald-700"><span>Discount</span><span>- {{ $quotation->currency }} {{ number_format((float) $quotation->discount_amount, 2) }}</span></div>
            @endif
            @if((float) $quotation->tax_amount > 0)
                <div class="flex justify-between"><span>GST ({{ strtoupper(str_replace('_', '+', $quotation->tax_type)) }})</span><span>{{ $quotation->currency }} {{ number_format((float) $quotation->tax_amount, 2) }}</span></div>
            @endif
            <div class="flex justify-between text-sm font-extrabold text-[#0B1F3A] pt-2 border-t border-[#E8ECF3]">
                <span>Grand Total</span>
                <span class="text-[#F4511E]">{{ $quotation->currency }} {{ number_format((float) $quotation->grand_total, 2) }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
