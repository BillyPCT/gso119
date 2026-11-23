@extends('dashboard.layout')

@section('title', 'Tambah Produk - GoGreen')
@section('heading', 'Tambah Produk')

@section('content')
    <div class="page-title">
        <h2>Tambah Produk Baru</h2>
        <p>Isi data produk dengan lengkap.</p>
    </div>

    <div class="panel form-panel">
        <form action="{{ route('dashboard.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @include('dashboard.products._form')

            <div class="form-actions">
                <button type="submit" class="save-btn">Simpan Produk</button>
                <a href="{{ route('dashboard.products.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
@endsection