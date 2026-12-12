{{-- Layout chính cho trang công khai và học viên: <x-app-layout title="..."> --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"><head>
    @include('layouts.partials.head', ['title' => $title ?? null, 'description' => $description ?? null, 'ogImage' => $ogImage ?? null, 'ogType' => $ogType ?? null])
</head>
<body class="flex min-h-screen flex-col">
    <a href="#main" class="sr-only z-[80] rounded-lg bg-primary-600 px-4 py-2 text-white focus:not-sr-only focus:fixed focus:left-4 focus:top-4">Bỏ qua đến nội dung chính</a>

    @include('layouts.partials.header')

    {{-- Tiêu đề trang (tuỳ chọn) --}}
    @isset($header)
        <div class="border-b border-line bg-white dark:border-line-dark dark:bg-surface-dark-card">
            <div class="container-app py-6">
                {{ $header }}
            </div>
        </div>
    @endisset

    <main id="main" class="flex-1">
        {{ $slot }}
    </main>

    @include('layouts.partials.footer')

    <x-toast />
    @stack('scripts')
</body>
</html>
