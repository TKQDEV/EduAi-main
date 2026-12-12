{{-- Thông báo (/notifications). Các payload cũ vẫn hiển thị nguyên văn như lúc được lưu. --}}
<x-app-layout :title="__('notifications.title')">
    @php
    $unreadCount = $unreadCount
        ?? (auth()->check()
            ? auth()->user()->unreadNotifications()->count()
            : 0);
@endphp
    <x-page-header
        :title="__('notifications.title')"
        icon="bell"
        :breadcrumb="[__('notifications.breadcrumb') => null]"
    >
        <x-slot:actions>
            @if (auth()->user()->unreadNotifications()->exists())
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <x-button variant="outline" size="sm" icon="check">
                        {{ __('notifications.mark_all_read') }}
                    </x-button>
                </form>
            @endif
        </x-slot:actions>
    </x-page-header>

    <div class="container-app max-w-3xl py-8 lg:py-10">
        @if ($notifications->isEmpty())
            <div class="card">
                <x-empty-state
                    icon="bell"
                    :title="__('notifications.empty.title')"
                    :description="__('notifications.empty.description')"
                />
            </div>
        @else
            <ul class="card divide-y divide-line overflow-hidden dark:divide-line-dark">
                @foreach ($notifications as $notification)
                    @php($data = is_array($notification->data) ? $notification->data : [])
                    <li>
                        <a
                            href="{{ route('notifications.show', $notification->id) }}"
                            class="flex gap-4 p-4 transition hover:bg-slate-50 dark:hover:bg-slate-800/50 {{ $notification->read_at ? '' : 'bg-primary-50/50 dark:bg-primary-500/5' }}"
                        >
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $notification->read_at ? 'bg-slate-100 text-slate-500 dark:bg-slate-800' : 'bg-primary-100 text-primary-600 dark:bg-primary-500/15' }}">
                                <x-icon :name="$data['icon'] ?? 'bell'" class="h-5 w-5" />
                            </span>

                            <span class="min-w-0 flex-1">
                                <span class="block font-semibold">
                                    {{ $data['title'] ?? __('notifications.fallback_title') }}
                                </span>

                                @if (! empty($data['message']))
                                    <span class="mt-0.5 block line-clamp-2 text-sm text-muted">
                                        {{ $data['message'] }}
                                    </span>
                                @endif

                                <time
                                    class="mt-1 block text-xs text-muted"
                                    datetime="{{ $notification->created_at?->toIso8601String() }}"
                                >
                                    {{ $notification->created_at?->locale(app()->getLocale())->diffForHumans() }}
                                </time>
                            </span>

                            @unless ($notification->read_at)
                                <span
                                    class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full bg-primary-600"
                                    aria-label="{{ __('notifications.unread') }}"
                                ></span>
                            @endunless
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="mt-8">{{ $notifications->links() }}</div>
        @endif
    </div>
</x-app-layout>