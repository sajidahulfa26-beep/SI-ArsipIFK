<?php
namespace App\Http\Controllers;
use App\Models\Arsip;
use App\Models\Kategori;
use App\Models\User;
use App\Models\BackupArsip;
use Illuminate\Support\Facades\DB;
class DashboardController extends Controller
{
    public function index()
    {
        $totalArsip    = Arsip::count();
        $totalKategori = Kategori::count();
        $totalBackup   = BackupArsip::count();
        $arsipBulanIni = Arsip::whereMonth('created_at', now()->month)
                              ->whereYear('created_at', now()->year)
                              ->count();

        // 5 arsip terbaru
        $arsipTerbaru = Arsip::with(['kategori', 'pembuat'])
                             ->latest()
                             ->take(5)
                             ->get();

        // Data chart: arsip per bulan tahun ini
        $arsipPerBulan = Arsip::query()
            ->selectRaw('MONTH(created_at) as bulan')
            ->selectRaw('COUNT(*) as total')
            ->whereYear('created_at', now()->year)
            ->groupByRaw('MONTH(created_at)')
            ->orderByRaw('MONTH(created_at)')
            ->get();

        $chartData = array_fill(1, 12, 0);
        foreach ($arsipPerBulan as $data) {
            $chartData[$data->bulan] = $data->total;
        }

        // Data donut chart: arsip per kategori
        $arsipPerKategori = Kategori::withCount('arsips')
            ->having('arsips_count', '>', 0)
            ->orderByDesc('arsips_count')
            ->get();

        return view('dashboard.index', compact(
            'totalArsip',
            'totalKategori',
            'totalBackup',
            'arsipBulanIni',
            'arsipTerbaru',
            'chartData',
            'arsipPerKategori'
        ));
    }
}