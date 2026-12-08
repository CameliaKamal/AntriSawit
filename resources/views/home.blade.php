<<<<<<< HEAD
@extends('layouts.app')

@section('content')
<!-- Hero / Banner Utama -->
<div class="bg-dark text-white" style="padding-top: 150px; padding-bottom: 110px; background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.8)), url('{{ asset('assets/img/service/top-service-1.jpg') }}') center/cover no-repeat;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark px-3 py-2 mb-3 fw-bold">SISTEM LOGISTIK & ANTREAN PABRIK SAWIT</span>
                <h1 class="display-4 fw-bold mb-3">Manajemen Antrean Truk Sawit Lebih Cepat & Teratur</h1>
                <p class="lead mb-4 text-light">
                    Pantau kedatangan armada truk pengangkut Tandan Buah Segar (TBS), pencatatan estimasi tonase muatan, hingga status penimbangan secara real-time.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('antrean.index') }}" class="btn btn-warning btn-lg fw-bold px-4">Lihat Daftar Antrean</a>
                    <a href="{{ route('antrean.create') }}" class="btn btn-outline-light btn-lg px-4">+ Daftarkan Truk Baru</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Layanan & Fitur Utama -->
<div class="py-5 bg-light">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h6 class="text-warning fw-bold text-uppercase">Alur Operasional</h6>
            <h2 class="fw-bold">Layanan Logistik AntriSawit</h2>
            <p class="text-muted">Kemudahan pengelolaan distribusi hasil panen sawit dari kebun menuju pabrik pengolahan.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-3">
                    <div class="card-body">
                        <div class="mb-3 text-warning fs-2">
                            <i class="fa-solid fa-truck-moving"></i>
                        </div>
                        <h5 class="card-title fw-bold">Registrasi Armada Truk</h5>
                        <p class="card-text text-muted">
                            Pencatatan nomor polisi kendaraan dan identitas sopir secara digital saat memasuki area pos keamanan pabrik.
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
                        <h5 class="card-title fw-bold">Monitoring Berat Muatan</h5>
                        <p class="card-text text-muted">
                            Pendataan estimasi dan hasil timbangan TBS dalam satuan kilogram (Kg) untuk akurasi laporan harian.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm p-3">
                    <div class="card-body">
                        <div class="mb-3 text-warning fs-2">
                            <i class="fa-solid fa-clipboard-check"></i>
                        </div>
                        <h5 class="card-title fw-bold">Status Bongkar Muat</h5>
                        <p class="card-text text-muted">
                            Pembaruan status antrean mulai dari Menunggu, Ditimbang, hingga Selesai bongkar muat secara transparan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
=======
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - AntriSawit</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { margin: 0; background: #f4f5f7; color: #222; }
        .page-title { text-align: center; padding: 18px 16px; font-size: 24px; font-weight: bold; background: #fff; border-bottom: 1px solid #e5e7eb; }
        .navbar { display: flex; align-items: center; justify-content: space-between; padding: 12px 28px; background: #fff; border-bottom: 1px solid #e5e7eb; flex-wrap: wrap; gap: 12px; }
        .brand { display: flex; align-items: center; gap: 10px; font-size: 22px; font-weight: bold; color: #1f2937; }
        .brand-icon { width: 34px; height: 34px; border-radius: 50%; background: #f59e0b; color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 16px; }
        .nav-links { display: flex; align-items: center; gap: 18px; font-size: 14px; flex-wrap: wrap; }
        .nav-links a { text-decoration: none; color: #374151; }
        .nav-links a.active { font-weight: bold; color: #111827; }
        .btn-logout { padding: 6px 14px; border: 1px solid #d1d5db; background: #fff; border-radius: 6px; cursor: pointer; font-size: 13px; }

        .container { max-width: 820px; margin: 28px auto; padding: 0 16px; }
        .card { background: #fff; border-radius: 8px; padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        .card h2 { margin: 0 0 10px; font-size: 22px; color: #111827; }
        .card p { margin: 0 0 18px; color: #4b5563; font-size: 14px; }
        .btn-primary {
            display: inline-block; padding: 11px 18px; border-radius: 6px;
            background: #eab308; color: #111827; text-decoration: none; font-weight: bold; font-size: 14px;
        }
        .btn-primary:hover { background: #ca8a04; }
    </style>
</head>
<body>

    <div class="page-title">Dashboard AntriSawit</div>

    <nav class="navbar">
        <div class="brand">
            <span class="brand-icon">🌴</span>
            <span>AntriSawit</span>
        </div>
        <div class="nav-links">
            <a href="{{ route('dashboard') }}" class="active">Dashboard</a>
            <a href="{{ route('pengiriman.create') }}">Daftar Pengiriman</a>
            <a href="#">Info Antrean</a>
            <a href="#">Riwayat</a>
            <a href="#">Kelola Profil</a>
            <button type="button" class="btn-logout">Logout</button>
        </div>
    </nav>

    <div class="container">
        <div class="card">
            <h2>Selamat Datang di AntriSawit</h2>
            <p>Gunakan menu <strong>Daftar Pengiriman</strong> untuk mendaftarkan pengiriman TBS dan mendapatkan nomor antrean.</p>
            <a href="{{ route('pengiriman.create') }}" class="btn-primary">+ Ke Daftar Pengiriman</a>
        </div>
    </div>

</body>
</html>
>>>>>>> 3463fd6 (Instalasi project, penerapan template logistik, dan CRUD antrean sawit)
