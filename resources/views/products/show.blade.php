@extends('layouts.app')

@section('title', $product->name . ' | GoGreen')

@section('content')
<section class="section">
    <div class="container">

        <a href="{{ route('home') }}#produk" class="text-link">← Kembali ke Produk</a>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:40px;margin-top:24px;align-items:start;">

            <div class="product-image"
                 style="display:flex;align-items:center;justify-content:center;overflow:hidden;min-height:320px;font-size:80px;border-radius:16px;">
                @if ($product->image_url)
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                         style="width:100%;height:100%;object-fit:cover;">
                @else
                    🌱
                @endif
            </div>

            <div>
                @if ($product->category)
                    <span class="eyebrow">{{ $product->category }}</span>
                @endif

                <h1 style="margin:8px 0;">{{ $product->name }}</h1>

                <h2 style="margin:0 0 16px;">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </h2>

                <p>
                    @if ($product->stock > 0)
                        Stok tersedia: <strong>{{ $product->stock }}</strong>
                    @else
                        <strong style="color:#c0392b;">Stok habis</strong>
                    @endif
                </p>

                <h3>Deskripsi</h3>
                <p>{!! nl2br(e($product->description ?: 'Belum ada deskripsi untuk produk ini.')) !!}</p>

                <div style="margin-top:24px;">
                    @if ($product->stock > 0)
                        <a href="{{ route('login') }}" class="btn btn-primary">Beli Sekarang →</a>
                    @else
                        <span class="btn btn-outline" style="opacity:.6;pointer-events:none;">Stok Habis</span>
                    @endif
                </div>
            </div>
        </div>

        @if ($related->count())
            <div class="section-heading" style="margin-top:60px;">
                <h2>Produk Lainnya</h2>
            </div>

            <div class="products">
                @foreach ($related as $item)
                    <article class="product-card">
                        <a href="{{ route('products.show', $item) }}" class="product-image"
                           style="display:flex;align-items:center;justify-content:center;overflow:hidden;">
                            @if ($item->image_url)
                                <img src="{{ $item->image_url }}" alt="{{ $item->name }}"
                                     style="width:100%;height:100%;object-fit:cover;">
                            @else
                                🌱
                            @endif
                        </a>
                        <div class="product-body">
                            <h3>{{ $item->name }}</h3>
                            <p><strong>Rp {{ number_format($item->price, 0, ',', '.') }}</strong></p>
                            <a href="{{ route('products.show', $item) }}" class="text-link">Lihat Detail →</a>
                        </div>
                    </article>
                @endforeach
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