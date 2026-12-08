@extends('layouts.app')
@section('title', 'Kelola Data Sopir')
@section('header_title', 'Kelola Data Sopir & Kendaraan')

@section('content')
<div class="row g-4">
    <!-- Form Tambah Sopir -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4">
            <h6 class="fw-bold mb-3">Tambah Data Sopir</h6>
            <form action="{{ route('admin.sopir.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Sopir</label>
                    <input type="text" name="nama_sopir" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">No. HP</label>
                    <input type="text" name="no_hp" class="form-control" placeholder="0812...">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nomor Polisi</label>
                    <input type="text" name="no_polisi" class="form-control" placeholder="BM 1234 XX" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Jenis Kendaraan</label>
                    <select name="jenis_kendaraan" class="form-select" required>
                        <option value="Cold Diesel">Cold Diesel</option>
                        <option value="Fuso">Fuso</option>
                        <option value="Tronton">Tronton</option>
                        <option value="Pick Up">Pick Up</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-warning text-white fw-bold w-100">Simpan Data Sopir</button>
            </form>
        </div>
    </div>

    <!-- Tabel Daftar Sopir -->
    <div class="col-md-8">
        <div class="card border-0 shadow-sm p-4">
            <h6 class="fw-bold mb-3">Daftar Sopir & Kendaraan</h6>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Sopir</th>
                            <th>No. HP</th>
                            <th>No. Polisi</th>
                            <th>Kendaraan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sopirs as $sopir)
                        <tr>
                            <td>{{ $sopir->nama_sopir }}</td>
                            <td>{{ $sopir->no_hp ?? '-' }}</td>
                            <td><span class="badge bg-secondary">{{ $sopir->no_polisi }}</span></td>
                            <td>{{ $sopir->jenis_kendaraan }}</td>
                            <td>
                                <form action="{{ route('admin.sopir.destroy', $sopir->id) }}" method="POST" onsubmit="return confirm('Hapus sopir ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted">Belum ada data sopir.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
