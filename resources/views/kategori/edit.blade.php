cat > resources/views/kategori/edit.blade.php << 'EOF'
@extends('layouts.app')

@section('title', 'Edit Kategori')
@section('page_title', 'Edit Kategori')
@section('menu_kategori', 'active')

@section('content')

<nav style="font-size:13px;" class="mb-3">
    <a href="{{ route('kategori.index') }}"
       style="color:#1d4ed8;text-decoration:none;">Kategori</a>
    <span class="text-muted"> / Edit Kategori</span>
</nav>

<div class="card border-0 shadow-sm" style="max-width:480px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('kategori.update', $kategori->id) }}">
            @csrf @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold" style="font-size:13px;">
                    Nama Kategori <span class="text-danger">*</span>
                </label>
                <input type="text" name="nama_kategori"
                       class="form-control form-control-sm
                              @error('nama_kategori') is-invalid @enderror"
                       value="{{ old('nama_kategori', $kategori->nama_kategori) }}">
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
                          rows="3">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
            </div>

            <div class="mb-4 p-3 rounded"
                 style="background:#f8fafc;border:1px solid #e5e7eb;">
                <div style="font-size:13px;font-weight:600;margin-bottom:10px;">
                    Kategori Tambahan
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox"
                           name="has_program" id="has_program" value="1"
                           {{ $kategori->has_program ? 'checked' : '' }}>
                    <label class="form-check-label" for="has_program"
                           style="font-size:13px;">
                        Memiliki field <strong>Program</strong>
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox"
                           name="has_instansi" id="has_instansi" value="1"
                           {{ $kategori->has_instansi ? 'checked' : '' }}>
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
                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
EOF