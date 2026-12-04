@extends('layouts.admin.app')

@section('title', 'Tambah Jenis Kertas - HW Kertas')

@section('content')
    <div class="py-4">
        <h1 class="h4 mb-1">Tambah Jenis Kertas</h1>
        <p class="mb-0 text-gray-600">Lengkapi data kertas untuk ditampilkan di etalase pelanggan.</p>
    </div>

    @include('admin.jenis-kertas._form', ['jenisKertas' => null])
@endsection
