@extends('errors.layout')

@section('code', '503')
@section('title', 'Hệ thống đang bảo trì')
@section('message', 'Chúng tôi đang nâng cấp để EduVerse chạy tốt hơn. Tiến độ học của bạn vẫn được lưu nguyên, vui lòng quay lại sau ít phút.')
@section('illustration')<x-icon name="cog" class="h-7 w-7 text-rose-500" />@endsection

@section('actions')
    <x-button href="javascript:location.reload()" icon="arrow-path">Thử lại</x-button>
@endsection
