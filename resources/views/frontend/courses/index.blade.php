{{-- Danh sách khoá học (/courses) và trang danh mục (/categories/{slug}) --}}
@php
    use App\Services\CourseCatalogService;

    $levels = config('eduverse.levels');
    $pageTitle = $category ? $category->name : ($filters['q'] ? 'Kết quả cho "'.$filters['q'].'"' : 'Tất cả khoá học');
    $baseUrl = $category ? route('categories.show', $category->slug) : route('courses.index');

    $breadcrumb = ['Khoá học' => $category ? route('courses.index') : null];
    if ($category?->parent) {
        $breadcrumb[$category->parent->name] = route('categories.show', $category->parent->slug);
    }
    if ($category) {
        $breadcrumb[$category->name] = null;
    }

    // Các bộ lọc đang áp dụng -> hiển thị dạng chip có nút xoá
    $chips = [];
    $query = request()->query();
    $without = function (string $key, $value = null) use ($query, $baseUrl) {
        $q = $query;
        if (is_null($value)) {
            unset($q[$key]);
        } else {
            $q[$key] = array_values(array_diff((array) ($q[$key] ?? []), [$value]));
        }
        unset($q['page']);

        return $baseUrl.($q ? '?'.http_build_query($q) : '');
    };
    if ($filters['q']) $chips[] = ['Từ khoá: '.$filters['q'], $without('q')];
    foreach ($filters['category'] as $slug) {
        $name = $categoryTree->flatMap(fn ($c) => collect([$c])->merge($c->children))->firstWhere('slug', $slug)?->name ?? $slug;
        $chips[] = [$name, $without('category', $slug)];
    }
    if ($filters['price']) $chips[] = [$filters['price'] === 'free' ? 'Miễn phí' : 'Có phí', $without('price')];
    foreach ($filters['level'] as $level) $chips[] = [$levels[$level], $without('level', $level)];
    if ($filters['rating']) $chips[] = ['Từ '.str_replace('.', ',', $filters['rating']).' sao', $without('rating')];
@endphp

