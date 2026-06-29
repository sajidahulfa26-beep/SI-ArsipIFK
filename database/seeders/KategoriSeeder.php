<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_kategori' => 'SBBK Dropping dari Provinsi',
                'deskripsi' => null,
                'has_program' => false,
                'has_instansi' => false,
            ],
            [
                'nama_kategori' => 'Kartu Stelling',
                'deskripsi' => null,
                'has_program' => true,
                'has_instansi' => false,
            ],
            [
                'nama_kategori' => 'SOP',
                'deskripsi' => null,
                'has_program' => false,
                'has_instansi' => false,
            ],
            [
                'nama_kategori' => 'SBBK Puskesmas',
                'deskripsi' => null,
                'has_program' => true,
                'has_instansi' => false,
            ],
            [
                'nama_kategori' => 'Faktur',
                'deskripsi' => null,
                'has_program' => false,
                'has_instansi' => false,
            ],
            [
                'nama_kategori' => 'Laporan Pemantauan Suhu',
                'deskripsi' => null,
                'has_program' => false,
                'has_instansi' => false,
            ],
            [
                'nama_kategori' => 'RKO',
                'deskripsi' => null,
                'has_program' => false,
                'has_instansi' => false,
            ],
            [
                'nama_kategori' => 'Laporan Hasil Pemeriksaan',
                'deskripsi' => null,
                'has_program' => false,
                'has_instansi' => true,
            ],
            [
                'nama_kategori' => 'Berita Acara Stok Opname',
                'deskripsi' => null,
                'has_program' => false,
                'has_instansi' => false,
            ],
            [
                'nama_kategori' => 'Laporan Kebersihan',
                'deskripsi' => null,
                'has_program' => false,
                'has_instansi' => false,
            ],
            [
                'nama_kategori' => 'Laporan Pemeliharaan Genset',
                'deskripsi' => null,
                'has_program' => false,
                'has_instansi' => false,
            ],
            [
                'nama_kategori' => 'Laporan Kontrol Hama',
                'deskripsi' => null,
                'has_program' => false,
                'has_instansi' => false,
            ],
            [
                'nama_kategori' => 'Laporan Obat Ditarik',
                'deskripsi' => null,
                'has_program' => false,
                'has_instansi' => false,
            ],
            [
                'nama_kategori' => 'Laporan Obat Retur',
                'deskripsi' => null,
                'has_program' => false,
                'has_instansi' => false,
            ],
        ];

        foreach ($data as $row) {
            Kategori::updateOrCreate(
                ['nama_kategori' => $row['nama_kategori']],
                $row
            );
        }
    }
}

