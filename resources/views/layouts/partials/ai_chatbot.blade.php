{{-- Floating AI Chatbot Widget --}}
<div id="aiChatbotRoot" class="ai-chatbot-root">
    <button type="button" id="aiChatToggle" class="ai-chat-fab" aria-label="Mở Trợ lý AI FoodHUB">
        <i class="fas fa-robot"></i>
        <span class="d-none d-sm-inline ms-2">Trợ lý AI</span>
    </button>

    <div id="aiChatPanel" class="ai-chat-panel d-none" role="dialog" aria-label="Trợ lý AI tư vấn món ăn">
        <div class="ai-chat-header">
            <div class="d-flex align-items-center gap-2">
                <span class="ai-badge-icon"><i class="fas fa-sparkles"></i></span>
                <div>
                    <div class="fw-bold" style="font-size:0.95rem;">Trợ lý AI FoodHUB</div>
                    <div style="font-size:0.75rem;opacity:0.9;">Tư vấn món theo ngân sách, dị ứng &amp; chế độ ăn</div>
                </div>
            </div>
            <button type="button" id="aiChatClose" class="btn btn-sm text-white border-0" aria-label="Đóng">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div id="aiChatMessages" class="ai-chat-messages">
            <div class="ai-msg ai-msg-bot">
                Xin chào! Bạn muốn tìm món gì? Mình có thể gợi ý theo thời tiết, ngân sách, dị ứng hoặc chế độ ăn (chay, halal, ít dầu mỡ).
            </div>
            <div class="ai-quick-chips" id="aiQuickChips">
                <button type="button" class="ai-chip" data-q="Gợi ý món nóng, cay, ít dầu mỡ cho ngày mưa">Ngày mưa nóng cay</button>
                <button type="button" class="ai-chip" data-q="Tìm món chay dưới 40k">Món chay &lt; 40k</button>
                <button type="button" class="ai-chip" data-q="Mình dị ứng hải sản, gợi ý món ăn trưa">Dị ứng hải sản</button>
            </div>
        </div>

        <form id="aiChatForm" class="ai-chat-input-row">
            <input type="text" id="aiChatInput" class="form-control form-control-sm" placeholder="VD: Món nóng dưới 40k không hải sản..." maxlength="500" required>
            <button type="submit" class="btn btn-brand btn-sm px-3" id="aiChatSend">
                <i class="fas fa-paper-plane"></i>
            </button>
        </form>
    </div>
</div>

<style>
.ai-chatbot-root { position: fixed; bottom: 20px; right: 20px; z-index: 1050; }
.ai-chat-fab {
    background: linear-gradient(135deg, #ff5a36, #ff7e5f);
    color: #fff; border: none; border-radius: 999px;
    padding: 12px 18px; font-weight: 600; font-size: 0.92rem;
    box-shadow: 0 8px 24px rgba(255, 90, 54, 0.35);
    cursor: pointer; transition: transform 0.2s ease;
}
.ai-chat-fab:hover { transform: translateY(-2px); }
.ai-chat-panel {
    position: fixed; bottom: 76px; right: 20px;
    width: min(370px, calc(100vw - 24px)); height: 470px; max-height: calc(100vh - 100px);
    background: #fff; border-radius: 20px; overflow: hidden;
    box-shadow: 0 16px 40px rgba(15, 23, 42, 0.22);
    display: flex; flex-direction: column; border: 1px solid #f1f3f5;
}
.ai-chat-header {
    background: linear-gradient(135deg, #ff5a36, #ff7e5f);
    color: #fff; padding: 12px 16px;
    display: flex; justify-content: space-between; align-items: center;
}
.ai-badge-icon {
    width: 32px; height: 32px; border-radius: 10px;
    background: rgba(255,255,255,0.2);
    display: inline-flex; align-items: center; justify-content: center;
}
.ai-chat-messages {
    flex: 1; overflow-y: auto; padding: 14px;
    display: flex; flex-direction: column; gap: 10px; background: #f8fafc;
}
.ai-msg {
    max-width: 88%; padding: 10px 13px; border-radius: 14px;
    font-size: 0.87rem; line-height: 1.45; white-space: pre-line;
}
.ai-msg-bot { background: #fff; color: #1e293b; border: 1px solid #e2e8f0; align-self: flex-start; }
.ai-msg-user { background: #ff5a36; color: #fff; align-self: flex-end; }
.ai-quick-chips { display: flex; flex-wrap: wrap; gap: 6px; }
.ai-chip {
    background: #fff4f1; color: #ff5a36; border: 1px solid #ffd4c9;
    border-radius: 999px; padding: 4px 10px; font-size: 0.76rem; cursor: pointer;
}
.ai-chip:hover { background: #ff5a36; color: #fff; }
.ai-citation-list { display: flex; flex-direction: column; gap: 6px; margin-top: 6px; }
.ai-citation-item {
    display: block; text-decoration: none; background: #fff8f6; border: 1px solid #ffe0d6;
    border-radius: 10px; padding: 6px 10px; color: #1e293b; font-size: 0.8rem;
}
.ai-citation-item:hover { border-color: #ff5a36; }
.ai-chat-input-row {
    display: flex; gap: 8px; padding: 10px 12px; background: #fff; border-top: 1px solid #e2e8f0;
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

    toggleBtn.addEventListener('click', () => panel.classList.toggle('d-none'));
    closeBtn?.addEventListener('click', () => panel.classList.add('d-none'));

    const appendMsg = (text, isUser, citations = []) => {
        const div = document.createElement('div');
        div.className = 'ai-msg ' + (isUser ? 'ai-msg-user' : 'ai-msg-bot');
        div.textContent = text;
        if (!isUser && citations.length > 0) {
            const list = document.createElement('div');
            list.className = 'ai-citation-list';
            citations.forEach(c => {
                const a = document.createElement('a');
                a.className = 'ai-citation-item';
                a.href = `/ai/search?query=${encodeURIComponent(c.name)}`;
                a.target = '_blank';
                a.textContent = `🍽 ${c.name} — ${c.shop_name} (${Number(c.price).toLocaleString('vi-VN')}đ)`;
                list.appendChild(a);
            });
            div.appendChild(list);
        }
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
        return div;
    };

    const sendMessage = async (text) => {
        appendMsg(text, true);
        const loading = appendMsg('Đang tìm món phù hợp...', false);
        try {
            const res = await fetch("{{ route('ai.chat') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({ message: text, top_k: 4 }),
            });
            const data = await res.json();
            loading.remove();
            appendMsg(data.answer || 'Không có phản hồi.', false, data.citations || []);
        } catch {
            loading.textContent = 'Không thể kết nối AI service lúc này.';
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
