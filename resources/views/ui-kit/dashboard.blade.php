{{-- Xem trước layout dashboard (giảng viên / admin) với biểu đồ Chart.js --}}
<x-dashboard-layout :area="$area" title="Tổng quan" subtitle="Dữ liệu mẫu để xem trước giao diện">
    <x-slot:actions>
        <x-button variant="outline" icon="arrow-down-tray" type="button">Xuất Excel</x-button>
        <x-button icon="plus" type="button">Tạo mới</x-button>
    </x-slot:actions>

    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Doanh thu tháng" :value="vnd(48250000)" icon="currency" color="indigo" :change="14.2" />
        <x-stat-card label="Học viên mới" value="326" icon="users" color="emerald" :change="6.8" />
        <x-stat-card label="Khoá học" value="24" icon="rectangle-stack" color="violet" :change="4.0" />
        <x-stat-card label="Đánh giá TB" value="4,7" icon="star" color="amber" :change="-1.2" />
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="card p-6 xl:col-span-2">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold">Doanh thu 12 tháng</h2>
                <x-badge color="indigo">2026</x-badge>
            </div>
            <div class="mt-4 h-72"><canvas id="revenue-chart" aria-label="Biểu đồ doanh thu 12 tháng" role="img"></canvas></div>
        </div>
        <div class="card p-6">
            <h2 class="font-semibold">Theo danh mục</h2>
            <div class="mt-4 h-72"><canvas id="category-chart" aria-label="Biểu đồ tỉ lệ doanh thu theo danh mục" role="img"></canvas></div>
        </div>
    </div>

    <div class="card mt-6 overflow-hidden">
        <div class="flex flex-col gap-3 border-b border-line p-5 dark:border-line-dark sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-semibold">Đơn hàng mới nhất</h2>
            <div class="flex gap-2">
                <input type="search" placeholder="Tìm mã đơn..." aria-label="Tìm mã đơn" class="form-control py-2 sm:w-56">
                <select class="form-control py-2 pr-10 sm:w-44" aria-label="Lọc trạng thái">
                    <option>Tất cả trạng thái</option>
                    @foreach (config('eduverse.order_statuses') as $s) <option>{{ $s['label'] }}</option> @endforeach
                </select>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-muted dark:bg-slate-900/40">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Mã đơn</th>
                        <th class="px-5 py-3 font-semibold">Học viên</th>
                        <th class="px-5 py-3 font-semibold">Tổng tiền</th>
                        <th class="px-5 py-3 font-semibold">Trạng thái</th>
                        <th class="px-5 py-3 text-right font-semibold">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line dark:divide-line-dark">
                    @foreach ([
                        ['EV260412', 'Nguyễn Văn An', 499000, 'paid'], ['EV260411', 'Trần Thị Bình', 1098000, 'pending'],
                        ['EV260410', 'Lê Minh Cường', 699000, 'paid'], ['EV260409', 'Phạm Thu Dung', 399000, 'failed'],
                    ] as [$code, $name, $total, $status])
                        @php $st = config('eduverse.order_statuses')[$status]; @endphp
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                            <td class="px-5 py-3.5 font-mono font-medium">#{{ $code }}</td>
                            <td class="px-5 py-3.5"><div class="flex items-center gap-3"><x-avatar :name="$name" size="sm" /> {{ $name }}</div></td>
                            <td class="px-5 py-3.5 font-semibold">{{ vnd($total) }}</td>
                            <td class="px-5 py-3.5"><x-badge :color="$st['color']" dot>{{ $st['label'] }}</x-badge></td>
                            <td class="px-5 py-3.5 text-right">
                                <x-button variant="ghost" size="sm" type="button" icon="eye" aria-label="Xem đơn {{ $code }}" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
        <script type="module">
            const Chart = await window.loadChart();
            const dark = document.documentElement.classList.contains('dark');
            Chart.defaults.font.family = '"Be Vietnam Pro", sans-serif';
            Chart.defaults.color = dark ? '#94A3B8' : '#64748B';
            const grid = dark ? 'rgba(148,163,184,.12)' : '#E2E8F0';

            const ctx = document.getElementById('revenue-chart').getContext('2d');
            const fill = ctx.createLinearGradient(0, 0, 0, 280);
            fill.addColorStop(0, 'rgba(79,70,229,.35)');
            fill.addColorStop(1, 'rgba(79,70,229,0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12'],
                    datasets: [{
                        label: 'Doanh thu',
                        data: [18, 22, 19, 27, 31, 29, 36, 41, 38, 44, 47, 52].map(v => v * 1e6),
                        borderColor: '#4F46E5', backgroundColor: fill, fill: true, tension: .4,
                        pointRadius: 0, pointHoverRadius: 6, borderWidth: 3,
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    interaction: { intersect: false, mode: 'index' },
                    plugins: {
                        legend: { display: false },
                        tooltip: { callbacks: { label: c => ' ' + new Intl.NumberFormat('vi-VN').format(c.raw) + 'đ' } },
                    },
                    scales: {
                        x: { grid: { display: false } },
                        y: { grid: { color: grid }, ticks: { callback: v => (v / 1e6) + 'tr' } },
                    },
                },
            });

            new Chart(document.getElementById('category-chart'), {
                type: 'doughnut',
                data: {
                    labels: ['Lập trình Web', 'Data Science', 'Thiết kế', 'Khác'],
                    datasets: [{ data: [42, 24, 18, 16], backgroundColor: ['#4F46E5', '#7C3AED', '#F59E0B', '#10B981'], borderWidth: 0 }],
                },
                options: { maintainAspectRatio: false, cutout: '68%', plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 16 } } } },
            });
        </script>
    @endpush
</x-dashboard-layout>
