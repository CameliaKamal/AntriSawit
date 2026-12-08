@extends('layouts.auth.app')

@section('content')
<div class="login-card">
    <!-- Logo Lingkaran -->
    <div class="logo-wrapper" style="padding: 0; overflow: hidden;">
        <img src="{{ asset('assets/img/logo/logo-icon.png') }}" alt="Logo AntriSawit" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
    </div>

    <h2 class="login-title">Login ke akun Anda</h2>

    @if ($errors->any())
        <div class="alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('auth.login') }}" method="POST">
        @csrf

        <!-- Input Email -->
        <div class="input-line-group">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="#94a3b8" style="margin-right:10px; flex-shrink:0;">
                <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/>
            </svg>
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required autofocus>
        </div>

        <!-- Input Password -->
        <div class="input-line-group">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="#94a3b8" style="margin-right:10px; flex-shrink:0;">
                <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/>
            </svg>
            <input type="password" name="password" id="passwordInput" placeholder="Password" required>
            <svg onclick="togglePassword()" width="16" height="16" viewBox="0 0 24 24" fill="#94a3b8" style="cursor:pointer; flex-shrink:0;">
                <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
            </svg>
        </div>

        <!-- Biarkan tetap masuk & Lupa Password -->
        <div class="options-row">
            <label>
                <input type="checkbox" name="remember"> Biarkan tetap masuk
            </label>
            <a href="#">Lupa Password?</a>
        </div>

        <!-- Tombol Login & Register -->
        <button type="submit" class="btn-action btn-login">Login</button>
        <a href="/register" class="btn-action btn-register">Register</a>
    </form>

    <!-- Pemisah -->
    <div class="divider">
        <span>atau</span>
    </div>

    <!-- Tombol Sosial Media -->
    <a href="#" class="btn-social bg-fb">
        <span style="width:24px; font-weight:bold; font-size:15px;">f</span>
        <span class="sep">|</span>
        <span class="text">Login dengan Facebook</span>
    </a>
    <a href="#" class="btn-social bg-google">
        <span style="width:24px; font-weight:bold; font-size:15px;">G</span>
        <span class="sep">|</span>
        <span class="text">Login dengan Google</span>
    </a>
    <a href="#" class="btn-social bg-yahoo">
        <span style="width:24px; font-weight:bold; font-size:15px;">Y</span>
        <span class="sep">|</span>
                <span class="text">Login dengan Yahoo</span>
    </a>

    <div style="text-align: center; margin-top: 20px;">
        <a href="{{ url('/') }}" style="color: #555555; text-decoration: none; font-size: 14px; font-weight: 500;">
            &larr; Kembali ke Beranda
        </a>
    </div>
</div>

<script>
    function togglePassword() {
        const input = document.getElementById('passwordInput');
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>

@endsection
