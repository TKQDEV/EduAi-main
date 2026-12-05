{{-- Danh sách khoá học của giảng viên: lọc theo trạng thái, tìm kiếm, thao tác nhanh --}}
@php $statuses = config('eduverse.course_statuses'); @endphp
<x-dashboard-layout area="instructor" title="Khoá học của tôi" subtitle="Tạo, chỉnh sửa và gửi duyệt khoá học">
    <x-slot:actions>
        <x-button :href="route('instructor.courses.create')" icon="plus">Tạo khoá học</x-button>
    </x-slot:actions>

    <div class="card overflow-hidden">
        <div class="flex flex-col gap-4 border-b border-line p-5 dark:border-line-dark lg:flex-row lg:items-center lg:justify-between">
            <nav class="-mb-1 flex gap-1 overflow-x-auto pb-1" aria-label="Lọc theo trạng thái">
                @foreach (['' => ['label' => 'Tất cả']] + $statuses as $key => $st)
                    @php
                        $active = $status === $key || ($key === '' && ! array_key_exists($status, $statuses));
                        $count = $key === '' ? $counts->sum() : ($counts[$key] ?? 0);
                    @endphp
                    <a href="{{ route('instructor.courses.index', array_filter(['status' => $key, 'q' => request('q')])) }}"
                       @if ($active) aria-current="page" @endif
                       @class(['flex items-center gap-2 whitespace-nowrap rounded-xl px-3.5 py-2 text-sm font-medium transition',
                               'bg-primary-600 text-white' => $active,
                               'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800' => ! $active])>
                        {{ $st['label'] }}
                        <span @class(['rounded-full px-1.5 text-xs', 'bg-white/20' => $active, 'bg-slate-100 dark:bg-slate-800' => ! $active])>{{ $count }}</span>
                    </a>
                @endforeach
            </nav>
            <form method="GET" class="relative lg:w-72" role="search" data-no-loading>
                <input type="hidden" name="status" value="{{ $status }}">
                <x-icon name="magnifying-glass" class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Tìm theo tên khoá học..." aria-label="Tìm khoá học" class="form-control py-2 pl-11">
            </form>
        </div>

        @if ($courses->isEmpty())
            @if ($counts->sum() === 0)
                <x-empty-state icon="rectangle-stack" title="Bạn chưa có khoá học nào"
                               description="Chia sẻ kiến thức của bạn với hàng nghìn học viên. Chỉ mất vài phút để tạo bản nháp đầu tiên."
                               action="Tạo khoá học đầu tiên" :href="route('instructor.courses.create')" />
            @else
                <x-empty-state compact icon="magnifying-glass" title="Không tìm thấy khoá học phù hợp" action="Xoá bộ lọc" :href="route('instructor.courses.index')" />
            @endif
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-muted dark:bg-slate-900/40">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Khoá học</th>
                            <th class="px-5 py-3 font-semibold">Trạng thái</th>
                            <th class="px-5 py-3 text-right font-semibold">Giá</th>
                            <th class="px-5 py-3 text-right font-semibold">Học viên</th>
                            <th class="px-5 py-3 text-right font-semibold">Đánh giá</th>
                            <th class="px-5 py-3 text-right font-semibold"><span class="sr-only">Hành động</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line dark:divide-line-dark">
                        @foreach ($courses as $course)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-4">
                                        <img src="{{ $course->thumbnail_url }}" alt="" class="h-14 w-24 shrink-0 rounded-lg object-cover" loading="lazy">
                                        <div class="min-w-0">
                                            <a href="{{ route('instructor.courses.edit', $course) }}" class="line-clamp-2 font-semibold hover:text-primary-600">{{ $course->title }}</a>
                                            <p class="mt-0.5 text-xs text-muted">
                                                {{ $course->category?->name ?? 'Chưa chọn danh mục' }} · {{ $course->lessons_count }} bài · cập nhật {{ $course->updated_at->diffForHumans() }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <x-badge :color="$course->status_color" dot>{{ $course->status_label }}</x-badge>
                                    @if ($course->status === 'rejected' && $course->reject_reason)
                                        <p class="mt-1 max-w-52 truncate text-xs text-rose-600" title="{{ $course->reject_reason }}">{{ $course->reject_reason }}</p>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    @if ($course->price == 0)
                                        <span class="font-semibold text-emerald-600">Miễn phí</span>
                                    @else
                                        <span class="font-semibold">{{ vnd($course->final_price) }}</span>
                                        @if ($course->is_on_sale) <span class="block text-xs text-muted line-through">{{ vnd($course->price) }}</span> @endif
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right font-medium">{{ number_format($course->students_count, 0, ',', '.') }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    @if ($course->reviews_count)
                                        <span class="font-medium">{{ number_format($course->rating_avg, 1) }}</span> <span class="text-amber-500">★</span>
                                        <span class="text-xs text-muted">({{ $course->reviews_count }})</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <x-dropdown align="right" width="56">
                                        <x-slot:trigger>
                                            <button type="button" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800" aria-label="Thao tác với {{ $course->title }}">
                                                <x-icon name="bars-3" class="h-5 w-5" />
                                            </button>
                                        </x-slot:trigger>
                                        <x-slot:content>
                                            <x-dropdown-link :href="route('instructor.courses.edit', $course)" icon="pencil">Chỉnh sửa</x-dropdown-link>
                                            <x-dropdown-link :href="route('instructor.courses.edit', [$course, 3])" icon="rectangle-stack">Giáo trình</x-dropdown-link>
                                            <x-dropdown-link :href="route('courses.show', $course)" icon="eye" target="_blank">{{ $course->isPublished() ? 'Xem trang khoá học' : 'Xem trước' }}</x-dropdown-link>
                                            <x-dropdown-link :href="route('instructor.students', ['course' => $course->id])" icon="users">Học viên</x-dropdown-link>
                                            @if ($course->students_count === 0)
                                                <div class="my-1.5 border-t border-line dark:border-line-dark"></div>
                                                <x-dropdown-link href="#" icon="trash" danger
                                                                 x-on:click.prevent="$dispatch('open-modal', 'delete-course-{{ $course->id }}')">Xoá khoá học</x-dropdown-link>
                                            @endif
                                        </x-slot:content>
                                    </x-dropdown>

                                    @if ($course->students_count === 0)
                                        <x-modal name="delete-course-{{ $course->id }}" title="Xoá khoá học?" max-width="md">
                                            <p class="text-left text-sm text-muted">Khoá học <strong class="text-ink dark:text-white">{{ $course->title }}</strong> cùng toàn bộ giáo trình sẽ bị xoá. Bạn chắc chắn chứ?</p>
                                            <x-slot:footer>
                                                <x-button variant="secondary" type="button" x-on:click="$dispatch('close-modal', 'delete-course-{{ $course->id }}')">Huỷ</x-button>
                                                <form method="POST" action="{{ route('instructor.courses.destroy', $course) }}">
                                                    @csrf @method('DELETE')
                                                    <x-button variant="danger" type="submit" icon="trash">Xoá khoá học</x-button>
                                                </form>
                                            </x-slot:footer>
                                        </x-modal>
                                    @endif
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
