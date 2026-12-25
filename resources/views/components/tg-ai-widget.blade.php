<div x-data="{
    open: false,
    pageTitle: document.title || 'Tech Googly',
    messages: [
        { sender: 'ai', text: 'Hello! I am TG AI. What digital product or AI solution are you looking to build?' }
    ],
    userInput: '',
    sendMessage() {
        if (!this.userInput.trim()) return;
        const text = this.userInput;
        this.messages.push({ sender: 'user', text: text });
        this.userInput = '';
        
        setTimeout(() => {
            let response = 'Thank you for your enquiry regarding ' + text + '. Tech Googly specializes in digital products, autonomous AI agents, and enterprise platforms. Would you like to request a quote or schedule a strategy consultation?';
            if (text.toLowerCase().includes('pricing') || text.toLowerCase().includes('cost') || text.toLowerCase().includes('quote')) {
                response = 'Our enterprise projects are tailored to scope and outcomes. You can explore transparent plans on our Pricing page or leave your email so our team can send a proposal.';
            } else if (text.toLowerCase().includes('ai') || text.toLowerCase().includes('agent')) {
                response = 'TG AI engineers autonomous AI agents, RAG knowledge bases, and vision models. What specific capability are you exploring?';
            }
            this.messages.push({ sender: 'ai', text: response });
        }, 600);
    },
    sendChip(text) {
        this.userInput = text;
        this.sendMessage();
    }
}" class="fixed bottom-[calc(4.75rem+env(safe-area-inset-bottom))] right-4 lg:bottom-6 lg:right-6 z-50">

    <!-- Chat Trigger Button -->
    <button @click="open = !open" 
            type="button" 
            class="relative group flex items-center gap-3 p-3.5 rounded-full bg-white text-slate-900 border border-slate-200 shadow-2xl hover:border-violet-300 hover:shadow-violet-200/50 transition-all duration-300">
        
        <span class="absolute -top-1 -right-1 w-3.5 h-3.5 rounded-full bg-violet-600 border-2 border-white flex items-center justify-center">
            <span class="w-1.5 h-1.5 rounded-full bg-white animate-ping"></span>
        </span>

        <div class="w-8 h-8 rounded-full bg-violet-700 text-white flex items-center justify-center font-extrabold text-xs shadow-sm">
            TG
        </div>

        <span class="hidden sm:inline font-bold text-sm pr-1 text-slate-900">TG AI</span>

        <svg class="w-4 h-4 text-slate-500 transition-transform duration-300" :class="open ? 'rotate-180 text-violet-700' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
    </button>

    <!-- Chat Drawer Panel -->
    <div x-show="open" 
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 scale-95"
         class="absolute bottom-16 right-0 w-[90vw] sm:w-[380px] h-[500px] rounded-2xl bg-white border border-slate-200 shadow-2xl flex flex-col overflow-hidden">

        <!-- Chat Header -->
        <div class="p-4 border-b border-slate-200 bg-violet-50/80 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-violet-700 text-white flex items-center justify-center font-extrabold text-xs">
                    TG
                </div>
                <div>
                    <div class="text-sm font-bold text-slate-900 flex items-center gap-2">
                        <span>TG AI Assistant</span>
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    </div>
                    <div class="text-[11px] text-slate-500 font-medium truncate max-w-[200px]" x-text="'Context: ' + pageTitle"></div>
                </div>
            </div>
            <button @click="open = false" class="p-1 rounded-lg hover:bg-slate-200/60 text-slate-500 hover:text-slate-900 transition">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Chat Messages Container -->
        <div class="flex-grow p-4 overflow-y-auto space-y-3">
            <template x-for="(msg, idx) in messages" :key="idx">
                <div :class="msg.sender === 'user' ? 'flex justify-end' : 'flex justify-start'">
                    <div :class="msg.sender === 'user' 
                                ? 'bg-violet-700 text-white rounded-2xl rounded-tr-none px-4 py-2.5 text-xs max-w-[85%] shadow-sm' 
                                : 'bg-slate-100 text-slate-800 border border-slate-200/60 rounded-2xl rounded-tl-none px-4 py-2.5 text-xs max-w-[85%] shadow-sm leading-relaxed'">
                        <p x-text="msg.text"></p>
                    </div>
                </div>
            </template>
        </div>

        <!-- Suggestion Chips -->
        <div class="px-4 py-2 border-t border-slate-100 flex gap-2 overflow-x-auto no-scrollbar">
            <button @click="sendChip('Build an AI Solution')" class="px-3 py-1 rounded-full bg-violet-50 hover:bg-violet-100 border border-violet-200 text-[11px] font-semibold text-violet-800 whitespace-nowrap transition">
                🤖 Build AI Solution
            </button>
            <button @click="sendChip('Get project estimate')" class="px-3 py-1 rounded-full bg-slate-100 hover:bg-slate-200 text-[11px] font-semibold text-slate-700 whitespace-nowrap transition">
                💼 Project Estimate
            </button>
        </div>

        <!-- Input Area -->
        <form @submit.prevent="sendMessage()" class="p-3 border-t border-slate-200 bg-slate-50 flex items-center gap-2">
            <input type="text" 
                   x-model="userInput" 
                   placeholder="Ask TG AI anything..." 
                   class="flex-grow bg-white border border-slate-300 rounded-xl px-3.5 py-2 text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:border-violet-600 transition">
            <button type="submit" class="p-2 rounded-xl bg-violet-700 text-white hover:bg-violet-800 transition shadow-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
            </button>
        </form>

    </div>

</div>
