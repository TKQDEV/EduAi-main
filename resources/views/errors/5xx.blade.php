@extends('errors.layout')

@section('code', isset($exception) ? (string) $exception->getStatusCode() : '500')
@section('title', 'Máy chủ đang gặp sự cố')
@section('message', 'Đã có lỗi phía máy chủ. Vui lòng thử lại sau ít phút.')
@section('illustration')<x-icon name="exclamation-triangle" class="h-7 w-7 text-rose-500" />@endsection
