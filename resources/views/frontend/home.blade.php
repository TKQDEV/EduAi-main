{{-- Homepage: EduVerse --}}
<x-app-layout>

    {{-- ============ HERO ============ --}}
    <section class="relative overflow-hidden bg-brand-gradient">
        <svg class="absolute inset-0 h-full w-full opacity-[0.08]" aria-hidden="true">
            <defs>
                <pattern id="hero-dots" width="32" height="32" patternUnits="userSpaceOnUse">
                    <circle cx="2" cy="2" r="1.5" fill="#fff" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#hero-dots)" />
        </svg>

        <div class="absolute -right-32 -top-32 h-[28rem] w-[28rem] rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute -bottom-40 left-1/3 h-80 w-80 rounded-full bg-violet-300/20 blur-3xl"></div>

        <div class="container-app relative grid items-center gap-12 py-16 lg:grid-cols-2 lg:py-24">
            <div class="text-white" data-aos="fade-up">

                {{-- Hero badge --}}
                <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-4 py-1.5 text-sm font-medium ring-1 ring-white/20 backdrop-blur">
                    <x-icon name="sparkles" class="h-4 w-4 text-amber-300" />
                    {{ __('home.hero.badge') }}
                </span>

                {{-- Hero heading --}}
                <h1 class="heading-1 mt-6">
                    {{ __('home.hero.title') }}<br>
                    <span class="text-amber-300">
                        {{ __('home.hero.highlight') }}
                    </span>
                </h1>

                <p class="mt-5 max-w-xl text-lg text-primary-100">
                    {{ __('home.hero.description') }}
                </p>

                {{-- Hero search --}}
                <form
                    action="{{ route('courses.index') }}"
                    method="GET"
                    role="search"
                    data-no-loading
                    class="mt-8 flex max-w-xl gap-2 rounded-2xl bg-white p-2 shadow-2xl dark:bg-slate-900 dark:ring-1 dark:ring-white/10"
                >
                    <label for="hero-search" class="sr-only">
                        {{ __('home.hero.search_label') }}
                    </label>

                    <x-icon
                        name="magnifying-glass"
                        class="ml-3 mt-3 h-5 w-5 text-slate-400"
                    />

                    <input
                        id="hero-search"
                        type="search"
                        name="q"
                        placeholder="{{ __('home.hero.search_placeholder') }}"
                        class="min-w-0 flex-1 border-0 bg-transparent px-1 text-ink placeholder:text-slate-400 focus:ring-0 dark:text-white dark:placeholder:text-slate-500"
                    >

                    <x-button>
                        {{ __('home.hero.search_button') }}
                    </x-button>
                </form>

                {{-- Popular keywords --}}
                <div class="mt-5 flex flex-wrap items-center gap-2 text-sm text-primary-100">
                    <span>{{ __('home.hero.popular') }}</span>

                    @foreach (['Laravel', 'Python', 'Figma', 'IELTS', 'Facebook Ads'] as $keyword)
                        <a
                            href="{{ route('courses.index', ['q' => $keyword]) }}"
                            class="rounded-full bg-white/10 px-3 py-1 ring-1 ring-white/20 transition hover:bg-white/20"
                        >
                            {{ $keyword }}
                        </a>
                    @endforeach
                </div>

                {{-- AI advisor button --}}
                @if (ai_enabled())
                    <button
                        type="button"
                        x-data
                        @click="$dispatch('open-ai-chat')"
                        class="mt-5 inline-flex items-center gap-2 rounded-full bg-white/15 px-4 py-2 text-sm font-semibold ring-1 ring-white/30 backdrop-blur transition hover:bg-white/25"
                    >
                        <x-icon name="sparkles" class="h-5 w-5" />
                        {{ __('home.hero.ai_button') }}
                    </button>
                @endif

                {{-- Statistics --}}
                <dl class="mt-10 grid max-w-lg grid-cols-3 gap-6">
                    @foreach ([
                        ['students', $stats['students']],
                        ['courses', $stats['courses']],
                        ['instructors', $stats['instructors']],
                    ] as [$labelKey, $value])
                        <div>
                            <dt class="text-sm text-primary-200">
                                {{ __('home.stats.' . $labelKey) }}
                            </dt>

                            <dd class="mt-1 text-3xl font-bold">
                                <span x-data x-count-up="{{ $value }}">
                                    {{ $value }}
                                </span>+
                            </dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            {{-- Hero illustration --}}
            <div class="relative hidden lg:block" data-aos="fade-left">
                <img
                    src="https://picsum.photos/seed/eduverse-hero/720/560"
                    alt="{{ __('home.hero.image_alt') }}"
                    class="w-full rounded-3xl object-cover shadow-2xl ring-8 ring-white/10"
                    width="720"
                    height="560"
                >

                <div class="absolute -left-8 bottom-10 flex items-center gap-3 rounded-2xl bg-white p-4 shadow-2xl">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                        <x-icon name="trophy" class="h-6 w-6" />
                    </span>

                    <div>
                        <p class="text-sm font-bold text-ink">
                            {{ __('home.certificate.title') }}
                        </p>

                        <p class="text-xs text-ink-muted">
                            {{ __('home.certificate.description') }}
                        </p>
                    </div>
                </div>

                <div class="absolute -right-6 top-10 rounded-2xl bg-white p-4 shadow-2xl">
                    <div class="flex -space-x-2">
                        @foreach ([12, 32, 47, 15] as $img)
                            <img
                                src="https://i.pravatar.cc/80?img={{ $img }}"
                                alt=""
                                class="h-9 w-9 rounded-full ring-2 ring-white"
                            >
                        @endforeach
                    </div>

                    <p class="mt-2 text-xs font-semibold text-ink">
                        {{ __('home.stats.students_count', [
                            'count' => number_format(
                                $stats['students'],
                                0,
                                app()->getLocale() === 'vi' ? ',' : '.',
                                app()->getLocale() === 'vi' ? '.' : ','
                            )
                        ]) }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ CATEGORIES ============ --}}
    <section class="container-app py-16 lg:py-20">
        <div
            class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end"
            data-aos="fade-up"
        >
            <div>
                <p class="font-semibold text-primary-600 dark:text-primary-400">
                    {{ __('home.categories.label') }}
                </p>

                <h2 class="heading-2 mt-2">
                    {{ __('home.categories.title') }}
                </h2>
            </div>

            <a
                href="{{ route('courses.index') }}"
                class="inline-flex items-center gap-1 font-semibold text-primary-600 hover:gap-2 dark:text-primary-400"
            >
                {{ __('home.categories.view_all') }}

                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>

        <div class="mt-10 grid grid-cols-2 gap-4 md:grid-cols-4">
            @foreach ($categories as $category)
                <a
                    href="{{ route('categories.show', $category->slug) }}"
                    data-aos="fade-up"
                    data-aos-delay="{{ ($loop->index % 4) * 60 }}"
                    class="card card-hover group flex items-center gap-4 p-5"
                >
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-primary-50 text-primary-600 transition group-hover:bg-brand-gradient group-hover:text-white dark:bg-primary-500/15 dark:text-primary-300">
                        <x-icon
                            :name="$category->icon ?? 'book-open'"
                            class="h-6 w-6"
                        />
                    </span>

                    <span class="min-w-0">
                        <span class="block truncate font-semibold">
                            {{ $category->name }}
                        </span>

                        <span class="text-sm text-muted">
                            {{ __('home.categories.course_count', [
                                'count' => $category->courses_total
                            ]) }}
                        </span>
                    </span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ============ PROMOTION BANNERS ============ --}}
    @if ($banners->isNotEmpty())
        <section class="container-app" data-aos="fade-up">
            <div
                x-data="{
                    i: 0,
                    n: {{ $banners->count() }},
                    timer: null,
                    start() {
                        this.timer = setInterval(
                            () => this.i = (this.i + 1) % this.n,
                            5000
                        )
                    },
                    go(k) {
                        this.i = k;
                        clearInterval(this.timer);
                        this.start()
                    }
                }"
                x-init="start()"
                class="relative overflow-hidden rounded-3xl"
                role="region"
                aria-roledescription="carousel"
                aria-label="{{ __('home.banner.carousel_label') }}"
            >
                @foreach ($banners as $k => $banner)
                    <div
                        x-show="i === {{ $k }}"
                        @if ($k > 0) x-cloak @endif
                        x-transition:enter="transition duration-500"
                        x-transition:enter-start="opacity-0"
                        x-transition:enter-end="opacity-100"
                        class="relative h-64 sm:h-72"
                    >
                        <img
                            src="{{ $banner->image_url }}"
                            alt=""
                            class="absolute inset-0 h-full w-full object-cover"
                            loading="lazy"
                        >

                        <div class="absolute inset-0 bg-gradient-to-r from-slate-900/90 via-slate-900/60 to-transparent"></div>

                        <div class="relative flex h-full max-w-xl flex-col justify-center p-8 text-white sm:p-12">
                            <h3 class="text-2xl font-bold sm:text-3xl">
                                {{ $banner->title }}
                            </h3>

                            @if ($banner->subtitle)
                                <p class="mt-3 text-slate-200">
                                    {{ $banner->subtitle }}
                                </p>
                            @endif

                            @if ($banner->link)
                                <x-button
                                    :href="url($banner->link)"
                                    variant="white"
                                    class="mt-6 self-start"
                                    icon-right="arrow-right"
                                >
                                    {{ $banner->button_text ?? __('home.banner.view_now') }}
                                </x-button>
                            @endif
                        </div>
                    </div>
                @endforeach

                <div class="absolute bottom-5 left-8 flex gap-2 sm:left-12">
                    @foreach ($banners as $k => $banner)
                        <button
                            type="button"
                            @click="go({{ $k }})"
                            class="h-2 rounded-full transition-all"
                            :class="i === {{ $k }} ? 'w-8 bg-white' : 'w-2 bg-white/50'"
                            aria-label="{{ __('home.banner.slide', ['number' => $k + 1]) }}"
                        ></button>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ============ AI PERSONALIZED RECOMMENDATIONS ============ --}}
    @if ($recommended->isNotEmpty())
        <section class="container-app pt-16 lg:pt-20" data-aos="fade-up">
            <div class="rounded-3xl bg-ai-gradient-soft p-6 ring-1 ring-violet-200/60 dark:ring-violet-500/20 sm:p-8">
                <div class="flex flex-wrap items-center gap-3">
                    <h2 class="heading-3">
                        {{ __('home.recommendations.title') }}
                    </h2>

                    <x-ai-badge />
                </div>

                <p class="mt-2 text-muted">
                    {{ __('home.recommendations.description') }}
                </p>

                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($recommended as $course)
                        <x-course-card
                            :course="$course"
                            :wishlisted="in_array($course->id, wishlist_ids())"
                        />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ============ FEATURED COURSES TABS ============ --}}
    <section
        class="container-app py-16 lg:py-20"
        x-data="{ tab: '{{ $tabs->keys()->first() }}' }"
    >
        <div data-aos="fade-up">
            <p class="font-semibold text-primary-600 dark:text-primary-400">
                {{ __('home.tabs.section_label') }}
            </p>

            <h2 class="heading-2 mt-2">
                {{ __('home.tabs.title') }}
            </h2>

            <p class="mt-3 max-w-2xl text-muted">
                {{ __('home.tabs.description') }}
            </p>
        </div>

        <div
            class="scrollbar-thin mt-8 flex gap-2 overflow-x-auto pb-2"
            role="tablist"
            aria-label="{{ __('home.tabs.filter_label') }}"
        >
            @foreach ($tabs as $key => $tab)
                <button
                    type="button"
                    role="tab"
                    @click="tab = '{{ $key }}'"
                    :aria-selected="(tab === '{{ $key }}').toString()"
                    class="shrink-0 rounded-full px-5 py-2 text-sm font-semibold transition"
                    :class="tab === '{{ $key }}'
                        ? 'bg-ink text-white shadow dark:bg-white dark:text-ink'
                        : 'bg-white text-slate-600 ring-1 ring-line hover:text-ink dark:bg-surface-dark-card dark:text-slate-300 dark:ring-line-dark'"
                >
                    @if (! empty($tab['label_key']))
                        {{ __($tab['label_key']) }}
                    @else
                        {{ $tab['label'] }}
                    @endif
                </button>
            @endforeach
        </div>

        @foreach ($tabs as $key => $tab)
            <div
                x-show="tab === '{{ $key }}'"
                @if (! $loop->first) x-cloak @endif
                role="tabpanel"
                class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4"
            >
                @foreach ($tab['courses'] as $course)
                    <x-course-card
                        :course="$course"
                        :wishlisted="in_array($course->id, wishlist_ids())"
                    />
                @endforeach
            </div>
        @endforeach
    </section>

    {{-- ============ WHY CHOOSE EDUVERSE ============ --}}
    <section class="bg-white py-16 dark:bg-surface-dark-card lg:py-20">
        <div class="container-app">
            <div class="mx-auto max-w-2xl text-center" data-aos="fade-up">
                <p class="font-semibold text-primary-600 dark:text-primary-400">
                    {{ __('home.why_us.label') }}
                </p>

                <h2 class="heading-2 mt-2">
                    {{ __('home.why_us.title') }}
                </h2>
            </div>

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['academic-cap', 'quality', 'indigo'],
                    ['clock', 'flexibility', 'amber'],
                    ['trophy', 'certificate', 'emerald'],
                    ['chat-bubble', 'discussion', 'rose'],
                ] as $i => [$icon, $featureKey, $color])

                    <div
                        class="card p-6 text-center"
                        data-aos="fade-up"
                        data-aos-delay="{{ $i * 80 }}"
                    >
                        <span
                            @class([
                                'mx-auto flex h-14 w-14 items-center justify-center rounded-2xl',
                                'bg-primary-50 text-primary-600 dark:bg-primary-500/15 dark:text-primary-300' => $color === 'indigo',
                                'bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-amber-300' => $color === 'amber',
                                'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-300' => $color === 'emerald',
                                'bg-rose-50 text-rose-600 dark:bg-rose-500/15 dark:text-rose-300' => $color === 'rose',
                            ])
                        >
                            <x-icon :name="$icon" class="h-7 w-7" />
                        </span>

                        <h3 class="mt-5 text-lg font-semibold">
                            {{ __('home.why_us.features.' . $featureKey . '.title') }}
                        </h3>

                        <p class="mt-2 text-sm leading-relaxed text-muted">
                            {{ __('home.why_us.features.' . $featureKey . '.description') }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ FEATURED INSTRUCTORS ============ --}}
    @if ($instructors->isNotEmpty())
        <section class="container-app py-16 lg:py-20">
            <div data-aos="fade-up">
                <p class="font-semibold text-primary-600 dark:text-primary-400">
                    {{ __('home.instructors.label') }}
                </p>

                <h2 class="heading-2 mt-2">
                    {{ __('home.instructors.title') }}
                </h2>
            </div>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($instructors as $instructor)
                    <a
                        href="{{ route('instructors.show', $instructor) }}"
                        class="card card-hover p-6 text-center"
                        data-aos="fade-up"
                        data-aos-delay="{{ $loop->index * 80 }}"
                    >
                        <x-avatar
                            :src="$instructor->avatar_url"
                            :name="$instructor->name"
                            size="xl"
                            class="mx-auto"
                        />

                        <h3 class="mt-4 font-semibold">
                            {{ $instructor->name }}
                        </h3>

                        <p class="mt-1 line-clamp-1 text-sm text-muted">
                            {{ $instructor->headline }}
                        </p>

                        <div class="mt-4 flex justify-center gap-4 border-t border-line pt-4 text-xs text-muted dark:border-line-dark">
                            <span class="flex items-center gap-1">
                                <x-icon name="star" solid class="h-4 w-4 text-accent" />

                                {{ number_format(
                                    (float) $instructor->rating,
                                    1,
                                    app()->getLocale() === 'vi' ? ',' : '.',
                                    app()->getLocale() === 'vi' ? '.' : ','
                                ) }}
                            </span>

                            <span class="flex items-center gap-1">
                                <x-icon name="users" class="h-4 w-4" />

                                {{ number_format(
                                    (int) $instructor->students_total,
                                    0,
                                    app()->getLocale() === 'vi' ? ',' : '.',
                                    app()->getLocale() === 'vi' ? '.' : ','
                                ) }}
                            </span>

                            <span class="flex items-center gap-1">
                                <x-icon name="rectangle-stack" class="h-4 w-4" />

                                {{ $instructor->courses_count }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ============ STUDENT TESTIMONIALS ============ --}}
    @if ($testimonials->isNotEmpty())
        <section class="bg-slate-900 py-16 text-white lg:py-20">
            <div
                class="container-app"
                x-data="{
                    i: 0,
                    n: {{ $testimonials->count() }},
                    perView() {
                        return window.innerWidth >= 1024
                            ? 3
                            : (window.innerWidth >= 640 ? 2 : 1)
                    },
                    max() {
                        return Math.max(0, this.n - this.perView())
                    },
                    next() {
                        this.i = this.i >= this.max() ? 0 : this.i + 1
                    },
                    prev() {
                        this.i = this.i <= 0 ? this.max() : this.i - 1
                    }
                }"
                x-init="setInterval(() => next(), 6000)"
                @resize.window="i = Math.min(i, max())"
            >
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <p class="font-semibold text-primary-300">
                            {{ __('home.testimonials.label') }}
                        </p>

                        <h2 class="heading-2 mt-2">
                            {{ __('home.testimonials.title') }}
                        </h2>
                    </div>

                    <div class="flex gap-2">
                        <button
                            type="button"
                            @click="prev()"
                            class="rounded-xl bg-white/10 p-3 hover:bg-white/20"
                            aria-label="{{ __('home.testimonials.previous') }}"
                        >
                            <x-icon name="chevron-left" />
                        </button>

                        <button
                            type="button"
                            @click="next()"
                            class="rounded-xl bg-white/10 p-3 hover:bg-white/20"
                            aria-label="{{ __('home.testimonials.next') }}"
                        >
                            <x-icon name="chevron-right" />
                        </button>
                    </div>
                </div>

                <div class="mt-10 overflow-hidden">
                    <div
                        class="flex transition-transform duration-500"
                        :style="`transform: translateX(-${i * (100 / perView())}%)`"
                    >
                        @foreach ($testimonials as $review)
                            <figure class="w-full shrink-0 px-3 sm:w-1/2 lg:w-1/3">
                                <div class="flex h-full flex-col rounded-2xl bg-white/5 p-6 ring-1 ring-white/10">
                                    <x-rating-stars
                                        :rating="$review->rating"
                                        :show-value="false"
                                    />

                                    <blockquote class="mt-4 flex-1 leading-relaxed text-slate-200">
                                        “{{ $review->comment }}”
                                    </blockquote>

                                    <figcaption class="mt-6 flex items-center gap-3">
                                        <x-avatar
                                            :src="$review->user->avatar_url"
                                            :name="$review->user->name"
                                        />

                                        <div class="min-w-0">
                                            <p class="font-semibold">
                                                {{ $review->user->name }}
                                            </p>

                                            <a
                                                href="{{ route('courses.show', $review->course->slug) }}"
                                                class="line-clamp-1 text-sm text-slate-400 hover:text-white"
                                            >
                                                {{ $review->course->title }}
                                            </a>
                                        </div>
                                    </figcaption>
                                </div>
                            </figure>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- AI advisor --}}
    @if (ai_enabled())
        @include('frontend.partials.ai-advisor')
    @endif

    {{-- ============ INSTRUCTOR CTA ============ --}}
    <section class="container-app py-16 lg:py-20">
        <div
            class="relative overflow-hidden rounded-3xl bg-brand-gradient px-8 py-12 text-white sm:px-12 lg:flex lg:items-center lg:justify-between lg:gap-12"
            data-aos="fade-up"
        >
            <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full bg-white/10 blur-2xl"></div>

            <div class="relative max-w-2xl">
                <h2 class="heading-2">
                    {{ __('home.cta.title') }}
                </h2>

                <p class="mt-3 text-lg text-primary-100">
                    {{ __('home.cta.description') }}
                </p>
            </div>

            <x-button
                :href="route('become-instructor')"
                variant="white"
                size="lg"
                icon-right="arrow-right"
                class="relative mt-8 shrink-0 lg:mt-0"
            >
                {{ __('home.cta.button') }}
            </x-button>
        </div>
    </section>

</x-app-layout>
