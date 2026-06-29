@extends('layouts.app')
@section('title', 'Kategori Arsip')
@section('page_title', 'Kategori Arsip')
@section('menu_kategori', 'active')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
    <h4 class="mb-0">Kategori Arsip</h4>
    @if(Auth::user()->isAdmin())
    <a href="{{ route('kategori.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
    </a>
    @endif
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show py-2 px-3 mb-3" style="font-size:13px;" role="alert">
    <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show py-2 px-3 mb-3" style="font-size:13px;" role="alert">
    <i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th class="text-center">Has Program</th>
                        <th class="text-center">Has Instansi</th>
                        <th>Jumlah Arsip</th>
                        <th style="width:220px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($kategoris as $kat)
                    <tr>
                        <td class="fw-semibold">{{ $kat->nama_kategori }}</td>
                        <td class="text-muted">{{ $kat->deskripsi ?? '-' }}</td>
                        <td class="text-center">
                            @if($kat->has_program)
                                <span class="badge" style="background:#dcfce7;color:#16a34a;font-size:11px;">
                                    <i class="bi bi-check-circle me-1"></i>Ya
                                </span>
                            @else
                                <span class="badge" style="background:#f3f4f6;color:#9ca3af;font-size:11px;">
                                    <i class="bi bi-x-circle me-1"></i>Tidak
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($kat->has_instansi)
                                <span class="badge" style="background:#dcfce7;color:#16a34a;font-size:11px;">
                                    <i class="bi bi-check-circle me-1"></i>Ya
                                </span>
                            @else
                                <span class="badge" style="background:#f3f4f6;color:#9ca3af;font-size:11px;">
                                    <i class="bi bi-x-circle me-1"></i>Tidak
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($kat->arsips_count > 0)
                                <span style="color:#d97706;font-weight:600;">{{ $kat->arsips_count }}</span>
                            @else
                                <span style="color:#9ca3af;">0</span>
                            @endif
                        </td>
                        <td>
                            @if(Auth::user()->isAdmin())
                            <div class="d-flex gap-2">
                                <a class="btn btn-sm btn-warning" href="{{ route('kategori.edit', $kat->id) }}">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <button type="button"
                                        class="btn btn-sm btn-danger"
                                        onclick="konfirmasiHapus({{ $kat->id }}, '{{ addslashes($kat->nama_kategori) }}', {{ $kat->arsips_count }})">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                                <form id="form-hapus-{{ $kat->id }}"
                                      method="POST"
                                      action="{{ route('kategori.destroy', $kat->id) }}"
                                      style="display:none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada kategori.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if(Auth::user()->isAdmin())
    <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center py-2 px-3">
        <small class="text-muted">
            Menampilkan {{ $kategoris->firstItem() ?? 0 }} -
            {{ $kategoris->lastItem() ?? 0 }}
            dari {{ $kategoris->total() }} data
        </small>
        {{ $kategoris->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

{{-- Modal Konfirmasi Hapus --}}
<div class="modal fade" id="modalHapus" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:40px;height:40px;background:#fee2e2;border-radius:50%;
                                display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-exclamation-triangle-fill" style="color:#dc2626;font-size:18px;"></i>
                    </div>
                    <h5 class="modal-title fw-bold mb-0">Hapus Kategori</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-3">
                <p class="mb-2">Anda akan menghapus kategori:</p>
                <div class="p-2 rounded mb-3"
                     style="background:#f9fafb;border-left:4px solid #dc2626;">
                    <strong id="modal-nama-kategori"></strong>
                </div>
                <div id="modal-peringatan-arsip" class="alert alert-warning py-2 mb-3" style="font-size:13px;display:none;">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    Kategori ini masih memiliki <strong id="modal-jumlah-arsip"></strong> arsip aktif.
                    Hapus semua arsip terlebih dahulu sebelum menghapus kategori ini.
                </div>
                <p id="modal-konfirmasi-text" class="text-muted mb-0" style="font-size:13px;">
                    Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                    Batal
                </button>
                <button type="button" id="btn-hapus-konfirmasi" class="btn btn-danger btn-sm">
                    <i class="bi bi-trash me-1"></i> Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let formIdTarget = null;

function konfirmasiHapus(id, nama, jumlahArsip) {
    formIdTarget = id;
    document.getElementById('modal-nama-kategori').textContent = nama;

    const peringatan = document.getElementById('modal-peringatan-arsip');
    const konfirmasiText = document.getElementById('modal-konfirmasi-text');
    const btnHapus = document.getElementById('btn-hapus-konfirmasi');

    if (jumlahArsip > 0) {
        document.getElementById('modal-jumlah-arsip').textContent = jumlahArsip;
        peringatan.style.display = 'block';
        konfirmasiText.style.display = 'none';
        btnHapus.disabled = true;
        btnHapus.classList.add('disabled');
    } else {
        peringatan.style.display = 'none';
        konfirmasiText.style.display = 'block';
        btnHapus.disabled = false;
        btnHapus.classList.remove('disabled');
    }

    new bootstrap.Modal(document.getElementById('modalHapus')).show();
}

document.getElementById('btn-hapus-konfirmasi').addEventListener('click', function() {
    if (formIdTarget) {
        document.getElementById('form-hapus-' + formIdTarget).submit();
    }
});
</script>
@endpush

@endsection