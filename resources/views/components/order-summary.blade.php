{{--
    Shared order summary for Cart and Checkout.
--}}
@props([
    'items',
    'original' => 0,
    'subtotal' => 0,
    'coupon' => null,
    'discount' => 0,
    'total' => 0,
    'couponForm' => true,
])

@php
    $saved = $original - $subtotal;
@endphp

<div class="card p-6">
    <h2 class="text-lg font-semibold">
        {{ __('order.summary.title') }}
    </h2>

    <dl class="mt-5 space-y-3 text-sm">
        <div class="flex justify-between">
            <dt class="text-muted">
                {{ __('order.summary.original_price', [
                    'count' => $items->count(),
                ]) }}
            </dt>

            <dd class="font-medium">{{ vnd($original) }}</dd>
        </div>

        @if ($saved > 0)
            <div class="flex justify-between">
                <dt class="text-muted">
                    {{ __('order.summary.course_promotion') }}
                </dt>

                <dd class="font-medium text-success">
                    -{{ vnd($saved) }}
                </dd>
            </div>
        @endif

        @if ($coupon)
            <div class="flex items-center justify-between gap-2">
                <dt class="flex items-center gap-1.5 text-muted">
                    {{ __('order.summary.coupon_code') }}
                    <x-badge color="emerald" size="xs">
                        {{ $coupon->code }}
                    </x-badge>
                </dt>

                <dd class="font-medium text-success">
                    -{{ vnd($discount) }}
                </dd>
            </div>
        @endif
    </dl>

    <div class="mt-5 flex items-end justify-between border-t border-line pt-5 dark:border-line-dark">
        <span class="font-semibold">
            {{ __('order.summary.total') }}
        </span>

        <span class="text-2xl font-bold text-primary-700 dark:text-primary-300">
            {{ vnd($total) }}
        </span>
    </div>

    @if ($saved + $discount > 0)
        <p class="mt-1 text-right text-xs text-success">
            {{ __('order.summary.saved', [
                'amount' => vnd($saved + $discount),
            ]) }}
        </p>
    @endif

    {{-- Coupon --}}
    @if ($couponForm)
        <div class="mt-6 border-t border-line pt-5 dark:border-line-dark">
            @if ($coupon)
                <div class="flex items-center justify-between gap-3 rounded-xl border border-dashed border-emerald-300 bg-emerald-50 px-4 py-3 dark:border-emerald-500/40 dark:bg-emerald-500/10">
                    <div class="flex min-w-0 items-center gap-2">
                        <x-icon name="ticket" class="h-5 w-5 shrink-0 text-success" />

                        <div class="min-w-0">
                            <p class="font-semibold text-emerald-800 dark:text-emerald-300">
                                {{ $coupon->code }}
                            </p>

                            <p class="truncate text-xs text-emerald-700 dark:text-emerald-400">
                                {{ $coupon->label() }}
                            </p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('cart.coupon.remove') }}">
                        @csrf
                        @method('DELETE')

                        <button class="text-sm font-medium text-rose-600 hover:underline">
                            {{ __('order.summary.remove_coupon') }}
                        </button>
                    </form>
                </div>
            @else
                <form
                    method="POST"
                    action="{{ route('cart.coupon.apply') }}"
                    x-data="{ code: @js(old('coupon', '')) }"
                >
                    @csrf

                    <label for="coupon" class="form-label">
                        {{ __('order.summary.coupon_label') }}
                    </label>

                    <div class="flex gap-2">
                        <div class="relative flex-1">
                            <x-icon
                                name="tag"
                                class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"
                            />

                            <input
                                id="coupon"
                                name="coupon"
                                x-model="code"
                                :placeholder="@js(__('order.summary.coupon_placeholder'))"
                                autocomplete="off"
                                @input="code = code.toUpperCase()"
                                class="form-control pl-10 uppercase placeholder:normal-case {{ $errors->has('coupon') ? 'form-control-error' : '' }}"
                                aria-describedby="coupon-error"
                            >
                        </div>

                        <x-button
                            variant="secondary"
                            ::disabled="!code.trim()"
                        >
                            {{ __('order.summary.apply_coupon') }}
                        </x-button>
                    </div>

                    @error('coupon')
                        <p
                            id="coupon-error"
                            class="mt-1.5 flex items-center gap-1 text-sm text-danger"
                        >
                            <x-icon name="exclamation-triangle" class="h-4 w-4" />
                            {{ $message }}
                        </p>
                    @enderror
                </form>
            @endif
        </div>
    @endif

    @if ($slot->isNotEmpty())
        <div class="mt-6">
            {{ $slot }}
        </div>
    @endif
</div>