<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use App\Models\BackupArsip;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZipArchive;

class BackupController extends Controller
{
    public function index(Request $request)
    {
        // Tahun untuk filter (dari data backup yang sudah ada)
        $tahunList = BackupArsip::selectRaw('tahun_arsip')
            ->distinct()
            ->orderByDesc('tahun_arsip')
            ->pluck('tahun_arsip');

        // Tahun untuk dropdown backup baru (dari arsip yang belum dibackup)
        $tahunArsip = Arsip::selectRaw('DISTINCT tahun')
            ->orderByDesc('tahun')
            ->pluck('tahun');

        $backups = BackupArsip::with('pembackup')
            ->when($request->filled('tahun'), fn($q) => $q->where('tahun_arsip', $request->tahun))
            ->selectRaw('
                MIN(id) as id,
                tahun_arsip,
                backed_up_by,
                DATE(backed_up_at) as tanggal_backup,
                COUNT(*) as jumlah_arsip,
                MAX(backed_up_at) as backed_up_at
            ')
            ->groupBy('tahun_arsip', 'backed_up_by', \DB::raw('DATE(backed_up_at)'))
            ->orderByDesc('backed_up_at')
            ->paginate(8);

        return view('backup.index', compact('backups', 'tahunList', 'tahunArsip'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun' => 'required|integer|min:2000|max:2099',
        ], [
            'tahun.required' => 'Tahun backup wajib dipilih',
        ]);

        $targetYear = (int) $request->tahun;

        $arsips = Arsip::where('tahun', $targetYear)->get();

        if ($arsips->isEmpty()) {
            return redirect()->route('backup.index')
                ->with('error', 'Tidak ada arsip untuk tahun ' . $targetYear . '.');
        }

        $backedCount = 0;

        foreach ($arsips as $arsip) {
            if (!$arsip->file_path || !Storage::disk('local')->exists($arsip->file_path)) {
                continue;
            }

            $ext      = pathinfo($arsip->file_name ?? $arsip->file_path, PATHINFO_EXTENSION);
            $baseName = pathinfo($arsip->file_name ?? 'arsip', PATHINFO_FILENAME);
            $backupFilename     = time() . '_' . $baseName . '_' . Str::slug($arsip->tahun) . ($ext ? '.' . $ext : '');
            $backupRelativePath = 'backup/' . $backupFilename;

            $content = Storage::disk('local')->get($arsip->file_path);
            Storage::disk('local')->put($backupRelativePath, $content);

            BackupArsip::create([
                'arsip_id'         => $arsip->id,
                'nama_dokumen'     => $arsip->nama_dokumen,
                'file_path_backup' => $backupRelativePath,
                'tahun_arsip'      => $arsip->tahun,
                'backed_up_by'     => Auth::id(),
                'backed_up_at'     => Carbon::now(),
            ]);

            $arsip->delete();
            $backedCount++;
        }

        $this->logActivity('Backup Arsip', "Membackup {$backedCount} arsip tahun {$targetYear}.");

        return redirect()->route('backup.index')
            ->with('success', "Backup berhasil! {$backedCount} arsip tahun {$targetYear} telah dibackup.");
    }

    public function download($tahun)
    {
        $backups = BackupArsip::where('tahun_arsip', $tahun)->get();

        if ($backups->isEmpty()) {
            return back()->with('error', 'Tidak ada data backup untuk tahun ini.');
        }

        $zipName = 'backup_arsip_' . $tahun . '_' . date('Ymd') . '.zip';
        $zipPath = storage_path('app/backup/' . $zipName);

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return back()->with('error', 'Gagal membuat file zip.');
        }

        foreach ($backups as $b) {
            $filePath = storage_path('app/' . $b->file_path_backup);
            if (file_exists($filePath)) {
                $zip->addFile($filePath, basename($filePath));
            }
        }

        $zip->close();

        return response()->download($zipPath, $zipName)->deleteFileAfterSend(true);
    }

    public function destroy($tahun)
    {
        $backups = BackupArsip::where('tahun_arsip', $tahun)->get();

        foreach ($backups as $b) {
            // Hapus file backup
            if ($b->file_path_backup && Storage::disk('local')->exists($b->file_path_backup)) {
                Storage::disk('local')->delete($b->file_path_backup);
            }
            // Hapus arsip asli permanen dari database
            if ($b->arsip_id) {
                $arsipAsli = \App\Models\Arsip::withTrashed()->find($b->arsip_id);
                if ($arsipAsli) {
                    // Hapus file asli jika masih ada
                    if ($arsipAsli->file_path && Storage::disk('local')->exists($arsipAsli->file_path)) {
                        Storage::disk('local')->delete($arsipAsli->file_path);
                    }
                    $arsipAsli->forceDelete();
                }
            }
            $b->delete();
        }

        $this->logActivity('Hapus Backup', "Menghapus backup arsip tahun {$tahun}.");

        return redirect()->route('backup.index')
            ->with('success', "Backup tahun {$tahun} berhasil dihapus.");
    }

    private function logActivity(string $action, string $description): void
    {
        \App\Models\ActivityLog::create([
            'user_id'     => Auth::id(),
            'action'      => $action,
            'description' => $description,
        ]);
    }
}