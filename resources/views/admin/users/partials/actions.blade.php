{{-- Menu thao tác với một người dùng (đổi vai trò, khoá/mở khoá). Biến: $u --}}
@if ($u->isAdmin() || $u->is(auth()->user()))
    <span class="text-xs text-muted">—</span>
@else
    <x-dropdown align="right" width="56">
        <x-slot:trigger>
            <button type="button" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800" aria-label="Thao tác với {{ $u->name }}">
                <x-icon name="bars-3" class="h-5 w-5" />
            </button>
        </x-slot:trigger>
        <x-slot:content>
            <x-dropdown-link :href="route('admin.users.show', $u)" icon="eye">Xem chi tiết</x-dropdown-link>
            <div class="my-1.5 border-t border-line dark:border-line-dark"></div>
            <p class="px-4 pb-1 text-left text-[11px] font-semibold uppercase tracking-wider text-muted">Đổi vai trò</p>
            @foreach (\App\Models\User::ROLES as $key => $label)
                @continue($key === $u->role)
                <x-dropdown-link href="#" icon="user"
                    x-on:click.prevent="$dispatch('confirm', {
                        url: @js(route('admin.users.role', $u)), method: 'PATCH',
                        title: @js('Đổi vai trò của '.$u->name.'?'),
                        message: @js('Vai trò mới: '.$label.($key === 'admin' ? '. Người này sẽ có toàn quyền quản trị hệ thống!' : '.')),
                        extra: { role: @js($key) }, confirmText: 'Đổi vai trò', variant: @js($key === 'admin' ? 'danger' : 'primary') })">
                    Thành {{ mb_strtolower($label) }}
                </x-dropdown-link>
            @endforeach
            <div class="my-1.5 border-t border-line dark:border-line-dark"></div>
            <x-dropdown-link href="#" :icon="$u->isLocked() ? 'lock-closed' : 'lock-closed'" :danger="! $u->isLocked()"
                x-on:click.prevent="$dispatch('confirm', {
                    url: @js(route('admin.users.lock', $u)), method: 'PATCH',
                    title: @js(($u->isLocked() ? 'Mở khoá tài khoản ' : 'Khoá tài khoản ').$u->name.'?'),
                    message: @js($u->isLocked() ? 'Người dùng có thể đăng nhập lại bình thường.' : 'Người dùng sẽ bị đăng xuất và không thể đăng nhập cho đến khi được mở khoá.'),
                    confirmText: @js($u->isLocked() ? 'Mở khoá' : 'Khoá tài khoản'), variant: @js($u->isLocked() ? 'success' : 'danger') })">
                {{ $u->isLocked() ? 'Mở khoá tài khoản' : 'Khoá tài khoản' }}
            </x-dropdown-link>
        </x-slot:content>
    </x-dropdown>
@endif
