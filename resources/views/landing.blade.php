
@extends('layouts.app')

@section('title', 'GoGreen | Bersama Menjaga Bumi')

@section('content')

<section class="hero">
    <div class="container">
        <div class="hero-content">

            <span class="hero-label">
                🌱 Gerakan Kecil, Dampak Besar
            </span>

            <h1>
                Together We Make<br>
                The <span>Earth Greener.</span>
            </h1>

            <p>
                Selamat datang di GoGreen, tempat untuk memulai
                perubahan positif bagi bumi. Temukan produk ramah
                lingkungan, kurangi sampah, dan bangun kebiasaan
                hijau untuk masa depan yang lebih baik.
            </p>

            <div class="hero-buttons">
                <a href="{{ route('login') }}" class="btn btn-primary">
                    Mulai Sekarang →
                </a>

                <a href="#produk" class="btn btn-outline">
                    Jelajahi Produk ↓
                </a>
            </div>

            <div class="stats">
                <div class="stat">
                    <strong>🌳</strong>
                    <span>Peduli Alam</span>
                </div>

                <div class="stat">
                    <strong>♻️</strong>
                    <span>Kurangi Sampah</span>
                </div>

                <div class="stat">
                    <strong>🌍</strong>
                    <span>Jaga Bumi</span>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="section" id="produk">
    <div class="container">

        <div class="section-heading">
            <span class="eyebrow">Pilihan GoGreen</span>

            <h2>Mulai Hidup Lebih Ramah Lingkungan</h2>

            <p>
                Kenali berbagai pilihan produk dan kegiatan
                yang dapat membantu kita menjaga kelestarian bumi.
            </p>
        </div>

<div class="products">
    @forelse ($products as $product)
        <article class="product-card">
            <a href="{{ route('products.show', $product) }}" class="product-image" style="display:flex;align-items:center;justify-content:center;overflow:hidden;">
                @if ($product->image_url)
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                         style="width:100%;height:100%;object-fit:cover;">
                @else
                    🌱
                @endif
            </a>

            <div class="product-body">
                @if ($product->category)
                    <small>{{ $product->category }}</small>
                @endif

                <h3>{{ $product->name }}</h3>

                <p>{{ \Illuminate\Support\Str::limit($product->description, 80) }}</p>

                <p><strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong></p>

                <a href="{{ route('products.show', $product) }}" class="text-link">
                    Lihat Detail →
                </a>
            </div>
        </article>
    @empty
        <p style="text-align:center;grid-column:1/-1;">Belum ada produk tersedia.</p>
    @endforelse
</div>
    </div>
</section>

<section class="section" style="padding-top: 0;">
    <div class="container">
        <div class="cta">

            <h2>Jadilah Bagian dari Perubahan 🌍</h2>

            <p>
                Setiap tindakan kecil memiliki arti.
                Bergabunglah dengan GoGreen dan mulai perjalanan
                menuju lingkungan yang lebih bersih.
            </p>

            <a href="{{ route('register') }}" class="btn btn-primary">
                Gabung GoGreen →
            </a>

        </div>
    </div>
</section>

@endsection

@section('footer')
<footer class="site-footer">
    <p>🌿 GoGreen &copy; {{ date('Y') }}. Small Actions, Big Impact.</p>
</footer>
@endsection
