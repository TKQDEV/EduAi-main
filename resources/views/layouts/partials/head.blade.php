{{-- Shared head section for all layouts. --}}
@php
    $locale = app()->getLocale();

    // Website information
    $siteName = setting('site_name', config('app.name', 'EduVerse'));

    // Use localized settings when available.
    $siteTagline = setting('site_tagline_'.$locale);

    if (! filled($siteTagline)) {
        $siteTagline = $locale === 'vi'
            ? setting('site_tagline', __('seo.default_tagline'))
            : __('seo.default_tagline');
    }

    $siteDescription = setting('site_description_'.$locale);

    if (! filled($siteDescription)) {
        $siteDescription = $locale === 'vi'
            ? setting('site_description', __('seo.default_description'))
            : __('seo.default_description');
    }

    // Page metadata
    $pageTitle = filled($title ?? null)
        ? $title.' | '.$siteName
        : $siteName.' - '.$siteTagline;

    $metaDescription = filled($description ?? null)
        ? $description
        : $siteDescription;

    // Canonical URL: exclude query parameters.
    $canonicalUrl = url()->current();

    // Open Graph locale
    $ogLocale = match ($locale) {
        'vi' => 'vi_VN',
        'en' => 'en_US',
        default => str_replace('-', '_', $locale),
    };

    $ogType = $ogType ?? 'website';
@endphp

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

{{-- JavaScript translations --}}
<script>
    window.__APP_TRANSLATIONS__ = {
        ai: @js([
            'busy' => __('ai.busy'),
            'session_expired' => __('ai.session_expired'),
            'course_writer_filled' => __('ai.course_writer_filled'),
            'writer' => [
                'content_applied' => __('ai.writer.content_applied'),
            ],
        ]),
    };
</script>

{{-- Basic SEO --}}
<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $metaDescription }}">
<link rel="canonical" href="{{ $canonicalUrl }}">

{{-- Open Graph --}}
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $metaDescription }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:locale" content="{{ $ogLocale }}">

@if (! empty($ogImage))
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:alt" content="{{ $title ?? $siteName }}">
@endif

{{-- Twitter / X --}}
<meta name="twitter:card" content="{{ ! empty($ogImage) ? 'summary_large_image' : 'summary' }}">
<meta name="twitter:title" content="{{ $pageTitle }}">
<meta name="twitter:description" content="{{ $metaDescription }}">

@if (! empty($ogImage))
    <meta name="twitter:image" content="{{ $ogImage }}">
@endif

<meta name="theme-color" content="#4F46E5">

{{-- Favicon --}}
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 40 40'><rect width='40' height='40' rx='12' fill='%234F46E5'/><path d='M11 15.5 20 11l9 4.5-9 4.5-9-4.5Z' fill='white'/></svg>">

{{-- Font --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">

{{-- Dark mode initialization --}}
<script>
    (function () {
        const saved = localStorage.getItem('theme');

        if (
            saved === 'dark' ||
            (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)
        ) {
            document.documentElement.classList.add('dark');
        }
    })();
</script>

@vite(['resources/css/app.css', 'resources/js/app.js'])
@stack('head')
