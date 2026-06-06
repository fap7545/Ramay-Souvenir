<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'customer_name',
        'user_id',
        'phone',
        'address',
        'status',
        'resi_number',
        'custom_name',
        'design_reference',
        'bag_color',
        'variation',
        'notes',
        'shipping_cost',
        'payment_status',
        'payment_method',
        'payment_type',
        'bukti_transfer',
        'bukti_transfer_pelunasan',
        'total_price',
    ];

    // Daftar status pesanan yang berurutan (FSM States)
    public static array $statuses = [
        'Menunggu Verifikasi',
        'Menunggu Pembayaran',
        'Menunggu Konfirmasi Pembayaran',
        'Dikemas',
        'Diproses Penjahit',
        'Diproses Finishing',
        'Dikirim'
    ];

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Memeriksa apakah transisi ke status baru diperbolehkan.
     */
    public function canTransitionTo(string $nextStatus): bool
    {
        $currentIdx = array_search($this->status, self::$statuses);
        $nextIdx = array_search($nextStatus, self::$statuses);

        if ($currentIdx === false || $nextIdx === false) {
            return false;
        }

        // Transisi harus maju tepat 1 langkah linear
        return $nextIdx === $currentIdx + 1;
    }

    /**
     * Melakukan transisi status pesanan ke status baru.
     * Mengikuti aturan Finite State Machine (FSM).
     */
    public function transitionTo(string $nextStatus, ?string $resiNumber = null): void
    {
        if ($this->status === $nextStatus) {
            return; // Status sama, tidak perlu transisi
        }

        if (!$this->canTransitionTo($nextStatus)) {
            $expectedNext = self::$statuses[array_search($this->status, self::$statuses) + 1] ?? 'Selesai';
            throw new \InvalidArgumentException(
                "Transisi tidak valid dari '{$this->status}' ke '{$nextStatus}'. Status harus berjalan berurutan. Status berikutnya yang diperbolehkan adalah: '{$expectedNext}'."
            );
        }

        if ($nextStatus === 'Dikirim') {
            if ($this->payment_status !== 'lunas') {
                throw new \InvalidArgumentException(
                    "Pesanan tidak dapat dikirim karena pembayaran belum lunas. Status pembayaran saat ini: '{$this->payment_status}'."
                );
            }
            if (empty($resiNumber)) {
                throw new \InvalidArgumentException(
                    "Nomor resi wajib diisi ketika mengubah status pesanan menjadi 'Dikirim'."
                );
            }
            $this->resi_number = $resiNumber;
        }

        $this->status = $nextStatus;
        $this->save();
    }
}
