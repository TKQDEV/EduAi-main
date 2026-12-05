{{-- Footer 4 cột --}}
<footer class="mt-auto border-t border-line bg-white dark:border-line-dark dark:bg-surface-dark-card">
    <div class="container-app grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <x-logo />
            <p class="mt-4 text-sm leading-relaxed text-muted">
                Nền tảng học trực tuyến giúp bạn làm chủ kỹ năng mới cùng giảng viên giàu kinh nghiệm. Học mọi lúc, mọi nơi, nhận chứng chỉ khi hoàn thành.
            </p>
            <div class="mt-5 flex gap-2">
                @foreach ([
                    'Facebook' => 'M22 12.06C22 6.5 17.52 2 12 2S2 6.5 2 12.06c0 5 3.66 9.15 8.44 9.94v-7.03H7.9v-2.91h2.54V9.84c0-2.52 1.49-3.91 3.78-3.91 1.1 0 2.24.2 2.24.2v2.47h-1.26c-1.24 0-1.63.78-1.63 1.57v1.89h2.78l-.44 2.91h-2.34V22c4.78-.79 8.43-4.94 8.43-9.94Z',
                    'YouTube' => 'M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8ZM9.6 15.6V8.4l6.3 3.6-6.3 3.6Z',
                    'TikTok' => 'M19.6 6.7a4.8 4.8 0 0 1-3.8-4.2V2h-3.4v13.4a2.9 2.9 0 1 1-2-2.7V9.2a6.3 6.3 0 1 0 5.4 6.2V8.6a8.2 8.2 0 0 0 4.8 1.5V6.7h-1Z',
                ] as $name => $path)
                    @continue(! ($social = setting(strtolower($name).'_url')))
                    <a href="{{ $social }}" target="_blank" rel="noopener noreferrer" class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-600 transition hover:bg-primary-600 hover:text-white dark:bg-slate-800 dark:text-slate-300" aria-label="{{ $name }}">
                        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="currentColor" aria-hidden="true"><path d="{{ $path }}" /></svg>
                    </a>
                @endforeach
            </div>
        </div>

        <div>
            <h3 class="text-sm font-semibold uppercase tracking-wider">Khám phá</h3>
            <ul class="mt-4 space-y-3 text-sm">
                <li><a href="{{ url('/courses') }}" class="text-muted hover:text-primary-600">Tất cả khoá học</a></li>
                @foreach (array_slice($navCategories, 0, 4) as $cat)
                    <li><a href="{{ url('/categories/'.$cat['slug']) }}" class="text-muted hover:text-primary-600">{{ $cat['name'] }}</a></li>
                @endforeach
            </ul>
        </div>

        <div>
            <h3 class="text-sm font-semibold uppercase tracking-wider">Hỗ trợ</h3>
            <ul class="mt-4 space-y-3 text-sm">
                <li><a href="{{ route('become-instructor') }}" class="text-muted hover:text-primary-600">Trở thành giảng viên</a></li>
                <li><a href="{{ route('certificates.verify') }}" class="text-muted hover:text-primary-600">Xác minh chứng chỉ</a></li>
                <li><a href="#" class="text-muted hover:text-primary-600">Câu hỏi thường gặp</a></li>
                <li><a href="#" class="text-muted hover:text-primary-600">Chính sách hoàn tiền</a></li>
                <li><a href="#" class="text-muted hover:text-primary-600">Điều khoản sử dụng</a></li>
            </ul>
        </div>

        <div>
            <h3 class="text-sm font-semibold uppercase tracking-wider">Liên hệ</h3>
            <ul class="mt-4 space-y-3 text-sm text-muted">
                @if ($address = setting('contact_address'))
                    <li class="flex gap-2"><x-icon name="home" class="mt-0.5 h-4 w-4 shrink-0" /> {{ $address }}</li>
                @endif
                @if ($email = setting('contact_email'))
                    <li class="flex gap-2"><x-icon name="chat-bubble" class="mt-0.5 h-4 w-4 shrink-0" /> <a href="mailto:{{ $email }}" class="hover:text-primary-600">{{ $email }}</a></li>
                @endif
                @if ($phone = setting('contact_phone'))
                    <li class="flex gap-2"><x-icon name="device-phone" class="mt-0.5 h-4 w-4 shrink-0" /> <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="hover:text-primary-600">{{ $phone }}</a></li>
                @endif
            </ul>
            <form class="mt-5" onsubmit="event.preventDefault(); toast('Cảm ơn bạn đã đăng ký nhận tin!'); this.reset();">
                <label for="newsletter" class="text-sm font-medium">Nhận tin khoá học mới</label>
                <div class="mt-2 flex gap-2">
                    <input id="newsletter" type="email" required placeholder="Email của bạn" class="form-control py-2">
                    <x-button size="sm" class="shrink-0">Gửi</x-button>
                </div>
            </form>
        </div>
    </div>

    <div class="border-t border-line dark:border-line-dark">
        <div class="container-app flex flex-col items-center justify-between gap-2 py-5 text-sm text-muted sm:flex-row">
            <p>&copy; {{ date('Y') }} {{ setting('site_name', 'EduVerse') }}. Đồ án tốt nghiệp.</p>
            <p>Thanh toán an toàn qua <span class="font-semibold text-ink dark:text-white">VNPay</span></p>
        </div>
    </div>
</footer>
