
@extends('layouts.app')

@section('title', 'Daftar | GoGreen')

@section('content')

<section class="auth-page">
    <div class="auth-card">

        <div class="auth-info">
            <a href="{{ route('home') }}" class="brand">
                🌿 Go<span>Green</span>
            </a>

            <h1>
                Start Your Journey To A
                <span>Greener Future.</span>
            </h1>

            <p>
                Jadilah bagian dari perubahan positif.
                Bersama GoGreen, kita menjaga bumi dan
                membangun masa depan yang lebih baik.
            </p>

            <div class="auth-features">
                <div class="auth-feature">
                    <div class="feature-icon">🌳</div>
                    <span>Protect Nature</span>
                </div>

                <div class="auth-feature">
                    <div class="feature-icon">♻️</div>
                    <span>Reduce Waste</span>
                </div>

                <div class="auth-feature">
                    <div class="feature-icon">🌍</div>
                    <span>Save Earth</span>
                </div>
            </div>
        </div>

        <div class="auth-form">

            <div class="auth-header">
                <div class="auth-icon">🌱</div>
                <h2>Buat Akun Baru</h2>
                <p>Bergabunglah dan mulai perjalanan hijau Anda.</p>
            </div>

            <div id="formMessage" class="form-message"
                 role="status" aria-live="polite"></div>

           
<form action="{{ route('register.process') }}" method="POST">
    @csrf

    @if ($errors->any())
        <div class="form-message show error">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="form-group">
        <label for="name">Nama Lengkap</label>
        <div class="input-wrap">
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Masukkan nama lengkap"
                minlength="3"
                autocomplete="name"
                required>
        </div>
    </div>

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
                minlength="8"
                placeholder="Minimal 8 karakter"
                autocomplete="new-password"
                required>

            <button
                type="button"
                class="password-toggle"
                onclick="togglePassword('password', this)">
                Lihat
            </button>
        </div>
    </div>

    <div class="form-group">
        <label for="password_confirmation">
            Konfirmasi Password
        </label>

        <div class="input-wrap">
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                minlength="8"
                placeholder="Ulangi password"
                autocomplete="new-password"
                required>

            <button
                type="button"
                class="password-toggle"
                onclick="togglePassword('password_confirmation', this)">
                Lihat
            </button>
        </div>
    </div>

    <div class="terms">
        <input type="checkbox" id="agree" required>
        <label for="agree">
            Saya menyetujui ketentuan penggunaan dan kebijakan privasi GoGreen.
        </label>
    </div>

    <button type="submit" class="btn btn-primary auth-submit">
        Buat Akun →
    </button>
</form>

            <div class="auth-switch">
                Sudah punya akun?
                <a href="{{ route('login') }}">Masuk sekarang</a>
            </div>

            <div class="auth-bottom">
                🌿 Together we make the world greener.
            </div>

        </div>
    </div>
</section>

@endsection

@section('footer')
<footer class="site-footer">
    <p>🌿 GoGreen &copy; {{ date('Y') }}. Small Actions, Big Impact.</p>
</footer>
@endsection
