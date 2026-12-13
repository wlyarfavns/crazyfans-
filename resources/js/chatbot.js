const widget = document.getElementById('cf-chatbot');

if (widget) {
    const toggleBtn = document.getElementById('cf-chat-toggle');
    const closeBtn = document.getElementById('cf-chat-close');
    const panel = document.getElementById('cf-chat-panel');
    const messages = document.getElementById('cf-chat-messages');
    const form = document.getElementById('cf-chat-form');
    const input = document.getElementById('cf-chat-input');
    const chips = widget.querySelectorAll('[data-chat-chip]');
    const endpoint = widget.dataset.endpoint;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

    const storageKey = 'cf_chat_history_v1';

    const saveHistory = () => {
        try {
            sessionStorage.setItem(storageKey, messages.innerHTML);
        } catch {}
    };

    try {
        const saved = sessionStorage.getItem(storageKey);
        if (saved) {
            messages.innerHTML = saved;
        }
    } catch {}

    const appendBubble = (role, text, extra = {}) => {
        const wrap = document.createElement('div');
        wrap.className = role === 'user' ? 'flex justify-end' : 'flex justify-start';

        const bubble = document.createElement('div');
        bubble.className =
            role === 'user'
                ? 'max-w-[85%] rounded-2xl rounded-br-sm bg-[#14161C] text-white px-3.5 py-2.5 text-sm leading-relaxed'
                : 'max-w-[88%] rounded-2xl rounded-bl-sm bg-white border border-[#E5E0D8] text-[#14161C] px-3.5 py-2.5 text-sm leading-relaxed';

        if (extra.isFallback) {
            bubble.className = 'max-w-[88%] rounded-2xl rounded-bl-sm bg-white border border-[#E63946]/40 text-[#14161C] px-3.5 py-2.5 text-sm leading-relaxed';
        }

        const p = document.createElement('p');
        p.textContent = text;
        bubble.appendChild(p);

        if (extra.whatsappLink) {
            const link = document.createElement('a');
            link.href = extra.whatsappLink;
            link.target = '_blank';
            link.rel = 'noopener noreferrer';
            link.className = 'mt-2 inline-flex items-center gap-1.5 rounded-lg bg-[#E63946] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#C82835]';
            link.textContent = 'Hubungi Admin via WhatsApp';
            bubble.appendChild(link);
        }

        if (extra.badge) {
            const tag = document.createElement('div');
            tag.className = 'mt-1.5 text-[11px] font-medium text-[#66625B]';
            tag.textContent = extra.badge;
            bubble.appendChild(tag);
        }

        wrap.appendChild(bubble);
        messages.appendChild(wrap);
        messages.scrollTop = messages.scrollHeight;
        saveHistory();
    };

    const setOpen = (open) => {
        panel.classList.toggle('hidden', !open);
        toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) {
            messages.scrollTop = messages.scrollHeight;
            input.focus();
        }
    };

    toggleBtn.addEventListener('click', () => {
        setOpen(panel.classList.contains('hidden'));
    });

    closeBtn.addEventListener('click', () => setOpen(false));

    const sendMessage = async (text) => {
        const pesan = text.trim();
        if (!pesan) return;

        appendBubble('user', pesan);
        input.value = '';
        input.disabled = true;

        const typing = document.createElement('div');
        typing.className = 'flex justify-start';
        typing.innerHTML = '<div class="rounded-2xl bg-white border border-[#E5E0D8] px-3.5 py-2 text-xs text-[#66625B]">Sedang memproses...</div>';
        messages.appendChild(typing);
        messages.scrollTop = messages.scrollHeight;

        try {
            const res = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({ pesan }),
            });
            const data = await res.json();
            typing.remove();

            if (!res.ok) {
                appendBubble('bot', data.message || 'Permintaan tidak dapat diproses saat ini.', { isFallback: true });
                return;
            }

            const badge =
                data.sumber === 'database'
                    ? 'Sumber: Data Pesanan'
                    : data.sumber === 'rag'
                    ? 'Sumber: Basis Pengetahuan'
                    : 'Dialihkan ke Admin';

            appendBubble('bot', data.jawaban || 'Tidak ada respons.', {
                isFallback: Boolean(data.dialihkan_ke_admin),
                whatsappLink: data.whatsapp_link || null,
                badge,
            });
        } catch {
            typing.remove();
            appendBubble('bot', 'Koneksi terganggu. Silakan coba lagi atau hubungi admin kami.', { isFallback: true });
        } finally {
            input.disabled = false;
            input.focus();
        }
    };

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        sendMessage(input.value);
    });

    chips.forEach((chip) => {
        chip.addEventListener('click', () => {
            sendMessage(chip.dataset.chatChip);
        });
    });
}
