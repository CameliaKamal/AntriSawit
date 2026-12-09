@extends('layouts.app')

@section('content')
<div class="container pb-5" style="margin-top: -45px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="badge bg-warning text-dark fw-bold mb-1">PANEL ADMIN PABRIK</span>
            <h3 class="fw-bold mb-0">Kelola Antrean & Pengajuan Jemput TBS</h3>
            <p class="text-muted small mb-0">Memeriksa pendaftaran pengiriman, menugaskan sopir, dan memanggil antrean kendaraan.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm p-4">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No. Antrean</th>
                        <th>Tanggal</th>
                        <th>Pemasok</th>
                        <th>Lokasi Jemput</th>
                        <th>Perkiraan Berat</th>
                        <th>Sopir & Kendaraan</th>
                        <th>Status</th>
                        <th>Aksi Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($antreans as $item)
                    <tr>
                        <td><span class="badge bg-dark fs-6">{{ $item->nomor_antrian }}</span></td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pengiriman)->format('d M Y') }}</td>
                        <td>{{ $item->user->name ?? '-' }}</td>
                        <td>
                            @if($item->lokasi_jemput)
                                <span class="badge bg-info text-dark">Minta Jemput</span><br>
                                <small class="text-muted">{{ $item->lokasi_jemput }}</small>
                            @else
                                <span class="text-muted small">Antar Mandiri</span>
                            @endif
                        </td>
                        <td>{{ number_format($item->perkiraan_berat, 0, ',', '.') }} Kg</td>
                        <td>
                            <form action="{{ route('admin.antrean.assignSopir', $item->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <select name="sopir_id" class="form-select form-select-sm" onchange="this.form.submit()" required>
                                    <option value="">-- Pilih Sopir --</option>
                                    @foreach($sopirs as $sopir)
                                        <option value="{{ $sopir->id }}" {{ $item->nama_sopir == $sopir->nama_sopir ? 'selected' : '' }}>
                                            {{ $sopir->nama_sopir }} ({{ $sopir->no_polisi }})
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td>
                            @if($item->status == 'menunggu')
                                <span class="badge bg-secondary">Menunggu</span>
                            @elseif($item->status == 'dipanggil')
                                <span class="badge bg-warning text-dark">Dipanggil</span>
                            @elseif($item->status == 'diproses')
                                <span class="badge bg-primary">Diproses</span>
                            @endif
                        </td>
                        <td>
                            @if($item->status == 'menunggu')
                                <form action="{{ route('admin.antrean.updateStatus', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="dipanggil">
                                    <button type="submit" class="btn btn-sm btn-warning fw-bold">Panggil Antrean</button>
                                </form>
                            @elseif($item->status == 'dipanggil')
                                <form action="{{ route('admin.antrean.updateStatus', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="diproses">
                                    <button type="submit" class="btn btn-sm btn-primary">Proses Bongkar</button>
                                </form>
                            @elseif($item->status == 'diproses')
                                <a href="{{ route('admin.penimbangan.index') }}" class="btn btn-sm btn-success fw-bold">Input Timbangan</a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada antrean pengiriman TBS saat ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
