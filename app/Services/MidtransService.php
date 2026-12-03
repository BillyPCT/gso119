<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey    = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;

        // Mencegah error "Undefined array key 10023" di PHP 8
        Config::$curlOptions = [
            CURLOPT_HTTPHEADER => [],
        ];
    }

    /**
     * Buat Snap token untuk sebuah order.
     */
    public function createSnapToken(Order $order): string
    {
        $order->loadMissing('user');

        return Snap::getSnapToken([
            'transaction_details' => [
                'order_id'     => $order->order_code,
                'gross_amount' => (int) $order->total,
            ],
            'item_details' => [[
                'id'       => (string) ($order->product_id ?? 'item'),
                'price'    => (int) $order->price,
                'quantity' => (int) $order->quantity,
                'name'     => Str::limit($order->product_name ?: 'Produk', 50, ''),
            ]],
            'customer_details' => [
                'first_name' => $order->user->name,
                'email'      => $order->user->email,
            ],
            'expiry' => ['unit' => 'hours', 'duration' => 24],
        ]);
    }

    /**
     * Terjemahkan status Midtrans -> status order, lalu simpan.
     * Dipakai oleh webhook DAN tombol "Cek Status".
     */
    public function applyStatus(
        Order $order,
        ?string $transactionStatus,
        ?string $fraudStatus,
        ?string $paymentType
    ): void {
        $new = match ($transactionStatus) {
            'capture'                   => $fraudStatus === 'challenge' ? 'pending' : 'paid',
            'settlement'                => 'paid',
            'pending'                   => 'pending',
            'deny', 'cancel', 'failure' => 'failed',
            'expire'                    => 'expired',
            default                     => null,
        };

        if (! $new) {
            return;
        }

        DB::transaction(function () use ($order, $new, $paymentType) {
            $order = Order::lockForUpdate()->find($order->id);

            if (! $order) {
                return;
            }

            // Pesanan yang sudah lunas tidak boleh diubah lagi
            if ($order->status === 'paid') {
                return;
            }

            // Kembalikan stok jika pesanan yang masih pending menjadi gagal/kedaluwarsa
            if ($order->status === 'pending' && in_array($new, ['failed', 'expired'], true)) {
                $order->product?->increment('stock', $order->quantity);
            }

            $order->status       = $new;
            $order->payment_type = $paymentType ?: $order->payment_type;

            if ($new === 'paid') {
                $order->paid_at = now();
            }

            $order->save();
        });
    }

    /**
     * Batalkan pesanan yang gagal dibuatkan token (belum sampai ke Midtrans):
     * stok dikembalikan lalu order dihapus agar tidak mengotori riwayat.
     */
    public function cancelOrder(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $order = Order::lockForUpdate()->find($order->id);

            if (! $order || $order->status !== 'pending') {
                return;
            }

            $order->product?->increment('stock', $order->quantity);
            $order->delete();
        });
    }
}