{{-- Floating AI Chatbot Widget (Lucian AI Prompt Box + Uiverse Style) --}}
<div id="aiChatbotRoot" class="ai-chatbot-root">
    <button type="button" id="aiChatToggle" class="ai-chat-fab" aria-label="Mở Trợ lý AI FoodHUB">
        <span class="ai-fab-pulse"></span>
        <i class="fas fa-wand-magic-sparkles"></i>
        <span class="d-none d-sm-inline ms-2">Trợ lý AI</span>
    </button>

    <div id="aiChatPanel" class="ai-chat-panel d-none" role="dialog" aria-label="Trợ lý AI tư vấn món ăn">
        <div class="ai-chat-header">
            <div class="d-flex align-items-center gap-2">
                <div class="ai-avatar-wrap">
                    <i class="fas fa-robot"></i>
                    <span class="ai-status-dot"></span>
                </div>
                <div>
                    <div class="fw-bold d-flex align-items-center gap-2" style="font-size:0.95rem;">
                        Trợ lý AI FoodHUB
                        <span class="ai-beta-tag">RAG</span>
                    </div>
                    <div style="font-size:0.73rem;opacity:0.9;">Tư vấn món theo ngân sách, dị ứng &amp; chế độ ăn</div>
                </div>
            </div>
            <button type="button" id="aiChatClose" class="ai-close-btn" aria-label="Đóng">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div id="aiChatMessages" class="ai-chat-messages">
            <div class="ai-msg ai-msg-bot">
                <div class="ai-msg-text">Xin chào! Bạn muốn ăn gì hôm nay? Mình có thể gợi ý món theo <strong>thời tiết</strong>, <strong>ngân sách</strong>, <strong>dị ứng</strong> hoặc <strong>chế độ ăn</strong> (chay, halal, ít dầu mỡ).</div>
            </div>
        </div>

        <div class="ai-quick-bar" id="aiQuickChips">
            <button type="button" class="ai-chip" data-q="Gợi ý món nóng, cay, ít dầu mỡ cho ngày mưa">🌧 Ngày mưa nóng cay</button>
            <button type="button" class="ai-chip" data-q="Tìm món chay dưới 40k">🥗 Món chay &lt; 40k</button>
            <button type="button" class="ai-chip" data-q="Mình dị ứng hải sản, gợi ý món ăn trưa">🚫 Dị ứng hải sản</button>
        </div>

        <form id="aiChatForm" class="ai-prompt-box-wrap">
            <div class="ai-prompt-box">
                <input type="text" id="aiChatInput" class="ai-chat-input" placeholder="Nhập nhu cầu (VD: món nóng dưới 40k)..." maxlength="500" required>
                <button type="submit" class="ai-send-btn" id="aiChatSend" aria-label="Gửi">
                    <i class="fas fa-arrow-up"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<style>
