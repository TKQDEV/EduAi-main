{{-- Dashboard quản trị --}}
<x-dashboard-layout area="admin" title="Tổng quan hệ thống" subtitle="Số liệu kinh doanh và các việc đang chờ xử lý">
    <x-slot:actions>
        <x-button :href="route('admin.reports')" variant="outline" icon="chart-bar">Báo cáo chi tiết</x-button>
        <x-button :href="route('admin.reports.export', ['preset' => 'this_month'])" icon="arrow-down-tray">Xuất Excel tháng này</x-button>
    </x-slot:actions>

    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Doanh thu tháng {{ now()->month }}" :value="vnd($summary['revenue']['value'])" icon="currency" color="violet" :change="$summary['revenue']['change']" />
        <x-stat-card label="Đơn đã thanh toán" :value="number_format($summary['orders']['value'], 0, ',', '.')" icon="receipt" color="indigo" :change="$summary['orders']['change']" />
        <x-stat-card label="Người dùng mới" :value="number_format($summary['users']['value'], 0, ',', '.')" icon="users" color="emerald" :change="$summary['users']['change']" />
        <x-stat-card label="Lượt ghi danh" :value="number_format($summary['enrollments']['value'], 0, ',', '.')" icon="academic-cap" color="amber" :change="$summary['enrollments']['change']" />
    </div>

    {{-- Việc chờ xử lý --}}
    @if ($pending['courses'] || $pending['instructors'])
        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            @if ($pending['courses'])
                <div class="card overflow-hidden">
                    <div class="flex items-center justify-between border-b border-line p-5 dark:border-line-dark">
                        <h2 class="flex items-center gap-2 font-semibold">Khoá học chờ duyệt <span class="rounded-full bg-rose-500 px-2 text-xs text-white">{{ $pending['courses'] }}</span></h2>
                        <a href="{{ route('admin.courses.index', ['status' => 'pending']) }}" class="text-sm font-medium text-violet-600 hover:underline">Xem tất cả</a>
                    </div>
                    <ul class="divide-y divide-line dark:divide-line-dark">
                        @foreach ($pendingCourses as $course)
                            <li class="flex items-center gap-3 px-5 py-3">
                                <img src="{{ $course->thumbnail_url }}" alt="" class="h-10 w-16 rounded-lg object-cover" loading="lazy">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold">{{ $course->title }}</p>
                                    <p class="text-xs text-muted">{{ $course->instructor?->name }} · gửi {{ $course->updated_at->diffForHumans() }}</p>
                                </div>
                                <x-button :href="route('admin.courses.show', $course)" size="sm" variant="secondary">Xem & duyệt</x-button>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if ($pending['instructors'])
                <div class="card overflow-hidden">
                    <div class="flex items-center justify-between border-b border-line p-5 dark:border-line-dark">
                        <h2 class="flex items-center gap-2 font-semibold">Đơn đăng ký giảng viên <span class="rounded-full bg-rose-500 px-2 text-xs text-white">{{ $pending['instructors'] }}</span></h2>
                        <a href="{{ route('admin.instructor-requests.index') }}" class="text-sm font-medium text-violet-600 hover:underline">Xem tất cả</a>
                    </div>
                    <ul class="divide-y divide-line dark:divide-line-dark">
                        @foreach ($pendingInstructors as $app)
                            <li class="flex items-center gap-3 px-5 py-3">
                                <x-avatar :src="$app->user?->avatar_url" :name="$app->user?->name ?? '?'" size="sm" />
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold">{{ $app->user?->name }}</p>
                                    <p class="truncate text-xs text-muted">{{ $app->expertise }} · {{ $app->created_at->diffForHumans() }}</p>
                                </div>
                                <x-button :href="route('admin.instructor-requests.index')" size="sm" variant="secondary">Xem đơn</x-button>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="card p-6 xl:col-span-2">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold">Doanh thu 12 tháng</h2>
                    <p class="text-sm text-muted">Tổng năm {{ $year }}: <span class="font-semibold text-ink dark:text-white">{{ vnd(collect($monthly)->sum('revenue')) }}</span> · {{ collect($monthly)->sum('orders') }} đơn</p>
                </div>
                <x-badge color="violet">{{ $year }}</x-badge>
            </div>
            <div class="mt-4 h-72"><canvas id="revenue-chart" role="img" aria-label="Biểu đồ doanh thu 12 tháng năm {{ $year }}"></canvas></div>
        </div>
        <div class="card p-6">
            <h2 class="font-semibold">Doanh thu theo danh mục</h2>
            <p class="text-sm text-muted">Năm {{ $year }}</p>
            @if ($byCategory->sum('value') > 0)
                <div class="mt-4 h-72"><canvas id="category-chart" role="img" aria-label="Biểu đồ doanh thu theo danh mục"></canvas></div>
            @else
                <x-empty-state compact icon="chart-bar" title="Chưa có doanh thu" />
            @endif
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-5">
        <div class="card overflow-hidden xl:col-span-3">
            <div class="flex items-center justify-between border-b border-line p-5 dark:border-line-dark">
                <h2 class="font-semibold">Đơn hàng mới nhất</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-sm font-medium text-violet-600 hover:underline">Xem tất cả</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-muted dark:bg-slate-900/40">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Mã đơn</th>
                            <th class="px-5 py-3 font-semibold">Học viên</th>
                            <th class="px-5 py-3 text-right font-semibold">Tổng tiền</th>
                            <th class="px-5 py-3 font-semibold">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line dark:divide-line-dark">
                        @forelse ($latestOrders as $order)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                                <td class="px-5 py-3"><a href="{{ route('admin.orders.show', $order) }}" class="font-mono text-xs font-semibold hover:text-violet-600">#{{ $order->code }}</a>
                                    <span class="block text-xs text-muted">{{ $order->created_at->diffForHumans() }}</span></td>
                                <td class="px-5 py-3">{{ $order->user?->name ?? '—' }}</td>
                                <td class="px-5 py-3 text-right font-semibold">{{ vnd($order->total) }}</td>
                                <td class="px-5 py-3"><x-badge :color="$order->status_color" dot>{{ $order->status_label }}</x-badge></td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><x-empty-state compact icon="receipt" title="Chưa có đơn hàng" /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="space-y-6 xl:col-span-2">
            <div class="card">
                <h2 class="border-b border-line p-5 font-semibold dark:border-line-dark">Khoá học bán chạy năm {{ $year }}</h2>
                @forelse ($topCourses as $i => $c)
                    <a href="{{ $c->course_id ? route('admin.courses.show', $c->course_id) : '#' }}" class="flex items-center gap-3 px-5 py-3 hover:bg-slate-50 dark:hover:bg-slate-800/40">
                        <span @class(['flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-bold',
                                      'bg-amber-100 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300' => $i === 0, 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300' => $i > 0])>{{ $i + 1 }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">{{ $c->title }}</p>
                            <p class="text-xs text-muted">{{ $c->instructor }} · {{ $c->sales }} lượt bán</p>
                        </div>
                        <span class="text-sm font-semibold">{{ vnd($c->revenue) }}</span>
                    </a>
                @empty
                    <x-empty-state compact icon="trophy" title="Chưa có lượt bán trong năm" />
                @endforelse
            </div>

            <div class="card">
                <div class="flex items-center justify-between border-b border-line p-5 dark:border-line-dark">
                    <h2 class="font-semibold">Người dùng mới</h2>
                    <span class="text-sm text-muted">Tổng {{ number_format($summary['users']['total'], 0, ',', '.') }}</span>
                </div>
                @foreach ($newUsers as $u)
                    <a href="{{ route('admin.users.show', $u) }}" class="flex items-center gap-3 px-5 py-3 hover:bg-slate-50 dark:hover:bg-slate-800/40">
                        <x-avatar :src="$u->avatar_url" :name="$u->name" size="sm" />
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">{{ $u->name }}</p>
                            <p class="truncate text-xs text-muted">{{ $u->email }}</p>
                        </div>
                        <span class="text-xs text-muted">{{ $u->created_at->diffForHumans() }}</span>
                    </a>
                @endforeach
            </div>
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
            fill.addColorStop(0, 'rgba(124,58,237,.35)');
            fill.addColorStop(1, 'rgba(124,58,237,0)');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12'],
                    datasets: [{ label: 'Doanh thu', data: monthly.map(m => m.revenue), borderColor: '#7C3AED', backgroundColor: fill, fill: true, tension: .4, pointRadius: 3, pointHoverRadius: 6, borderWidth: 3 }],
                },
                options: {
                    maintainAspectRatio: false,
                    interaction: { intersect: false, mode: 'index' },
                    plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => ' ' + money(c.raw), afterLabel: c => ' ' + monthly[c.dataIndex].orders + ' đơn' } } },
                    scales: {
                        x: { grid: { display: false } },
                        y: { beginAtZero: true, grid: { color: dark ? 'rgba(148,163,184,.12)' : '#E2E8F0' },
                             ticks: { callback: v => v >= 1e6 ? (v / 1e6).toLocaleString('vi-VN') + 'tr' : v.toLocaleString('vi-VN') } },
                    },
                },
            });

            const cats = @js($byCategory);
            const catEl = document.getElementById('category-chart');
            if (catEl) {
                new Chart(catEl, {
                    type: 'doughnut',
                    data: { labels: cats.map(c => c.label), datasets: [{ data: cats.map(c => c.value), borderWidth: 0,
                        backgroundColor: ['#7C3AED', '#4F46E5', '#F59E0B', '#10B981', '#0EA5E9', '#F43F5E', '#64748B', '#A3E635'] }] },
                    options: { maintainAspectRatio: false, cutout: '68%',
                        plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 12, boxWidth: 8 } }, tooltip: { callbacks: { label: c => ' ' + money(c.raw) } } } },
                });
            }
        </script>
    @endpush
</x-dashboard-layout>
