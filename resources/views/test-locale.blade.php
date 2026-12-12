<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <title>Test Localization</title>
</head>
<body>
    <h1>{{ __('test.welcome') }}</h1>

    <p>Current locale: {{ app()->getLocale() }}</p>

    <p>Session locale: {{ session('locale') ?? 'null' }}</p>

    <form action="{{ route('locale.switch') }}" method="POST">
        @csrf

        <select name="locale">
            @foreach (\App\Models\Language::where('is_active', true)->orderBy('sort_order')->get() as $language)
                <option value="{{ $language->locale }}">
                    {{ $language->flag }} {{ $language->native_name }}
                </option>
            @endforeach
        </select>

        <button type="submit">Đổi ngôn ngữ</button>
    </form>
</body>
</html>
