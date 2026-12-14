@extends('layouts.app')

@section('content')
<div class="flex h-[calc(100vh-8rem)] overflow-hidden bg-white dark:bg-secondary-950 border border-secondary-200 dark:border-secondary-800 rounded-xl shadow-sm">
    <!-- Left Navigation Panel (Document Selector & TOC) -->
    <aside class="w-80 bg-secondary-50 dark:bg-secondary-900/50 border-r border-secondary-200 dark:border-secondary-800 flex flex-col flex-shrink-0">
        <!-- Back Button & Document Select list -->
        <div class="p-4 border-b border-secondary-200 dark:border-secondary-800">
            <a href="{{ route('library.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-secondary-500 hover:text-primary-600 mb-4 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>{{ __('app.library.back_to_list') }}</span>
            </a>
            
            <h3 class="text-xs font-semibold text-secondary-400 dark:text-secondary-500 uppercase tracking-wider mb-2.5">{{ __('app.library.active_sop') }}</h3>
            <div class="relative">
                <select id="doc-selector" onchange="window.location.href = this.value"
                    class="w-full py-1.5 pl-3 pr-8 text-xs border border-secondary-300 dark:border-secondary-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white dark:bg-secondary-900 text-secondary-700 dark:text-secondary-200">
                    @foreach($files as $file)
                    <option value="{{ route('library.show', $file['slug']) }}" {{ $target['slug'] === $file['slug'] ? 'selected' : '' }}>
                        {{ $file['display_name'] }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Table of Contents -->
        <div class="flex-1 overflow-y-auto p-4 custom-scrollbar">
            <h3 class="text-xs font-semibold text-secondary-400 dark:text-secondary-500 uppercase tracking-wider mb-3">{{ __('app.library.toc') }}</h3>
            <nav id="toc-nav" class="space-y-1.5 text-xs text-secondary-500 dark:text-secondary-400 font-medium">
                <!-- Populated dynamically via JS -->
            </nav>
        </div>
    </aside>

    <!-- Main Content Reader Panel -->
    <main class="flex-1 overflow-y-auto bg-white dark:bg-secondary-950 p-8 md:p-12 custom-scrollbar">
        <div class="max-w-3xl mx-auto">
            <!-- Header Meta Info -->
            <div class="mb-8 pb-6 border-b border-secondary-200 dark:border-secondary-800">
                <span class="text-[10px] font-extrabold text-primary-600 dark:text-primary-400 uppercase bg-primary-50 dark:bg-primary-950/30 px-2.5 py-1 rounded-full">{{ $target['size'] }}</span>
                <h1 class="text-2xl md:text-3xl font-extrabold text-secondary-900 dark:text-white mt-3">{{ $target['display_name'] }}</h1>
                <p class="text-sm text-secondary-500 dark:text-secondary-400 mt-2">{{ $target['description'] }}</p>
            </div>

            <!-- Styled Rendered HTML -->
            <article class="prose prose-slate dark:prose-invert max-w-none 
                prose-headings:font-bold prose-headings:text-secondary-900 dark:prose-headings:text-white
                prose-h1:text-2xl prose-h2:text-xl prose-h2:mt-6 prose-h2:mb-3 prose-h2:border-b prose-h2:border-secondary-100 dark:prose-h2:border-secondary-800 prose-h2:pb-1.5
                prose-h3:text-lg prose-h3:mt-4 prose-h3:mb-2
                prose-p:text-sm prose-p:text-secondary-600 dark:prose-p:text-secondary-300 prose-p:leading-relaxed prose-p:my-3
                prose-strong:font-bold prose-strong:text-secondary-900 dark:prose-strong:text-white
                prose-ul:list-disc prose-ul:pl-5 prose-ul:my-3
                prose-ol:list-decimal prose-ol:pl-5 prose-ol:my-3
                prose-li:text-sm prose-li:text-secondary-600 dark:prose-li:text-secondary-300 prose-li:my-1
                prose-table:border-collapse prose-table:w-full prose-table:my-4 prose-table:text-xs
                prose-th:bg-secondary-50 dark:prose-th:bg-secondary-900 prose-th:p-2.5 prose-th:font-semibold prose-th:text-secondary-700 dark:prose-th:text-secondary-300 prose-th:text-left prose-th:border prose-th:border-secondary-200 dark:prose-th:border-secondary-800
                prose-td:p-2.5 prose-td:border prose-td:border-secondary-200 dark:prose-td:border-secondary-800 prose-td:text-secondary-600 dark:prose-td:text-secondary-400" 
                id="protocol-article">
                {!! $htmlContent !!}
            </article>
        </div>
    </main>
</div>

<!-- Load Mermaid.js CDN for dynamic Flowcharts -->
<script src="https://cdn.jsdelivr.net/npm/mermaid@10/dist/mermaid.min.js"></script>

<!-- Custom Styles for Scrollbars & Table margins -->
<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
    }
    .dark .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #334155;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
    
    /* Make inline backticks code elements look beautiful */
    #protocol-article code:not(pre code) {
        background-color: #f1f5f9;
        color: #0f172a;
        padding: 0.125rem 0.25rem;
        border-radius: 0.25rem;
        font-family: monospace;
        font-size: 0.85em;
    }
    .dark #protocol-article code:not(pre code) {
        background-color: #1e293b;
        color: #f1f5f9;
    }
