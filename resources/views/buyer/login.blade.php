@extends('layouts.app')

@section('title', 'Masuk | GoGreen')

@section('content')
<style>
    .field-error { margin-top: 6px; color: #b91c1c; font-size: 11px; }
    .input-wrap input.is-invalid { border-color: #ef4444; box-shadow: 0 0 0 4px rgba(239,68,68,.10); }
    .auth-card .btn-primary:disabled { opacity: .7; cursor: wait; transform: none; }
</style>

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
                Masuk ke akun GoGreen untuk berbelanja produk ramah
                lingkungan dan memantau riwayat transaksimu.
            </p>

            <div class="auth-features">
                <div class="auth-feature">
                    <div class="feature-icon">🛒</div>
                    <span>Belanja Mudah</span>
                </div>

                <div class="auth-feature">
                    <div class="feature-icon">💳</div>
                    <span>Bayar Aman</span>
                </div>

                <div class="auth-feature">
                    <div class="feature-icon">🧾</div>
                    <span>Riwayat Transaksi</span>
                </div>
            </div>
        </div>

        <div class="auth-form">

            <div class="auth-header">
                <div class="auth-icon">🌱</div>
                <h2>Selamat Datang!</h2>
                <p>Silakan masuk untuk melanjutkan belanja hijaumu.</p>
            </div>

            @if (session('success'))
                <div class="form-message show" role="status">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="form-message show error" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('buyer.login.process') }}" id="loginForm" novalidate>
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <div class="input-wrap">
                        <input type="email" id="email" name="email"
                               value="{{ old('email') }}"
                               class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                               placeholder="nama@email.com"
                               autocomplete="email" required autofocus>
                    </div>
                    @error('email') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <input type="password" id="password" name="password"
                               class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                               placeholder="Masukkan password"
                               autocomplete="current-password" required>
                        <button type="button" class="password-toggle"
                                onclick="togglePassword('password', this)">Lihat</button>
                    </div>
                    @error('password') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-options">
                    <label>
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        Ingat saya
                    </label>
                </div>

                <button type="submit" class="btn btn-primary auth-submit" id="loginBtn">
                    Masuk →
                </button>
            </form>

            <div class="auth-switch">
                Belum punya akun?
                <a href="{{ route('buyer.register') }}">Daftar sekarang</a>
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

@push('scripts')
<script>
    // Cegah klik ganda saat form dikirim
    document.getElementById('loginForm').addEventListener('submit', function (e) {
        if (!this.checkValidity()) {
            e.preventDefault();
            this.reportValidity();
            return;
        }
        const btn = document.getElementById('loginBtn');
        btn.disabled = true;
        btn.textContent = 'Memproses...';
    });
</script>
@endpush