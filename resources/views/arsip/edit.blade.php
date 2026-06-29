@extends('layouts.app')
@section('title', 'Edit Arsip')
@section('menu_arsip', 'active')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('arsip.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="fw-bold mb-0">Edit Arsip</h4>
        <small class="text-muted">Perbarui informasi arsip</small>
    </div>
</div>

<div class="row">

    {{-- Kolom Form --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-body p-4">
                <form method="POST"
                      action="{{ route('arsip.update', $arsip->id) }}"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Nama Dokumen --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Nama Arsip <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="nama_dokumen"
                               class="form-control @error('nama_dokumen') is-invalid @enderror"
                               value="{{ old('nama_dokumen', $arsip->nama_dokumen) }}"
                               placeholder="Masukkan nama arsip">
                        @error('nama_dokumen')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Kategori --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Kategori Arsip <span class="text-danger">*</span>
                        </label>
                        <select name="kategori_id"
                                id="kategori_id"
                                class="form-select @error('kategori_id') is-invalid @enderror">
                            <option value="">Pilih Kategori</option>
                            @foreach($kategoris as $kat)
                            <option value="{{ $kat->id }}"
                                    data-program="{{ $kat->has_program ? '1' : '0' }}"
                                    data-instansi="{{ $kat->has_instansi ? '1' : '0' }}"
                                    {{ old('kategori_id', $arsip->kategori_id) == $kat->id ? 'selected' : '' }}>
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
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Bulan <span class="text-danger">*</span>
                            </label>
                            <select name="bulan"
                                    class="form-select @error('bulan') is-invalid @enderror">
                                <option value="">Pilih Bulan</option>
                                @php
                                    $namaBulan = [
                                        1=>'Januari', 2=>'Februari', 3=>'Maret',
                                        4=>'April',   5=>'Mei',      6=>'Juni',
                                        7=>'Juli',    8=>'Agustus',  9=>'September',
                                        10=>'Oktober',11=>'November',12=>'Desember'
                                    ];
                                @endphp
                                @foreach($namaBulan as $num => $nama)
                                <option value="{{ $num }}"
                                    {{ old('bulan', $arsip->bulan) == $num ? 'selected' : '' }}>
                                    {{ $nama }}
                                </option>
                                @endforeach
                            </select>
                            @error('bulan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Tahun <span class="text-danger">*</span>
                            </label>
                            <input type="number"
                                   name="tahun"
                                   class="form-control @error('tahun') is-invalid @enderror"
                                   value="{{ old('tahun', $arsip->tahun) }}"
                                   min="2000"
                                   max="2099">
                            @error('tahun')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Field Tambahan (Program & Instansi) --}}
                    <div id="fieldTambahan"
                         class="mb-3 p-3 border rounded bg-light"
                         style="display:none">
                        <p class="fw-semibold text-primary mb-3">
                            <i class="bi bi-plus-circle me-1"></i>Field Tambahan
                        </p>

                        {{-- Program --}}
                        <div id="wrapProgram" class="mb-3" style="display:none">
                            <label class="form-label fw-semibold">Program</label>
                            <select name="program"
                                    class="form-select @error('program') is-invalid @enderror">
                            <option value="">Pilih Program</option>
                            @foreach($programList as $prog)
                            <option value="{{ $prog }}"
                                            {{ old('program', $arsip->program) == $prog ? 'selected' : '' }}>
                                            {{ $prog }}
                        </option>
                        @endforeach
                        </select>
                        @error('program')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        </div>

                        {{-- Instansi Pemeriksa --}}
                        <div id="wrapInstansi" class="mb-2" style="display:none">
                            <label class="form-label fw-semibold">Instansi Pemeriksa</label>
                            <input type="text"
                                   name="instansi_pemeriksa"
                                   class="form-control @error('instansi_pemeriksa') is-invalid @enderror"
                                   value="{{ old('instansi_pemeriksa', $arsip->instansi_pemeriksa) }}"
                                   placeholder="Masukkan instansi pemeriksa">
                            @error('instansi_pemeriksa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi"
                                  class="form-control @error('deskripsi') is-invalid @enderror"
                                  rows="3"
                                  placeholder="Masukkan deskripsi arsip (opsional)">{{ old('deskripsi', $arsip->deskripsi ?? '') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Upload File --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Upload File</label>

                        @if($arsip->file_path)
                        <div class="alert alert-info py-2 mb-2 d-flex align-items-center gap-2">
                            <i class="bi bi-file-earmark-check"></i>
                            <span>File saat ini: <strong>{{ $arsip->file_name }}</strong></span>
                            <a href="{{ route('arsip.download', $arsip->id) }}"
                               class="btn btn-sm btn-outline-primary ms-auto">
                                <i class="bi bi-download me-1"></i>Download
                            </a>
                        </div>
                        <small class="text-muted d-block mb-2">
                            Upload file baru hanya jika ingin mengganti file lama.
                        </small>
                        @endif

                        <input type="file"
                               name="file"
                               class="form-control @error('file') is-invalid @enderror"
                               accept=".pdf,.jpg,.jpeg,.png">
                        <div class="form-text">Format: PDF, JPG, PNG. Maksimal 32 MB.</div>
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tombol Submit --}}
                    <hr class="my-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-2"></i>Simpan Perubahan
                        </button>
                        <a href="{{ route('arsip.index') }}"
                           class="btn btn-outline-secondary">
                            Batal
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    {{-- Kolom Panduan --}}
    <div class="col-md-4">
        <div class="card bg-light border-0">
            <div class="card-body">
                <h6 class="fw-bold text-primary mb-3">
                    <i class="bi bi-info-circle me-2"></i>Panduan Edit
                </h6>
                <ul class="list-unstyled small text-muted">
                    <li class="mb-2">
                        <i class="bi bi-check2 text-success me-1"></i>
                        Field yang dikosongkan akan tetap menyimpan nilai lama
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check2 text-success me-1"></i>
                        File hanya diganti jika kamu upload file baru
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check2 text-success me-1"></i>
                        Field <strong>Program</strong> dan <strong>Instansi Pemeriksa</strong>
                        muncul otomatis sesuai kategori
                    </li>
                    <li><span class="text-danger">*</span> = wajib diisi</li>
                </ul>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const select = document.getElementById('kategori_id');

    // Jalankan saat halaman pertama kali dibuka
    if (select.value) {
        tampilkanFieldTambahan(select);
    }

    // Jalankan setiap kali kategori diganti
    select.addEventListener('change', function () {
        tampilkanFieldTambahan(this);
    });
});

function tampilkanFieldTambahan(select) {
    const opt         = select.options[select.selectedIndex];
    const hasProgram  = opt ? opt.getAttribute('data-program')  === '1' : false;
    const hasInstansi = opt ? opt.getAttribute('data-instansi') === '1' : false;

    const wrapProgram   = document.getElementById('wrapProgram');
    const wrapInstansi  = document.getElementById('wrapInstansi');
    const fieldTambahan = document.getElementById('fieldTambahan');

    wrapProgram.style.display   = hasProgram  ? '' : 'none';
    wrapInstansi.style.display  = hasInstansi ? '' : 'none';
    fieldTambahan.style.display = (hasProgram || hasInstansi) ? '' : 'none';

    if (!hasProgram) {
        document.querySelector('[name="program"]').value = '';
    }
    if (!hasInstansi) {
        document.querySelector('[name="instansi_pemeriksa"]').value = '';
    }
}
</script>
@endpush