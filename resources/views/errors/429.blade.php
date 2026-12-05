@extends('errors.layout')

@php
    $retry = isset($exception) ? (int) ($exception->getHeaders()['Retry-After'] ?? 0) : 0;
@endphp

@section('code', '429')
@section('title', 'Bạn thao tác quá nhanh')
@section('message', 'Hệ thống tạm thời giới hạn số lượt yêu cầu để bảo vệ tài khoản của bạn.'.($retry > 0 ? ' Vui lòng thử lại sau '.($retry >= 60 ? ceil($retry / 60).' phút' : $retry.' giây').'.' : ' Vui lòng đợi một lát rồi thử lại.'))
@section('illustration')<x-icon name="clock" class="h-7 w-7 text-primary-600" />@endsection
