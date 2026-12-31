@extends('errors.layout-id')

@section('code', '403')
@section('badge_class', 'badge-red')
@section('title', 'Akses Ditolak')
@section('message', $exception?->getMessage() ?: 'Anda tidak memiliki hak akses untuk membuka halaman atau melakukan tindakan ini. Hubungi Manager toko jika Anda memerlukan izin tambahan.')

@section('actions')
    <a href="{{ url('/dashboard') }}" class="btn btn-primary">Kembali ke Dashboard</a>
    <a href="javascript:history.back()" class="btn btn-secondary">Halaman Sebelumnya</a>
@endsection