{{-- My courses page (/my-courses). --}}
@php
    $pageBreadcrumb = [
        __('my_courses.title') => null,
    ];
@endphp

<x-app-layout :title="__('my_courses.title')">
    <x-page-header
        :title="__('my_courses.title')"
        icon="book-open"
        :breadcrumb="$pageBreadcrumb"
        :subtitle="__('my_courses.subtitle')"
    >
        <x-slot:actions>
            <x-button
                href="{{ route('certificates.index') }}"
                variant="outline"
                size="sm"
                icon="trophy"
            >
                {{ __('my_courses.certificate_button') }}
            </x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="container-app py-8 lg:py-10">
        <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <nav class="scrollbar-thin -mx-4 flex gap-2 overflow-x-auto px-4 pb-1" aria-label="{{ __('my_courses.tabs.aria') }}">
                @foreach ($tabs as $key => $label)

        @php
            $active = $tab === $key;

            $tabHref = route('student.my-courses', [
                'tab' => $key,
            ]);

            $tabClass = $active
                ? 'bg-primary-600 text-white shadow-sm'
                : 'bg-white text-slate-600 ring-1 ring-line hover:text-primary-700 dark:bg-surface-dark-card dark:text-slate-300 dark:ring-line-dark';
        @endphp

        <a
            href="{{ $tabHref }}"
            aria-current="{{ $active ? 'page' : 'false' }}"
            class="flex shrink-0 items-center gap-2 rounded-full px-4 py-2 text-sm font-medium transition {{ $tabClass }}"
        >
            {{ __('my_courses.tabs.'.$key) }}

            <span class="rounded-full px-1.5 text-xs {{ $active ? 'bg-white/20' : 'bg-slate-100 dark:bg-slate-800' }}">
                {{ $counts[$key] }}
            </span>
        </a>

    @endforeach
</nav>
            </nav>

            <form method="GET" class="relative w-full md:w-72" role="search">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <label for="my-search" class="sr-only">{{ __('my_courses.search.aria') }}</label>
                <x-icon name="magnifying-glass" class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                <input id="my-search" name="q" value="{{ $search }}" placeholder="{{ __('my_courses.search.placeholder') }}" class="form-control pl-10">
            </form>
        </div>

        @if ($items->isEmpty())
            <div class="card">
                @if ($search)
                    <x-empty-state icon="magnifying-glass"
                                   :title="__('my_courses.empty.search_title')"
                                   :description="__('my_courses.empty.search_description', ['query' => $search])"
                                   :action="__('my_courses.search.clear')"
                                   :href="route('student.my-courses', ['tab' => $tab])" />
                @elseif ($tab === 'completed')
                    <x-empty-state icon="trophy"
                                   :title="__('my_courses.empty.completed_title')"
                                   :description="__('my_courses.empty.completed_description')"
                                   :action="__('my_courses.empty.continue_learning')"
                                   :href="route('student.my-courses')" />
                @elseif ($tab === 'wishlist')
                    <x-empty-state icon="heart"
                                   :title="__('my_courses.empty.wishlist_title')"
                                   :action="__('my_courses.empty.explore')"
                                   :href="route('courses.index')" />
                @else
                    <x-empty-state icon="book-open"
                                   :title="__('my_courses.empty.learning_title')"
                                   :description="__('my_courses.empty.learning_description')"
                                   :action="__('my_courses.empty.explore')"
                                   :href="route('courses.index')" />
                @endif
            </div>
        @elseif ($tab === 'wishlist')
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($items as $course)
                    <x-course-card :course="$course" :wishlisted="true" :popup="false" />
                @endforeach
            </div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($items as $enrollment)
                    @php
                        $course = $enrollment->course;
                        $certCode = $certificateCourseIds[$course->id] ?? null;
                    @endphp
                    <article class="card card-hover flex flex-col overflow-hidden">
                        <a href="{{ route('learn.show', $course) }}" class="group relative block aspect-video overflow-hidden bg-slate-100 dark:bg-slate-800">
                            <img src="{{ $course->thumbnail_url }}" alt="{{ __('my_courses.course.cover_alt', ['title' => $course->title]) }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            <span class="absolute inset-0 flex items-center justify-center bg-slate-900/0 opacity-0 transition group-hover:bg-slate-900/40 group-hover:opacity-100">
                                <span class="flex h-14 w-14 items-center justify-center rounded-full bg-white text-primary-600 shadow-xl">
                                    <svg viewBox="0 0 24 24" class="ml-1 h-6 w-6" fill="currentColor" aria-hidden="true"><path d="M8 5.14v13.72a1 1 0 0 0 1.5.86l11.1-6.86a1 1 0 0 0 0-1.72L9.5 4.28A1 1 0 0 0 8 5.14Z" /></svg>
                                </span>
                            </span>
                            @if ($certCode)
                                <span class="absolute left-3 top-3 flex items-center gap-1 rounded-lg bg-accent px-2 py-1 text-[11px] font-bold uppercase text-amber-950 shadow">
                                    <x-icon name="trophy" class="h-3.5 w-3.5" /> {{ __('my_courses.course.certificate_badge') }}
                                </span>
                            @endif
                        </a>

                        <div class="flex flex-1 flex-col p-4">
                            <h2 class="line-clamp-2 min-h-[2.75rem] font-semibold leading-snug">
                                <a href="{{ route('learn.show', $course) }}" class="hover:text-primary-600 dark:hover:text-primary-400">{{ $course->title }}</a>
                            </h2>
                            <p class="mt-1 truncate text-sm text-muted">{{ $course->instructor?->name }}</p>

                            <div class="mt-4">
                                <x-progress-bar :value="$enrollment->progress_percent" :show-value="false" />
                                <p class="mt-1.5 flex justify-between gap-2 text-xs text-muted">
                                    <span>{{ __('my_courses.course.progress', ['percent' => $enrollment->progress_percent]) }}</span>
                                    <span>{{ __('my_courses.course.last_updated', ['time' => $enrollment->updated_at->diffForHumans()]) }}</span>
                                </p>
                            </div>
                            @if ($enrollment->lastLesson && $enrollment->progress_percent < 100)
                                <p class="mt-2 line-clamp-1 text-xs text-muted">{{ __('my_courses.course.current_lesson', ['lesson' => $enrollment->lastLesson->title]) }}</p>
                            @endif

                            <div class="mt-auto flex gap-2 pt-4">
                                <x-button :href="route('learn.show', $course)" size="sm" block :variant="$enrollment->progress_percent >= 100 ? 'outline' : 'primary'"
                                          :icon="$enrollment->progress_percent > 0 ? 'play-circle' : 'academic-cap'">
                                    {{ $enrollment->progress_percent >= 100
                                        ? __('my_courses.course.actions.review')
                                        : ($enrollment->progress_percent > 0
                                            ? __('my_courses.course.actions.continue')
                                            : __('my_courses.course.actions.start')) }}
                                </x-button>
                                @if ($certCode)
                                    <x-button :href="route('certificates.show', $certCode)" size="sm" variant="secondary" icon="trophy"
                                              :aria-label="__('my_courses.course.certificate_aria')" />
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        <div class="mt-10">{{ $items->links() }}</div>
    </div>
</x-app-layout>
