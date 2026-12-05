@extends('errors.layout')

@section('code', '404')
@section('title', 'Không tìm thấy trang')
@section('message', 'Trang bạn tìm có thể đã bị xoá, đổi địa chỉ hoặc chưa từng tồn tại. Hãy thử tìm khoá học bạn cần bên dưới.')
@section('illustration')<x-icon name="magnifying-glass" class="h-7 w-7 text-primary-600" />@endsection

@section('actions')
    <form action="{{ url('/courses') }}" method="GET" class="flex w-full max-w-md gap-2" role="search">
        <label for="error-search" class="sr-only">Tìm khoá học</label>
        <input id="error-search" type="search" name="q" placeholder="Tìm khoá học, ví dụ: Laravel" class="form-control">
        <x-button class="shrink-0" icon="magnifying-glass">Tìm</x-button>
    </form>
@endsection

@section('extra')
    <div class="flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-sm">
        <a href="{{ url('/') }}" class="font-medium text-primary-600 hover:underline dark:text-primary-400">Trang chủ</a>
        <a href="{{ url('/courses') }}" class="font-medium text-primary-600 hover:underline dark:text-primary-400">Tất cả khoá học</a>
        <a href="javascript:history.back()" class="font-medium text-primary-600 hover:underline dark:text-primary-400">Quay lại trang trước</a>
    </div>
@endsection
