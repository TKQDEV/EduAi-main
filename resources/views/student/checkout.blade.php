{{-- Thanh toán (/checkout) --}}
<x-app-layout title="Thanh toán">
    <x-page-header title="Thanh toán" icon="lock-closed"
                   :breadcrumb="['Giỏ hàng' => route('cart.index'), 'Thanh toán' => null]" />

    <div class="container-app py-8 lg:py-10">
        {{-- Các bước --}}
        <ol class="mb-8 flex items-center gap-2 text-sm font-medium sm:gap-4" aria-label="Các bước thanh toán">
            @foreach (['Giỏ hàng', 'Thanh toán', 'Hoàn tất'] as $i => $step)
                <li class="flex items-center gap-2 {{ $i <= 1 ? 'text-primary-700 dark:text-primary-300' : 'text-muted' }}">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full text-xs font-bold {{ $i < 1 ? 'bg-success text-white' : ($i === 1 ? 'bg-brand-gradient text-white' : 'bg-slate-200 text-slate-600 dark:bg-slate-700 dark:text-slate-300') }}">
                        @if ($i < 1) <x-icon name="check" class="h-4 w-4" /> @else {{ $i + 1 }} @endif
                    </span>
                    <span @if ($i === 1) aria-current="step" @endif>{{ $step }}</span>
                </li>
                @unless ($loop->last) <li class="h-px w-6 bg-line sm:w-16 dark:bg-line-dark" aria-hidden="true"></li> @endunless
            @endforeach
        </ol>

        <form id="checkout-form" method="POST" action="{{ route('checkout.store') }}"></form>

        <div class="grid gap-8 lg:grid-cols-[1fr_380px]">
            <div class="space-y-6">
                {{-- Thông tin người mua --}}
                <section class="card p-6">
                    <h2 class="text-lg font-semibold">Thông tin người mua</h2>
                    <div class="mt-4 flex items-center gap-4">
                        <x-avatar :src="auth()->user()->avatar_url" :name="auth()->user()->name" size="lg" />
                        <div class="min-w-0">
                            <p class="font-semibold">{{ auth()->user()->name }}</p>
                            <p class="truncate text-sm text-muted">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                    <p class="mt-4 text-sm text-muted">Hoá đơn và hướng dẫn truy cập khoá học sẽ được gửi về email này.</p>
                </section>

                {{-- Phương thức thanh toán --}}
                <section class="card p-6">
                    <h2 class="text-lg font-semibold">Phương thức thanh toán</h2>

                    <label class="mt-4 flex cursor-pointer items-center gap-4 rounded-xl border-2 border-primary-500 bg-primary-50/60 p-4 dark:bg-primary-500/10">
                        <input type="radio" name="payment_method" value="vnpay" form="checkout-form" checked class="h-4 w-4 border-slate-300 text-primary-600 focus:ring-primary-500">
                        <span class="flex h-11 w-16 shrink-0 items-center justify-center rounded-lg bg-white text-sm font-extrabold tracking-tight ring-1 ring-line dark:ring-line-dark">
                            <span class="text-[#005BAA]">VN</span><span class="text-[#ED1C24]">PAY</span>
                        </span>
                        <span class="min-w-0">
                            <span class="block font-semibold">Ví VNPay / Thẻ ATM / Thẻ quốc tế / QR</span>
                            <span class="block text-sm text-muted">Chuyển sang cổng VNPay để hoàn tất thanh toán</span>
                        </span>
                    </label>
                    @error('payment_method') <p class="mt-2 text-sm text-danger">{{ $message }}</p> @enderror

                    @if ($isMockGateway)
                        <div class="mt-4 flex gap-3 rounded-xl bg-amber-50 p-4 text-sm text-amber-800 dark:bg-amber-500/10 dark:text-amber-300">
                            <x-icon name="information-circle" class="h-5 w-5 shrink-0" />
                            <p>Chưa cấu hình <code class="font-mono">VNPAY_TMN_CODE</code>: hệ thống dùng <strong>cổng thanh toán giả lập</strong> để demo. Không phát sinh giao dịch thật.</p>
                        </div>
                    @endif
                </section>

                {{-- Khoá học --}}
                <section class="card p-6">
                    <h2 class="text-lg font-semibold">Khoá học ({{ $items->count() }})</h2>
                    <ul class="mt-4 divide-y divide-line dark:divide-line-dark">
                        @foreach ($items as $course)
                            <li class="flex items-center gap-4 py-3">
                                <img src="{{ $course->thumbnail_url }}" alt="" class="aspect-video w-20 shrink-0 rounded-lg object-cover">
                                <div class="min-w-0 flex-1">
                                    <p class="line-clamp-1 font-medium">{{ $course->title }}</p>
                                    <p class="text-xs text-muted">{{ $course->instructor->name }}</p>
                                </div>
                                <x-price :price="$course->price" :sale="$course->is_on_sale ? $course->sale_price : null" size="sm" class="shrink-0 flex-col items-end !gap-0" />
                            </li>
                        @endforeach
                    </ul>
                </section>
            </div>

            <aside class="lg:sticky lg:top-24 lg:self-start">
                <x-order-summary :items="$items" :original="$original" :subtotal="$subtotal" :coupon="$coupon" :discount="$discount" :total="$total">
                    <label class="flex items-start gap-2 text-sm">
                        <input type="checkbox" name="terms" value="1" form="checkout-form" @checked(old('terms'))
                               class="mt-0.5 h-4 w-4 rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                        <span>Tôi đồng ý với <a href="#" class="font-medium text-primary-600 hover:underline dark:text-primary-400">điều khoản sử dụng</a> và chính sách hoàn tiền của EduVerse.</span>
                    </label>
                    @error('terms') <p class="mt-1.5 text-sm text-danger">{{ $message }}</p> @enderror
                    @error('cart') <p class="mt-1.5 text-sm text-danger">{{ $message }}</p> @enderror

                    <x-button form="checkout-form" size="lg" block icon="lock-closed" class="mt-4">
                        {{ $total > 0 ? 'Thanh toán '.vnd($total) : 'Hoàn tất đăng ký' }}
                    </x-button>
                    <p class="mt-3 text-center text-xs text-muted">Bạn sẽ được chuyển sang cổng thanh toán VNPay an toàn.</p>
                </x-order-summary>
            </aside>
        </div>
    </div>
</x-app-layout>
