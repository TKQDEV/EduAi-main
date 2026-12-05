{{-- Tab Ghi chú: ghi chú riêng tư gắn mốc thời gian video (AJAX). Nằm trong phạm vi learnPage. --}}
@php
    $isVideo = $lesson->type === 'video' && $lesson->video_url;
    $notesJson = $notes->map(fn ($n) => [
        'id' => $n->id,
        'timestamp' => $n->timestamp,
        'content' => $n->content,
        'created_at' => $n->created_at->diffForHumans(),
        'update_url' => route('notes.update', $n),
    ])->values();
@endphp

<div x-data="notesPanel(@js(['notes' => $notesJson, 'storeUrl' => route('notes.store', $lesson), 'isVideo' => (bool) $isVideo]))">
    {{-- Tạo ghi chú --}}
    <form @submit.prevent="add()" data-no-loading class="card p-5">
        <label for="note-content" class="form-label flex items-center gap-2">
            Ghi chú mới
            @if ($isVideo)
                <span class="rounded-md bg-primary-50 px-2 py-0.5 font-mono text-xs text-primary-700 dark:bg-primary-500/15 dark:text-primary-300"
                      x-text="formatTime(stamp)"></span>
            @endif
        </label>
        <textarea id="note-content" x-model="content" rows="3" maxlength="2000" @focus="captureTime()"
                  placeholder="{{ $isVideo ? 'Bấm vào đây, video sẽ tạm dừng và ghi chú được gắn với thời điểm hiện tại...' : 'Ghi lại ý chính của bài học...' }}"
                  class="form-control"></textarea>
        <div class="mt-3 flex items-center justify-between gap-3">
            <p class="text-xs text-muted">Ghi chú chỉ mình bạn xem được.</p>
            <x-button size="sm" icon="plus" ::disabled="!content.trim() || saving">Lưu ghi chú</x-button>
        </div>
    </form>

    {{-- Danh sách --}}
    <template x-if="notes.length === 0">
        <x-empty-state compact icon="pencil" title="Chưa có ghi chú" class="mt-4"
                       :description="$isVideo ? 'Ghi chú sẽ gắn với mốc thời gian video, bấm vào mốc để xem lại đúng đoạn đó.' : 'Ghi chú giúp bạn ôn tập nhanh hơn.'" />
    </template>

    <ul class="mt-6 space-y-3">
        <template x-for="note in notes" :key="note.id">
            <li class="card p-4">
                <div class="flex items-start gap-3">
                    @if ($isVideo)
                        <button type="button" @click="seek(note.timestamp)" title="Tua tới đoạn này"
                                class="shrink-0 rounded-lg bg-primary-600 px-2.5 py-1 font-mono text-xs font-semibold text-white hover:bg-primary-700"
                                x-text="formatTime(note.timestamp)"></button>
                    @endif
                    <div class="min-w-0 flex-1">
                        <p x-show="editingId !== note.id" class="whitespace-pre-line break-words text-sm" x-text="note.content"></p>
                        <div x-show="editingId === note.id" x-cloak>
                            <label class="sr-only" :for="`note-edit-${note.id}`">Sửa ghi chú</label>
                            <textarea :id="`note-edit-${note.id}`" x-model="editContent" rows="3" maxlength="2000" class="form-control text-sm"></textarea>
                            <div class="mt-2 flex gap-2">
                                <x-button type="button" size="sm" @click="update(note)">Lưu</x-button>
                                <x-button type="button" variant="ghost" size="sm" @click="editingId = null">Huỷ</x-button>
                            </div>
                        </div>
                        <p class="mt-1 text-xs text-muted" x-text="note.created_at"></p>
                    </div>
                    <div class="flex shrink-0 gap-1" x-show="editingId !== note.id">
                        <button type="button" @click="edit(note)" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-primary-600 dark:hover:bg-slate-800" aria-label="Sửa ghi chú">
                            <x-icon name="pencil" class="h-4 w-4" />
                        </button>
                        <button type="button" @click="remove(note)" class="rounded-lg p-1.5 text-slate-400 hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-500/10" aria-label="Xoá ghi chú">
                            <x-icon name="trash" class="h-4 w-4" />
                        </button>
                    </div>
                </div>
            </li>
        </template>
    </ul>
</div>
