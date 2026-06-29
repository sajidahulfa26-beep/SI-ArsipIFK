@extends('layouts.app')
@section('title', 'Detail Arsip')
@section('menu_arsip', 'active')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('arsip.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="fw-bold mb-0">
            <i class="bi bi-file-earmark-text me-2 text-primary"></i>Detail Arsip
        </h4>
        <small class="text-muted">Informasi lengkap arsip</small>
    </div>
</div>

<div class="row">

    {{-- Kolom Informasi --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-transparent fw-semibold py-3">
                <i class="bi bi-info-circle me-2 text-primary"></i>Informasi Arsip
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td class="fw-semibold text-muted" style="width:200px">Nama Dokumen</td>
                        <td>: {{ $arsip->nama_dokumen }}</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted">Kategori</td>
                        <td>:
                            <span class="badge bg-primary-subtle text-primary">
                                {{ $arsip->kategori->nama_kategori }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted">Bulan / Tahun</td>
                        <td>:
                            @php
                                $bulan = [
                                    '', 'Januari','Februari','Maret','April','Mei','Juni',
                                    'Juli','Agustus','September','Oktober','November','Desember'
                                ];
                            @endphp
                            {{ $bulan[$arsip->bulan] }} / {{ $arsip->tahun }}
                        </td>
                    </tr>

                    @if($arsip->program)
                    <tr>
                        <td class="fw-semibold text-muted">Program</td>
                        <td>: {{ $arsip->program }}</td>
                    </tr>
                    @endif

                    @if($arsip->instansi_pemeriksa)
                    <tr>
                        <td class="fw-semibold text-muted">Instansi Pemeriksa</td>
                        <td>: {{ $arsip->instansi_pemeriksa }}</td>
                    </tr>
                    @endif

                    @if(isset($arsip->deskripsi) && $arsip->deskripsi)
                    <tr>
                        <td class="fw-semibold text-muted">Keterangan</td>
                        <td>: {{ $arsip->deskripsi }}</td>
                    </tr>
                    @endif

                    <tr>
                        <td class="fw-semibold text-muted">File Dokumen</td>
                        <td>:
                            @if($arsip->file_path)
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="{{ route('arsip.preview', $arsip->id) }}"
                                   target="_blank"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i>Buka File
                                </a>
                                <a href="{{ route('arsip.download', $arsip->id) }}"
                                   class="btn btn-sm btn-success">
                                    <i class="bi bi-download me-1"></i>Download
                                </a>
                            </div>
                            <small class="text-muted d-block mt-1">
                                <i class="bi bi-paperclip me-1"></i>{{ $arsip->file_name }}
                            </small>
                            @else
                                <span class="text-muted">Tidak ada file</span>
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <td class="fw-semibold text-muted">Diinput Oleh</td>
                        <td>: {{ $arsip->pembuat->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted">Tanggal Input</td>
                        <td>: {{ $arsip->created_at->format('d F Y, H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted">Terakhir Diubah</td>
                        <td>: {{ $arsip->updated_at->format('d F Y, H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    {{-- Kolom Aksi --}}
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-transparent fw-semibold py-3">
                <i class="bi bi-gear me-2 text-primary"></i>Aksi
            </div>
            <div class="card-body d-flex flex-column gap-2">

                @if($arsip->file_path)
                {{-- Buka File --}}
                <a href="{{ route('arsip.preview', $arsip->id) }}"
                   target="_blank"
                   class="btn btn-primary w-100">
                    <i class="bi bi-eye me-2"></i>Buka File
                </a>
                {{-- Download File --}}
                <a href="{{ route('arsip.download', $arsip->id) }}"
                   class="btn btn-success w-100">
                    <i class="bi bi-download me-2"></i>Download File
                </a>
                @endif

                @if(Auth::user()->isAdmin())
                {{-- Edit Arsip --}}
                <a href="{{ route('arsip.edit', $arsip->id) }}"
                   class="btn btn-warning w-100">
                    <i class="bi bi-pencil me-2"></i>Edit Arsip
                </a>
                {{-- Hapus Arsip --}}
                <button type="button" class="btn btn-danger w-100"
                        data-bs-toggle="modal"
                        data-bs-target="#modalHapusArsip">
                    <i class="bi bi-trash me-2"></i>Hapus Arsip
                </button>
                <form id="form-hapus-arsip" method="POST"
                      action="{{ route('arsip.destroy', $arsip->id) }}"
                      style="display:none;">
                    @csrf
                    @method('DELETE')
                </form>
                @endif

                {{-- Kembali --}}
                <a href="{{ route('arsip.index') }}"
                   class="btn btn-outline-secondary w-100">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>

            </div>
        </div>
    </div>

</div>

{{-- Modal Konfirmasi Hapus --}}
<div class="modal fade" id="modalHapusArsip" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-body p-4 text-center">
                <div style="width:64px;height:64px;background:#fee2e2;border-radius:50%;
                            display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                    <i class="bi bi-trash3-fill" style="color:#dc2626;font-size:28px;"></i>
                </div>
                <h5 class="fw-bold mb-1">Hapus Arsip?</h5>
                <p class="text-muted mb-3" style="font-size:13px;">
                    Anda akan menghapus arsip berikut:
                </p>
                <div class="text-start p-3 rounded mb-3"
                     style="background:#f9fafb;border:1px solid #e5e7eb;">
                    <div class="mb-1">
                        <span style="font-size:11px;color:#6b7280;">Nama Arsip</span>
                        <div style="font-size:13px;font-weight:600;color:#111;">
                            {{ $arsip->nama_dokumen }}
                        </div>
                    </div>
                    <div class="mb-1">
                        <span style="font-size:11px;color:#6b7280;">Kategori</span>
                        <div style="font-size:13px;color:#374151;">
                            {{ $arsip->kategori->nama_kategori ?? '-' }}
                        </div>
                    </div>
                    <div>
                        <span style="font-size:11px;color:#6b7280;">File</span>
                        <div style="font-size:12px;color:#374151;word-break:break-all;">
                            {{ $arsip->file_name ?? '-' }}
                        </div>
                    </div>
                </div>
                <div class="alert alert-warning py-2 mb-4"
                     style="font-size:12px;text-align:left;">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    Data dan file arsip akan <strong>dihapus permanen</strong>
                    dan tidak dapat dikembalikan.
                </div>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button"
                            class="btn btn-secondary px-4"
                            data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="button"
                            class="btn btn-danger px-4"
                            onclick="document.getElementById('form-hapus-arsip').submit();">
                        <i class="bi bi-trash me-1"></i>Ya, Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection