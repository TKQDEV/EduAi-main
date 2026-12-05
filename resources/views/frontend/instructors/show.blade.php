{{-- Hồ sơ công khai của giảng viên --}}
<x-app-layout :title="$instructor->name" :description="$instructor->headline" :og-image="$instructor->avatar_url">
    <section class="bg-slate-900 text-white">
        <div class="container-app flex flex-col gap-8 py-12 md:flex-row md:items-center">
            <x-avatar :src="$instructor->avatar_url" :name="$instructor->name" size="xl" class="!h-32 !w-32 !text-4xl ring-4 ring-white/10" />
            <div class="min-w-0 flex-1">
                <p class="text-sm font-semibold uppercase tracking-wider text-primary-300">Giảng viên</p>
                <h1 class="mt-1 text-3xl font-bold lg:text-4xl">{{ $instructor->name }}</h1>
                @if ($instructor->headline) <p class="mt-2 text-lg text-slate-300">{{ $instructor->headline }}</p> @endif

                <dl class="mt-6 grid max-w-xl grid-cols-2 gap-4 sm:grid-cols-4">
                    @foreach ([
                        ['Học viên', number_format((int) $stats->students, 0, ',', '.')],
                        ['Đánh giá', number_format((int) $stats->reviews, 0, ',', '.')],
                        ['Xếp hạng', number_format((float) $stats->rating, 1, ',', '.')],
                        ['Khoá học', (int) $stats->courses],
                    ] as [$label, $value])
                        <div class="rounded-2xl bg-white/5 p-4 ring-1 ring-white/10">
                            <dt class="text-xs text-slate-400">{{ $label }}</dt>
                            <dd class="mt-1 text-xl font-bold">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    </section>

    <div class="container-app py-12">
        @if ($instructor->bio)
            <section class="max-w-3xl">
                <h2 class="heading-3">Giới thiệu</h2>
                <p class="mt-4 whitespace-pre-line leading-relaxed text-slate-700 dark:text-slate-300">{{ $instructor->bio }}</p>
            </section>
        @endif

        <section class="mt-12">
            <h2 class="heading-3">Khoá học của {{ $instructor->name }} ({{ $courses->total() }})</h2>
            @if ($courses->isEmpty())
                <div class="card mt-6"><x-empty-state compact icon="rectangle-stack" title="Giảng viên chưa có khoá học nào được xuất bản" /></div>
            @else
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($courses as $course)
                        <x-course-card :course="$course" :wishlisted="in_array($course->id, wishlist_ids())" />
                    @endforeach
                </div>
                <div class="mt-10">{{ $courses->links() }}</div>
            @endif
        </section>
    </div>
</x-app-layout>
