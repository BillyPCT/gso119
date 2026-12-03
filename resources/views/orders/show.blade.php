@extends('layouts.app')
@section('content')
<h2>Pesanan {{ $order->order_code }}</h2>

<p>Produk: {{ $order->product_name }}</p>
<p>Harga: Rp {{ number_format($order->price, 0, ',', '.') }} × {{ $order->quantity }}</p>
<p>Total: <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></p>
<p>Status: <strong>{{ $order->status_label }}</strong></p>
@if($order->payment_type) <p>Metode: {{ $order->payment_type }}</p> @endif
@if($order->paid_at) <p>Dibayar pada: {{ $order->paid_at->format('d M Y H:i') }}</p> @endif

@if($order->status === 'pending' && $order->snap_token)
    <button id="pay-button">Bayar Sekarang</button>
@endif

<form id="refresh-form" method="POST" action="{{ route('orders.refresh', $order) }}">
    @csrf
    <button type="submit">Cek Status Pembayaran</button>
</form>

<a href="{{ route('orders.index') }}">← Riwayat Transaksi</a>
@endsection

@push('scripts')
@if($order->status === 'pending' && $order->snap_token)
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