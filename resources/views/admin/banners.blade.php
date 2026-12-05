{{-- Banner trang chủ --}}
@php
    $reopen = old('_form') === 'banner';
    $data = $banners->mapWithKeys(fn ($b) => [$b->id => [
        'id' => $b->id, 'title' => $b->title, 'subtitle' => $b->subtitle, 'link' => $b->link, 'button_text' => $b->button_text,
        'is_active' => $b->is_active, 'image_url' => $b->image_url, 'url' => route('admin.banners.update', $b),
    ]]);
    $old = $reopen ? ['id' => old('_id') ? (int) old('_id') : null, 'title' => old('title'), 'subtitle' => old('subtitle'), 'link' => old('link'),
        'button_text' => old('button_text'), 'is_active' => (bool) old('is_active')] : null;
    $err = fn ($k) => $reopen && $errors->has($k) ? '<p class="mt-1.5 text-sm text-danger">'.e($errors->first($k)).'</p>' : '';
    $formTitle = new \Illuminate\Support\HtmlString('<span x-text="form.id ? \'Sửa banner\' : \'Thêm banner\'"></span>');
@endphp
<x-dashboard-layout area="admin" title="Banner trang chủ" subtitle="Slider hiển thị ở trang chủ. Kéo thả để đổi thứ tự.">
    <x-slot:actions>
        <x-button type="button" icon="plus" x-data x-on:click="$dispatch('banner-form', {})">Thêm banner</x-button>
    </x-slot:actions>

    <div x-data="{
            items: @js($data),
            form: {}, preview: null,
            blank: { id: null, title: '', subtitle: '', link: '', button_text: '', is_active: true, image_url: null },
            open(id = null) {
                this.form = id ? { ...this.items[id] } : { ...this.blank };
                this.preview = this.form.image_url;
                this.$dispatch('open-modal', 'banner-form');
            },
            pick(e) { const f = e.target.files[0]; if (f) this.preview = URL.createObjectURL(f) },
            init() {
                @if ($reopen) this.form = { ...this.blank, ...(this.items[@js($old['id'])] || {}), ...@js($old) }; this.preview = this.form.image_url; this.$nextTick(() => this.$dispatch('open-modal', 'banner-form')); @endif
            },
         }" x-on:banner-form.window="open($event.detail.id)">

        @if ($banners->isEmpty())
            <div class="card"><x-empty-state icon="photo" title="Chưa có banner" description="Banner giúp quảng bá khoá học, chương trình khuyến mãi ngay trên trang chủ." /></div>
        @else
            <ul class="grid gap-4 md:grid-cols-2 xl:grid-cols-3" x-data="sortableList(@js(route('admin.banners.reorder')))">
                @foreach ($banners as $banner)
                    <li data-id="{{ $banner->id }}" @class(['card overflow-hidden', 'opacity-60' => ! $banner->is_active])>
                        <div class="relative aspect-[8/3] bg-slate-100 dark:bg-slate-800">
                            <img src="{{ $banner->image_url }}" alt="" class="h-full w-full object-cover" loading="lazy">
                            <span class="sort-handle absolute left-2 top-2 cursor-grab rounded-lg bg-black/50 px-2 py-1 font-mono text-sm text-white" title="Kéo để sắp xếp">⋮⋮ <span data-index>{{ $loop->iteration }}</span></span>
                            @unless ($banner->is_active) <span class="absolute right-2 top-2"><x-badge color="gray">Đang ẩn</x-badge></span> @endunless
                        </div>
                        <div class="p-4">
                            <p class="truncate font-semibold">{{ $banner->title }}</p>
                            <p class="truncate text-sm text-muted">{{ $banner->subtitle ?: '—' }}</p>
                            <p class="mt-1 truncate text-xs text-muted">{{ $banner->link ? '→ '.$banner->link : 'Không có liên kết' }}</p>
                            <div class="mt-3 flex gap-1">
                                <form method="POST" action="{{ route('admin.banners.toggle', $banner) }}">
                                    @csrf @method('PATCH')
                                    <x-button size="sm" variant="ghost" :icon="$banner->is_active ? 'x-circle' : 'eye'">{{ $banner->is_active ? 'Ẩn' : 'Hiện' }}</x-button>
                                </form>
                                <x-button type="button" size="sm" variant="ghost" icon="pencil" x-on:click="$dispatch('banner-form', { id: {{ $banner->id }} })">Sửa</x-button>
                                <x-button type="button" size="sm" variant="ghost" icon="trash" class="ml-auto !text-rose-600"
                                          x-on:click="$dispatch('confirm', { url: @js(route('admin.banners.destroy', $banner)), method: 'DELETE', title: 'Xoá banner này?', confirmText: 'Xoá' })">Xoá</x-button>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif

        <x-modal name="banner-form" :title="$formTitle" max-width="xl">
            <form method="POST" :action="form.id ? items[form.id].url : @js(route('admin.banners.store'))" enctype="multipart/form-data" id="banner-form" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" :value="form.id ? 'PUT' : 'POST'">
                <input type="hidden" name="_form" value="banner">
                <input type="hidden" name="_id" :value="form.id ?? ''">
                <div>
                    <span class="form-label">Ảnh banner <span x-show="!form.id" class="text-danger">*</span></span>
                    <label class="relative block aspect-[8/3] cursor-pointer overflow-hidden rounded-xl border-2 border-dashed border-line bg-slate-50 hover:border-violet-300 dark:border-line-dark dark:bg-slate-900/40">
                        <img x-show="preview" :src="preview" alt="Xem trước banner" class="h-full w-full object-cover">
                        <span x-show="!preview" class="flex h-full flex-col items-center justify-center gap-1 text-sm text-muted"><x-icon name="photo" class="h-8 w-8" /> Chọn ảnh (tối thiểu 1200×400, tối đa 3MB)</span>
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="sr-only" x-on:change="pick($event)">
                    </label>
                    {!! $err('image') !!}
                </div>
                <div>
                    <label for="banner-title" class="form-label">Tiêu đề <span class="text-danger">*</span></label>
                    <input id="banner-title" name="title" x-model="form.title" required maxlength="150" class="form-control">
                    {!! $err('title') !!}
                </div>
                <div>
                    <label for="banner-subtitle" class="form-label">Mô tả</label>
                    <input id="banner-subtitle" name="subtitle" x-model="form.subtitle" maxlength="255" class="form-control">
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="banner-link" class="form-label">Liên kết</label>
                        <input id="banner-link" name="link" x-model="form.link" maxlength="255" class="form-control" placeholder="/courses hoặc https://...">
                        {!! $err('link') !!}
                    </div>
                    <div>
                        <label for="banner-btn" class="form-label">Chữ trên nút</label>
                        <input id="banner-btn" name="button_text" x-model="form.button_text" maxlength="50" class="form-control" placeholder="Xem ngay">
                    </div>
                </div>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="is_active" value="1" x-model="form.is_active" class="rounded border-line text-violet-600"> Hiển thị trên trang chủ
                </label>
            </form>
            <x-slot:footer>
                <x-button type="button" variant="secondary" x-on:click="$dispatch('close-modal', 'banner-form')">Huỷ</x-button>
                <x-button form="banner-form" icon="check">Lưu banner</x-button>
            </x-slot:footer>
        </x-modal>
    </div>
</x-dashboard-layout>
