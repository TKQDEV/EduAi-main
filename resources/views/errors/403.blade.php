@extends('errors.layout')

@php
    // Chỉ hiện thông điệp tiếng Việt mà ứng dụng truyền vào abort(); thông điệp mặc định tiếng Anh thì thay bằng câu chung
    $reason = isset($exception) ? $exception->getMessage() : '';
    if (! preg_match('/[^\x00-\x7F]/u', $reason)) {
        $reason = 'Tài khoản của bạn không có quyền xem nội dung này. Nếu bạn nghĩ đây là nhầm lẫn, hãy liên hệ quản trị viên.';
    }
@endphp

@section('code', '403')
@section('title', 'Bạn không có quyền truy cập')
@section('message', $reason)
@section('illustration')<x-icon name="lock-closed" class="h-7 w-7 text-primary-600" />@endsection
