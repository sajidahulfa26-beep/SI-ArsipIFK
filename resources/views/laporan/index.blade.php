@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h4 class="mb-0">Laporan</h4>
        <button class="btn btn-outline-primary" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-12 col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-muted small">Total Arsip</div>
                    <div class="fs-3 fw-bold text-primary">{{ $totalArsip }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0">Arsip per Kategori</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                            <tr>
                                <th>Kategori</th>
                                <th>Jumlah</th>
                                <th>Persentase</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($arsipPerKategori as $k)
                                @php
                                    $percentage = $totalArsip > 0 ? round(($k->arsips_count / $totalArsip) * 100) : 0;
                                @endphp
                                <tr>
                                    <td class="fw-semibold">{{ $k->nama_kategori }}</td>
                                    <td>{{ $k->arsips_count }}</td>
                                    <td>{{ $percentage }}%</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0">Arsip per Tahun</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                            <tr>
                                <th>Tahun</th>
                                <th>Total</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($arsipPerTahun as $row)
                                <tr>
                                    <td class="fw-semibold">{{ $row->tahun }}</td>
                                    <td>{{ $row->total }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

