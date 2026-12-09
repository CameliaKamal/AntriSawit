@extends('layouts.app')

@section('content')
<div class="container pb-5" style="margin-top: -45px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="badge bg-warning text-dark fw-bold mb-1">PANEL ADMIN PABRIK</span>
            <h3 class="fw-bold mb-0">Kelola Data Penimbangan TBS</h3>
            <p class="text-muted small mb-0">Catat berat bersih Tandan Buah Segar (TBS) hasil penimbangan aktual di pabrik.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm p-4">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No. Antrian</th>
                        <th>Pemasok</th>
                        <th>Sopir & No. Polisi</th>
                        <th>Perkiraan Berat Awal</th>
                        <th>Berat Bersih Pabrik (Kg)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penimbangans as $item)
                    <tr>
                        <form action="{{ route('admin.penimbangan.store', $item->id) }}" method="POST">
                            @csrf
                            <td>
                                <span class="badge bg-dark fs-6">{{ $item->nomor_antrian }}</span><br>
                                <small class="text-muted">{{ $item->tanggal_pengiriman }}</small>
                            </td>
                            <td>{{ $item->user->name ?? '-' }}</td>
                            <td>
                                <strong>{{ $item->nama_sopir ?? '-' }}</strong><br>
                                <small class="text-muted">{{ $item->no_polisi ?? '-' }} ({{ $item->jenis_kendaraan ?? '-' }})</small>
                            </td>
                            <td>
                                <span class="badge bg-secondary fs-6">{{ number_format($item->perkiraan_berat, 0, ',', '.') }} Kg</span>
                            </td>
                            <td>
                                <input type="number" name="berat_bersih" class="form-control form-control-sm" value="{{ $item->perkiraan_berat }}" placeholder="Masukkan berat bersih (Kg)" min="1" required>
                            </td>
                            <td>
                                <button type="submit" class="btn btn-sm btn-success fw-bold">Simpan & Selesai</button>
                            </td>
                        </form>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Tidak ada kendaraan yang sedang dalam proses penimbangan saat ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
