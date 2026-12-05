@extends('errors.layout')

@section('code', '401')
@section('title', 'Bạn cần đăng nhập')
@section('message', 'Vui lòng đăng nhập để tiếp tục truy cập nội dung này.')
@section('illustration')<x-icon name="user" class="h-7 w-7 text-primary-600" />@endsection

@section('actions')
    <x-button href="{{ url('/login') }}" icon="arrow-right-on-rectangle">Đăng nhập</x-button>
    <x-button variant="outline" href="{{ url('/') }}" icon="home">Về trang chủ</x-button>
@endsection