</style>

<!-- TOC & Markdown Enhancement Scripts -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const article = document.getElementById('protocol-article');
        const tocNav = document.getElementById('toc-nav');
        
        if (!article || !tocNav) return;

        // 1. DYNAMIC TABLE OF CONTENTS
        const headings = article.querySelectorAll('h2, h3');
        headings.forEach((heading, index) => {
            const id = 'heading-' + index;
            heading.id = id;

            const link = document.createElement('a');
            link.href = '#' + id;
            link.innerText = heading.innerText;
            link.className = 'block hover:text-primary-500 dark:hover:text-primary-400 transition-colors py-0.5 ' + 
                (heading.tagName === 'H3' ? 'pl-4 text-[11px] text-secondary-400 dark:text-secondary-500' : 'text-xs text-secondary-600 dark:text-secondary-300 font-semibold');

            link.addEventListener('click', function(e) {
                e.preventDefault();
                heading.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });

            tocNav.appendChild(link);
        });

        // 2. PARSE GITHUB-STYLE ALERTS [!NOTE], [!TIP], etc.
        const blockquotes = article.querySelectorAll('blockquote');
        blockquotes.forEach(bq => {
            let html = bq.innerHTML;
            if (html.includes('[!NOTE]')) {
                bq.className = 'my-5 p-4 border-l-4 border-blue-500 bg-blue-50/50 dark:bg-blue-950/20 rounded-r-lg text-blue-900 dark:text-blue-200 text-sm';
                bq.innerHTML = html.replace('[!NOTE]', '<strong class="text-blue-700 dark:text-blue-400">Info:</strong>');
            } else if (html.includes('[!TIP]')) {
                bq.className = 'my-5 p-4 border-l-4 border-green-500 bg-green-50/50 dark:bg-green-950/20 rounded-r-lg text-green-900 dark:text-green-200 text-sm';
                bq.innerHTML = html.replace('[!TIP]', '<strong class="text-green-700 dark:text-green-400">Tip:</strong>');
            } else if (html.includes('[!IMPORTANT]')) {
                bq.className = 'my-5 p-4 border-l-4 border-indigo-500 bg-indigo-50/50 dark:bg-indigo-950/20 rounded-r-lg text-indigo-900 dark:text-indigo-200 text-sm';
                bq.innerHTML = html.replace('[!IMPORTANT]', '<strong class="text-indigo-700 dark:text-indigo-400">Penting:</strong>');
            } else if (html.includes('[!WARNING]')) {
                bq.className = 'my-5 p-4 border-l-4 border-amber-500 bg-amber-50/50 dark:bg-amber-950/20 rounded-r-lg text-amber-900 dark:text-amber-200 text-sm';
                bq.innerHTML = html.replace('[!WARNING]', '<strong class="text-amber-700 dark:text-amber-400">Peringatan:</strong>');
            } else if (html.includes('[!CAUTION]')) {
                bq.className = 'my-5 p-4 border-l-4 border-rose-500 bg-rose-50/50 dark:bg-rose-950/20 rounded-r-lg text-rose-900 dark:text-rose-200 text-sm';
                bq.innerHTML = html.replace('[!CAUTION]', '<strong class="text-rose-700 dark:text-rose-400">Penting/Awas:</strong>');
            } else {
                bq.className = 'my-4 pl-4 border-l-4 border-secondary-300 dark:border-secondary-700 italic text-secondary-500 dark:text-secondary-400 text-sm';
            }
        });

        // 3. RENDER DYNAMIC MERMAID DIAGRAMS
        const mermaidBlocks = article.querySelectorAll('pre code.language-mermaid');
        mermaidBlocks.forEach(codeBlock => {
            const pre = codeBlock.parentNode;
            const div = document.createElement('div');
            div.className = 'mermaid my-6 p-4 bg-secondary-50 dark:bg-secondary-900 rounded-xl overflow-x-auto flex justify-center border border-secondary-200 dark:border-secondary-800';
            div.innerText = codeBlock.innerText;
            pre.parentNode.replaceChild(div, pre);
        });

        // Initialize Mermaid after converting elements
        const isDark = document.documentElement.classList.contains('dark');
        mermaid.initialize({
            theme: isDark ? 'dark' : 'default',
            startOnLoad: true,
            securityLevel: 'loose'
        });
    });
</script>
@endsection
