<x-app-layout>
    <x-slot:title>{{ $title }} — Tech Googly Intelligent Systems</x-slot:title>

    <div class="bg-white">

        <!-- 01 HERO SECTION (AI & INTELLIGENT SYSTEMS FOCUS) -->
        <section class="pt-12 pb-16 border-b border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <!-- Breadcrumb -->
                <div class="flex items-center justify-between text-xs font-semibold border-b border-slate-100 pb-4">
                    <div class="flex items-center gap-2 text-slate-500">
                        <a href="{{ route('ai.index') }}" class="hover:text-violet-700 transition">AI &amp; Intelligent Systems Hub</a>
                        <span>&rarr;</span>
                        <span class="text-slate-900 font-bold">{{ $title }}</span>
                    </div>
                    <a href="{{ route('ai.index') }}" class="inline-flex items-center gap-1 text-violet-700 hover:text-violet-900 font-bold">
                        <span>&larr; Back to AI Hub</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                    <!-- Left: Content 45% -->
                    <div class="lg:col-span-5 space-y-6 text-left">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-violet-50 border border-violet-200 text-xs font-bold text-violet-700 tracking-wider uppercase">
                            <span class="w-2 h-2 rounded-full bg-magenta animate-pulse"></span>
                            <span>ENTERPRISE AI CAPABILITY</span>
                        </div>
                        <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 leading-[1.1]">
                            {{ $title }}
                        </h1>
                        <p class="text-slate-600 text-base leading-relaxed">
                            Commercial artificial intelligence solutions embedding vector search, LLM reasoning, and autonomous multi-step agent execution directly into real business software.
                        </p>
                        <div class="flex flex-wrap gap-2 text-xs font-mono">
                            <span class="px-3 py-1 rounded bg-slate-100 text-slate-700 border border-slate-200">Gemini RAG</span>
                            <span class="px-3 py-1 rounded bg-slate-100 text-slate-700 border border-slate-200">Pinecone Vector</span>
                            <span class="px-3 py-1 rounded bg-slate-100 text-slate-700 border border-slate-200">Tool Calling</span>
                        </div>
                        <div class="pt-2">
                            <a href="{{ route('contact.index') }}" class="inline-flex items-center gap-2 px-7 py-4 rounded-xl bg-violet-700 hover:bg-violet-800 text-white font-extrabold text-xs sm:text-sm shadow-lg shadow-violet-200 transition">
                                <span>Discuss AI Implementation &rarr;</span>
                            </a>
                        </div>
                    </div>

                    <!-- Right: Dominant AI Console Visual 55% -->
                    <div class="lg:col-span-7">
                        <x-product-mockup type="browser" title="ai-console.techgoogly.com" badge="Vector Search Active" badgeColor="violet">
                            <div class="p-5 rounded-xl bg-slate-900 text-white font-mono text-xs space-y-4">
                                <div class="flex items-center justify-between text-slate-400 border-b border-slate-800 pb-2 text-[10px]">
                                    <span>ENTERPRISE AI INFERENCING ENGINE</span>
                                    <span class="text-emerald-400">&bull; LATENCY 18ms</span>
                                </div>
                                <div class="space-y-2 text-[11px]">
                                    <div class="text-slate-300"><span class="text-violet-400">[01 QUERY INTENT]</span> Inbound Inquiry &rarr; Vector Embedding</div>
                                    <div class="text-slate-300"><span class="text-cyan-400">[02 RAG RETRIEVAL]</span> Pinecone Vector Match &rarr; <span class="text-emerald-400">Score 98.4%</span></div>
                                    <div class="text-slate-300"><span class="text-amber-400">[03 TOOL CALL]</span> CRM Entry #409 &rarr; Automated Invoice PDF</div>
                                </div>
                            </div>
                        </x-product-mockup>
                        <p class="text-[11px] text-slate-400 font-mono text-center mt-2.5">Enterprise AI agent inferencing console</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 02 HOW AI WORKS & KNOWLEDGE RAG INDEX (AI FOCUS) -->
        <section class="py-20 bg-slate-50 border-b border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                    <!-- Left: Dominant Visual 55% -->
                    <div class="lg:col-span-7 order-2 lg:order-1">
                        <div class="p-6 rounded-3xl bg-slate-900 text-white space-y-4 font-mono text-xs shadow-2xl">
                            <div class="flex items-center justify-between text-slate-400 border-b border-slate-800 pb-2 text-[10px]">
                                <span>KNOWLEDGE RETRIEVAL &amp; TOOL CALLING MATRIX</span>
                                <span class="text-emerald-400">&bull; PINECONE INDEXED</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-[11px]">
                                <div class="p-3 rounded bg-slate-800 border border-slate-700 space-y-1">
                                    <div class="text-slate-400 text-[10px]">01 VECTOR EMBEDDING</div>
                                    <div class="text-violet-400 font-bold">768-Dim Dense Search</div>
                                </div>
                                <div class="p-3 rounded bg-slate-800 border border-slate-700 space-y-1">
                                    <div class="text-slate-400 text-[10px]">02 REASONING LAYER</div>
                                    <div class="text-cyan-400 font-bold">Google Gemini 2.0</div>
                                </div>
                                <div class="p-3 rounded bg-slate-800 border border-slate-700 space-y-1">
                                    <div class="text-slate-400 text-[10px]">03 ACTION EXECUTION</div>
                                    <div class="text-emerald-400 font-bold">Laravel REST Trigger</div>
                                </div>
                            </div>
                        </div>
                        <p class="text-[11px] text-slate-400 font-mono text-center mt-2.5">Pinecone vector retrieval &amp; tool calling interface</p>
                    </div>

                    <!-- Right: Content 45% -->
                    <div class="lg:col-span-5 space-y-6 order-1 lg:order-2">
                        <span class="text-xs font-mono font-bold text-violet-700 uppercase">01 &bull; INTELLIGENT SYSTEMS</span>
                        <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 leading-tight">
                            Grounded in Private Company Knowledge
                        </h2>
                        <p class="text-slate-600 text-sm leading-relaxed">
                            Our AI models do not hallucinate. They operate inside private vector indexes—referencing internal company SOPs, technical documentation, and customer databases cleanly.
                        </p>

                        <div class="space-y-3 pt-2 text-xs font-semibold text-slate-800">
                            <div class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-violet-100 text-violet-700 flex items-center justify-center font-bold text-[10px]">01</span>
                                <span>RAG Vector Search over SOPs &amp; PDF Contracts</span>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-cyan-100 text-cyan-700 flex items-center justify-center font-bold text-[10px]">02</span>
                                <span>Multi-Step Autonomous Agent Reason &amp; Action</span>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-[10px]">03</span>
                                <span>Automated OCR Document Intelligence Pipeline</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 03 AI INFERENCING ARCHITECTURE BLUEPRINT -->
        <section class="py-20 bg-slate-900 text-white border-b border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                    <!-- Left: Content 45% -->
                    <div class="lg:col-span-5 space-y-6">
                        <span class="px-3.5 py-1.5 rounded-full bg-violet-900/80 border border-violet-700 text-xs font-mono font-bold text-violet-300 uppercase">
                            AI INFERENCING ARCHITECTURE
                        </span>
                        <h2 class="text-2xl sm:text-4xl font-extrabold text-white leading-tight">
                            Autonomous Reasoning Flowchart
                        </h2>
                        <p class="text-slate-300 text-sm leading-relaxed">
                            How user prompts flow through vector search embeddings, LLM reasoning layers, and backend API triggers to perform automated business tasks.
                        </p>
                    </div>

                    <!-- Right: Technical Diagram 55% -->
                    <div class="lg:col-span-7">
                        <div class="p-6 rounded-3xl bg-slate-800/90 border border-slate-700 space-y-4 font-mono text-xs">
                            <div class="text-slate-400 border-b border-slate-700 pb-2 text-[10px] flex justify-between">
                                <span>AI REASONING PIPELINE</span>
                                <span class="text-emerald-400">&bull; LATENCY 18ms</span>
                            </div>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-center text-[11px]">
                                <div class="p-3 rounded bg-slate-900 border border-slate-700 text-slate-300">USER INPUT</div>
                                <div class="p-3 rounded bg-violet-900/90 border border-violet-600 font-bold text-white">AI AGENT</div>
                                <div class="p-3 rounded bg-cyan-900/90 border border-cyan-600 font-bold text-white">RAG VECTOR</div>
                                <div class="p-3 rounded bg-emerald-900/90 border border-emerald-600 font-bold text-white">CRM TRIGGER</div>
                            </div>
                        </div>
                        <p class="text-[11px] text-slate-400 font-mono text-center mt-2.5">Autonomous AI agent reasoning flowchart</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 04 FULL-WIDTH AI VISUAL BREAK -->
        <section class="relative h-[340px] sm:h-[420px] overflow-hidden border-b border-slate-200">
            <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=1600&q=80" alt="Tech Googly AI Infrastructure" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-slate-900/75 flex items-center justify-center p-6 text-center">
                <div class="max-w-3xl space-y-4 text-white">
                    <span class="px-3.5 py-1.5 rounded-full bg-violet-600/90 text-xs font-mono font-bold uppercase">Commercial Intelligence</span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold">Autonomous artificial intelligence built for enterprise operations.</h2>
                </div>
            </div>
        </section>

        <!-- 05 RELATED AI SOLUTIONS & CONVERSION CTA -->
        <section class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
                <!-- Related AI Solutions -->
                <div class="space-y-6">
                    <h3 class="text-2xl font-extrabold text-slate-900">Explore Related AI Capabilities</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <a href="{{ route('ai.show', 'ai-agents') }}" class="p-6 rounded-3xl bg-slate-50 border border-slate-200 hover:border-violet-300 hover:shadow-xl transition block space-y-2">
                            <div class="text-xs font-mono font-bold text-violet-700">AI CAPABILITY 01</div>
                            <div class="font-extrabold text-slate-900 text-lg">Autonomous AI Agents &rarr;</div>
                            <p class="text-xs text-slate-500">Multi-step reasoning task agents.</p>
                        </a>
                        <a href="{{ route('ai.show', 'rag-knowledge-systems') }}" class="p-6 rounded-3xl bg-slate-50 border border-slate-200 hover:border-cyan-300 hover:shadow-xl transition block space-y-2">
                            <div class="text-xs font-mono font-bold text-cyan-700">AI CAPABILITY 02</div>
                            <div class="font-extrabold text-slate-900 text-lg">RAG Vector Systems &rarr;</div>
                            <p class="text-xs text-slate-500">Pinecone knowledge search engine.</p>
                        </a>
                        <a href="{{ route('ai.show', 'computer-vision') }}" class="p-6 rounded-3xl bg-slate-50 border border-slate-200 hover:border-emerald-300 hover:shadow-xl transition block space-y-2">
                            <div class="text-xs font-mono font-bold text-emerald-700">AI CAPABILITY 05</div>
                            <div class="font-extrabold text-slate-900 text-lg">Computer Vision &amp; OCR &rarr;</div>
                            <p class="text-xs text-slate-500">Document extraction algorithms.</p>
                        </a>
                    </div>
                </div>

                <!-- Conversion CTA -->
                <div class="rounded-3xl bg-slate-900 text-white p-8 sm:p-14 text-center space-y-6 shadow-2xl">
                    <h3 class="text-2xl sm:text-4xl font-extrabold">Ready to embed AI into your software?</h3>
                    <p class="text-slate-300 text-xs sm:text-base max-w-xl mx-auto">
                        Speak directly with our artificial intelligence architects to evaluate your vector search, autonomous AI agent, or process automation scope.
                    </p>
                    <div>
                        <a href="{{ route('contact.index') }}" class="inline-flex items-center gap-2 px-8 py-4 rounded-xl bg-violet-600 hover:bg-violet-700 text-white font-extrabold text-sm shadow-xl transition-all">
                            <span>Discuss an AI Project &rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

    </div>
</x-app-layout>
