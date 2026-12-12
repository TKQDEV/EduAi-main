/* ---------------------------------------------------------
 * Thành phần giao diện AI (Alpine.js)
 * - aiChat: trợ lý học tập trong trang học (stream SSE, nhớ hội thoại)
 * - aiAdvisor: chatbot tư vấn khoá học ở trang chủ
 * - aiSummary: tóm tắt bài học + flashcard (tạo qua queue, tự kiểm tra trạng thái)
 * - aiQuizGenerator: modal sinh câu hỏi trắc nghiệm cho giảng viên
 * - aiCourseWriter: modal viết nội dung giới thiệu khoá học
 * API key không bao giờ nằm ở trình duyệt: mọi lệnh gọi đi qua server.
 * --------------------------------------------------------- */

// Translation strings are injected by Laravel in layouts/partials/head.blade.php.
const aiTranslations = () => window.__APP_TRANSLATIONS__?.ai ?? {};

const aiText = (key, fallback) => {
    const value = key
        .split('.')
        .reduce((current, part) => current?.[part], aiTranslations());

    return typeof value === 'string' && value.trim() ? value : fallback;
};

const csrf = () => {
    const token = document.querySelector('meta[name="csrf-token"]')?.content;

    if (!token) {
        throw new Error(aiText(
            'session_expired',
            'Your session has expired. Please reload the page and try again.'
        ));
    }

    return token;
};

const busyMessage = () => aiText(
    'busy',
    'The AI assistant is busy. Please try again in a few minutes.'
);

/** Render Markdown an toàn: marked + DOMPurify (tải động để không làm nặng các trang khác) */
let renderer = null;
async function loadMarkdown() {
    if (!renderer) {
        const [{ marked }, { default: DOMPurify }] = await Promise.all([import('marked'), import('dompurify')]);
        marked.setOptions({ breaks: true, gfm: true });
        renderer = (text) => {
            const html = DOMPurify.sanitize(marked.parse(text || ''), { USE_PROFILES: { html: true } });
            // Mở liên kết ở tab mới, an toàn
            const tpl = document.createElement('template');
            tpl.innerHTML = html;
            tpl.content.querySelectorAll('a').forEach((a) => { a.target = '_blank'; a.rel = 'noopener noreferrer'; });
            return tpl.innerHTML;
        };
    }
    return renderer;
}

async function postJson(url, body, method = 'POST') {
    const res = await fetch(url, {
        method,
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf() },
        body: body ? JSON.stringify(body) : undefined,
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
        const firstError = data.errors ? Object.values(data.errors)[0]?.[0] : null;
        throw new Error(firstError || data.message || busyMessage());
    }
    return data;
}

