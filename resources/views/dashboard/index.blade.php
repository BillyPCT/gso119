
@extends('dashboard.layout')

@section('title', 'Dashboard | GoGreen')
@section('heading', 'Dashboard')

@section('content')

<div class="green-banner">
    <div style="position:relative;z-index:1;">
        <p style="margin:0 0 8px;">SELAMAT DATANG DI GOGREEN 🌿</p>

        <h2>
            Halo, {{ auth()->user()->name }}!
            Mari buat bumi lebih hijau.
        </h2>

        <p>
            Senang melihatmu kembali. Mulailah dari langkah kecil
            untuk membangun lingkungan yang bersih dan berkelanjutan.
        </p>
    </div>

    <div class="leaf">🌿</div>
</div>

<div class="page-title">
    <h2>Ringkasan Aktivitas</h2>
    <p>Selamat datang di pusat aktivitas GoGreen milikmu.</p>
</div>

<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-top">
            <span>Aktivitas Hijau</span>
            <div class="stat-icon">🌱</div>
        </div>
        <h3>0</h3>
        <p>Aktivitas yang tercatat</p>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span>Produk Ramah Lingkungan</span>
            <div class="stat-icon">♻️</div>
        </div>
        <h3>0</h3>
        <p>Produk yang dipilih</p>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span>Target Lingkungan</span>
            <div class="stat-icon">🎯</div>
        </div>
        <h3>0%</h3>
        <p>Belum ada target yang dicatat</p>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span>Status Akun</span>
            <div class="stat-icon">✅</div>
        </div>
        <h3 style="font-size:21px;">Aktif</h3>
        <p>Kamu berhasil masuk ke GoGreen</p>
    </div>

</div>

<div class="dashboard-grid">

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h3>Mulai Perjalanan Hijau 🌳</h3>
                <p>Langkah sederhana yang dapat kamu mulai hari ini.</p>
            </div>
        </div>

        <div class="activity">
            <div class="activity-icon">♻️</div>
            <div>
                <h4>Kurangi Sampah Plastik</h4>
                <p>
                    Gunakan botol minum dan tas belanja yang dapat
                    dipakai berulang kali.
                </p>
            </div>
        </div>

        <div class="activity">
            <div class="activity-icon">🌿</div>
            <div>
                <h4>Rawat Tanaman</h4>
                <p>
                    Mulailah menanam dan merawat tanaman di rumah
                    atau lingkungan sekitarmu.
                </p>
            </div>
        </div>

        <div class="activity">
            <div class="activity-icon">💧</div>
            <div>
                <h4>Hemat Air dan Energi</h4>
                <p>
                    Matikan lampu dan keran saat tidak digunakan.
                    Kebiasaan kecil dapat membawa perubahan.
                </p>
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h3>Akses Cepat</h3>
                <p>Kelola akun dan navigasi website.</p>
            </div>
        </div>

        <a href="{{ route('dashboard.profile') }}" class="quick-link">
            <span>👤 Edit Profil Saya</span>
            <span>→</span>
        </a>

        <a href="{{ route('home') }}#produk" class="quick-link">
            <span>🛍️ Jelajahi Produk</span>
            <span>→</span>
        </a>

        <a href="{{ route('home') }}" class="quick-link">
            <span>🌍 Halaman Utama</span>
            <span>→</span>
        </a>

        <div style="margin-top:22px;padding:18px;border-radius:14px;background:#f0fdf4;">
            <p style="font-weight:700;color:#166534;">
                🌱 Tips Hari Ini
            </p>
            <p style="margin-top:8px;color:#64748b;font-size:11px;line-height:1.9;">
                Bawa tas belanja sendiri untuk membantu mengurangi
                penggunaan kantong plastik sekali pakai.
            </p>
        </div>
    </section>

</div>

@endsection
