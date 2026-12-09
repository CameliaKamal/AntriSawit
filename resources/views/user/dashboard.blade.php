@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Dashboard Pemasok</h3>
        <a href="{{ route('user.pengiriman.create') }}" class="btn btn-success">
            + Daftar Pengiriman / Minta Jemput
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Kartu Info Antrean Pabrik Saat Ini --}}
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card border-warning shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted">Nomor Antrean Dilayani Saat Ini</h6>
                    <h1 class="display-4 fw-bold text-warning">
                        {{ $antreanSekarang->nomor_antrean ?? 'Belum Ada' }}
                    </h1>
                    <small class="text-muted">Status: {{ $antreanSekarang ? ucfirst($antreanSekarang->status) : '-' }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-primary shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted">Total Antrean Menunggu Hari Ini</h6>
                    <h1 class="display-4 fw-bold text-primary">{{ $totalMenunggu }}</h1>
                    <small class="text-muted">Kendaraan dalam daftar tunggu</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Antrean Aktif Milik User --}}
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Antrean Aktif Saya</h5>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>No. Antrean</th>
                        <th>Tanggal Kirim</th>
                        <th>Metode / Lokasi</th>
                        <th>Sopir & Kendaraan</th>
                        <th>Perkiraan Berat</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($antreanSaya as $item)
                    <tr>
                        <td class="fw-bold text-success fs-5">{{ $item->nomor_antrean }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pengiriman)->format('d M Y') }}</td>
                        <td>
                            @if($item->lokasi_jemput)
                                <span class="badge bg-info text-dark">Minta Jemput</span><br>
                                <small>{{ $item->lokasi_jemput }}</small>
                            @else
                                Antar Mandiri ke Pabrik
                            @endif
                        </td>
                        <td>
                            @if($item->sopir)
                                {{ $item->sopir->nama_sopir }} ({{ $item->sopir->no_polisi }})
                            @else
                                <span class="text-muted fst-italic">Menunggu penugasan admin</span>
                            @endif
                        </td>
                        <td>{{ number_format($item->perkiraan_berat) }} Kg</td>
                        <td>
                            @if($item->status == 'menunggu')
                                <span class="badge bg-secondary">Menunggu</span>
                            @elseif($item->status == 'dipanggil')
                                <span class="badge bg-warning text-dark">Dipanggil Masuk!</span>
                            @elseif($item->status == 'diproses')
                                <span class="badge bg-primary">Sedang Ditimbang/Bongkar</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-3">Anda belum memiliki antrean aktif.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