export default function registerAi(Alpine) {
    /* ================= Trợ lý học tập (stream) ================= */
    Alpine.data('aiChat', (config) => ({
        messages: [], // { role: 'user' | 'assistant', content, html, error? }
        input: '',
        busy: false,
        typing: false,
        conversationId: localStorage.getItem(config.storageKey) || null,
        md: null,

        async init() {
            this.md = await loadMarkdown();
            if (this.conversationId) await this.loadHistory();
        },

        async loadHistory() {
            try {
                const res = await fetch(`${config.historyUrl}?conversation_id=${encodeURIComponent(this.conversationId)}`, { headers: { Accept: 'application/json' } });
                if (!res.ok) throw new Error();
                const data = await res.json();
                this.messages = data.messages.map((m) => ({ ...m, html: this.md(m.content) }));
                this.scroll();
            } catch {
                this.reset();
            }
        },

        reset() {
            this.messages = [];
            this.conversationId = null;
            localStorage.removeItem(config.storageKey);
        },

        ask(text) {
            this.input = text;
            this.send();
        },

        async send() {
            const message = this.input.trim();
            if (message.length < 2 || this.busy) return;

            this.input = '';
            this.busy = true;
            this.typing = true;
            this.messages.push({ role: 'user', content: message, html: this.md(message) });
            const reply = { role: 'assistant', content: '', html: '', error: false };
            this.messages.push(reply);
            const index = this.messages.length - 1;
            this.scroll();

            try {
                const res = await fetch(config.url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', Accept: 'text/event-stream', 'X-CSRF-TOKEN': csrf() },
                    body: JSON.stringify({ message, conversation_id: this.conversationId }),
                });

                if (!res.ok || !res.body) {
                    const data = await res.json().catch(() => ({}));
                    throw new Error(data.errors?.message?.[0] || data.message || busyMessage());
                }

                // Đọc từng sự kiện "data: {...}\n\n" của Server-Sent Events
                const reader = res.body.getReader();
                const decoder = new TextDecoder();
                let buffer = '';
                for (; ;) {
                    const { value, done } = await reader.read();
                    if (done) break;
                    buffer += decoder.decode(value, { stream: true });
                    const parts = buffer.split('\n\n');
                    buffer = parts.pop();
                    for (const part of parts) this.handleEvent(part, index);
                }
                if (buffer.trim()) this.handleEvent(buffer, index);

                if (!this.messages[index].content) throw new Error(busyMessage());
            } catch (e) {
                this.messages[index].error = true;
                this.messages[index].content = e.message || busyMessage();
                this.messages[index].html = this.md(this.messages[index].content);
            } finally {
                this.busy = false;
                this.typing = false;
                this.scroll();
                this.$nextTick(() => this.$refs.input?.focus());
            }
        },

        handleEvent(raw, index) {
            const line = raw.trim();
            if (!line.startsWith('data:')) return;
            let event;
            try { event = JSON.parse(line.slice(5).trim()); } catch { return; }

            if (event.type === 'conversation' && event.id) {
                this.conversationId = event.id;
                localStorage.setItem(config.storageKey, event.id);
            } else if (event.type === 'delta') {
                this.typing = false;
                const msg = this.messages[index];
                msg.content += event.text;
                msg.html = this.md(msg.content);
                this.scroll();
            } else if (event.type === 'error') {
                throw new Error(event.message || busyMessage());
            }
        },

        scroll() {
            this.$nextTick(() => {
                const box = this.$refs.messages;
                if (box) box.scrollTop = box.scrollHeight;
            });
        },
    }));

    /* ================= Chatbot tư vấn khoá học ================= */
    Alpine.data('aiAdvisor', (config) => ({
        open: false,
        teaser: false,
        messages: [],
        input: '',
        busy: false,
        md: null,

        init() {
            // Bong bóng chào sau vài giây khi vào trang chủ, tối đa 1 lần mỗi phiên trình duyệt
            if (!sessionStorage.getItem('ai_advisor_teaser')) {
                setTimeout(() => { if (!this.open) this.teaser = true; }, 2500);
            }
        },

        dismissTeaser() {
            this.teaser = false;
            sessionStorage.setItem('ai_advisor_teaser', '1');
        },

        /** Mở chat từ nơi khác trên trang (sự kiện open-ai-chat), có thể kèm câu hỏi */
        async openWith(message) {
            if (!this.open) await this.toggle();
            if (typeof message === 'string' && message.trim().length >= 2) this.ask(message.trim());
        },

        async toggle() {
            this.open = !this.open;
            if (this.open) {
                this.dismissTeaser();
                this.md = this.md || await loadMarkdown();
                if (!this.messages.length) {
                    this.messages.push({ role: 'assistant', html: this.md(config.greeting) });
                }
                this.$nextTick(() => this.$refs.input?.focus());
            }
        },

        ask(text) {
            this.input = text;
            this.send();
        },

        async send() {
            const message = this.input.trim();
            if (message.length < 2 || this.busy) return;
            this.input = '';
            this.busy = true;
            this.messages.push({ role: 'user', html: this.md(message) });
            this.scroll();
            try {
                const data = await postJson(config.url, { message });
                this.messages.push({ role: 'assistant', html: this.md(data.reply) });
            } catch (e) {
                this.messages.push({ role: 'assistant', html: this.md(e.message), error: true });
            } finally {
                this.busy = false;
                this.scroll();
            }
        },

        async reset() {
            await postJson(config.resetUrl, null, 'DELETE').catch(() => { });
            this.messages = [{ role: 'assistant', html: this.md(config.greeting) }];
        },

        scroll() {
            this.$nextTick(() => {
                const box = this.$refs.messages;
                if (box) box.scrollTop = box.scrollHeight;
            });
        },
    }));

    /* ================= Tóm tắt bài học + flashcard ================= */
    Alpine.data('aiSummary', (config) => ({
        status: config.initial?.status || 'none',
        summary: config.initial?.summary || null,
        message: config.initial?.message || '',
        card: 0,
        flipped: false,
        timer: null,
        destroyed: false,

        init() {
            if (this.status === 'pending') {
                this.poll();
            }
        },

        destroy() {
            this.destroyed = true;
            this.clearPolling();
        },

        clearPolling() {
            if (this.timer !== null) {
                clearTimeout(this.timer);
                this.timer = null;
            }
        },

        fail(message) {
            this.clearPolling();
            this.status = 'failed';
            this.message = message || config.messages?.error || 'Unable to generate the summary.';
        },

        async generate() {
            if (this.destroyed || this.status === 'pending') return;

            this.clearPolling();

            this.status = 'pending';
            this.message = '';
            this.card = 0;
            this.flipped = false;

            try {
                const data = await postJson(config.generateUrl, {});

                if (this.destroyed) return;

                this.apply(data);
            } catch (error) {
                if (this.destroyed) return;

                const message = error instanceof TypeError
                    ? config.messages?.networkError
                    : error.message;

                this.fail(message || config.messages?.error);
            }
        },

        apply(data) {
            const validStatuses = [
                'none',
                'pending',
                'ready',
                'failed',
                'unavailable',
            ];

            if (
                !data ||
                !validStatuses.includes(data.status) ||
                (data.status === 'ready' && !data.summary)
            ) {
                this.fail(config.messages?.invalidResponse);
                return;
            }

            this.clearPolling();

            this.status = data.status;
            this.summary = data.summary || null;
            this.message = data.message || '';

            // Reset flashcard when a new result is loaded.
            this.card = 0;
            this.flipped = false;

            if (this.status === 'pending') {
                this.poll();
            }
        },

        poll() {
            this.clearPolling();

            if (this.destroyed || this.status !== 'pending') return;

            this.timer = setTimeout(async () => {
                this.timer = null;

                if (this.destroyed || this.status !== 'pending') return;

                try {
                    const res = await fetch(config.url, {
                        headers: {
                            Accept: 'application/json',
                        },
                    });

                    const data = await res.json().catch(() => null);

                    if (this.destroyed) return;

                    if (!res.ok) {
                        this.fail(data?.message || config.messages?.error);
                        return;
                    }

                    this.apply(data);
                } catch {
                    // Temporary network error: keep waiting and retry.
                    if (!this.destroyed && this.status === 'pending') {
                        this.poll();
                    }
                }
            }, 3000);
        },

        get cards() {
            return this.summary?.flashcards || [];
        },

        go(step) {
            if (!this.cards.length) return;

            this.flipped = false;
            this.card = (this.card + step + this.cards.length) % this.cards.length;
        },
    }));

    /* ================= Sinh câu hỏi trắc nghiệm (giảng viên) ================= */
    Alpine.data('aiQuizGenerator', (config) => ({
        open: false,
        step: 'form', // form | loading | preview
        count: 10,
        difficulty: 'medium',
        notes: '',
        questions: [],
        error: '',
        saving: false,

        show() {
            this.open = true;
            this.step = this.questions.length ? 'preview' : 'form';
            this.error = '';
        },

        async generate() {
            this.step = 'loading';
            this.error = '';
            try {
                const data = await postJson(config.generateUrl, { count: Number(this.count), difficulty: this.difficulty, notes: this.notes });
                this.questions = data.questions.map((q) => ({ ...q, include: true }));
                this.step = 'preview';
            } catch (e) {
                this.error = e.message;
                this.step = 'form';
            }
        },

        get selected() {
            return this.questions.filter((q) => q.include);
        },

        async save() {
            if (!this.selected.length || this.saving) return;
            this.saving = true;
            this.error = '';
            try {
                const payload = this.selected.map(({ question, answers, correct_index, explanation }) => ({ question, answers, correct_index, explanation }));
                const data = await postJson(config.saveUrl, { questions: payload });
                window.location = data.redirect;
            } catch (e) {
                this.error = e.message;
                this.saving = false;
            }
        },
    }));

    /* ================= Viết nội dung khoá học (giảng viên) ================= */
    Alpine.data('aiCourseWriter', (config) => ({
        open: false,
        loading: false,
        keyPoints: '',
        result: null,
        error: '',
        md: null,

        async generate() {
            this.loading = true;
            this.error = '';
            try {
                this.result = await postJson(config.url, { key_points: this.keyPoints });
            } catch (e) {
                this.error = e.message;
            } finally {
                this.loading = false;
            }
        },

        use() {
            if (!this.result) return;
            // Form ở bước 2 lắng nghe sự kiện này để điền mô tả, "Bạn sẽ học được gì" và yêu cầu
            window.dispatchEvent(new CustomEvent('ai-course-content', { detail: this.result }));
            this.open = false;
            window.toast?.(
                aiText(
                    'writer.content_applied',
                    'AI-suggested content has been inserted. Review and edit it before saving.'
                ),
                'success'
            );
        },
    }));
}
