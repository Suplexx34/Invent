@extends('errors.layout-id')

@section('code', '404')
@section('badge_class', 'badge-slate')
@section('title', 'Halaman atau Data Tidak Ditemukan')
@section('message', 'Halaman atau data barang yang Anda cari tidak tersedia, sudah dihapus, atau bukan milik toko Anda.')

@section('actions')
    <a href="{{ url('/dashboard') }}" class="btn btn-primary">Kembali ke Dashboard</a>
    <a href="javascript:history.back()" class="btn btn-secondary">Halaman Sebelumnya</a>
@endsection