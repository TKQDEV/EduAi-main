{{-- Báo cáo doanh thu theo khoảng thời gian --}}
@php $period = $from->format('d/m/Y').' – '.$to->copy()->subDay()->format('d/m/Y'); @endphp
<x-dashboard-layout area="admin" title="Báo cáo doanh thu" :subtitle="'Kỳ báo cáo: '.$period">
    <x-slot:actions>
        <x-button :href="route('admin.reports.export', request()->query())" icon="arrow-down-tray">Xuất Excel</x-button>
    </x-slot:actions>

    <form method="GET" class="card mb-6 flex flex-col gap-3 p-4 lg:flex-row lg:items-end" x-data="{ preset: @js($preset) }" data-no-loading>
        <div class="flex flex-wrap gap-1">
            @foreach ($presets as $key => $label)
                <label class="cursor-pointer rounded-xl px-3.5 py-2 text-sm font-medium transition" :class="preset === '{{ $key }}' ? 'bg-violet-600 text-white' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800'">
                    <input type="radio" name="preset" value="{{ $key }}" x-model="preset" class="sr-only" @if ($key !== 'custom') x-on:change="$nextTick(() => $el.form.submit())" @endif> {{ $label }}
                </label>
            @endforeach
        </div>
        <div x-show="preset === 'custom'" x-cloak class="flex flex-wrap items-end gap-2 lg:ml-auto">
            <div><label for="from" class="form-label">Từ ngày</label><input id="from" type="date" name="from" value="{{ $from->format('Y-m-d') }}" class="form-control py-2"></div>
            <div><label for="to" class="form-label">Đến ngày</label><input id="to" type="date" name="to" value="{{ $to->copy()->subDay()->format('Y-m-d') }}" class="form-control py-2"></div>
            <x-button variant="secondary">Xem</x-button>
        </div>
    </form>

    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Doanh thu" :value="vnd($total)" icon="currency" color="violet" :change="$change" hint="so với kỳ trước cùng độ dài" />
        <x-stat-card label="Đơn đã thanh toán" :value="number_format($orders, 0, ',', '.')" icon="receipt" color="indigo" hint="trong kỳ" />
        <x-stat-card label="Giá trị TB / đơn" :value="vnd($orders ? intdiv($total, $orders) : 0)" icon="shopping-cart" color="emerald" hint="trung bình" />
        <x-stat-card label="Chi trả giảng viên" :value="vnd($byInstructor->sum('payout'))" icon="users" color="amber" hint="{{ $share }}% doanh thu khoá học" />
    </div>

    <div class="card mt-6 p-6">
        <h2 class="font-semibold">Doanh thu {{ $groupBy === 'month' ? 'theo tháng' : 'theo ngày' }}</h2>
        <div class="mt-4 h-80"><canvas id="series-chart" role="img" aria-label="Biểu đồ doanh thu trong kỳ"></canvas></div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="card p-6">
            <h2 class="font-semibold">Theo danh mục</h2>
            @if ($byCategory->sum('value'))
                <div class="mt-4 h-64"><canvas id="category-chart" role="img" aria-label="Biểu đồ doanh thu theo danh mục"></canvas></div>
                <ul class="mt-4 space-y-2 text-sm">
                    @foreach ($byCategory as $c)
                        <li class="flex justify-between gap-3"><span class="truncate text-muted">{{ $c['label'] }}</span><span class="font-medium">{{ vnd($c['value']) }}</span></li>
                    @endforeach
                </ul>
            @else
                <x-empty-state compact icon="chart-bar" title="Chưa có doanh thu trong kỳ" />
            @endif
        </div>

        <div class="card overflow-hidden xl:col-span-2">
            <h2 class="border-b border-line p-5 font-semibold dark:border-line-dark">Top 10 khoá học bán chạy</h2>
            @if ($topCourses->isEmpty())
                <x-empty-state compact icon="trophy" title="Chưa có lượt bán" />
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-muted dark:bg-slate-900/40">
                            <tr><th class="px-5 py-3 font-semibold">#</th><th class="px-5 py-3 font-semibold">Khoá học</th><th class="px-5 py-3 text-right font-semibold">Lượt bán</th><th class="px-5 py-3 text-right font-semibold">Doanh thu</th></tr>
                        </thead>
                        <tbody class="divide-y divide-line dark:divide-line-dark">
                            @foreach ($topCourses as $i => $c)
                                <tr>
                                    <td class="px-5 py-3 text-muted">{{ $i + 1 }}</td>
                                    <td class="px-5 py-3"><p class="max-w-md truncate font-medium">{{ $c->title }}</p><p class="text-xs text-muted">{{ $c->instructor }}</p></td>
                                    <td class="px-5 py-3 text-right">{{ $c->sales }}</td>
                                    <td class="px-5 py-3 text-right font-semibold">{{ vnd($c->revenue) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="card mt-6 overflow-hidden">
        <h2 class="border-b border-line p-5 font-semibold dark:border-line-dark">Doanh thu theo giảng viên <span class="text-sm font-normal text-muted">(giảng viên nhận {{ $share }}%)</span></h2>
        @if ($byInstructor->isEmpty())
            <x-empty-state compact icon="users" title="Chưa có dữ liệu" />
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-muted dark:bg-slate-900/40">
                        <tr><th class="px-5 py-3 font-semibold">Giảng viên</th><th class="px-5 py-3 text-right font-semibold">Lượt bán</th><th class="px-5 py-3 text-right font-semibold">Doanh thu</th><th class="px-5 py-3 text-right font-semibold">Giảng viên nhận</th><th class="px-5 py-3 text-right font-semibold">Nền tảng giữ lại</th></tr>
                    </thead>
                    <tbody class="divide-y divide-line dark:divide-line-dark">
                        @foreach ($byInstructor as $row)
                            <tr>
                                <td class="px-5 py-3 font-medium">{{ $row->name }}</td>
                                <td class="px-5 py-3 text-right">{{ $row->sales }}</td>
                                <td class="px-5 py-3 text-right">{{ vnd($row->revenue) }}</td>
                                <td class="px-5 py-3 text-right font-semibold text-emerald-600">{{ vnd($row->payout) }}</td>
                                <td class="px-5 py-3 text-right text-muted">{{ vnd($row->revenue - $row->payout) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    @push('scripts')
        <script type="module">
            const Chart = await window.loadChart();
            const dark = document.documentElement.classList.contains('dark');
            Chart.defaults.font.family = '"Be Vietnam Pro", sans-serif';
            Chart.defaults.color = dark ? '#94A3B8' : '#64748B';
            const money = v => new Intl.NumberFormat('vi-VN').format(v) + 'đ';
            const series = Object.values(@js($series));

            new Chart(document.getElementById('series-chart'), {
                data: {
                    labels: series.map(s => s.label),
                    datasets: [
                        { type: 'bar', label: 'Doanh thu', data: series.map(s => s.revenue), backgroundColor: '#7C3AED', borderRadius: 4, yAxisID: 'y', order: 2 },
                        { type: 'line', label: 'Số đơn', data: series.map(s => s.orders), borderColor: '#F59E0B', backgroundColor: '#F59E0B', tension: .35, pointRadius: 2, yAxisID: 'y1', order: 1 },
                    ],
                },
                options: {
                    maintainAspectRatio: false,
                    interaction: { intersect: false, mode: 'index' },
                    plugins: { legend: { position: 'bottom', labels: { usePointStyle: true } },
                        tooltip: { callbacks: { label: c => ' ' + c.dataset.label + ': ' + (c.dataset.yAxisID === 'y' ? money(c.raw) : c.raw) } } },
                    scales: {
                        x: { grid: { display: false }, ticks: { maxRotation: 0, autoSkip: true, maxTicksLimit: 15 } },
                        y: { beginAtZero: true, grid: { color: dark ? 'rgba(148,163,184,.12)' : '#E2E8F0' }, ticks: { callback: v => v >= 1e6 ? (v / 1e6).toLocaleString('vi-VN') + 'tr' : v.toLocaleString('vi-VN') } },
                        y1: { beginAtZero: true, position: 'right', grid: { display: false }, ticks: { precision: 0 } },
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
                    options: { maintainAspectRatio: false, cutout: '65%', plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => ' ' + money(c.raw) } } } },
                });
            }
        </script>
    @endpush
</x-dashboard-layout>
