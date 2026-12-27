@props(['status', 'label' => null])

@php
    $key = strtolower((string) $status);
    $classes = match ($key) {
        'paid', 'verified', 'captured', 'successful', 'accepted', 'admin_approved', 'completed', 'active', 'renewed', 'processed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'sent', 'viewed', 'pending_approval', 'pending', 'in_progress', 'invoiced', 'partially_paid', 'expiring_soon', 'due', 'initiated', 'created', 'authorized', 'planning', 'review' => 'bg-amber-50 text-amber-700 border-amber-200',
        'overdue', 'rejected', 'failed', 'expired', 'cancelled', 'abandoned' => 'bg-rose-50 text-rose-700 border-rose-200',
        'converted_to_project', 'converted', 'converted_to_invoice', 'refunded', 'partially_refunded' => 'bg-sky-50 text-sky-700 border-sky-200',
        default => 'bg-slate-100 text-slate-600 border-slate-200',
    };
    $text = $label ?? ucwords(str_replace('_', ' ', (string) $status));
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide border {$classes}"]) }}>
    {{ $text }}
</span>
