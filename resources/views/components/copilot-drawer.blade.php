{{-- Persistent AI Copilot Trigger Button --}}
<button id="copilot-trigger" class="fixed bottom-6 right-6 z-40 bg-primary-600 hover:bg-primary-500 text-white rounded-full p-4 shadow-xl hover:shadow-primary-500/20 transition-all duration-300 transform hover:scale-105 group focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
    <span class="absolute -top-1 -right-1 flex h-3.5 w-3.5">
        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
        <span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-emerald-500 border-2 border-white dark:border-secondary-950"></span>
    </span>
    <svg class="w-6 h-6 transform group-hover:rotate-6 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
    </svg>
</button>

{{-- Slide-Over Copilot Drawer --}}
<div id="copilot-drawer" class="fixed inset-y-0 right-0 max-w-md w-full bg-white/95 dark:bg-secondary-900/95 backdrop-blur-xl border-l border-secondary-200/50 dark:border-secondary-800/50 shadow-2xl z-50 hidden flex-col h-screen">
    
    {{-- Header --}}
    <div class="p-4 border-b border-secondary-100 dark:border-secondary-800 flex items-center justify-between bg-secondary-50/50 dark:bg-secondary-950/20">
        <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-lg bg-primary-100 dark:bg-primary-950/50 flex items-center justify-center text-primary-600 dark:text-primary-400">
                <svg class="w-5 h-5 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <div>
                <h3 class="text-xs font-bold text-secondary-900 dark:text-white leading-none uppercase tracking-wider">Research Copilot</h3>
                <span class="inline-flex items-center text-[10px] font-semibold text-emerald-500 mt-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1 animate-pulse"></span>
                    AI Online
                </span>
            </div>
        </div>
        
        <button id="copilot-close" class="text-secondary-400 hover:text-secondary-600 dark:hover:text-white transition p-1.5 rounded-lg hover:bg-secondary-100 dark:hover:bg-secondary-800 focus:outline-none">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Chat Messages Area --}}
    <div id="copilot-messages" class="flex-1 p-4 overflow-y-auto space-y-4 text-xs">
        
        {{-- Welcome Bubble --}}
        <div class="flex items-start gap-3">
            <div class="w-7 h-7 rounded-full bg-primary-100 dark:bg-primary-950/50 text-primary-600 dark:text-primary-400 flex items-center justify-center flex-shrink-0 font-bold border border-primary-200/50 dark:border-primary-900/30">
                🤖
            </div>
            <div class="bg-secondary-100 dark:bg-secondary-800/60 rounded-2xl rounded-tl-none p-3 max-w-[85%] text-secondary-700 dark:text-secondary-300 border border-secondary-200/30 dark:border-secondary-800/40">
                <p id="welcome-message"></p>
            </div>
        </div>

    </div>

    {{-- Context Quick Suggestion Chips --}}
    <div id="copilot-chips" class="p-3 bg-secondary-50/40 dark:bg-secondary-950/10 border-t border-secondary-100/50 dark:border-secondary-800/40 overflow-x-auto whitespace-nowrap flex gap-2 scrollbar-none">
        {{-- Suggestion items loaded dynamically by JavaScript --}}
    </div>

    {{-- Input Form Area --}}
    <div class="p-4 border-t border-secondary-100 dark:border-secondary-800 bg-secondary-50/50 dark:bg-secondary-950/20">
        <form id="copilot-form" class="flex gap-2 items-center">
            <div class="relative flex-1">
                <input type="text" id="copilot-input" autocomplete="off" placeholder="Tanyakan prosedur SOP atau analisis data..."
                    class="w-full text-xs px-3.5 py-2.5 border border-secondary-300 dark:border-secondary-700 rounded-xl bg-white dark:bg-secondary-800 text-secondary-900 dark:text-secondary-100 focus:ring-1 focus:ring-primary-500 focus:border-primary-500 placeholder-secondary-400 focus:outline-none">
            </div>
            <button type="submit" class="bg-primary-600 hover:bg-primary-500 text-white rounded-xl p-2.5 shadow-md hover:shadow-primary-500/10 transition duration-150 flex-shrink-0">
                <svg class="w-4.5 h-4.5 transform rotate-90" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                </svg>
            </button>
        </form>
    </div>

</div>

