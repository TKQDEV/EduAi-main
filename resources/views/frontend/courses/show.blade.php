{{-- Trang chi tiết khoá học --}}
@php
    use App\Models\Lesson;

    $instructor = $course->instructor;
    $lessonsTotal = $course->sections->sum(fn ($s) => $s->lessons->count());
    $documentsTotal = $course->sections->sum(fn ($s) => $s->lessons->where('type', 'document')->count());
    $isOwner = auth()->id() === $course->instructor_id;
    $saleActive = $course->is_on_sale && $course->sale_ends_at?->isFuture();
    $introEmbed = $course->intro_video ? 'https://www.youtube.com/embed/'.Lesson::youtubeId($course->intro_video).'?autoplay=1&rel=0' : null;

    $breadcrumb = [__('course.detail.breadcrumb_courses') => route('courses.index')];
    if ($course->category?->parent) {
        $breadcrumb[$course->category->parent->name] = route('categories.show', $course->category->parent->slug);
    }
    if ($course->category) {
        $breadcrumb[$course->category->name] = route('categories.show', $course->category->slug);
    }
    $breadcrumb[$course->title] = null;

    $numberLocale = app()->getLocale() === 'vi'
    ? ['decimal' => ',', 'thousands' => '.']
    : ['decimal' => '.', 'thousands' => ','];

$formatNumber = fn ($value, $precision = 0) => number_format(
    (float) $value,
    $precision,
    $numberLocale['decimal'],
    $numberLocale['thousands']
);
@endphp