<x-app-layout :title="$pageTitle" :description="$category?->description">
    {{-- Tiêu đề trang --}}
    <section class="border-b border-line bg-white dark:border-line-dark dark:bg-surface-dark-card">
        <div class="container-app py-8 lg:py-10">
            <x-breadcrumb :items="$breadcrumb" />

            <div class="mt-4 flex items-start gap-4">
                @if ($category)
                    <span class="hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-brand-gradient text-white sm:flex">
                        <x-icon :name="$category->icon ?? 'book-open'" class="h-7 w-7" />
                    </span>
                @endif
                <div>
                    <h1 class="heading-2">{{ $pageTitle }}</h1>
                    <p class="mt-2 text-muted">{{ $category?->description ?? 'Khám phá khoá học phù hợp với mục tiêu của bạn.' }}</p>
                </div>
            </div>

            {{-- Ô tìm kiếm + công tắc tìm kiếm thông minh (AI hiểu nghĩa câu tìm, không chỉ khớp từ) --}}
            <form method="GET" action="{{ $baseUrl }}" class="mt-6 max-w-2xl" x-data="{ smart: @js($filters['smart']) }">
                <div class="flex gap-2">
                    <div class="relative flex-1">
                        <x-icon name="magnifying-glass" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                        <input type="search" name="q" value="{{ $filters['q'] }}" aria-label="Tìm khoá học" class="form-control pl-11"
                               :placeholder="smart ? 'Mô tả điều bạn muốn học, VD: làm web bán hàng cho người mới' : 'Tìm khoá học, kỹ năng, giảng viên...'">
                    </div>
                    <x-button icon="magnifying-glass">Tìm</x-button>
                </div>
                @if (ai_enabled())
                    <label class="mt-3 inline-flex cursor-pointer items-center gap-2.5 text-sm">
                        <input type="checkbox" name="smart" value="1" x-model="smart" class="peer sr-only">
                        <span class="relative h-6 w-11 rounded-full bg-slate-300 transition after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition peer-checked:bg-ai-gradient peer-checked:after:translate-x-5 peer-focus-visible:ring-2 peer-focus-visible:ring-violet-500 dark:bg-slate-600"></span>
                        <span class="font-medium">Tìm kiếm thông minh</span>
                        <x-ai-badge size="xs" />
                    </label>
                    @if ($smartFailed ?? false)
                        <p class="mt-2 text-sm text-amber-600 dark:text-amber-400">Tìm kiếm thông minh tạm thời không khả dụng, đang hiển thị kết quả theo từ khoá.</p>
                    @endif
                @endif
            </form>

            @if ($category && $category->children->isNotEmpty())
                <div class="mt-6 flex flex-wrap gap-2">
                    @foreach ($category->children as $child)
                        <a href="{{ route('categories.show', $child->slug) }}" class="rounded-full bg-slate-100 px-4 py-1.5 text-sm font-medium hover:bg-primary-50 hover:text-primary-700 dark:bg-slate-800 dark:hover:bg-primary-500/15">{{ $child->name }}</a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <div class="container-app py-8 lg:py-10" x-data="{ filtersOpen: false, loading: false }">
        <form id="filter-form" method="GET" action="{{ $baseUrl }}" data-no-loading @submit="loading = true; filtersOpen = false">
            @if ($filters['q']) <input type="hidden" name="q" value="{{ $filters['q'] }}"> @endif
            @if ($filters['smart']) <input type="hidden" name="smart" value="1"> @endif
        </form>

        <div class="lg:grid lg:grid-cols-[260px_1fr] lg:gap-8">
            {{-- Nền mờ drawer mobile --}}
            <div x-show="filtersOpen" x-cloak x-transition.opacity class="fixed inset-0 z-40 bg-slate-900/60 lg:hidden" @click="filtersOpen = false"></div>

            {{-- ===== Sidebar bộ lọc (mobile: drawer) ===== --}}
            <aside class="fixed inset-y-0 left-0 z-50 w-80 max-w-[85vw] overflow-y-auto bg-white p-6 shadow-2xl transition-transform duration-200 dark:bg-surface-dark-card
                          lg:static lg:z-auto lg:w-auto lg:max-w-none lg:translate-x-0 lg:overflow-visible lg:bg-transparent lg:p-0 lg:shadow-none lg:dark:bg-transparent"
                   :class="filtersOpen ? 'translate-x-0' : '-translate-x-full'" aria-label="Bộ lọc khoá học">
                <div class="mb-6 flex items-center justify-between lg:hidden">
                    <h2 class="text-lg font-semibold">Bộ lọc</h2>
                    <button type="button" @click="filtersOpen = false" class="rounded-lg p-1.5 hover:bg-slate-100 dark:hover:bg-slate-800" aria-label="Đóng bộ lọc">
                        <x-icon name="x-mark" />
                    </button>
                </div>

                <div class="space-y-6 lg:sticky lg:top-24" @change="document.getElementById('filter-form').requestSubmit()">
                    {{-- Danh mục --}}
                    @unless ($category)
                        <fieldset x-data="{ more: false }">
                            <legend class="mb-3 font-semibold">Danh mục</legend>
                            <div class="space-y-2.5">
                                @foreach ($categoryTree as $i => $root)
                                    <label class="flex cursor-pointer items-center gap-3 text-sm" @if ($i >= 5) x-show="more" x-cloak @endif>
                                        <input type="checkbox" name="category[]" value="{{ $root->slug }}" form="filter-form" @checked(in_array($root->slug, $filters['category']))
                                               class="rounded border-slate-300 text-primary-600 focus:ring-primary-500 dark:border-slate-600 dark:bg-slate-900">
                                        <span class="flex-1">{{ $root->name }}</span>
                                        <span class="text-xs text-muted">{{ $root->courses_total }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @if ($categoryTree->count() > 5)
                                <button type="button" @click="more = !more" class="mt-3 text-sm font-semibold text-primary-600 dark:text-primary-400"
                                        x-text="more ? 'Thu gọn' : 'Xem thêm {{ $categoryTree->count() - 5 }} danh mục'"></button>
                            @endif
                        </fieldset>
                    @endunless

                    {{-- Đánh giá --}}
                    <fieldset class="border-t border-line pt-6 dark:border-line-dark lg:border-0 lg:pt-0 {{ $category ? '' : 'lg:border-t lg:pt-6' }}">
                        <legend class="mb-3 font-semibold">Đánh giá</legend>
                        <div class="space-y-2.5">
                            @foreach (CourseCatalogService::RATINGS as $rating)
                                <label class="flex cursor-pointer items-center gap-3 text-sm">
                                    <input type="radio" name="rating" value="{{ $rating }}" form="filter-form" @checked((float) $filters['rating'] === $rating)
                                           class="border-slate-300 text-primary-600 focus:ring-primary-500 dark:border-slate-600 dark:bg-slate-900">
                                    <x-rating-stars :rating="$rating" :show-value="false" size="xs" />
                                    <span>Từ {{ str_replace('.', ',', $rating) }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    {{-- Giá --}}
                    <fieldset class="border-t border-line pt-6 dark:border-line-dark">
                        <legend class="mb-3 font-semibold">Giá</legend>
                        <div class="space-y-2.5">
                            @foreach (['' => 'Tất cả', 'free' => 'Miễn phí', 'paid' => 'Có phí'] as $value => $label)
                                <label class="flex cursor-pointer items-center gap-3 text-sm">
                                    <input type="radio" name="price" value="{{ $value }}" form="filter-form" @checked((string) $filters['price'] === $value)
                                           class="border-slate-300 text-primary-600 focus:ring-primary-500 dark:border-slate-600 dark:bg-slate-900">
                                    {{ $label }}
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    {{-- Trình độ --}}
                    <fieldset class="border-t border-line pt-6 dark:border-line-dark">
                        <legend class="mb-3 font-semibold">Trình độ</legend>
                        <div class="space-y-2.5">
                            @foreach ($levels as $value => $label)
                                <label class="flex cursor-pointer items-center gap-3 text-sm">
                                    <input type="checkbox" name="level[]" value="{{ $value }}" form="filter-form" @checked(in_array($value, $filters['level']))
                                           class="rounded border-slate-300 text-primary-600 focus:ring-primary-500 dark:border-slate-600 dark:bg-slate-900">
                                    {{ $label }}
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    @if ($chips)
                        <x-button :href="$baseUrl" variant="outline" block icon="x-mark">Xoá tất cả bộ lọc</x-button>
                    @endif
                </div>
            </aside>

            {{-- ===== Kết quả ===== --}}
            <div class="min-w-0">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="text-sm text-muted">
                        Tìm thấy <strong class="text-ink dark:text-white">{{ number_format($courses->total(), 0, ',', '.') }}</strong> khoá học
                    </p>
                    <div class="flex items-center gap-2">
                        <x-button type="button" variant="outline" size="sm" icon="bars-3" class="lg:hidden" x-on:click="filtersOpen = true">
                            Bộ lọc @if ($chips) ({{ count($chips) }}) @endif
                        </x-button>
                        <label for="sort" class="hidden text-sm text-muted sm:block">Sắp xếp:</label>
                        <select id="sort" name="sort" form="filter-form" onchange="this.form.requestSubmit()"
                                class="form-control w-auto py-2 pr-10">
                            @foreach (CourseCatalogService::SORTS as $value => $label)
                                <option value="{{ $value }}" @selected($filters['sort'] === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                @if ($chips)
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach ($chips as [$label, $removeUrl])
                            <a href="{{ $removeUrl }}" class="inline-flex items-center gap-1.5 rounded-full bg-primary-50 py-1 pl-3 pr-2 text-sm font-medium text-primary-700 hover:bg-primary-100 dark:bg-primary-500/15 dark:text-primary-300"
                               aria-label="Bỏ lọc {{ $label }}">
                                {{ $label }} <x-icon name="x-mark" class="h-4 w-4" />
                            </a>
                        @endforeach
                    </div>
                @endif

                {{-- Skeleton khi đang tải lại sau khi đổi bộ lọc --}}
                <div x-show="loading" x-cloak class="mt-6 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                    @for ($i = 0; $i < 6; $i++) <x-course-card-skeleton /> @endfor
                </div>

                <div x-show="!loading">
                    @if ($courses->isEmpty())
                        <div class="card mt-6">
                            <x-empty-state icon="magnifying-glass" title="Không tìm thấy khoá học phù hợp"
                                           description="Hãy thử từ khoá khác hoặc bỏ bớt bộ lọc."
                                           action="Xem tất cả khoá học" :href="route('courses.index')" />
                        </div>
                    @else
                        <div class="mt-6 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                            @foreach ($courses as $course)
                                <x-course-card :course="$course" :wishlisted="in_array($course->id, wishlist_ids())" :popup="false" />
                            @endforeach
                        </div>
                        <div class="mt-10">{{ $courses->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
