{{-- Chứng chỉ (bản xem trên web) + tải PDF + chia sẻ link xác minh --}}
@php $verifyUrl = $certificate->verifyUrl(); @endphp

<x-app-layout :title="'Chứng chỉ: '.$certificate->course->title">
    <x-page-header title="Chứng chỉ hoàn thành" icon="trophy"
                   :breadcrumb="['Chứng chỉ' => route('certificates.index'), $certificate->course->title => null]">
        <x-slot:actions>
            <x-button :href="route('certificates.download', $certificate)" icon="arrow-down-tray">Tải PDF</x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="container-app py-8 lg:py-10">
        <div class="grid gap-8 lg:grid-cols-[1fr_320px]">
            {{-- Bản xem trước (cùng bố cục với PDF) --}}
            <div class="overflow-x-auto">
                <div class="relative mx-auto aspect-[1.414] min-w-[640px] max-w-4xl bg-white p-4 text-slate-900 shadow-2xl">
                    <div class="flex h-full flex-col items-center justify-between border-[10px] border-double border-amber-400 px-10 py-8 text-center"
                         style="background: radial-gradient(circle at top left, #EEF2FF 0, transparent 40%), radial-gradient(circle at bottom right, #F5F3FF 0, transparent 40%)">
                        <div class="flex items-center gap-2 text-2xl font-bold text-primary-600">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-gradient text-white"><x-icon name="academic-cap" class="h-5 w-5" /></span>
                            EduVerse
                        </div>
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-[.35em] text-amber-600">Chứng chỉ hoàn thành</p>
                            <p class="mt-4 text-sm text-slate-500">Chứng nhận</p>
                            <p class="mt-1 font-serif text-5xl font-bold">{{ $certificate->user->name }}</p>
                            <p class="mt-4 text-sm text-slate-500">đã hoàn thành xuất sắc khoá học</p>
                            <p class="mx-auto mt-1 max-w-xl text-2xl font-semibold text-primary-700">{{ $certificate->course->title }}</p>
                        </div>
                        <div class="flex w-full items-end justify-between text-sm">
                            <div class="text-left">
                                <p class="text-slate-500">Ngày cấp</p>
                                <p class="font-semibold">{{ $certificate->issued_at->format('d/m/Y') }}</p>
                            </div>
                            <div>
                                <p class="font-serif text-xl italic text-slate-700">{{ $certificate->course->instructor?->name }}</p>
                                <p class="mt-1 border-t border-slate-300 px-6 pt-1 text-slate-500">Giảng viên</p>
                            </div>
                            <div class="text-right">
                                {!! QrCode::size(72)->margin(0)->generate($verifyUrl) !!}
                                <p class="mt-1 text-[10px] text-slate-500">Quét để xác minh</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Thông tin + chia sẻ --}}
            <aside class="space-y-4">
                <div class="card p-5">
                    <h2 class="font-semibold">Thông tin chứng chỉ</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div><dt class="text-muted">Học viên</dt><dd class="font-medium">{{ $certificate->user->name }}</dd></div>
                        <div><dt class="text-muted">Khoá học</dt><dd class="font-medium"><a href="{{ route('courses.show', $certificate->course) }}" class="hover:text-primary-600">{{ $certificate->course->title }}</a></dd></div>
                        <div><dt class="text-muted">Ngày cấp</dt><dd class="font-medium">{{ $certificate->issued_at->format('d/m/Y') }}</dd></div>
                        <div><dt class="text-muted">Mã xác minh</dt><dd class="break-all font-mono text-xs">{{ $certificate->code }}</dd></div>
                    </dl>
                </div>

                <div class="card p-5" x-data="{ copied: false }">
                    <h2 class="font-semibold">Chia sẻ</h2>
                    <p class="mt-1 text-sm text-muted">Gửi đường dẫn xác minh cho nhà tuyển dụng hoặc đăng lên hồ sơ của bạn.</p>
                    <div class="mt-3 flex gap-2">
                        <label for="verify-url" class="sr-only">Đường dẫn xác minh</label>
                        <input id="verify-url" value="{{ $verifyUrl }}" readonly class="form-control text-xs" @focus="$el.select()">
                        <x-button type="button" variant="secondary" size="sm"
                                  @click="navigator.clipboard.writeText(@js($verifyUrl)); copied = true; window.toast('Đã sao chép đường dẫn'); setTimeout(() => copied = false, 2000)">
                            <span x-text="copied ? 'Đã chép' : 'Sao chép'"></span>
                        </x-button>
                    </div>
                    <div class="mt-3 flex gap-2">
                        <x-button :href="'https://www.linkedin.com/sharing/share-offsite/?url='.urlencode($verifyUrl)" target="_blank" rel="noopener" variant="outline" size="sm" block>LinkedIn</x-button>
                        <x-button :href="'https://www.facebook.com/sharer/sharer.php?u='.urlencode($verifyUrl)" target="_blank" rel="noopener" variant="outline" size="sm" block>Facebook</x-button>
                    </div>
                    <a href="{{ $verifyUrl }}" target="_blank" class="mt-3 inline-flex items-center gap-1 text-sm font-medium text-primary-600 hover:underline dark:text-primary-400">
                        Xem trang xác minh công khai <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
