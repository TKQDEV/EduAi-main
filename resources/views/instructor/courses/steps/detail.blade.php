{{-- Bước 2: mô tả chi tiết (soạn thảo định dạng), “Bạn sẽ học được gì”, yêu cầu --}}
@php
    $learn = old('what_you_learn', $course->what_you_learn ?: ['', '', '']);
    $reqs = old('requirements', $course->requirements ?: ['']);
@endphp
<form method="POST" action="{{ route('instructor.courses.update', [$course, 2]) }}" class="card p-6">
    @csrf @method('PUT')

    <fieldset @disabled($readonly) class="space-y-8">
        <legend class="sr-only">Nội dung chi tiết</legend>

        @if (ai_enabled() && ! $readonly)
            @include('instructor.courses.partials.ai-course-writer')
        @endif

        <div>
            <label class="form-label" for="description-editor">Mô tả chi tiết <span class="text-danger">*</span></label>
            <div x-data="richEditor" x-on:ai-course-content.window="$refs.editor.innerHTML = $event.detail.description; sync()" class="overflow-hidden rounded-xl border @error('description') border-danger @else border-line dark:border-line-dark @enderror">
                <div class="flex flex-wrap gap-0.5 border-b border-line bg-slate-50 p-1.5 dark:border-line-dark dark:bg-slate-900/40" role="toolbar" aria-label="Định dạng văn bản">
                    @foreach ([
                        ['bold', 'B', 'In đậm', 'font-bold'], ['italic', 'I', 'In nghiêng', 'italic'], ['underline', 'U', 'Gạch chân', 'underline'],
                        ['h2', 'H2', 'Tiêu đề lớn', 'font-bold'], ['h3', 'H3', 'Tiêu đề nhỏ', 'font-semibold'],
                        ['insertUnorderedList', '•', 'Danh sách chấm', 'font-bold'], ['insertOrderedList', '1.', 'Danh sách số', 'font-semibold'],
                        ['blockquote', '❝', 'Trích dẫn', ''], ['link', '🔗', 'Chèn liên kết', ''], ['removeFormat', '⌫', 'Xoá định dạng', ''],
                    ] as [$cmd, $text, $label, $class])
                        <button type="button" x-on:click="exec('{{ $cmd }}')" title="{{ $label }}" aria-label="{{ $label }}"
                                class="min-w-9 rounded-lg px-2 py-1.5 text-sm hover:bg-white hover:shadow-sm dark:hover:bg-slate-800 {{ $class }}">{{ $text }}</button>
                    @endforeach
                </div>
                <div id="description-editor" x-ref="editor" contenteditable="{{ $readonly ? 'false' : 'true' }}" role="textbox" aria-multiline="true"
                     class="prose prose-slate max-w-none min-h-64 px-4 py-3 focus:outline-none dark:prose-invert"
                     x-on:input="sync()" x-on:blur="sync()">{!! \App\Support\Html::clean(old('description', $course->description)) !!}</div>
                <textarea name="description" x-ref="field" class="hidden">{{ old('description', $course->description) }}</textarea>
                <div class="border-t border-line px-4 py-2 text-right text-xs text-muted dark:border-line-dark"><span x-text="chars"></span> ký tự · tối thiểu 50</div>
            </div>
            @error('description')
                <p class="mt-1.5 flex items-center gap-1 text-sm text-danger"><x-icon name="exclamation-triangle" class="h-4 w-4" /> {{ $message }}</p>
            @enderror
        </div>

        @foreach ([
            ['what_you_learn', 'Bạn sẽ học được gì', $learn, 'VD: Xây dựng REST API hoàn chỉnh với Laravel', 'Ít nhất 3 mục. Hiển thị dạng danh sách có dấu ✓ trên trang khoá học.', true],
            ['requirements', 'Yêu cầu trước khi học', $reqs, 'VD: Biết HTML/CSS cơ bản', 'Kiến thức, công cụ học viên cần chuẩn bị. Có thể để trống.', false],
        ] as [$field, $label, $items, $placeholder, $hint, $required])
            <div x-data="{ items: @js(array_values($items)) }"
                 x-on:ai-course-content.window="if ($event.detail['{{ $field }}']?.length) items = [...$event.detail['{{ $field }}']]">
                <div class="flex items-center justify-between">
                    <span class="form-label">{{ $label }} @if ($required) <span class="text-danger">*</span> @endif</span>
                    <span class="text-xs text-muted"><span x-text="items.filter(i => i.trim()).length"></span> mục</span>
                </div>
                <p class="-mt-1 mb-3 text-xs text-muted">{{ $hint }}</p>
                <ul class="space-y-2">
                    <template x-for="(item, i) in items" :key="i">
                        <li class="flex items-center gap-2">
                            <x-icon :name="$required ? 'check' : 'chevron-right'" class="h-4 w-4 shrink-0 text-primary-500" />
                            <input type="text" name="{{ $field }}[]" x-model="items[i]" maxlength="200" placeholder="{{ $placeholder }}"
                                   class="form-control py-2" :aria-label="'{{ $label }} ' + (i + 1)"
                                   x-on:keydown.enter.prevent="items.splice(i + 1, 0, ''); $nextTick(() => $el.closest('ul').querySelectorAll('input')[i + 1]?.focus())">
                            <button type="button" x-on:click="items.splice(i, 1); if (!items.length) items.push('')"
                                    class="rounded-lg p-2 text-slate-400 hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-500/10" aria-label="Xoá dòng">
                                <x-icon name="trash" class="h-4 w-4" />
                            </button>
                        </li>
                    </template>
                </ul>
                <button type="button" x-on:click="items.length < 20 && items.push('')" x-show="items.length < 20"
                        class="mt-3 inline-flex items-center gap-1.5 text-sm font-semibold text-primary-600 hover:text-primary-700">
                    <x-icon name="plus" class="h-4 w-4" /> Thêm mục
                </button>
                @error($field)
                    <p class="mt-1.5 flex items-center gap-1 text-sm text-danger"><x-icon name="exclamation-triangle" class="h-4 w-4" /> {{ $message }}</p>
                @enderror
                @error($field.'.*')
                    <p class="mt-1.5 flex items-center gap-1 text-sm text-danger"><x-icon name="exclamation-triangle" class="h-4 w-4" /> {{ $message }}</p>
                @enderror
            </div>
        @endforeach
    </fieldset>

    @unless ($readonly)
        <div class="mt-8 flex flex-col-reverse gap-3 border-t border-line pt-6 dark:border-line-dark sm:flex-row sm:justify-between">
            <x-button :href="route('instructor.courses.edit', [$course, 1])" variant="ghost" icon="arrow-left">Quay lại</x-button>
            <div class="flex flex-col-reverse gap-3 sm:flex-row">
                <x-button variant="outline" name="action" value="stay">Lưu</x-button>
                <x-button icon-right="arrow-right">Lưu & tiếp tục</x-button>
            </div>
        </div>
    @endunless
</form>
