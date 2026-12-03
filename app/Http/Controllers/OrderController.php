<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Transaction;

class OrderController extends Controller
{
    // Riwayat transaksi milik pembeli yang login
   public function index(Request $request)
{
    $userId = $request->user()->id;

    $orders = Order::where('user_id', $userId)
        ->latest()
        ->paginate(8);

    $stats = [
        'total'   => Order::where('user_id', $userId)->count(),
        'paid'    => Order::where('user_id', $userId)->where('status', 'paid')->count(),
        'pending' => Order::where('user_id', $userId)->where('status', 'pending')->count(),
        'spent'   => Order::where('user_id', $userId)->where('status', 'paid')->sum('total'),
    ];

    return view('orders.index', compact('orders', 'stats'));
}

    // Detail pesanan + tombol bayar
    public function show(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        return view('orders.show', compact('order'));
    }

    // Sinkronisasi manual ke Midtrans (berguna jika webhook belum aktif)
    public function refresh(Request $request, Order $order, MidtransService $midtrans)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        try {
            // MidtransService sudah mengatur Config (server key, dll.) di constructor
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