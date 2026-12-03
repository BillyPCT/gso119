<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Midtrans\Transaction;
  use Illuminate\Http\Request;
class OrderController extends Controller
{
  


public function show(Request $request, Order $order)
{
    abort_unless($order->user_id === $request->user()->id, 403);

    return view('orders.show', compact('order'));
}

public function refresh(Request $request, Order $order, MidtransService $midtrans)
{
    abort_unless($order->user_id === $request->user()->id, 403);

    try {
        $status = Transaction::status($order->order_code);

        $midtrans->applyStatus(
            $order,
            data_get($status, 'transaction_status'),
            data_get($status, 'fraud_status'),
            data_get($status, 'payment_type'),
        );
    } catch (\Throwable $e) {
        return back()->with('error', 'Transaksi belum tercatat di Midtrans. Selesaikan pembayaran dulu.');
    }

    return redirect()->route('orders.show', $order)->with('success', 'Status pesanan diperbarui.');
}
}