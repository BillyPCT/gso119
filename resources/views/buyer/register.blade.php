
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

           
<form method="POST" action="{{ route('buyer.register.process') }}">
    @csrf
    <h2>Daftar Pembeli</h2>
    <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap" required>
    @error('name') <p>{{ $message }}</p> @enderror
    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
    @error('email') <p>{{ $message }}</p> @enderror
    <input type="password" name="password" placeholder="Password" required>
    @error('password') <p>{{ $message }}</p> @enderror
    <input type="password" name="password_confirmation" placeholder="Ulangi password" required>
    <button type="submit">Daftar</button>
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
