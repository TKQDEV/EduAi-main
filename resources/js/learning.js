/* ---------------------------------------------------------
 * Learning page: video player, progress, notes and quiz.
 * Alpine.data registrations used by resources/views/learning/*.
 * --------------------------------------------------------- */

const translations = () => window.__APP_TRANSLATIONS__?.learning ?? {};

const text = (key, fallback) => {
    const value = translations()[key];
    return typeof value === 'string' && value.trim() ? value : fallback;
};

const interpolate = (value, replacements = {}) => Object.entries(replacements)
    .reduce((result, [key, replacement]) => result.replaceAll(`:${key}`, String(replacement)), value);

const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content ?? '';

/** Call the learning API and surface a localized fallback when the server has no message. */
export async function api(url, method = 'POST', body = null) {
    const token = csrf();
    if (!token) throw new Error(text('session_expired', 'Your session has expired. Please reload the page and try again.'));

    const res = await fetch(url, {
        method,
        headers: {
            'X-CSRF-TOKEN': token,
            Accept: 'application/json',
            ...(body ? { 'Content-Type': 'application/json' } : {}),
        },
        body: body ? JSON.stringify(body) : null,
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
        const firstError = data.errors ? Object.values(data.errors)[0]?.[0] : null;
        throw new Error(firstError || data.message || text('generic_error', 'Something went wrong. Please try again.'));
    }
    return data;
}

/** Update progress, sidebar checkboxes and certificate modal after a completion change. */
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
     * Learning page controller.
     * config: { lessonId, type, completed, position, duration, completeUrl, positionUrl, nextUrl }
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
            this.$watch('autoNext', (value) => localStorage.setItem('autoNext', value ? '1' : '0'));
            window.addEventListener('lesson-toggled', (event) => {
                if (event.detail.lessonId === this.lessonId) this.completed = event.detail.completed;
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
                    play: text('play', 'Play'),
                    pause: text('pause', 'Pause'),
                    mute: text('mute', 'Mute'),
                    unmute: text('unmute', 'Unmute'),
                    speed: text('speed', 'Speed'),
                    normal: text('normal', 'Normal'),
                    quality: text('quality', 'Quality'),
                    settings: text('settings', 'Settings'),
                    enterFullscreen: text('enter_fullscreen', 'Enter fullscreen'),
                    exitFullscreen: text('exit_fullscreen', 'Exit fullscreen'),
                    rewind: text('rewind', 'Rewind {seektime} seconds'),
                    fastForward: text('fast_forward', 'Forward {seektime} seconds'),
                    captions: text('captions', 'Captions'),
                    pip: text('pip', 'Picture in picture'),
                },
            });

            // Resume from the last saved position, without seeking too close to the end.
            this.player.once('ready', () => {
                if (this.position > 5 && (!this.duration || this.position < this.duration - 10)) {
                    this.player.currentTime = this.position;
                    window.toast(interpolate(text('resume', 'Resume from :time'), { time: formatTime(this.position) }), 'info');
                }
            });

            // Save playback position every 10 seconds while playing.
            this.player.on('timeupdate', () => {
                const now = Date.now();
                if (this.player.playing && now - this.lastSent >= 10000) {
                    this.lastSent = now;
                    this.savePosition();
                }
            });
            this.player.on('pause', () => this.savePosition());
            window.addEventListener('pagehide', () => this.savePosition(true));

            // Completing the video still follows the existing lesson progress rules.
            this.player.on('ended', async () => {
                if (!this.completed) await this.toggleComplete(true);
                if (this.nextUrl && this.autoNext) this.startCountdown();
            });
        },

        savePosition(beacon = false) {
            if (!this.player) return;
            const position = Math.floor(this.player.currentTime || 0);
            if (beacon && navigator.sendBeacon) {
                const token = csrf();
                if (!token) return;
                const data = new FormData();
                data.append('_token', token);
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
                window.toast(value ? text('completed', 'Lesson marked as complete') : text('uncompleted', 'Lesson marked as incomplete'), value ? 'success' : 'info');
            } catch (error) {
                window.toast(error.message, 'error');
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

    /** Completion checkbox inside the curriculum sidebar. */
    Alpine.data('lessonCheck', (lessonId, url, done) => ({
        done,
        busy: false,
        init() {
            window.addEventListener('lesson-toggled', (event) => {
                if (event.detail.lessonId === lessonId) this.done = event.detail.completed;
            });
        },
        async toggle() {
            if (this.busy) return;
            this.busy = true;
            const target = !this.done;
            this.done = target;
            try {
                await setLessonCompleted(url, target);
            } catch (error) {
                this.done = !target;
                window.toast(error.message, 'error');
            } finally {
                this.busy = false;
            }
        },
    }));

    /** Timestamped lesson notes panel. */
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
            } catch (error) {
                window.toast(error.message, 'error');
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
            } catch (error) {
                window.toast(error.message, 'error');
            }
        },

        async remove(note) {
            if (!confirm(text('delete_note_confirm', 'Delete this note?'))) return;
            try {
                const { message } = await api(note.update_url, 'DELETE');
                this.notes = this.notes.filter((item) => item.id !== note.id);
                window.toast(message, 'info');
            } catch (error) {
                window.toast(error.message, 'error');
            }
        },
    }));

    /** Quiz runner: question navigation, timer and auto-submit. */
    Alpine.data('quizRunner', (config) => ({
        current: 0,
        total: config.total,
        answers: JSON.parse(sessionStorage.getItem(config.storageKey) || '{}'),
        remaining: null,
        timer: null,
        submitting: false,

        init() {
            this.$watch('answers', (value) => sessionStorage.setItem(config.storageKey, JSON.stringify(value)));
            if (config.deadline) {
                const end = new Date(config.deadline).getTime();
                const tick = () => {
                    this.remaining = Math.max(0, Math.floor((end - Date.now()) / 1000));
                    if (this.remaining === 0) {
                        clearInterval(this.timer);
                        window.toast(text('time_expired', 'Time is up! Your quiz is being submitted automatically.'), 'warning');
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
        go(index) {
            this.current = Math.min(Math.max(index, 0), this.total - 1);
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
