@extends('layouts.app')

@section('content')
<div class="container pb-5" style="margin-top: -45px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="badge bg-danger text-white fw-bold mb-1">TEMPAT SAMPAH RIWAYAT</span>
            <h3 class="fw-bold mb-0">Data Riwayat Terhapus</h3>
            <p class="text-muted small mb-0">Pulihkan data kembali ke riwayat utama atau hapus secara permanen dari sistem.</p>
        </div>
        <a href="{{ route('admin.riwayat.index') }}" class="btn btn-secondary fw-bold">
            &larr; Kembali ke Riwayat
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
                        <th>Berat Bersih TBS</th>
                        <th>Dihapus Pada</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sampahs as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><span class="badge bg-secondary">{{ $item->nomor_antrian }}</span></td>
                        <td>{{ $item->tanggal_pengiriman }}</td>
                        <td>{{ $item->user->name ?? '-' }}</td>
                        <td>
                            <strong>{{ $item->nama_sopir ?? '-' }}</strong><br>
                            <small class="text-muted">{{ $item->no_polisi ?? '-' }}</small>
                        </td>
                        <td class="fw-bold text-success">{{ number_format($item->berat_bersih, 0, ',', '.') }} Kg</td>
                        <td class="small text-muted">{{ $item->deleted_at->format('d M Y H:i') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <form action="{{ route('admin.riwayat.restore', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-sm btn-success fw-bold">Pulihkan</button>
                                </form>
                                <form action="{{ route('admin.riwayat.forceDelete', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus permanen? Data tidak bisa dikembalikan!')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus Permanen</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            Tempat sampah riwayat kosong.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
