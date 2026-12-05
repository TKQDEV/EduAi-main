{{-- Danh mục 2 cấp: cây danh mục + form thêm / sửa trong modal --}}
@php
    $reopen = old('_form') === 'category';
    $old = $reopen ? [
        'id' => old('_id') ? (int) old('_id') : null, 'name' => old('name'), 'slug' => old('slug'), 'parent_id' => old('parent_id', ''),
        'icon' => old('icon', ''), 'description' => old('description'), 'sort_order' => old('sort_order', 0),
    ] : null;
    $rootOptions = $roots->pluck('name', 'id');
    $toData = fn ($c) => ['id' => $c->id, 'name' => $c->name, 'slug' => $c->slug, 'parent_id' => (string) ($c->parent_id ?? ''),
        'icon' => $c->icon ?? '', 'description' => $c->description, 'sort_order' => $c->sort_order,
        'url' => route('admin.categories.update', $c), 'has_children' => $c->relationLoaded('children') && $c->children->isNotEmpty()];
    $data = $roots->flatMap(fn ($r) => collect([$toData($r)])->merge($r->children->map($toData)))->keyBy('id');
    $err = fn ($k) => $reopen && $errors->has($k) ? '<p class="mt-1.5 text-sm text-danger">'.e($errors->first($k)).'</p>' : '';
