{{-- Form câu hỏi trắc nghiệm (thêm / sửa). Biến: $action, $method, $question, $initial, $showErrors, $formId --}}
@php
    $e = fn ($key) => $showErrors && $errors->has($key) ? $errors->first($key) : null;
    $content = $showErrors ? old('content') : $question?->content;
    $explanation = $showErrors ? old('explanation') : $question?->explanation;
@endphp
<form method="POST" action="{{ $action }}" x-data="questionForm(@js($initial))" class="space-y-4">
    @csrf
    @if ($method !== 'POST') @method($method) @endif
    <input type="hidden" name="_form" value="question">
    @if ($question) <input type="hidden" name="_question_id" value="{{ $question->id }}"> @endif

    <div>
        <label for="content-{{ $formId }}" class="form-label">Nội dung câu hỏi <span class="text-danger">*</span></label>
        <textarea id="content-{{ $formId }}" name="content" rows="3" required maxlength="2000" class="form-control resize-y" placeholder="VD: Lệnh nào dùng để tạo migration trong Laravel?">{{ $content }}</textarea>
        @if ($e('content')) <p class="mt-1.5 text-sm text-danger">{{ $e('content') }}</p> @endif
    </div>

    <fieldset>
        <legend class="form-label">Đáp án <span class="font-normal text-muted">(chọn đáp án đúng)</span></legend>
        <ul class="space-y-2">
            <template x-for="(answer, i) in answers" :key="i">
                <li class="flex items-center gap-2">
                    <input type="radio" name="correct" :value="i" :checked="correct === i" x-on:change="correct = i"
                           class="h-5 w-5 border-line text-emerald-600 focus:ring-emerald-500" :aria-label="'Đáp án ' + String.fromCharCode(65 + i) + ' là đáp án đúng'">
                    <span class="w-5 text-sm font-semibold text-muted" x-text="String.fromCharCode(65 + i) + '.'"></span>
                    <input type="text" name="answers[]" x-model="answers[i]" maxlength="255" required class="form-control py-2"
                           :class="correct === i && 'border-emerald-400 ring-1 ring-emerald-400'" :placeholder="'Đáp án ' + String.fromCharCode(65 + i)">
                    <button type="button" x-on:click="remove(i)" x-show="answers.length > 2" class="rounded-lg p-2 text-slate-400 hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-500/10" aria-label="Xoá đáp án">
                        <x-icon name="x-mark" class="h-4 w-4" />
                    </button>
                </li>
            </template>
        </ul>
        <button type="button" x-on:click="add()" x-show="answers.length < 6" class="mt-2 inline-flex items-center gap-1.5 text-sm font-semibold text-primary-600 hover:text-primary-700">
            <x-icon name="plus" class="h-4 w-4" /> Thêm đáp án
        </button>
        @foreach (['answers', 'answers.*', 'correct'] as $key)
            @if ($e($key)) <p class="mt-1.5 text-sm text-danger">{{ $e($key) }}</p> @endif
        @endforeach
    </fieldset>

    <div>
        <label for="explanation-{{ $formId }}" class="form-label">Giải thích <span class="font-normal text-muted">(hiện sau khi nộp bài)</span></label>
        <textarea id="explanation-{{ $formId }}" name="explanation" rows="2" maxlength="2000" class="form-control resize-y">{{ $explanation }}</textarea>
    </div>

    <div class="flex justify-end gap-2">
        @if ($question)
            <x-button type="button" variant="ghost" x-on:click="editing = false">Huỷ</x-button>
            <x-button icon="check">Lưu câu hỏi</x-button>
        @else
            <x-button icon="plus" block>Thêm câu hỏi</x-button>
        @endif
    </div>
</form>
