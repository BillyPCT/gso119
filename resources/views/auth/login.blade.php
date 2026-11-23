
@extends('layouts.app')

@section('title', 'Masuk | GoGreen')

@section('content')

<section class="auth-page">
    <div class="auth-card">

        <div class="auth-info">
            <a href="{{ route('home') }}" class="brand">
                🌿 Go<span>Green</span>
            </a>

            <h1>
                Welcome Back!<br>
                Let's Make Earth <span>Greener.</span>
            </h1>

            <p>
                Masuk kembali ke akun GoGreen dan lanjutkan
                perjalananmu dalam menciptakan lingkungan
                yang lebih bersih dan sehat.
            </p>

            <div class="auth-features">
                <div class="auth-feature">
                    <div class="feature-icon">🌳</div>
                    <span>Save Nature</span>
                </div>

                <div class="auth-feature">
                    <div class="feature-icon">♻️</div>
                    <span>Reduce Waste</span>
                </div>

                <div class="auth-feature">
                    <div class="feature-icon">🌍</div>
                    <span>Protect Earth</span>
                </div>
            </div>
        </div>

        <div class="auth-form">

            <div class="auth-header">
                <div class="auth-icon">🌱</div>
                <h2>Selamat Datang!</h2>
                <p>Silakan masuk untuk melanjutkan perjalanan hijau.</p>
            </div>

            <div id="formMessage" class="form-message"
                 role="status" aria-live="polite"></div>

           
<form action="{{ route('login.process') }}" method="POST">
    @csrf

    @if (session('success'))
        <div class="form-message show">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="form-message show error">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="form-group">
        <label for="email">Alamat Email</label>
        <div class="input-wrap">
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="nama@email.com"
                autocomplete="email"
                required>
        </div>
    </div>

    <div class="form-group">
        <label for="password">Password</label>

        <div class="input-wrap">
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Masukkan password"
                autocomplete="current-password"
                required>

            <button
                type="button"
                class="password-toggle"
                onclick="togglePassword('password', this)">
                Lihat
            </button>
        </div>
    </div>

    <div class="form-options">
        <label>
            <input type="checkbox" name="remember" value="1">
            Ingat saya
        </label>
    </div>

    <button type="submit" class="btn btn-primary auth-submit">
        Masuk Sekarang →
    </button>
</form>


            <div class="auth-switch">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar sekarang</a>
            </div>

            <div class="auth-bottom">
                🌿 Small actions. Big impact.
            </div>

        </div>
    </div>
</section>

@endsection

@section('footer')
<footer class="site-footer">
    <p>🌿 GoGreen &copy; {{ date('Y') }}. Together We Protect Earth.</p>
</footer>
@endsection
