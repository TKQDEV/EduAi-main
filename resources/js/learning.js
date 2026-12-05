/* ---------------------------------------------------------
 * Trang học: trình phát video, tiến độ, ghi chú, quiz.
 * Đăng ký các Alpine.data dùng trong resources/views/learning/*.
 * --------------------------------------------------------- */

const csrf = () => document.querySelector('meta[name=csrf-token]').content;

/** Gọi API JSON có CSRF; ném lỗi kèm thông báo tiếng Việt nếu thất bại */
export async function api(url, method = 'POST', body = null) {
    const res = await fetch(url, {
        method,
        headers: {
            'X-CSRF-TOKEN': csrf(),
            Accept: 'application/json',
            ...(body ? { 'Content-Type': 'application/json' } : {}),
        },
        body: body ? JSON.stringify(body) : null,
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
        const firstError = data.errors ? Object.values(data.errors)[0][0] : null;
        throw new Error(firstError || data.message || 'Có lỗi xảy ra, vui lòng thử lại.');
    }
    return data;
}

/** Đánh dấu hoàn thành bài học, phát sự kiện để vòng tiến độ / sidebar / modal chứng chỉ cập nhật */
export async function setLessonCompleted(url, completed) {
    const data = await api(url, 'POST', { completed });
    window.dispatchEvent(new CustomEvent('progress-updated', { detail: { progress: data.progress } }));
    window.dispatchEvent(new CustomEvent('lesson-toggled', { detail: { lessonId: data.lesson_id, completed: data.completed } }));
    if (data.certificate_url) {
        window.dispatchEvent(new CustomEvent('certificate-earned', { detail: { url: data.certificate_url } }));
    }
    return data;
}

export const formatTime = (sec) => {
    sec = Math.max(0, Math.floor(sec || 0));
    const h = Math.floor(sec / 3600);
    const m = Math.floor((sec % 3600) / 60);
    const s = String(sec % 60).padStart(2, '0');
    return h ? `${h}:${String(m).padStart(2, '0')}:${s}` : `${m}:${s}`;
};

export default function registerLearning(Alpine) {
    /**
     * Khung bài học.
     * config: { lessonId, type, completed, position, duration, completeUrl, positionUrl, nextUrl, nextTitle }
     */
    Alpine.data('learnPage', (config) => ({
        ...config,
        player: null,
        lastSent: 0,
        autoNext: localStorage.getItem('autoNext') !== '0',
        countdown: 0,
        countdownTimer: null,
        busy: false,

        async init() {
            this.$watch('autoNext', (v) => localStorage.setItem('autoNext', v ? '1' : '0'));
            window.addEventListener('lesson-toggled', (e) => {
                if (e.detail.lessonId === this.lessonId) this.completed = e.detail.completed;
            });

            if (this.type !== 'video' || !document.getElementById('player')) return;

            const Plyr = await window.loadPlyr();
            this.player = new Plyr('#player', {
                ratio: '16:9',
                keyboard: { focused: true, global: true },
                seekTime: 10,
                speed: { selected: 1, options: [0.5, 0.75, 1, 1.25, 1.5, 1.75, 2] },
                youtube: { rel: 0, modestbranding: 1, iv_load_policy: 3 },
                i18n: {
                    play: 'Phát', pause: 'Tạm dừng', mute: 'Tắt tiếng', unmute: 'Bật tiếng', speed: 'Tốc độ',
                    normal: 'Bình thường', quality: 'Chất lượng', settings: 'Cài đặt', enterFullscreen: 'Toàn màn hình',
                    exitFullscreen: 'Thoát toàn màn hình', rewind: 'Lùi {seektime} giây', fastForward: 'Tới {seektime} giây',
                    captions: 'Phụ đề', pip: 'Hình trong hình',
                },
            });

            // Tiếp tục từ vị trí đã xem lần trước
            this.player.once('ready', () => {
                if (this.position > 5 && (!this.duration || this.position < this.duration - 10)) {
                    this.player.currentTime = this.position;
                    window.toast(`Tiếp tục xem từ ${formatTime(this.position)}`, 'info');
                }
            });

            // Lưu vị trí mỗi 10 giây khi đang phát
            this.player.on('timeupdate', () => {
                const now = Date.now();
                if (this.player.playing && now - this.lastSent >= 10000) {
                    this.lastSent = now;
                    this.savePosition();
                }
            });
            this.player.on('pause', () => this.savePosition());
            window.addEventListener('pagehide', () => this.savePosition(true));

            // Xem hết video -> tự đánh dấu hoàn thành, đếm ngược sang bài tiếp
            this.player.on('ended', async () => {
                if (!this.completed) await this.toggleComplete(true);
                if (this.nextUrl && this.autoNext) this.startCountdown();
            });
        },

        savePosition(beacon = false) {
            if (!this.player) return;
            const position = Math.floor(this.player.currentTime || 0);
            if (beacon && navigator.sendBeacon) {
                const data = new FormData();
                data.append('_token', csrf());
                data.append('position', position);
                navigator.sendBeacon(this.positionUrl, data);
                return;
            }
            api(this.positionUrl, 'POST', { position }).catch(() => {});
        },

        async toggleComplete(value = !this.completed) {
            if (this.busy) return;
            this.busy = true;
            try {
                await setLessonCompleted(this.completeUrl, value);
                window.toast(value ? 'Đã đánh dấu hoàn thành bài học' : 'Đã bỏ đánh dấu hoàn thành', value ? 'success' : 'info');
            } catch (e) {
                window.toast(e.message, 'error');
            } finally {
                this.busy = false;
            }
        },

        startCountdown() {
            this.countdown = 5;
            this.countdownTimer = setInterval(() => {
                this.countdown--;
                if (this.countdown <= 0) {
                    clearInterval(this.countdownTimer);
                    window.location = this.nextUrl;
                }
            }, 1000);
        },

        cancelCountdown() {
            clearInterval(this.countdownTimer);
            this.countdown = 0;
        },

        currentTime() {
            return Math.floor(this.player?.currentTime || 0);
        },

        seek(seconds) {
            if (!this.player) return;
            this.player.currentTime = seconds;
            this.player.play();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        formatTime,
    }));

    /** Checkbox hoàn thành trong sidebar giáo trình */
    Alpine.data('lessonCheck', (lessonId, url, done) => ({
        done,
        busy: false,
        init() {
            window.addEventListener('lesson-toggled', (e) => {
                if (e.detail.lessonId === lessonId) this.done = e.detail.completed;
            });
        },
        async toggle() {
            if (this.busy) return;
            this.busy = true;
            const target = !this.done;
            this.done = target;
            try {
                await setLessonCompleted(url, target);
            } catch (e) {
                this.done = !target;
                window.toast(e.message, 'error');
            } finally {
                this.busy = false;
            }
        },
    }));

    /**
     * Ghi chú theo mốc thời gian (nằm trong learnPage để lấy thời điểm video hiện tại).
     * config: { notes, storeUrl, isVideo }
     */
    Alpine.data('notesPanel', (config) => ({
        notes: config.notes,
        content: '',
        editingId: null,
        editContent: '',
        saving: false,
        stamp: 0,

        captureTime() {
            this.stamp = config.isVideo ? this.currentTime() : 0;
            this.player?.pause();
        },

        async add() {
            if (!this.content.trim() || this.saving) return;
            this.saving = true;
            try {
                const { note, message } = await api(config.storeUrl, 'POST', { content: this.content, timestamp: this.stamp });
                this.notes.push(note);
                this.notes.sort((a, b) => a.timestamp - b.timestamp);
                this.content = '';
                window.toast(message);
            } catch (e) {
                window.toast(e.message, 'error');
            } finally {
                this.saving = false;
            }
        },

        edit(note) {
            this.editingId = note.id;
            this.editContent = note.content;
        },

        async update(note) {
            if (!this.editContent.trim()) return;
            try {
                const { note: updated, message } = await api(note.update_url, 'PATCH', { content: this.editContent });
                Object.assign(note, updated);
                this.editingId = null;
                window.toast(message);
            } catch (e) {
                window.toast(e.message, 'error');
            }
        },

        async remove(note) {
            if (!confirm('Xoá ghi chú này?')) return;
            try {
                const { message } = await api(note.update_url, 'DELETE');
                this.notes = this.notes.filter((n) => n.id !== note.id);
                window.toast(message, 'info');
            } catch (e) {
                window.toast(e.message, 'error');
            }
        },
    }));

    /**
     * Làm bài trắc nghiệm: từng câu, thanh tiến độ, đồng hồ đếm ngược, tự nộp khi hết giờ.
     * config: { total, deadline (ISO|null), storageKey }
     */
    Alpine.data('quizRunner', (config) => ({
        current: 0,
        total: config.total,
        answers: JSON.parse(sessionStorage.getItem(config.storageKey) || '{}'),
        remaining: null,
        timer: null,
        submitting: false,

        init() {
            this.$watch('answers', (v) => sessionStorage.setItem(config.storageKey, JSON.stringify(v)));
            if (config.deadline) {
                const end = new Date(config.deadline).getTime();
                const tick = () => {
                    this.remaining = Math.max(0, Math.floor((end - Date.now()) / 1000));
                    if (this.remaining === 0) {
                        clearInterval(this.timer);
                        window.toast('Hết giờ! Bài làm đang được nộp tự động.', 'warning');
                        this.submit(true);
                    }
                };
                tick();
                this.timer = setInterval(tick, 1000);
            }
        },

        get answeredCount() {
            return Object.keys(this.answers).length;
        },
        get unanswered() {
            return this.total - this.answeredCount;
        },
        get percent() {
            return Math.round((this.answeredCount / this.total) * 100);
        },
        isAnswered(questionId) {
            return this.answers[questionId] !== undefined;
        },
        choose(questionId, answerId) {
            this.answers = { ...this.answers, [questionId]: answerId };
        },
        go(i) {
            this.current = Math.min(Math.max(i, 0), this.total - 1);
        },
        submit(force = false) {
            if (this.submitting) return;
            if (!force && this.unanswered > 0) {
                this.$dispatch('open-modal', 'confirm-submit');
                return;
            }
            this.submitting = true;
            sessionStorage.removeItem(config.storageKey);
            this.$refs.form.submit();
        },
        formatTime,
    }));
}
