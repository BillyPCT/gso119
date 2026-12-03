@extends('layouts.app')

@section('title', 'Riwayat Transaksi | GoGreen')

@section('content')
<style>
    .trx { --g900:#14532d; --g700:#15803d; --g500:#22c55e; --g100:#dcfce7; --g50:#f0fdf4; --ink:#1f2937; --muted:#6b7280; }
    .trx-head { margin-bottom: 28px; }
    .trx-head h1 { margin: 8px 0 4px; color: var(--g900); }
    .trx-head p { margin: 0; color: var(--muted); }

    .trx-stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:16px; margin-bottom:32px; }
    .trx-stat { background:#fff; border:1px solid #e5efe8; border-radius:16px; padding:18px 20px; box-shadow:0 4px 14px rgba(20,83,45,.05); }
    .trx-stat small { display:block; color:var(--muted); font-size:13px; margin-bottom:6px; }
    .trx-stat strong { font-size:24px; color:var(--g900); }

    .trx-list { display:flex; flex-direction:column; gap:14px; }
    .trx-card { display:grid; grid-template-columns:56px 1fr auto; gap:16px; align-items:center;
        background:#fff; border:1px solid #e5efe8; border-radius:18px; padding:18px 20px;
        box-shadow:0 4px 14px rgba(20,83,45,.05); transition:transform .15s, box-shadow .15s; }
    .trx-card:hover { transform:translateY(-2px); box-shadow:0 10px 24px rgba(20,83,45,.10); }
    .trx-icon { width:56px; height:56px; border-radius:14px; background:linear-gradient(135deg,var(--g100),var(--g50));
        display:flex; align-items:center; justify-content:center; font-size:26px; }
    .trx-info h3 { margin:0 0 4px; font-size:17px; color:var(--ink); }
    .trx-meta { display:flex; flex-wrap:wrap; gap:6px 14px; color:var(--muted); font-size:13px; }
    .trx-code { font-family:ui-monospace,Menlo,Consolas,monospace; }
    .trx-side { text-align:right; display:flex; flex-direction:column; align-items:flex-end; gap:8px; }
    .trx-total { font-size:18px; font-weight:700; color:var(--g900); }

    .badge { display:inline-flex; align-items:center; gap:6px; padding:5px 12px; border-radius:999px; font-size:12px; font-weight:600; }
    .badge::before { content:""; width:7px; height:7px; border-radius:50%; background:currentColor; }
    .badge-paid    { background:#dcfce7; color:#166534; }
    .badge-pending { background:#fef3c7; color:#92400e; }
    .badge-failed  { background:#fee2e2; color:#991b1b; }
    .badge-expired { background:#e5e7eb; color:#374151; }

    .trx-actions { display:flex; gap:8px; }
    .trx-btn { padding:8px 16px; border-radius:10px; font-size:13px; font-weight:600; text-decoration:none; border:1px solid #cfe5d6; color:var(--g900); background:#fff; }
    .trx-btn:hover { background:var(--g50); }
    .trx-btn-primary { background:linear-gradient(135deg,#15803d,#22c55e); color:#fff; border-color:transparent; }
    .trx-btn-primary:hover { background:linear-gradient(135deg,#166534,#16a34a); }

    .trx-empty { text-align:center; background:#fff; border:1px dashed #b7dcc3; border-radius:20px; padding:56px 20px; }
    .trx-empty .big { font-size:56px; }
    .trx-empty h3 { margin:12px 0 6px; color:var(--g900); }
    .trx-empty p { color:var(--muted); margin:0 0 20px; }

    .trx-pager { display:flex; justify-content:space-between; align-items:center; margin-top:24px; gap:12px; flex-wrap:wrap; }
    .trx-pager span { color:var(--muted); font-size:14px; }
    .trx-pager .off { opacity:.45; pointer-events:none; }

    @media (max-width:640px) {
        .trx-card { grid-template-columns:48px 1fr; }
        .trx-icon { width:48px; height:48px; }
        .trx-side { grid-column:1 / -1; flex-direction:row; justify-content:space-between; align-items:center; text-align:left; }
    }
</style>

<section class="section trx">
    <div class="container">

        <div class="trx-head">
            <span class="eyebrow">Akun Saya</span>
            <h1>Riwayat Transaksi</h1>
            <p>Pantau semua pesanan dan status pembayaranmu di sini.</p>
        </div>

        @if (session('success'))
            <p style="background:#dcfce7;color:#166534;padding:12px 16px;border-radius:12px;margin-bottom:16px;">{{ session('success') }}</p>
        @endif
        @if (session('error'))
            <p style="background:#fee2e2;color:#991b1b;padding:12px 16px;border-radius:12px;margin-bottom:16px;">{{ session('error') }}</p>
        @endif

        <div class="trx-stats">
            <div class="trx-stat"><small>Total Pesanan</small><strong>{{ $stats['total'] }}</strong></div>
            <div class="trx-stat"><small>Pesanan Lunas</small><strong>{{ $stats['paid'] }}</strong></div>
            <div class="trx-stat"><small>Menunggu Pembayaran</small><strong>{{ $stats['pending'] }}</strong></div>
            <div class="trx-stat"><small>Total Belanja</small><strong>Rp {{ number_format($stats['spent'], 0, ',', '.') }}</strong></div>
        </div>

        @if ($orders->count())
            <div class="trx-list">
                @foreach ($orders as $order)
                    <article class="trx-card">
                        <div class="trx-icon">🌱</div>

                        <div class="trx-info">
                            <h3>{{ $order->product_name }}</h3>
                            <div class="trx-meta">
                                <span class="trx-code">{{ $order->order_code }}</span>
                                <span>{{ $order->quantity }} × Rp {{ number_format($order->price, 0, ',', '.') }}</span>
                                <span>{{ $order->created_at->format('d M Y, H:i') }}</span>
                                @if ($order->payment_type)
                                    <span>{{ strtoupper(str_replace('_', ' ', $order->payment_type)) }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="trx-side">
                            <span class="trx-total">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                            <span class="badge badge-{{ $order->status }}">{{ $order->status_label }}</span>
                            <div class="trx-actions">
                                @if ($order->status === 'pending' && $order->snap_token)
                                    <a href="{{ route('orders.show', $order) }}" class="trx-btn trx-btn-primary">Bayar</a>
                                @endif
                                <a href="{{ route('orders.show', $order) }}" class="trx-btn">Detail</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($orders->hasPages())
                <div class="trx-pager">
                    <a href="{{ $orders->previousPageUrl() }}" class="trx-btn {{ $orders->onFirstPage() ? 'off' : '' }}">← Sebelumnya</a>
                    <span>Halaman {{ $orders->currentPage() }} dari {{ $orders->lastPage() }}</span>
                    <a href="{{ $orders->nextPageUrl() }}" class="trx-btn {{ $orders->hasMorePages() ? '' : 'off' }}">Berikutnya →</a>
                </div>
            @endif
        @else
            <div class="trx-empty">
                <div class="big">🛒</div>
                <h3>Belum ada transaksi</h3>
                <p>Yuk mulai belanja produk ramah lingkungan pilihan GoGreen.</p>
                <a href="{{ route('home') }}#produk" class="btn btn-primary">Lihat Produk →</a>
            </div>
        @endif

    </div>
</section>
@endsection