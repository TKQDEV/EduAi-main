{{--
    Tóm tắt đơn hàng (giỏ hàng + trang thanh toán). Slot: nút hành động phía dưới.
    <x-order-summary :items="$items" :original="$original" :subtotal="$subtotal" :coupon="$coupon" :discount="$discount" :total="$total">
        <x-button block>Thanh toán</x-button>
    </x-order-summary>
--}}
@props(['items', 'original' => 0, 'subtotal' => 0, 'coupon' => null, 'discount' => 0, 'total' => 0, 'couponForm' => true])

@php $saved = $original - $subtotal; @endphp

<div class="card p-6">
    <h2 class="text-lg font-semibold">Tóm tắt đơn hàng</h2>

    <dl class="mt-5 space-y-3 text-sm">
        <div class="flex justify-between">
            <dt class="text-muted">Giá gốc ({{ $items->count() }} khoá học)</dt>
            <dd class="font-medium">{{ vnd($original) }}</dd>
        </div>
        @if ($saved > 0)
            <div class="flex justify-between">
                <dt class="text-muted">Khuyến mãi khoá học</dt>
                <dd class="font-medium text-success">-{{ vnd($saved) }}</dd>
            </div>
        @endif
        @if ($coupon)
            <div class="flex items-center justify-between gap-2">
                <dt class="flex items-center gap-1.5 text-muted">
                    Mã <x-badge color="emerald" size="xs">{{ $coupon->code }}</x-badge>
                </dt>
                <dd class="font-medium text-success">-{{ vnd($discount) }}</dd>
            </div>
        @endif
    </dl>

    <div class="mt-5 flex items-end justify-between border-t border-line pt-5 dark:border-line-dark">
        <span class="font-semibold">Tổng thanh toán</span>
        <span class="text-2xl font-bold text-primary-700 dark:text-primary-300">{{ vnd($total) }}</span>
    </div>
    @if ($saved + $discount > 0)
        <p class="mt-1 text-right text-xs text-success">Bạn tiết kiệm được {{ vnd($saved + $discount) }}</p>
    @endif

    {{-- Mã giảm giá --}}
    @if ($couponForm)
        <div class="mt-6 border-t border-line pt-5 dark:border-line-dark">
            @if ($coupon)
                <div class="flex items-center justify-between gap-3 rounded-xl border border-dashed border-emerald-300 bg-emerald-50 px-4 py-3 dark:border-emerald-500/40 dark:bg-emerald-500/10">
                    <div class="flex min-w-0 items-center gap-2">
                        <x-icon name="ticket" class="h-5 w-5 shrink-0 text-success" />
                        <div class="min-w-0">
                            <p class="font-semibold text-emerald-800 dark:text-emerald-300">{{ $coupon->code }}</p>
                            <p class="truncate text-xs text-emerald-700 dark:text-emerald-400">{{ $coupon->label() }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('cart.coupon.remove') }}">
                        @csrf @method('DELETE')
                        <button class="text-sm font-medium text-rose-600 hover:underline">Gỡ mã</button>
                    </form>
                </div>
            @else
                <form method="POST" action="{{ route('cart.coupon.apply') }}" x-data="{ code: @js(old('coupon', '')) }">
                    @csrf
                    <label for="coupon" class="form-label">Mã giảm giá</label>
                    <div class="flex gap-2">
                        <div class="relative flex-1">
                            <x-icon name="tag" class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                            <input id="coupon" name="coupon" x-model="code" placeholder="Nhập mã, VD: WELCOME10" autocomplete="off"
                                   @input="code = code.toUpperCase()"
                                   class="form-control pl-10 uppercase placeholder:normal-case {{ $errors->has('coupon') ? 'form-control-error' : '' }}"
                                   aria-describedby="coupon-error">
                        </div>
                        <x-button variant="secondary" ::disabled="!code.trim()">Áp dụng</x-button>
                    </div>
                    @error('coupon')
                        <p id="coupon-error" class="mt-1.5 flex items-center gap-1 text-sm text-danger"><x-icon name="exclamation-triangle" class="h-4 w-4" /> {{ $message }}</p>
                    @enderror
                </form>
            @endif
        </div>
    @endif

    @if ($slot->isNotEmpty())
        <div class="mt-6">{{ $slot }}</div>
    @endif
</div>
