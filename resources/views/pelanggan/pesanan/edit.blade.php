@extends('layouts.pelanggan.app')

@section('title', 'Ubah Pesanan ' . $pesanan->kode_pesanan . ' - HW Kertas')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent px-0">
            <li class="breadcrumb-item"><a href="{{ route('pelanggan.pesanan.index') }}">Pesanan Saya</a></li>
            <li class="breadcrumb-item"><a href="{{ route('pelanggan.pesanan.show', $pesanan) }}">{{ $pesanan->kode_pesanan }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Ubah</li>
        </ol>
    </nav>

    <div class="mb-4">
        <h1 class="h3 mb-1">Ubah Pesanan</h1>
        <p class="text-gray-600 mb-0">
            Pesanan {{ $pesanan->kode_pesanan }} masih dapat diubah selama status belum dipotong.
        </p>
    </div>

    @include('pelanggan.pesanan._form', ['mode' => 'edit'])
@endsection
