{{-- Tạo / sửa mã giảm giá --}}
@php $editing = $coupon->exists; @endphp
<x-dashboard-layout area="admin" :title="$editing ? 'Sửa mã '.$coupon->code : 'Tạo mã giảm giá'">
    <x-slot:breadcrumb>
        <a href="{{ route('admin.coupons.index') }}" class="inline-flex items-center gap-1 text-sm text-muted hover:text-violet-600"><x-icon name="arrow-left" class="h-4 w-4" /> Mã giảm giá</a>
    </x-slot:breadcrumb>

    <form method="POST" action="{{ $editing ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}"
          x-data="{
              type: @js(old('type', $coupon->type)),
              value: @js((string) old('value', $coupon->value ?? '')),
              code: @js(old('code', $coupon->code ?? '')),
              random() { this.code = Math.random().toString(36).slice(2, 8).toUpperCase() + (new Date().getFullYear() % 100) },
          }"
          class="grid gap-6 lg:grid-cols-3">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="card space-y-5 p-6 lg:col-span-2">
            <div>
                <label for="code" class="form-label">Mã giảm giá <span class="text-danger">*</span></label>
                <div class="flex gap-2">
                    <input id="code" name="code" x-model="code" x-on:input="code = code.toUpperCase().replace(/[^A-Z0-9_-]/g, '')" required maxlength="50"
                           class="form-control font-mono uppercase @error('code') form-control-error @enderror" placeholder="VD: TET2027">
                    <x-button type="button" variant="outline" icon="arrow-path" x-on:click="random()" class="shrink-0">Tạo ngẫu nhiên</x-button>
                </div>
                @error('code') <p class="mt-1.5 text-sm text-danger">{{ $message }}</p> @enderror
                @if ($editing && $coupon->used_count) <p class="mt-1.5 text-xs text-amber-600">Mã đã được dùng {{ $coupon->used_count }} lần — đổi mã sẽ không ảnh hưởng các đơn cũ.</p> @endif
            </div>

            <x-input name="description" label="Mô tả (nội bộ)" :value="$coupon->description" maxlength="255" placeholder="VD: Khuyến mãi Tết cho học viên mới" />

            <fieldset>
                <legend class="form-label">Loại giảm giá</legend>
                <div class="grid grid-cols-2 gap-3">
                    @foreach (['percent' => ['Theo phần trăm', 'VD: giảm 20%'], 'fixed' => ['Số tiền cố định', 'VD: giảm 100.000đ']] as $key => [$label, $hint])
                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border-2 p-4" :class="type === '{{ $key }}' ? 'border-violet-500 bg-violet-50/60 dark:bg-violet-500/10' : 'border-line dark:border-line-dark'">
                            <input type="radio" name="type" value="{{ $key }}" x-model="type" class="mt-1 text-violet-600">
                            <span><span class="block font-semibold">{{ $label }}</span><span class="text-sm text-muted">{{ $hint }}</span></span>
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="value" class="form-label">Giá trị giảm <span class="text-danger">*</span></label>
                    <div class="relative">
                        <input id="value" name="value" x-model="value" inputmode="numeric" required class="form-control pr-12 @error('value') form-control-error @enderror">
                        <span class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-sm text-muted" x-text="type === 'percent' ? '%' : 'đ'"></span>
                    </div>
                    @error('value') <p class="mt-1.5 text-sm text-danger">{{ $message }}</p> @enderror
                </div>
                <div x-show="type === 'percent'">
                    <x-input name="max_discount" label="Giảm tối đa (đ)" :value="$coupon->max_discount" inputmode="numeric" placeholder="Không giới hạn" x-bind:disabled="type !== 'percent'" />
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <x-input name="min_order" label="Giá trị đơn tối thiểu (đ)" :value="$coupon->min_order" inputmode="numeric" hint="0 = áp dụng mọi đơn." />
                <x-input name="max_uses" label="Tổng số lượt dùng" type="number" min="1" :value="$coupon->max_uses" placeholder="Không giới hạn" />
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <x-input name="starts_at" type="datetime-local" label="Bắt đầu" :value="$coupon->starts_at?->format('Y-m-d\TH:i')" hint="Để trống: hiệu lực ngay." />
                <x-input name="expires_at" type="datetime-local" label="Hết hạn" :value="$coupon->expires_at?->format('Y-m-d\TH:i')" hint="Để trống: không hết hạn." />
            </div>
        </div>

        <aside class="space-y-6">
            <div class="card p-5">
                <h2 class="font-semibold">Xem trước</h2>
                <div class="mt-4 rounded-2xl bg-gradient-to-br from-violet-600 to-indigo-600 p-5 text-white">
                    <p class="text-xs uppercase tracking-wider opacity-80">Mã giảm giá</p>
                    <p class="mt-1 font-mono text-2xl font-bold" x-text="code || 'MAGIAMGIA'"></p>
                    <p class="mt-3 text-lg font-semibold" x-text="'Giảm ' + (value ? (type === 'percent' ? value + '%' : Number(String(value).replace(/\D/g, '')).toLocaleString('vi-VN') + 'đ') : '…')"></p>
                </div>
                <label class="mt-5 flex items-center gap-3 text-sm">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $coupon->is_active)) class="rounded border-line text-violet-600">
                    Kích hoạt mã
                </label>
            </div>
            <x-button icon="check" block size="lg">{{ $editing ? 'Lưu thay đổi' : 'Tạo mã giảm giá' }}</x-button>
        </aside>
    </form>
</x-dashboard-layout>
