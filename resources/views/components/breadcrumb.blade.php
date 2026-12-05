{{--
    Đường dẫn điều hướng. Phần tử cuối là trang hiện tại.
    <x-breadcrumb :items="['Khoá học' => url('/courses'), 'Lập trình Web' => url('/categories/lap-trinh-web'), 'Laravel cơ bản' => null]" />
    dark: dùng trên nền tối (banner chi tiết khoá học).
--}}
@props(['items' => [], 'dark' => false])

<nav aria-label="Breadcrumb" {{ $attributes }}>
    <ol class="flex flex-wrap items-center gap-1.5 text-sm">
        <li>
            <a href="{{ url('/') }}" class="flex items-center {{ $dark ? 'text-slate-300 hover:text-white' : 'text-muted hover:text-primary-600' }}">
                <x-icon name="home" class="h-4 w-4" />
                <span class="sr-only">Trang chủ</span>
            </a>
        </li>
        @foreach ($items as $label => $url)
            <li class="flex items-center gap-1.5">
                <x-icon name="chevron-right" class="h-3.5 w-3.5 {{ $dark ? 'text-slate-500' : 'text-slate-400' }}" />
                @if ($url && ! $loop->last)
                    <a href="{{ $url }}" class="{{ $dark ? 'text-slate-300 hover:text-white' : 'text-muted hover:text-primary-600' }}">{{ $label }}</a>
                @else
                    <span aria-current="page" class="line-clamp-1 font-medium {{ $dark ? 'text-white' : 'text-ink dark:text-white' }}">{{ $label }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
