<?php

namespace App\Http\Controllers;

use App\Models\JenisKertas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JenisKertasController extends Controller
{
    public function index(Request $request)
    {
        $query = JenisKertas::query();

        if ($request->filled('search')) {
            $query->where('nama_kertas', 'like', '%' . $request->search . '%');
        }

        $daftarKertas = $query->orderBy('nama_kertas')->paginate(10)->withQueryString();

        return view('admin.jenis-kertas.index', compact('daftarKertas'));
    }

    public function create()
    {
        return view('admin.jenis-kertas.create');
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('kertas', 'public');
        }

        $data['is_aktif'] = $request->boolean('is_aktif');

        JenisKertas::create($data);

        return redirect()->route('pengelola.jenis-kertas.index')
            ->with('success', 'Jenis kertas berhasil ditambahkan.');
    }

    public function edit(JenisKertas $jenisKertas)
    {
        return view('admin.jenis-kertas.edit', compact('jenisKertas'));
    }

    public function update(Request $request, JenisKertas $jenisKertas)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('gambar')) {
            if ($jenisKertas->gambar && ! str_starts_with($jenisKertas->gambar, 'images/')) {
                Storage::disk('public')->delete($jenisKertas->gambar);
            }

            $data['gambar'] = $request->file('gambar')->store('kertas', 'public');
        }

        $data['is_aktif'] = $request->boolean('is_aktif');

        $jenisKertas->update($data);

        return redirect()->route('pengelola.jenis-kertas.index')
            ->with('success', 'Jenis kertas berhasil diperbarui.');
    }

    public function destroy(JenisKertas $jenisKertas)
    {
        if ($jenisKertas->detailPesanan()->exists()) {
            return redirect()->route('pengelola.jenis-kertas.index')
                ->withErrors('Jenis kertas sudah digunakan pada pesanan dan tidak dapat dihapus.');
        }

        if ($jenisKertas->gambar && ! str_starts_with($jenisKertas->gambar, 'images/')) {
            Storage::disk('public')->delete($jenisKertas->gambar);
        }

        $jenisKertas->delete();

        return redirect()->route('pengelola.jenis-kertas.index')
            ->with('success', 'Jenis kertas berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_kertas' => 'required|string|max:255',
            'gramatur' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string|max:2000',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'panjang_plano_cm' => 'required|numeric|min:1',
            'lebar_plano_cm' => 'required|numeric|min:1',
            'harga_per_plano' => 'required|integer|min:0',
            'biaya_potong_per_plano' => 'required|integer|min:0',
            'stok_plano' => 'required|integer|min:0',
            'is_aktif' => 'nullable|boolean',
        ]);
    }
}
