{{-- Khung xương thẻ khoá học khi đang tải. <x-course-card-skeleton /> --}}
<div {{ $attributes->merge(['class' => 'card overflow-hidden']) }} aria-hidden="true">
    <div class="skeleton aspect-video rounded-none"></div>
    <div class="space-y-3 p-4">
        <div class="skeleton h-4 w-full"></div>
        <div class="skeleton h-4 w-2/3"></div>
        <div class="skeleton h-3 w-1/3"></div>
        <div class="skeleton h-3 w-1/2"></div>
        <div class="skeleton h-5 w-1/3"></div>
    </div>
</div>
