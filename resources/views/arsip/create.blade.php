@extends('layouts.app')

@section('title', 'Tambah Arsip')
@section('page_title', 'Tambah Arsip')
@section('menu_arsip', 'active')

@section('content')

<nav style="font-size:13px;" class="mb-3">
    <a href="{{ route('arsip.index') }}" style="color:#1d4ed8;text-decoration:none;">Arsip</a>
    <span class="text-muted"> / Tambah Arsip</span>
</nav>

<div class="card border-0 shadow-sm" style="max-width:680px;">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('arsip.store') }}" enctype="multipart/form-data" id="formTambahArsip">
            @csrf

            {{-- Nama Dokumen --}}
            <div class="mb-3">
                <label class="form-label fw-semibold" style="font-size:13px;">
                    Nama Arsip <span class="text-danger">*</span>
                </label>
                <input type="text" name="nama_dokumen"
                       class="form-control form-control-sm @error('nama_dokumen') is-invalid @enderror"
                       placeholder="Masukkan nama arsip"
                       value="{{ old('nama_dokumen') }}">
                @error('nama_dokumen')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Kategori --}}
            <div class="mb-3">
                <label class="form-label fw-semibold" style="font-size:13px;">
                    Kategori Arsip <span class="text-danger">*</span>
                </label>
                <select name="kategori_id" id="kategori_id"
                        class="form-select form-select-sm @error('kategori_id') is-invalid @enderror"
                        onchange="cekKategori(this)">
                    <option value="">Pilih Kategori</option>
                    @foreach($kategoris as $kat)
                    <option value="{{ $kat->id }}"
                            data-program="{{ $kat->has_program ? '1' : '0' }}"
                            data-instansi="{{ $kat->has_instansi ? '1' : '0' }}"
                            {{ old('kategori_id') == $kat->id ? 'selected' : '' }}>
                        {{ $kat->nama_kategori }}
                    </option>
                    @endforeach
                </select>
                @error('kategori_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Bulan & Tahun --}}
            <div class="row g-3 mb-3">
                <div class="col-6">
                    <label class="form-label fw-semibold" style="font-size:13px;">
                        Bulan <span class="text-danger">*</span>
                    </label>
                    <select name="bulan"
                            class="form-select form-select-sm @error('bulan') is-invalid @enderror">
                        <option value="">Pilih Bulan</option>
                        @foreach($bulanList as $num => $nama)
                        <option value="{{ $num }}"
                            {{ old('bulan') == $num ? 'selected' : '' }}>
                            {{ $nama }}
                        </option>
                        @endforeach
                    </select>
                    @error('bulan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-6">
                    <label class="form-label fw-semibold" style="font-size:13px;">
                        Tahun <span class="text-danger">*</span>
                    </label>
                    <input type="number" name="tahun"
                           class="form-control form-control-sm @error('tahun') is-invalid @enderror"
                           placeholder="Pilih Tahun"
                           value="{{ old('tahun', now()->year) }}"
                           min="2000" max="2099">
                    @error('tahun')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Kategori Tambahan --}}
            <div class="mb-3 p-3 rounded" style="background:#f8fafc;border:1px solid #e5e7eb;">
                <div style="font-size:13px;font-weight:600;margin-bottom:8px;">
                    Kategori Tambahan
                </div>

                {{-- Program --}}
                <div id="field-program" style="display:none;" class="mb-2">
                    <label class="form-label fw-semibold" style="font-size:12px;">
                        Program <span class="text-danger">*</span>
                    </label>
                    <select name="program" class="form-select form-select-sm">
                        <option value="">Pilih Program</option>
                        @foreach(['TBC','TBC CKG','Filariasis','Malaria','Antivenom','Rabies',
                                  'Ibu','Anak','HIV','Diare','Kusta','Hepatitis','Catin1 CKG',
                                  'Imunisasi','Gizi','Keswa','SHK','DM','Leher Rahim',
                                  'Kanker Payudara','Karies','Thalasemia','Profil Lipid',
                                  'EKG','Hepar','Ginjal Kronik','Anemia','Kanker Usus',
                                  'Catin 2','Obat Regular','BMHP Regular'] as $prog)
                        <option value="{{ $prog }}"
                            {{ old('program') == $prog ? 'selected' : '' }}>
                            {{ $prog }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Instansi Pemeriksa --}}
                <div id="field-instansi" style="display:none;">
                    <label class="form-label fw-semibold" style="font-size:12px;">
                        Instansi Pemeriksa <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="instansi_pemeriksa"
                           class="form-control form-control-sm"
                           placeholder="Masukkan Instansi Pemeriksa"
                           value="{{ old('instansi_pemeriksa') }}">
                </div>

                <div id="info-tambahan" style="font-size:12px;color:#6b7280;">
                    <i class="bi bi-info-circle me-1"></i>
                    Field tambahan akan muncul sesuai kategori yang dipilih.
                </div>
            </div>

            {{-- Deskripsi --}}
            <div class="mb-3">
                <label class="form-label fw-semibold" style="font-size:13px;">Deskripsi</label>
                <textarea name="deskripsi" class="form-control form-control-sm"
                          rows="3"
                          placeholder="Masukkan deskripsi arsip (opsional)">{{ old('deskripsi') }}</textarea>
            </div>

            {{-- Upload File --}}
            <div class="mb-4">
                <label class="form-label fw-semibold" style="font-size:13px;">
                    Upload File <span class="text-danger">*</span>
                </label>
                <div class="upload-zone" onclick="document.getElementById('file-input').click()">
                    <i class="bi bi-cloud-upload" style="font-size:28px;color:#9ca3af;"></i>
                    <p style="margin:8px 0 4px;font-size:13px;color:#374151;">
                        Klik atau seret file ke sini untuk upload
                    </p>
                    <p style="font-size:11px;color:#9ca3af;margin:0;">
                        Format: PDF, JPG, PNG (Maks. 32MB)
                    </p>
                </div>
                <input type="file" id="file-input" name="file"
                       accept=".pdf,.jpg,.jpeg,.png"
                       style="display:none;"
                       onchange="showFileName(this)">
                <div id="file-name-display"
                     style="display:none;margin-top:8px;font-size:12px;
                            color:#374151;background:#f3f4f6;
                            padding:6px 10px;border-radius:6px;">
                    <i class="bi bi-paperclip me-1"></i>
                    <span id="file-name-text"></span>
                </div>
                @error('file')
                    <div class="text-danger mt-1" style="font-size:12px;">{{ $message }}</div>
                @enderror
            </div>

            {{-- Buttons --}}
            <div class="d-flex gap-2">
                <a href="{{ route('arsip.index') }}"
                   class="btn btn-outline-secondary btn-sm px-4">Batal</a>
                <button type="submit" class="btn btn-primary btn-sm px-4">
                    <i class="bi bi-save me-1"></i> Simpan
                </button>
            </div>

        </form>
    </div>
