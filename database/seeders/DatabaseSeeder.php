<?php

namespace Database\Seeders;

use App\Models\JenisKertas;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@tokokertas.test'],
            [
                'nama' => 'Admin HW Kertas',
                'password' => Hash::make('password'),
                'no_wa' => '6281111111111',
                'role' => 'pengelola',
                'boleh_teken' => false,
            ]
        );

        User::updateOrCreate(
            ['email' => 'budi@pelanggan.test'],
            [
                'nama' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'no_wa' => '6281234567890',
                'role' => 'pelanggan',
                'boleh_teken' => false,
            ]
        );

        User::updateOrCreate(
            ['email' => 'percetakan.maju@pelanggan.test'],
            [
                'nama' => 'Percetakan Maju',
                'password' => Hash::make('password'),
                'no_wa' => '6289876543210',
                'role' => 'pelanggan',
                'boleh_teken' => true,
            ]
        );

        $daftarKertas = [
            [
                'nama_kertas' => 'Duplek',
                'gramatur' => '250 gsm',
                'harga_per_plano' => 6500,
                'deskripsi' => 'Kertas karton dua sisi dengan satu permukaan putih licin mengilap dan sisi belakang abu-abu. Cocok untuk kemasan dus makanan, kotak kue, dan hangtag.',
                'kandidat_gambar' => ['duplek.jpg', 'duplek.png', 'Duplex.png', 'duplex.jpg'],
            ],
            [
                'nama_kertas' => 'Samson',
                'gramatur' => '80 gsm',
                'harga_per_plano' => 3000,
                'deskripsi' => 'Kertas kraft berwarna cokelat natural dengan serat kuat dan tidak mudah sobek. Ideal untuk amplop besar, pembungkus paket, dan map dokumen.',
                'kandidat_gambar' => ['samson.jpg', 'samson.png'],
            ],
            [
                'nama_kertas' => 'Koran',
                'gramatur' => '55 gsm',
                'harga_per_plano' => 2000,
                'deskripsi' => 'Kertas tipis ekonomis bertekstur ringan dan mudah dilipat. Umum digunakan untuk pembungkus barang, alas cetak, dan kebutuhan kerajinan.',
                'kandidat_gambar' => ['koran.jpg', 'koran.png'],
            ],
            [
                'nama_kertas' => 'Karton Manila',
                'gramatur' => '160 gsm',
                'harga_per_plano' => 4500,
                'deskripsi' => 'Kertas karton bertekstur halus dengan ketebalan sedang dan pilihan warna cerah. Cocok untuk map folder, kartu stok, dan tugas prakarya.',
                'kandidat_gambar' => ['karton-manila.jpg', 'karton-manila.png', 'karton manila.jpg', 'karton manila.png'],
            ],
            [
                'nama_kertas' => 'Karton Keras (Board)',
                'gramatur' => '1000 gsm',
                'harga_per_plano' => 12000,
                'deskripsi' => 'Papan karton tebal dan sangat kaku (greyboard/hardboard). Digunakan untuk sampul buku hardcover, kotak kado eksklusif (hardbox), dan maket.',
                'kandidat_gambar' => ['karton-keras.jpg', 'karton-keras.png', 'kertas keras untuk buat kotak.jpg'],
            ],
            [
                'nama_kertas' => 'Buffalo',
                'gramatur' => '230 gsm',
                'harga_per_plano' => 5500,
                'deskripsi' => 'Kertas tebal bertekstur garis-garis halus khas kulit kayu dengan tampilan elegan. Banyak dipakai untuk sampul jilid laporan, sertifikat, dan kartu undangan.',
                'kandidat_gambar' => ['buffalo.jpg', 'buffalo.png'],
            ],
        ];

        foreach ($daftarKertas as $kertas) {
            $gambar = null;

            foreach ($kertas['kandidat_gambar'] as $namaFile) {
                $path = 'images/kertas/' . $namaFile;

                if (file_exists(public_path($path))) {
                    $gambar = $path;
                    break;
                }
            }

            JenisKertas::updateOrCreate(
                ['nama_kertas' => $kertas['nama_kertas']],
                [
                    'gramatur' => $kertas['gramatur'],
                    'deskripsi' => $kertas['deskripsi'],
                    'gambar' => $gambar,
                    'panjang_plano_cm' => 100.00,
                    'lebar_plano_cm' => 65.00,
                    'harga_per_plano' => $kertas['harga_per_plano'],
                    'biaya_potong_per_plano' => 0,
                    'stok_plano' => 100,
                    'is_aktif' => true,
                ]
            );
        }
    }
}
