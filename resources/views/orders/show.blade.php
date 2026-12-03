@extends('layouts.app')

@section('title', 'Pesanan ' . $order->order_code . ' | GoGreen')

@section('content')
<style>
    .ord { --g900:#14532d; --g700:#15803d; --g500:#22c55e; --g100:#dcfce7; --g50:#f0fdf4; --ink:#1f2937; --muted:#6b7280; }
    .ord-wrap { max-width:760px; margin:0 auto; }
    .ord-back { display:inline-block; margin-bottom:20px; }

    .ord-card { background:#fff; border:1px solid #e5efe8; border-radius:20px; box-shadow:0 8px 24px rgba(20,83,45,.07); overflow:hidden; }
    .ord-top { padding:24px 28px; background:linear-gradient(135deg,var(--g100),var(--g50)); display:flex; justify-content:space-between; align-items:flex-start; gap:16px; flex-wrap:wrap; }
    .ord-top small { color:var(--muted); display:block; margin-bottom:4px; }
    .ord-code { font-family:ui-monospace,Menlo,Consolas,monospace; font-size:18px; font-weight:700; color:var(--g900); word-break:break-all; }

    .badge { display:inline-flex; align-items:center; gap:6px; padding:6px 14px; border-radius:999px; font-size:13px; font-weight:600; }
    .badge::before { content:""; width:8px; height:8px; border-radius:50%; background:currentColor; }
    .badge-paid    { background:#dcfce7; color:#166534; }
    .badge-pending { background:#fef3c7; color:#92400e; }
    .badge-failed  { background:#fee2e2; color:#991b1b; }
    .badge-expired { background:#e5e7eb; color:#374151; }

    .ord-body { padding:24px 28px; }
    .ord-item { display:flex; gap:16px; align-items:center; padding-bottom:20px; border-bottom:1px dashed #d7e8dc; }
    .ord-icon { width:64px; height:64px; border-radius:16px; background:linear-gradient(135deg,var(--g100),var(--g50)); display:flex; align-items:center; justify-content:center; font-size:30px; flex-shrink:0; }
    .ord-item h3 { margin:0 0 4px; color:var(--ink); }
    .ord-item p { margin:0; color:var(--muted); font-size:14px; }

    .ord-rows { margin:20px 0; display:flex; flex-direction:column; gap:12px; }
    .ord-row { display:flex; justify-content:space-between; gap:16px; color:var(--muted); font-size:15px; }
    .ord-row span:last-child { color:var(--ink); font-weight:600; text-align:right; }
    .ord-total { display:flex; justify-content:space-between; align-items:center; padding-top:18px; border-top:2px solid var(--g100); }
    .ord-total span { color:var(--muted); }
    .ord-total strong { font-size:26px; color:var(--g900); }

    .ord-foot { padding:20px 28px 28px; display:flex; gap:12px; flex-wrap:wrap; }
    .ord-btn { padding:13px 24px; border-radius:12px; font-size:15px; font-weight:600; cursor:pointer; border:1px solid #cfe5d6; background:#fff; color:var(--g900); font-family:inherit; text-decoration:none; }
    .ord-btn:hover { background:var(--g50); }
    .ord-btn-primary { background:linear-gradient(135deg,#15803d,#22c55e); color:#fff; border-color:transparent; box-shadow:0 8px 18px rgba(34,197,94,.3); }
    .ord-btn-primary:hover { background:linear-gradient(135deg,#166534,#16a34a); }

    .ord-note { margin:0 28px 24px; padding:14px 16px; border-radius:12px; font-size:14px; }
    .ord-note-pending { background:#fffbeb; color:#92400e; }
    .ord-note-paid { background:#f0fdf4; color:#166534; }
    .ord-note-failed { background:#fef2f2; color:#991b1b; }

    @media (max-width:560px) {
        .ord-top, .ord-body, .ord-foot { padding-left:18px; padding-right:18px; }
        .ord-note { margin-left:18px; margin-right:18px; }
        .ord-btn { flex:1 1 100%; text-align:center; }
    }
</style>

<section class="section ord">
    <div class="container">
        <div class="ord-wrap">

            <a href="{{ route('orders.index') }}" class="text-link ord-back">← Riwayat Transaksi</a>

            @if (session('success'))
                <p style="background:#dcfce7;color:#166534;padding:12px 16px;border-radius:12px;margin-bottom:16px;">{{ session('success') }}</p>
            @endif
            @if (session('error'))
                <p style="background:#fee2e2;color:#991b1b;padding:12px 16px;border-radius:12px;margin-bottom:16px;">{{ session('error') }}</p>
            @endif

            <div class="ord-card">

                <div class="ord-top">
                    <div>
                        <small>Kode Pesanan</small>
                        <div class="ord-code">{{ $order->order_code }}</div>
                    </div>
                    <span class="badge badge-{{ $order->status }}">{{ $order->status_label }}</span>
                </div>

                <div class="ord-body">
                    <div class="ord-item">
                        <div class="ord-icon">🌱</div>
                        <div>
                            <h3>{{ $order->product_name }}</h3>
                            <p>{{ $order->quantity }} × Rp {{ number_format($order->price, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <div class="ord-rows">
                        <div class="ord-row">
                            <span>Tanggal Pesanan</span>
                            <span>{{ $order->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        @if ($order->payment_type)
                            <div class="ord-row">
                                <span>Metode Pembayaran</span>
                                <span>{{ strtoupper(str_replace('_', ' ', $order->payment_type)) }}</span>
                            </div>
                        @endif
                        @if ($order->paid_at)
                            <div class="ord-row">
                                <span>Dibayar Pada</span>
                                <span>{{ $order->paid_at->format('d M Y, H:i') }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="ord-total">
                        <span>Total Pembayaran</span>
                        <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
                    </div>
                </div>

                @if ($order->status === 'pending')
                    <div class="ord-note ord-note-pending">
                        Selesaikan pembayaran dalam 24 jam. Setelah membayar, klik <strong>Cek Status Pembayaran</strong> untuk memperbarui status.
                    </div>
                @elseif ($order->status === 'paid')
                    <div class="ord-note ord-note-paid">
                        Pembayaran berhasil. Terima kasih sudah ikut mendukung gerakan peduli lingkungan! 🌿
                    </div>
                @else
                    <div class="ord-note ord-note-failed">
                        Pesanan ini tidak dapat dilanjutkan. Silakan buat pesanan baru dari halaman produk.
                    </div>
                @endif

                <div class="ord-foot">
                    @if ($order->status === 'pending' && $order->snap_token)
                        <button type="button" id="pay-button" class="ord-btn ord-btn-primary">Bayar Sekarang</button>
                    @endif

                    @if ($order->status === 'pending')
                        <form id="refresh-form" method="POST" action="{{ route('orders.refresh', $order) }}" style="display:contents;">
                            @csrf
                            <button type="submit" class="ord-btn">Cek Status Pembayaran</button>
                        </form>
                    @endif

                    @if ($order->status !== 'pending' && $order->product_id)
                        <a href="{{ route('products.show', $order->product_id) }}" class="ord-btn ord-btn-primary">Beli Lagi</a>
                    @endif
                </div>

            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
@if ($order->status === 'pending' && $order->snap_token)
    <script src="{{ config('services.midtrans.is_production')
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
            data-client-key="{{ config('services.midtrans.client_key') }}"></script>
    <script>
        document.getElementById('pay-button').addEventListener('click', function () {
            window.snap.pay(@json($order->snap_token), {
                onSuccess: function () { document.getElementById('refresh-form').submit(); },
                onPending: function () { document.getElementById('refresh-form').submit(); },
                onError:   function () { alert('Pembayaran gagal, silakan coba lagi.'); },
                onClose:   function () {}
            });
        });
    </script>
@endif
@endpush