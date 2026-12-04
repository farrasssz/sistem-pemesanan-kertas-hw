@extends('layouts.admin.app')

@section('title', 'Edit Jenis Kertas - HW Kertas')

@section('content')
    <div class="py-4">
        <h1 class="h4 mb-1">Edit Jenis Kertas</h1>
        <p class="mb-0 text-gray-600">Perbarui data {{ $jenisKertas->nama_kertas }}.</p>
    </div>

    @include('admin.jenis-kertas._form')
@endsection
