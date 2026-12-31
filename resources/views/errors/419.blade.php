@extends('errors.layout-id')

@section('code', '419')
@section('badge_class', 'badge-amber')
@section('title', 'Sesi Halaman Telah Kedaluwarsa')
@section('message', 'Halaman terlalu lama tidak digunakan sehingga token keamanan habis masa berlakunya. Muat ulang halaman lalu coba kirim ulang formulir Anda.')

@section('actions')
    <a href="javascript:location.reload()" class="btn btn-primary">Muat Ulang Halaman</a>
    <a href="{{ url('/login') }}" class="btn btn-secondary">Ke Halaman Login</a>
@endsection