@endphp
<x-dashboard-layout area="admin" title="Danh mục" subtitle="Danh mục 2 cấp hiển thị trên menu và bộ lọc khoá học">
    <x-slot:actions>
        <x-button type="button" icon="plus" x-data x-on:click="$dispatch('category-form', {})">Thêm danh mục</x-button>
    </x-slot:actions>

    <div x-data="{
            items: @js($data),
            form: {},
            blank: { id: null, name: '', slug: '', parent_id: '', icon: '', description: '', sort_order: 0 },
            open(id = null, parent = '') {
                this.form = id ? { ...this.items[id] } : { ...this.blank, parent_id: String(parent ?? '') };
                this.$dispatch('open-modal', 'category-form');
            },
            init() {
                @if ($reopen) this.form = { ...this.blank, ...@js($old), url: this.items[@js($old['id'])]?.url }; this.$nextTick(() => this.$dispatch('open-modal', 'category-form')); @endif
            },
         }" x-on:category-form.window="open($event.detail.id, $event.detail.parent)">

        <div class="grid gap-4 md:grid-cols-2">
            @forelse ($roots as $root)
                <div class="card overflow-hidden">
                    <div class="flex items-center gap-3 border-b border-line p-4 dark:border-line-dark">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-600 dark:bg-violet-500/15 dark:text-violet-300">
                            <x-icon :name="$root->icon ?: 'tag'" class="h-5 w-5" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-semibold">{{ $root->name }}</p>
                            <p class="text-xs text-muted">/{{ $root->slug }} · {{ $root->courses_count + $root->children->sum('courses_count') }} khoá · thứ tự {{ $root->sort_order }}</p>
                        </div>
                        <button type="button" x-on:click="open(null, {{ $root->id }})" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-violet-600 dark:hover:bg-slate-800" title="Thêm danh mục con" aria-label="Thêm danh mục con vào {{ $root->name }}"><x-icon name="plus" class="h-4 w-4" /></button>
                        <button type="button" x-on:click="open({{ $root->id }})" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-violet-600 dark:hover:bg-slate-800" aria-label="Sửa {{ $root->name }}"><x-icon name="pencil" class="h-4 w-4" /></button>
                        <button type="button" class="rounded-lg p-2 text-slate-500 hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-500/10" aria-label="Xoá {{ $root->name }}"
                                x-on:click="$dispatch('confirm', { url: @js(route('admin.categories.destroy', $root)), method: 'DELETE', title: @js('Xoá danh mục “'.$root->name.'”?'), message: 'Chỉ xoá được danh mục không có danh mục con và không có khoá học.', confirmText: 'Xoá' })">
                            <x-icon name="trash" class="h-4 w-4" />
                        </button>
                    </div>
                    <ul class="divide-y divide-line dark:divide-line-dark">
                        @forelse ($root->children as $child)
                            <li class="flex items-center gap-3 px-4 py-2.5 pl-8 text-sm">
                                <span class="text-slate-300">└</span>
                                <span class="flex-1 truncate">{{ $child->name }} <span class="text-xs text-muted">· {{ $child->courses_count }} khoá</span></span>
                                <button type="button" x-on:click="open({{ $child->id }})" class="rounded-lg p-1.5 text-slate-500 hover:bg-slate-100 hover:text-violet-600 dark:hover:bg-slate-800" aria-label="Sửa {{ $child->name }}"><x-icon name="pencil" class="h-4 w-4" /></button>
                                <button type="button" class="rounded-lg p-1.5 text-slate-500 hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-500/10" aria-label="Xoá {{ $child->name }}"
                                        x-on:click="$dispatch('confirm', { url: @js(route('admin.categories.destroy', $child)), method: 'DELETE', title: @js('Xoá danh mục “'.$child->name.'”?'), confirmText: 'Xoá' })">
                                    <x-icon name="trash" class="h-4 w-4" />
                                </button>
                            </li>
                        @empty
                            <li class="px-4 py-3 text-sm text-muted">Chưa có danh mục con.</li>
                        @endforelse
                    </ul>
                </div>
            @empty
                <div class="card md:col-span-2"><x-empty-state icon="tag" title="Chưa có danh mục" /></div>
            @endforelse
        </div>

        @php $formTitle = new \Illuminate\Support\HtmlString('<span x-text="form.id ? \'Sửa danh mục\' : \'Thêm danh mục\'"></span>'); @endphp
        <x-modal name="category-form" :title="$formTitle" max-width="lg">
            <form method="POST" :action="form.id ? form.url : @js(route('admin.categories.store'))" id="category-form" class="space-y-4">
                @csrf
                <input type="hidden" name="_method" :value="form.id ? 'PUT' : 'POST'">
                <input type="hidden" name="_form" value="category">
                <input type="hidden" name="_id" :value="form.id ?? ''">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="cat-name" class="form-label">Tên danh mục <span class="text-danger">*</span></label>
                        <input id="cat-name" name="name" x-model="form.name" required maxlength="100" class="form-control">
                        {!! $err('name') !!}
                    </div>
                    <div>
                        <label for="cat-slug" class="form-label">Đường dẫn</label>
                        <input id="cat-slug" name="slug" x-model="form.slug" maxlength="120" class="form-control" placeholder="Tự tạo từ tên">
                        {!! $err('slug') !!}
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="sm:col-span-2">
                        <label for="cat-parent" class="form-label">Danh mục cha</label>
                        <select id="cat-parent" name="parent_id" x-model="form.parent_id" class="form-control pr-10" :disabled="form.has_children">
                            <option value="">— Danh mục gốc —</option>
                            @foreach ($rootOptions as $id => $name)
                                <option value="{{ $id }}" x-bind:disabled="form.id === {{ $id }}">{{ $name }}</option>
                            @endforeach
                        </select>
                        <p x-show="form.has_children" class="mt-1 text-xs text-muted">Danh mục đang có danh mục con nên luôn là danh mục gốc.</p>
                        {!! $err('parent_id') !!}
                    </div>
                    <div>
                        <label for="cat-order" class="form-label">Thứ tự</label>
                        <input id="cat-order" type="number" name="sort_order" x-model="form.sort_order" min="0" max="999" class="form-control">
                    </div>
                </div>
                <fieldset>
                    <legend class="form-label">Biểu tượng</legend>
                    <div class="grid grid-cols-8 gap-2">
                        @foreach ($icons as $icon)
                            <label class="flex cursor-pointer items-center justify-center rounded-lg border-2 p-2 transition"
                                   :class="form.icon === '{{ $icon }}' ? 'border-violet-500 bg-violet-50 text-violet-600 dark:bg-violet-500/10' : 'border-line text-slate-500 hover:border-violet-200 dark:border-line-dark'" title="{{ $icon }}">
                                <input type="radio" name="icon" value="{{ $icon }}" x-model="form.icon" class="sr-only">
                                <x-icon :name="$icon" class="h-5 w-5" />
                            </label>
                        @endforeach
                    </div>
                </fieldset>
                <div>
                    <label for="cat-desc" class="form-label">Mô tả ngắn</label>
                    <input id="cat-desc" name="description" x-model="form.description" maxlength="255" class="form-control">
                </div>
            </form>
            <x-slot:footer>
                <x-button type="button" variant="secondary" x-on:click="$dispatch('close-modal', 'category-form')">Huỷ</x-button>
                <x-button form="category-form" icon="check">Lưu</x-button>
            </x-slot:footer>
        </x-modal>
    </div>
</x-dashboard-layout>
