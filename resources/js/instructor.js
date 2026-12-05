/* =========================================================
 * Khu vực giảng viên: các component Alpine dùng trong wizard khoá học
 * ========================================================= */

const csrf = () => document.querySelector('meta[name=csrf-token]').content;

async function postJson(url, body) {
    const res = await fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf() },
        body: JSON.stringify(body),
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
        const first = data.errors ? Object.values(data.errors)[0][0] : null;
        throw new Error(first || data.message || 'Có lỗi xảy ra, vui lòng thử lại.');
    }
    return data;
}

export default function registerInstructor(Alpine) {
    /* Ảnh bìa: kéo thả / chọn file, xem trước ngay, kiểm tra loại & dung lượng phía client */
    Alpine.data('thumbnailPicker', (initial = null) => ({
        preview: initial,
        fileName: '',
        dragging: false,
        error: '',
        pick(file) {
            this.error = '';
            if (!file) return;
            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                this.error = 'Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.';
                this.$refs.input.value = '';
                return;
            }
            if (file.size > 2 * 1024 * 1024) {
                this.error = 'Ảnh vượt quá 2MB, vui lòng chọn ảnh nhỏ hơn.';
                this.$refs.input.value = '';
                return;
            }
            this.preview = URL.createObjectURL(file);
            this.fileName = file.name;
        },
        drop(e) {
            this.dragging = false;
            const file = e.dataTransfer.files[0];
            if (!file) return;
            const dt = new DataTransfer();
            dt.items.add(file);
            this.$refs.input.files = dt.files;
            this.pick(file);
        },
    }));

    /* Trình soạn thảo đơn giản (contenteditable), đồng bộ HTML vào <textarea name="..."> ẩn.
       HTML được làm sạch lại ở server (App\Support\Html) trước khi hiển thị. */
    Alpine.data('richEditor', () => ({
        chars: 0,
        init() {
            this.count();
        },
        exec(cmd) {
            this.$refs.editor.focus();
            if (cmd === 'h2' || cmd === 'h3' || cmd === 'blockquote') {
                const current = document.queryCommandValue('formatBlock').toLowerCase();
                document.execCommand('formatBlock', false, current === cmd ? 'p' : cmd);
            } else if (cmd === 'link') {
                const url = prompt('Nhập liên kết (https://...)');
                if (url && /^https?:\/\//i.test(url)) document.execCommand('createLink', false, url);
            } else {
                document.execCommand(cmd, false, null);
            }
            this.sync();
        },
        sync() {
            this.$refs.field.value = this.$refs.editor.innerHTML.trim() === '<br>' ? '' : this.$refs.editor.innerHTML;
            this.count();
        },
        count() {
            this.chars = this.$refs.editor.innerText.trim().length;
        },
    }));

    /* Builder giáo trình: kéo thả chương + bài (SortableJS), modal thêm/sửa bài, xác nhận xoá */
    Alpine.data('curriculumBuilder', (config) => ({
        lessons: config.lessons || {},
        storeUrl: config.storeUrl,
        saving: false,
        form: {},
        confirm: { url: '', title: '', message: '' },

        async init() {
            this.form = this.blank();
            if (config.reopen === 'lesson' && config.oldLesson) {
                this.form = { ...this.blank(), ...config.oldLesson, section_id: String(config.oldLesson.section_id ?? '') };
                this.$nextTick(() => this.$dispatch('open-modal', 'lesson-form'));
            }
            if (config.readonly) return;

            const Sortable = await window.loadSortable();
            const save = () => this.saveOrder();

            Sortable.create(this.$refs.sections, {
                handle: '.section-handle',
                animation: 180,
                ghostClass: 'opacity-40',
                onEnd: save,
            });
            this.$refs.sections.querySelectorAll('[data-lessons]').forEach((list) => {
                Sortable.create(list, {
                    group: 'lessons',
                    handle: '.lesson-handle',
                    filter: '.js-empty',
                    draggable: '[data-lesson-id]',
                    animation: 180,
                    ghostClass: 'opacity-40',
                    onEnd: save,
                });
            });
        },

        blank(sectionId = '') {
            return {
                id: null, section_id: String(sectionId), title: '', type: 'video', video_source: 'youtube', video_url: '',
                duration_minutes: '', content: '', transcript: '', is_preview: false, pass_score: 70, time_limit: '',
            };
        },

        openLesson(id = null, sectionId = '') {
            this.form = id ? { ...this.blank(), ...this.lessons[id], section_id: String(this.lessons[id].section_id) } : this.blank(sectionId);
            this.$dispatch('open-modal', 'lesson-form');
            this.$nextTick(() => document.getElementById('lesson-title')?.focus());
        },

        /** Bài đã có: không đổi giữa trắc nghiệm và video/tài liệu */
        typeLocked(type) {
            if (!this.form.id) return false;
            const original = this.lessons[this.form.id]?.type;
            return (original === 'quiz') !== (type === 'quiz');
        },

        confirmDelete(url, title, message) {
            this.confirm = { url, title, message };
            this.$dispatch('open-modal', 'confirm-delete');
        },

        structure() {
            return [...this.$refs.sections.querySelectorAll('[data-section-id]:not([data-lessons])')].map((section) => ({
                id: Number(section.dataset.sectionId),
                lessons: [...section.querySelectorAll('[data-lesson-id]')].map((li) => Number(li.dataset.lessonId)),
            }));
        },

        async saveOrder() {
            // Đánh lại số thứ tự chương hiển thị
            this.$refs.sections.querySelectorAll('[data-section-index]').forEach((el, i) => (el.textContent = i + 1));
            this.saving = true;
            try {
                const data = await postJson(config.reorderUrl, { sections: this.structure() });
                window.toast(data.message);
            } catch (e) {
                window.toast(e.message, 'error');
            } finally {
                this.saving = false;
            }
        },
    }));

    /* Danh sách kéo thả đơn giản (VD: câu hỏi trắc nghiệm): gửi mảng id theo thứ tự mới */
    Alpine.data('sortableList', (url, readonly = false) => ({
        async init() {
            if (readonly) return;
            const Sortable = await window.loadSortable();
            Sortable.create(this.$el, {
                handle: '.sort-handle',
                draggable: '[data-id]',
                animation: 180,
                ghostClass: 'opacity-40',
                onEnd: async () => {
                    const ids = [...this.$el.querySelectorAll('[data-id]')].map((el) => Number(el.dataset.id));
                    this.$el.querySelectorAll('[data-index]').forEach((el, i) => (el.textContent = i + 1));
                    try {
                        const data = await postJson(url, { ids });
                        window.toast(data.message);
                    } catch (e) {
                        window.toast(e.message, 'error');
                    }
                },
            });
        },
    }));

    /* Form câu hỏi trắc nghiệm: 2–6 đáp án, chọn 1 đáp án đúng */
    Alpine.data('questionForm', (initial = null) => ({
        answers: initial?.answers?.length ? initial.answers : ['', '', '', ''],
        correct: initial?.correct ?? 0,
        add() {
            if (this.answers.length < 6) this.answers.push('');
        },
        remove(i) {
            if (this.answers.length <= 2) return;
            this.answers.splice(i, 1);
            if (this.correct === i) this.correct = 0;
            else if (this.correct > i) this.correct--;
        },
    }));
}
