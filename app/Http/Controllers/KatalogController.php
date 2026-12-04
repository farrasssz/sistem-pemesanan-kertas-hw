<?php

namespace App\Http\Controllers;

use App\Models\JenisKertas;

class KatalogController extends Controller
{
    public function index()
    {
        $daftarKertas = JenisKertas::where('is_aktif', true)
            ->orderBy('nama_kertas')
            ->get();

        return view('pelanggan.katalog.index', compact('daftarKertas'));
    }

    public function show(JenisKertas $jenisKertas)
    {
        abort_unless($jenisKertas->is_aktif, 404);

        return view('pelanggan.katalog.show', compact('jenisKertas'));
    }
}
