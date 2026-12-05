{{--
    Ô nhập liệu có nhãn, icon, gợi ý và lỗi validation.
    <x-input name="email" type="email" label="Email" icon="user" required />
    Giá trị cũ (old()) và lỗi được lấy tự động theo "name".
--}}
@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'icon' => null,
    'hint' => null,
    'errorKey' => null,
])

@php
    $id = $attributes->get('id', $name);
    $errorKey = $errorKey ?? str_replace(['[', ']'], ['.', ''], $name);
    $hasError = $errors->has($errorKey);
    $inputValue = $type === 'password' ? null : old($errorKey, $value);
@endphp

<div {{ $attributes->only('class')->merge(['class' => '']) }}>
    @if ($label)
        <label for="{{ $id }}" class="form-label">
            {{ $label }}
            @if ($attributes->has('required')) <span class="text-danger">*</span> @endif
        </label>
    @endif

    <div class="relative" @if ($type === 'password') x-data="{ show: false }" @endif>
        @if ($icon)
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <x-icon :name="$icon" class="h-5 w-5" />
            </span>
        @endif

        <input id="{{ $id }}" name="{{ $name }}"
               @if ($type === 'password') :type="show ? 'text' : 'password'" type="password" @else type="{{ $type }}" @endif
               @if (! is_null($inputValue)) value="{{ $inputValue }}" @endif
               @if ($hasError) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
               {{ $attributes->except(['class', 'id'])->class([
                   'form-control',
                   'pl-11' => $icon,
                   'pr-11' => $type === 'password',
                   'form-control-error' => $hasError,
               ]) }}>

        @if ($type === 'password')
            <button type="button" @click="show = !show"
                    class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-primary-600"
                    :aria-label="show ? 'Ẩn mật khẩu' : 'Hiện mật khẩu'">
                <x-icon name="eye" class="h-5 w-5" />
            </button>
        @endif
    </div>

    @if ($hint && ! $hasError)
        <p class="mt-1.5 text-xs text-muted">{{ $hint }}</p>
    @endif

    @error($errorKey)
        <p id="{{ $id }}-error" class="mt-1.5 flex items-center gap-1 text-sm text-danger">
            <x-icon name="exclamation-triangle" class="h-4 w-4" /> {{ $message }}
        </p>
    @enderror
</div>