</div>

{{-- Modal Error --}}
<div class="modal fade" id="modalError" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center px-4 pb-2">
                <div class="mb-3">
                    <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex
                                align-items-center justify-content-center"
                         style="width:70px;height:70px;">
                        <i class="bi bi-exclamation-triangle text-danger"
                           style="font-size:2rem;"></i>
                    </div>
                </div>
                <h5 class="fw-bold text-dark mb-2">Perhatian!</h5>
                <p class="text-muted mb-0" id="pesanError">
                    File dokumen wajib dilampirkan.
                </p>
            </div>
            <div class="modal-footer border-0 justify-content-center pb-4">
                <button type="button" class="btn btn-danger px-5" data-bs-dismiss="modal">
                    <i class="bi bi-check-circle me-1"></i>Mengerti
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
.upload-zone {
    border: 2px dashed #d1d5db;
    border-radius: 8px;
    padding: 28px 20px;
    text-align: center;
    cursor: pointer;
    background: #f9fafb;
    transition: all .15s;
}
.upload-zone:hover {
    border-color: #1d4ed8;
    background: #eff6ff;
}
</style>
@endpush

@push('scripts')
<script>
// ── Fungsi tampil modal error ──────────────────────────────
function tampilError(pesan) {
    document.getElementById('pesanError').innerText = pesan;
    var modal = new bootstrap.Modal(document.getElementById('modalError'));
    modal.show();
}

// ── Validasi sebelum submit ────────────────────────────────
document.getElementById('formTambahArsip').addEventListener('submit', function(e) {
    const fileInput = document.getElementById('file-input');
    if (!fileInput.files || fileInput.files.length === 0) {
        e.preventDefault();
        tampilError('File dokumen wajib dilampirkan sebelum menyimpan arsip.');
        return false;
    }
});

// ── Tampilkan error dari Laravel (validasi server) ─────────
@if($errors->has('file'))
document.addEventListener('DOMContentLoaded', function() {
    tampilError('{{ $errors->first("file") }}');
});
@endif

// ── Dynamic field kategori tambahan ───────────────────────
function cekKategori(select) {
    const opt         = select.options[select.selectedIndex];
    const hasProgram  = opt ? opt.getAttribute('data-program')  === '1' : false;
    const hasInstansi = opt ? opt.getAttribute('data-instansi') === '1' : false;

    document.getElementById('field-program').style.display  = hasProgram  ? 'block' : 'none';
    document.getElementById('field-instansi').style.display = hasInstansi ? 'block' : 'none';
    document.getElementById('info-tambahan').style.display  =
        (!hasProgram && !hasInstansi) ? 'block' : 'none';
}

// ── Tampilkan nama file setelah dipilih ───────────────────
function showFileName(input) {
    if (input.files && input.files[0]) {
        const file       = input.files[0];
        const maxSize    = 32 * 1024 * 1024; // 32 MB dalam bytes

        if (file.size > maxSize) {
            tampilError('Ukuran file melebihi batas maksimal 32 MB. Silakan pilih file yang lebih kecil.');
            input.value = '';
            document.getElementById('file-name-display').style.display = 'none';
            return;
        }

        document.getElementById('file-name-text').textContent = file.name;
        document.getElementById('file-name-display').style.display = 'block';
    }
}

// ── Jalankan cekKategori jika ada old value ───────────────
document.addEventListener('DOMContentLoaded', function() {
    const select = document.getElementById('kategori_id');
    if (select && select.value) {
        cekKategori(select);
    }
});
</script>
@endpush