.ai-chatbot-root {
    position: fixed;
    bottom: 22px;
    right: 22px;
    z-index: 1050;
}
.ai-chat-fab {
    position: relative;
    display: inline-flex;
    align-items: center;
    background: linear-gradient(135deg, var(--brand-color, #f43f26) 0%, #ff613d 100%);
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.18);
    border-radius: 999px;
    padding: 12px 20px;
    font-weight: 600;
    font-size: 0.92rem;
    box-shadow: 0 8px 24px rgba(244, 63, 38, 0.34);
    cursor: pointer;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.ai-chat-fab:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(244, 63, 38, 0.42);
}
.ai-fab-pulse {
    position: absolute;
    inset: -3px;
    border-radius: 999px;
    border: 2px solid rgba(244, 63, 38, 0.4);
    animation: aiPulse 2.4s infinite;
    pointer-events: none;
}
@keyframes aiPulse {
    0% { transform: scale(1); opacity: 0.7; }
    100% { transform: scale(1.12); opacity: 0; }
}
.ai-chat-panel {
    position: fixed;
    bottom: 82px;
    right: 22px;
    width: min(392px, calc(100vw - 24px));
    height: 515px;
    max-height: calc(100vh - 108px);
    background: var(--surface-bg, #ffffff);
    color: var(--text-strong, #0f172a);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 18px 46px rgba(15, 23, 42, 0.2);
    display: flex;
    flex-direction: column;
    border: 1px solid var(--border-crisp, #e2e8f0);
    animation: aiPanelIn 0.2s ease-out;
}
@keyframes aiPanelIn {
    from { opacity: 0; transform: translateY(10px) scale(0.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}
.ai-chat-header {
    background: linear-gradient(135deg, var(--brand-color, #f43f26) 0%, #ff613d 100%);
    color: #ffffff;
    padding: 13px 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.ai-avatar-wrap {
    position: relative;
    width: 36px;
    height: 36px;
    border-radius: 11px;
    background: rgba(255, 255, 255, 0.2);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
}
.ai-status-dot {
    position: absolute;
    bottom: -2px;
    right: -2px;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #22c55e;
    border: 2px solid var(--brand-color, #f43f26);
}
.ai-beta-tag {
    font-size: 0.64rem;
    font-weight: 700;
    background: rgba(255, 255, 255, 0.22);
    padding: 1px 7px;
    border-radius: 999px;
    letter-spacing: 0.04em;
}
.ai-close-btn {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    border: none;
    background: rgba(255, 255, 255, 0.16);
    color: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background 0.2s ease;
}
.ai-close-btn:hover { background: rgba(255, 255, 255, 0.28); }
.ai-chat-messages {
    flex: 1;
    overflow-y: auto;
    padding: 14px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    background: var(--surface-subtle, #f8fafc);
}
.ai-msg {
    max-width: 88%;
    padding: 10px 14px;
    border-radius: 16px;
    font-size: 0.86rem;
    line-height: 1.5;
    word-break: break-word;
}
.ai-msg-bot {
    background: var(--surface-bg, #ffffff);
    color: var(--text-strong, #0f172a);
    border: 1px solid var(--border-crisp, #e2e8f0);
    border-bottom-left-radius: 4px;
    align-self: flex-start;
}
.ai-msg-user {
    background: linear-gradient(135deg, var(--brand-color, #f43f26), #ff613d);
    color: #ffffff;
    border-bottom-right-radius: 4px;
    align-self: flex-end;
}
.ai-citation-list {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-top: 8px;
    padding-top: 8px;
    border-top: 1px dashed var(--border-crisp, #e2e8f0);
}
.ai-citation-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    background: var(--brand-light, #fff3f1);
    border: 1px solid rgba(244, 63, 38, 0.22);
    border-radius: 12px;
    padding: 7px 10px;
    color: var(--text-strong, #0f172a);
    font-size: 0.8rem;
    transition: border-color 0.18s ease, transform 0.18s ease;
}
.ai-citation-item:hover {
    border-color: var(--brand-color, #f43f26);
    transform: translateX(2px);
}
.ai-citation-price {
    font-weight: 700;
    color: var(--brand-color, #f43f26);
    white-space: nowrap;
}
.ai-quick-bar {
    display: flex;
    gap: 6px;
    padding: 8px 12px;
    overflow-x: auto;
    background: var(--surface-bg, #ffffff);
    border-top: 1px solid var(--border-crisp, #e2e8f0);
    scrollbar-width: none;
}
.ai-quick-bar::-webkit-scrollbar { display: none; }
.ai-chip {
    flex: 0 0 auto;
    background: var(--surface-subtle, #f8fafc);
    color: var(--text-strong, #0f172a);
    border: 1px solid var(--border-crisp, #e2e8f0);
    border-radius: 999px;
    padding: 5px 11px;
    font-size: 0.76rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.18s ease;
}
.ai-chip:hover {
    background: var(--brand-color, #f43f26);
    color: #ffffff;
    border-color: var(--brand-color, #f43f26);
}
.ai-prompt-box-wrap {
    padding: 10px 12px;
    background: var(--surface-bg, #ffffff);
    border-top: 1px solid var(--border-crisp, #e2e8f0);
}
.ai-prompt-box {
    display: flex;
    align-items: center;
    gap: 8px;
    background: var(--surface-subtle, #f8fafc);
    border: 1.5px solid var(--border-crisp, #e2e8f0);
    border-radius: 999px;
    padding: 4px 4px 4px 14px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
}
.ai-prompt-box:focus-within {
    background: var(--surface-bg, #ffffff);
    border-color: var(--brand-color, #f43f26);
    box-shadow: 0 0 0 3px rgba(244, 63, 38, 0.12);
}
.ai-chat-input {
    flex: 1;
    border: none;
    background: transparent;
    color: var(--text-strong, #0f172a);
    font-size: 0.86rem;
    outline: none;
    min-width: 0;
}
.ai-chat-input::placeholder { color: var(--text-muted, #64748b); }
.ai-send-btn {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    border: none;
    background: linear-gradient(135deg, var(--brand-color, #f43f26), #ff613d);
    color: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    flex-shrink: 0;
    transition: transform 0.18s ease;
}
.ai-send-btn:hover { transform: scale(1.06); }
.ai-typing {
    display: inline-flex;
    gap: 4px;
    padding: 4px 2px;
}
.ai-typing span {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--text-muted, #94a3b8);
    animation: aiBounce 1.2s infinite ease-in-out;
}
.ai-typing span:nth-child(2) { animation-delay: 0.2s; }
.ai-typing span:nth-child(3) { animation-delay: 0.4s; }
@keyframes aiBounce {
    0%, 80%, 100% { transform: scale(0.6); opacity: 0.4; }
    40% { transform: scale(1); opacity: 1; }
}
@media (max-width: 575.98px) {
    .ai-chatbot-root { bottom: 14px; right: 14px; }
    .ai-chat-panel {
        right: 12px;
        bottom: 72px;
        width: calc(100vw - 24px);
        height: 460px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('aiChatToggle');
    const closeBtn = document.getElementById('aiChatClose');
    const panel = document.getElementById('aiChatPanel');
    const form = document.getElementById('aiChatForm');
    const input = document.getElementById('aiChatInput');
    const messages = document.getElementById('aiChatMessages');
    if (!toggleBtn || !panel || !form) return;

    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const chatHistory = [];

    const escapeHtml = (str) => str
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');

    const formatBotText = (text) => {
        return escapeHtml(text)
            .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
            .replace(/\n/g, '<br>');
    };

    toggleBtn.addEventListener('click', () => {
        panel.classList.toggle('d-none');
        if (!panel.classList.contains('d-none')) {
            setTimeout(() => input?.focus(), 100);
        }
    });
    closeBtn?.addEventListener('click', () => panel.classList.add('d-none'));

    const appendMsg = (text, isUser, citations = [], isLoading = false) => {
        const div = document.createElement('div');
        div.className = 'ai-msg ' + (isUser ? 'ai-msg-user' : 'ai-msg-bot');

        if (isLoading) {
            div.innerHTML = '<div class="ai-typing"><span></span><span></span><span></span></div>';
        } else if (isUser) {
            div.textContent = text;
        } else {
            const body = document.createElement('div');
            body.className = 'ai-msg-text';
            body.innerHTML = formatBotText(text);
            div.appendChild(body);

            if (citations.length > 0) {
                const list = document.createElement('div');
                list.className = 'ai-citation-list';
                citations.forEach(c => {
                    const a = document.createElement('a');
                    a.className = 'ai-citation-item';
                    a.href = `/ai/search?query=${encodeURIComponent(c.name)}`;
                    a.target = '_blank';
                    a.innerHTML = `
                        <div>
                            <div class="fw-semibold">${escapeHtml(c.name)}</div>
                            <div class="text-muted" style="font-size:0.72rem;"><i class="fas fa-store me-1"></i>${escapeHtml(c.shop_name || 'FoodHUB')}</div>
                        </div>
                        <span class="ai-citation-price">${Number(c.price).toLocaleString('vi-VN')}₫</span>
                    `;
                    list.appendChild(a);
                });
                div.appendChild(list);
            }
        }

        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
        return div;
    };

    const sendMessage = async (text) => {
        appendMsg(text, true);
        const loading = appendMsg('', false, [], true);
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
            loading.remove();
            const replyText = data.answer || 'Không có phản hồi.';
            appendMsg(replyText, false, data.citations || []);
            chatHistory.push({ role: 'user', content: text.slice(0, 500) });
            chatHistory.push({ role: 'assistant', content: replyText.slice(0, 500) });
        } catch {
            loading.innerHTML = '<div class="ai-msg-text text-danger">Không thể kết nối AI service lúc này.</div>';
        }
    };

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const text = input.value.trim();
        if (!text) return;
        input.value = '';
        sendMessage(text);
    });

    document.querySelectorAll('#aiQuickChips .ai-chip').forEach(btn => {
        btn.addEventListener('click', () => sendMessage(btn.dataset.q));
    });
});
</script>
