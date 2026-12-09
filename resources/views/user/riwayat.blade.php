@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="fw-bold mb-4">Riwayat Pengiriman TBS Saya</h3>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No. Antrean</th>
                        <th>Tanggal</th>
                        <th>Sopir</th>
                        <th>Perkiraan Berat</th>
                        <th>Status Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayats as $item)
                    <tr>
                        <td class="fw-bold">{{ $item->nomor_antrean }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pengiriman)->format('d M Y') }}</td>
                        <td>{{ $item->sopir->nama_sopir ?? '-' }}</td>
                        <td>{{ number_format($item->perkiraan_berat) }} Kg</td>
                        <td>
                            <span class="badge bg-{{ $item->status == 'selesai' ? 'success' : 'secondary' }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Belum ada riwayat pengiriman.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
