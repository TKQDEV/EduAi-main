{{-- Khoá học của tôi (/my-courses) --}}
<x-app-layout title="Khoá học của tôi">
    <x-page-header title="Khoá học của tôi" icon="book-open" :breadcrumb="['Khoá học của tôi' => null]"
                   subtitle="Tiếp tục hành trình học tập của bạn">
        <x-slot:actions>
            <x-button :href="route('certificates.index')" variant="outline" size="sm" icon="trophy">Chứng chỉ của tôi</x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="container-app py-8 lg:py-10">
        <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <nav class="scrollbar-thin -mx-4 flex gap-2 overflow-x-auto px-4 pb-1" aria-label="Lọc khoá học">
                @foreach ($tabs as $key => $label)
                    @php $active = $tab === $key; @endphp
                    <a href="{{ route('student.my-courses', ['tab' => $key]) }}" @if ($active) aria-current="page" @endif
                       class="flex shrink-0 items-center gap-2 rounded-full px-4 py-2 text-sm font-medium transition
                              {{ $active ? 'bg-primary-600 text-white shadow-sm' : 'bg-white text-slate-600 ring-1 ring-line hover:text-primary-700 dark:bg-surface-dark-card dark:text-slate-300 dark:ring-line-dark' }}">
                        {{ $label }}
                        <span class="rounded-full px-1.5 text-xs {{ $active ? 'bg-white/20' : 'bg-slate-100 dark:bg-slate-800' }}">{{ $counts[$key] }}</span>
                    </a>
                @endforeach
            </nav>

            <form method="GET" class="relative w-full md:w-72" role="search">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <label for="my-search" class="sr-only">Tìm trong khoá học của tôi</label>
                <x-icon name="magnifying-glass" class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                <input id="my-search" name="q" value="{{ $search }}" placeholder="Tìm khoá học..." class="form-control pl-10">
            </form>
        </div>

        @if ($items->isEmpty())
            <div class="card">
                @if ($search)
                    <x-empty-state icon="magnifying-glass" title="Không tìm thấy khoá học phù hợp" :description="'Không có kết quả cho “'.$search.'”.'"
                                   action="Xoá tìm kiếm" :href="route('student.my-courses', ['tab' => $tab])" />
                @elseif ($tab === 'completed')
                    <x-empty-state icon="trophy" title="Bạn chưa hoàn thành khoá học nào"
                                   description="Hoàn thành 100% bài học và đạt các bài trắc nghiệm để nhận chứng chỉ."
                                   action="Tiếp tục học" :href="route('student.my-courses')" />
                @elseif ($tab === 'wishlist')
                    <x-empty-state icon="heart" title="Chưa có khoá học yêu thích" action="Khám phá ngay" :href="route('courses.index')" />
                @else
                    <x-empty-state icon="book-open" title="Bạn chưa có khoá học nào"
                                   description="Hàng trăm khoá học chất lượng đang chờ bạn khám phá."
                                   action="Khám phá ngay" :href="route('courses.index')" />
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
                            <img src="{{ $course->thumbnail_url }}" alt="Ảnh bìa khoá học {{ $course->title }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            <span class="absolute inset-0 flex items-center justify-center bg-slate-900/0 opacity-0 transition group-hover:bg-slate-900/40 group-hover:opacity-100">
                                <span class="flex h-14 w-14 items-center justify-center rounded-full bg-white text-primary-600 shadow-xl">
                                    <svg viewBox="0 0 24 24" class="ml-1 h-6 w-6" fill="currentColor" aria-hidden="true"><path d="M8 5.14v13.72a1 1 0 0 0 1.5.86l11.1-6.86a1 1 0 0 0 0-1.72L9.5 4.28A1 1 0 0 0 8 5.14Z" /></svg>
                                </span>
                            </span>
                            @if ($certCode)
                                <span class="absolute left-3 top-3 flex items-center gap-1 rounded-lg bg-accent px-2 py-1 text-[11px] font-bold uppercase text-amber-950 shadow">
                                    <x-icon name="trophy" class="h-3.5 w-3.5" /> Có chứng chỉ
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
                                <p class="mt-1.5 flex justify-between text-xs text-muted">
                                    <span>{{ $enrollment->progress_percent }}% hoàn thành</span>
                                    <span>{{ $enrollment->updated_at->diffForHumans() }}</span>
                                </p>
                            </div>
                            @if ($enrollment->lastLesson && $enrollment->progress_percent < 100)
                                <p class="mt-2 line-clamp-1 text-xs text-muted">Đang học: {{ $enrollment->lastLesson->title }}</p>
                            @endif

                            <div class="mt-auto flex gap-2 pt-4">
                                <x-button :href="route('learn.show', $course)" size="sm" block :variant="$enrollment->progress_percent >= 100 ? 'outline' : 'primary'"
                                          :icon="$enrollment->progress_percent > 0 ? 'play-circle' : 'academic-cap'">
                                    {{ $enrollment->progress_percent >= 100 ? 'Ôn tập' : ($enrollment->progress_percent > 0 ? 'Tiếp tục học' : 'Bắt đầu học') }}
                                </x-button>
                                @if ($certCode)
                                    <x-button :href="route('certificates.show', $certCode)" size="sm" variant="secondary" icon="trophy" aria-label="Xem chứng chỉ" />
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
