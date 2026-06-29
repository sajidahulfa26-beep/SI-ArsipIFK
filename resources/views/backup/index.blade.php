@extends('layouts.app')

@section('title', 'Backup Arsip')
@section('page_title', 'Backup Arsip')
@section('menu_backup', 'active')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <nav style="font-size:13px;">
        <a href="{{ route('backup.index') }}"
           style="color:#1d4ed8;text-decoration:none;">Backup</a>
        <span class="text-muted"> / Daftar Backup</span>
    </nav>
    @if(Auth::user()->isAdmin())
    <form method="POST" action="{{ route('backup.store') }}"
          onsubmit="return konfirmasiBuat(event)">
        @csrf
        <div class="d-flex align-items-center gap-2">
            <select name="tahun" id="select-tahun-backup" class="form-select form-select-sm" style="width:160px;font-size:13px;" required>
                <option value="">Pilih Tahun</option>
                @foreach($tahunArsip as $t)
                    <option value="{{ $t }}">{{ $t }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-success btn-sm">
                <i class="bi bi-cloud-arrow-up me-1"></i> Buat Backup Baru
            </button>
        </div>
    </form>
    @endif
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show py-2 px-3 mb-3"
     style="font-size:13px;" role="alert">
    <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show py-2 px-3 mb-3"
     style="font-size:13px;" role="alert">
    <i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Filter --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2 px-3">
        <form method="GET" action="{{ route('backup.index') }}"
              class="d-flex align-items-center gap-2">
            <label style="font-size:13px;color:#6b7280;white-space:nowrap;">
                Pilih Tahun
            </label>
            <select name="tahun" class="form-select form-select-sm"
                    style="width:140px;font-size:13px;">
                <option value="">Pilih Tahun</option>
                @foreach($tahunList as $t)
                <option value="{{ $t }}" {{ request('tahun') == $t ? 'selected' : '' }}>
                    {{ $t }}
                </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary btn-sm px-3">
                <i class="bi bi-funnel me-1"></i> Filter
            </button>
        </form>
    </div>
</div>

{{-- Tabel --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" style="font-size:13px;">
                <thead style="background:#f9fafb;">
                    <tr>
                        <th class="px-3 py-3" style="width:40px;">No</th>
                        <th class="py-3">Nama Backup</th>
                        <th class="py-3">Tahun</th>
                        <th class="py-3 text-center">Jumlah Arsip</th>
                        <th class="py-3">Tanggal Backup</th>
                        <th class="py-3">Ukuran</th>
                        <th class="py-3 text-center" style="width:100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($backups as $i => $b)
                    @php
                        $namaBackup = 'Backup Arsip Tahun ' . $b->tahun_arsip;
                        $tanggal    = \Carbon\Carbon::parse($b->backed_up_at)
                                        ->locale('id')->isoFormat('DD MMM YYYY HH:mm') . ' WIB';
                        $files = \App\Models\BackupArsip::where('tahun_arsip', $b->tahun_arsip)->get();
                        $totalSize = 0;
                        foreach ($files as $f) {
                            $path = storage_path('app/' . $f->file_path_backup);
                            if (file_exists($path)) $totalSize += filesize($path);
                        }
                        $ukuran = $totalSize > 0
                            ? round($totalSize / 1024 / 1024, 1) . ' MB'
                            : '-';
                    @endphp
                    <tr>
                        <td class="px-3">{{ $backups->firstItem() + $i }}</td>
                        <td><span style="font-weight:600;">{{ $namaBackup }}</span></td>
                        <td>{{ $b->tahun_arsip }}</td>
                        <td class="text-center">
                            <span class="badge"
                                  style="background:#dbeafe;color:#1d4ed8;font-size:12px;
                                         font-weight:600;padding:4px 10px;">
                                {{ $b->jumlah_arsip }}
                            </span>
                        </td>
                        <td style="color:#6b7280;">{{ $tanggal }}</td>
                        <td style="color:#6b7280;">{{ $ukuran }}</td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('backup.download', $b->tahun_arsip) }}"
                                   class="btn btn-sm"
                                   style="width:30px;height:30px;padding:0;display:flex;
                                          align-items:center;justify-content:center;
                                          background:#dcfce7;color:#16a34a;border:none;"
                                   title="Download">
                                    <i class="bi bi-download" style="font-size:13px;"></i>
                                </a>
                                @if(Auth::user()->isAdmin())
                                <button type="button"
                                        class="btn btn-sm"
                                        style="width:30px;height:30px;padding:0;display:flex;
                                               align-items:center;justify-content:center;
                                               background:#fee2e2;color:#dc2626;border:none;"
                                        title="Hapus"
                                        onclick="konfirmasiHapusBackup('{{ $b->tahun_arsip }}', {{ $b->jumlah_arsip }}, '{{ $ukuran }}')">
                                    <i class="bi bi-trash" style="font-size:13px;"></i>
                                </button>
                                <form id="form-hapus-backup-{{ $b->tahun_arsip }}"
                                      method="POST"
                                      action="{{ route('backup.destroy', $b->tahun_arsip) }}"
                                      style="display:none;">
                                    @csrf @method('DELETE')
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-archive"
                               style="font-size:32px;display:block;margin-bottom:8px;"></i>
                            Belum ada data backup
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white border-top d-flex justify-content-between
                align-items-center py-2 px-3">
        <small class="text-muted">
            Menampilkan {{ $backups->firstItem() ?? 0 }} -
            {{ $backups->lastItem() ?? 0 }}
            dari {{ $backups->total() }} data
        </small>
        {{ $backups->links('pagination::bootstrap-5') }}
        <div style="font-size:12px;color:#6b7280;">
            <i class="bi bi-download me-1"></i> Download
            &nbsp;&nbsp;
            <i class="bi bi-trash me-1"></i> Hapus
        </div>
    </div>
</div>

{{-- Modal Konfirmasi Hapus Backup --}}
<div class="modal fade" id="modalHapusBackup" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:40px;height:40px;background:#fee2e2;border-radius:50%;
                                display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-exclamation-triangle-fill" style="color:#dc2626;font-size:18px;"></i>
                    </div>
                    <h5 class="modal-title fw-bold mb-0">Hapus Backup</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-3">
                <p class="mb-2">Anda akan menghapus:</p>
                <div class="p-2 rounded mb-3" style="background:#f9fafb;border-left:4px solid #dc2626;">
                    <strong id="modal-nama-backup"></strong>
                </div>
                <div class="alert alert-warning py-2 mb-3" style="font-size:13px;">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    Backup ini berisi <strong id="modal-jumlah-backup"></strong> arsip
                    dengan ukuran <strong id="modal-ukuran-backup"></strong>.
                    <br><br>
                    <strong>Semua arsip dalam backup ini akan dihapus permanen</strong>
                    dan tidak dapat dikembalikan lagi.
                </div>
                <p class="text-muted mb-0" style="font-size:13px;">
                    Pastikan Anda sudah mendownload file backup sebelum menghapus.
                </p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                    Batal
                </button>
                <button type="button" id="btn-hapus-backup-konfirmasi" class="btn btn-danger btn-sm">
                    <i class="bi bi-trash me-1"></i> Ya, Hapus Permanen
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let tahunBackupTarget = null;

function konfirmasiHapusBackup(tahun, jumlah, ukuran) {
    tahunBackupTarget = tahun;
    document.getElementById('modal-nama-backup').textContent = 'Backup Arsip Tahun ' + tahun;
    document.getElementById('modal-jumlah-backup').textContent = jumlah + ' arsip';
    document.getElementById('modal-ukuran-backup').textContent = ukuran;
    new bootstrap.Modal(document.getElementById('modalHapusBackup')).show();
}

document.getElementById('btn-hapus-backup-konfirmasi').addEventListener('click', function() {
    if (tahunBackupTarget) {
        document.getElementById('form-hapus-backup-' + tahunBackupTarget).submit();
    }
});

function konfirmasiBuat(e) {
    const tahun = document.getElementById('select-tahun-backup').value;
    if (!tahun) return false;
    return confirm('Buat backup arsip tahun ' + tahun + '? Arsip tahun tersebut akan dipindahkan ke daftar backup.');
}
</script>
@endpush

@endsection