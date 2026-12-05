{{-- Bước 4: giá bán, khuyến mãi và gửi duyệt --}}
@php
    $isFree = (bool) old('is_free', (int) $course->price === 0);
    $ready = collect($checklist)->every('ok');
    $statusInfo = [
        'draft' => ['Bản nháp', 'Khoá học chỉ mình bạn thấy. Hoàn thiện các điều kiện rồi gửi duyệt.'],
        'pending' => ['Chờ duyệt', 'Quản trị viên đang xem xét khoá học của bạn.'],
        'published' => ['Đã xuất bản', 'Khoá học đang hiển thị và bán trên EduVerse.'],
        'rejected' => ['Bị từ chối', 'Chỉnh sửa theo góp ý rồi gửi duyệt lại.'],
    ][$course->status];
@endphp

<div class="space-y-6">
    <form method="POST" action="{{ route('instructor.courses.update', [$course, 4]) }}" class="card p-6"
          x-data="{
              free: @js($isFree),
              price: @js((string) old('price', $course->price ?: '')),
              sale: @js((string) old('sale_price', $course->sale_price ?? '')),
              fmt(v) { const n = String(v).replace(/\D/g, ''); return n ? Number(n).toLocaleString('vi-VN') : '' },
              num(v) { return Number(String(v).replace(/\D/g, '')) || 0 },
              get discount() { const p = this.num(this.price), s = this.num(this.sale); return p && s && s < p ? Math.round((1 - s / p) * 100) : 0 },
          }">
        @csrf @method('PUT')
        <fieldset @disabled($readonly) class="space-y-6">
            <legend class="text-lg font-semibold">Giá bán</legend>

            <div class="grid gap-3 sm:grid-cols-2">
                <label class="flex cursor-pointer items-start gap-3 rounded-xl border-2 p-4 transition" :class="!free ? 'border-primary-500 bg-primary-50/50 dark:bg-primary-500/10' : 'border-line dark:border-line-dark'">
                    <input type="radio" name="is_free" value="0" :checked="!free" x-on:change="free = false" class="mt-1 text-primary-600">
                    <span><span class="font-semibold">Khoá học trả phí</span><span class="block text-sm text-muted">Học viên thanh toán qua VNPay để ghi danh.</span></span>
                </label>
                <label class="flex cursor-pointer items-start gap-3 rounded-xl border-2 p-4 transition" :class="free ? 'border-primary-500 bg-primary-50/50 dark:bg-primary-500/10' : 'border-line dark:border-line-dark'">
                    <input type="radio" name="is_free" value="1" :checked="free" x-on:change="free = true" class="mt-1 text-primary-600">
                    <span><span class="font-semibold">Miễn phí</span><span class="block text-sm text-muted">Ai cũng có thể ghi danh ngay, giúp thu hút học viên.</span></span>
                </label>
            </div>

            <div x-show="!free" x-collapse class="space-y-5">
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="price" class="form-label">Giá gốc (VNĐ) <span class="text-danger">*</span></label>
                        <div class="relative">
                            <input id="price" name="price" type="text" inputmode="numeric" x-model="price" x-on:input="price = fmt(price)" x-init="price = fmt(price)"
                                   class="form-control pr-10 @error('price') form-control-error @enderror" placeholder="VD: 599.000">
                            <span class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-sm text-muted">đ</span>
                        </div>
                        @error('price') <p class="mt-1.5 text-sm text-danger">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="sale_price" class="form-label">Giá khuyến mãi</label>
                        <div class="relative">
                            <input id="sale_price" name="sale_price" type="text" inputmode="numeric" x-model="sale" x-on:input="sale = fmt(sale)" x-init="sale = fmt(sale)"
                                   class="form-control pr-10 @error('sale_price') form-control-error @enderror" placeholder="Để trống nếu không giảm giá">
                            <span class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-sm text-muted">đ</span>
                        </div>
                        <p x-show="discount" x-cloak class="mt-1.5 text-xs font-semibold text-emerald-600">Giảm <span x-text="discount"></span>%</p>
                        @error('sale_price') <p class="mt-1.5 text-sm text-danger">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div x-show="sale" x-collapse>
                    <x-input name="sale_ends_at" type="datetime-local" label="Khuyến mãi kết thúc lúc" class="sm:w-1/2"
                             :value="$course->sale_ends_at?->format('Y-m-d\TH:i')" hint="Để trống: khuyến mãi không thời hạn. Có thời hạn sẽ hiện đồng hồ đếm ngược." />
                </div>
            </div>
        </fieldset>

        @unless ($readonly)
            <div class="mt-8 flex justify-end border-t border-line pt-6 dark:border-line-dark">
                <x-button icon="check">Lưu giá bán</x-button>
            </div>
        @endunless
    </form>

    {{-- Xuất bản --}}
    <div class="card p-6">
        <h2 class="text-lg font-semibold">Xuất bản</h2>
        <div class="mt-4 flex items-start gap-4 rounded-xl bg-slate-50 p-4 dark:bg-slate-900/40">
            <x-badge :color="$course->status_color" dot>{{ $statusInfo[0] }}</x-badge>
            <p class="text-sm text-muted">{{ $statusInfo[1] }}</p>
        </div>

        @if ($course->status === 'rejected' && $course->reject_reason)
            <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800 dark:border-rose-500/30 dark:bg-rose-500/10 dark:text-rose-200">
                <p class="font-semibold">Góp ý từ quản trị viên</p>
                <p class="mt-1 whitespace-pre-line">{{ $course->reject_reason }}</p>
            </div>
        @endif

        @if (in_array($course->status, ['draft', 'rejected'], true))
            @unless ($ready)
                <p class="mt-4 flex items-center gap-2 text-sm text-amber-700 dark:text-amber-300">
                    <x-icon name="exclamation-triangle" class="h-5 w-5" /> Hoàn thành tất cả điều kiện ở cột bên phải để gửi duyệt.
                </p>
            @endunless
            @error('submit') <p class="mt-4 text-sm text-danger">{{ $message }}</p> @enderror
            <form method="POST" action="{{ route('instructor.courses.submit', $course) }}" class="mt-5">
                @csrf
                <x-button icon="arrow-right" :disabled="! $ready" size="lg">
                    {{ $course->status === 'rejected' ? 'Gửi duyệt lại' : 'Gửi duyệt khoá học' }}
                </x-button>
            </form>
        @elseif ($course->status === 'pending')
            <form method="POST" action="{{ route('instructor.courses.withdraw', $course) }}" class="mt-5">
                @csrf
                <x-button variant="outline" icon="arrow-left">Rút yêu cầu duyệt</x-button>
            </form>
        @else
            <div class="mt-5 flex flex-wrap gap-3">
                <x-button :href="route('courses.show', $course)" variant="outline" icon="eye" target="_blank">Xem trang khoá học</x-button>
                <x-button :href="route('instructor.students', ['course' => $course->id])" variant="ghost" icon="users">Xem học viên ({{ $course->students_count }})</x-button>
            </div>
        @endif
    </div>
</div>
