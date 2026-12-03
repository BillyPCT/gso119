@extends('dashboard.layout')

@section('title', 'Tambah Pengguna | GoGreen')
@section('heading', 'Pengguna')

@section('content')
<div class="page-title">
    <h2>Tambah Pengguna</h2>
    <p>Buat akun admin atau pembeli baru.</p>
</div>

<div class="panel form-panel">
    <form method="POST" action="{{ route('dashboard.users.store') }}">
        @csrf
        @include('dashboard.users._form')

        <div class="form-actions">
            <button type="submit" class="save-btn">Simpan</button>
            <a href="{{ route('dashboard.users.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
</div>
@endsection