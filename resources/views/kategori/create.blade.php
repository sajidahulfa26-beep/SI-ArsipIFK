@extends('layouts.app')

@section('title', 'Tambah Kategori')
@section('page_title', 'Tambah Kategori')
@section('menu_kategori', 'active')

@section('content')

<nav style="font-size:13px;" class="mb-3">
    <a href="{{ route('kategori.index') }}"
       style="color:#1d4ed8;text-decoration:none;">Kategori</a>
    <span class="text-muted"> / Tambah Kategori</span>
</nav>

<div class="row g-4">
    {{-- Form --}}
    <div class="col-md-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('kategori.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">
                            Nama Kategori <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="nama_kategori"
                               class="form-control form-control-sm
                                      @error('nama_kategori') is-invalid @enderror"
                               placeholder="Masukkan nama kategori"
                               value="{{ old('nama_kategori') }}">
                        @error('nama_kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:13px;">
                            Deskripsi
                        </label>
                        <textarea name="deskripsi"
                                  class="form-control form-control-sm"
                                  rows="3"
                                  placeholder="Masukkan deskripsi kategori (opsional)">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="mb-3 p-3 rounded"
                         style="background:#f8fafc;border:1px solid #e5e7eb;">
                        <div style="font-size:13px;font-weight:600;margin-bottom:10px;">
                            Kategori Tambahan
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox"
                                   name="has_program" id="has_program" value="1"
                                   {{ old('has_program') ? 'checked' : '' }}>
                            <label class="form-check-label" for="has_program"
                                   style="font-size:13px;">
                                Memiliki field <strong>Program</strong>
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox"
                                   name="has_instansi" id="has_instansi" value="1"
                                   {{ old('has_instansi') ? 'checked' : '' }}>
                            <label class="form-check-label" for="has_instansi"
                                   style="font-size:13px;">
                                Memiliki field <strong>Instansi Pemeriksa</strong>
                            </label>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('kategori.index') }}"
                           class="btn btn-outline-secondary btn-sm px-4">Batal</a>
                        <button type="submit" class="btn btn-primary btn-sm px-4">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Contoh Preview --}}
    <div class="col-md-7">
        <div class="row g-3">
            <div class="col-12">
                <p style="font-size:12px;color:#6b7280;margin-bottom:8px;">
                    Contoh tampilan berdasarkan pilihan kategori tambahan:
                </p>
            </div>
            {{-- Contoh: has_program --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100"
                     style="border-top:3px solid #1d4ed8 !important;">
                    <div class="card-body p-3">
                        <div class="badge mb-2"
                             style="background:#dbeafe;color:#1d4ed8;font-size:11px;">
                            Contoh: Kartu Stelling
                        </div>
                        <div style="font-size:12px;font-weight:600;margin-bottom:8px;">
                            Kategori Tambahan
                        </div>
                        <label style="font-size:11px;color:#6b7280;">Program *</label>
                        <select class="form-select form-select-sm mt-1" disabled>
                            <option>Pilih Program</option>
                        </select>
                    </div>
                </div>
            </div>
            {{-- Contoh: has_program (SBBK) --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100"
                     style="border-top:3px solid #16a34a !important;">
                    <div class="card-body p-3">
                        <div class="badge mb-2"
                             style="background:#dcfce7;color:#16a34a;font-size:11px;">
                            Contoh: SBBK Puskesmas
                        </div>
                        <div style="font-size:12px;font-weight:600;margin-bottom:8px;">
                            Kategori Tambahan
                        </div>
                        <label style="font-size:11px;color:#6b7280;">Program *</label>
                        <select class="form-select form-select-sm mt-1" disabled>
                            <option>Pilih Program</option>
                        </select>
                    </div>
                </div>
            </div>
            {{-- Contoh: has_instansi --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100"
                     style="border-top:3px solid #ca8a04 !important;">
                    <div class="card-body p-3">
                        <div class="badge mb-2"
                             style="background:#fef9c3;color:#ca8a04;font-size:11px;">
                            Contoh: Laporan Hasil Pemeriksaan
                        </div>
                        <div style="font-size:12px;font-weight:600;margin-bottom:8px;">
                            Kategori Tambahan
                        </div>
                        <label style="font-size:11px;color:#6b7280;">
                            Instansi Pemeriksa *
                        </label>
                        <input class="form-control form-control-sm mt-1"
                               placeholder="Masukkan Instansi Pemeriksa" disabled>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="p-3 rounded"
                     style="background:#eff6ff;border:1px solid #bfdbfe;font-size:12px;
                            color:#1d4ed8;">
                    <i class="bi bi-info-circle me-1"></i>
                    Field tambahan akan muncul otomatis sesuai kategori yang dipilih.
                </div>
            </div>
        </div>
    </div>
</div>

@endsection