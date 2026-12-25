@props([
    'heading' => 'Have a software or AI requirement',
    'highlight' => 'worth building?',
    'description' => 'Let’s engineer the solution together and turn your idea into a scalable, high-performing product.',
    'buttonText' => 'Start Your Project',
    'buttonUrl' => null,
])

<section class="py-12 sm:py-16 bg-[#F5F6FC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative rounded-3xl bg-gradient-to-r from-[#071A38] via-[#0B1B3A] to-[#071A38] text-white p-8 sm:p-10 lg:p-12 overflow-hidden shadow-xl">
            <div class="pointer-events-none absolute -bottom-10 -right-10 w-64 h-64 rounded-full bg-[#F4511E]/20 blur-2xl" aria-hidden="true"></div>
            <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-6">
                <div class="space-y-2.5 text-center lg:text-left max-w-2xl">
                    <h2 class="text-2xl sm:text-3xl font-extrabold leading-tight">
                        {{ $heading }} <span class="text-[#F4511E]">{{ $highlight }}</span>
                    </h2>
                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                        {{ $description }}
                    </p>
                </div>
                <a href="{{ $buttonUrl ?? route('contact.index') }}"
                   class="shrink-0 inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#F4511E] hover:bg-[#D93D0E] text-white font-bold text-sm shadow-lg shadow-[#F4511E]/30 hover:-translate-y-0.5 transition-all duration-200">
                    <span>{{ $buttonText }}</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>
    </div>
</section>
