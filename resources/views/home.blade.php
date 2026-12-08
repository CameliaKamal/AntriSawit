@extends('layouts.app')

@section('content')
<!-- Hero / Banner Utama -->
<div class="bg-dark text-white" style="padding-top: 150px; padding-bottom: 110px; background: linear-gradient(rgba(15, 23, 42, 0.82), rgba(15, 23, 42, 0.85)), url('{{ asset('assets/img/service/top-service-1.jpg') }}') center/cover no-repeat;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark px-3 py-2 mb-3 fw-bold">
                    SISTEM ANTRIAN PENGIRIMAN TBS KE PABRIK
                </span>
                <h1 class="display-4 fw-bold mb-3">
                    Manajemen Antrean Truk Sawit Lebih Cepat & Teratur
                </h1>
                <p class="lead mb-4 text-light">
                    Pesan jadwal pengiriman, dapatkan nomor antrian otomatis, dan pantau posisi antrean bongkar muat Tandan Buah Segar (TBS) secara real-time untuk menjaga mutu buah dan mencegah TBS restan.
                </p>

                <!-- Tombol Aksi Dinamis Sesuai Status Login & Role -->
                <div class="d-flex flex-wrap gap-3">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-warning btn-lg fw-bold px-4">
                            <i class="fa-solid fa-right-to-bracket me-2"></i>Login Sekarang
                        </a>
                    @endguest

                    @auth
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-warning btn-lg fw-bold px-4">
                                <i class="fa-solid fa-gauge-high me-2"></i>Masuk ke Dashboard Admin
                            </a>
                        @else
                            <a href="{{ route('antrean.create') }}" class="btn btn-warning btn-lg fw-bold px-4">
                                <i class="fa-solid fa-plus me-2"></i>Daftarkan Pengiriman TBS
                            </a>
                            <a href="{{ route('antrean.index') }}" class="btn btn-outline-light btn-lg px-4">
                                Lihat Status Antrean
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Layanan & Alur Operasional Sesuai Proposal -->
<div class="py-5 bg-light">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h6 class="text-warning fw-bold text-uppercase">Alur Operasional Pabrik</h6>
            <h2 class="fw-bold">Tahapan Pengiriman TBS AntriSawit</h2>
            <p class="text-muted">Transparansi urutan bongkar muat yang adil dan terstruktur bagi seluruh pemasok dan armada truk.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-3">
                    <div class="card-body">
                        <div class="mb-3 text-warning fs-2">
                            <i class="fa-solid fa-ticket"></i>
                        </div>
                        <h5 class="card-title fw-bold">1. Booking & Nomor Antrian</h5>
                        <p class="card-text text-muted">
                            Pemasok mendaftarkan pengiriman beserta data sopir, nomor polisi kendaraan, dan perkiraan berat TBS untuk mendapatkan nomor antrian otomatis.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-3">
                    <div class="card-body">
                        <div class="mb-3 text-warning fs-2">
                            <i class="fa-solid fa-bullhorn"></i>
                        </div>
                        <h5 class="card-title fw-bold">2. Pemantauan & Pemanggilan</h5>
                        <p class="card-text text-muted">
                            Pantau antrean yang sedang dilayani secara real-time dengan status yang jelas mulai dari Menunggu, Dipanggil, Diproses, hingga Selesai.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-3">
                    <div class="card-body">
                        <div class="mb-3 text-warning fs-2">
                            <i class="fa-solid fa-scale-balanced"></i>
                        </div>
                        <h5 class="card-title fw-bold">3. Penimbangan & Rekap Data</h5>
                        <p class="card-text text-muted">
                            Pencatatan berat kendaraan bermuatan dan berat kosong di pabrik untuk menghitung berat bersih TBS secara akurat dalam riwayat pengiriman.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
