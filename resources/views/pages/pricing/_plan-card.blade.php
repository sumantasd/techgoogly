@php
    $isFeatured = !empty($plan->is_featured);
    $ctaHref = $plan->cta_url ?: route('pricing.quote');
@endphp

<div class="rounded-3xl p-8 sm:p-10 flex flex-col justify-between gap-7 transition duration-300 {{ $isFeatured ? 'bg-white border-2 border-[#F4511E] shadow-2xl relative' : 'bg-white border border-[#E8ECF3] shadow-sm hover:shadow-xl' }}">
    @if($isFeatured)
        <span class="absolute -top-4 left-1/2 -translate-x-1/2 px-4 py-1.5 rounded-full bg-[#F4511E] text-white text-[11px] font-extrabold uppercase tracking-wider shadow-md whitespace-nowrap">
            Recommended Plan
        </span>
    @endif

    <div class="space-y-5 {{ $isFeatured ? 'pt-2' : '' }}">
        <span class="inline-block px-3.5 py-1 rounded-full bg-[#F5F6FC] border border-[#E8ECF3] text-[11px] font-extrabold uppercase tracking-wider text-[#0B1F3A]">
            {{ $plan->category_label }}
        </span>
        <div class="space-y-2">
            <h3 class="text-2xl sm:text-[26px] font-extrabold text-[#0B1F3A] leading-tight">{{ $plan->name }}</h3>
            @if(!empty($plan->description))
                <p class="text-sm text-[#667085] leading-relaxed">{{ $plan->description }}</p>
            @endif
        </div>

        <div class="py-5 border-y border-[#E8ECF3] space-y-1.5">
            @if($plan->is_custom_quote)
                <div class="text-3xl font-extrabold text-[#0B1F3A]">Custom Quote</div>
                <div class="flex flex-wrap items-center gap-2 text-xs font-bold text-[#667085]">
                    <span>USD: Custom Quote</span>
                    <span>&bull;</span>
                    <span>INR: Custom Quote</span>
                </div>
            @else
                <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                    <span class="text-3xl sm:text-4xl font-extrabold text-[#0B1F3A]">{{ $plan->formatted_usd }}</span>
                    @if($plan->formatted_inr && $plan->formatted_inr !== 'Price on Request')
                        <span class="text-lg sm:text-xl font-extrabold text-[#F4511E]">{{ $plan->formatted_inr }}</span>
                    @endif
                </div>
                <div class="text-xs font-bold text-[#667085] uppercase tracking-wider">
                    Billing: {{ ucfirst($plan->billing_period) }}
                </div>
            @endif
        </div>

        @if(!empty($plan->features) && is_array($plan->features))
            <ul class="space-y-3 text-sm text-[#0B1F3A]">
                @foreach($plan->features as $feature)
                    <li class="flex items-start gap-3">
                        <span class="w-5 h-5 rounded-full bg-orange-50 text-[#F4511E] font-extrabold text-xs flex items-center justify-center shrink-0 mt-0.5">&check;</span>
                        <span class="leading-snug">{{ $feature }}</span>
                    </li>
                @endforeach
            </ul>
        @endif

        @if(!empty($plan->limitations) && is_array($plan->limitations))
            <ul class="space-y-2 text-xs text-[#667085] pt-3 border-t border-[#F1F3F8]">
                @foreach($plan->limitations as $lim)
                    <li class="flex items-start gap-2">
                        <span class="text-slate-400 shrink-0">&bull;</span>
                        <span>{{ $lim }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <a href="{{ $ctaHref }}"
       class="w-full py-4 px-6 rounded-full text-center font-bold text-sm transition {{ $isFeatured ? 'bg-[#F4511E] hover:bg-[#D93D0E] text-white shadow-lg shadow-[#F4511E]/25' : 'bg-[#0B1F3A] hover:bg-[#F4511E] text-white' }}">
        {{ $plan->cta_text ?: 'Request Custom Quote' }} &rarr;
    </a>
</div>
