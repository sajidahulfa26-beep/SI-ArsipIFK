@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('menu_dashboard', 'active')

@section('content')

{{-- Greeting --}}
<p class="text-muted mb-4" style="font-size:14px;">
    Selamat datang, <strong>{{ Auth::user()->name }}</strong>
</p>

{{-- STAT CARDS --}}
<style>
  .dash-card {
    border: 0;
    box-shadow: 0 6px 18px rgba(2, 6, 23, 0.06);
    border-radius: 16px;
    overflow: hidden;
    height: 100%;
    position: relative;
  }
  .dash-card::after {
    content: "";
    position: absolute;
    inset: -40px -40px auto auto;
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: rgba(29, 78, 216, 0.12);
    filter: blur(2px);
    pointer-events: none;
  }
  .dash-card .dash-icon {
    width: 46px;
    height: 46px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .dash-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    text-decoration: none;
    font-weight: 600;
  }
  .kategori-bar {
    height: 6px;
    border-radius: 4px;
    margin-top: 4px;
  }
</style>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card dash-card h-100">
            <div class="card-body position-relative p-4">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="dash-icon" style="background:#dbeafe;color:#1d4ed8;">
                        <i class="bi bi-folder2-open" style="font-size:20px;"></i>
                    </div>
                    <div>
                        <div style="font-size:26px;font-weight:900;color:#0f172a;line-height:1.1;">{{ $totalArsip }}</div>
                        <div style="font-size:12px;color:#6b7280;font-weight:600;">Total Arsip</div>
                    </div>
                </div>
                <a href="{{ route('arsip.index') }}" class="dash-link" style="color:#1d4ed8;">
                    Lihat semua arsip →
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card dash-card h-100">
            <div class="card-body position-relative p-4">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="dash-icon" style="background:#dcfce7;color:#16a34a;">
                        <i class="bi bi-tags-fill" style="font-size:20px;"></i>
                    </div>
                    <div>
                        <div style="font-size:26px;font-weight:900;color:#0f172a;line-height:1.1;">{{ $totalKategori }}</div>
                        <div style="font-size:12px;color:#6b7280;font-weight:600;">Kategori</div>
                    </div>
                </div>
                <a href="{{ route('kategori.index') }}" class="dash-link" style="color:#16a34a;">
                    Lihat semua kategori →
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card dash-card h-100">
            <div class="card-body position-relative p-4">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="dash-icon" style="background:#fef9c3;color:#ca8a04;">
                        <i class="bi bi-calendar-check" style="font-size:20px;"></i>
                    </div>
                    <div>
                        <div style="font-size:26px;font-weight:900;color:#0f172a;line-height:1.1;">{{ $arsipBulanIni }}</div>
                        <div style="font-size:12px;color:#6b7280;font-weight:600;">Arsip Bulan Ini</div>
                    </div>
                </div>
                <a href="{{ route('arsip.index') }}" class="dash-link" style="color:#ca8a04;">
                    Lihat detail →
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card dash-card h-100">
            <div class="card-body position-relative p-4">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="dash-icon" style="background:#ffedd5;color:#ea580c;">
                        <i class="bi bi-archive-fill" style="font-size:20px;"></i>
                    </div>
                    <div>
                        <div style="font-size:26px;font-weight:900;color:#0f172a;line-height:1.1;">{{ $totalBackup }}</div>
                        <div style="font-size:12px;color:#6b7280;font-weight:600;">Total Backup</div>
                    </div>
                </div>
                <a href="{{ route('backup.index') }}" class="dash-link" style="color:#ea580c;">
                    Lihat backup →
                </a>
            </div>
        </div>
    </div>
</div>

