@extends('layouts.app')

@section('content')
<div class="container pb-5" style="margin-top: -45px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="badge bg-warning text-dark fw-bold mb-1">PANEL ADMIN PABRIK</span>
            <h3 class="fw-bold mb-0">Riwayat Pengiriman TBS Selesai</h3>
            <p class="text-muted small mb-0">Daftar seluruh transaksi pengiriman dan hasil penimbangan TBS yang telah selesai diproses.</p>
        </div>
        <a href="{{ route('admin.riwayat.trash') }}" class="btn btn-outline-danger fw-bold">
            Tempat Sampah ({{ $jumlahSampah }})
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm p-4">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>No. Antrian</th>
                        <th>Tanggal</th>
                        <th>Pemasok</th>
                        <th>Sopir & No. Polisi</th>
                        <th>Perkiraan Berat</th>
                        <th>Berat Bersih TBS</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayats as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><span class="badge bg-dark">{{ $item->nomor_antrian }}</span></td>
                        <td>{{ $item->tanggal_pengiriman }}</td>
                        <td>{{ $item->user->name ?? '-' }}</td>
                        <td>
                            <strong>{{ $item->nama_sopir ?? '-' }}</strong><br>
                            <small class="text-muted">{{ $item->no_polisi ?? '-' }} ({{ $item->jenis_kendaraan ?? '-' }})</small>
                        </td>
                        <td>{{ number_format($item->perkiraan_berat, 0, ',', '.') }} Kg</td>
                        <td class="fw-bold text-success">{{ number_format($item->berat_bersih, 0, ',', '.') }} Kg</td>
                        <td><span class="badge bg-success text-uppercase">{{ $item->status }}</span></td>
                        <td>
                            <form action="{{ route('admin.riwayat.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Pindahkan riwayat ini ke Tempat Sampah?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            Belum ada riwayat pengiriman TBS yang berstatus <strong>Selesai</strong>.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
