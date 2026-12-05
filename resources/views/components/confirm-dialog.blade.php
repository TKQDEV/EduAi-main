{{--
    Hộp thoại xác nhận dùng chung (đặt 1 lần trong layout dashboard).
    Mở từ bất kỳ nút nào:
      $dispatch('confirm', {
          url: '...', method: 'DELETE',            // method: POST | PUT | PATCH | DELETE
          title: 'Xoá mã?', message: '...',
          confirmText: 'Xoá', variant: 'danger',   // danger | primary | success
          field: 'reason', fieldLabel: 'Lý do', placeholder: '...', required: true,   // tuỳ chọn: ô nhập lý do
          checkbox: 'confirm', checkboxLabel: 'Tôi hiểu...',                            // tuỳ chọn: ô tích bắt buộc
          extra: { role: 'instructor' },                                                // tuỳ chọn: trường ẩn gửi kèm
      })
    Nếu server trả lỗi validation, hộp thoại tự mở lại với nội dung đã nhập và thông báo lỗi.
--}}
@php
    $reopen = old('_confirm') ? json_decode(old('_confirm'), true) : null;
    $reopenValue = $reopen && ! empty($reopen['field']) ? old($reopen['field']) : null;
    $reopenError = $reopen ? $errors->first() : null;
    $dialogTitle = new \Illuminate\Support\HtmlString('<span x-text="d.title"></span>');
@endphp
<div x-data="{
        d: {},
        value: '',
        error: '',
        open(detail, value = '', error = '') {
            this.d = Object.assign({ method: 'POST', variant: 'danger', confirmText: 'Xác nhận', required: true }, detail);
            this.value = value ?? '';
            this.error = error ?? '';
            this.$dispatch('open-modal', 'confirm-dialog');
            this.$nextTick(() => this.$refs.field?.focus());
        },
     }"
     x-on:confirm.window="open($event.detail)"
     x-init="@if ($reopen) $nextTick(() => open(@js($reopen), @js($reopenValue), @js($reopenError))) @endif">
    <x-modal name="confirm-dialog" max-width="md" :title="$dialogTitle">
        <form method="POST" :action="d.url" id="confirm-dialog-form" class="space-y-4">
            @csrf
            <input type="hidden" name="_method" :value="d.method">
            <input type="hidden" name="_confirm" :value="JSON.stringify(d)">
            {{-- Dữ liệu gửi kèm cố định, VD: extra: { role: 'instructor' } --}}
            <template x-for="(v, k) in (d.extra || {})" :key="k">
                <input type="hidden" :name="k" :value="v">
            </template>
            <p class="text-sm text-muted" x-show="d.message" x-text="d.message"></p>
            <template x-if="d.field">
                <div>
                    <label class="form-label" for="confirm-field"><span x-text="d.fieldLabel || 'Lý do'"></span> <span x-show="d.required" class="text-danger">*</span></label>
                    <textarea id="confirm-field" x-ref="field" :name="d.field" x-model="value" rows="4" :required="d.required" maxlength="2000"
                              class="form-control resize-y" :placeholder="d.placeholder || ''"></textarea>
                </div>
            </template>
            <template x-if="d.checkbox">
                <label class="flex items-start gap-2.5 text-sm">
                    <input type="checkbox" :name="d.checkbox" value="1" required class="mt-0.5 rounded border-line text-rose-600">
                    <span x-text="d.checkboxLabel"></span>
                </label>
            </template>
            <p x-show="error" x-text="error" class="text-sm text-danger"></p>
        </form>
        <x-slot:footer>
            <x-button type="button" variant="secondary" x-on:click="$dispatch('close-modal', 'confirm-dialog')">Huỷ</x-button>
            <button type="submit" form="confirm-dialog-form"
                    class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-white transition disabled:opacity-60 [&.is-loading]:opacity-80"
                    :class="{ 'bg-danger hover:bg-rose-600': d.variant === 'danger', 'bg-success hover:bg-emerald-600': d.variant === 'success', 'bg-primary-600 hover:bg-primary-700': d.variant === 'primary' }"
                    x-text="d.confirmText"></button>
        </x-slot:footer>
    </x-modal>
</div>
