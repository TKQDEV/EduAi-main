{{--
    Layout trang học toàn màn hình, không footer.
    <x-learning-layout :title="$lesson->title" :course-title="$course->title" :progress="$enrollment->progress_percent" :back-url="url('/my-courses')">
        <x-slot:sidebar> ...giáo trình... </x-slot:sidebar>
        ...video + tab...
    </x-learning-layout>
--}}
<!DOCTYPE html>
<html lang="vi">
<head>
    @include('layouts.partials.head', ['title' => $title ?? null])
</head>
<body class="bg-white dark:bg-surface-dark" x-data="{ sidebarOpen: window.innerWidth >= 1024 }"
      @resize.window="if (window.innerWidth >= 1024) sidebarOpen = true">
    {{-- Thanh trên tối --}}
    <header class="sticky top-0 z-40 flex h-14 items-center gap-3 bg-slate-900 px-3 text-white sm:px-4">
        <a href="{{ $backUrl ?? url('/my-courses') }}" class="flex items-center gap-2 rounded-lg px-2 py-1.5 text-sm text-slate-300 hover:bg-white/10 hover:text-white" aria-label="Thoát trang học">
            <x-icon name="arrow-left" class="h-5 w-5" />
            <span class="hidden sm:inline">Thoát</span>
        </a>
        <div class="h-6 w-px bg-white/15"></div>
        <a href="{{ url('/') }}" class="hidden shrink-0 md:block" aria-label="Trang chủ"><x-logo :text="false" /></a>
        <h1 class="min-w-0 flex-1 truncate text-sm font-semibold sm:text-base">{{ $courseTitle ?? '' }}</h1>

        {{-- Vòng tiến độ --}}
        @php
            $progress = max(0, min(100, (int) ($progress ?? 0)));
            $circ = 2 * M_PI * 16;
        @endphp
        <div class="flex items-center gap-2" x-data="{ p: {{ $progress }} }" @progress-updated.window="p = $event.detail.progress"
             title="Tiến độ khoá học">
            <svg viewBox="0 0 40 40" class="h-9 w-9 -rotate-90" aria-hidden="true">
                <circle cx="20" cy="20" r="16" fill="none" stroke="rgb(255 255 255 / .15)" stroke-width="4" />
                <circle cx="20" cy="20" r="16" fill="none" stroke-width="4" stroke-linecap="round"
                        :stroke="p >= 100 ? '#10B981' : '#818CF8'"
                        stroke-dasharray="{{ $circ }}" :stroke-dashoffset="{{ $circ }} * (1 - p / 100)"
                        style="transition: stroke-dashoffset .5s" />
            </svg>
            <span class="hidden text-sm sm:inline"><span x-text="p"></span>% hoàn thành</span>
        </div>

        <button type="button" @click="$store.theme.toggle()" class="rounded-lg p-2 text-slate-300 hover:bg-white/10 hover:text-white" aria-label="Đổi giao diện sáng/tối">
            <x-icon name="moon" class="h-5 w-5" x-show="!$store.theme.dark" />
            <x-icon name="sun" class="h-5 w-5" x-show="$store.theme.dark" x-cloak />
        </button>
        <button type="button" @click="sidebarOpen = !sidebarOpen" class="rounded-lg p-2 text-slate-300 hover:bg-white/10 hover:text-white" aria-label="Ẩn/hiện giáo trình">
            <x-icon name="bars-3" class="h-5 w-5" />
        </button>
    </header>

    <div class="flex">
        <main id="main" class="min-w-0 flex-1">
            {{ $slot }}
        </main>

        {{-- Sidebar giáo trình: cột phải trên desktop, drawer trên mobile --}}
        @isset($sidebar)
            <div x-show="sidebarOpen" x-cloak x-transition.opacity class="fixed inset-0 z-40 bg-slate-900/60 lg:hidden" @click="sidebarOpen = false"></div>
            <aside x-show="sidebarOpen" x-cloak
                   x-transition:enter="transition ease-out duration-200" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                   x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
                   class="fixed inset-y-0 right-0 z-50 flex w-[22rem] max-w-[90vw] flex-col border-l border-line bg-white dark:border-line-dark dark:bg-surface-dark-card
                          lg:sticky lg:top-14 lg:z-auto lg:h-[calc(100vh-3.5rem)] lg:max-w-none">
                <div class="flex items-center justify-between border-b border-line px-4 py-3 dark:border-line-dark">
                    <h2 class="font-semibold">Nội dung khoá học</h2>
                    <button type="button" @click="sidebarOpen = false" class="rounded-lg p-1.5 hover:bg-slate-100 dark:hover:bg-slate-800" aria-label="Đóng giáo trình">
                        <x-icon name="x-mark" class="h-5 w-5" />
                    </button>
                </div>
                <div class="scrollbar-thin flex-1 overflow-y-auto">
                    {{ $sidebar }}
                </div>
            </aside>
        @endisset
    </div>

    <x-toast />
    @stack('scripts')
</body>
</html>
