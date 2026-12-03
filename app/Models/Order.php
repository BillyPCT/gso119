<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Order extends Model
{
    protected $fillable = [
        'user_id', 'product_id', 'order_code', 'product_name', 'price',
        'quantity', 'total', 'status', 'snap_token', 'payment_type', 'paid_at',
    ];

    protected $casts = ['paid_at' => 'datetime'];

    public function user()    { return $this->belongsTo(User::class); }
    public function product() { return $this->belongsTo(Product::class); }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'paid'    => 'Lunas',
            'pending' => 'Menunggu Pembayaran',
            'expired' => 'Kedaluwarsa',
            default   => 'Gagal / Dibatalkan',
        };
    }
}

