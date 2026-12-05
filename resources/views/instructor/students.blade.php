{{-- Học viên trong các khoá của giảng viên + tiến độ học --}}
<x-dashboard-layout area="instructor" title="Học viên" subtitle="Theo dõi tiến độ học viên trong các khoá học của bạn">
    <div class="grid gap-6 sm:grid-cols-3">
        <x-stat-card label="Lượt ghi danh" :value="number_format($stats['total'], 0, ',', '.')" icon="users" color="indigo" hint="tổng tất cả khoá học" />
        <x-stat-card label="Đã hoàn thành" :value="number_format($stats['completed'], 0, ',', '.')" icon="trophy" color="emerald"
                     hint="{{ $stats['total'] ? round($stats['completed'] * 100 / $stats['total']) : 0 }}% tỉ lệ hoàn thành" />
        <x-stat-card label="Tiến độ trung bình" :value="$stats['avg'].'%'" icon="chart-bar" color="violet" hint="trên mỗi lượt ghi danh" />
    </div>

    <div class="card mt-6 overflow-hidden">
        <form method="GET" class="grid gap-3 border-b border-line p-5 dark:border-line-dark md:grid-cols-4" data-no-loading>
            <div class="relative md:col-span-2">
                <x-icon name="magnifying-glass" class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Tìm theo tên hoặc email..." aria-label="Tìm học viên" class="form-control py-2 pl-11">
            </div>
            <select name="course" class="form-control py-2 pr-10" aria-label="Lọc theo khoá học" onchange="this.form.submit()">
                <option value="">Tất cả khoá học</option>
                @foreach ($courses as $id => $title)
                    <option value="{{ $id }}" @selected($courseId === $id)>{{ \Illuminate\Support\Str::limit($title, 50) }}</option>
                @endforeach
            </select>
            <select name="progress" class="form-control py-2 pr-10" aria-label="Lọc theo tiến độ" onchange="this.form.submit()">
                @foreach (['' => 'Mọi tiến độ', 'not_started' => 'Chưa bắt đầu', 'learning' => 'Đang học', 'completed' => 'Đã hoàn thành'] as $key => $label)
                    <option value="{{ $key }}" @selected($progress === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </form>

        @if ($enrollments->isEmpty())
            <x-empty-state compact icon="users" title="Chưa có học viên phù hợp"
                           :description="$courses->isEmpty() ? 'Hãy tạo và xuất bản khoá học đầu tiên để có học viên.' : 'Thử đổi bộ lọc hoặc từ khoá tìm kiếm.'" />
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-muted dark:bg-slate-900/40">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Học viên</th>
                            <th class="px-5 py-3 font-semibold">Khoá học</th>
                            <th class="w-56 px-5 py-3 font-semibold">Tiến độ</th>
                            <th class="px-5 py-3 font-semibold">Ghi danh</th>
                            <th class="px-5 py-3 font-semibold">Hoạt động gần nhất</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line dark:divide-line-dark">
                        @foreach ($enrollments as $enrollment)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <x-avatar :src="$enrollment->user?->avatar_url" :name="$enrollment->user?->name ?? '?'" size="sm" />
                                        <div class="min-w-0">
                                            <p class="truncate font-medium">{{ $enrollment->user?->name ?? 'Người dùng đã xoá' }}</p>
                                            <p class="truncate text-xs text-muted">{{ $enrollment->user?->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="max-w-64 px-5 py-3.5"><p class="truncate">{{ $enrollment->course?->title }}</p></td>
                                <td class="px-5 py-3.5">
                                    <x-progress-bar :value="$enrollment->progress_percent" size="sm" />
                                    @if ($enrollment->completed_at)
                                        <p class="mt-1 text-xs font-medium text-emerald-600">Hoàn thành {{ $enrollment->completed_at->format('d/m/Y') }}</p>
                                    @elseif ($enrollment->lastLesson)
                                        <p class="mt-1 truncate text-xs text-muted" title="{{ $enrollment->lastLesson->title }}">Đang học: {{ $enrollment->lastLesson->title }}</p>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-muted">{{ $enrollment->created_at->format('d/m/Y') }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-muted">{{ $enrollment->updated_at->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($enrollments->hasPages())
                <div class="border-t border-line p-5 dark:border-line-dark">{{ $enrollments->links() }}</div>
            @endif
        @endif
    </div>
</x-dashboard-layout>
