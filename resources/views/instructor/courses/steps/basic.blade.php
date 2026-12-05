{{-- Bước 1: thông tin cơ bản + ảnh bìa (xem trước trước khi tải lên) --}}
<form method="POST" enctype="multipart/form-data"
      action="{{ $course->exists ? route('instructor.courses.update', [$course, 1]) : route('instructor.courses.store') }}"
      class="card p-6">
    @csrf
    @if ($course->exists) @method('PUT') @endif

    <fieldset @disabled($readonly) class="space-y-5">
        <legend class="sr-only">Thông tin cơ bản</legend>

        <div x-data="{ len: @js(mb_strlen(old('title', $course->title ?? ''))) }">
            <x-input name="title" label="Tiêu đề khoá học" :value="$course->title" required maxlength="200"
                     placeholder="VD: Laravel 12 từ cơ bản đến dự án thực tế" x-on:input="len = $event.target.value.length" />
            <p class="mt-1 text-right text-xs text-muted"><span x-text="len"></span>/200 · tối thiểu 10 ký tự</p>
        </div>

        @if (! $course->isPublished())
            <x-input name="slug" label="Đường dẫn (tuỳ chọn)" :value="$course->exists ? $course->slug : null"
                     placeholder="tu-dong-tao-tu-tieu-de" hint="Để trống để tự tạo từ tiêu đề. Chỉ gồm chữ không dấu, số và dấu gạch ngang." />
        @else
            <div>
                <span class="form-label">Đường dẫn</span>
                <p class="rounded-xl bg-slate-50 px-4 py-2.5 font-mono text-sm text-muted dark:bg-slate-900">{{ route('courses.show', $course) }}</p>
            </div>
        @endif

        <div class="grid gap-5 sm:grid-cols-3">
            <x-select name="category_id" label="Danh mục" :options="$categories" :value="$course->category_id" placeholder="Chọn danh mục" required />
            <x-select name="level" label="Trình độ" :options="config('eduverse.levels')" :value="$course->level" required />
            <x-select name="language" label="Ngôn ngữ" :options="['Tiếng Việt' => 'Tiếng Việt', 'English' => 'English']" :value="$course->language" required />
        </div>

        <div x-data="{ len: @js(mb_strlen(old('short_description', $course->short_description ?? ''))) }">
            <x-textarea name="short_description" label="Mô tả ngắn" rows="3" :value="$course->short_description" required maxlength="500"
                        placeholder="1–2 câu giới thiệu hiển thị trên thẻ khoá học và kết quả tìm kiếm" x-on:input="len = $event.target.value.length" />
            <p class="mt-1 text-right text-xs text-muted"><span x-text="len"></span>/500</p>
        </div>

        <x-input name="intro_video" label="Video giới thiệu (YouTube)" icon="play-circle" :value="$course->intro_video"
                 placeholder="https://www.youtube.com/watch?v=..." hint="Dán link YouTube hoặc mã video 11 ký tự. Học viên xem được khi chưa mua." />

        {{-- Ảnh bìa: kéo thả hoặc chọn file, xem trước ngay --}}
        <div x-data="thumbnailPicker(@js($course->thumbnail ? $course->thumbnail_url : null))">
            <span class="form-label">Ảnh bìa @if (! $course->thumbnail) <span class="text-danger">*</span> @endif</span>
            <div class="grid gap-4 sm:grid-cols-2">
                <label for="thumbnail"
                       class="flex aspect-video cursor-pointer flex-col items-center justify-center gap-2 rounded-2xl border-2 border-dashed p-4 text-center transition"
                       :class="dragging ? 'border-primary-500 bg-primary-50 dark:bg-primary-500/10' : 'border-line hover:border-primary-300 dark:border-line-dark'"
                       x-on:dragover.prevent="dragging = true" x-on:dragleave.prevent="dragging = false" x-on:drop.prevent="drop($event)">
                    <x-icon name="photo" class="h-10 w-10 text-slate-400" />
                    <span class="text-sm font-medium">Kéo thả ảnh vào đây hoặc <span class="text-primary-600">chọn file</span></span>
                    <span class="text-xs text-muted">JPG, PNG, WEBP · tối đa 2MB · tối thiểu 640×360</span>
                    <input id="thumbnail" name="thumbnail" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" x-ref="input" x-on:change="pick($event.target.files[0])">
                </label>
                <div class="relative aspect-video overflow-hidden rounded-2xl bg-slate-100 dark:bg-slate-800">
                    <template x-if="preview">
                        <img :src="preview" alt="Xem trước ảnh bìa" class="h-full w-full object-cover">
                    </template>
                    <div x-show="!preview" class="flex h-full items-center justify-center text-sm text-muted">Chưa có ảnh bìa</div>
                    <span x-show="fileName" x-cloak class="absolute bottom-2 left-2 right-2 truncate rounded-lg bg-black/60 px-2 py-1 text-xs text-white" x-text="fileName"></span>
                </div>
            </div>
            <p x-show="error" x-cloak class="mt-1.5 text-sm text-danger" x-text="error"></p>
            @error('thumbnail')
                <p class="mt-1.5 flex items-center gap-1 text-sm text-danger"><x-icon name="exclamation-triangle" class="h-4 w-4" /> {{ $message }}</p>
            @enderror
        </div>
    </fieldset>

    @unless ($readonly)
        <div class="mt-8 flex flex-col-reverse gap-3 border-t border-line pt-6 dark:border-line-dark sm:flex-row sm:justify-end">
            @if ($course->exists)
                <x-button variant="outline" name="action" value="stay">Lưu</x-button>
            @endif
            <x-button icon-right="arrow-right">{{ $course->exists ? 'Lưu & tiếp tục' : 'Tạo bản nháp & tiếp tục' }}</x-button>
        </div>
    @endunless
</form>
