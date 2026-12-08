@extends('layouts.app')

@section('content')
<div class="container py-5" style="margin-top: 80px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="badge bg-warning text-dark fw-bold mb-1">PANEL ADMIN PABRIK</span>
            <h3 class="fw-bold mb-0">Dashboard Ringkasan Antrian TBS</h3>
        </div>
        <span class="text-muted">Halo, <strong>{{ Auth::user()->name }}</strong></span>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Ringkasan Statistik -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 border-start border-4 border-primary">
                <div class="text-muted small">Total Antrian Hari Ini</div>
                <h3 class="fw-bold mt-1 mb-0">{{ $totalAntrian }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 border-start border-4 border-warning">
                <div class="text-muted small">Kendaraan Menunggu</div>
                <h3 class="fw-bold text-warning mt-1 mb-0">{{ $sedangMenunggu }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 border-start border-4 border-success">
                <div class="text-muted small">Pengiriman Selesai</div>
                <h3 class="fw-bold text-success mt-1 mb-0">{{ $pengirimanSelesai }}</h3>
            </div>
        </div>
    </div>

    <!-- Tabel Antrean Aktif -->
    <div class="card border-0 shadow-sm p-4">
        <h5 class="fw-bold mb-3">Antrean Aktif Saat Ini</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No. Antrian</th>
                        <th>Sopir</th>
                        <th>No. Polisi</th>
                        <th>Perkiraan Berat</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($antreanAktif as $item)
                    <tr>
                        <td><span class="badge bg-dark">{{ $item->nomor_antrian }}</span></td>
                        <td>{{ $item->nama_sopir }}</td>
                        <td>{{ $item->no_polisi }}</td>
                        <td>{{ number_format($item->perkiraan_berat, 0, ',', '.') }} Kg</td>
                        <td><span class="badge bg-warning text-dark text-uppercase">{{ $item->status }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">Belum ada antrean aktif hari ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
