{{-- Thông báo (/notifications) --}}
<x-app-layout title="Thông báo">
    <x-page-header title="Thông báo" icon="bell" :breadcrumb="['Thông báo' => null]">
        <x-slot:actions>
            @if (auth()->user()->unreadNotifications()->exists())
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <x-button variant="outline" size="sm" icon="check">Đánh dấu tất cả đã đọc</x-button>
                </form>
            @endif
        </x-slot:actions>
    </x-page-header>

    <div class="container-app max-w-3xl py-8 lg:py-10">
        @if ($notifications->isEmpty())
            <div class="card">
                <x-empty-state icon="bell" title="Chưa có thông báo nào" description="Thông báo về đơn hàng, hỏi đáp và chứng chỉ sẽ hiển thị tại đây." />
            </div>
        @else
            <ul class="card divide-y divide-line overflow-hidden dark:divide-line-dark">
                @foreach ($notifications as $notification)
                    @php $data = $notification->data; @endphp
                    <li>
                        <a href="{{ route('notifications.show', $notification->id) }}"
                           class="flex gap-4 p-4 transition hover:bg-slate-50 dark:hover:bg-slate-800/50 {{ $notification->read_at ? '' : 'bg-primary-50/50 dark:bg-primary-500/5' }}">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $notification->read_at ? 'bg-slate-100 text-slate-500 dark:bg-slate-800' : 'bg-primary-100 text-primary-600 dark:bg-primary-500/15' }}">
                                <x-icon :name="$data['icon'] ?? 'bell'" class="h-5 w-5" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="font-semibold">{{ $data['title'] ?? 'Thông báo' }}</p>
                                @if (! empty($data['message']))
                                    <p class="mt-0.5 line-clamp-2 text-sm text-muted">{{ $data['message'] }}</p>
                                @endif
                                <time class="mt-1 block text-xs text-muted" datetime="{{ $notification->created_at->toIso8601String() }}">{{ $notification->created_at->diffForHumans() }}</time>
                            </div>
                            @unless ($notification->read_at)
                                <span class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-primary-600" aria-label="Chưa đọc"></span>
                            @endunless
                        </a>
                    </li>
                @endforeach
            </ul>
            <div class="mt-8">{{ $notifications->links() }}</div>
        @endif
    </div>
</x-app-layout>
