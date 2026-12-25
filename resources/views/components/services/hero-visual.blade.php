@props(['service'])

@php
    $slug = $service->slug;
@endphp

<div class="rounded-3xl bg-white border border-[#E8ECF3] shadow-2xl p-2.5 sm:p-3.5 overflow-hidden select-none"
     role="img"
     aria-label="{{ $service->title }} custom flat-vector illustration">
    <div class="rounded-2xl bg-gradient-to-br from-[#F5F6FC] via-[#FAF9FF] to-[#EEF2FF] border border-[#E8ECF3] overflow-hidden">
        <svg viewBox="0 0 640 470" class="w-full h-auto block" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="tgBgGrad" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0%" stop-color="#EEF2FF"/>
                    <stop offset="100%" stop-color="#FFF5F0"/>
                </linearGradient>
                <linearGradient id="tgNavyGrad" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#15325B"/>
                    <stop offset="100%" stop-color="#0B1F3A"/>
                </linearGradient>
                <linearGradient id="tgOrangeGrad" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0%" stop-color="#FF6D3F"/>
                    <stop offset="100%" stop-color="#F4511E"/>
                </linearGradient>
                <filter id="tgSoftShadow" x="-10%" y="-10%" width="120%" height="125%">
                    <feDropShadow dx="0" dy="8" stdDeviation="10" flood-color="#0B1F3A" flood-opacity="0.10"/>
                </filter>
            </defs>

            {{-- Shared Ambient Organic Backdrop --}}
            <path d="M55,375 C25,270 75,115 210,72 C345,30 515,62 585,175 C645,275 595,385 480,415 C340,450 95,445 55,375 Z" fill="url(#tgBgGrad)"/>
            <circle cx="95" cy="95" r="28" fill="#F4511E" opacity="0.08"/>
            <circle cx="555" cy="100" r="38" fill="#4F46E5" opacity="0.08"/>
            {{-- Desk Base Line --}}
            <rect x="65" y="388" width="510" height="10" rx="5" fill="#CBD5E1"/>
            <rect x="85" y="398" width="470" height="6" rx="3" fill="#E2E8F0"/>

            {{-- Potted Plant (Shared Studio Accent) --}}
            <g transform="translate(82, 316)">
                <path d="M12,42 L40,42 L35,72 L17,72 Z" fill="#F4511E"/>
                <path d="M26,42 C16,24 6,22 8,8 C18,12 24,24 26,42 Z" fill="#10B981"/>
                <path d="M26,42 C26,20 32,6 40,2 C42,16 34,28 26,42 Z" fill="#059669"/>
                <path d="M26,42 C34,26 46,24 50,14 C46,28 36,36 26,42 Z" fill="#34D399"/>
            </g>

            @if($slug === 'business-management-software')
                {{-- 1. BUSINESS MANAGEMENT SOFTWARE: Manager & Developer Collaborating at Dual-Screen Desk --}}
                {{-- Monitor --}}
                <g filter="url(#tgSoftShadow)">
                    <rect x="195" y="135" width="250" height="162" rx="14" fill="url(#tgNavyGrad)"/>
                    <rect x="206" y="146" width="228" height="140" rx="8" fill="#FFFFFF"/>
                    <rect x="298" y="297" width="44" height="24" fill="#94A3B8"/>
                    <rect x="275" y="318" width="90" height="8" rx="4" fill="#64748B"/>
                    {{-- Screen Content: Kanban + Team --}}
                    <rect x="218" y="158" width="204" height="24" rx="5" fill="#F5F6FC"/>
                    <circle cx="232" cy="170" r="5" fill="#F4511E"/>
                    <rect x="244" y="166" width="76" height="8" rx="4" fill="#0B1F3A"/>
                    <rect x="218" y="192" width="62" height="82" rx="6" fill="#F5F6FC"/>
                    <rect x="289" y="192" width="62" height="82" rx="6" fill="#FFF7ED"/>
                    <rect x="360" y="192" width="62" height="82" rx="6" fill="#ECFDF5"/>
                    <rect x="225" y="202" width="48" height="16" rx="4" fill="#0B1F3A"/>
                    <rect x="296" y="202" width="48" height="16" rx="4" fill="#F4511E"/>
                    <rect x="367" y="202" width="48" height="16" rx="4" fill="#10B981"/>
                </g>
                {{-- Character Left (Female Operations Lead standing & gesturing) --}}
                <g transform="translate(125, 168)">
                    <path d="M28,155 L24,220 L40,220 L46,155 Z" fill="#0B1F3A"/>
                    <path d="M50,155 L56,220 L72,220 L66,155 Z" fill="#0B1F3A"/>
                    <path d="M22,82 C22,68 70,68 70,82 L76,156 L18,156 Z" fill="url(#tgOrangeGrad)"/>
                    <path d="M66,92 L104,76 L108,86 L70,104 Z" fill="#FDBA74"/>
                    <circle cx="46" cy="44" r="22" fill="#FDBA74"/>
                    <path d="M23,44 C22,20 42,14 58,20 C70,25 70,42 66,54 C62,38 40,34 23,44 Z" fill="#0B1F3A"/>
                    <circle cx="38" cy="45" r="2.2" fill="#0B1F3A"/><circle cx="52" cy="45" r="2.2" fill="#0B1F3A"/>
                    <path d="M40,54 Q45,58 50,54" stroke="#0B1F3A" stroke-width="2" fill="none" stroke-linecap="round"/>
                </g>
                {{-- Character Right (Male Developer seated at Laptop) --}}
                <g transform="translate(425, 175)">
                    <path d="M28,148 L12,212 L28,212 L44,154 Z" fill="#1E293B"/>
                    <path d="M46,154 L64,212 L80,212 L62,148 Z" fill="#1E293B"/>
                    <path d="M22,78 C22,64 74,64 74,78 L80,152 L16,152 Z" fill="url(#tgNavyGrad)"/>
                    <path d="M22,90 L-10,126 L-2,134 L28,104 Z" fill="#FDBA74"/>
                    <circle cx="48" cy="42" r="21" fill="#FDBA74"/>
                    <path d="M26,38 C28,18 68,18 70,38 C64,28 34,28 26,38 Z" fill="#0B1F3A"/>
                    <circle cx="40" cy="43" r="2.2" fill="#0B1F3A"/><circle cx="54" cy="43" r="2.2" fill="#0B1F3A"/>
                </g>
                {{-- Floating UI Cards --}}
                <g filter="url(#tgSoftShadow)">
                    <rect x="76" y="74" width="128" height="58" rx="12" fill="#FFFFFF" stroke="#E8ECF3"/>
                    <circle cx="98" cy="96" r="10" fill="#F4511E"/>
                    <text x="116" y="95" fill="#0B1F3A" font-size="10" font-weight="bold" font-family="sans-serif">Workflows</text>
                    <text x="116" y="109" fill="#667085" font-size="9" font-family="sans-serif">Multi-Branch</text>

                    <rect x="442" y="72" width="132" height="58" rx="12" fill="#FFFFFF" stroke="#E8ECF3"/>
                    <rect x="456" y="88" width="18" height="18" rx="5" fill="#10B981"/>
                    <text x="482" y="97" fill="#0B1F3A" font-size="10" font-weight="bold" font-family="sans-serif">96% SLA</text>
                    <text x="482" y="111" fill="#667085" font-size="9" font-family="sans-serif">Attendance</text>
                </g>

            @elseif($slug === 'finance-accounting-systems')
                {{-- 2. FINANCE & ACCOUNTING SYSTEMS: Finance Specialist Analyzing Ledger & Cashflow --}}
                <g filter="url(#tgSoftShadow)">
                    <rect x="210" y="128" width="265" height="175" rx="14" fill="url(#tgNavyGrad)"/>
                    <rect x="222" y="140" width="241" height="151" rx="8" fill="#FFFFFF"/>
                    <rect x="322" y="303" width="42" height="24" fill="#94A3B8"/>
                    <rect x="292" y="324" width="102" height="8" rx="4" fill="#64748B"/>
                    {{-- Financial Chart & Bars --}}
                    <path d="M238,255 L278,232 L318,242 L362,196 L402,208 L445,165" stroke="#F4511E" stroke-width="4" fill="none" stroke-linecap="round"/>
                    <circle cx="362" cy="196" r="5" fill="#0B1F3A"/>
                    <circle cx="445" cy="165" r="6" fill="#F4511E"/>
                    <rect x="242" y="264" width="26" height="18" rx="3" fill="#4F46E5"/>
                    <rect x="280" y="254" width="26" height="28" rx="3" fill="#4F46E5"/>
                    <rect x="318" y="244" width="26" height="38" rx="3" fill="#10B981"/>
                    <rect x="356" y="230" width="26" height="52" rx="3" fill="#F4511E"/>
                </g>
                {{-- Finance Specialist Seated Left --}}
                <g transform="translate(130, 174)">
                    <path d="M32,146 L20,214 L38,214 L48,154 Z" fill="#0B1F3A"/>
                    <path d="M54,154 L66,214 L84,214 L70,146 Z" fill="#0B1F3A"/>
                    <path d="M24,78 C24,64 78,64 78,78 L86,152 L18,152 Z" fill="url(#tgNavyGrad)"/>
                    <path d="M46,72 L56,72 L54,110 L48,110 Z" fill="#F4511E"/>
                    <path d="M74,88 L112,102 L108,112 L70,100 Z" fill="#FDBA74"/>
                    <circle cx="50" cy="42" r="22" fill="#FDBA74"/>
                    <path d="M28,36 C30,16 70,16 72,36 C64,26 36,26 28,36 Z" fill="#0B1F3A"/>
                    <rect x="37" y="38" width="10" height="8" rx="2" stroke="#0B1F3A" stroke-width="1.8" fill="none"/>
                    <rect x="53" y="38" width="10" height="8" rx="2" stroke="#0B1F3A" stroke-width="1.8" fill="none"/>
                </g>
                {{-- Floating Invoice & GST Shield Cards --}}
                <g filter="url(#tgSoftShadow)">
                    <rect x="78" y="82" width="124" height="66" rx="12" fill="#FFFFFF" stroke="#E8ECF3"/>
                    <text x="96" y="106" fill="#F4511E" font-size="11" font-weight="bold" font-family="sans-serif">GST &amp; TAX</text>
                    <text x="96" y="124" fill="#0B1F3A" font-size="10" font-weight="bold" font-family="sans-serif">Auto-Reconciled</text>

                    <rect x="460" y="74" width="124" height="66" rx="12" fill="#FFFFFF" stroke="#E8ECF3"/>
                    <circle cx="484" cy="107" r="14" fill="#10B981"/>
                    <text x="484" y="111" text-anchor="middle" fill="#FFFFFF" font-size="12" font-weight="bold">&#8377;</text>
                    <text x="506" y="104" fill="#0B1F3A" font-size="10" font-weight="bold" font-family="sans-serif">Invoices</text>
                    <text x="506" y="118" fill="#667085" font-size="9" font-family="sans-serif">Audit Trail</text>
                </g>

            @elseif($slug === 'inventory-pos-systems')
                {{-- 3. INVENTORY & POS SYSTEMS: Retail Operator + POS Terminal + Warehouse Boxes --}}
                <g filter="url(#tgSoftShadow)">
                    {{-- POS Counter & Touchscreen --}}
                    <rect x="255" y="295" width="220" height="92" rx="10" fill="#E2E8F0"/>
                    <rect x="275" y="170" width="130" height="98" rx="12" fill="url(#tgNavyGrad)"/>
                    <rect x="284" y="179" width="112" height="80" rx="6" fill="#FFFFFF"/>
                    <rect x="330" y="268" width="20" height="27" fill="#64748B"/>
                    {{-- POS Screen Items --}}
                    <rect x="292" y="188" width="54" height="28" rx="4" fill="#F5F6FC"/>
                    <rect x="352" y="188" width="36" height="28" rx="4" fill="#FFF7ED"/>
                    <rect x="292" y="224" width="96" height="24" rx="5" fill="#F4511E"/>
                    <text x="340" y="240" text-anchor="middle" fill="#FFFFFF" font-size="9" font-weight="bold">PAY &amp; PRINT</text>
                </g>
                {{-- Warehouse Stacked Boxes --}}
                <g transform="translate(465, 250)">
                    <rect x="0" y="64" width="76" height="72" rx="6" fill="#F59E0B" stroke="#D97706" stroke-width="2"/>
                    <rect x="14" y="0" width="60" height="60" rx="6" fill="#FBBF24" stroke="#D97706" stroke-width="2"/>
                    <rect x="28" y="14" width="32" height="10" rx="2" fill="#FFFFFF"/>
                </g>
                {{-- Retail Operator Character --}}
                <g transform="translate(155, 162)">
                    <path d="M28,154 L24,226 L42,226 L48,154 Z" fill="#0B1F3A"/>
                    <path d="M52,154 L58,226 L76,226 L68,154 Z" fill="#0B1F3A"/>
                    <path d="M20,82 C20,66 76,66 76,82 L82,158 L16,158 Z" fill="url(#tgOrangeGrad)"/>
                    <path d="M72,94 L112,118 L106,128 L66,106 Z" fill="#FDBA74"/>
                    <circle cx="48" cy="42" r="22" fill="#FDBA74"/>
                    <path d="M26,38 C28,18 68,18 70,38 C64,28 34,28 26,38 Z" fill="#0B1F3A"/>
                </g>
                {{-- Floating Barcode & Stock Cards --}}
                <g filter="url(#tgSoftShadow)">
                    <rect x="86" y="76" width="136" height="64" rx="12" fill="#FFFFFF" stroke="#E8ECF3"/>
                    <g fill="#0B1F3A" transform="translate(102, 92)">
                        <rect x="0" y="0" width="4" height="28"/><rect x="8" y="0" width="2" height="28"/>
                        <rect x="14" y="0" width="6" height="28"/><rect x="24" y="0" width="3" height="28"/>
                        <rect x="30" y="0" width="5" height="28"/>
                    </g>
                    <text x="150" y="106" fill="#F4511E" font-size="10" font-weight="bold">BARCODE</text>
                    <text x="150" y="120" fill="#667085" font-size="9">Instant Scan</text>

                    <rect x="440" y="76" width="132" height="62" rx="12" fill="#FFFFFF" stroke="#E8ECF3"/>
                    <circle cx="462" cy="107" r="10" fill="#10B981"/>
                    <text x="480" y="104" fill="#0B1F3A" font-size="10" font-weight="bold">Multi-Store</text>
                    <text x="480" y="118" fill="#667085" font-size="9">Live Stock Sync</text>
                </g>

            @elseif($slug === 'ui-ux-design')
                {{-- 4. UI/UX DESIGN: Creative Designer at Pen-Display Monitor with Mobile Wireframes --}}
                <g filter="url(#tgSoftShadow)">
                    <rect x="215" y="128" width="256" height="172" rx="14" fill="url(#tgNavyGrad)"/>
                    <rect x="227" y="140" width="232" height="148" rx="8" fill="#FFFFFF"/>
                    <rect x="322" y="300" width="42" height="24" fill="#94A3B8"/>
                    <rect x="292" y="322" width="102" height="8" rx="4" fill="#64748B"/>
                    {{-- Wireframe Artboard on Screen --}}
                    <rect x="242" y="154" width="124" height="120" rx="8" fill="#F5F6FC" stroke="#CBD5E1"/>
                    <rect x="254" y="166" width="60" height="12" rx="4" fill="#0B1F3A"/>
                    <rect x="254" y="186" width="100" height="44" rx="6" fill="#FFFFFF" stroke="#E8ECF3"/>
                    <rect x="254" y="238" width="46" height="22" rx="6" fill="#F4511E"/>
                    {{-- Mobile Mockup on Screen --}}
                    <rect x="380" y="154" width="66" height="120" rx="10" fill="#0B1F3A"/>
                    <rect x="386" y="164" width="54" height="100" rx="6" fill="#FFFFFF"/>
                    <circle cx="413" cy="190" r="14" fill="#F4511E"/>
                </g>
                {{-- UI/UX Designer Character --}}
                <g transform="translate(132, 174)">
                    <path d="M30,148 L22,214 L38,214 L48,154 Z" fill="#1E293B"/>
                    <path d="M52,154 L62,214 L78,214 L68,148 Z" fill="#1E293B"/>
                    <path d="M22,78 C22,64 76,64 76,78 L82,152 L16,152 Z" fill="#4F46E5"/>
                    <path d="M72,92 L110,114 L104,124 L66,104 Z" fill="#FDBA74"/>
                    <circle cx="49" cy="42" r="22" fill="#FDBA74"/>
                    <path d="M25,44 C25,18 52,12 66,22 C74,28 74,44 68,54 C62,36 38,34 25,44 Z" fill="#0B1F3A"/>
                </g>
                {{-- Floating Color Swatches & Pen Tool --}}
                <g filter="url(#tgSoftShadow)">
                    <rect x="78" y="76" width="128" height="62" rx="12" fill="#FFFFFF" stroke="#E8ECF3"/>
                    <circle cx="102" cy="107" r="10" fill="#0B1F3A"/>
                    <circle cx="126" cy="107" r="10" fill="#F4511E"/>
                    <circle cx="150" cy="107" r="10" fill="#4F46E5"/>
                    <circle cx="174" cy="107" r="10" fill="#10B981"/>

                    <rect x="458" y="74" width="122" height="62" rx="12" fill="#FFFFFF" stroke="#E8ECF3"/>
                    <text x="476" y="102" fill="#0B1F3A" font-size="10" font-weight="bold">Design System</text>
                    <text x="476" y="118" fill="#F4511E" font-size="9" font-weight="bold">WCAG AA &check;</text>
                </g>

            @elseif($slug === 'product-design')
                {{-- 5. PRODUCT DESIGN: Two Designers Around Interactive Product Roadmap Board --}}
                <g filter="url(#tgSoftShadow)">
                    <rect x="195" y="118" width="250" height="178" rx="14" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="2"/>
                    <rect x="212" y="134" width="216" height="28" rx="6" fill="#0B1F3A"/>
                    <text x="320" y="152" text-anchor="middle" fill="#FFFFFF" font-size="10" font-weight="bold">PRODUCT ROADMAP &amp; MVP</text>
                    <path d="M250,205 L320,205 L390,205 M320,205 L320,254" stroke="#F4511E" stroke-width="2.5" stroke-dasharray="4 3"/>
                    <rect x="220" y="184" width="60" height="42" rx="8" fill="#F5F6FC" stroke="#4F46E5"/>
                    <rect x="290" y="184" width="60" height="42" rx="8" fill="#F4511E"/>
                    <rect x="360" y="184" width="60" height="42" rx="8" fill="#ECFDF5" stroke="#10B981"/>
                    <rect x="260" y="242" width="120" height="36" rx="8" fill="#0B1F3A"/>
                    <text x="320" y="264" text-anchor="middle" fill="#FFFFFF" font-size="9" font-weight="bold">Prototype Handoff</text>
                </g>
                {{-- Designer Left --}}
                <g transform="translate(115, 174)">
                    <path d="M28,150 L24,214 L40,214 L46,150 Z" fill="#0B1F3A"/>
                    <path d="M50,150 L56,214 L72,214 L66,150 Z" fill="#0B1F3A"/>
                    <path d="M22,82 C22,68 70,68 70,82 L76,154 L18,154 Z" fill="url(#tgOrangeGrad)"/>
                    <circle cx="46" cy="44" r="21" fill="#FDBA74"/>
                    <path d="M24,42 C24,20 68,20 68,42 C60,28 32,28 24,42 Z" fill="#0B1F3A"/>
                </g>
                {{-- Designer Right --}}
                <g transform="translate(450, 174)">
                    <path d="M28,150 L24,214 L40,214 L46,150 Z" fill="#1E293B"/>
                    <path d="M50,150 L56,214 L72,214 L66,150 Z" fill="#1E293B"/>
                    <path d="M22,82 C22,68 70,68 70,82 L76,154 L18,154 Z" fill="url(#tgNavyGrad)"/>
                    <circle cx="46" cy="44" r="21" fill="#FDBA74"/>
                    <path d="M24,44 C24,18 68,18 68,44 C60,30 32,30 24,44 Z" fill="#0B1F3A"/>
                </g>

            @elseif($slug === 'digital-marketing')
                {{-- 6. DIGITAL MARKETING: Marketer at Campaign Analytics Workstation + Megaphone --}}
                <g filter="url(#tgSoftShadow)">
                    <rect x="215" y="130" width="258" height="170" rx="14" fill="url(#tgNavyGrad)"/>
                    <rect x="227" y="142" width="234" height="146" rx="8" fill="#FFFFFF"/>
                    <rect x="322" y="300" width="42" height="24" fill="#94A3B8"/>
                    <rect x="292" y="322" width="102" height="8" rx="4" fill="#64748B"/>
                    {{-- Conversion Funnel on Screen --}}
                    <rect x="248" y="160" width="192" height="26" rx="6" fill="#0B1F3A"/>
                    <rect x="268" y="196" width="152" height="26" rx="6" fill="#4F46E5"/>
                    <rect x="288" y="232" width="112" height="26" rx="6" fill="#F4511E"/>
                    <text x="344" y="177" text-anchor="middle" fill="#FFFFFF" font-size="9" font-weight="bold">GOOGLE &amp; META REACH</text>
                    <text x="344" y="213" text-anchor="middle" fill="#FFFFFF" font-size="9" font-weight="bold">QUALIFIED LEADS</text>
                    <text x="344" y="249" text-anchor="middle" fill="#FFFFFF" font-size="9" font-weight="bold">CONVERSIONS</text>
                </g>
                {{-- Marketer Seated Left --}}
                <g transform="translate(132, 174)">
                    <path d="M30,148 L22,214 L38,214 L48,154 Z" fill="#0B1F3A"/>
                    <path d="M52,154 L62,214 L78,214 L68,148 Z" fill="#0B1F3A"/>
                    <path d="M22,78 C22,64 76,64 76,78 L82,152 L16,152 Z" fill="url(#tgOrangeGrad)"/>
                    <circle cx="49" cy="42" r="21" fill="#FDBA74"/>
                    <path d="M26,40 C26,18 72,18 72,40 C64,28 34,28 26,40 Z" fill="#0B1F3A"/>
                </g>
                {{-- Floating Megaphone & ROAS Badges --}}
                <g filter="url(#tgSoftShadow)">
                    <rect x="78" y="76" width="128" height="60" rx="12" fill="#FFFFFF" stroke="#E8ECF3"/>
                    <text x="142" y="102" text-anchor="middle" fill="#F4511E" font-size="11" font-weight="bold">ROAS + ROI</text>
                    <text x="142" y="118" text-anchor="middle" fill="#0B1F3A" font-size="9" font-weight="bold">Live Attribution</text>

                    <rect x="462" y="78" width="118" height="60" rx="12" fill="#FFFFFF" stroke="#E8ECF3"/>
                    <text x="521" y="104" text-anchor="middle" fill="#0B1F3A" font-size="10" font-weight="bold">CRO &amp; SEM</text>
                    <text x="521" y="118" text-anchor="middle" fill="#10B981" font-size="9" font-weight="bold">Active Funnel</text>
                </g>

            @elseif($slug === 'technical-seo')
                {{-- 7. TECHNICAL SEO: SEO Specialist Inspecting CWV Gauge, HTML & Schema --}}
                <g filter="url(#tgSoftShadow)">
                    <rect x="210" y="128" width="265" height="172" rx="14" fill="url(#tgNavyGrad)"/>
                    <rect x="222" y="140" width="241" height="148" rx="8" fill="#FFFFFF"/>
                    <rect x="322" y="300" width="42" height="24" fill="#94A3B8"/>
                    <rect x="292" y="322" width="102" height="8" rx="4" fill="#64748B"/>
                    {{-- CWV 99 Gauge + Code --}}
                    <circle cx="294" cy="214" r="40" stroke="#E2E8F0" stroke-width="10" fill="none"/>
                    <circle cx="294" cy="214" r="40" stroke="#10B981" stroke-width="10" stroke-dasharray="235 251" stroke-linecap="round" fill="none"/>
                    <text x="294" y="220" text-anchor="middle" fill="#0B1F3A" font-size="18" font-weight="bold">99</text>
                    <rect x="352" y="172" width="96" height="22" rx="5" fill="#F5F6FC"/><text x="400" y="187" text-anchor="middle" fill="#0B1F3A" font-size="8.5" font-weight="bold">&lt;HTML5&gt; Semantic</text>
                    <rect x="352" y="204" width="96" height="22" rx="5" fill="#FFF7ED"/><text x="400" y="219" text-anchor="middle" fill="#F4511E" font-size="8.5" font-weight="bold">JSON-LD Schema</text>
                    <rect x="352" y="236" width="96" height="22" rx="5" fill="#ECFDF5"/><text x="400" y="251" text-anchor="middle" fill="#065F46" font-size="8.5" font-weight="bold">Crawl 200 OK</text>
                </g>
                {{-- SEO Specialist Character --}}
                <g transform="translate(130, 174)">
                    <path d="M30,148 L22,214 L38,214 L48,154 Z" fill="#0B1F3A"/>
                    <path d="M52,154 L62,214 L78,214 L68,148 Z" fill="#0B1F3A"/>
                    <path d="M22,78 C22,64 76,64 76,78 L82,152 L16,152 Z" fill="url(#tgNavyGrad)"/>
                    <circle cx="49" cy="42" r="21" fill="#FDBA74"/>
                    <path d="M26,40 C26,18 72,18 72,40 C64,28 34,28 26,40 Z" fill="#0B1F3A"/>
                </g>
                {{-- Floating Search & Speed Cards --}}
                <g filter="url(#tgSoftShadow)">
                    <rect x="78" y="78" width="128" height="58" rx="12" fill="#FFFFFF" stroke="#E8ECF3"/>
                    <circle cx="102" cy="107" r="11" stroke="#F4511E" stroke-width="3" fill="none"/>
                    <line x1="110" y1="115" x2="118" y2="123" stroke="#F4511E" stroke-width="3" stroke-linecap="round"/>
                    <text x="128" y="104" fill="#0B1F3A" font-size="10" font-weight="bold">Core Web</text>
                    <text x="128" y="118" fill="#10B981" font-size="9" font-weight="bold">Vitals Pass</text>
                </g>

            @else
                {{-- 8. BRAND & GROWTH STRATEGY: Two Strategists Collaborating on Brand & GTM Board --}}
                <g filter="url(#tgSoftShadow)">
                    <rect x="195" y="118" width="250" height="178" rx="14" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="2"/>
                    <rect x="212" y="134" width="216" height="28" rx="6" fill="#0B1F3A"/>
                    <text x="320" y="152" text-anchor="middle" fill="#FFFFFF" font-size="10" font-weight="bold">BRAND &amp; GTM GROWTH</text>
                    <path d="M235,260 L285,232 L335,212 L405,176" stroke="#F4511E" stroke-width="4" fill="none" stroke-linecap="round"/>
                    <circle cx="405" cy="176" r="7" fill="#10B981"/>
                    <rect x="232" y="180" width="76" height="28" rx="6" fill="#F5F6FC"/><text x="270" y="198" text-anchor="middle" fill="#0B1F3A" font-size="8.5" font-weight="bold">Positioning</text>
                </g>
                {{-- Strategist Left --}}
                <g transform="translate(115, 174)">
                    <path d="M28,150 L24,214 L40,214 L46,150 Z" fill="#0B1F3A"/>
                    <path d="M50,150 L56,214 L72,214 L66,150 Z" fill="#0B1F3A"/>
                    <path d="M22,82 C22,68 70,68 70,82 L76,154 L18,154 Z" fill="url(#tgNavyGrad)"/>
                    <circle cx="46" cy="44" r="21" fill="#FDBA74"/>
                    <path d="M24,42 C24,20 68,20 68,42 C60,28 32,28 24,42 Z" fill="#0B1F3A"/>
                </g>
                {{-- Strategist Right --}}
                <g transform="translate(450, 174)">
                    <path d="M28,150 L24,214 L40,214 L46,150 Z" fill="#1E293B"/>
                    <path d="M50,150 L56,214 L72,214 L66,150 Z" fill="#1E293B"/>
                    <path d="M22,82 C22,68 70,68 70,82 L76,154 L18,154 Z" fill="url(#tgOrangeGrad)"/>
                    <circle cx="46" cy="44" r="21" fill="#FDBA74"/>
                    <path d="M24,44 C24,18 68,18 68,44 C60,30 32,30 24,44 Z" fill="#0B1F3A"/>
                </g>
            @endif
        </svg>
    </div>
</div>
