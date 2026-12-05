{{-- Header dính: logo, mega-menu danh mục, tìm kiếm, giỏ hàng, avatar. Dữ liệu từ NavigationComposer. --}}
@php
    $user = auth()->user();
    $role = $user->role ?? 'student';
@endphp

<header x-data="{ mobileOpen: false, scrolled: false }"
        @scroll.window="scrolled = window.scrollY > 8"
        class="sticky top-0 z-40 border-b transition duration-200"
        :class="scrolled ? 'border-line bg-white/85 shadow-sm backdrop-blur-lg dark:border-line-dark dark:bg-surface-dark/85' : 'border-transparent bg-white dark:bg-surface-dark'">
    <div class="container-app flex h-16 items-center gap-4 lg:h-[72px]">
        {{-- Nút menu mobile --}}
        <button type="button" @click="mobileOpen = true" class="-ml-2 rounded-lg p-2 text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800 lg:hidden" aria-label="Mở menu">
            <x-icon name="bars-3" class="h-6 w-6" />
        </button>

        <a href="{{ url('/') }}" aria-label="EduVerse - Trang chủ" class="shrink-0">
            <x-logo />
        </a>

        {{-- Mega-menu danh mục --}}
        <div class="relative hidden lg:block" x-data="{ open: false, active: 0 }" @mouseleave="open = false" @keydown.escape="open = false">
            <button type="button" @mouseenter="open = true" @click="open = !open" :aria-expanded="open.toString()"
                    class="flex items-center gap-1.5 rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 hover:text-primary-700 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white">
                <x-icon name="squares-2x2" class="h-5 w-5" />
                Danh mục
                <x-icon name="chevron-down" class="h-4 w-4 transition" x-bind:class="open && 'rotate-180'" />
            </button>

            <div x-show="open" x-cloak x-transition.opacity.duration.150ms class="absolute left-0 top-full pt-3">
                <div class="card flex w-[640px] overflow-hidden shadow-2xl">
                    <ul class="w-60 shrink-0 border-r border-line bg-slate-50 p-2 dark:border-line-dark dark:bg-slate-900/40">
                        @foreach ($navCategories as $i => $cat)
                            <li>
                                <a href="{{ url('/categories/'.$cat['slug']) }}" @mouseenter="active = {{ $i }}"
                                   class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition"
                                   :class="active === {{ $i }} ? 'bg-white text-primary-700 shadow-sm dark:bg-slate-800 dark:text-primary-300' : 'text-slate-700 dark:text-slate-300'">
                                    <x-icon :name="$cat['icon'] ?? 'book-open'" class="h-5 w-5" />
                                    <span class="flex-1">{{ $cat['name'] }}</span>
                                    <x-icon name="chevron-right" class="h-4 w-4 opacity-50" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    <div class="flex-1 p-5">
                        @foreach ($navCategories as $i => $cat)
                            <div x-show="active === {{ $i }}" @if ($i > 0) x-cloak @endif>
                                <p class="text-xs font-semibold uppercase tracking-wider text-muted">{{ $cat['name'] }}</p>
                                @if (! empty($cat['children']))
                                    <ul class="mt-3 grid grid-cols-1 gap-1">
                                        @foreach ($cat['children'] as $child)
                                            <li><a href="{{ url('/categories/'.$child['slug']) }}" class="block rounded-lg px-2 py-1.5 text-sm hover:bg-primary-50 hover:text-primary-700 dark:hover:bg-primary-500/10 dark:hover:text-primary-300">{{ $child['name'] }}</a></li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="mt-3 text-sm text-muted">Khám phá các khoá học {{ mb_strtolower($cat['name']) }} được yêu thích nhất.</p>
                                @endif
                                <a href="{{ url('/categories/'.$cat['slug']) }}" class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-primary-600 hover:gap-2 dark:text-primary-400">
                                    Xem tất cả <x-icon name="arrow-right" class="h-4 w-4" />
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Ô tìm kiếm (desktop) --}}
        <form action="{{ url('/courses') }}" method="GET" role="search" class="relative hidden flex-1 md:block lg:max-w-md">
            <label for="header-search" class="sr-only">Tìm kiếm khoá học</label>
            <x-icon name="magnifying-glass" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
            <input id="header-search" type="search" name="q" value="{{ request('q') }}" placeholder="Tìm khoá học, kỹ năng, giảng viên..."
                   class="w-full rounded-full border-line bg-slate-50 py-2.5 pl-11 pr-4 text-sm focus:border-primary-500 focus:bg-white focus:ring-primary-500 dark:border-line-dark dark:bg-slate-900 dark:focus:bg-slate-900">
        </form>

        <div class="ml-auto flex items-center gap-1 sm:gap-2">
            @if (! $user || $role === 'student')
                <a href="{{ route('become-instructor') }}" class="hidden rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:text-primary-700 dark:text-slate-300 dark:hover:text-white xl:block">
                    Dạy học trên EduVerse
                </a>
            @endif

            {{-- Nút dark mode --}}
            <button type="button" @click="$store.theme.toggle()" class="rounded-xl p-2 text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800"
                    :aria-label="$store.theme.dark ? 'Chuyển sang giao diện sáng' : 'Chuyển sang giao diện tối'">
                <x-icon name="moon" class="h-5 w-5" x-show="!$store.theme.dark" />
                <x-icon name="sun" class="h-5 w-5" x-show="$store.theme.dark" x-cloak />
            </button>

            @auth
                <a href="{{ route('wishlist.index') }}" class="hidden rounded-xl p-2 text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800 sm:block" aria-label="Danh sách yêu thích">
                    <x-icon name="heart" class="h-5 w-5" />
                </a>
                <a href="{{ route('notifications.index') }}" class="relative hidden rounded-xl p-2 text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800 sm:block"
                   aria-label="Thông báo ({{ $unreadCount }} chưa đọc)">
                    <x-icon name="bell" class="h-5 w-5" />
                    @if ($unreadCount > 0)
                        <span class="absolute -right-0.5 -top-0.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-primary-600 px-1 text-[11px] font-bold text-white ring-2 ring-white dark:ring-surface-dark">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
                    @endif
                </a>
            @endauth

            <a href="{{ route('cart.index') }}" class="relative rounded-xl p-2 text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800"
               aria-label="Giỏ hàng ({{ $cartCount }} khoá học)">
                <x-icon name="shopping-cart" class="h-5 w-5" />
                <span x-data="{ count: {{ $cartCount }} }" @cart-updated.window="count = $event.detail.count"
                      x-show="count > 0" x-text="count" @if ($cartCount === 0) x-cloak @endif
                      class="absolute -right-0.5 -top-0.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-danger px-1 text-[11px] font-bold text-white ring-2 ring-white dark:ring-surface-dark">{{ $cartCount }}</span>
            </a>

            @auth
                <x-dropdown align="right" width="64">
                    <x-slot:trigger>
                        <button type="button" class="ml-1 flex items-center rounded-full focus-visible:ring-2 focus-visible:ring-primary-500" aria-label="Menu tài khoản">
                            <x-avatar :src="$user->avatar_url ?? null" :name="$user->name" size="sm" />
                        </button>
                    </x-slot:trigger>
                    <x-slot:content>
                        <div class="flex items-center gap-3 border-b border-line px-4 pb-3 pt-2 dark:border-line-dark">
                            <x-avatar :src="$user->avatar_url ?? null" :name="$user->name" />
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold">{{ $user->name }}</p>
                                <p class="truncate text-xs text-muted">{{ $user->email }}</p>
                            </div>
                        </div>
                        <div class="py-1.5">
                            @if ($role === 'admin')
                                <x-dropdown-link :href="route('admin.dashboard')" icon="shield-check">Trang quản trị</x-dropdown-link>
                            @endif
                            @if ($role === 'instructor')
                                <x-dropdown-link :href="route('instructor.dashboard')" icon="academic-cap">Khu vực giảng viên</x-dropdown-link>
                            @endif
                            <x-dropdown-link :href="route('student.my-courses')" icon="book-open">Khoá học của tôi</x-dropdown-link>
                            <x-dropdown-link :href="route('certificates.index')" icon="trophy">Chứng chỉ</x-dropdown-link>
                            <x-dropdown-link :href="route('notifications.index')" icon="bell">Thông báo @if ($unreadCount) <span class="ml-auto rounded-full bg-primary-600 px-1.5 text-[11px] font-bold text-white">{{ $unreadCount }}</span> @endif</x-dropdown-link>
                            <x-dropdown-link :href="route('wishlist.index')" icon="heart">Yêu thích</x-dropdown-link>
                            <x-dropdown-link :href="route('orders.index')" icon="receipt">Lịch sử đơn hàng</x-dropdown-link>
                            <x-dropdown-link :href="route('profile.edit')" icon="user">Hồ sơ cá nhân</x-dropdown-link>
                        </div>
                        <div class="border-t border-line pt-1.5 dark:border-line-dark">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" icon="arrow-right-on-rectangle" danger
                                                 onclick="event.preventDefault(); this.closest('form').submit();">Đăng xuất</x-dropdown-link>
                            </form>
                        </div>
                    </x-slot:content>
                </x-dropdown>
            @else
                <x-button :href="route('login')" variant="ghost" size="sm" class="hidden sm:inline-flex">Đăng nhập</x-button>
                <x-button :href="route('register')" size="sm">Đăng ký</x-button>
            @endauth
        </div>
    </div>

    {{-- Drawer menu mobile --}}
    <div x-show="mobileOpen" x-cloak class="fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true" aria-label="Menu">
        <div x-show="mobileOpen" x-transition.opacity class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="mobileOpen = false"></div>
        <div x-show="mobileOpen"
             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
             class="absolute inset-y-0 left-0 flex w-80 max-w-[85vw] flex-col bg-white shadow-2xl dark:bg-surface-dark-card">
            <div class="flex items-center justify-between border-b border-line p-4 dark:border-line-dark">
                <x-logo />
                <button type="button" @click="mobileOpen = false" class="rounded-lg p-2 hover:bg-slate-100 dark:hover:bg-slate-800" aria-label="Đóng menu">
                    <x-icon name="x-mark" class="h-6 w-6" />
                </button>
            </div>
            <div class="scrollbar-thin flex-1 overflow-y-auto p-4">
                <form action="{{ url('/courses') }}" method="GET" role="search" class="relative mb-5">
                    <x-icon name="magnifying-glass" class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Tìm khoá học..." aria-label="Tìm khoá học" class="form-control pl-11">
                </form>

                <p class="mb-2 px-2 text-xs font-semibold uppercase tracking-wider text-muted">Danh mục</p>
                <ul class="space-y-0.5">
                    @foreach ($navCategories as $cat)
                        <li>
                            <a href="{{ url('/categories/'.$cat['slug']) }}" class="flex items-center gap-3 rounded-xl px-2 py-2.5 text-sm font-medium hover:bg-slate-100 dark:hover:bg-slate-800">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary-50 text-primary-600 dark:bg-primary-500/15 dark:text-primary-300">
                                    <x-icon :name="$cat['icon'] ?? 'book-open'" class="h-4 w-4" />
                                </span>
                                {{ $cat['name'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                <div class="my-4 border-t border-line dark:border-line-dark"></div>
                <ul class="space-y-0.5 text-sm font-medium">
                    <li><a href="{{ url('/courses') }}" class="flex items-center gap-3 rounded-xl px-2 py-2.5 hover:bg-slate-100 dark:hover:bg-slate-800"><x-icon name="book-open" /> Tất cả khoá học</a></li>
                    @auth
                        <li><a href="{{ route('student.my-courses') }}" class="flex items-center gap-3 rounded-xl px-2 py-2.5 hover:bg-slate-100 dark:hover:bg-slate-800"><x-icon name="academic-cap" /> Khoá học của tôi</a></li>
                        <li><a href="{{ route('wishlist.index') }}" class="flex items-center gap-3 rounded-xl px-2 py-2.5 hover:bg-slate-100 dark:hover:bg-slate-800"><x-icon name="heart" /> Yêu thích</a></li>
                    @endauth
                    <li><a href="{{ route('become-instructor') }}" class="flex items-center gap-3 rounded-xl px-2 py-2.5 hover:bg-slate-100 dark:hover:bg-slate-800"><x-icon name="sparkles" /> Dạy học trên EduVerse</a></li>
                </ul>
            </div>
            @guest
                <div class="grid grid-cols-2 gap-2 border-t border-line p-4 dark:border-line-dark">
                    <x-button :href="route('login')" variant="outline">Đăng nhập</x-button>
                    <x-button :href="route('register')">Đăng ký</x-button>
                </div>
            @endguest
        </div>
    </div>
</header>
