{{-- Danh sách khoá học toàn hệ thống --}}
@php $statuses = config('eduverse.course_statuses'); @endphp
<x-dashboard-layout area="admin" title="Khoá học" subtitle="Duyệt khoá học mới và quản lý khoá đang bán">
    <div class="card overflow-hidden">
        <div class="space-y-4 border-b border-line p-5 dark:border-line-dark">
            <x-filter-tabs param="status" :active="$status" :tabs="['' => ['Tất cả', $counts->sum()]]
                + collect($statuses)->map(fn ($s, $k) => [$s['label'], $counts[$k] ?? 0, $k === 'pending' ? 'rose' : null])->all()" />
            <form method="GET" class="grid gap-3 md:grid-cols-4" data-no-loading>
                <input type="hidden" name="status" value="{{ $status }}">
                <div class="relative md:col-span-2">
                    <x-icon name="magnifying-glass" class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Tìm theo tên khoá học..." aria-label="Tìm khoá học" class="form-control py-2 pl-11">
                </div>
                <select name="category" class="form-control py-2 pr-10" aria-label="Lọc theo danh mục" onchange="this.form.submit()">
                    <option value="">Tất cả danh mục</option>
                    @foreach ($categories as $id => $name) <option value="{{ $id }}" @selected($categoryId === $id)>{{ $name }}</option> @endforeach
                </select>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="featured" value="1" @checked(request()->boolean('featured')) onchange="this.form.submit()" class="rounded border-line text-violet-600">
                    Chỉ khoá nổi bật
                </label>
            </form>
        </div>

        @if ($courses->isEmpty())
            <x-empty-state compact icon="rectangle-stack" title="Không có khoá học phù hợp" />
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-muted dark:bg-slate-900/40">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Khoá học</th>
                            <th class="px-5 py-3 font-semibold">Giảng viên</th>
                            <th class="px-5 py-3 font-semibold">Trạng thái</th>
                            <th class="px-5 py-3 text-right font-semibold">Giá</th>
                            <th class="px-5 py-3 text-right font-semibold">Học viên</th>
                            <th class="px-5 py-3 text-right font-semibold"><span class="sr-only">Hành động</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line dark:divide-line-dark">
                        @foreach ($courses as $course)
                            <tr @class(['hover:bg-slate-50 dark:hover:bg-slate-800/40', 'bg-amber-50/40 dark:bg-amber-500/5' => $course->status === 'pending'])>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $course->thumbnail_url }}" alt="" class="h-12 w-20 shrink-0 rounded-lg object-cover" loading="lazy">
                                        <div class="min-w-0">
                                            <a href="{{ route('admin.courses.show', $course) }}" class="line-clamp-2 font-semibold hover:text-violet-600">{{ $course->title }}</a>
                                            <p class="mt-0.5 text-xs text-muted">{{ $course->category?->name ?? 'Chưa phân loại' }} · {{ $course->lessons_count }} bài
                                                @if ($course->is_featured) · <span class="font-semibold text-amber-600">★ Nổi bật</span> @endif</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">{{ $course->instructor?->name ?? '—' }}</td>
                                <td class="px-5 py-3.5">
                                    <x-badge :color="$course->status_color" dot>{{ $course->status_label }}</x-badge>
                                    @if ($course->status === 'pending') <p class="mt-1 text-xs text-muted">{{ $course->updated_at->diffForHumans() }}</p> @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-right font-medium">{{ $course->price ? vnd($course->final_price) : 'Miễn phí' }}</td>
                                <td class="px-5 py-3.5 text-right">{{ number_format($course->students_count, 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    <x-button :href="route('admin.courses.show', $course)" size="sm" :variant="$course->status === 'pending' ? 'primary' : 'ghost'">
                                        {{ $course->status === 'pending' ? 'Duyệt' : 'Chi tiết' }}
                                    </x-button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($courses->hasPages())
                <div class="border-t border-line p-5 dark:border-line-dark">{{ $courses->links() }}</div>
            @endif
        @endif
    </div>
</x-dashboard-layout>
