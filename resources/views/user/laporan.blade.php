@extends('layouts.app')

@section('content')
<div class="container pb-5" style="margin-top: -45px;">
    <div class="mb-4">
        <span class="badge bg-warning text-dark fw-bold mb-1">PANEL PEMASOK TBS</span>
        <h3 class="fw-bold mb-0">Kirim Laporan / Kendala ke Admin</h3>
        <p class="text-muted small mb-0">Sampaikan kendala penjemputan, keterlambatan antrean, atau pertanyaan langsung kepada petugas pabrik.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        {{-- Form Kirim Laporan (Kiri) --}}
        <div class="col-md-5">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-3">Formulir Laporan Baru</h5>
                <form action="{{ route('user.laporan.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Judul / Topik Laporan</label>
                        <input type="text" name="subjek" class="form-control" placeholder="Contoh: Kendala Penjemputan / Revisi Berat" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Isi Detail Laporan</label>
                        <textarea name="isi_laporan" class="form-control" rows="4" placeholder="Jelaskan detail laporan atau kendala Anda..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-warning fw-bold w-100">Kirim Laporan ke Admin</button>
                </form>
            </div>
        </div>

        {{-- Daftar Laporan Terkirim & Balasan Admin (Kanan) --}}
        <div class="col-md-7">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-3">Riwayat Laporan Saya</h5>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Laporan & Balasan Admin</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($laporans as $item)
                            <tr>
                                <td class="small text-muted" style="width: 110px;">
                                    {{ $item->created_at->format('d M Y') }}<br>
                                    {{ $item->created_at->format('H:i') }}
                                </td>
                                <td>
                                    <strong>{{ $item->subjek }}</strong>
                                    <p class="small mb-2 text-dark">{{ $item->isi_laporan }}</p>
                                    @if($item->balasan_admin)
                                        <div class="p-2 bg-light border-start border-success border-3 rounded small">
                                            <strong class="text-success">Balasan Admin:</strong><br>
                                            {{ $item->balasan_admin }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if($item->status == 'dibalas')
                                        <span class="badge bg-success">Dibalas</span>
                                    @else
                                        <span class="badge bg-secondary">Menunggu</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">Belum ada laporan yang dikirim ke Admin.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
