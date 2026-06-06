<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'image_url',
        'category',
        'stock_type',   // 'ready' atau 'preorder'
        'stock',        // jumlah stok (untuk ready stock)
        'min_order',    // minimal order
        'colors',
        'variations',
    ];

    protected function casts(): array
    {
        return [
            'colors' => 'array',
            'variations' => 'array',
        ];
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /** Apakah produk ini ready stock */
    public function isReady(): bool
    {
        return $this->stock_type === 'ready';
    }

    /** Apakah produk ini pre-order */
    public function isPreorder(): bool
    {
        return $this->stock_type === 'preorder';
    }

    /** Label badge stok untuk tampilan */
    public function stockLabel(): string
    {
        if ($this->isPreorder()) {
            return 'Pre-Order';
        }
        return $this->stock > 0 ? 'Ready Stock' : 'Habis';
    }

    /** Warna badge stok */
    public function stockBgColor(): string
    {
        if ($this->isPreorder()) return '#EDE9FE';
        return $this->stock > 0   ? '#D1FAE5' : '#FEE2E2';
    }

    public function stockTextColor(): string
    {
        if ($this->isPreorder()) return '#6D28D9';
        return $this->stock > 0   ? '#065F46' : '#991B1B';
    }
}
