<<<<<<< HEAD
=======
<<<<<<< HEAD
>>>>>>> 6a97e5763fcb021da81a9dedc55ed3a89c234e6f
@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-dark text-white">
        <h4 class="mb-0">Tambah Antrean Truk Sawit</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('antrean.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nomor Plat Truk</label>
                <input type="text" name="nomor_plat" class="form-control" placeholder="Contoh: BM 1234 XY" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Sopir</label>
                <input type="text" name="nama_sopir" class="form-control" placeholder="Masukkan nama sopir" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Estimasi Berat Muatan (Kg)</label>
                <input type="number" name="berat_muatan" class="form-control" placeholder="Contoh: 5000" required>
            </div>
            <button type="submit" class="btn btn-success">Simpan Antrean</button>
            <a href="{{ route('antrean.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
<<<<<<< HEAD
=======
=======
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pengiriman - AntriSawit</title>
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

        .container { max-width: 460px; margin: 28px auto; padding: 0 16px; }
        .card { background: #fff; border-radius: 8px; padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        .card h2 { margin: 0 0 18px; font-size: 20px; color: #111827; }

        .alert-success { background: #fef9c3; border: 1px solid #facc15; color: #713f12; padding: 10px 12px; border-radius: 6px; margin-bottom: 14px; font-size: 14px; }
        .alert-error { background: #fee2e2; border: 1px solid #f87171; color: #991b1b; padding: 10px 12px; border-radius: 6px; margin-bottom: 14px; font-size: 13px; }

        .form-group { margin-bottom: 16px; }
        label { display: block; margin-bottom: 6px; font-size: 14px; color: #374151; }
        input[type="text"], input[type="number"], select {
            width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px;
        }
        .berat-row { display: flex; align-items: center; gap: 14px; }
        .berat-row input[type="number"] { width: 100px; }
        .berat-row input[type="range"] { flex: 1; accent-color: #6b7280; cursor: pointer; }

        .btn-submit {
            width: 100%; padding: 12px; border: none; border-radius: 6px;
            background: #eab308; color: #111827; font-size: 15px; font-weight: bold;
            cursor: pointer; margin-top: 6px;
        }
        .btn-submit:hover { background: #ca8a04; }

        .status-box {
            margin-top: 22px; background: #f9fafb; border: 1px solid #e5e7eb;
            border-radius: 8px; padding: 18px; text-align: center;
        }
        .stepper {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 12px; padding: 0 8px;
        }
        .step-dot {
            width: 24px; height: 24px; border-radius: 50%; background: #d1d5db;
            color: #fff; font-size: 12px; display: inline-flex; align-items: center; justify-content: center;
        }
        .step-dot.done { background: #f59e0b; }
        .step-line { flex: 1; height: 3px; background: #d1d5db; margin: 0 6px; }
        .status-text { margin: 0; font-size: 14px; color: #6b7280; }
        .antrean-badge { font-weight: bold; color: #111827; margin-top: 6px; font-size: 15px; }
    </style>
</head>
<body>

    <div class="page-title">Halaman 1: Daftar Pengiriman</div>

    <nav class="navbar">
        <div class="brand">
            <span class="brand-icon">🌴</span>
            <span>AntriSawit</span>
        </div>
        <div class="nav-links">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('pengiriman.create') }}" class="active">Daftar Pengiriman</a>
            <a href="#">Info Antrean</a>
            <a href="#">Riwayat</a>
            <a href="#">Kelola Profil</a>
            <button type="button" class="btn-logout">Logout</button>
        </div>
    </nav>

    <div class="container">
        <div class="card">
            <h2>Form Pendaftaran Pengiriman TBS</h2>

            @if (session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('pengiriman.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="nama_sopir">Nama Sopir</label>
                    <input type="text" id="nama_sopir" name="nama_sopir" value="{{ old('nama_sopir') }}" placeholder="Masukkan nama sopir" required>
                </div>

                <div class="form-group">
                    <label for="no_polisi">Nomor Polisi Kendaraan</label>
                    <input type="text" id="no_polisi" name="no_polisi" value="{{ old('no_polisi', 'BM 8421 QU') }}" placeholder="BM 8421 QU" required>
                </div>

                <div class="form-group">
                    <label for="jenis_kendaraan">Jenis Kendaraan</label>
                    <select id="jenis_kendaraan" name="jenis_kendaraan">
                        <option value="Colt Diesel" {{ old('jenis_kendaraan') == 'Colt Diesel' ? 'selected' : '' }}>Colt Diesel</option>
                        <option value="Fuso" {{ old('jenis_kendaraan') == 'Fuso' ? 'selected' : '' }}>Fuso</option>
                        <option value="Tronton" {{ old('jenis_kendaraan') == 'Tronton' ? 'selected' : '' }}>Tronton</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="perkiraan_berat">Perkiraan Berat TBS (Ton)</label>
                    <div class="berat-row">
                        <input type="number" id="perkiraan_berat" name="perkiraan_berat" step="0.5" min="0.5" max="100" value="{{ old('perkiraan_berat', '8.5') }}" required>
                        <input type="range" id="berat_slider" step="0.5" min="0.5" max="100" value="{{ old('perkiraan_berat', '8.5') }}">
                    </div>
                </div>

                <button type="submit" class="btn-submit">+ Kirim & Dapatkan Nomor Antrean</button>
            </form>

            <div class="status-box">
                <div class="stepper">
                    <span class="step-dot done">✓</span>
                    <span class="step-line"></span>
                    <span class="step-dot {{ ($pengirimanAktif ?? null) ? 'done' : '' }}"></span>
                    <span class="step-line"></span>
                    <span class="step-dot"></span>
                    <span class="step-line"></span>
                    <span class="step-dot"></span>
                </div>

                @if ($pengirimanAktif ?? null)
                    <div class="antrean-badge">Nomor Antrean: {{ $pengirimanAktif->nomor_antrean }}</div>
                    <p class="status-text">
                        Sopir: {{ $pengirimanAktif->nama_sopir }} ({{ $pengirimanAktif->no_polisi }}) — Status: {{ ucfirst($pengirimanAktif->status) }}
                    </p>
                @else
                    <p class="status-text">Status Pengiriman Anda akan muncul di sini</p>
                @endif
            </div>
        </div>
    </div>

    <script>
        const angkaInput = document.getElementById('perkiraan_berat');
        const sliderInput = document.getElementById('berat_slider');

        angkaInput.addEventListener('input', () => {
            sliderInput.value = angkaInput.value;
        });

        sliderInput.addEventListener('input', () => {
            angkaInput.value = sliderInput.value;
        });
    </script>
</body>
</html>
>>>>>>> 3463fd6 (Instalasi project, penerapan template logistik, dan CRUD antrean sawit)
>>>>>>> 6a97e5763fcb021da81a9dedc55ed3a89c234e6f
