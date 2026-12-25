@props([
    'slug' => 'ai-development-automation',
    'size' => 'card', // 'card' | 'featured'
])

@php
    $isFeatured = $size === 'featured';
    $boxPad = $isFeatured ? 'p-5 sm:p-7' : 'p-3.5';
    $svgHeight = $isFeatured ? 'h-56 sm:h-64' : 'h-36';
@endphp

<div class="relative rounded-2xl overflow-hidden border border-[#E8ECF3] {{ $boxPad }} {{ $isFeatured ? 'bg-gradient-to-br from-[#0B1F3A] via-[#13294B] to-[#1E1B4B] shadow-xl' : 'bg-white shadow-xs' }}"
     aria-hidden="true">

    @if($slug === 'ai-development-automation')
        {{-- 1. AI Development & Automation: Neural Network + Automation Pipeline --}}
        <svg viewBox="0 0 360 190" class="w-full {{ $svgHeight }}" fill="none">
            <rect width="360" height="190" rx="14" fill="{{ $isFeatured ? 'rgba(255,255,255,0.04)' : '#F5F6FC' }}"/>
            <g stroke="{{ $isFeatured ? '#4F46E5' : '#C7D2FE' }}" stroke-width="1.5" opacity="0.8">
                <line x1="65" y1="50" x2="175" y2="95"/>
                <line x1="65" y1="95" x2="175" y2="95"/>
                <line x1="65" y1="140" x2="175" y2="95"/>
                <line x1="175" y1="95" x2="290" y2="55"/>
                <line x1="175" y1="95" x2="290" y2="135"/>
            </g>
            <rect x="28" y="34" width="54" height="30" rx="8" fill="#0B1F3A"/>
            <rect x="28" y="80" width="54" height="30" rx="8" fill="#0B1F3A"/>
            <rect x="28" y="126" width="54" height="30" rx="8" fill="#0B1F3A"/>
            <text x="55" y="53" text-anchor="middle" fill="#FFFFFF" font-size="9" font-weight="bold" font-family="sans-serif">LLM</text>
            <text x="55" y="99" text-anchor="middle" fill="#FFFFFF" font-size="9" font-weight="bold" font-family="sans-serif">ML</text>
            <text x="55" y="145" text-anchor="middle" fill="#FFFFFF" font-size="9" font-weight="bold" font-family="sans-serif">DATA</text>

            <circle cx="175" cy="95" r="32" fill="#F4511E"/>
            <circle cx="175" cy="95" r="40" stroke="#F4511E" stroke-width="1.5" stroke-dasharray="4 4"/>
            <text x="175" y="92" text-anchor="middle" fill="#FFFFFF" font-size="11" font-weight="bold" font-family="sans-serif">AI CORE</text>
            <text x="175" y="106" text-anchor="middle" fill="#FFEDD5" font-size="8" font-family="monospace">AUTO-EXEC</text>

            <rect x="255" y="36" width="80" height="38" rx="9" fill="#FFFFFF" stroke="#E8ECF3"/>
            <text x="295" y="53" text-anchor="middle" fill="#0B1F3A" font-size="8.5" font-weight="bold" font-family="sans-serif">PREDICTIVE</text>
            <text x="295" y="65" text-anchor="middle" fill="#F4511E" font-size="8" font-family="monospace">Analytics</text>

            <rect x="255" y="116" width="80" height="38" rx="9" fill="#FFFFFF" stroke="#E8ECF3"/>
            <text x="295" y="133" text-anchor="middle" fill="#0B1F3A" font-size="8.5" font-weight="bold" font-family="sans-serif">WORKFLOWS</text>
            <text x="295" y="145" text-anchor="middle" fill="#10B981" font-size="8" font-family="monospace">Automated</text>
        </svg>

    @elseif($slug === 'autonomous-ai-agents')
        {{-- 2. Autonomous AI Agents: Multi-Agent Orchestration Hub --}}
        <svg viewBox="0 0 360 190" class="w-full {{ $svgHeight }}" fill="none">
            <rect width="360" height="190" rx="14" fill="{{ $isFeatured ? 'rgba(255,255,255,0.04)' : '#F5F6FC' }}"/>
            <path d="M180 62 L75 125 M180 62 L180 125 M180 62 L285 125" stroke="#818CF8" stroke-width="2" stroke-dasharray="4 4"/>
            <rect x="115" y="20" width="130" height="42" rx="11" fill="#F4511E"/>
            <text x="180" y="39" text-anchor="middle" fill="#FFFFFF" font-size="10" font-weight="bold" font-family="sans-serif">COORDINATOR AGENT</text>
            <text x="180" y="52" text-anchor="middle" fill="#FFEDD5" font-size="8" font-family="monospace">Plan &bull; Delegate &bull; Verify</text>

            <rect x="26" y="122" width="96" height="46" rx="10" fill="#FFFFFF" stroke="#E8ECF3"/>
            <circle cx="42" cy="138" r="5" fill="#4F46E5"/>
            <text x="78" y="141" text-anchor="middle" fill="#0B1F3A" font-size="9" font-weight="bold" font-family="sans-serif">Research</text>
            <text x="74" y="156" text-anchor="middle" fill="#667085" font-size="7.5" font-family="sans-serif">Data Briefs</text>

            <rect x="132" y="122" width="96" height="46" rx="10" fill="#FFFFFF" stroke="#E8ECF3"/>
            <circle cx="148" cy="138" r="5" fill="#F4511E"/>
            <text x="184" y="141" text-anchor="middle" fill="#0B1F3A" font-size="9" font-weight="bold" font-family="sans-serif">Sales Ops</text>
            <text x="180" y="156" text-anchor="middle" fill="#667085" font-size="7.5" font-family="sans-serif">CRM Triage</text>

            <rect x="238" y="122" width="96" height="46" rx="10" fill="#FFFFFF" stroke="#E8ECF3"/>
            <circle cx="254" cy="138" r="5" fill="#10B981"/>
            <text x="290" y="141" text-anchor="middle" fill="#0B1F3A" font-size="9" font-weight="bold" font-family="sans-serif">Tool Caller</text>
            <text x="286" y="156" text-anchor="middle" fill="#667085" font-size="7.5" font-family="sans-serif">API Actions</text>
        </svg>

    @elseif($slug === 'rag-knowledge-systems')
        {{-- 3. RAG & Knowledge Systems: 3D Vector DB Cylinders + Knowledge Graph --}}
        <svg viewBox="0 0 360 190" class="w-full {{ $svgHeight }}" fill="none">
            <rect width="360" height="190" rx="14" fill="{{ $isFeatured ? 'rgba(255,255,255,0.04)' : '#F5F6FC' }}"/>
            <path d="M90 52 L152 95 M90 95 L152 95 M90 138 L152 95 M208 95 L258 95" stroke="#38BDF8" stroke-width="1.8" stroke-dasharray="4 3"/>

            <rect x="26" y="34" width="66" height="28" rx="7" fill="#FFFFFF" stroke="#E8ECF3"/>
            <rect x="26" y="81" width="66" height="28" rx="7" fill="#FFFFFF" stroke="#E8ECF3"/>
            <rect x="26" y="128" width="66" height="28" rx="7" fill="#FFFFFF" stroke="#E8ECF3"/>
            <text x="59" y="51" text-anchor="middle" fill="#0B1F3A" font-size="8.5" font-weight="bold" font-family="sans-serif">PDF / Docs</text>
            <text x="59" y="98" text-anchor="middle" fill="#0B1F3A" font-size="8.5" font-weight="bold" font-family="sans-serif">Company Wiki</text>
            <text x="59" y="145" text-anchor="middle" fill="#0B1F3A" font-size="8.5" font-weight="bold" font-family="sans-serif">ERP Data</text>

            {{-- Vector DB 3D Cylinder --}}
            <path d="M142 62 C142 52 218 52 218 62 L218 130 C218 140 142 140 142 130 Z" fill="#0B1F3A"/>
            <ellipse cx="180" cy="62" rx="38" ry="11" fill="#4F46E5"/>
            <path d="M142 86 C142 96 218 96 218 86" stroke="#818CF8" stroke-width="1.5"/>
            <path d="M142 108 C142 118 218 118 218 108" stroke="#818CF8" stroke-width="1.5"/>
            <text x="180" y="102" text-anchor="middle" fill="#FFFFFF" font-size="9" font-weight="bold" font-family="monospace">VECTOR DB</text>

            {{-- Cited Answer Card --}}
            <rect x="250" y="48" width="88" height="94" rx="11" fill="#FFFFFF" stroke="#E8ECF3"/>
            <rect x="260" y="60" width="68" height="16" rx="5" fill="#F5F6FC"/>
            <text x="294" y="71" text-anchor="middle" fill="#0B1F3A" font-size="7.5" font-weight="bold" font-family="sans-serif">Semantic Search</text>
            <rect x="260" y="84" width="68" height="8" rx="4" fill="#CBD5E1"/>
            <rect x="260" y="98" width="54" height="8" rx="4" fill="#CBD5E1"/>
            <rect x="260" y="114" width="44" height="16" rx="8" fill="#F4511E"/>
            <text x="282" y="125" text-anchor="middle" fill="#FFFFFF" font-size="7.5" font-weight="bold" font-family="monospace">[Source 1]</text>
        </svg>

    @elseif($slug === 'ai-chatbots')
        {{-- 4. AI Chatbots: Multi-Channel Conversational UI --}}
        <svg viewBox="0 0 360 190" class="w-full {{ $svgHeight }}" fill="none">
            <rect width="360" height="190" rx="14" fill="{{ $isFeatured ? 'rgba(255,255,255,0.04)' : '#F5F6FC' }}"/>
            <rect x="40" y="22" width="190" height="146" rx="14" fill="#FFFFFF" stroke="#E8ECF3"/>
            <rect x="40" y="22" width="190" height="32" rx="14" fill="#0B1F3A"/>
            <circle cx="58" cy="38" r="7" fill="#F4511E"/>
            <text x="74" y="41" fill="#FFFFFF" font-size="9" font-weight="bold" font-family="sans-serif">Tech Googly Assistant</text>

            <rect x="54" y="66" width="118" height="24" rx="10" fill="#F5F6FC"/>
            <text x="64" y="81" fill="#0B1F3A" font-size="8" font-family="sans-serif">How can I help your team?</text>
            <rect x="96" y="98" width="120" height="24" rx="10" fill="#4F46E5"/>
            <text x="106" y="113" fill="#FFFFFF" font-size="8" font-family="sans-serif">Track order &amp; sync CRM</text>
            <rect x="54" y="130" width="136" height="24" rx="10" fill="#FFF7ED" stroke="#FDBA74"/>
            <text x="64" y="145" fill="#9A3412" font-size="8" font-weight="bold" font-family="sans-serif">Done! Ticket #408 synced.</text>

            {{-- Channels Column --}}
            <rect x="248" y="34" width="84" height="32" rx="9" fill="#10B981"/>
            <text x="290" y="54" text-anchor="middle" fill="#FFFFFF" font-size="9" font-weight="bold" font-family="sans-serif">WhatsApp</text>
            <rect x="248" y="78" width="84" height="32" rx="9" fill="#0B1F3A"/>
            <text x="290" y="98" text-anchor="middle" fill="#FFFFFF" font-size="9" font-weight="bold" font-family="sans-serif">Web Chat</text>
            <rect x="248" y="122" width="84" height="32" rx="9" fill="#F4511E"/>
            <text x="290" y="142" text-anchor="middle" fill="#FFFFFF" font-size="9" font-weight="bold" font-family="sans-serif">Live Handoff</text>
        </svg>

    @elseif($slug === 'computer-vision-voice-ai')
        {{-- 5. Computer Vision & Voice AI: Object Detection Box + Audio Spectrum --}}
        <svg viewBox="0 0 360 190" class="w-full {{ $svgHeight }}" fill="none">
            <rect width="360" height="190" rx="14" fill="{{ $isFeatured ? 'rgba(255,255,255,0.04)' : '#F5F6FC' }}"/>
            {{-- Vision Frame --}}
            <rect x="26" y="28" width="154" height="134" rx="12" fill="#0B1F3A"/>
            <rect x="44" y="52" width="76" height="84" rx="6" stroke="#10B981" stroke-width="2" stroke-dasharray="6 3"/>
            <rect x="44" y="38" width="58" height="16" rx="4" fill="#10B981"/>
            <text x="73" y="49" text-anchor="middle" fill="#FFFFFF" font-size="7.5" font-weight="bold" font-family="monospace">OCR 99.2%</text>
            <rect x="114" y="76" width="52" height="54" rx="6" stroke="#F4511E" stroke-width="2"/>
            <rect x="114" y="62" width="44" height="15" rx="4" fill="#F4511E"/>
            <text x="136" y="72" text-anchor="middle" fill="#FFFFFF" font-size="7" font-weight="bold" font-family="monospace">OBJ</text>

            {{-- Voice AI Waveform Card --}}
            <rect x="196" y="28" width="138" height="134" rx="12" fill="#FFFFFF" stroke="#E8ECF3"/>
            <text x="265" y="50" text-anchor="middle" fill="#0B1F3A" font-size="9.5" font-weight="bold" font-family="sans-serif">VOICE &amp; SPEECH AI</text>
            <g fill="#4F46E5">
                <rect x="214" y="88" width="6" height="24" rx="3"/>
                <rect x="226" y="72" width="6" height="56" rx="3" fill="#F4511E"/>
                <rect x="238" y="80" width="6" height="40" rx="3"/>
                <rect x="250" y="64" width="6" height="72" rx="3" fill="#F4511E"/>
                <rect x="262" y="78" width="6" height="44" rx="3"/>
                <rect x="274" y="68" width="6" height="64" rx="3"/>
                <rect x="286" y="84" width="6" height="32" rx="3" fill="#F4511E"/>
                <rect x="298" y="74" width="6" height="52" rx="3"/>
                <rect x="310" y="90" width="6" height="20" rx="3"/>
            </g>
            <text x="265" y="150" text-anchor="middle" fill="#667085" font-size="7.5" font-family="monospace">STT &bull; TTS &bull; Vision</text>
        </svg>

    @elseif($slug === 'business-automation')
        {{-- 6. Business Automation: Connected Trigger -> Condition -> Action Pipeline --}}
        <svg viewBox="0 0 360 190" class="w-full {{ $svgHeight }}" fill="none">
            <rect width="360" height="190" rx="14" fill="{{ $isFeatured ? 'rgba(255,255,255,0.04)' : '#F5F6FC' }}"/>
            <path d="M98 95 L142 95 M218 95 L260 56 M218 95 L260 134" stroke="#F4511E" stroke-width="2" stroke-dasharray="4 3"/>
            <rect x="22" y="68" width="78" height="54" rx="10" fill="#0B1F3A"/>
            <text x="61" y="91" text-anchor="middle" fill="#FF8A65" font-size="8" font-family="monospace">TRIGGER</text>
            <text x="61" y="106" text-anchor="middle" fill="#FFFFFF" font-size="9" font-weight="bold" font-family="sans-serif">New Lead</text>

            <rect x="142" y="68" width="78" height="54" rx="10" fill="#F4511E"/>
            <text x="181" y="91" text-anchor="middle" fill="#FFEDD5" font-size="8" font-family="monospace">QUEUE</text>
            <text x="181" y="106" text-anchor="middle" fill="#FFFFFF" font-size="9" font-weight="bold" font-family="sans-serif">Rule Engine</text>

            <rect x="258" y="34" width="80" height="44" rx="9" fill="#FFFFFF" stroke="#E8ECF3"/>
            <text x="298" y="54" text-anchor="middle" fill="#0B1F3A" font-size="8.5" font-weight="bold" font-family="sans-serif">PDF Invoice</text>
            <text x="298" y="67" text-anchor="middle" fill="#10B981" font-size="7.5" font-family="monospace">Auto-Sent</text>

            <rect x="258" y="112" width="80" height="44" rx="9" fill="#FFFFFF" stroke="#E8ECF3"/>
            <text x="298" y="132" text-anchor="middle" fill="#0B1F3A" font-size="8.5" font-weight="bold" font-family="sans-serif">CRM &amp; Alerts</text>
            <text x="298" y="145" text-anchor="middle" fill="#4F46E5" font-size="7.5" font-family="monospace">Synced</text>
        </svg>

    @elseif($slug === 'erp-crm-systems')
        {{-- 7. ERP & CRM Systems: Enterprise Multi-Module Dashboard --}}
        <svg viewBox="0 0 360 190" class="w-full {{ $svgHeight }}" fill="none">
            <rect width="360" height="190" rx="14" fill="{{ $isFeatured ? 'rgba(255,255,255,0.04)' : '#F5F6FC' }}"/>
            <rect x="24" y="22" width="312" height="146" rx="12" fill="#FFFFFF" stroke="#E8ECF3"/>
            <rect x="24" y="22" width="70" height="146" rx="12" fill="#0B1F3A"/>
            <text x="59" y="48" text-anchor="middle" fill="#F4511E" font-size="9" font-weight="bold" font-family="sans-serif">ERP + CRM</text>
            <rect x="34" y="62" width="50" height="14" rx="4" fill="#1E293B"/>
            <rect x="34" y="84" width="50" height="14" rx="4" fill="#1E293B"/>
            <rect x="34" y="106" width="50" height="14" rx="4" fill="#1E293B"/>
            <rect x="34" y="128" width="50" height="14" rx="4" fill="#1E293B"/>

            <rect x="108" y="34" width="66" height="40" rx="8" fill="#F5F6FC" stroke="#E8ECF3"/>
            <text x="141" y="52" text-anchor="middle" fill="#667085" font-size="7.5" font-family="sans-serif">FINANCE</text>
            <text x="141" y="65" text-anchor="middle" fill="#0B1F3A" font-size="9" font-weight="bold" font-family="sans-serif">Ledger</text>

            <rect x="182" y="34" width="66" height="40" rx="8" fill="#F5F6FC" stroke="#E8ECF3"/>
            <text x="215" y="52" text-anchor="middle" fill="#667085" font-size="7.5" font-family="sans-serif">INVENTORY</text>
            <text x="215" y="65" text-anchor="middle" fill="#0B1F3A" font-size="9" font-weight="bold" font-family="sans-serif">Multi-Hub</text>

            <rect x="256" y="34" width="66" height="40" rx="8" fill="#FFF7ED" stroke="#FDBA74"/>
            <text x="289" y="52" text-anchor="middle" fill="#9A3412" font-size="7.5" font-family="sans-serif">PIPELINE</text>
            <text x="289" y="65" text-anchor="middle" fill="#F4511E" font-size="9" font-weight="bold" font-family="sans-serif">Sales CRM</text>

            {{-- Bar Chart --}}
            <rect x="108" y="88" width="214" height="66" rx="8" fill="#F5F6FC"/>
            <rect x="128" y="122" width="18" height="22" rx="3" fill="#4F46E5"/>
            <rect x="160" y="110" width="18" height="34" rx="3" fill="#4F46E5"/>
            <rect x="192" y="102" width="18" height="42" rx="3" fill="#F4511E"/>
            <rect x="224" y="116" width="18" height="28" rx="3" fill="#4F46E5"/>
            <rect x="256" y="96" width="18" height="48" rx="3" fill="#10B981"/>
            <rect x="288" y="106" width="18" height="38" rx="3" fill="#4F46E5"/>
        </svg>

    @elseif($slug === 'cloud-architecture')
        {{-- 8. Cloud Architecture: Layered Infrastructure & K8s Pipeline --}}
        <svg viewBox="0 0 360 190" class="w-full {{ $svgHeight }}" fill="none">
            <rect width="360" height="190" rx="14" fill="{{ $isFeatured ? 'rgba(255,255,255,0.04)' : '#F5F6FC' }}"/>
            <path d="M180 54 L180 78 M180 78 L95 104 M180 78 L180 104 M180 78 L265 104 M95 142 L180 156 M265 142 L180 156" stroke="#38BDF8" stroke-width="1.8" stroke-dasharray="4 3"/>

            <rect x="115" y="20" width="130" height="34" rx="10" fill="#F4511E"/>
            <text x="180" y="41" text-anchor="middle" fill="#FFFFFF" font-size="9.5" font-weight="bold" font-family="sans-serif">LOAD BALANCER &amp; CDN</text>

            <rect x="52" y="98" width="84" height="42" rx="9" fill="#0B1F3A"/>
            <text x="94" y="117" text-anchor="middle" fill="#FFFFFF" font-size="8.5" font-weight="bold" font-family="sans-serif">App Pod 01</text>
            <text x="94" y="130" text-anchor="middle" fill="#34D399" font-size="7.5" font-family="monospace">Docker</text>

            <rect x="142" y="98" width="76" height="42" rx="9" fill="#4F46E5"/>
            <text x="180" y="117" text-anchor="middle" fill="#FFFFFF" font-size="8.5" font-weight="bold" font-family="sans-serif">K8s Mesh</text>
            <text x="180" y="130" text-anchor="middle" fill="#E0E7FF" font-size="7.5" font-family="monospace">Auto-Scale</text>

            <rect x="224" y="98" width="84" height="42" rx="9" fill="#0B1F3A"/>
            <text x="266" y="117" text-anchor="middle" fill="#FFFFFF" font-size="8.5" font-weight="bold" font-family="sans-serif">Redis Cache</text>
            <text x="266" y="130" text-anchor="middle" fill="#38BDF8" font-size="7.5" font-family="monospace">Low Latency</text>

            <rect x="115" y="150" width="130" height="24" rx="7" fill="#FFFFFF" stroke="#E8ECF3"/>
            <text x="180" y="165" text-anchor="middle" fill="#0B1F3A" font-size="8" font-weight="bold" font-family="monospace">Encrypted DB Cluster</text>
        </svg>

    @else
        {{-- 9. AI Engineering Hub: Unified Control Center --}}
        <svg viewBox="0 0 360 190" class="w-full {{ $svgHeight }}" fill="none">
            <rect width="360" height="190" rx="14" fill="{{ $isFeatured ? 'rgba(255,255,255,0.04)' : '#F5F6FC' }}"/>
            <rect x="26" y="24" width="308" height="142" rx="12" fill="#0B1F3A"/>
            <rect x="40" y="38" width="130" height="52" rx="9" fill="#1E293B" stroke="#4F46E5"/>
            <text x="105" y="60" text-anchor="middle" fill="#FFFFFF" font-size="9" font-weight="bold" font-family="sans-serif">Model Registry</text>
            <text x="105" y="74" text-anchor="middle" fill="#818CF8" font-size="7.5" font-family="monospace">OpenAI &bull; Gemini &bull; Local</text>

            <rect x="190" y="38" width="130" height="52" rx="9" fill="#1E293B" stroke="#F4511E"/>
            <text x="255" y="60" text-anchor="middle" fill="#FFFFFF" font-size="9" font-weight="bold" font-family="sans-serif">AgentOps &amp; Evals</text>
            <text x="255" y="74" text-anchor="middle" fill="#FF8A65" font-size="7.5" font-family="monospace">Guardrails &bull; Telemetry</text>

            <rect x="40" y="102" width="280" height="48" rx="9" fill="#FFFFFF"/>
            <circle cx="66" cy="126" r="11" fill="#F4511E"/>
            <text x="66" y="129" text-anchor="middle" fill="#FFFFFF" font-size="8" font-weight="bold" font-family="sans-serif">AI</text>
            <text x="155" y="122" text-anchor="middle" fill="#0B1F3A" font-size="9" font-weight="bold" font-family="sans-serif">Unified AI Engineering Hub</text>
            <text x="155" y="136" text-anchor="middle" fill="#667085" font-size="7.5" font-family="monospace">RAG &bull; Agents &bull; API Gateway</text>
            <rect x="250" y="114" width="56" height="24" rx="6" fill="#10B981"/>
            <text x="278" y="129" text-anchor="middle" fill="#FFFFFF" font-size="8" font-weight="bold" font-family="monospace">ONLINE</text>
        </svg>
    @endif
</div>