{{-- Scripts --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const trigger = document.getElementById('copilot-trigger');
        const drawer = document.getElementById('copilot-drawer');
        const closeBtn = document.getElementById('copilot-close');
        const messageContainer = document.getElementById('copilot-messages');
        const form = document.getElementById('copilot-form');
        const input = document.getElementById('copilot-input');
        const chipsContainer = document.getElementById('copilot-chips');
        const welcomeText = document.getElementById('welcome-message');

        let chatHistory = [];
        let isDrawerOpen = false;

        // Dynamic multi-language welcome text
        const localizedWelcome = {
            id: "Halo! Saya adalah **BEP Research Copilot** Anda. Saya dapat membantu menganalisis pola biosinyal elektrofisiologi tanaman, memverifikasi check-off alat GL900, dan menjawab pertanyaan SOP secara kontekstual.",
            en: "Hello! I am your **BEP Research Copilot**. I can help you analyze biological plant bio-potential patterns, verify GL900 calibration check-offs, and solve operational research SOP queries.",
            ja: "こんにちは！私は **BEP研究コパイロット** です。植物の生体電位波形の分析、GL900データロガーの動作確認、SOP手順書に関するご質問にリアルタイムでお答えします。"
        };

        const activeLocale = document.documentElement.lang || 'id';
        welcomeText.innerHTML = parseMarkdown(localizedWelcome[activeLocale] || localizedWelcome['en']);

        // 1. Toggle Drawer Action
        trigger.addEventListener('click', function () {
            drawer.classList.remove('hidden');
            drawer.classList.add('flex');
            isDrawerOpen = true;
            input.focus();
        });

        closeBtn.addEventListener('click', function () {
            drawer.classList.remove('flex');
            drawer.classList.add('hidden');
            isDrawerOpen = false;
        });

        // 2. Build Context-Sensitive Suggestion Chips
        function loadSuggestionChips() {
            chipsContainer.innerHTML = '';
            
            const currentPath = window.location.pathname;
            let chips = [];

            if (currentPath.includes('/experiments/')) {
                // Specific Experiment details page
                if (activeLocale === 'id') {
                    chips = [
                        { label: "🔬 Analisis respons stimulus", prompt: "Tolong analisis respons biosinyal tanaman terhadap stimulus di eksperimen ini." },
                        { label: "⚡ Draf ringkasan ilmiah", prompt: "Tulis draf ringkasan ilmiah berdasarkan telemetry eksperimen ini." },
                        { label: "⏱️ Hitung delay reaksi", prompt: "Apakah ada delay reaksi potensial listrik tanaman setelah stimulus dinyalakan?" }
                    ];
                } else if (activeLocale === 'ja') {
                    chips = [
                        { label: "🔬 刺激応答の分析", prompt: "この実験における刺激に対する植物の生体電位応答を分析してください。" },
                        { label: "⚡ 研究要約の作成", prompt: "この実験のデータをもとに、研究報告の要約を作成してください。" },
                        { label: "⏱️ 反応遅延の計算", prompt: "刺激開始後の植物の電位変化に反応遅延はありますか？" }
                    ];
                } else {
                    chips = [
                        { label: "🔬 Analyze stimulus response", prompt: "Please analyze the plant bio-potential response to active stimuli in this experiment." },
                        { label: "⚡ Draft scientific summary", prompt: "Draft a scientific research summary based on this experiment telemetry." },
                        { label: "⏱️ Calculate response delay", prompt: "Is there any response delay in the plant electrical potential after stimulus activation?" }
                    ];
                }
            } else if (currentPath.includes('/plants/')) {
                // Specific Plant details page
                if (activeLocale === 'id') {
                    chips = [
                        { label: "🩺 Diagnosis kondisi specimen", prompt: "Tolong diagnosis riwayat specimen dan perkembangan kondisi tanaman ini." },
                        { label: "📜 Tinjau biografi tanaman", prompt: "Berikan ringkasan penting dari lini masa biografi tanaman ini." }
                    ];
                } else if (activeLocale === 'ja') {
                    chips = [
                        { label: "🩺 植物の健康状態の診断", prompt: "この植物の履歴ログと状態の変化を診断してください。" },
                        { label: "📜 スペシメン履歴の要約", prompt: "この植物のバイオグラフィータイムラインから主要な履歴イベントを要約してください。" }
                    ];
                } else {
                    chips = [
                        { label: "🩺 Diagnose specimen health", prompt: "Please diagnose the specimen biography history and current health of this plant." },
                        { label: "📜 Review plant biography", prompt: "Give me an overview of the key events in this plant's life biography timeline." }
                    ];
                }
            } else {
                // General dashboard / simulator / alerts pages
                if (activeLocale === 'id') {
                    chips = [
                        { label: "🛠️ Cara kalibrasi GL900?", prompt: "Bagaimana cara melakukan kalibrasi dan sinkronisasi Graphtec GL900 berdasarkan SOP?" },
                        { label: "📐 Rekomendasi setting sensor", prompt: "Berapa rekomendasi rentang suhu dan kelembaban ideal untuk preparasi tanaman?" },
                        { label: "🌾 Panduan SOP elektroda", prompt: "Bagaimana SOP penempatan elektroda pada batang dan daun menurut protokol?" }
                    ];
                } else if (activeLocale === 'ja') {
                    chips = [
                        { label: "🛠️ GL900の校正手順", prompt: "SOPに基づいたGraphtec GL900の校正と時刻同期の手順を教えてください。" },
                        { label: "📐 推奨センサー設定値", prompt: "植物の順化（アクティベーション）期間における理想的な温度と湿度の設定範囲は？" },
                        { label: "🌾 電極設置のガイドライン", prompt: "プロトコルに準拠した茎と葉への電極の設置手順は？" }
                    ];
                } else {
                    chips = [
                        { label: "🛠️ How to calibrate GL900?", prompt: "How do I perform calibration and time synchronization for Graphtec GL900 based on the SOP?" },
                        { label: "📐 Ideal sensor thresholds", prompt: "What are the recommended ideal temperature and humidity thresholds for plant acclimation?" },
                        { label: "🌾 Electrode placement guide", prompt: "What is the official SOP for electrode placements on stems and leaves according to BEP protocols?" }
                    ];
                }
            }

            chips.forEach(c => {
                const button = document.createElement('button');
                button.className = "inline-flex items-center px-3 py-1 rounded-full text-[10px] font-semibold bg-primary-50 dark:bg-primary-950/20 text-primary-700 dark:text-primary-400 border border-primary-200/40 dark:border-primary-900/30 hover:bg-primary-100 dark:hover:bg-primary-900/35 transition cursor-pointer";
                button.innerText = c.label;
                button.addEventListener('click', function() {
                    sendMessage(c.prompt);
                });
                chipsContainer.appendChild(button);
            });
        }

        // Initialize suggest chips
        loadSuggestionChips();

        // 3. Render Message Bubbles in feed
        function renderBubble(text, isUser = false) {
            const row = document.createElement('div');
            row.className = `flex items-start gap-3 ${isUser ? 'justify-end' : ''}`;

            const bubbleHtml = isUser 
                ? `
                <div class="bg-primary-600 text-white rounded-2xl rounded-tr-none p-3 max-w-[85%] border border-primary-500/20">
                    <p class="leading-relaxed whitespace-pre-wrap">${String(text).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;")}</p>
                </div>
                `
                : `
                <div class="w-7 h-7 rounded-full bg-primary-100 dark:bg-primary-950/50 text-primary-600 dark:text-primary-400 flex items-center justify-center flex-shrink-0 font-bold border border-primary-200/50 dark:border-primary-900/30">
                    🤖
                </div>
                <div class="bg-secondary-100 dark:bg-secondary-800/60 rounded-2xl rounded-tl-none p-3 max-w-[85%] text-secondary-700 dark:text-secondary-300 border border-secondary-200/30 dark:border-secondary-800/40 prose prose-invert overflow-hidden">
                    <div class="leading-relaxed prose-sm">${parseMarkdown(text)}</div>
                </div>
                `;

            row.innerHTML = bubbleHtml;
            messageContainer.appendChild(row);
            messageContainer.scrollTop = messageContainer.scrollHeight;
        }

        // 4. Send Message Handler
        function sendMessage(text) {
            if (text.trim() === '') return;

            renderBubble(text, true);
            input.value = '';

            // Render typewriter/loading bubble for premium latency feel
            const loadingRow = document.createElement('div');
            loadingRow.className = "flex items-start gap-3";
            loadingRow.innerHTML = `
                <div class="w-7 h-7 rounded-full bg-primary-100 dark:bg-primary-950/50 text-primary-600 dark:text-primary-400 flex items-center justify-center flex-shrink-0 font-bold border border-primary-200/50 dark:border-primary-900/30">
                    🤖
                </div>
                <div id="ai-loading" class="bg-secondary-100 dark:bg-secondary-800/60 rounded-2xl rounded-tl-none p-3 max-w-[85%] text-secondary-400 dark:text-secondary-500 flex items-center gap-1">
                    <span class="animate-bounce">●</span>
                    <span class="animate-bounce [animation-delay:0.2s]">●</span>
                    <span class="animate-bounce [animation-delay:0.4s]">●</span>
                </div>
            `;
            messageContainer.appendChild(loadingRow);
            messageContainer.scrollTop = messageContainer.scrollHeight;

            // Formulate payload variables
            const payload = {
                message: text,
                history: chatHistory
            };

            if (window.experimentId) {
                payload.experiment_id = window.experimentId;
            }
            if (window.plantId) {
                payload.plant_id = window.plantId;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Dispatch AJAX query
            fetch('/api/copilot/chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .then(data => {
                loadingRow.remove();
                renderBubble(data.message, false);

                // Cache to conversation history
                chatHistory.push({ role: 'user', text: text });
                chatHistory.push({ role: 'model', text: data.message });

                // Limit local history cache sizes to prevent token exhaustion
                if (chatHistory.length > 10) {
                    chatHistory.shift();
                    chatHistory.shift();
                }
            })
            .catch(err => {
                loadingRow.remove();
                console.error('Copilot request failed:', err);
                const errorMsg = activeLocale === 'id' 
                    ? "Maaf, koneksi ke Copilot terputus. Silakan periksa jaringan Anda."
                    : (activeLocale === 'ja' ? "申し訳ありません。コパイロットとの接続に失敗しました。接続を確認してください。" : "Sorry, connection to the Copilot was lost. Please check your network.");
                renderBubble(errorMsg, false);
            });
        }

        // 5. Form Submission Event
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const text = input.value.trim();
            sendMessage(text);
        });

        // 6. Custom Markdown Parser for vanilla JS rendering
        function parseMarkdown(text) {
            // Escape HTML strings to block XSS
            let html = text
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;");

            // Code Blocks rendering
            html = html.replace(/```([\s\S]*?)```/g, '<pre class="bg-secondary-950 dark:bg-black/40 text-secondary-100 p-3 rounded-lg text-xs font-mono my-2 overflow-x-auto whitespace-pre-wrap leading-tight"><code>$1</code></pre>');
            
            // Inline Code rendering
            html = html.replace(/`([^`]+)`/g, '<code class="bg-secondary-100 dark:bg-secondary-800 text-primary-600 dark:text-primary-400 px-1.5 py-0.5 rounded text-[10px] font-mono">$1</code>');

            // Headings
            html = html.replace(/^### (.*$)/gim, '<h4 class="text-xs font-bold text-secondary-900 dark:text-white mt-3 mb-1">$1</h4>');
            html = html.replace(/^## (.*$)/gim, '<h3 class="text-sm font-bold text-secondary-900 dark:text-white mt-4 mb-1.5 border-b border-secondary-100 dark:border-secondary-850 pb-0.5">$1</h3>');
            html = html.replace(/^# (.*$)/gim, '<h2 class="text-base font-bold text-secondary-900 dark:text-white mt-5 mb-2">$1</h2>');

            // Bold & Italic conversions
            html = html.replace(/\*\*([^*]+)\*\*/g, '<strong class="font-bold text-secondary-900 dark:text-white">$1</strong>');
            html = html.replace(/\*([^*]+)\*/g, '<em class="italic">$1</em>');

            // Scientific Tables rendering
            let lines = html.split('\n');
            let inTable = false;
            let tableHtml = '';
            
            for (let i = 0; i < lines.length; i++) {
                let line = lines[i].trim();
                if (line.startsWith('|') && line.endsWith('|')) {
                    if (!inTable) {
                        inTable = true;
                        tableHtml = '<div class="overflow-x-auto my-3"><table class="min-w-full divide-y divide-secondary-200 dark:divide-secondary-800 border border-secondary-200/60 dark:border-secondary-800 text-[10px] rounded-lg overflow-hidden">';
                        
                        let cells = line.split('|').map(c => c.trim()).filter((c, idx, arr) => idx > 0 && idx < arr.length - 1);
                        tableHtml += '<thead class="bg-secondary-50 dark:bg-secondary-850"><tr>';
                        cells.forEach(c => tableHtml += `<th class="px-2 py-1 text-left font-semibold text-secondary-500 dark:text-secondary-400 border-b border-secondary-200 dark:border-secondary-800">${c}</th>`);
                        tableHtml += '</tr></thead><tbody class="divide-y divide-secondary-150 dark:divide-secondary-800 bg-white dark:bg-secondary-900">';
                    } else if (line.includes('---') || line.includes('-:-')) {
                        continue;
                    } else {
                        let cells = line.split('|').map(c => c.trim()).filter((c, idx, arr) => idx > 0 && idx < arr.length - 1);
                        tableHtml += '<tr>';
                        cells.forEach(c => tableHtml += `<td class="px-2 py-1 text-secondary-700 dark:text-secondary-300 border-b border-secondary-100 dark:border-secondary-850">${c}</td>`);
                        tableHtml += '</tr>';
                    }
                } else {
                    if (inTable) {
                        inTable = false;
                        tableHtml += '</tbody></table></div>';
                        lines[i - 1] = tableHtml;
                    }
                }
            }
            if (inTable) {
                tableHtml += '</tbody></table></div>';
                lines[lines.length - 1] = tableHtml;
            }
            html = lines.join('\n');

            // Bullet Lists conversion
            html = html.replace(/^\s*-\s+(.*$)/gim, '<li class="ml-4 list-disc text-secondary-700 dark:text-secondary-300">$1</li>');
            html = html.replace(/^\s*\*\s+(.*$)/gim, '<li class="ml-4 list-disc text-secondary-700 dark:text-secondary-300">$1</li>');

            // Multi-newline paragraph shifts
            html = html.replace(/\n\n/g, '<br class="my-1.5">');

            return html;
        }
    });
</script>
