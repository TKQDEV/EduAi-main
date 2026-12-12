{{-- Dashboard layout: Admin and Instructor --}}
@php
    $user = auth()->user();
    $isAdmin = $area === 'admin';
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('layouts.partials.head', ['title' => $title])
</head>

<body x-data="{
    collapsed: localStorage.getItem('sidebar-collapsed') === '1',
    mobileOpen: false,
    toggleCollapse() {
        this.collapsed = !this.collapsed;
        localStorage.setItem(
            'sidebar-collapsed',
            this.collapsed ? '1' : '0'
        );
    }
}">
    <div class="flex min-h-screen">

        {{-- Mobile sidebar overlay --}}
        <div
            x-show="mobileOpen"
            x-cloak
            x-transition.opacity
            class="fixed inset-0 z-40 bg-slate-900/60 lg:hidden"
            @click="mobileOpen = false"
        ></div>

        {{-- Sidebar --}}
        <aside
            class="fixed inset-y-0 left-0 z-50 flex flex-col transition-all duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0
                {{ $isAdmin
                    ? 'bg-slate-900 text-slate-300'
                    : 'border-r border-line bg-white dark:border-line-dark dark:bg-surface-dark-card' }}"
            :class="[
                mobileOpen ? 'translate-x-0' : '-translate-x-full',
                collapsed ? 'lg:w-20' : 'lg:w-64',
                'w-64'
            ]"
        >
            {{-- Sidebar brand --}}
            <div
                class="flex h-16 items-center gap-2 px-5
                    {{ $isAdmin
                        ? 'border-b border-white/10'
                        : 'border-b border-line dark:border-line-dark' }}"
            >
                <a
                    href="{{ url('/') }}"
                    class="flex items-center gap-2 overflow-hidden"
                    aria-label="{{ __('dashboard.layout.home') }} EduVerse"
                >
                    <x-logo :text="false" />

                    <span
                        x-show="!collapsed"
                        class="whitespace-nowrap text-lg font-bold {{ $isAdmin ? 'text-white' : '' }}"
                    >
                        EduVerse
                    </span>
                </a>

                <span
                    x-show="!collapsed"
                    class="ml-auto rounded-md px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider
                        {{ $isAdmin
                            ? 'bg-violet-500/20 text-violet-300'
                            : 'bg-primary-50 text-primary-700 dark:bg-primary-500/15 dark:text-primary-300' }}"
                >
                    {{ $areaLabel }}
                </span>
            </div>

            {{-- Sidebar navigation --}}
            <nav
                class="scrollbar-thin flex-1 space-y-6 overflow-y-auto px-3 py-5"
                aria-label="{{ __('dashboard.layout.navigation', ['area' => $areaLabel]) }}"
            >
                @foreach ($menu as $group => $items)
                    <div>
                        <p
                            x-show="!collapsed"
                            class="mb-2 px-3 text-[11px] font-semibold uppercase tracking-wider
                                {{ $isAdmin ? 'text-slate-500' : 'text-muted' }}"
                        >
                            {{ $group }}
                        </p>

                        <ul class="space-y-1">
                            @foreach ($items as $item)
                                @php
                                    $active = request()->is(
                                        ltrim($item['match'] ?? $item['url'], '/')
                                    );
                                @endphp

                                <li>
                                    <a
                                        href="{{ url($item['url']) }}"
                                        title="{{ $item['label'] }}"
                                        @if ($active) aria-current="page" @endif
                                        class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition
                                            {{ $active
                                                ? ($isAdmin
                                                    ? 'bg-violet-600 text-white shadow-lg shadow-violet-900/40'
                                                    : 'bg-primary-50 text-primary-700 dark:bg-primary-500/15 dark:text-primary-300')
                                                : ($isAdmin
                                                    ? 'hover:bg-white/5 hover:text-white'
                                                    : 'text-slate-600 hover:bg-slate-100 hover:text-ink dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white') }}"
                                        :class="collapsed && 'lg:justify-center'"
                                    >
                                        <x-icon
                                            :name="$item['icon']"
                                            class="h-5 w-5"
                                        />

                                        <span
                                            x-show="!collapsed"
                                            class="flex-1 whitespace-nowrap"
                                        >
                                            {{ $item['label'] }}
                                        </span>

                                        @if (! empty($item['badge']))
                                            <span
                                                x-show="!collapsed"
                                                class="rounded-full bg-danger px-2 py-0.5 text-[11px] font-bold text-white"
                                            >
                                                {{ $item['badge'] }}
                                            </span>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>

            {{-- Sidebar collapse button --}}
            <div
                class="hidden p-3 lg:block
                    {{ $isAdmin
                        ? 'border-t border-white/10'
                        : 'border-t border-line dark:border-line-dark' }}"
            >
                <button
                    type="button"
                    @click="toggleCollapse()"
                    class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium
                        {{ $isAdmin
                            ? 'hover:bg-white/5 hover:text-white'
                            : 'text-slate-600 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800' }}"
                    :class="collapsed && 'justify-center'"
                    :aria-label="collapsed
                        ? '{{ __('dashboard.layout.expand_menu') }}'
                        : '{{ __('dashboard.layout.collapse_menu') }}'"
                >
                    <x-icon
                        name="chevron-double-left"
                        class="h-5 w-5 transition"
                        x-bind:class="collapsed && 'rotate-180'"
                    />

                    <span x-show="!collapsed">
                        {{ __('dashboard.layout.collapse_menu') }}
                    </span>
                </button>
            </div>
        </aside>

        {{-- Main content area --}}
        <div class="flex min-w-0 flex-1 flex-col">

            {{-- Topbar --}}
            <header
                class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-line bg-white/85 px-4 backdrop-blur-lg dark:border-line-dark dark:bg-surface-dark/85 sm:px-6"
            >
                {{-- Mobile menu button --}}
                <button
                    type="button"
                    @click="mobileOpen = true"
                    class="-ml-1 rounded-lg p-2 hover:bg-slate-100 dark:hover:bg-slate-800 lg:hidden"
                    aria-label="{{ __('dashboard.layout.open_menu') }}"
                >
                    <x-icon name="bars-3" class="h-6 w-6" />
                </button>

                {{-- Search --}}
                <form
                    action="{{ $isAdmin
                        ? route('admin.search')
                        : route('instructor.courses.index') }}"
                    method="GET"
                    role="search"
                    data-no-loading
                    class="relative hidden max-w-sm flex-1 md:block"
                >
                    <x-icon
                        name="magnifying-glass"
                        class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"
                    />

                    <input
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="{{ $isAdmin
                            ? __('dashboard.layout.search_admin')
                            : __('dashboard.layout.search_instructor') }}"
                        aria-label="{{ __('dashboard.layout.search') }}"
                        class="w-full rounded-xl border-line bg-slate-50 py-2 pl-11 text-sm focus:border-primary-500 focus:ring-primary-500 dark:border-line-dark dark:bg-slate-900"
                    />
                </form>

                {{-- Topbar actions --}}
                <div class="ml-auto flex items-center gap-1 sm:gap-2">

                    {{-- Home --}}
                    <x-button
                        :href="url('/')"
                        variant="ghost"
                        size="sm"
                        icon="home"
                        class="hidden sm:inline-flex"
                    >
                        {{ __('dashboard.layout.home') }}
                    </x-button>

                    {{-- Language switcher --}}
                    <div
                        class="flex items-center gap-1 rounded-xl border border-line bg-slate-50 p-1 dark:border-line-dark dark:bg-slate-900"
                    >
                        <form
                            method="POST"
                            action="{{ route('locale.switch') }}"
                        >
                            @csrf

                            <input
                                type="hidden"
                                name="locale"
                                value="vi"
                            />

                            <button
                                type="submit"
                                aria-label="{{ __('dashboard.layout.switch_to_vi') }}"
                                aria-pressed="{{ app()->getLocale() === 'vi' ? 'true' : 'false' }}"
                                @class([
                                    'rounded-lg px-2.5 py-1.5 text-xs font-semibold transition',
                                    'bg-white text-primary-700 shadow-sm dark:bg-slate-700 dark:text-primary-300' => app()->getLocale() === 'vi',
                                    'text-slate-500 hover:text-primary-600 dark:text-slate-400' => app()->getLocale() !== 'vi',
                                ])
                            >
                                🇻🇳 VI
                            </button>
                        </form>

                        <form
                            method="POST"
                            action="{{ route('locale.switch') }}"
                        >
                            @csrf

                            <input
                                type="hidden"
                                name="locale"
                                value="en"
                            />

                            <button
                                type="submit"
                                aria-label="{{ __('dashboard.layout.switch_to_en') }}"
                                aria-pressed="{{ app()->getLocale() === 'en' ? 'true' : 'false' }}"
                                @class([
                                    'rounded-lg px-2.5 py-1.5 text-xs font-semibold transition',
                                    'bg-white text-primary-700 shadow-sm dark:bg-slate-700 dark:text-primary-300' => app()->getLocale() === 'en',
                                    'text-slate-500 hover:text-primary-600 dark:text-slate-400' => app()->getLocale() !== 'en',
                                ])
                            >
                                🇬🇧 EN
                            </button>
                        </form>
                    </div>

                    {{-- Dark mode --}}
                    <button
                        type="button"
                        @click="$store.theme.toggle()"
                        class="rounded-xl p-2 text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800"
                        aria-label="{{ __('dashboard.layout.toggle_theme') }}"
                    >
                        <x-icon
                            name="moon"
                            class="h-5 w-5"
                            x-show="!$store.theme.dark"
                        />

                        <x-icon
                            name="sun"
                            class="h-5 w-5"
                            x-show="$store.theme.dark"
                            x-cloak
                        />
                    </button>

                    {{-- Notifications --}}
                    <a
                        href="{{ url('/notifications') }}"
                        class="relative rounded-xl p-2 text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800"
                        aria-label="{{ __('dashboard.layout.notifications_unread', ['count' => $unreadCount]) }}"
                    >
                        <x-icon name="bell" class="h-5 w-5" />

                        @if ($unreadCount > 0)
                            <span
                                class="absolute right-1.5 top-1.5 h-2.5 w-2.5 rounded-full bg-danger ring-2 ring-white dark:ring-surface-dark"
                            ></span>
                        @endif
                    </a>

                    {{-- Account dropdown --}}
                    @auth
                        <x-dropdown align="right" width="56">
                            <x-slot:trigger>
                                <button
                                    type="button"
                                    class="flex items-center gap-2 rounded-xl p-1 pr-2 hover:bg-slate-100 dark:hover:bg-slate-800"
                                    aria-label="{{ __('dashboard.layout.account_menu') }}"
                                >
                                    <x-avatar
                                        :src="$user->avatar_url ?? null"
                                        :name="$user->name"
                                        size="sm"
                                    />

                                    <span class="hidden max-w-32 truncate text-sm font-medium md:block">
                                        {{ $user->name }}
                                    </span>

                                    <x-icon
                                        name="chevron-down"
                                        class="hidden h-4 w-4 text-slate-400 md:block"
                                    />
                                </button>
                            </x-slot:trigger>

                            <x-slot:content>
                                <x-dropdown-link
                                    :href="route('profile.edit')"
                                    icon="user"
                                >
                                    {{ __('dashboard.layout.profile') }}
                                </x-dropdown-link>

                                <x-dropdown-link
                                    :href="route('student.my-courses')"
                                    icon="book-open"
                                >
                                    {{ __('dashboard.layout.my_courses') }}
                                </x-dropdown-link>

                                <div class="my-1.5 border-t border-line dark:border-line-dark"></div>

                                <form
                                    method="POST"
                                    action="{{ route('logout') }}"
                                >
                                    @csrf

                                    <x-dropdown-link
                                        :href="route('logout')"
                                        icon="arrow-right-on-rectangle"
                                        danger
                                        onclick="event.preventDefault(); this.closest('form').submit();"
                                    >
                                        {{ __('dashboard.layout.logout') }}
                                    </x-dropdown-link>
                                </form>
                            </x-slot:content>
                        </x-dropdown>
                    @else
                        <x-button
                            :href="route('login')"
                            size="sm"
                        >
                            {{ __('dashboard.layout.login') }}
                        </x-button>
                    @endauth
                </div>
            </header>

            {{-- Page content --}}
            <main
                id="main"
                class="flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-8"
            >
                @if ($title || isset($actions))
                    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            @isset($breadcrumb)
                                <div class="mb-2">
                                    {{ $breadcrumb }}
                                </div>
                            @endisset

                            <h1 class="text-2xl font-bold">
                                {{ $title }}
                            </h1>

                            @if ($subtitle)
                                <p class="mt-1 text-sm text-muted">
                                    {{ $subtitle }}
                                </p>
                            @endif
                        </div>

                        @isset($actions)
                            <div class="flex flex-wrap gap-2">
                                {{ $actions }}
                            </div>
                        @endisset
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    <x-toast />
    <x-confirm-dialog />

    @stack('scripts')
</body>
</html>