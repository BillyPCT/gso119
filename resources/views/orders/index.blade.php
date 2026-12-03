@extends('layouts.app')
@section('content')
<h2>Riwayat Transaksi</h2>

<table>
    <thead>
        <tr><th>Kode</th><th>Produk</th><th>Qty</th><th>Total</th><th>Status</th><th>Tanggal</th><th></th></tr>
    </thead>
    <tbody>
    @forelse($orders as $order)
        <tr>
            <td>{{ $order->order_code }}</td>
            <td>{{ $order->product_name }}</td>
            <td>{{ $order->quantity }}</td>
            <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
            <td>{{ $order->status_label }}</td>
            <td>{{ $order->created_at->format('d M Y H:i') }}</td>
            <td><a href="{{ route('orders.show', $order) }}">Detail</a></td>
        </tr>
    @empty
        <tr><td colspan="7">Belum ada transaksi.</td></tr>
    @endforelse
    </tbody>
</table>

{{ $orders->links() }}
@endsection