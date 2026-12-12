import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import AOS from 'aos';
import 'aos/dist/aos.css';
import registerLearning from './learning';
import registerInstructor from './instructor';
import registerAi from './ai';

/* ---------------------------------------------------------
 * Dark mode: lưu lựa chọn trong localStorage.
 * (Script chặn nháy màn hình nằm sẵn trong <head> của layout.)
 * --------------------------------------------------------- */
Alpine.store('theme', {
    dark: document.documentElement.classList.contains('dark'),
    toggle() {
        this.dark = !this.dark;
        document.documentElement.classList.toggle('dark', this.dark);
        localStorage.setItem('theme', this.dark ? 'dark' : 'light');
    },
});

/* ---------------------------------------------------------
 * Toast: gọi window.toast('Nội dung', 'success' | 'error' | 'info' | 'warning')
 * --------------------------------------------------------- */
Alpine.store('toasts', {
    items: [],
    push(message, type = 'success', timeout = 4000) {
        const id = Date.now() + Math.random();
        this.items.push({ id, message, type });
        setTimeout(() => this.remove(id), timeout);
    },
    remove(id) {
        this.items = this.items.filter((t) => t.id !== id);
    },
});
window.toast = (message, type = 'success') => Alpine.store('toasts').push(message, type);

/* ---------------------------------------------------------
 * x-count-up: số chạy từ 0 đến giá trị khi phần tử xuất hiện
 * Ví dụ: <span x-data x-count-up="12500"></span>
 * --------------------------------------------------------- */
Alpine.directive('count-up', (el, { expression }) => {
    const target = Number(expression) || 0;
    const format = (n) => new Intl.NumberFormat('vi-VN').format(Math.round(n));
    el.textContent = format(0);

    const observer = new IntersectionObserver((entries) => {
        if (!entries[0].isIntersecting) return;
        observer.disconnect();
        const duration = 1500;
        const start = performance.now();
        const step = (now) => {
            const p = Math.min((now - start) / duration, 1);
            el.textContent = format(target * (1 - Math.pow(1 - p, 3)));
            if (p < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    });
    observer.observe(el);
});

/* ---------------------------------------------------------
 * Nút yêu thích (thẻ khoá học, trang chi tiết):
 * <div x-data="wishlist(12, false)"> ... @click="toggle()" ... :class="wish && '...'"
 * --------------------------------------------------------- */
Alpine.data('wishlist', (courseId, initial = false, messages = {}, urls = {}) => ({
    wish: initial,
    busy: false,
    hover: false,
    async toggle() {
        if (this.busy) return;
        this.busy = true;
        try {
            const res = await fetch(urls.toggleUrl || `/wishlist/toggle/${courseId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    Accept: 'application/json',
                },
            });
            if (res.status === 401) {
                window.location = urls.loginUrl || '/login';
                return;
            }
            if (!res.ok) throw new Error();
            const data = await res.json();
            this.wish = data.wishlisted;

            const message = this.wish
                ? messages.added
                : messages.removed;

            window.toast(message);

            this.$dispatch('wishlist-updated', data);
        } catch {
            window.toast(
                messages.error || 'Unable to update wishlist. Please try again.',
                'error'
            );
        } finally {
            this.busy = false;
        }
    },
}));

/* ---------------------------------------------------------
 * Đồng hồ đếm ngược khuyến mãi: x-data="countdown('2026-12-10T23:59:59+07:00')"
 * --------------------------------------------------------- */
Alpine.data('countdown', (endIso) => ({
    d: 0, h: 0, m: 0, s: 0, done: false,
    init() {
        const end = new Date(endIso).getTime();
        const tick = () => {
            const diff = Math.max(0, end - Date.now());
            this.done = diff === 0;
            this.d = Math.floor(diff / 86400000);
            this.h = Math.floor((diff % 86400000) / 3600000);
            this.m = Math.floor((diff % 3600000) / 60000);
            this.s = Math.floor((diff % 60000) / 1000);
        };
        tick();
        const timer = setInterval(() => { tick(); if (this.done) clearInterval(timer); }, 1000);
    },
    pad: (n) => String(n).padStart(2, '0'),
}));

/* ---------------------------------------------------------
 * Thư viện nặng chỉ tải khi trang cần (giảm dung lượng JS ban đầu)
 * --------------------------------------------------------- */
window.loadChart = () => import('chart.js/auto').then((m) => m.default);
window.loadPlyr = () =>
    Promise.all([import('plyr'), import('plyr/dist/plyr.css')]).then(([m]) => m.default);
window.loadSortable = () => import('sortablejs').then((m) => m.default);
window.confetti = (opts) => import('canvas-confetti').then((m) => m.default(opts));

/* ---------------------------------------------------------
 * Nút submit hiện trạng thái đang xử lý, chặn bấm 2 lần.
 * Bỏ qua form có thuộc tính data-no-loading hoặc đã preventDefault.
 * --------------------------------------------------------- */
document.addEventListener('submit', (e) => {
    const form = e.target;
    if (e.defaultPrevented || form.hasAttribute('data-no-loading')) return;
    const btn = e.submitter || form.querySelector('button[type="submit"]');
    if (btn) {
        btn.classList.add('is-loading');
        setTimeout(() => btn.setAttribute('disabled', 'disabled'), 0);
    }
});
// Trở lại trang bằng nút Back: bỏ trạng thái loading cũ
window.addEventListener('pageshow', () => {
    document.querySelectorAll('.is-loading').forEach((b) => {
        b.classList.remove('is-loading');
        b.removeAttribute('disabled');
    });
});

Alpine.plugin(collapse);
registerLearning(Alpine);
registerInstructor(Alpine);
registerAi(Alpine);
window.Alpine = Alpine;
Alpine.start();

AOS.init({ once: true, duration: 600, easing: 'ease-out-cubic', offset: 40 });
