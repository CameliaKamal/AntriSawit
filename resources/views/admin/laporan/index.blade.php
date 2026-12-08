@extends('layouts.app')

@section('content')
<div class="container py-5" style="margin-top: 85px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="badge bg-warning text-dark fw-bold mb-1">PANEL ADMIN PABRIK</span>
            <h3 class="fw-bold mb-0">Laporan Rekap Pengiriman TBS</h3>
            <p class="text-muted small mb-0">Rekapitulasi jumlah armada masuk dan total berat bersih Tandan Buah Segar (TBS) berdasarkan periode tanggal.</p>
        </div>
    </div>

    <!-- Form Filter Periode Tanggal (Disembunyikan saat dicetak) -->
    <div class="card border-0 shadow-sm p-4 mb-4 no-print">
        <form method="GET" action="{{ route('admin.laporan.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-bold">Dari Tanggal</label>
                <input type="date" name="tgl_mulai" class="form-control" value="{{ $tglMulai }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold">Sampai Tanggal</label>
                <input type="date" name="tgl_selesai" class="form-control" value="{{ $tglSelesai }}" required>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary fw-semibold">
                    <i class="fa-solid fa-filter me-1"></i> Tampilkan Laporan
                </button>
                <button type="button" onclick="window.print()" class="btn btn-dark fw-semibold">
                    <i class="fa-solid fa-print me-1"></i> Cetak Laporan
                </button>
            </div>
        </form>
    </div>

    <!-- Kop Laporan Khusus Saat Dicetak -->
    <div class="d-none d-print-block text-center mb-4 border-bottom pb-3">
        <h4 class="fw-bold mb-1">LAPORAN PENERIMAAN & PENIMBANGAN TBS - ANTRISAWIT</h4>
        <p class="mb-0 small">Periode: {{ \Carbon\Carbon::parse($tglMulai)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($tglSelesai)->format('d M Y') }}</p>
    </div>

    <!-- Ringkasan Total Periode -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-3 border-start border-4 border-primary">
                <div class="text-muted small">Total Kendaraan Selesai (Periode Dipilih)</div>
                <h3 class="fw-bold mt-1 mb-0">{{ $totalKendaraan }} Unit Armada</h3>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-3 border-start border-4 border-success">
                <div class="text-muted small">Total Berat Bersih (Netto) TBS Diterima</div>
                <h3 class="fw-bold text-success mt-1 mb-0">{{ number_format($totalBeratBersih, 0, ',', '.') }} Kg</h3>
            </div>
        </div>
    </div>

    <!-- Tabel Detail Laporan -->
    <div class="card border-0 shadow-sm p-4">
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>No. Antrian</th>
                        <th>Pemasok</th>
                        <th>Sopir & No. Polisi</th>
                        <th>Bruto (Kg)</th>
                        <th>Tarra (Kg)</th>
                        <th>Berat Bersih (Kg)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporans as $index => $row)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $row->tanggal_pengiriman }}</td>
                        <td><span class="badge bg-dark">{{ $row->nomor_antrian }}</span></td>
                        <td>{{ $row->user->name ?? '-' }}</td>
                        <td>{{ $row->nama_sopir }} ({{ $row->no_polisi }})</td>
                        <td>{{ number_format($row->berat_bermuatan, 0, ',', '.') }}</td>
                        <td>{{ number_format($row->berat_kosong, 0, ',', '.') }}</td>
                        <td class="fw-bold text-success">{{ number_format($row->berat_bersih, 0, ',', '.') }} Kg</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            Tidak ada data pengiriman TBS yang selesai pada rentang tanggal ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if($laporans->count() > 0)
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="7" class="text-end">TOTAL KESELURUHAN BERAT BERSIH TBS:</td>
                        <td class="text-success">{{ number_format($totalBeratBersih, 0, ',', '.') }} Kg</td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>

<!-- CSS Khusus Print agar Navbar, Footer, dan Form Filter Tidak Ikut Tercetak -->
<style>
    @media print {
        header, nav, footer, .no-print {
            display: none !important;
        }
        .container {
            margin-top: 0 !important;
            padding-top: 0 !important;
            max-width: 100% !important;
        }
        .card {
            box-shadow: none !important;
            border: 1px solid #cbd5e1 !important;
        }
    }
</style>
@endsection
