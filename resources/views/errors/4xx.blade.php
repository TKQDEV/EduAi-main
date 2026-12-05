@extends('errors.layout')

@php
    // Thông điệp do ứng dụng truyền vào abort() là tiếng Việt (có dấu) => hiển thị cho người dùng.
    // Thông điệp mặc định của framework là tiếng Anh kỹ thuật => thay bằng câu chung.
    $reason = isset($exception) ? $exception->getMessage() : '';
    if (! preg_match('/[^\x00-\x7F]/u', $reason)) {
        $reason = 'Không thể xử lý yêu cầu này. Vui lòng kiểm tra lại đường dẫn hoặc thao tác rồi thử lại.';
    }
@endphp

@section('code', isset($exception) ? (string) $exception->getStatusCode() : '400')
@section('title', 'Yêu cầu không hợp lệ')
@section('message', $reason)
