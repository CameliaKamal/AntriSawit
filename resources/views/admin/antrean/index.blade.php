@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Kelola Antrean & Pengajuan Jemput TBS</h3>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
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
                            <td class="fw-bold text-primary fs-5">{{ $item->nomor_antrean }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_pengiriman)->format('d M Y') }}</td>
                            <td>{{ $item->user->name ?? '-' }}</td>
                            <td>
                                @if($item->lokasi_jemput)
                                    <span class="badge bg-info text-dark">Minta Jemput</span><br>
                                    <small>{{ $item->lokasi_jemput }}</small>
                                @else
                                    <span class="text-muted">Antar Mandiri</span>
                                @endif
                            </td>
                            <td>{{ number_format($item->perkiraan_berat) }} Kg</td>
                            
                            {{-- Kolom Penugasan Sopir --}}
                            <td>
                                @if($item->sopir)
                                    <strong>{{ $item->sopir->nama_sopir }}</strong><br>
                                    <small class="text-muted">{{ $item->sopir->no_polisi }} ({{ $item->sopir->jenis_kendaraan }})</small>
                                @else
                                    <form action="{{ route('admin.antrean.assignSopir', $item->id) }}" method="POST" class="d-flex gap-1">
                                        @csrf
                                        @method('PUT')
                                        <select name="sopir_id" class="form-select form-select-sm" required>
                                            <option value="">-- Pilih Sopir --</option>
                                            @foreach($sopirs as $sopir)
                                                <option value="{{ $sopir->id }}">{{ $sopir->nama_sopir }} ({{ $sopir->no_polisi }})</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary">Tugas</button>
                                    </form>
                                @endif
                            </td>

                            {{-- Badge Status --}}
                            <td>
                                @if($item->status == 'menunggu')
                                    <span class="badge bg-secondary">Menunggu</span>
                                @elseif($item->status == 'dipanggil')
                                    <span class="badge bg-warning text-dark">Dipanggil</span>
                                @elseif($item->status == 'diproses')
                                    <span class="badge bg-primary">Diproses / Timbang</span>
                                @endif
                            </td>

                            {{-- Tombol Update Status --}}
                            <td>
                                <form action="{{ route('admin.antrean.updateStatus', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    @if($item->status == 'menunggu')
                                        <input type="hidden" name="status" value="dipanggil">
                                        <button type="submit" class="btn btn-sm btn-warning">Panggil Antrean</button>
                                    @elseif($item->status == 'dipanggil')
                                        <input type="hidden" name="status" value="diproses">
                                        <button type="submit" class="btn btn-sm btn-primary">Proses Bongkar</button>
                                    @elseif($item->status == 'diproses')
                                        <input type="hidden" name="status" value="selesai">
                                        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Selesaikan antrean ini?')">Selesai</button>
                                    @endif
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada antrean pengiriman TBS saat ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
