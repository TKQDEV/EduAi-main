@extends('errors.layout')

@section('code', '500')
@section('title', 'Đã có lỗi xảy ra')
@section('message', 'Máy chủ gặp sự cố ngoài ý muốn và lỗi đã được ghi lại để đội ngũ kỹ thuật xử lý. Bạn vui lòng thử lại sau ít phút.')
@section('illustration')<x-icon name="exclamation-triangle" class="h-7 w-7 text-rose-500" />@endsection

@section('actions')
    <x-button href="javascript:location.reload()" icon="arrow-path">Tải lại trang</x-button>
    <x-button variant="outline" href="{{ url('/') }}" icon="home">Về trang chủ</x-button>
@endsection
