@extends('layouts.app')

@section('content')
<div class="container pb-5" style="margin-top: -45px;">
    {{-- Header Seragam dengan Panel Admin --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="badge bg-warning text-dark fw-bold mb-1">PANEL PEMASOK TBS</span>
            <h3 class="fw-bold mb-0">Kelola Profil Akun</h3>
            <p class="text-muted small mb-0">Perbarui data diri pemasok, alamat email, atau kata sandi untuk login ke sistem.</p>
        </div>
    </div>

    {{-- Pesan Sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Pesan Error Validasi --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        {{-- Kartu Ringkasan Info Akun (Kiri) --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 text-center">
                <div class="mb-3">
                    <div class="rounded-circle bg-warning text-dark fw-bold d-inline-flex align-items-center justify-content-center" style="width: 75px; height: 75px; font-size: 28px;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                </div>
                <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                <p class="text-muted small mb-2">{{ $user->email }}</p>
                <div>
                    <span class="badge bg-primary text-uppercase">Pemasok (User)</span>
                </div>
                <hr class="my-3">
                <div class="text-start small text-muted">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Terdaftar Sejak:</span>
                        <strong class="text-dark">{{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Status Akun:</span>
                        <strong class="text-success">Aktif</strong>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Edit Profil (Kanan) --}}
        <div class="col-md-8">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-3">Edit Informasi Akun</h5>
                <form action="{{ route('user.profil.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nama Lengkap / Nama Agen Sawit</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Alamat Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>

                    <hr class="my-4">
                    <h6 class="fw-bold mb-1">Ubah Kata Sandi (Opsional)</h6>
                    <p class="text-muted small mb-3">Kosongkan kedua kolom di bawah ini jika Anda tidak ingin mengganti password.</p>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Password Baru</label>
                            <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Ulangi Password Baru</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Ketik ulang password baru">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('user.dashboard') }}" class="btn btn-light border">Kembali</a>
                        <button type="submit" class="btn btn-warning fw-bold px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
