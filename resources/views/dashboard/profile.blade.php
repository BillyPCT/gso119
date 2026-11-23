
@extends('dashboard.layout')

@section('title', 'Profil Saya | GoGreen')
@section('heading', 'Profil Saya')

@section('content')

<div class="page-title">
    <h2>Pengaturan Profil</h2>
    <p>Perbarui informasi akun GoGreen kamu.</p>
</div>

<section class="panel form-panel">

    <div class="panel-heading">
        <div>
            <h3>Informasi Akun</h3>
            <p>Informasi ini disimpan pada database akunmu.</p>
        </div>

        <div class="stat-icon">👤</div>
    </div>

    <form action="{{ route('dashboard.profile.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="name">Nama Lengkap</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', auth()->user()->name) }}"
                minlength="3"
                maxlength="100"
                required>
        </div>

        <div class="field">
            <label for="email">Alamat Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', auth()->user()->email) }}"
                required>
        </div>

        <button type="submit" class="save-btn">
            Simpan Perubahan →
        </button>
    </form>

</section>

@endsection
