{{-- Phần <head> dùng chung cho mọi layout. Nhận $title, $description, $ogImage (tuỳ chọn). --}}
@php
    // Tên, khẩu hiệu, mô tả lấy từ trang Cài đặt của admin (có cache)
    $siteName = setting('site_name', config('app.name', 'EduVerse'));
    $pageTitle = isset($title) && $title ? $title.' | '.$siteName : $siteName.' - '.setting('site_tagline', 'Nền tảng học trực tuyến');
    $metaDescription = $description ?? setting('site_description', 'EduVerse - học lập trình, thiết kế, marketing, ngoại ngữ cùng giảng viên hàng đầu. Học mọi lúc, mọi nơi, nhận chứng chỉ khi hoàn thành.');
@endphp

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $metaDescription }}">
<link rel="canonical" href="{{ url()->current() }}">

{{-- Open Graph --}}
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $metaDescription }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:type" content="{{ $ogType ?? 'website' }}">
<meta property="og:locale" content="vi_VN">
@isset($ogImage)
    <meta property="og:image" content="{{ $ogImage }}">
@endisset
<meta name="theme-color" content="#4F46E5">

<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 40 40'><rect width='40' height='40' rx='12' fill='%234F46E5'/><path d='M11 15.5 20 11l9 4.5-9 4.5-9-4.5Z' fill='white'/></svg>">

{{-- Font Be Vietnam Pro: hiển thị tiếng Việt đẹp --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">

{{-- Áp dụng dark mode trước khi vẽ trang để tránh nháy trắng --}}
<script>
    (function () {
        const saved = localStorage.getItem('theme');
        if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    })();
</script>

@vite(['resources/css/app.css', 'resources/js/app.js'])
@stack('head')
