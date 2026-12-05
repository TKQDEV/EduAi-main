@extends('errors.layout')

@section('code', '419')
@section('title', 'Phiên làm việc đã hết hạn')
@section('message', 'Trang đã mở quá lâu nên phiên bảo mật hết hạn. Hãy tải lại trang rồi thực hiện lại thao tác, dữ liệu bạn vừa nhập có thể cần nhập lại.')
@section('illustration')<x-icon name="clock" class="h-7 w-7 text-primary-600" />@endsection

@section('actions')
    <x-button href="javascript:history.back()" icon="arrow-left">Quay lại và thử lại</x-button>
    <x-button variant="outline" href="{{ url('/') }}" icon="home">Về trang chủ</x-button>
@endsection