<x-app-layout :title="$course->title" :description="$course->short_description" :og-image="$course->thumbnail_url" og-type="product">
    @push('head')
        {{-- Dữ liệu có cấu trúc cho Google (SEO) --}}
        <script type="application/ld+json">
            {!! json_encode(array_filter([
                '@context' => 'https://schema.org',
                '@type' => 'Course',
                'name' => $course->title,
                'description' => $course->short_description,
                'image' => $course->thumbnail_url,
                'inLanguage' => 'vi',
                'provider' => ['@type' => 'Organization', 'name' => setting('site_name', config('app.name', 'EduVerse')), 'sameAs' => url('/')],
                'offers' => ['@type' => 'Offer', 'price' => $course->final_price, 'priceCurrency' => 'VND', 'category' => $course->is_free ? 'Free' : 'Paid'],
                'aggregateRating' => $course->reviews_count ? ['@type' => 'AggregateRating', 'ratingValue' => $course->rating_avg, 'ratingCount' => $course->reviews_count] : null,
            ]), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
        </script>
    @endpush

    <div x-data="{
            videoSrc: '', videoTitle: '',
            play(src, title) { this.videoSrc = src; this.videoTitle = title; $dispatch('open-modal', 'video-preview') }
         }"
         @modal-closed.window="if ($event.detail === 'video-preview') videoSrc = ''">

        {{-- Khoá học chưa xuất bản: chỉ chủ khoá / admin xem được --}}
        @unless ($course->isPublished())
            <div class="bg-amber-50 text-amber-800 dark:bg-amber-500/10 dark:text-amber-300">
                <div class="container-app flex items-center gap-2 py-3 text-sm font-medium">
                    <x-icon name="eye" class="h-5 w-5" />
                    {{ __('course.detail.preview_notice', ['status' => $course->status_label]) }}
                </div>
            </div>
        @endunless

        {{-- ============ BANNER TỐI ============ --}}
        <section class="bg-slate-900 text-white">
            <div class="container-app py-10 lg:py-14">
                <div class="lg:max-w-[calc(100%-26rem)]">
                    <x-breadcrumb dark :items="$breadcrumb" />

                    <div class="mt-5 flex flex-wrap gap-2">
                        @if ($course->is_bestseller) <span class="rounded-lg bg-accent px-2.5 py-1 text-xs font-bold uppercase text-amber-950">{{ __('course.badges.bestseller') }}</span> @endif
                        @if ($course->is_new) <span class="rounded-lg bg-success px-2.5 py-1 text-xs font-bold uppercase text-white">{{ __('course.badges.new') }}</span> @endif
                        <span class="rounded-lg bg-white/10 px-2.5 py-1 text-xs font-semibold">{{ __('course.levels.' . $course->level) }}</span>
                    </div>

                    <h1 class="mt-4 text-3xl font-bold leading-tight lg:text-4xl">{{ $course->title }}</h1>
                    <p class="mt-4 text-lg text-slate-300">{{ $course->short_description }}</p>

                    <div class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm">
                        @if ($course->reviews_count)
                            <a href="#reviews" class="flex items-center gap-1.5">
                                <x-rating-stars :rating="$course->rating_avg" />
                                <span class="text-primary-200 underline">({{ __('course.detail.review_count', ['count' => $formatNumber($course->reviews_count)]) }})</span>
                            </a>
                        @else
                            <span class="text-slate-400">{{ __('course.detail.no_reviews_yet') }}</span>
                        @endif
                        <span class="flex items-center gap-1.5 text-slate-300"><x-icon name="users" class="h-4 w-4" /> {{ __('course.detail.students_count', ['count' => $formatNumber($course->students_count)]) }}</span>
                    </div>

                    <p class="mt-4 text-sm text-slate-300">
                        {{ __('course.detail.instructor_prefix') }}
                        <a href="{{ route('instructors.show', $instructor) }}" class="font-semibold text-primary-200 underline hover:text-white">{{ $instructor->name }}</a>
                    </p>

                    <div class="mt-3 flex flex-wrap gap-x-5 gap-y-2 text-sm text-slate-300">
                        <span class="flex items-center gap-1.5"><x-icon name="clock" class="h-4 w-4" /> {{ __('course.detail.last_updated', ['date' => $course->updated_at->format('m/Y')]) }}</span>
                        <span class="flex items-center gap-1.5"><x-icon name="globe" class="h-4 w-4" /> {{ $course->language }}</span>
                    </div>
                </div>
            </div>
        </section>

        <div class="container-app relative pb-24 lg:pb-16">
            <div class="lg:grid lg:grid-cols-[1fr_24rem] lg:gap-10">
                {{-- ============ CỘT NỘI DUNG ============ --}}
                <div class="min-w-0 space-y-10 pt-10">
                    {{-- Bạn sẽ học được gì --}}
                    @if ($course->what_you_learn)
                        <section class="card p-6 lg:p-8">
                            <h2 class="heading-3">{{ __('course.detail.learning_outcomes') }}</h2>
                            <ul class="mt-5 grid gap-3 sm:grid-cols-2">
                                @foreach ($course->what_you_learn as $item)
                                    <li class="flex gap-3 text-sm">
                                        <x-icon name="check" class="mt-0.5 h-5 w-5 text-success" />
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    {{-- Giáo trình --}}
                    <section x-data="{ openAll: false, opened: [0] }">
                        <div class="flex flex-wrap items-end justify-between gap-2">
                            <div>
                                <h2 class="heading-3">{{ __('course.detail.curriculum') }}</h2>
                                <p class="mt-1 text-sm text-muted">
                                    {{ __('course.detail.curriculum_summary', [
                                        'sections' => $formatNumber($course->sections->count()),
                                        'lessons' => $formatNumber($lessonsTotal),
                                        'duration' => format_duration($course->total_duration),
                                    ]) }}
                                </p>
                            </div>
                            <button type="button" class="text-sm font-semibold text-primary-600 dark:text-primary-400"
                                    @click="openAll = !openAll; opened = openAll ? [...Array({{ $course->sections->count() }}).keys()] : []"
                                    x-text="openAll ? @js(__('course.detail.collapse_all')) : @js(__('course.detail.expand_all'))"></button>
                        </div>

                        <div class="card mt-4 divide-y divide-line overflow-hidden dark:divide-line-dark">
                            @foreach ($course->sections as $si => $section)
                                <div>
                                    <button type="button" class="flex w-full items-center gap-3 bg-slate-50 px-5 py-4 text-left hover:bg-slate-100 dark:bg-slate-900/40 dark:hover:bg-slate-800/60"
                                            @click="opened.includes({{ $si }}) ? opened = opened.filter(i => i !== {{ $si }}) : opened.push({{ $si }})"
                                            :aria-expanded="opened.includes({{ $si }}).toString()">
                                        <x-icon name="chevron-down" class="h-4 w-4 transition" x-bind:class="opened.includes({{ $si }}) && 'rotate-180'" />
                                        <span class="flex-1 font-semibold">{{ $section->title }}</span>
                                        <span class="hidden text-sm text-muted sm:block">{{ __('course.detail.section_lessons', ['count' => $formatNumber($section->lessons->count())]) }}</span>
                                    </button>
                                    <ul x-show="opened.includes({{ $si }})" x-collapse @if ($si > 0) x-cloak @endif>
                                        @foreach ($section->lessons as $lesson)
                                            <li class="flex items-center gap-3 px-5 py-3 text-sm">
                                                <x-icon :name="$lesson->icon" class="h-4 w-4 text-muted" />
                                                @if ($lesson->is_preview && $lesson->type === 'video')
                                                    <button type="button" class="flex-1 text-left text-primary-600 underline-offset-2 hover:underline dark:text-primary-400"
                                                            @click="play(@js($lesson->embed_url.'?autoplay=1&rel=0'), @js($lesson->title))">{{ $lesson->title }}</button>
                                                    <x-badge color="indigo" size="xs">{{ __('course.detail.preview') }}</x-badge>
                                                @else
                                                    <span class="flex-1">{{ $lesson->title }}</span>
                                                    @unless ($isEnrolled) <x-icon name="lock-closed" class="h-4 w-4 text-slate-300 dark:text-slate-600" /> @endunless
                                                @endif
                                                <span class="w-14 text-right text-xs text-muted">
                                                    {{ $lesson->type === 'quiz' ? __('course.detail.quiz') : format_duration($lesson->duration, false) }}
                                                </span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    {{-- Yêu cầu --}}
                    @if ($course->requirements)
                        <section>
                            <h2 class="heading-3">{{ __('course.detail.requirements') }}</h2>
                            <ul class="mt-4 space-y-2">
                                @foreach ($course->requirements as $item)
                                    <li class="flex gap-3 text-sm"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-primary-500"></span>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    {{-- Mô tả (HTML đã được làm sạch chống XSS) --}}
                    @if ($course->description)
                        <section x-data="{ expanded: false }">
                            <h2 class="heading-3">{{ __('course.detail.description') }}</h2>
                            <div class="relative mt-4 overflow-hidden" :class="expanded ? '' : 'max-h-72'">
                                <div class="prose prose-slate max-w-none dark:prose-invert prose-headings:font-semibold">{!! $course->description_html !!}</div>
                                <div x-show="!expanded" class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-surface dark:from-surface-dark"></div>
                            </div>
                            <button type="button" @click="expanded = !expanded" class="mt-3 flex items-center gap-1 text-sm font-semibold text-primary-600 dark:text-primary-400">
                                <span x-text="expanded ? @js(__('course.detail.show_less')) : @js(__('course.detail.show_more'))"></span>
                                <x-icon name="chevron-down" class="h-4 w-4 transition" x-bind:class="expanded && 'rotate-180'" />
                            </button>
                        </section>
                    @endif

                    {{-- Giảng viên --}}
                    <section>
                        <h2 class="heading-3">{{ __('course.detail.instructor') }}</h2>
                        <div class="card mt-4 p-6">
                            <div class="flex flex-col gap-5 sm:flex-row">
                                <a href="{{ route('instructors.show', $instructor) }}" class="shrink-0">
                                    <x-avatar :src="$instructor->avatar_url" :name="$instructor->name" size="xl" />
                                </a>
                                <div class="min-w-0">
                                    <a href="{{ route('instructors.show', $instructor) }}" class="text-lg font-semibold hover:text-primary-600">{{ $instructor->name }}</a>
                                    <p class="text-sm text-muted">{{ $instructor->headline }}</p>
                                    <div class="mt-3 flex flex-wrap gap-x-5 gap-y-1 text-sm">
                                        <span class="flex items-center gap-1.5"><x-icon name="star" solid class="h-4 w-4 text-accent" /> {{ $formatNumber($instructor->rating, 1) }} {{ __('course.detail.instructor_rating') }}</span>
                                        <span class="flex items-center gap-1.5"><x-icon name="chat-bubble" class="h-4 w-4 text-muted" /> {{ __('course.detail.instructor_reviews', ['count' => $formatNumber($instructor->reviews_total)]) }}</span>
                                        <span class="flex items-center gap-1.5"><x-icon name="users" class="h-4 w-4 text-muted" /> {{ __('course.detail.instructor_students', ['count' => $formatNumber($instructor->students_total)]) }}</span>
                                        <span class="flex items-center gap-1.5"><x-icon name="rectangle-stack" class="h-4 w-4 text-muted" /> {{ __('course.detail.instructor_courses', ['count' => $formatNumber($instructor->courses_count)]) }}</span>
                                    </div>
                                    @if ($instructor->bio)
                                        <p class="mt-4 text-sm leading-relaxed text-muted">{{ $instructor->bio }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Đánh giá --}}
                    <section id="reviews" class="scroll-mt-24">
                        <h2 class="heading-3">{{ __('course.detail.student_reviews') }}</h2>
                        @if ($canRate)
                            <div class="card mt-4 p-6"><x-review-form :course="$course" :review="$myReview" /></div>
                        @endif
                        @if ($course->reviews_count)
                            <div class="card mt-4 flex flex-col gap-8 p-6 sm:flex-row sm:items-center">
                                <div class="text-center sm:w-40">
                                    <p class="text-5xl font-bold text-amber-500">{{ $formatNumber($course->rating_avg, 1) }}</p>
                                    <x-rating-stars :rating="$course->rating_avg" :show-value="false" class="mt-2 justify-center" />
                                    <p class="mt-1 text-sm text-muted">{{ __('course.detail.review_count', ['count' => $formatNumber($course->reviews_count)]) }}</p>
                                </div>
                                <ul class="flex-1 space-y-2">
                                    @foreach ($distribution as $star => $row)
                                        <li class="flex items-center gap-3 text-sm">
                                            <span class="flex w-12 items-center gap-1">{{ $star }} <x-icon name="star" solid class="h-4 w-4 text-accent" /></span>
                                            <div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700" role="img" aria-label="{{ __('course.detail.rating_distribution_aria', ['percent' => $row['percent'], 'rating' => $star]) }}">
                                                <div class="h-2 rounded-full bg-accent" style="width: {{ $row['percent'] }}%"></div>
                                            </div>
                                            <span class="w-10 text-right text-muted">{{ $row['percent'] }}%</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="mt-6 grid gap-4 md:grid-cols-2">
                                @foreach ($reviews as $review)
                                    <article class="card p-5">
                                        <div class="flex items-center gap-3">
                                            <x-avatar :src="$review->user->avatar_url" :name="$review->user->name" />
                                            <div>
                                                <p class="font-semibold">{{ $review->user->name }}</p>
                                                <div class="flex items-center gap-2">
                                                    <x-rating-stars :rating="$review->rating" :show-value="false" size="xs" />
                                                    <time class="text-xs text-muted" datetime="{{ $review->created_at->toIso8601String() }}">{{ $review->created_at->diffForHumans() }}</time>
                                                </div>
                                            </div>
                                        </div>
                                        @if ($review->comment)
                                            <p class="mt-3 text-sm leading-relaxed text-slate-700 dark:text-slate-300">{{ $review->comment }}</p>
                                        @endif
                                    </article>
                                @endforeach
                            </div>
                        @else
                            <div class="card mt-4">
                                <x-empty-state compact icon="star" :title="__('course.detail.empty_reviews_title')" :description="__('course.detail.empty_reviews_description')" />
                            </div>
                        @endif
                    </section>
                </div>

                {{-- ============ THẺ MUA HÀNG (STICKY) ============ --}}
                <aside class="lg:-mt-72">
                    <div class="card mt-8 overflow-hidden shadow-2xl lg:sticky lg:top-24 lg:mt-0" x-data="wishlist({{ $course->id }}, @js($inWishlist))">
                        {{-- Video giới thiệu --}}
                        <button type="button" class="group relative block aspect-video w-full overflow-hidden bg-slate-900"
                                @if ($introEmbed) @click="play(@js($introEmbed), @js(__('course.detail.watch_intro')))" @endif
                                aria-label="{{ __('course.detail.watch_intro_aria') }}">
                            <img src="{{ $course->thumbnail_url }}" alt="{{ __('course.detail.course_cover_alt', ['title' => $course->title]) }}" class="h-full w-full object-cover opacity-80 transition group-hover:scale-105">
                            @if ($introEmbed)
                                <span class="absolute inset-0 flex flex-col items-center justify-center gap-2 bg-gradient-to-t from-slate-900/80 to-transparent text-white">
                                    <span class="flex h-16 w-16 items-center justify-center rounded-full bg-white text-primary-600 shadow-xl transition group-hover:scale-110">
                                        <svg viewBox="0 0 24 24" class="ml-1 h-7 w-7" fill="currentColor" aria-hidden="true"><path d="M8 5.14v13.72a1 1 0 0 0 1.5.86l11.1-6.86a1 1 0 0 0 0-1.72L9.5 4.28A1 1 0 0 0 8 5.14Z" /></svg>
                                    </span>
                                    <span class="text-sm font-semibold">{{ __('course.detail.watch_intro') }}</span>
                                </span>
                            @endif
                        </button>

                        <div class="p-6">
                            <x-price :price="$course->price" :sale="$course->is_on_sale ? $course->sale_price : null" size="xl" show-percent />

                            @if ($saleActive)
                                <div x-data="countdown(@js($course->sale_ends_at->toIso8601String()))" x-show="!done"
                                     class="mt-3 flex items-center gap-2 rounded-xl bg-rose-50 px-3 py-2 text-sm text-rose-700 dark:bg-rose-500/10 dark:text-rose-300">
                                    <x-icon name="clock" class="h-4 w-4" />
                                    <span>{{ __('course.detail.offer_ends_in') }}</span>
                                        <strong class="tabular-nums">
                                            <span x-text="d"></span> {{ __('course.detail.days') }}
                                            <span x-text="pad(h)"></span>:<span x-text="pad(m)"></span>:<span x-text="pad(s)"></span>
                                        </strong>
                                    
                                </div>
                            @endif

                            <div class="mt-5 space-y-3">
                                @if ($isEnrolled)
                                    <x-button :href="route('learn.show', $course)" size="lg" block icon="play-circle">{{ __('course.detail.start_learning') }}</x-button>
                                    <p class="text-center text-sm text-success">{{ __('course.detail.already_enrolled') }}</p>
                                @elseif ($isOwner)
                                    <x-button :href="route('instructor.courses.edit', $course)" size="lg" block icon="pencil">{{ __('course.detail.edit_course') }}</x-button>
                                @elseif ($course->is_free)
                                    <form method="POST" action="{{ route('courses.enroll', $course) }}">
                                        @csrf
                                        <x-button size="lg" block icon="academic-cap">{{ __('course.detail.enroll_free') }}</x-button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('cart.store') }}">
                                        @csrf
                                        <input type="hidden" name="course_id" value="{{ $course->id }}">
                                        <input type="hidden" name="buy_now" value="1">
                                        <x-button size="lg" block>{{ __('course.detail.buy_now') }}</x-button>
                                    </form>
                                    <div class="flex gap-2">
                                        @if ($inCart)
                                            <x-button :href="route('cart.index')" variant="outline" block icon="shopping-cart">{{ __('course.detail.view_cart') }}</x-button>
                                        @else
                                            <form method="POST" action="{{ route('cart.store') }}" class="flex-1">
                                                @csrf
                                                <input type="hidden" name="course_id" value="{{ $course->id }}">
                                                <x-button variant="outline" block icon="shopping-cart">{{ __('course.detail.add_to_cart') }}</x-button>
                                            </form>
                                        @endif
                                        <button type="button" @click="toggle()" :aria-pressed="wish.toString()" aria-label="{{ __('course.wishlist.toggle', ['title' => $course->title]) }}"
                                                class="flex h-[46px] w-[46px] shrink-0 items-center justify-center rounded-xl border border-line transition hover:border-rose-300 dark:border-line-dark"
                                                :class="wish ? 'text-danger' : 'text-slate-500'">
                                            <svg viewBox="0 0 24 24" class="h-5 w-5" stroke="currentColor" stroke-width="1.8" :fill="wish ? 'currentColor' : 'none'" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" /></svg>
                                        </button>
                                    </div>
                                    <p class="text-center text-xs text-muted">{{ __('course.detail.secure_payment') }}</p>
                                @endif
                            </div>

                            <div class="mt-6 border-t border-line pt-5 dark:border-line-dark">
                                <p class="font-semibold">{{ __('course.detail.includes') }}</p>
                                <ul class="mt-3 space-y-2.5 text-sm">
                                    <li class="flex items-center gap-3"><x-icon name="play-circle" class="h-5 w-5 text-muted" /> {{ __('course.detail.on_demand_videos', ['duration' => format_duration($course->total_duration)]) }}</li>
                                    <li class="flex items-center gap-3"><x-icon name="book-open" class="h-5 w-5 text-muted" /> {{ __('course.lessons_count', ['count' => $formatNumber($lessonsTotal)]) }}</li>
                                    @if ($documentsTotal) <li class="flex items-center gap-3"><x-icon name="document-text" class="h-5 w-5 text-muted" /> {{ __('course.detail.documents_count', ['count' => $formatNumber($documentsTotal)]) }}</li> @endif
                                    <li class="flex items-center gap-3"><x-icon name="check-circle" class="h-5 w-5 text-muted" /> {{ __('course.detail.quiz') }}</li>
                                    <li class="flex items-center gap-3"><x-icon name="device-phone" class="h-5 w-5 text-muted" /> {{ __('course.detail.desktop_mobile') }}</li>
                                    <li class="flex items-center gap-3"><x-icon name="clock" class="h-5 w-5 text-muted" /> {{ __('course.detail.lifetime_access') }}</li>
                                    <li class="flex items-center gap-3"><x-icon name="trophy" class="h-5 w-5 text-muted" /> {{ __('course.detail.certificate') }}</li>
                                </ul>
                            </div>

                            @if ($previewLessons->isNotEmpty())
                                <button type="button" class="mt-5 w-full text-center text-sm font-semibold text-primary-600 hover:underline dark:text-primary-400"
                                        @click="play(@js($previewLessons->first()->embed_url.'?autoplay=1&rel=0'), @js($previewLessons->first()->title))">
                                    {{ __('course.detail.preview_free_lessons', ['count' => $formatNumber($previewLessons->count())]) }}
                                </button>
                            @endif
                        </div>
                    </div>
                </aside>
            </div>

            {{-- Khoá học liên quan --}}
            @if ($related->isNotEmpty())
                <section class="mt-16">
                    <h2 class="heading-3">{{ __('course.detail.related_courses') }}</h2>
                    <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($related as $item)
                            <x-course-card :course="$item" :wishlisted="in_array($item->id, wishlist_ids())" />
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        {{-- Thanh mua hàng cố định trên mobile --}}
        @unless ($isEnrolled || $isOwner)
            <div class="fixed inset-x-0 bottom-0 z-30 flex items-center justify-between gap-4 border-t border-line bg-white/95 px-4 py-3 backdrop-blur dark:border-line-dark dark:bg-surface-dark-card/95 lg:hidden">
                <x-price :price="$course->price" :sale="$course->is_on_sale ? $course->sale_price : null" size="lg" />
                @if ($course->is_free)
                    <form method="POST" action="{{ route('courses.enroll', $course) }}">@csrf<x-button>{{ __('course.detail.enroll_free') }}</x-button></form>
                @else
                    <form method="POST" action="{{ route('cart.store') }}">
                        @csrf
                        <input type="hidden" name="course_id" value="{{ $course->id }}">
                        <input type="hidden" name="buy_now" value="1">
                        <x-button>{{ __('course.detail.buy_now') }}</x-button>
                    </form>
                @endif
            </div>
        @endunless

        {{-- Modal video (giới thiệu / bài xem thử) --}}
        <x-modal name="video-preview" max-width="4xl">
            <div class="bg-slate-900">
                <div class="flex items-center justify-between px-5 py-3 text-white">
                    <div>
                        <p class="text-xs text-slate-400">{{ __('course.detail.modal_preview_title') }}</p>
                        <h2 class="font-semibold" x-text="videoTitle"></h2>
                    </div>
                    <button type="button" x-on:click="$dispatch('close-modal', 'video-preview')" class="rounded-lg p-1.5 text-slate-400 hover:bg-white/10 hover:text-white" aria-label="{{ __('course.detail.close') }}">
                        <x-icon name="x-mark" />
                    </button>
                </div>
                <div class="aspect-video bg-black">
                    <template x-if="videoSrc">
                        <iframe :src="videoSrc" class="h-full w-full" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen :title="videoTitle"></iframe>
                    </template>
                </div>
                @if ($previewLessons->isNotEmpty())
                    <ul class="max-h-56 divide-y divide-white/10 overflow-y-auto">
                        @foreach ($previewLessons as $lesson)
                            <li>
                                <button type="button" class="flex w-full items-center gap-3 px-5 py-3 text-left text-sm text-slate-200 hover:bg-white/5"
                                        :class="videoTitle === @js($lesson->title) && 'bg-white/10 text-white'"
                                        @click="videoSrc = @js($lesson->embed_url.'?autoplay=1&rel=0'); videoTitle = @js($lesson->title)">
                                    <x-icon name="play-circle" class="h-5 w-5 text-primary-300" />
                                    <span class="flex-1">{{ $lesson->title }}</span>
                                    <span class="text-xs text-slate-400">{{ format_duration($lesson->duration, false) }}</span>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </x-modal>
    </div>
</x-app-layout>
