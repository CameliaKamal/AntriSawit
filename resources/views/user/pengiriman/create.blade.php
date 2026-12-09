@extends('layouts.app')

@section('content')
<div class="container py-5" style="margin-top: 85px;">
    <div class="mb-4">
        <span class="badge bg-warning text-dark fw-bold mb-1">PANEL PEMASOK TBS</span>
        <h3 class="fw-bold mb-0">Pengajuan Pengiriman / Penjemputan TBS</h3>
        <p class="text-muted small mb-0">Isi formulir di bawah ini untuk mendapatkan nomor antrian. Sopir dan armada akan ditentukan oleh Admin pabrik.</p>
    </div>

    <div class="card border-0 shadow-sm p-4">
        <form action="{{ route('user.pengiriman.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Tanggal Pengiriman</label>
                    <input type="date" name="tanggal_pengiriman" class="form-control" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Perkiraan Berat TBS (Kg)</label>
                    <input type="number" name="perkiraan_berat" class="form-control" placeholder="Contoh: 5000" min="100" required>
                </div>

                <div class="col-md-12">
                    <label class="form-label fw-bold">Alamat / Lokasi Kebun Penjemputan</label>
                    <textarea name="lokasi_jemput" class="form-control" rows="3" placeholder="Masukkan alamat lengkap atau patokan lokasi kebun sawit..." required></textarea>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('user.dashboard') }}" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-warning fw-bold px-4">Dapatkan Nomor Antrian</button>
            </div>
        </form>
    </div>
</div>
@endsection
