{{-- Lucian UX/UI Prompt #215 · MIT License (c) 2026 Seokwoooo · Adapted for FoodHUB AI Chatbot --}}
<div id="aiChatbotRoot" class="u215-root">
    <div id="aiChatPanel" class="u215-wg" role="dialog" aria-hidden="true" aria-label="Trợ lý AI tư vấn món ăn">
        <div class="u215-wh">
            <div class="u215-wh-top">
                <div class="u215-fs" aria-hidden="true">
                    <i style="background:#FDE68A;color:#92400E">🍜</i>
                    <i style="background:#BBF7D0;color:#166534">🥗</i>
                    <i style="background:#FFFFFF;color:#f43f26">AI</i>
                </div>
                <button type="button" id="aiChatReset" class="u215-reset" title="Cuộc trò chuyện mới" aria-label="Cuộc trò chuyện mới" tabindex="-1">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>
                </button>
            </div>
            <b>Trợ lý AI FoodHUB</b>
            <small>Tư vấn món theo ngân sách, dị ứng &amp; chế độ ăn</small>
        </div>

        <div id="aiChatMessages" class="u215-ms" aria-live="polite">
            <div class="u215-b bt">
                Xin chào! Bạn muốn ăn gì hôm nay? Mình có thể gợi ý món theo <strong>thời tiết</strong>, <strong>ngân sách</strong>, <strong>dị ứng</strong> hoặc <strong>chế độ ăn</strong> 👋
            </div>
        </div>

        <div class="u215-qs" id="aiQuickChips">
            <button type="button" class="u215-qk" tabindex="-1" data-q="Gợi ý món nóng, cay, ít dầu mỡ cho ngày mưa">🌧 Ngày mưa nóng cay</button>
            <button type="button" class="u215-qk" tabindex="-1" data-q="Tìm món chay dưới 40k">🥗 Món chay &lt; 40k</button>
            <button type="button" class="u215-qk" tabindex="-1" data-q="Mình dị ứng hải sản, gợi ý món ăn trưa">🚫 Dị ứng hải sản</button>
        </div>

        <form id="aiChatForm" class="u215-ip">
            <input type="text" id="aiChatInput" placeholder="Nhập nhu cầu (VD: món nóng dưới 40k)..." aria-label="Tin nhắn" maxlength="500" tabindex="-1" required>
            <button type="submit" class="u215-send" id="aiChatSend" aria-label="Gửi" tabindex="-1">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
        </form>
    </div>

    <button type="button" id="aiChatToggle" class="u215-ln" aria-label="Mở Trợ lý AI FoodHUB" aria-expanded="false" aria-controls="aiChatPanel">
        <svg class="c" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5.5h16v10.5H10l-5 3.5V16H4z" fill="currentColor"/></svg>
        <svg class="x" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg>
    </button>
</div>

<style>
:root {
    --u215-surface: #FFFFFF;
    --u215-surface-2: #F5F3EF;
    --u215-ink: #16151B;
    --u215-ink-2: #57535F;
    --u215-ink-3: #8E8A97;
    --u215-line: rgba(22, 21, 27, .09);
    --u215-accent: #f43f26;
    --u215-grad: linear-gradient(125deg, #f43f26 0%, #ff6b4a 60%, #ff8a65 100%);
}
.u215-root {
    position: fixed;
    right: 20px;
    bottom: 20px;
    z-index: 1055;
    color: var(--u215-ink);
}
.u215-ln {
    position: relative;
    width: 56px;
    height: 56px;
    border: 0;
    border-radius: 50%;
    background: var(--u215-accent);
    color: #fff;
    display: grid;
    place-items: center;
    cursor: pointer;
    box-shadow: 0 14px 28px -8px rgba(244, 63, 38, .55);
    transition: transform .3s cubic-bezier(.3, 1.6, .5, 1);
}
.u215-ln:hover { transform: scale(1.06); }
.u215-ln:active { transform: scale(.92); }
.u215-ln svg {
    position: absolute;
    width: 24px;
    height: 24px;
    transition: transform .35s cubic-bezier(.3, 1.5, .5, 1), opacity .2s;
}
.u215-ln .x { transform: rotate(-90deg) scale(.5); opacity: 0; }
.u215-root.is-open .u215-ln .c { transform: rotate(90deg) scale(.5); opacity: 0; }
.u215-root.is-open .u215-ln .x { transform: none; opacity: 1; }
.u215-ln:focus-visible,
.u215-root button:focus-visible { outline: 2px solid var(--u215-accent); outline-offset: 2px; }

.u215-wg {
    position: fixed;
    right: 20px;
    bottom: 88px;
    width: min(375px, calc(100vw - 24px));
    height: 510px;
    max-height: calc(100vh - 110px);
    display: flex;
    flex-direction: column;
    border-radius: 24px;
    background: var(--u215-surface);
    box-shadow: 0 0 0 1px var(--u215-line), 0 30px 55px -20px rgba(0, 0, 0, .35);
    overflow: hidden;
    transform-origin: calc(100% - 28px) calc(100% + 40px);
    transform: scale(.1);
    opacity: 0;
    pointer-events: none;
    transition: transform .45s cubic-bezier(.3, 1.15, .4, 1), opacity .25s;
}
.u215-root.is-open .u215-wg {
    transform: none;
    opacity: 1;
    pointer-events: auto;
}
.u215-wh {
    padding: 16px 18px 14px;
    background: var(--u215-grad);
    color: #fff;
}
.u215-wh-top { display: flex; align-items: center; justify-content: space-between; }
.u215-reset {
    width: 30px;
    height: 30px;
    border: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, .2);
    color: #fff;
    display: grid;
    place-items: center;
    cursor: pointer;
    transition: background .2s, transform .25s;
}
.u215-reset:hover { background: rgba(255, 255, 255, .32); transform: rotate(-25deg); }
.u215-reset:active { transform: scale(.9); }
.u215-reset svg { width: 15px; height: 15px; fill: none; stroke: currentColor; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; }
.u215-tags { display: flex; flex-wrap: wrap; gap: 4px; margin-top: 8px; }
.u215-tag {
    display: inline-flex;
    align-items: center;
    padding: 2px 8px;
    border-radius: 999px;
    background: rgba(244, 63, 38, .1);
    color: #c82814;
    font-size: 11px;
    font-weight: 600;
}
.u215-fs { display: flex; }
.u215-fs i {
    width: 28px;
    height: 28px;
    margin-right: -7px;
    border-radius: 50%;
    box-shadow: 0 0 0 2px rgba(255, 255, 255, .92);
    display: grid;
    place-items: center;
    font-style: normal;
    font-size: 11px;
    font-weight: 800;
}
.u215-wh b { display: block; margin-top: 10px; font-size: 15.5px; font-weight: 800; }
.u215-wh small { display: flex; align-items: center; gap: 6px; margin-top: 2px; font-size: 11.5px; font-weight: 600; opacity: .92; }
.u215-wh small::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: #4ADE80; flex: none; }

.u215-ms {
    flex: 1;
    overflow-y: auto;
    scrollbar-width: none;
    padding: 14px 14px 6px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.u215-ms::-webkit-scrollbar { display: none; }
.u215-b {
    max-width: 84%;
    padding: 9px 13px;
    border-radius: 15px;
    font-size: 13px;
    line-height: 1.48;
    font-weight: 500;
    animation: u215-in .35s cubic-bezier(.3, 1.4, .5, 1) backwards;
}
@keyframes u215-in { from { opacity: 0; transform: translateY(8px) scale(.96); } }
.u215-b.bt { align-self: flex-start; background: var(--u215-surface-2); color: var(--u215-ink); border-bottom-left-radius: 5px; }
.u215-b.me { align-self: flex-end; background: var(--u215-accent); color: #fff; border-bottom-right-radius: 5px; }

.u215-ty {
    align-self: flex-start;
    display: flex;
    gap: 4px;
    padding: 11px 14px;
    border-radius: 15px;
    border-bottom-left-radius: 5px;
    background: var(--u215-surface-2);
}
.u215-ty i {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--u215-ink-3);
    animation: u215-dt 1s ease-in-out infinite;
}
.u215-ty i:nth-child(2) { animation-delay: .15s; }
.u215-ty i:nth-child(3) { animation-delay: .3s; }
@keyframes u215-dt { 30% { transform: translateY(-4px); opacity: .5; } }

.u215-ar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-top: 7px;
    padding: 8px 10px;
    border-radius: 11px;
    background: var(--u215-surface);
    box-shadow: inset 0 0 0 1px var(--u215-line);
    text-decoration: none;
    color: var(--u215-ink);
    transition: transform .15s ease;
}
.u215-ar:hover { transform: translateY(-1px); color: var(--u215-ink); }
.u215-ar b { display: block; font-size: 12px; font-weight: 700; }
.u215-ar small { display: block; font-size: 11px; color: var(--u215-ink-3); }
.u215-ar-price { font-size: 12px; font-weight: 800; color: var(--u215-accent); white-space: nowrap; }

.u215-qs {
    display: flex;
    flex-wrap: nowrap;
    align-items: center;
    gap: 5px;
    padding: 6px 12px 8px;
    overflow-x: auto;
    scrollbar-width: none;
}
.u215-qs::-webkit-scrollbar { display: none; }
.u215-qk {
    flex: 0 0 auto;
    white-space: nowrap;
    height: 28px;
    padding: 0 9px;
    border: 0;
    border-radius: 999px;
    background: var(--u215-surface);
    box-shadow: inset 0 0 0 1.5px color-mix(in srgb, var(--u215-accent) 45%, transparent);
    color: var(--u215-accent);
    font: inherit;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    transition: background-color .15s, color .15s;
}
.u215-qk:hover { background: var(--u215-accent); color: #fff; }

.u215-ip {
    display: flex;
    gap: 6px;
    padding: 9px 10px 11px;
    border-top: 1px solid var(--u215-line);
    background: var(--u215-surface);
}
.u215-ip input {
    flex: 1;
    min-width: 0;
    height: 36px;
    padding: 0 12px;
    border: 0;
    border-radius: 11px;
    background: var(--u215-surface-2);
    color: var(--u215-ink);
    font: inherit;
    font-size: 13px;
    font-weight: 500;
    outline: none;
}
.u215-send {
    width: 36px;
    height: 36px;
    flex: none;
    border: 0;
    border-radius: 11px;
    background: var(--u215-accent);
    color: #fff;
    display: grid;
    place-items: center;
    cursor: pointer;
    transition: transform .2s ease;
}
.u215-send:hover { transform: scale(1.05); }
.u215-send:active { transform: scale(.93); }
.u215-send svg { width: 17px; height: 17px; }

@media (prefers-reduced-motion: reduce) {
    .u215-wg, .u215-ln svg { transition: none; }
    .u215-b { animation: none; }
    .u215-ty i { animation: none; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('aiChatbotRoot');
    const toggleBtn = document.getElementById('aiChatToggle');
    const panel = document.getElementById('aiChatPanel');
    const form = document.getElementById('aiChatForm');
    const input = document.getElementById('aiChatInput');
    const sendBtn = document.getElementById('aiChatSend');
    const resetBtn = document.getElementById('aiChatReset');
    const messages = document.getElementById('aiChatMessages');
    const quickBtns = Array.from(document.querySelectorAll('#aiQuickChips .u215-qk'));
    if (!root || !toggleBtn || !panel || !form) return;

    const STORAGE_KEY = 'foodhub_ai_chat_v1';
    const WELCOME_HTML = 'Xin chào! Bạn muốn ăn gì hôm nay? Mình có thể gợi ý món theo <strong>thời tiết</strong>, <strong>ngân sách</strong>, <strong>dị ứng</strong> hoặc <strong>chế độ ăn</strong> 👋';
    const rm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    let chatHistory = [];
    let storedMessages = [];
    let busy = false;

    const escapeHtml = (str) => String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');

    const formatBotText = (text) => escapeHtml(text)
        .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
        .replace(/\n/g, '<br>');

    const setOpen = (v) => {
        root.classList.toggle('is-open', v);
        panel.setAttribute('aria-hidden', String(!v));
        toggleBtn.setAttribute('aria-expanded', String(v));
        toggleBtn.setAttribute('aria-label', v ? 'Đóng Trợ lý AI FoodHUB' : 'Mở Trợ lý AI FoodHUB');
        quickBtns.forEach(b => { b.tabIndex = v ? 0 : -1; });
        if (resetBtn) resetBtn.tabIndex = v ? 0 : -1;
        input.tabIndex = v ? 0 : -1;
        sendBtn.tabIndex = v ? 0 : -1;
        if (v) setTimeout(() => input.focus({ preventScroll: true }), rm ? 0 : 280);
    };

    toggleBtn.addEventListener('click', () => setOpen(!root.classList.contains('is-open')));
    root.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && root.classList.contains('is-open')) {
            setOpen(false);
            toggleBtn.focus();
        }
    });

    const ALLERGEN_LABELS = {
        seafood: 'Không hải sản',
        peanut: 'Không đậu phộng',
        dairy: 'Không sữa',
        egg: 'Không trứng',
        gluten: 'Không gluten',
    };
    const DIET_LABELS = {
        vegan: 'Món chay',
        halal: 'Halal',
        low_oil: 'Ít dầu mỡ',
        no_spicy: 'Không cay',
    };

    const formatConstraints = (c) => {
        if (!c || typeof c !== 'object') return [];
        const tags = [];
        if (c.max_budget) {
            const k = Math.round(Number(c.max_budget) / 1000);
            tags.push(`≤ ${k}k`);
        }
        (c.excluded_allergens || []).forEach(a => {
            if (ALLERGEN_LABELS[a]) tags.push(ALLERGEN_LABELS[a]);
        });
        (c.dietary || []).forEach(d => {
            if (DIET_LABELS[d]) tags.push(DIET_LABELS[d]);
        });
        return tags;
    };

    const saveStorage = () => {
        try {
            sessionStorage.setItem(STORAGE_KEY, JSON.stringify({
                history: chatHistory.slice(-12),
                messages: storedMessages.slice(-30),
            }));
        } catch {}
    };

    const appendMsg = (text, isUser, citations = [], constraints = null, persist = true) => {
        const div = document.createElement('div');
        div.className = 'u215-b ' + (isUser ? 'me' : 'bt');
        if (isUser) {
            div.textContent = text;
        } else {
            const body = document.createElement('div');
            body.innerHTML = formatBotText(text);
            div.appendChild(body);

            const tags = formatConstraints(constraints);
            if (tags.length > 0) {
                const tagWrap = document.createElement('div');
                tagWrap.className = 'u215-tags';
                tags.forEach(t => {
                    const sp = document.createElement('span');
                    sp.className = 'u215-tag';
                    sp.textContent = t;
                    tagWrap.appendChild(sp);
                });
                div.appendChild(tagWrap);
            }

            if (citations.length > 0) {
                citations.forEach(c => {
                    const a = document.createElement('a');
                    a.className = 'u215-ar';
                    a.href = c.shop_id
                        ? `/shop/${c.shop_id}`
                        : `/?search=${encodeURIComponent(c.shop_name || c.name)}`;
                    a.innerHTML = `
                        <div>
                            <b>${escapeHtml(c.name)}</b>
                            <small>${escapeHtml(c.shop_name || 'FoodHUB')}</small>
                        </div>
                        <span class="u215-ar-price">${Number(c.price).toLocaleString('vi-VN')}₫</span>
                    `;
                    div.appendChild(a);
                });
            }
        }
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
        if (persist) {
            storedMessages.push({ text, isUser, citations, constraints });
            saveStorage();
        }
        return div;
    };

    try {
        const saved = JSON.parse(sessionStorage.getItem(STORAGE_KEY) || 'null');
        if (saved && Array.isArray(saved.messages) && saved.messages.length > 0) {
            chatHistory = Array.isArray(saved.history) ? saved.history : [];
            storedMessages = saved.messages;
            saved.messages.forEach(m => appendMsg(m.text, m.isUser, m.citations || [], m.constraints || null, false));
        }
    } catch {}

    resetBtn?.addEventListener('click', () => {
        if (busy) return;
        chatHistory = [];
        storedMessages = [];
        try { sessionStorage.removeItem(STORAGE_KEY); } catch {}
        messages.innerHTML = `<div class="u215-b bt">${WELCOME_HTML}</div>`;
    });

    const sendMessage = async (text) => {
        if (busy) return;
        busy = true;
        appendMsg(text, true);

        const typing = document.createElement('div');
        typing.className = 'u215-ty';
        typing.innerHTML = '<i></i><i></i><i></i>';
        messages.appendChild(typing);
        messages.scrollTop = messages.scrollHeight;

        try {
            const res = await fetch("{{ route('ai.chat') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({
                    message: text,
                    top_k: 4,
                    history: chatHistory.slice(-6),
                }),
            });
            const data = await res.json();
            typing.remove();
            const replyText = data.answer || 'Không có phản hồi.';
            chatHistory.push({ role: 'user', content: text.slice(0, 500) });
            chatHistory.push({ role: 'assistant', content: replyText.slice(0, 500) });
            appendMsg(replyText, false, data.citations || [], data.constraints_detected || null);
        } catch {
            typing.remove();
            appendMsg('Không thể kết nối AI service lúc này.', false);
        } finally {
            busy = false;
        }
    };

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const text = input.value.trim();
        if (!text) return;
        input.value = '';
        sendMessage(text);
    });

    quickBtns.forEach(btn => {
        btn.addEventListener('click', () => sendMessage(btn.dataset.q));
    });
});
</script>
