{{-- Layout xác thực chia đôi: trái minh hoạ gradient, phải là form. <x-guest-layout title="Đăng nhập"> --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"><head>
<head>
    @include('layouts.partials.head', ['title' => $title ?? null])
</head>
<body>
    <div class="flex min-h-screen">
        {{-- Cột minh hoạ (ẩn trên mobile) --}}
        <aside class="relative hidden w-1/2 overflow-hidden bg-brand-gradient lg:flex lg:flex-col lg:justify-between lg:p-12 xl:w-[55%]">
            {{-- Hoạ tiết nền --}}
            <svg class="absolute inset-0 h-full w-full opacity-[0.12]" aria-hidden="true">
                <defs>
                    <pattern id="auth-dots" width="28" height="28" patternUnits="userSpaceOnUse">
                        <circle cx="2" cy="2" r="1.5" fill="#fff" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#auth-dots)" />
            </svg>
            <div class="absolute -right-24 -top-24 h-96 w-96 rounded-full bg-white/10 blur-3xl"></div>
            <div class="absolute -bottom-32 -left-20 h-96 w-96 rounded-full bg-violet-300/20 blur-3xl"></div>

            <a href="{{ url('/') }}" class="relative"><x-logo light /></a>

            <div class="relative mx-auto w-full max-w-lg">
                {{-- Minh hoạ: thẻ khoá học nổi --}}
                <div class="relative h-72">
                    <div class="absolute left-0 top-6 w-64 -rotate-6 rounded-2xl bg-white p-4 shadow-2xl">
                        <div class="aspect-video rounded-xl bg-gradient-to-br from-amber-300 to-rose-400"></div>
                        <div class="mt-3 h-3 w-3/4 rounded bg-slate-200"></div>
                        <div class="mt-2 h-3 w-1/2 rounded bg-slate-100"></div>
                        <div class="mt-3 flex gap-0.5 text-accent">
                            @for ($i = 0; $i < 5; $i++)<x-icon name="star" solid class="h-4 w-4" />@endfor
                        </div>
                    </div>
                    <div class="absolute right-0 top-0 w-64 rotate-3 rounded-2xl bg-white p-4 shadow-2xl">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-100 text-emerald-600"><x-icon name="trophy" /></div>
                            <div>
                                <p class="text-sm font-semibold text-ink">Chúc mừng!</p>
                                <p class="text-xs text-ink-muted">Bạn đã nhận chứng chỉ</p>
                            </div>
                        </div>
                        <div class="mt-4 h-2 rounded-full bg-slate-100"><div class="h-2 w-full rounded-full bg-success"></div></div>
                    </div>
                    <div class="absolute bottom-0 right-10 w-56 rounded-2xl bg-white/95 p-4 shadow-2xl">
                        <p class="text-xs font-medium text-ink-muted">Tiến độ tuần này</p>
                        <div class="mt-2 flex h-16 items-end gap-1.5">
                            @foreach ([40, 65, 30, 80, 55, 95, 70] as $h)
                                <div class="flex-1 rounded-t bg-primary-500" style="height: {{ $h }}%"></div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <h2 class="mt-10 text-3xl font-bold leading-tight text-white">Học không giới hạn,<br>phát triển không ngừng.</h2>
                <p class="mt-3 text-primary-100">Hơn 20.000 học viên đang nâng cấp kỹ năng mỗi ngày cùng EduVerse.</p>
            </div>

            <p class="relative text-sm text-primary-200">&copy; {{ date('Y') }} EduVerse</p>
        </aside>

        {{-- Cột form --}}
        <main class="flex flex-1 flex-col">
            <div class="flex items-center justify-between p-6">
                <a href="{{ url('/') }}" class="lg:invisible"><x-logo /></a>
                <button type="button" @click="$store.theme.toggle()" class="rounded-xl p-2 text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800" aria-label="Đổi giao diện sáng/tối">
                    <x-icon name="moon" class="h-5 w-5" x-show="!$store.theme.dark" />
                    <x-icon name="sun" class="h-5 w-5" x-show="$store.theme.dark" x-cloak />
                </button>
            </div>
            <div class="flex flex-1 items-center justify-center px-6 pb-12">
                <div class="w-full max-w-md animate-fade-up">
                    {{ $slot }}
                </div>
            </div>
        </main>
    </div>

    <x-toast />
</body>
</html>
