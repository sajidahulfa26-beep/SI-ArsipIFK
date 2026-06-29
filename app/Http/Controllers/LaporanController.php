<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use App\Models\Kategori;

class LaporanController extends Controller
{
    public function index()
    {
        $arsipPerKategori = Kategori::withCount('arsips')->get();
        $totalArsip = $arsipPerKategori->sum(fn ($k) => $k->arsips_count);
        $totalArsip = max(1, $totalArsip);

        $arsipPerTahun = Arsip::selectRaw('tahun, COUNT(*) as total')
            ->groupBy('tahun')
            ->orderBy('tahun')
            ->get();

        return view('laporan.index', [
            'arsipPerKategori' => $arsipPerKategori,
            'arsipPerTahun' => $arsipPerTahun,
            'totalArsip' => $arsipPerKategori->sum(fn ($k) => $k->arsips_count),
        ]);
    }
}

