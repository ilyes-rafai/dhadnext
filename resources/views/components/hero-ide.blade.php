    <div dir="ltr" class="absolute left-1/2 -translate-x-1/2 {{ app()->getLocale() === 'ar' ? 'sm:translate-x-[-80vw]' : 'sm:translate-x-[-40vw]' }} sm:left-full bottom-0 translate-y-[70%] sm:translate-y-1/4 bg-neutral-50/30 dark:bg-neutral-900/40 backdrop-blur-3xl rounded-3xl shadow-2xl border border-white/10 ring-1 ring-white/5 w-80 aspect-video overflow-hidden">
        <div class="flex bg-neutral-200/30 dark:bg-neutral-800/30 backdrop-blur-2xl p-4 items-center justify-between font-mono font-bold">
            <div class="flex gap-2">
                <span class="w-2 h-2 bg-neutral-400 dark:bg-neutral-700 rounded-full"></span>
                <span class="w-2 h-2 bg-neutral-400 dark:bg-neutral-700 rounded-full"></span>
                <span class="w-2 h-2 bg-neutral-400 dark:bg-neutral-700 rounded-full"></span>
            </div>
            <div class="text-xs text-neutral-500 flex items-center">
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                <span class="font-bold">
                    app/Core/DhadEngine.php
                </span>
            </div>

        </div>

        <div class="p-6 text-neutral-500">
            <div class="relative font-mono font-bold text-sm">
                <div id="typewriter-block" class="inline leading-relaxed whitespace-pre-wrap"></div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('livewire:navigated', () => {
        // Only start if the typewriter block exists on the current page
        // Only start if the typewriter block exists on the current page
            if (document.getElementById('typewriter-block')) {
                // Reset indices to ensure it starts fresh
                charIndex = 0;
                snippetIndex = 0;
                isErasing = false;

                typeEffect();
            }
    });

    const snippets = [
        {
            name: 'harden',
            code: `<span class="text-neutral-800 dark:text-neutral-200">public function</span> <span class="text-red-600">harden</span>() {\n    <span class="text-red-600">Architecture</span><span class="text-red-500">::</span>secure<span class="text-red-600">(</span><span class="text-red-400">Environment::PROD</span><span class="text-red-600">)</span>;\n}`
        },
        {
            name: 'discover',
            code: `<span class="text-neutral-800 dark:text-neutral-200">public function</span> <span class="text-red-600">discover</span>() {\n    <span class="text-red-600">Exploit</span><span class="text-red-500">::</span>analyze<span class="text-red-600">(</span><span class="text-red-400">$entry_point</span><span class="text-red-600">)</span>-><span class="text-red-400">log</span>();\n}`
        },
        {
            name: 'shield',
            code: `<span class="text-neutral-800 dark:text-neutral-200">public function</span> <span class="text-red-600">shield</span>() {\n    <span class="text-red-600">Firewall</span><span class="text-red-500">::</span>intercept<span class="text-red-600">(</span><span class="text-red-400">Traffic::ALL</span><span class="text-red-600">)</span>-><span class="text-red-400">verify</span>();\n}`
        },
        {
            name: 'sync',
            code: `<span class="text-neutral-800 dark:text-neutral-200">public function</span> <span class="text-red-600">sync</span>() {\n    <span class="text-red-600">Dhad</span><span class="text-red-500">::</span>intelligence<span class="text-red-600">(</span><span class="text-red-400">$knowledge</span>, <span class="text-red-400">$world</span><span class="text-red-600">)</span>;\n}`
        }
    ];

    let snippetIndex = 0;
    let charIndex = 0;
    let isErasing = false;
    const typingSpeed = 200;
    const erasingSpeed = 50;
    const pauseTime = 1000;

    function typeEffect() {
        const container = document.getElementById('typewriter-block');
        const currentFullCode = snippets[snippetIndex].code;

        // The Cursor HTML string
        const cursorHTML = `<span class="inline-block w-1.5 h-5 bg-red-600 translate-y-1 ml-0.5 animate-pulse"></span>`;

        const tempDiv = document.createElement('div');
        tempDiv.innerHTML = currentFullCode;
        const plainText = tempDiv.textContent || tempDiv.innerText;

        if (!isErasing) {
            // Inject the HTML + the Cursor
            container.innerHTML = injectHTML(currentFullCode, charIndex) + cursorHTML;
            charIndex++;

            if (charIndex > plainText.length) {
                isErasing = true;
                setTimeout(typeEffect, pauseTime);
                return;
            }
        } else {
            container.innerHTML = injectHTML(currentFullCode, charIndex) + cursorHTML;
            charIndex--;

            if (charIndex < 0) {
                isErasing = false;
                snippetIndex = (snippetIndex + 1) % snippets.length;
            }
        }

        setTimeout(typeEffect, isErasing ? erasingSpeed : typingSpeed);
    }

    // Complex helper to inject HTML strictly by text-content index
    function injectHTML(html, length) {
        let result = '';
        let count = 0;
        let inTag = false;

        for (let i = 0; i < html.length; i++) {
            // 1. Handle HTML tags (don't count them towards length)
            if (html[i] === '<') inTag = true;

            if (count < length || inTag) {
                result += html[i];
            }

            if (html[i] === '>') inTag = false;

            // 2. Only increment count for visible characters (ignore tags and newlines)
            if (!inTag && html[i] !== '\n') {
                count++;
            }

            // 3. Stop once we reach the desired visible length
            if (count >= length && !inTag) break;
        }

        // 4. CRITICAL STEP: Convert formatting for the browser
        return result
            .replace(/\n/g, '<br>')                 // Converts \n to a visual line break
            .replace(/    /g, '&nbsp;&nbsp;&nbsp;&nbsp;'); // Converts 4 spaces to indentation
    }

    document.addEventListener('DOMContentLoaded', typeEffect);
</script>
