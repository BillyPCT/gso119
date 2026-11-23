@extends('dashboard.layout')

@section('title', 'Produk - GoGreen')
@section('heading', 'Produk')

@section('content')
    <div class="page-title">
        <h2>Kelola Produk</h2>
        <p>Tambah, ubah, dan hapus produk ramah lingkungan Anda.</p>
    </div>

    <div class="panel">
        <div class="toolbar">
            <form method="GET" class="search-form">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / kategori...">
                <button type="submit" class="btn btn-light">Cari</button>
            </form>

            <a href="{{ route('dashboard.products.create') }}" class="btn">+ Tambah Produk</a>
        </div>

        @if ($products->count())
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>{{ $products->firstItem() + $loop->index }}</td>
                                <td>
                                    <div class="product-cell">
                                        <div class="product-thumb">
                                            @if ($product->image_url)
                                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                                            @else
                                                🌿
                                            @endif
                                        </div>
                                        <div>
                                            <strong>{{ $product->name }}</strong>
                                            <small>{{ \Illuminate\Support\Str::limit($product->description, 40) }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $product->category ?? '-' }}</td>
                                <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge {{ $product->stock <= 5 ? 'low' : '' }}">
                                        {{ $product->stock }}
                                    </span>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('dashboard.products.edit', $product) }}"
                                           class="btn btn-light btn-sm">Edit</a>

                                        <form action="{{ route('dashboard.products.destroy', $product) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($products->hasPages())
                <div class="pagination-simple">
                    <a href="{{ $products->previousPageUrl() ?? '#' }}"
                       class="btn btn-light btn-sm {{ $products->onFirstPage() ? 'disabled' : '' }}">← Sebelumnya</a>

                    <span>Halaman {{ $products->currentPage() }} dari {{ $products->lastPage() }}</span>

                    <a href="{{ $products->nextPageUrl() ?? '#' }}"
                       class="btn btn-light btn-sm {{ $products->hasMorePages() ? '' : 'disabled' }}">Berikutnya →</a>
                </div>
            @endif
        @else
            <div class="empty-state">
                <span class="emoji">🌱</span>
                Belum ada produk{{ request('q') ? ' yang cocok dengan pencarian.' : '.' }}
            </div>
        @endif
    </div>
@endsection