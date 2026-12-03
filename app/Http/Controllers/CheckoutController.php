<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function store(Request $request, Product $product, MidtransService $midtrans)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ], [
            'quantity.required' => 'Jumlah wajib diisi.',
            'quantity.integer'  => 'Jumlah harus berupa angka.',
            'quantity.min'      => 'Jumlah minimal 1.',
        ]);

        $order = DB::transaction(function () use ($request, $product, $data) {
            $product = Product::lockForUpdate()->findOrFail($product->id);

            if ($product->stock < $data['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stok tidak mencukupi. Sisa stok: ' . $product->stock,
                ]);
            }

            $product->decrement('stock', $data['quantity']);

            return Order::create([
                'user_id'      => $request->user()->id,
                'product_id'   => $product->id,
                'order_code'   => 'GG-' . now()->format('ymdHis') . '-' . Str::upper(Str::random(4)),
                'product_name' => $product->name,
                'price'        => $product->price,
                'quantity'     => $data['quantity'],
                'total'        => $product->price * $data['quantity'],
                'status'       => 'pending',
            ]);
        });

        try {
            $snapToken = $midtrans->createSnapToken($order);
            $order->update(['snap_token' => $snapToken]);
        } catch (\Throwable $e) {
            // Catat error asli ke storage/logs/laravel.log
            Log::error('Midtrans gagal membuat Snap token', [
                'order_code' => $order->order_code,
                'message'    => $e->getMessage(),
            ]);

            // Batalkan pesanan + kembalikan stok
            $midtrans->applyStatus($order, 'cancel', null, null);

            // Saat APP_DEBUG=true tampilkan error asli, di production pesan umum
            $message = config('app.debug')
                ? 'Midtrans error: ' . $e->getMessage()
                : 'Gagal terhubung ke Midtrans. Silakan coba lagi.';

            return back()->with('error', $message);
        }

        return redirect()->route('orders.show', $order);
    }
}