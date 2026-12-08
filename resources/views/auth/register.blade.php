@extends('layouts.auth.app')

@section('content')
<div class="login-card">
    <!-- Logo Lingkaran -->
    <div class="logo-wrapper" style="padding: 0; overflow: hidden;">
        <img src="{{ asset('assets/img/logo/logo-icon.png') }}" alt="Logo AntriSawit" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
    </div>

    <h2 class="login-title">Daftar Akun Baru</h2>

    @if ($errors->any())
        <div class="alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('auth.register') }}" method="POST">
        @csrf

        <!-- Input Nama Lengkap -->
        <div class="input-line-group">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="#94a3b8" style="margin-right:10px; flex-shrink:0;">
                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
            </svg>
            <input type="text" name="name" placeholder="Nama Lengkap" value="{{ old('name') }}" required autofocus>
        </div>

        <!-- Input Email -->
        <div class="input-line-group">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="#94a3b8" style="margin-right:10px; flex-shrink:0;">
                <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/>
            </svg>
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
        </div>

        <!-- Input Password -->
        <div class="input-line-group">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="#94a3b8" style="margin-right:10px; flex-shrink:0;">
                <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/>
            </svg>
            <input type="password" name="password" id="passwordInput" placeholder="Password" required>
            <svg onclick="togglePassword('passwordInput')" width="16" height="16" viewBox="0 0 24 24" fill="#94a3b8" style="cursor:pointer; flex-shrink:0;">
                <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
            </svg>
        </div>

        <!-- Input Konfirmasi Password -->
        <div class="input-line-group">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="#94a3b8" style="margin-right:10px; flex-shrink:0;">
                <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/>
            </svg>
            <input type="password" name="password_confirmation" id="passwordConfirmInput" placeholder="Ulangi Password" required>
            <svg onclick="togglePassword('passwordConfirmInput')" width="16" height="16" viewBox="0 0 24 24" fill="#94a3b8" style="cursor:pointer; flex-shrink:0;">
                <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
            </svg>
        </div>

        <!-- Tombol Daftar & Kembali ke Login -->
        <button type="submit" class="btn-action btn-login" style="margin-top: 15px;">Daftar</button>
        <a href="{{ route('login') }}" class="btn-action btn-register">Sudah punya akun? Login</a>
    </form>
</div>

<script>
    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>
@endsection
