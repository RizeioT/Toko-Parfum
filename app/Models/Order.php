<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    public const STATUSES = [
        'menunggu_pembayaran' => 'Menunggu pembayaran',
        'diproses' => 'Diproses',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    protected $fillable = [
        'user_id', 'code', 'recipient_name', 'phone', 'address', 'notes', 'total', 'status',
    ];

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn () => self::STATUSES[$this->status] ?? $this->status);
    }

    protected function totalLabel(): Attribute
    {
        return Attribute::get(fn () => 'Rp ' . number_format($this->total, 0, ',', '.'));
    }

    // Batalkan pesanan dan kembalikan stok. Pesanan yang sudah dibatalkan tidak diproses ulang.
    public function cancel(): void
    {
        if ($this->status === 'dibatalkan') {
            return;
        }

        DB::transaction(function () {
            foreach ($this->items as $item) {
                if ($item->product_id) {
                    Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                }
            }
            $this->update(['status' => 'dibatalkan']);
        });
    }
}
