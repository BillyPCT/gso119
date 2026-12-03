@extends('layouts.app')

@section('title', 'Produk | GoGreen')

@section('content')
<style>
    .shop-head { text-align: center; margin-bottom: 32px; }
    .shop-head h1 { color: var(--green-dark); font-size: clamp(28px, 4vw, 40px); margin: 6px 0 8px; }
    .shop-head p { color: var(--muted); font-size: 14px; }

    .filter-bar {
        display: grid;
        grid-template-columns: 1fr auto auto auto;
        gap: 12px;
        align-items: center;
        padding: 16px;
        margin-bottom: 18px;
        background: #fff;
        border: 1px solid #e5eee6;
        border-radius: 18px;
        box-shadow: 0 6px 20px rgba(20,83,45,.05);
    }
    .filter-bar input[type="text"],
    .filter-bar select {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #d1d5db;
        border-radius: 11px;
        font: inherit;
        font-size: 13px;
        background: #fff;
        outline: none;
    }
    .filter-bar input[type="text"]:focus,
    .filter-bar select:focus {
        border-color: var(--green-main);
        box-shadow: 0 0 0 4px rgba(34,197,94,.12);
    }
    .check-stock { display: flex; align-items: center; gap: 8px; font-size: 12px; color: #475569; white-space: nowrap; }
    .check-stock input { accent-color: var(--green); }

    .chips { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 22px; }
    .chip {
        padding: 8px 15px; border-radius: 30px; font-size: 12px; font-weight: 600;
        color: #475569; background: #fff; border: 1px solid #e5eee6; transition: .2s;
    }
    .chip:hover { border-color: var(--green-main); color: var(--green); }
    .chip.active { color: #fff; background: var(--green); border-color: var(--green); }

    .result-info { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap;
        margin-bottom: 18px; color: var(--muted); font-size: 13px; }
    .result-info a { color: var(--green); font-weight: 700; }

    .shop-card { position: relative; display: flex; flex-direction: column; }
    .shop-card .product-image { overflow: hidden; }
    .shop-card .product-image img { width: 100%; height: 100%; object-fit: cover; }
    .shop-card .product-body { display: flex; flex-direction: column; flex: 1; }
    .shop-card .cat { color: var(--muted); font-size: 12px; margin-bottom: 4px; }
    .shop-card .desc { flex: 1; }
    .shop-card .price-row { display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 14px; }
    .shop-card .price { color: var(--green-dark); font-weight: 800; font-size: 17px; }
    .stock-tag { font-size: 11px; font-weight: 600; padding: 4px 10px; border-radius: 20px; background: var(--green-light); color: var(--green); }
    .stock-tag.out { background: #fee2e2; color: #b91c1c; }
    .shop-card.is-out .product-image { filter: grayscale(.7); opacity: .7; }

    .shop-empty { text-align: center; background: #fff; border: 1px dashed #b7dcc3; border-radius: 22px; padding: 60px 20px; }
    .shop-empty .big { font-size: 56px; }
    .shop-empty h3 { margin: 12px 0 6px; color: var(--green-dark); }
    .shop-empty p { margin: 0 0 20px; color: var(--muted); font-size: 13px; }

    .shop-pager { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-top: 32px; }
    .shop-pager span { color: var(--muted); font-size: 13px; }
    .shop-pager .off { opacity: .4; pointer-events: none; }

    @media (max-width: 850px) {
        .filter-bar { grid-template-columns: 1fr 1fr; }
        .filter-bar .search-col { grid-column: 1 / -1; }
    }
    @media (max-width: 520px) {
        .filter-bar { grid-template-columns: 1fr; }
    }
</style>

<section class="section">
    <div class="container">

        <div class="shop-head">
            <span class="eyebrow">Katalog GoGreen</span>
            <h1>Semua Produk</h1>
            <p>Temukan produk ramah lingkungan pilihanmu.</p>
        </div>

        {{-- Pencarian + filter --}}
        <form method="GET" action="{{ route('products.index') }}" class="filter-bar" id="filterForm">
            <div class="search-col">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari produk, kategori, atau deskripsi...">
            </div>

            <select name="category" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                @endforeach
            </select>

            <select name="sort" onchange="this.form.submit()">
                <option value="">Terbaru</option>
                <option value="termurah" @selected(request('sort') === 'termurah')>Harga Terendah</option>
                <option value="termahal" @selected(request('sort') === 'termahal')>Harga Tertinggi</option>
                <option value="nama" @selected(request('sort') === 'nama')>Nama A–Z</option>
            </select>

            <div style="display:flex;align-items:center;gap:12px;">
                <label class="check-stock">
                    <input type="checkbox" name="available" value="1" {{ request('available') ? 'checked' : '' }}
                           onchange="this.form.submit()">
                    Stok tersedia
                </label>
                <button type="submit" class="btn btn-primary" style="padding:11px 18px;">Cari</button>
            </div>
        </form>

        {{-- Chip kategori cepat --}}
        @if ($categories->count())
            <div class="chips">
                <a href="{{ route('products.index', request()->except('category', 'page')) }}"
                   class="chip {{ ! request('category') ? 'active' : '' }}">Semua</a>
                @foreach ($categories as $cat)
                    <a href="{{ route('products.index', array_merge(request()->except('page'), ['category' => $cat])) }}"
                       class="chip {{ request('category') === $cat ? 'active' : '' }}">{{ $cat }}</a>
                @endforeach
            </div>
        @endif

        <div class="result-info">
            <span>
                Menampilkan <strong>{{ $products->count() }}</strong> dari <strong>{{ $products->total() }}</strong> produk
                @if (request('q')) untuk "<strong>{{ request('q') }}</strong>" @endif
            </span>

            @if (request()->hasAny(['q', 'category', 'sort', 'available']))
                <a href="{{ route('products.index') }}">✕ Reset filter</a>
            @endif
        </div>

        @if ($products->count())
            <div class="products">
                @foreach ($products as $item)
                    <article class="product-card shop-card {{ $item->stock <= 0 ? 'is-out' : '' }}">
                        <a href="{{ route('products.show', $item) }}" class="product-image">
                            @if ($item->image_url)
                                <img src="{{ $item->image_url }}" alt="{{ $item->name }}" loading="lazy">
                            @else
                                🌱
                            @endif
                        </a>

                        <div class="product-body">
                            @if ($item->category)
                                <div class="cat">{{ $item->category }}</div>
                            @endif

                            <h3>{{ $item->name }}</h3>
                            <p class="desc">{{ \Illuminate\Support\Str::limit($item->description ?: 'Belum ada deskripsi.', 85) }}</p>

                            <div class="price-row">
                                <span class="price">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                @if ($item->stock > 0)
                                    <span class="stock-tag">Stok {{ $item->stock }}</span>
                                @else
                                    <span class="stock-tag out">Habis</span>
                                @endif
                            </div>

                            <a href="{{ route('products.show', $item) }}" class="text-link">Lihat Detail →</a>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($products->hasPages())
                <div class="shop-pager">
                    <a href="{{ $products->previousPageUrl() }}" class="btn btn-outline {{ $products->onFirstPage() ? 'off' : '' }}">← Sebelumnya</a>
                    <span>Halaman {{ $products->currentPage() }} dari {{ $products->lastPage() }}</span>
                    <a href="{{ $products->nextPageUrl() }}" class="btn btn-outline {{ $products->hasMorePages() ? '' : 'off' }}">Berikutnya →</a>
                </div>
            @endif
        @else
            <div class="shop-empty">
                <div class="big">🔍</div>
                <h3>Produk tidak ditemukan</h3>
                <p>Coba kata kunci lain atau hapus filter yang sedang aktif.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary">Lihat Semua Produk</a>
            </div>
        @endif

    </div>
</section>
@endsection

@section('footer')
<footer class="site-footer">
    <p>🌿 GoGreen &copy; {{ date('Y') }}. Small Actions, Big Impact.</p>
</footer>
@endsection