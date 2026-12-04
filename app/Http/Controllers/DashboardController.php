<?php

namespace App\Http\Controllers;

use App\Models\JenisKertas;
use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if (! Auth::user()->isPengelola()) {
            return redirect()->route('katalog');
        }

        $data = [
            'totalAntrean' => Pesanan::whereIn('status_pesanan', Pesanan::STATUS_AKTIF)->count(),
            'siapDiambil' => Pesanan::where('status_pesanan', 'siap_diambil')->count(),
            'pesananHariIni' => Pesanan::whereDate('created_at', today())->count(),
            'totalPelanggan' => \App\Models\User::where('role', 'pelanggan')->count(),
            'totalKertas' => JenisKertas::count(),
            'pendapatanLunas' => Pesanan::whereHas('pembayaran', function ($query) {
                $query->where('status_pembayaran', 'lunas');
            })->sum('total_harga'),
            'antrean' => Pesanan::with(['user', 'detail.jenisKertas', 'pembayaran'])
                ->whereIn('status_pesanan', Pesanan::STATUS_AKTIF)
                ->orderBy('nomor_urut')
                ->limit(10)
                ->get(),
        ];

        return view('admin.dashboard', $data);
    }
}
