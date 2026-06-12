import "./bootstrap";

document.addEventListener("livewire:navigated", () => {
        const codeBlocks = document.querySelectorAll("pre");

        const copyIcon = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 011.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 00-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 01-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 00-3.375-3.375h-1.5a1.125 1.125 0 01-1.125-1.125v-1.5a3.375 3.375 0 00-3.375-3.375H9.75" /></svg>`;
        const checkIcon = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>`;

        codeBlocks.forEach((block) => {
                if (block.querySelector(".copy-code-button")) return;

                const button = document.createElement("button");
                // Default state: Icon only
                button.innerHTML = `${copyIcon} <span class="hidden ml-2 text-xs font-sans">Copy</span>`;
                button.className = "copy-code-button";

                block.style.position = "relative";
                block.appendChild(button);

                button.addEventListener("click", async () => {
                        const codeElement = block.querySelector("code");
                        const textToCopy = codeElement ? codeElement.innerText : block.innerText;

                        try {
                                await navigator.clipboard.writeText(textToCopy.trim());
                                updateButton(button, copyIcon, checkIcon);
                        } catch (err) {
                                // Fallback for non-HTTPS if needed
                                fallbackCopyTextToClipboard(textToCopy, button, copyIcon, checkIcon);
                        }
                });
        });
});

function updateButton(btn, originalIcon, successIcon) {
        // Update to show Icon + "Copied!"
        btn.innerHTML = `${successIcon} <span class="ml-2 text-xs font-sans font-bold">Copied!</span>`;
        btn.classList.add("text-green-500", "border-green-500", "bg-green-500/10", "w-fit!", "px-2");

        setTimeout(() => {
                // Revert to icon only
                btn.innerHTML = `${originalIcon} <span class="hidden ml-2 text-xs font-sans">Copy</span>`;
                btn.classList.remove("text-green-500", "border-green-500", "bg-green-500/10", "w-fit!", "px-2");
        }, 2000);
}

function fallbackCopyTextToClipboard(text, btn, originalIcon, successIcon) {
        const textArea = document.createElement("textarea");
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.select();
        try {
                document.execCommand("copy");
                updateButton(btn, originalIcon, successIcon);
        } catch (err) {
                console.error("Fallback failed", err);
        }
        document.body.removeChild(textArea);
}
