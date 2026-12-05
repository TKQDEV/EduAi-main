{{--
    Cổng thanh toán GIẢ LẬP (chỉ bật khi chưa cấu hình VNPAY_TMN_CODE).
    Mô phỏng các bước của VNPay sandbox: kiểm tra chữ ký -> chọn ngân hàng -> chọn kết quả -> gọi IPN -> chuyển về Return URL.
--}}
<!DOCTYPE html>
<html lang="vi">
<head>
    @include('layouts.partials.head', ['title' => 'Cổng thanh toán giả lập'])
    <meta name="robots" content="noindex">
</head>
<body class="bg-slate-100 dark:bg-surface-dark">
    <div class="border-b-4 border-amber-400 bg-amber-50 px-4 py-2 text-center text-sm font-medium text-amber-900 dark:bg-amber-500/10 dark:text-amber-200">
        Môi trường demo: đây là cổng thanh toán GIẢ LẬP của EduVerse, không phát sinh giao dịch thật.
    </div>

    <main class="mx-auto max-w-4xl px-4 py-10">
        <div class="mb-6 flex items-center justify-between">
            <x-logo />
            <span class="flex items-center gap-1.5 text-sm text-muted"><x-icon name="lock-closed" class="h-4 w-4" /> Kết nối bảo mật</span>
        </div>

        @unless ($valid)
            <div class="card p-10 text-center">
                <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-rose-100 text-danger dark:bg-rose-500/15"><x-icon name="x-circle" class="h-10 w-10" /></span>
                <h1 class="heading-3 mt-4">Yêu cầu thanh toán không hợp lệ</h1>
                <p class="mt-2 text-muted">Sai chữ ký (vnp_SecureHash) hoặc không tìm thấy đơn hàng.</p>
                <x-button :href="route('orders.index')" variant="outline" class="mt-6">Về lịch sử đơn hàng</x-button>
            </div>
        @else
            <form method="POST" action="{{ route('payment.vnpay.mock.submit') }}" x-data="{ bank: 'NCB' }"
                  class="grid gap-6 md:grid-cols-[1fr_320px]">
                @csrf
                @foreach ($params as $key => $value)
                    @if (is_string($value))
                        <input type="hidden" name="params[{{ $key }}]" value="{{ $value }}">
                    @endif
                @endforeach
                <input type="hidden" name="bank" :value="bank">

                <section class="card p-6">
                    <h1 class="text-lg font-semibold">Chọn phương thức thanh toán</h1>
                    <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
                        @foreach (['NCB' => 'Ngân hàng NCB', 'VCB' => 'Vietcombank', 'TCB' => 'Techcombank', 'BIDV' => 'BIDV', 'VISA' => 'Thẻ quốc tế', 'QR' => 'Quét mã QR'] as $code => $name)
                            <button type="button" @click="bank = @js($code)"
                                    class="flex flex-col items-center gap-2 rounded-xl border-2 p-4 text-sm transition"
                                    :class="bank === @js($code) ? 'border-primary-500 bg-primary-50 dark:bg-primary-500/10' : 'border-line hover:border-primary-200 dark:border-line-dark'"
                                    :aria-pressed="(bank === @js($code)).toString()">
                                <x-icon :name="in_array($code, ['VISA']) ? 'credit-card' : ($code === 'QR' ? 'squares-2x2' : 'building-library')" class="h-7 w-7 text-primary-600" />
                                <span class="font-medium">{{ $name }}</span>
                            </button>
                        @endforeach
                    </div>

                    <div class="mt-6 rounded-xl bg-slate-50 p-4 text-sm dark:bg-slate-800/60">
                        <p class="font-semibold">Thẻ test (tham khảo VNPay sandbox)</p>
                        <p class="mt-1 text-muted">Số thẻ <span class="font-mono">9704198526191432198</span> · Chủ thẻ NGUYEN VAN A · Phát hành 07/15 · OTP <span class="font-mono">123456</span></p>
                    </div>

                    <h2 class="mt-6 font-semibold">Chọn kết quả giao dịch để mô phỏng</h2>
                    <div class="mt-3 flex flex-col gap-3 sm:flex-row">
                        <x-button name="result" value="success" variant="success" icon="check-circle" class="flex-1">Thanh toán thành công</x-button>
                        <x-button name="result" value="insufficient" variant="outline" class="flex-1">Không đủ số dư</x-button>
                        <x-button name="result" value="cancel" variant="ghost" icon="x-mark" class="flex-1">Huỷ giao dịch</x-button>
                    </div>
                </section>

                <aside class="card h-fit p-6">
                    <h2 class="font-semibold">Thông tin đơn hàng</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div><dt class="text-muted">Nhà cung cấp</dt><dd class="font-medium">{{ $params['vnp_TmnCode'] }}</dd></div>
                        <div><dt class="text-muted">Mã đơn hàng (vnp_TxnRef)</dt><dd class="font-mono font-medium">{{ $params['vnp_TxnRef'] }}</dd></div>
                        <div><dt class="text-muted">Nội dung</dt><dd class="font-medium">{{ $params['vnp_OrderInfo'] }}</dd></div>
                        <div><dt class="text-muted">Số khoá học</dt><dd class="font-medium">{{ $order->items->count() }}</dd></div>
                    </dl>
                    <div class="mt-5 border-t border-line pt-4 dark:border-line-dark">
                        <p class="text-sm text-muted">Số tiền thanh toán</p>
                        <p class="text-2xl font-bold text-primary-700 dark:text-primary-300">{{ vnd($amount) }}</p>
                    </div>
                </aside>
            </form>
        @endunless
    </main>
</body>
</html>
