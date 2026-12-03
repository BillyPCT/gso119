@extends('layouts.app')

@section('title', 'Daftar | GoGreen')

@section('content')
<style>
    .field-error { margin-top: 6px; color: #b91c1c; font-size: 11px; }
    .field-hint { margin-top: 6px; color: var(--muted); font-size: 10px; }
    .input-wrap input.is-invalid { border-color: #ef4444; box-shadow: 0 0 0 4px rgba(239,68,68,.10); }
    .auth-card .btn-primary:disabled { opacity: .7; cursor: wait; transform: none; }
    .form-two { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    @media (max-width: 520px) { .form-two { grid-template-columns: 1fr; gap: 0; } }
</style>

<section class="auth-page">
    <div class="auth-card">

        <div class="auth-info">
            <a href="{{ route('home') }}" class="brand">
                🌿 Go<span>Green</span>
            </a>

            <h1>
                Join the Movement.<br>
                Shop for a <span>Greener Life.</span>
            </h1>

            <p>
                Buat akun GoGreen gratis dan mulai belanja produk
                ramah lingkungan. Setiap pembelianmu ikut mendukung
                gerakan peduli bumi.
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
                <div class="auth-icon">🌿</div>
                <h2>Buat Akun Baru</h2>
                <p>Daftar dalam hitungan detik, gratis.</p>
            </div>

            @if ($errors->any())
                <div class="form-message show error" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('buyer.register.process') }}" id="registerForm" novalidate>
                @csrf

                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <div class="input-wrap">
                        <input type="text" id="name" name="name"
                               value="{{ old('name') }}"
                               class="{{ $errors->has('name') ? 'is-invalid' : '' }}"
                               placeholder="Nama lengkap kamu"
                               autocomplete="name" minlength="3" required autofocus>
                    </div>
                    @error('name') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <div class="input-wrap">
                        <input type="email" id="email" name="email"
                               value="{{ old('email') }}"
                               class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                               placeholder="nama@email.com"
                               autocomplete="email" required>
                    </div>
                    @error('email') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-two">
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-wrap">
                            <input type="password" id="password" name="password"
                                   class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                                   placeholder="Minimal 8 karakter"
                                   autocomplete="new-password" minlength="8" required>
                            <button type="button" class="password-toggle"
                                    onclick="togglePassword('password', this)">Lihat</button>
                        </div>
                        @error('password') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Ulangi Password</label>
                        <div class="input-wrap">
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   placeholder="Ketik ulang password"
                                   autocomplete="new-password" required>
                            <button type="button" class="password-toggle"
                                    onclick="togglePassword('password_confirmation', this)">Lihat</button>
                        </div>
                    </div>
                </div>

                <div id="matchHint" class="field-hint" style="margin-top:-6px;margin-bottom:14px;"></div>

                <button type="submit" class="btn btn-primary auth-submit" id="registerBtn">
                    Daftar Sekarang →
                </button>
            </form>

            <div class="auth-switch">
                Sudah punya akun?
                <a href="{{ route('buyer.login') }}">Masuk di sini</a>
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
    const pass = document.getElementById('password');
    const confirmPass = document.getElementById('password_confirmation');
    const hint = document.getElementById('matchHint');

    // Info kecocokan password secara langsung
    function checkMatch() {
        if (!confirmPass.value) { hint.textContent = ''; return; }

        const ok = pass.value === confirmPass.value;
        hint.textContent = ok ? '✓ Password cocok' : 'Konfirmasi password belum sama';
        hint.style.color = ok ? '#166534' : '#b91c1c';
    }

    pass.addEventListener('input', checkMatch);
    confirmPass.addEventListener('input', checkMatch);

    // Cegah klik ganda saat form dikirim
    document.getElementById('registerForm').addEventListener('submit', function (e) {
        if (!this.checkValidity()) {
            e.preventDefault();
            this.reportValidity();
            return;
        }
        const btn = document.getElementById('registerBtn');
        btn.disabled = true;
        btn.textContent = 'Memproses...';
    });
</script>
@endpush