{{-- Xác minh chứng chỉ công khai (/certificates/verify/{code}) --}}
<x-app-layout :title="$certificate ? 'Xác minh chứng chỉ của '.$certificate->user->name : 'Xác minh chứng chỉ'">
    @push('head') <meta name="robots" content="noindex"> @endpush

    <div class="container-app max-w-2xl py-12 lg:py-16">
        <div class="card overflow-hidden text-center">
            @if ($certificate)
                <div class="bg-gradient-to-br from-emerald-500 to-teal-500 px-6 py-8 text-white">
                    <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-white/20">
                        <x-icon name="shield-check" class="h-10 w-10" />
                    </span>
                    <h1 class="mt-4 text-2xl font-bold">Chứng chỉ hợp lệ</h1>
                    <p class="mt-1 text-emerald-50">Chứng chỉ này do EduVerse cấp và đã được xác minh.</p>
                </div>
                <dl class="divide-y divide-line text-left dark:divide-line-dark">
                    @foreach ([
                        'Học viên' => $certificate->user->name,
                        'Khoá học' => $certificate->course->title,
                        'Giảng viên' => $certificate->course->instructor?->name,
                        'Ngày cấp' => $certificate->issued_at->format('d/m/Y'),
                        'Mã xác minh' => $certificate->code,
                    ] as $label => $value)
                        <div class="flex flex-col gap-1 px-6 py-4 sm:flex-row sm:justify-between">
                            <dt class="text-sm text-muted">{{ $label }}</dt>
                            <dd class="font-semibold sm:text-right {{ $label === 'Mã xác minh' ? 'break-all font-mono text-xs' : '' }}">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
                <div class="border-t border-line p-6 dark:border-line-dark">
                    <x-button :href="route('courses.show', $certificate->course)" variant="outline" icon="book-open">Xem khoá học</x-button>
                </div>
            @elseif (is_null($code))
                {{-- Form tra cứu --}}
                <div class="px-6 py-12">
                    <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-gradient text-white">
                        <x-icon name="shield-check" class="h-9 w-9" />
                    </span>
                    <h1 class="heading-2 mt-4">Xác minh chứng chỉ</h1>
                    <p class="mx-auto mt-2 max-w-md text-muted">Nhập mã xác minh in trên chứng chỉ (hoặc quét mã QR) để kiểm tra tính hợp lệ.</p>
                    <form method="GET" action="{{ route('certificates.verify') }}" class="mx-auto mt-6 flex max-w-md flex-col gap-2 sm:flex-row" data-no-loading>
                        <label for="code" class="sr-only">Mã xác minh</label>
                        <input id="code" name="code" required placeholder="VD: 9b1deb4d-3b7d-4bad-9bdd-2b0d7b3dcb6d" class="form-control font-mono text-sm">
                        <x-button icon="magnifying-glass">Kiểm tra</x-button>
                    </form>
                </div>
            @else
                <div class="px-6 py-12">
                    <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-rose-100 text-danger dark:bg-rose-500/15">
                        <x-icon name="x-circle" class="h-10 w-10" />
                    </span>
                    <h1 class="heading-2 mt-4">Không tìm thấy chứng chỉ</h1>
                    <p class="mx-auto mt-2 max-w-md text-muted">Mã <span class="break-all font-mono text-sm">{{ \Illuminate\Support\Str::limit($code, 60) }}</span> không khớp với chứng chỉ nào do EduVerse cấp. Vui lòng kiểm tra lại đường dẫn.</p>
                    <x-button :href="route('home')" variant="outline" class="mt-6">Về trang chủ</x-button>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
