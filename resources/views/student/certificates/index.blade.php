{{-- Chứng chỉ của tôi (/certificates) --}}
<x-app-layout title="Chứng chỉ của tôi">
    <x-page-header title="Chứng chỉ của tôi" icon="trophy" :breadcrumb="['Khoá học của tôi' => route('student.my-courses'), 'Chứng chỉ' => null]"
                   :subtitle="$certificates->count() ? $certificates->count().' chứng chỉ đã nhận' : 'Hoàn thành khoá học để nhận chứng chỉ'" />

    <div class="container-app py-8 lg:py-10">
        @if ($certificates->isEmpty())
            <div class="card">
                <x-empty-state icon="trophy" title="Bạn chưa có chứng chỉ nào"
                               description="Hoàn thành 100% bài học và đạt tất cả bài trắc nghiệm của khoá học để nhận chứng chỉ."
                               action="Tiếp tục học" :href="route('student.my-courses')" />
            </div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($certificates as $certificate)
                    <article class="card card-hover overflow-hidden">
                        {{-- Mô phỏng chứng chỉ thu nhỏ --}}
                        <a href="{{ route('certificates.show', $certificate) }}" class="block bg-gradient-to-br from-primary-600 to-violet-600 p-3">
                            <div class="flex aspect-[1.414] flex-col items-center justify-center rounded-lg border-4 border-double border-amber-300/80 bg-white px-4 text-center dark:bg-slate-50">
                                <p class="text-[10px] font-semibold uppercase tracking-[.25em] text-amber-600">Chứng chỉ hoàn thành</p>
                                <p class="mt-2 line-clamp-1 font-serif text-xl font-bold text-slate-900">{{ auth()->user()->name }}</p>
                                <p class="mt-1 line-clamp-2 text-xs text-slate-600">{{ $certificate->course->title }}</p>
                            </div>
                        </a>
                        <div class="p-4">
                            <h2 class="line-clamp-2 font-semibold">{{ $certificate->course->title }}</h2>
                            <p class="mt-1 text-sm text-muted">Cấp ngày {{ $certificate->issued_at->format('d/m/Y') }} · {{ $certificate->course->instructor?->name }}</p>
                            <div class="mt-4 flex gap-2">
                                <x-button :href="route('certificates.show', $certificate)" size="sm" variant="secondary" block>Xem</x-button>
                                <x-button :href="route('certificates.download', $certificate)" size="sm" variant="outline" icon="arrow-down-tray" block>Tải PDF</x-button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
