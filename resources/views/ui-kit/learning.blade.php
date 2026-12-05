{{-- Xem trước layout trang học với Plyr player và sidebar giáo trình --}}
@php
    $sections = [
        ['title' => 'Chương 1: Giới thiệu', 'lessons' => [['Laravel là gì?', 320, true], ['Cài đặt môi trường', 610, true], ['Cấu trúc thư mục', 480, false]]],
        ['title' => 'Chương 2: Routing & Controller', 'lessons' => [['Định nghĩa route', 540, false], ['Controller và Request', 720, false], ['Quiz: Routing', 0, false]]],
        ['title' => 'Chương 3: Blade Template', 'lessons' => [['Layout và Component', 830, false], ['Tài liệu: Cheat sheet Blade', 0, false]]],
    ];
@endphp

<x-learning-layout title="Cấu trúc thư mục" course-title="Laravel 11 từ cơ bản đến nâng cao" :progress="25" :back-url="route('ui-kit.index')">
    <div class="bg-black">
        <div class="mx-auto max-w-6xl">
            <div class="plyr__video-embed" id="demo-player">
                <iframe src="https://www.youtube.com/embed/aqz-KE-bpKQ?origin={{ url('/') }}&amp;iv_load_policy=3&amp;modestbranding=1&amp;playsinline=1&amp;rel=0"
                        allowfullscreen allow="autoplay" title="Video bài học"></iframe>
            </div>
        </div>
    </div>

    <div class="mx-auto max-w-5xl px-4 py-6 sm:px-6" x-data="{ tab: 'overview' }">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-bold">Bài 3: Cấu trúc thư mục</h2>
            <div class="flex gap-2">
                <x-button variant="outline" size="sm" icon="chevron-left" type="button">Bài trước</x-button>
                <x-button size="sm" icon-right="chevron-right" type="button">Bài tiếp</x-button>
            </div>
        </div>

        <div class="mt-6 flex gap-1 overflow-x-auto border-b border-line dark:border-line-dark" role="tablist">
            @foreach (['overview' => 'Tổng quan', 'qa' => 'Hỏi đáp', 'notes' => 'Ghi chú', 'files' => 'Tài liệu'] as $key => $label)
                <button type="button" role="tab" @click="tab = '{{ $key }}'" :aria-selected="(tab === '{{ $key }}').toString()"
                        class="-mb-px whitespace-nowrap border-b-2 px-4 py-3 text-sm font-semibold transition"
                        :class="tab === '{{ $key }}' ? 'border-primary-600 text-primary-700 dark:text-primary-300' : 'border-transparent text-muted hover:text-ink dark:hover:text-white'">
                    {{ $label }}
                </button>
            @endforeach
        </div>
        <div class="py-6">
            <div x-show="tab === 'overview'" class="prose max-w-none dark:prose-invert">
                <p>Trong bài này bạn sẽ tìm hiểu cấu trúc thư mục của một dự án Laravel: <code>app/</code>, <code>routes/</code>, <code>resources/views</code>...</p>
            </div>
            <div x-show="tab === 'qa'" x-cloak><x-empty-state compact title="Chưa có câu hỏi" description="Hãy là người đầu tiên đặt câu hỏi cho bài học này." icon="chat-bubble" /></div>
            <div x-show="tab === 'notes'" x-cloak><x-empty-state compact title="Chưa có ghi chú" description="Ghi chú sẽ gắn với mốc thời gian của video." icon="pencil" /></div>
            <div x-show="tab === 'files'" x-cloak><x-empty-state compact title="Không có tài liệu đính kèm" icon="document-text" /></div>
        </div>
    </div>

    <x-slot:sidebar>
        @foreach ($sections as $si => $section)
            <div x-data="{ open: {{ $si === 0 ? 'true' : 'false' }} }" class="border-b border-line dark:border-line-dark">
                <button type="button" @click="open = !open" :aria-expanded="open.toString()"
                        class="flex w-full items-center justify-between gap-2 bg-slate-50 px-4 py-3 text-left dark:bg-slate-900/40">
                    <span>
                        <span class="block text-sm font-semibold">{{ $section['title'] }}</span>
                        <span class="text-xs text-muted">{{ count($section['lessons']) }} bài</span>
                    </span>
                    <x-icon name="chevron-down" class="h-4 w-4 transition" x-bind:class="open && 'rotate-180'" />
                </button>
                <ul x-show="open" x-collapse>
                    @foreach ($section['lessons'] as $li => [$name, $duration, $done])
                        @php $current = $si === 0 && $li === 2; @endphp
                        <li>
                            <a href="#" class="flex items-start gap-3 px-4 py-3 text-sm transition {{ $current ? 'bg-primary-50 dark:bg-primary-500/10' : 'hover:bg-slate-50 dark:hover:bg-slate-800/50' }}">
                                <input type="checkbox" @checked($done) class="mt-0.5 rounded border-slate-300 text-success focus:ring-success" aria-label="Đánh dấu hoàn thành {{ $name }}">
                                <span class="flex-1">
                                    <span class="{{ $current ? 'font-semibold text-primary-700 dark:text-primary-300' : '' }}">{{ $name }}</span>
                                    <span class="mt-1 flex items-center gap-1 text-xs text-muted">
                                        <x-icon :name="str_starts_with($name, 'Quiz') ? 'check-circle' : (str_starts_with($name, 'Tài liệu') ? 'document-text' : 'play-circle')" class="h-3.5 w-3.5" />
                                        {{ $duration ? format_duration($duration, false) : (str_starts_with($name, 'Quiz') ? 'Trắc nghiệm' : 'Tài liệu') }}
                                    </span>
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </x-slot:sidebar>

    @push('scripts')
        <script type="module">
            const Plyr = await window.loadPlyr();
            new Plyr('#demo-player', { i18n: { speed: 'Tốc độ', normal: 'Bình thường', quality: 'Chất lượng' } });
        </script>
    @endpush
</x-learning-layout>
