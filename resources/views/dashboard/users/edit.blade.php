@extends('dashboard.layout')

@section('title', 'Edit Pengguna | GoGreen')
@section('heading', 'Pengguna')

@section('content')
<div class="page-title">
    <h2>Edit Pengguna</h2>
    <p>Ubah data, role, atau reset password untuk {{ $user->name }}.</p>
</div>

<div class="panel form-panel">
    <form method="POST" action="{{ route('dashboard.users.update', $user) }}">
        @csrf
        @method('PUT')
        @include('dashboard.users._form')

        <div class="form-actions">
            <button type="submit" class="save-btn">Simpan Perubahan</button>
            <a href="{{ route('dashboard.users.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
</div>
@endsection