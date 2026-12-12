{{--
    Layout trang lỗi dùng chung. Cố ý KHÔNG phụ thuộc CSDL, session, CSRF hay đăng nhập:
    trang 500/503 phải hiển thị được cả khi chính những thứ đó đang hỏng.
    Các trang con: @extends('errors.layout') rồi khai báo code, title, message, (tuỳ chọn) illustration, actions.
--}}
@php
    $siteName = setting('site_name', config('app.name', 'EduVerse'));
    $code = trim($__env->yieldContent('code'));
    // Màu điểm nhấn theo nhóm lỗi: 4xx tím-chàm, 5xx hồng (lỗi phía máy chủ)
    $serverError = str_starts_with($code, '5');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"><head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title') | {{ $siteName }}</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 40 40'><rect width='40' height='40' rx='12' fill='%234F46E5'/><path d='M11 15.5 20 11l9 4.5-9 4.5-9-4.5Z' fill='white'/></svg>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        (function () {
            const saved = localStorage.getItem('theme');
            if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    @php
        // Nếu thiếu file build (manifest) thì bỏ qua thay vì ném thêm một lỗi nữa khi đang hiển thị lỗi
        try {
            echo app(\Illuminate\Foundation\Vite::class)(['resources/css/app.css']);
        } catch (\Throwable) {
            echo '<style>body{font-family:system-ui,sans-serif;text-align:center;padding:4rem 1rem;color:#0F172A}a{color:#4F46E5}</style>';
        }
    @endphp
</head>
<body class="min-h-screen">
    <div class="relative flex min-h-screen flex-col overflow-hidden">
        {{-- Nền trang trí --}}
        <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
            <div class="absolute -left-32 -top-32 h-96 w-96 rounded-full {{ $serverError ? 'bg-rose-300/30 dark:bg-rose-500/10' : 'bg-primary-300/30 dark:bg-primary-500/10' }} blur-3xl"></div>
            <div class="absolute -bottom-40 -right-24 h-[28rem] w-[28rem] rounded-full bg-violet-300/30 blur-3xl dark:bg-violet-600/10"></div>
            <svg class="absolute inset-0 h-full w-full text-slate-300/60 dark:text-slate-700/40">
                <defs>
                    <pattern id="error-dots" width="28" height="28" patternUnits="userSpaceOnUse">
                        <circle cx="2" cy="2" r="1.2" fill="currentColor" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#error-dots)" />
            </svg>
        </div>

        <header class="container-app flex items-center justify-between py-6">
            <a href="{{ url('/') }}"><x-logo /></a>
            @if ($code)
                <span class="rounded-full border border-line bg-white/70 px-3 py-1 font-mono text-xs text-muted backdrop-blur dark:border-line-dark dark:bg-slate-900/70">HTTP {{ $code }}</span>
            @endif
        </header>

        <main class="container-app flex flex-1 items-center justify-center pb-16">
            <div class="w-full max-w-xl animate-fade-up text-center">
                {{-- Minh hoạ: mã lỗi lớn + biểu tượng --}}
                <div class="relative mx-auto mb-8 inline-flex items-center justify-center">
                    <span class="select-none text-[7rem] font-bold leading-none tracking-tighter sm:text-[9rem] {{ $serverError ? 'bg-gradient-to-br from-rose-500 to-violet-600 bg-clip-text text-transparent' : 'text-gradient' }}">{{ $code ?: 'Oops' }}</span>
                    <span class="absolute -right-4 -top-2 flex h-14 w-14 rotate-12 items-center justify-center rounded-2xl bg-white shadow-xl ring-1 ring-line dark:bg-slate-900 dark:ring-line-dark sm:-right-6">
                        @hasSection('illustration')
                            @yield('illustration')
                        @else
                            <x-icon name="exclamation-triangle" class="h-7 w-7 {{ $serverError ? 'text-rose-500' : 'text-primary-600' }}" />
                        @endif
                    </span>
                </div>

                <h1 class="heading-2">@yield('title')</h1>
                <p class="mx-auto mt-3 max-w-md text-base leading-relaxed text-muted">@yield('message')</p>

                <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
                    @hasSection('actions')
                        @yield('actions')
                    @else
                        <x-button href="{{ url('/') }}" icon="home">Về trang chủ</x-button>
                        <x-button variant="outline" href="javascript:history.back()" icon="arrow-left">Quay lại</x-button>
                    @endif
                </div>

                @hasSection('extra')
                    <div class="mt-10">@yield('extra')</div>
                @endif
            </div>
        </main>

        <footer class="container-app py-6 text-center text-xs text-muted">
            &copy; {{ date('Y') }} {{ $siteName }}
            @if ($email = setting('contact_email'))
                · Cần hỗ trợ? <a href="mailto:{{ $email }}" class="font-medium text-primary-600 hover:underline dark:text-primary-400">{{ $email }}</a>
            @endif
        </footer>
    </div>
</body>
</html>
