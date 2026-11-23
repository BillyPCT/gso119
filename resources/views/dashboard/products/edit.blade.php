@extends('dashboard.layout')

@section('title', 'Edit Produk - GoGreen')
@section('heading', 'Edit Produk')

@section('content')
    <div class="page-title">
        <h2>Edit Produk</h2>
        <p>Perbarui data produk "{{ $product->name }}".</p>
    </div>

    <div class="panel form-panel">
        <form action="{{ route('dashboard.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('dashboard.products._form')

            <div class="form-actions">
                <button type="submit" class="save-btn">Perbarui Produk</button>
                <a href="{{ route('dashboard.products.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
@endsection