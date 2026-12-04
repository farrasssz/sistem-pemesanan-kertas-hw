<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'pelanggan')->withCount('pesanan');

        if ($request->filled('search')) {
            $query->where(function ($sub) use ($request) {
                $sub->where('nama', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%')
                    ->orWhere('no_wa', 'like', '%' . $request->search . '%');
            });
        }

        $daftarPelanggan = $query->orderBy('nama')->paginate(10)->withQueryString();

        return view('admin.pelanggan.index', compact('daftarPelanggan'));
    }

    public function toggleTeken(User $pelanggan)
    {
        abort_unless($pelanggan->role === 'pelanggan', 404);

        $pelanggan->update(['boleh_teken' => ! $pelanggan->boleh_teken]);

        return back()->with('success', 'Hak teken ' . $pelanggan->nama . ' berhasil ' . ($pelanggan->boleh_teken ? 'diaktifkan' : 'dinonaktifkan') . '.');
    }
}
