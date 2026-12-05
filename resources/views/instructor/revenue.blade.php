{{-- Báo cáo doanh thu theo năm --}}
@php $monthNames = collect(range(1, 12))->map(fn ($m) => 'Tháng '.$m); @endphp
<x-dashboard-layout area="instructor" title="Doanh thu" subtitle="Doanh thu thực nhận sau khi trừ mã giảm giá">
    <x-slot:actions>
        <form method="GET" data-no-loading>
            <select name="year" class="form-control py-2 pr-10" aria-label="Chọn năm" onchange="this.form.submit()">
                @foreach ($years as $y) <option value="{{ $y }}" @selected($y === $year)>Năm {{ $y }}</option> @endforeach
            </select>
        </form>
        <x-button :href="route('instructor.revenue.export', ['year' => $year])" variant="outline" icon="arrow-down-tray">Xuất CSV</x-button>
    </x-slot:actions>

    <div class="grid gap-6 sm:grid-cols-3">
        <x-stat-card label="Tổng doanh thu {{ $year }}" :value="vnd($total)" icon="currency" color="indigo" :change="$change" hint="so với năm {{ $year - 1 }}" />
        <x-stat-card label="Lượt bán" :value="number_format($count, 0, ',', '.')" icon="shopping-cart" color="emerald"
                     hint="trung bình {{ vnd($count ? intdiv($total, $count) : 0) }}/lượt" />
        <x-stat-card label="Tháng cao nhất" :value="$total ? 'Tháng '.$bestMonth : '—'" icon="trophy" color="amber"
                     hint="{{ $total ? vnd($monthly[$bestMonth]['revenue']) : 'chưa có doanh thu' }}" />
    </div>

    <div class="card mt-6 p-6">
        <h2 class="font-semibold">Doanh thu & lượt bán theo tháng</h2>
        <div class="mt-4 h-80"><canvas id="revenue-bars" role="img" aria-label="Biểu đồ doanh thu theo tháng năm {{ $year }}"></canvas></div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <div class="card overflow-hidden">
            <h2 class="border-b border-line p-5 font-semibold dark:border-line-dark">Theo khoá học</h2>
            @if ($byCourse->isEmpty())
                <x-empty-state compact icon="chart-bar" title="Chưa có doanh thu trong năm {{ $year }}" />
            @else
                <ul class="divide-y divide-line dark:divide-line-dark">
                    @foreach ($byCourse as $row)
                        <li class="px-5 py-3.5">
                            <div class="flex items-center justify-between gap-4 text-sm">
                                <p class="truncate font-medium">{{ $row->title }}</p>
                                <p class="whitespace-nowrap font-semibold">{{ vnd($row->revenue) }}</p>
                            </div>
                            <div class="mt-2 flex items-center gap-3">
                                <span class="h-1.5 flex-1 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                                    <span class="block h-full rounded-full bg-brand-gradient" style="width: {{ $total ? round($row->revenue * 100 / $total) : 0 }}%"></span>
                                </span>
                                <span class="w-24 text-right text-xs text-muted">{{ $row->sales }} lượt · {{ $total ? round($row->revenue * 100 / $total) : 0 }}%</span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="card overflow-hidden">
            <h2 class="border-b border-line p-5 font-semibold dark:border-line-dark">Bảng theo tháng</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-muted dark:bg-slate-900/40">
                        <tr><th class="px-5 py-2.5 font-semibold">Tháng</th><th class="px-5 py-2.5 text-right font-semibold">Lượt bán</th><th class="px-5 py-2.5 text-right font-semibold">Doanh thu</th></tr>
                    </thead>
                    <tbody class="divide-y divide-line dark:divide-line-dark">
                        @foreach ($monthly as $m => $data)
                            <tr @class(['text-muted' => ! $data['sales']])>
                                <td class="px-5 py-2.5">{{ $monthNames[$m - 1] }}</td>
                                <td class="px-5 py-2.5 text-right">{{ $data['sales'] }}</td>
                                <td class="px-5 py-2.5 text-right font-medium">{{ vnd($data['revenue']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="border-t-2 border-line font-semibold dark:border-line-dark">
                        <tr><td class="px-5 py-3">Tổng</td><td class="px-5 py-3 text-right">{{ $count }}</td><td class="px-5 py-3 text-right">{{ vnd($total) }}</td></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="card mt-6 overflow-hidden">
        <h2 class="border-b border-line p-5 font-semibold dark:border-line-dark">Chi tiết lượt bán</h2>
        @if ($sales->isEmpty())
            <x-empty-state compact icon="receipt" title="Chưa có lượt bán nào" />
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-muted dark:bg-slate-900/40">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Thời gian</th>
                            <th class="px-5 py-3 font-semibold">Mã đơn</th>
                            <th class="px-5 py-3 font-semibold">Học viên</th>
                            <th class="px-5 py-3 font-semibold">Khoá học</th>
                            <th class="px-5 py-3 text-right font-semibold">Doanh thu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line dark:divide-line-dark">
                        @foreach ($sales as $sale)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                                <td class="whitespace-nowrap px-5 py-3 text-muted">{{ $sale->paid_at->format('d/m/Y H:i') }}</td>
                                <td class="px-5 py-3 font-mono text-xs">#{{ $sale->order_code }}</td>
                                <td class="px-5 py-3">{{ $sale->buyer ?? 'Người dùng đã xoá' }}</td>
                                <td class="max-w-72 truncate px-5 py-3">{{ $sale->course_title }}</td>
                                <td class="px-5 py-3 text-right font-semibold">{{ vnd($sale->amount) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($sales->hasPages())
                <div class="border-t border-line p-5 dark:border-line-dark">{{ $sales->links() }}</div>
            @endif
        @endif
    </div>

    @push('scripts')
        <script type="module">
            const Chart = await window.loadChart();
            const dark = document.documentElement.classList.contains('dark');
            Chart.defaults.font.family = '"Be Vietnam Pro", sans-serif';
            Chart.defaults.color = dark ? '#94A3B8' : '#64748B';
            const monthly = @js(array_values($monthly));

            new Chart(document.getElementById('revenue-bars'), {
                data: {
                    labels: ['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12'],
                    datasets: [
                        { type: 'bar', label: 'Doanh thu', data: monthly.map(m => m.revenue), backgroundColor: '#4F46E5', borderRadius: 6, yAxisID: 'y', order: 2 },
                        { type: 'line', label: 'Lượt bán', data: monthly.map(m => m.sales), borderColor: '#F59E0B', backgroundColor: '#F59E0B', tension: .35, yAxisID: 'y1', order: 1 },
                    ],
                },
                options: {
                    maintainAspectRatio: false,
                    interaction: { intersect: false, mode: 'index' },
                    plugins: {
                        legend: { position: 'bottom', labels: { usePointStyle: true } },
                        tooltip: { callbacks: { label: c => ' ' + c.dataset.label + ': ' + (c.dataset.yAxisID === 'y' ? new Intl.NumberFormat('vi-VN').format(c.raw) + 'đ' : c.raw) } },
                    },
                    scales: {
                        x: { grid: { display: false } },
                        y: { beginAtZero: true, grid: { color: dark ? 'rgba(148,163,184,.12)' : '#E2E8F0' },
                             ticks: { callback: v => v >= 1e6 ? (v / 1e6).toLocaleString('vi-VN') + 'tr' : v.toLocaleString('vi-VN') } },
                        y1: { beginAtZero: true, position: 'right', grid: { display: false }, ticks: { precision: 0 } },
                    },
                },
            });
        </script>
    @endpush
</x-dashboard-layout>
