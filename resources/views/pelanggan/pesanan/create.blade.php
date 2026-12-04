@extends('layouts.pelanggan.app')

@section('title', 'Pesan ' . $jenisKertas->nama_kertas . ' - HW Kertas')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent px-0">
            <li class="breadcrumb-item"><a href="{{ route('katalog') }}">Katalog</a></li>
            <li class="breadcrumb-item"><a href="{{ route('katalog.show', $jenisKertas) }}">{{ $jenisKertas->nama_kertas }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Pesan</li>
        </ol>
    </nav>

    <div class="mb-4">
        <h1 class="h3 mb-1">Buat Pesanan Potong</h1>
        <p class="text-gray-600 mb-0">Isi ukuran potong dan jumlah lembar. Perhitungan plano diperbarui otomatis.</p>
    </div>

    @include('pelanggan.pesanan._form', ['mode' => 'create', 'pesanan' => null])
@endsection