{{-- CHART + ARSIP TERBARU --}}
<div class="row g-3">
    {{-- Donut Chart per Kategori --}}
    <div class="col-md-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0 fw-bold">Arsip per Kategori</h6>
                    <span style="font-size:11px;color:#9ca3af;">Total: {{ $totalArsip }} arsip</span>
                </div>
                @if($arsipPerKategori->count() > 0)
                <div class="d-flex align-items-center gap-4">
                    {{-- Donut --}}
                    <div style="position:relative;width:160px;flex-shrink:0;">
                        <canvas id="donutChart" width="160" height="160"></canvas>
                        <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);
                                    text-align:center;pointer-events:none;">
                            <div style="font-size:22px;font-weight:900;color:#0f172a;line-height:1;">{{ $totalArsip }}</div>
                            <div style="font-size:10px;color:#6b7280;">arsip</div>
                        </div>
                    </div>
                    {{-- Legend --}}
                    <div style="flex:1;min-width:0;">
                        @php
                            $colors = [
                                '#1d4ed8','#16a34a','#ca8a04','#dc2626','#7c3aed',
                                '#0891b2','#ea580c','#db2777','#65a30d','#d97706',
                                '#6366f1','#14b8a6','#f43f5e','#84cc16','#8b5cf6'
                            ];
                        @endphp
                        @foreach($arsipPerKategori as $idx => $kat)
                        @php $color = $colors[$idx % count($colors)]; @endphp
                        <div class="mb-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:10px;height:10px;border-radius:50%;
                                                background:{{ $color }};flex-shrink:0;"></div>
                                    <span style="font-size:12px;color:#374151;white-space:nowrap;
                                                 overflow:hidden;text-overflow:ellipsis;max-width:140px;">
                                        {{ $kat->nama_kategori }}
                                    </span>
                                </div>
                                <span style="font-size:12px;font-weight:700;color:#111;margin-left:8px;">
                                    {{ $kat->arsips_count }}
                                </span>
                            </div>
                            <div class="kategori-bar" style="background:#f3f4f6;">
                                <div class="kategori-bar"
                                     style="background:{{ $color }};
                                            width:{{ $totalArsip > 0 ? round($kat->arsips_count / $totalArsip * 100) : 0 }}%;
                                            margin:0;">
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @else
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-pie-chart" style="font-size:32px;display:block;margin-bottom:8px;"></i>
                    Belum ada data arsip
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Arsip Terbaru --}}
    <div class="col-md-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0" style="font-weight:700;">Arsip Terbaru</h6>
                    <a href="{{ route('arsip.index') }}"
                       style="font-size:12px;color:#1d4ed8;text-decoration:none;">
                        Lihat semua
                    </a>
                </div>
                <div class="d-flex flex-column gap-2">
                    @forelse($arsipTerbaru as $arsip)
                    <div class="d-flex align-items-center gap-3 p-2 rounded"
                         style="background:#f9fafb;">
                        <div style="width:36px;height:36px;background:#fee2e2;border-radius:8px;
                                    display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-file-earmark-pdf" style="color:#dc2626;font-size:16px;"></i>
                        </div>
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:13px;font-weight:600;color:#111;
                                        white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                {{ $arsip->nama_dokumen }}
                            </div>
                            <div style="font-size:11px;color:#6b7280;">
                                {{ $arsip->kategori->nama_kategori ?? '-' }}
                            </div>
                        </div>
                        <div style="font-size:11px;color:#9ca3af;white-space:nowrap;">
                            {{ $arsip->created_at->format('d M') }}
                        </div>
                    </div>
                    @empty
                    <p class="text-muted text-center" style="font-size:13px;">
                        Belum ada arsip
                    </p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
@if($arsipPerKategori->count() > 0)
const colors = [
    '#1d4ed8','#16a34a','#ca8a04','#dc2626','#7c3aed',
    '#0891b2','#ea580c','#db2777','#65a30d','#d97706',
    '#6366f1','#14b8a6','#f43f5e','#84cc16','#8b5cf6'
];

const labels = @json($arsipPerKategori->pluck('nama_kategori'));
const data   = @json($arsipPerKategori->pluck('arsips_count'));
const bgColors = labels.map((_, i) => colors[i % colors.length]);

new Chart(document.getElementById('donutChart'), {
    type: 'doughnut',
    data: {
        labels: labels,
        datasets: [{
            data: data,
            backgroundColor: bgColors,
            borderWidth: 2,
            borderColor: '#fff',
            hoverOffset: 8,
        }]
    },
    options: {
        responsive: false,
        cutout: '70%',
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: function(ctx) {
                        const total = ctx.dataset.data.reduce((a,b) => a+b, 0);
                        const pct = Math.round(ctx.parsed / total * 100);
                        return ` ${ctx.label}: ${ctx.parsed} arsip (${pct}%)`;
                    }
                }
            }
        }
    }
});
@endif
</script>
@endpush