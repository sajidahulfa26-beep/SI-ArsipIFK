<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ArsipSeeder extends Seeder
{
    public function run(): void
    {
        $kategoriIds = DB::table('kategoris')->pluck('id', 'nama_kategori');
        $userId = DB::table('users')->where('role', 'admin')->value('id');

        $data = [
            ['nama_dokumen' => 'Laporan Stok Obat Q1 2026', 'kategori' => 'RKO'],
            ['nama_dokumen' => 'SK Pengadaan Vaksin Hepatitis', 'kategori' => 'SOP'],
            ['nama_dokumen' => 'Rekap Distribusi Obat Esensial', 'kategori' => 'SBBK Dropping dari Provinsi'],
            ['nama_dokumen' => 'Berita Acara Serah Terima Obat', 'kategori' => 'Berita Acara Stok Opname'],
            ['nama_dokumen' => 'Laporan Kinerja IFK 2025', 'kategori' => 'Laporan Hasil Pemeriksaan'],
            ['nama_dokumen' => 'Kartu Stelling Gudang Obat', 'kategori' => 'Kartu Stelling'],
            ['nama_dokumen' => 'Faktur Pengadaan Obat Generik', 'kategori' => 'Faktur'],
            ['nama_dokumen' => 'SBBK Puskesmas Kepanjen', 'kategori' => 'SBBK Puskesmas'],
        ];

        foreach ($data as $item) {
            $katId = $kategoriIds[$item['kategori']] ?? $kategoriIds->first();
            DB::table('arsips')->insert([
                'nama_dokumen'  => $item['nama_dokumen'],
                'kategori_id'   => $katId,
                'bulan'         => rand(1, 12),
                'tahun'         => rand(2024, 2026),
                'keterangan'    => 'Data seeder untuk testing',
                'user_id'       => $userId,
                'created_at'    => Carbon::now(),
                'updated_at'    => Carbon::now(),
            ]);
        }
    }
}