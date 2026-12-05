{{-- <x-textarea name="description" label="Mô tả" rows="5" :value="$course->description" /> --}}
@props([
    'name',
    'label' => null,
    'value' => null,
    'rows' => 4,
    'hint' => null,
])

@php
    $id = $attributes->get('id', $name);
    $errorKey = str_replace(['[', ']'], ['.', ''], $name);
    $hasError = $errors->has($errorKey);
@endphp

<div {{ $attributes->only('class') }}>
    @if ($label)
        <label for="{{ $id }}" class="form-label">
            {{ $label }}
            @if ($attributes->has('required')) <span class="text-danger">*</span> @endif
        </label>
    @endif

    <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}"
              @if ($hasError) aria-invalid="true" @endif
              {{ $attributes->except(['class', 'id'])->class(['form-control resize-y', 'form-control-error' => $hasError]) }}>{{ old($errorKey, $value) }}</textarea>

    @if ($hint && ! $hasError)
        <p class="mt-1.5 text-xs text-muted">{{ $hint }}</p>
    @endif

    @error($errorKey)
        <p class="mt-1.5 text-sm text-danger">{{ $message }}</p>
    @enderror
</div>
