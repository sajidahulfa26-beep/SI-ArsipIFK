<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use App\Models\Kategori;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ArsipController extends Controller
{
    protected $bulan = [
        1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
        5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
        9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
    ];

    protected $programList = [
        'TBC','TBC CKG','filariasis','Malaria','Antivenom','Rabies',
        'ibu','anak','HIV','Diare','Kusta','Hepatitis','Catin1 CKG',
        'Imunisasi','Gizi','Keswa','SHK','DM','Leher Rahim',
        'Kanker Payudara','Karies','Thalasemia','Profil Lipid','EKG',
        'Hepar','Ginjal Kronik','Anemia','Kanker Usus','Catin 2',
        'Obat Regular','BMHP Regular'
    ];

    /**
     * Generate kode file arsip.
     * Format: 0012-FAK-003-NamaFile.pdf
     * - 0012 = nomor urut global (4 digit)
     * - FAK  = kode kategori
     * - 003  = nomor urut per kategori (4 digit)
     * - NamaFile.pdf = nama file asli
     */
    private function generateKodeFile($kategoriId, $namaFileAsli)
    {
        $kategori = Kategori::find($kategoriId);
        $kodeKategori = $kategori && $kategori->kode_kategori
            ? strtoupper($kategori->kode_kategori)
            : 'UNK';

        // Nomor urut global (semua arsip)
        $totalGlobal = Arsip::withTrashed()->count() + 1;
        $nomorGlobal = str_pad($totalGlobal, 4, '0', STR_PAD_LEFT);

        // Nomor urut per kategori
        $totalKategori = Arsip::withTrashed()->where('kategori_id', $kategoriId)->count() + 1;
        $nomorKategori = str_pad($totalKategori, 4, '0', STR_PAD_LEFT);

        return $nomorGlobal . '-' . $kodeKategori . '-' . $nomorKategori . '-' . $namaFileAsli;
    }

    public function index(Request $request)
    {
        $query = Arsip::with(['kategori', 'pembuat'])->whereNull('deleted_at');

        if ($request->filled('search')) {
            $query->where('nama_dokumen', 'like', '%'.$request->search.'%');
        }
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }
        if ($request->filled('bulan')) {
            $query->where('bulan', $request->bulan);
        }
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        $arsips    = $query->latest()->paginate(10)->withQueryString();
        $kategoris = Kategori::all();
        $tahuns    = Arsip::selectRaw('DISTINCT tahun')->orderByDesc('tahun')->pluck('tahun');
        $bulanList = $this->bulan;

        return view('arsip.index', compact('arsips','kategoris','tahuns','bulanList'));
    }

    public function create()
    {
        $kategoris   = Kategori::all();
        $bulanList   = $this->bulan;
        $programList = $this->programList;
        return view('arsip.create', compact('kategoris','bulanList','programList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_dokumen' => 'required|string|max:200',
            'kategori_id'  => 'required|exists:kategoris,id',
            'bulan'        => 'required|integer|between:1,12',
            'tahun'        => 'required|integer|min:2000|max:2099',
            'file'         => 'required|mimes:pdf,jpg,jpeg,png|max:32768',
        ], [
            'nama_dokumen.required' => 'Nama dokumen wajib diisi',
            'kategori_id.required'  => 'Kategori wajib dipilih',
            'bulan.required'        => 'Bulan wajib dipilih',
            'tahun.required'        => 'Tahun wajib diisi',
            'file.mimes'            => 'Format file tidak didukung',
            'file.max'              => 'Ukuran file maksimal 32 MB',
        ]);

        $filePath = null;
        $fileName = null;

        if ($request->hasFile('file')) {
            $file          = $request->file('file');
            $namaFileAsli  = $file->getClientOriginalName();
            $fileName      = $this->generateKodeFile($request->kategori_id, $namaFileAsli);
            $filePath      = $file->storeAs('arsip', $fileName, 'local');
        }

        $arsip = Arsip::create([
            'nama_dokumen'       => $request->nama_dokumen,
            'kategori_id'        => $request->kategori_id,
            'bulan'              => $request->bulan,
            'tahun'              => $request->tahun,
            'program'            => $request->program,
            'instansi_pemeriksa' => $request->instansi_pemeriksa,
            'deskripsi'          => $request->deskripsi,
            'file_path'          => $filePath,
            'file_name'          => $fileName,
            'created_by'         => Auth::id(),
        ]);

        ActivityLog::create([
            'user_id'     => Auth::id(),
            'action'      => 'Tambah Arsip',
            'description' => 'Menambahkan arsip: '.$arsip->nama_dokumen,
        ]);

        return redirect()->route('arsip.index')
                         ->with('success', 'Arsip berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $arsip     = Arsip::with(['kategori', 'pembuat'])->findOrFail($id);
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        return view('arsip.show', compact('arsip', 'kategoris'));
    }

    public function edit(string $id)
    {
        $arsip       = Arsip::findOrFail($id);
        $kategoris   = Kategori::orderBy('nama_kategori')->get();
        $programList = $this->programList;
        return view('arsip.edit', compact('arsip', 'kategoris', 'programList'));
    }

    public function update(Request $request, $id)
    {
        $arsip = Arsip::findOrFail($id);

        $request->validate([
            'nama_dokumen' => 'required|string|max:200',
            'kategori_id'  => 'required|exists:kategoris,id',
            'bulan'        => 'required|integer|between:1,12',
            'tahun'        => 'required|integer|min:2000|max:2099',
            'file'         => 'nullable|mimes:pdf,jpg,jpeg,png|max:32768',
        ], [
            'nama_dokumen.required' => 'Nama dokumen wajib diisi',
            'kategori_id.required'  => 'Kategori wajib dipilih',
            'bulan.required'        => 'Bulan wajib dipilih',
            'tahun.required'        => 'Tahun wajib diisi',
            'file.mimes'            => 'Format file tidak didukung',
            'file.max'              => 'Ukuran file maksimal 32 MB',
        ]);

        $filePath = $arsip->file_path;
        $fileName = $arsip->file_name;

        if ($request->hasFile('file')) {
            // Hapus file lama
            if ($arsip->file_path && Storage::disk('local')->exists($arsip->file_path)) {
                Storage::disk('local')->delete($arsip->file_path);
            }
            $file         = $request->file('file');
            $namaFileAsli = $file->getClientOriginalName();
            // Pakai kode yang sama (nomor urut tidak berubah saat update)
            $fileName     = $this->generateKodeFile($request->kategori_id, $namaFileAsli);
            $filePath     = $file->storeAs('arsip', $fileName, 'local');
        }

        $arsip->update([
            'nama_dokumen'       => $request->nama_dokumen,
            'kategori_id'        => $request->kategori_id,
            'bulan'              => $request->bulan,
            'tahun'              => $request->tahun,
            'program'            => $request->program,
            'instansi_pemeriksa' => $request->instansi_pemeriksa,
            'deskripsi'          => $request->deskripsi,
            'file_path'          => $filePath,
            'file_name'          => $fileName,
            'updated_by'         => Auth::id(),
        ]);

        ActivityLog::create([
            'user_id'     => Auth::id(),
            'action'      => 'Edit Arsip',
            'description' => 'Mengedit arsip: '.$arsip->nama_dokumen,
        ]);

        return redirect()->route('arsip.index')
                         ->with('success', 'Arsip berhasil diperbarui');
    }

    public function destroy($id)
    {
        $arsip = Arsip::findOrFail($id);

        if ($arsip->file_path && Storage::disk('local')->exists($arsip->file_path)) {
            Storage::disk('local')->delete($arsip->file_path);
        }

        ActivityLog::create([
            'user_id'     => Auth::id(),
            'action'      => 'Hapus Arsip',
            'description' => 'Menghapus arsip: '.$arsip->nama_dokumen,
        ]);

        $arsip->delete();

        return redirect()->route('arsip.index')
                         ->with('success', 'Arsip berhasil dihapus');
    }

    public function download($id)
    {
        $arsip = Arsip::findOrFail($id);

        if (!$arsip->file_path || !Storage::disk('local')->exists($arsip->file_path)) {
            return back()->with('error', 'File tidak ditemukan');
        }

        return Storage::disk('local')->download($arsip->file_path, $arsip->file_name);
    }

    public function preview($id)
    {
    $arsip = Arsip::findOrFail($id);

    if (!$arsip->file_path || !Storage::disk('local')->exists($arsip->file_path)) {
        return back()->with('error', 'File tidak ditemukan');
    }

    $mime = Storage::disk('local')->mimeType($arsip->file_path);
    $file = Storage::disk('local')->get($arsip->file_path);

    return response($file, 200)->header('Content-Type', $mime)
                               ->header('Content-Disposition', 'inline; filename="'.$arsip->file_name.'"');
    }
}