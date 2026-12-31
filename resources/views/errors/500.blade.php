@extends('errors.layout-id')

@section('code', '500')
@section('badge_class', 'badge-red')
@section('title', 'Terjadi Gangguan pada Server')
@section('message', 'Sistem mengalami kendala sementara saat memproses permintaan Anda. Silakan coba beberapa saat lagi atau kembali ke dashboard.')

@section('actions')
    <a href="{{ url('/dashboard') }}" class="btn btn-primary">Kembali ke Dashboard</a>
    <a href="javascript:location.reload()" class="btn btn-secondary">Coba Lagi</a>
@endsection