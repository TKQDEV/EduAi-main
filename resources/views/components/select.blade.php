{{--
    Ô chọn. :options nhận mảng [value => label].
    <x-select name="level" label="Trình độ" :options="config('eduverse.levels')" placeholder="Chọn trình độ" />
--}}
@props([
    'name',
    'label' => null,
    'options' => [],
    'value' => null,
    'placeholder' => null,
    'hint' => null,
])

@php
    $id = $attributes->get('id', $name);
    $errorKey = str_replace(['[', ']'], ['.', ''], $name);
    $hasError = $errors->has($errorKey);
    $selected = (string) old($errorKey, $value);
@endphp

<div {{ $attributes->only('class') }}>
    @if ($label)
        <label for="{{ $id }}" class="form-label">
            {{ $label }}
            @if ($attributes->has('required')) <span class="text-danger">*</span> @endif
        </label>
    @endif

    <select id="{{ $id }}" name="{{ $name }}"
            @if ($hasError) aria-invalid="true" @endif
            {{ $attributes->except(['class', 'id'])->class(['form-control pr-10', 'form-control-error' => $hasError]) }}>
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $optValue => $optLabel)
            <option value="{{ $optValue }}" @selected($selected === (string) $optValue)>{{ $optLabel }}</option>
        @endforeach
        {{ $slot }}
    </select>

    @if ($hint && ! $hasError)
        <p class="mt-1.5 text-xs text-muted">{{ $hint }}</p>
    @endif

    @error($errorKey)
        <p class="mt-1.5 text-sm text-danger">{{ $message }}</p>
    @enderror
</div>
