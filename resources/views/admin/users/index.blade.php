{{-- Quản lý người dùng --}}
@php $roleColors = ['student' => 'gray', 'instructor' => 'indigo', 'admin' => 'violet']; @endphp
<x-dashboard-layout area="admin" title="Người dùng" subtitle="Tìm kiếm, khoá tài khoản và phân quyền">
    <div class="card overflow-hidden">
        <div class="space-y-4 border-b border-line p-5 dark:border-line-dark">
            <x-filter-tabs param="role" :active="$role" :tabs="['' => ['Tất cả', $roleCounts->sum()]]
                + collect(\App\Models\User::ROLES)->map(fn ($label, $key) => [$label, $roleCounts[$key] ?? 0])->all()" />
            <form method="GET" class="grid gap-3 sm:grid-cols-3" data-no-loading>
                <input type="hidden" name="role" value="{{ $role }}">
                <div class="relative sm:col-span-2">
                    <x-icon name="magnifying-glass" class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Tên, email hoặc số điện thoại..." aria-label="Tìm người dùng" class="form-control py-2 pl-11">
                </div>
                <select name="status" class="form-control py-2 pr-10" aria-label="Lọc trạng thái" onchange="this.form.submit()">
                    <option value="">Mọi trạng thái</option>
                    <option value="active" @selected($status === 'active')>Đang hoạt động</option>
                    <option value="locked" @selected($status === 'locked')>Đã khoá</option>
                </select>
            </form>
        </div>

        @if ($users->isEmpty())
            <x-empty-state compact icon="users" title="Không tìm thấy người dùng" />
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-muted dark:bg-slate-900/40">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Người dùng</th>
                            <th class="px-5 py-3 font-semibold">Vai trò</th>
                            <th class="px-5 py-3 font-semibold">Trạng thái</th>
                            <th class="px-5 py-3 text-right font-semibold">Khoá học</th>
                            <th class="px-5 py-3 text-right font-semibold">Đã chi</th>
                            <th class="px-5 py-3 font-semibold">Tham gia</th>
                            <th class="px-5 py-3"><span class="sr-only">Hành động</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line dark:divide-line-dark">
                        @foreach ($users as $u)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                                <td class="px-5 py-3">
                                    <a href="{{ route('admin.users.show', $u) }}" class="flex items-center gap-3">
                                        <x-avatar :src="$u->avatar_url" :name="$u->name" size="sm" />
                                        <span class="min-w-0">
                                            <span class="block truncate font-medium hover:text-violet-600">{{ $u->name }} @if ($u->is(auth()->user())) <span class="text-xs text-muted">(bạn)</span> @endif</span>
                                            <span class="block truncate text-xs text-muted">{{ $u->email }} @unless ($u->email_verified_at) · <span class="text-amber-600">chưa xác thực</span> @endunless</span>
                                        </span>
                                    </a>
                                </td>
                                <td class="px-5 py-3"><x-badge :color="$roleColors[$u->role]">{{ $u->role_label }}</x-badge></td>
                                <td class="px-5 py-3">
                                    @if ($u->isLocked()) <x-badge color="rose" dot>Đã khoá</x-badge> @else <x-badge color="emerald" dot>Hoạt động</x-badge> @endif
                                </td>
                                <td class="px-5 py-3 text-right text-muted">
                                    {{ $u->role === 'instructor' ? $u->courses_count.' đang dạy' : $u->enrollments_count.' đã học' }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-3 text-right font-medium">{{ vnd($u->spent ?? 0) }}</td>
                                <td class="whitespace-nowrap px-5 py-3 text-muted">{{ $u->created_at->format('d/m/Y') }}</td>
                                <td class="px-5 py-3 text-right">
                                    @include('admin.users.partials.actions', ['u' => $u])
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($users->hasPages())
                <div class="border-t border-line p-5 dark:border-line-dark">{{ $users->links() }}</div>
            @endif
        @endif
    </div>
</x-dashboard-layout>
