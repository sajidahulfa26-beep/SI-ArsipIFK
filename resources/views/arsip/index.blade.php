@extends('layouts.app')

@section('title', 'Arsip')
@section('page_title', 'Arsip')
@section('menu_arsip', 'active')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <nav style="font-size:13px;">
        <span class="text-muted">Arsip</span>
    </nav>
    @if(Auth::user()->isAdmin())
    <a href="{{ route('arsip.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah Arsip
    </a>
    @endif
</div>

{{-- FILTER --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('arsip.index') }}">
            <div class="mb-2">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Cari arsip..." value="{{ request('search') }}">
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <select name="kategori_id" class="form-select form-select-sm" style="min-width:160px;">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $kat)
                    <option value="{{ $kat->id }}"
                        {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                        {{ $kat->nama_kategori }}
                    </option>
                    @endforeach
                </select>
                <select name="bulan" class="form-select form-select-sm" style="min-width:140px;">
                    <option value="">Semua Bulan</option>
                    @foreach($bulanList as $num => $nama)
                    <option value="{{ $num }}"
                        {{ request('bulan') == $num ? 'selected' : '' }}>
                        {{ $nama }}
                    </option>
                    @endforeach
                </select>
                <select name="tahun" class="form-select form-select-sm" style="min-width:120px;">
                    <option value="">Semua Tahun</option>
                    @foreach($tahuns as $thn)
                    <option value="{{ $thn }}"
                        {{ request('tahun') == $thn ? 'selected' : '' }}>
                        {{ $thn }}
                    </option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm px-3">
                    <i class="bi bi-search me-1"></i> Cari
                </button>
                <a href="{{ route('arsip.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

{{-- TABLE --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" style="font-size:13px;">
                <thead style="background:#f9fafb;">
                    <tr>
                        <th class="px-3 py-3" style="width:40px;">No</th>
                        <th class="py-3">Nama Arsip</th>
                        <th class="py-3">Kategori</th>
                        <th class="py-3">Program / Instansi</th>
                        <th class="py-3">Bulan</th>
                        <th class="py-3">Tahun</th>
                        <th class="py-3">File</th>
                        <th class="py-3">Terakhir Diubah</th>
                        <th class="py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($arsips as $i => $arsip)
                    <tr>
                        <td class="px-3">{{ $arsips->firstItem() + $i }}</td>
                        <td><span style="font-weight:500;">{{ $arsip->nama_dokumen }}</span></td>
                        <td>
                            <span class="badge"
                                  style="background:#dbeafe;color:#1d4ed8;font-weight:500;font-size:11px;">
                                {{ $arsip->kategori->nama_kategori ?? '-' }}
                            </span>
                        </td>
                        <td>
                            @if($arsip->program)
                                <div class="d-flex align-items-center gap-1 mb-1">
                                    <span style="font-size:10px;color:#6b7280;">Program:</span>
                                    <span class="badge"
                                          style="background:#fef3c7;color:#d97706;font-size:11px;font-weight:500;">
                                        {{ $arsip->program }}
                                    </span>
                                </div>
                            @endif
                            @if($arsip->instansi_pemeriksa)
                                <div class="d-flex align-items-center gap-1">
                                    <span style="font-size:10px;color:#6b7280;">Instansi:</span>
                                    <span style="font-size:11px;color:#374151;">{{ $arsip->instansi_pemeriksa }}</span>
                                </div>
                            @endif
                            @if(!$arsip->program && !$arsip->instansi_pemeriksa)
                                <span style="font-size:11px;color:#9ca3af;">-</span>
                            @endif
                        </td>
                        <td>{{ $bulanList[$arsip->bulan] ?? '-' }}</td>
                        <td>{{ $arsip->tahun }}</td>
                        <td>
                            @if($arsip->file_path)
                                @php
                                    $ext = strtolower(pathinfo($arsip->file_name, PATHINFO_EXTENSION));
                                    $isImage = in_array($ext, ['jpg','jpeg','png']);
                                    $badgeBg = $isImage ? '#dcfce7' : '#fee2e2';
                                    $badgeColor = $isImage ? '#16a34a' : '#dc2626';
                                @endphp
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge" style="background:{{ $badgeBg }};color:{{ $badgeColor }};font-size:10px;">
                                        {{ strtoupper($ext) }}
                                    </span>
                                    <a href="{{ route('arsip.download', $arsip->id) }}"
                                       class="text-decoration-none text-truncate"
                                       style="max-width:160px;font-size:12px;color:#374151;"
                                       title="{{ $arsip->file_name }}">
                                        {{ $arsip->file_name }}
                                    </a>
                                    <a href="{{ route('arsip.download', $arsip->id) }}"
                                       class="btn btn-sm"
                                       style="width:24px;height:24px;padding:0;display:flex;align-items:center;
                                              justify-content:center;background:#dbeafe;color:#1d4ed8;border:none;flex-shrink:0;"
                                       title="Download">
                                        <i class="bi bi-download" style="font-size:11px;"></i>
                                    </a>
                                </div>
                            @else
                                <span style="font-size:11px;color:#9ca3af;">-</span>
                            @endif
                        </td>
                        <td>
                            @if($arsip->updated_at)
                                <div style="font-size:12px;color:#374151;">
                                    {{ \Carbon\Carbon::parse($arsip->updated_at)->timezone('Asia/Jakarta')->format('d M Y') }}
                                </div>
                                <div style="font-size:11px;color:#6b7280;">
                                    {{ \Carbon\Carbon::parse($arsip->updated_at)->timezone('Asia/Jakarta')->format('H:i') }} WIB
                                </div>
                                @if($arsip->pengubah)
                                    <div style="font-size:11px;color:#6b7280;">oleh {{ $arsip->pengubah->name }}</div>
                                @elseif($arsip->pembuat)
                                    <div style="font-size:11px;color:#6b7280;">oleh {{ $arsip->pembuat->name }}</div>
                                @endif
                            @else
                                <span style="font-size:11px;color:#9ca3af;">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('arsip.show', $arsip->id) }}"
                                   class="btn btn-sm"
                                   style="width:30px;height:30px;padding:0;display:flex;align-items:center;
                                          justify-content:center;background:#dbeafe;color:#1d4ed8;border:none;"
                                   title="Detail">
                                    <i class="bi bi-eye" style="font-size:13px;"></i>
                                </a>
                                @if(Auth::user()->isAdmin())
                                <a href="{{ route('arsip.edit', $arsip->id) }}"
                                   class="btn btn-sm"
                                   style="width:30px;height:30px;padding:0;display:flex;align-items:center;
                                          justify-content:center;background:#fef9c3;color:#ca8a04;border:none;"
                                   title="Edit">
                                    <i class="bi bi-pencil" style="font-size:13px;"></i>
                                </a>
                                <button type="button"
                                        class="btn btn-sm"
                                        style="width:30px;height:30px;padding:0;display:flex;align-items:center;
                                               justify-content:center;background:#fee2e2;color:#dc2626;border:none;"
                                        title="Hapus"
                                        onclick="konfirmasiHapusArsip({{ $arsip->id }}, '{{ addslashes($arsip->nama_dokumen) }}', '{{ addslashes($arsip->kategori->nama_kategori ?? '-') }}', '{{ addslashes($arsip->file_name ?? '-') }}')">
                                    <i class="bi bi-trash" style="font-size:13px;"></i>
                                </button>
                                <form id="form-hapus-arsip-{{ $arsip->id }}"
                                      method="POST"
                                      action="{{ route('arsip.destroy', $arsip->id) }}"
                                      style="display:none;">
                                    @csrf @method('DELETE')
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bi bi-folder2-open" style="font-size:32px;display:block;margin-bottom:8px;"></i>
                            Belum ada data arsip
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center py-2 px-3">
        <small class="text-muted">
            Menampilkan {{ $arsips->firstItem() ?? 0 }} - {{ $arsips->lastItem() ?? 0 }}
            dari {{ $arsips->total() }} data
        </small>
        {{ $arsips->links('pagination::bootstrap-5') }}
    </div>
</div>

{{-- Modal Konfirmasi Hapus Arsip --}}
<div class="modal fade" id="modalHapusArsip" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-body p-4 text-center">
                {{-- Icon --}}
                <div style="width:64px;height:64px;background:#fee2e2;border-radius:50%;
                            display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                    <i class="bi bi-trash3-fill" style="color:#dc2626;font-size:28px;"></i>
                </div>
                <h5 class="fw-bold mb-1">Hapus Arsip?</h5>
                <p class="text-muted mb-3" style="font-size:13px;">
                    Anda akan menghapus arsip berikut secara permanen:
                </p>
                {{-- Info Arsip --}}
                <div class="text-start p-3 rounded mb-3"
                     style="background:#f9fafb;border:1px solid #e5e7eb;">
                    <div class="mb-1">
                        <span style="font-size:11px;color:#6b7280;">Nama Arsip</span>
                        <div style="font-size:13px;font-weight:600;color:#111;" id="modal-arsip-nama"></div>
                    </div>
                    <div class="mb-1">
                        <span style="font-size:11px;color:#6b7280;">Kategori</span>
                        <div style="font-size:13px;color:#374151;" id="modal-arsip-kategori"></div>
                    </div>
                    <div>
                        <span style="font-size:11px;color:#6b7280;">File</span>
                        <div style="font-size:12px;color:#374151;word-break:break-all;" id="modal-arsip-file"></div>
                    </div>
                </div>
                <div class="alert alert-warning py-2 mb-4" style="font-size:12px;text-align:left;">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    Data dan file arsip akan <strong>dihapus permanen</strong> dan tidak dapat dikembalikan.
                </div>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button"
                            class="btn btn-secondary px-4"
                            data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="button"
                            id="btn-hapus-arsip-konfirmasi"
                            class="btn btn-danger px-4">
                        <i class="bi bi-trash me-1"></i> Ya, Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let arsipIdTarget = null;

function konfirmasiHapusArsip(id, nama, kategori, file) {
    arsipIdTarget = id;
    document.getElementById('modal-arsip-nama').textContent = nama;
    document.getElementById('modal-arsip-kategori').textContent = kategori;
    document.getElementById('modal-arsip-file').textContent = file;
    new bootstrap.Modal(document.getElementById('modalHapusArsip')).show();
}

document.getElementById('btn-hapus-arsip-konfirmasi').addEventListener('click', function() {
    if (arsipIdTarget) {
        document.getElementById('form-hapus-arsip-' + arsipIdTarget).submit();
    }
});
</script>
@endpush

@endsection