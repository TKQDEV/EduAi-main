{{-- Dashboard giảng viên: 4 thẻ thống kê, doanh thu 12 tháng, tỉ trọng theo khoá, bán gần đây, khoá nổi bật --}}
<x-dashboard-layout area="instructor" title="Tổng quan" subtitle="Xin chào {{ auth()->user()->name }}, đây là tình hình giảng dạy của bạn hôm nay.">
    <x-slot:actions>
        <x-button :href="route('instructor.revenue')" variant="outline" icon="chart-bar">Báo cáo doanh thu</x-button>
        <x-button :href="route('instructor.courses.create')" icon="plus">Tạo khoá học</x-button>
    </x-slot:actions>

    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Doanh thu tháng {{ now()->month }}" :value="vnd($summary['revenue']['value'])" icon="currency" color="indigo" :change="$summary['revenue']['change']" />
        <x-stat-card label="Tổng học viên" :value="number_format($summary['students']['value'], 0, ',', '.')" icon="users" color="emerald"
                     :change="$summary['students']['change']" hint="+{{ $summary['students']['new'] }} lượt ghi danh tháng này" />
        <x-stat-card label="Khoá đã xuất bản" :value="$summary['courses']['value'].' / '.$summary['courses']['total']" icon="rectangle-stack" color="violet" hint="đã xuất bản / tổng số khoá" />
        <x-stat-card label="Đánh giá trung bình" :value="number_format($summary['rating']['value'], 1, ',', '.').' ★'" icon="star" color="amber" hint="từ {{ $summary['rating']['reviews'] }} đánh giá" />
    </div>

    {{-- Việc cần làm --}}
    @if ($unansweredCount || $attention->isNotEmpty())
        <div class="mt-6 grid gap-4 lg:grid-cols-2">
            @if ($unansweredCount)
                <a href="{{ route('instructor.questions') }}" class="card card-hover flex items-center gap-4 p-5">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-600 dark:bg-sky-500/15 dark:text-sky-300">
                        <x-icon name="chat-bubble" class="h-6 w-6" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold">{{ $unansweredCount }} câu hỏi đang chờ bạn trả lời</p>
                        <p class="truncate text-sm text-muted">Mới nhất: “{{ \Illuminate\Support\Str::limit($unanswered->first()?->content, 70) }}”</p>
                    </div>
                    <x-icon name="chevron-right" class="h-5 w-5 text-slate-400" />
                </a>
            @endif
            @foreach ($attention->take($unansweredCount ? 1 : 2) as $item)
                <a href="{{ route('instructor.courses.edit', [$item, $item->status === 'rejected' ? 4 : 1]) }}" class="card card-hover flex items-center gap-4 p-5">
                    <span @class(['flex h-12 w-12 shrink-0 items-center justify-center rounded-xl',
                                  'bg-rose-50 text-rose-600 dark:bg-rose-500/15 dark:text-rose-300' => $item->status === 'rejected',
                                  'bg-slate-100 text-slate-600 dark:bg-slate-500/15 dark:text-slate-300' => $item->status !== 'rejected'])>
                        <x-icon :name="$item->status === 'rejected' ? 'exclamation-triangle' : 'pencil'" class="h-6 w-6" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-semibold">{{ $item->title }}</p>
                        <p class="truncate text-sm text-muted">
                            {{ $item->status === 'rejected' ? 'Bị từ chối: '.$item->reject_reason : 'Bản nháp · sửa lần cuối '.$item->updated_at->diffForHumans() }}
                        </p>
                    </div>
                    <x-icon name="chevron-right" class="h-5 w-5 text-slate-400" />
                </a>
            @endforeach
        </div>
    @endif

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="card p-6 xl:col-span-2">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold">Doanh thu 12 tháng</h2>
                    <p class="text-sm text-muted">Tổng năm {{ $year }}: <span class="font-semibold text-ink dark:text-white">{{ vnd(collect($monthly)->sum('revenue')) }}</span></p>
                </div>
                <x-badge color="indigo">{{ $year }}</x-badge>
            </div>
            <div class="mt-4 h-72"><canvas id="revenue-chart" role="img" aria-label="Biểu đồ doanh thu 12 tháng năm {{ $year }}"></canvas></div>
        </div>
        <div class="card p-6">
            <h2 class="font-semibold">Tỉ trọng doanh thu theo khoá</h2>
            <p class="text-sm text-muted">Năm {{ $year }}</p>
            @if ($share->sum('value') > 0)
                <div class="mt-4 h-72"><canvas id="share-chart" role="img" aria-label="Biểu đồ tỉ trọng doanh thu theo khoá học"></canvas></div>
            @else
                <x-empty-state compact icon="chart-bar" title="Chưa có doanh thu" description="Số liệu sẽ xuất hiện khi có học viên mua khoá học." />
            @endif
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-5">
        {{-- Bán gần đây --}}
        <div class="card overflow-hidden xl:col-span-3">
            <div class="flex items-center justify-between border-b border-line p-5 dark:border-line-dark">
                <h2 class="font-semibold">Lượt bán gần đây</h2>
                <a href="{{ route('instructor.revenue') }}" class="text-sm font-medium text-primary-600 hover:underline">Xem tất cả</a>
            </div>
            @if ($latestSales->isEmpty())
                <x-empty-state compact icon="receipt" title="Chưa có lượt bán nào" />
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-muted dark:bg-slate-900/40">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Học viên</th>
                                <th class="px-5 py-3 font-semibold">Khoá học</th>
                                <th class="px-5 py-3 text-right font-semibold">Doanh thu</th>
                                <th class="px-5 py-3 text-right font-semibold">Thời gian</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line dark:divide-line-dark">
                            @foreach ($latestSales as $sale)
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                                    <td class="px-5 py-3.5 font-medium">{{ $sale->buyer ?? 'Người dùng đã xoá' }}</td>
                                    <td class="max-w-60 truncate px-5 py-3.5 text-muted">{{ $sale->course_title }}</td>
                                    <td class="px-5 py-3.5 text-right font-semibold">{{ vnd($sale->amount) }}</td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-right text-muted" title="{{ $sale->paid_at->format('d/m/Y H:i') }}">{{ $sale->paid_at->diffForHumans() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Khoá nổi bật --}}
        <div class="card xl:col-span-2">
            <div class="flex items-center justify-between border-b border-line p-5 dark:border-line-dark">
                <h2 class="font-semibold">Khoá học bán chạy</h2>
                <a href="{{ route('instructor.courses.index') }}" class="text-sm font-medium text-primary-600 hover:underline">Quản lý</a>
            </div>
            @forelse ($topCourses as $i => $course)
                <a href="{{ route('courses.show', $course) }}" class="flex items-center gap-3 px-5 py-3.5 hover:bg-slate-50 dark:hover:bg-slate-800/40">
                    <span class="w-5 text-center text-sm font-bold text-muted">{{ $i + 1 }}</span>
                    <img src="{{ $course->thumbnail_url }}" alt="" class="h-10 w-16 rounded-lg object-cover" loading="lazy">
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold">{{ $course->title }}</p>
                        <p class="text-xs text-muted">{{ number_format($course->students_count, 0, ',', '.') }} học viên · {{ number_format($course->rating_avg, 1) }} ★</p>
                    </div>
                    <span class="text-sm font-semibold">{{ vnd($course->revenue) }}</span>
                </a>
            @empty
                <x-empty-state compact icon="rectangle-stack" title="Chưa có khoá học xuất bản" action="Tạo khoá học" :href="route('instructor.courses.create')" />
            @endforelse
        </div>
    </div>

    @push('scripts')
        <script type="module">
            const Chart = await window.loadChart();
            const dark = document.documentElement.classList.contains('dark');
            Chart.defaults.font.family = '"Be Vietnam Pro", sans-serif';
            Chart.defaults.color = dark ? '#94A3B8' : '#64748B';
            const money = v => new Intl.NumberFormat('vi-VN').format(v) + 'đ';
            const monthly = @js(array_values($monthly));

            const ctx = document.getElementById('revenue-chart').getContext('2d');
            const fill = ctx.createLinearGradient(0, 0, 0, 280);
            fill.addColorStop(0, 'rgba(79,70,229,.35)');
            fill.addColorStop(1, 'rgba(79,70,229,0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12'],
                    datasets: [{
                        label: 'Doanh thu', data: monthly.map(m => m.revenue),
                        borderColor: '#4F46E5', backgroundColor: fill, fill: true, tension: .4,
                        pointRadius: 3, pointHoverRadius: 6, borderWidth: 3,
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    interaction: { intersect: false, mode: 'index' },
                    plugins: {
                        legend: { display: false },
                        tooltip: { callbacks: {
                            label: c => ' ' + money(c.raw),
                            afterLabel: c => ' ' + monthly[c.dataIndex].sales + ' lượt bán',
                        } },
                    },
                    scales: {
                        x: { grid: { display: false } },
                        y: { beginAtZero: true, grid: { color: dark ? 'rgba(148,163,184,.12)' : '#E2E8F0' },
                             ticks: { callback: v => v >= 1e6 ? (v / 1e6).toLocaleString('vi-VN') + 'tr' : v.toLocaleString('vi-VN') } },
                    },
                },
            });

            const share = @js($share);
            const shareEl = document.getElementById('share-chart');
            if (shareEl) {
                new Chart(shareEl, {
                    type: 'doughnut',
                    data: {
                        labels: share.map(s => s.label.length > 28 ? s.label.slice(0, 28) + '…' : s.label),
                        datasets: [{ data: share.map(s => s.value), backgroundColor: ['#4F46E5', '#7C3AED', '#F59E0B', '#10B981', '#94A3B8'], borderWidth: 0 }],
                    },
                    options: {
                        maintainAspectRatio: false, cutout: '68%',
                        plugins: {
                            legend: { position: 'bottom', labels: { usePointStyle: true, padding: 14, boxWidth: 8 } },
                            tooltip: { callbacks: { label: c => ' ' + money(c.raw) } },
                        },
                    },
                });
            }
        </script>
    @endpush
</x-dashboard-layout>
