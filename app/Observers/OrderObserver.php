<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\Message;

class OrderObserver
{
    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        // Periksa apakah status pesanan berubah
        if ($order->isDirty('status')) {
            $oldStatus = $order->getOriginal('status');
            $newStatus = $order->status;

            $customerName = $order->customer_name;
            $orderId = $order->id;
            $resiNumber = $order->resi_number;

            $messageText = '';

            switch ($newStatus) {
                case 'Diproses Penjahit':
                    $messageText = "Halo {$customerName}, pesanan Anda #{$orderId} saat ini sedang masuk ke tahap penjahitan oleh tim penjahit kami. Kami akan memastikan jahitan rapi dan kuat!";
                    break;
                case 'Diproses Finishing':
                    $messageText = "Kabar baik, {$customerName}! Pesanan Anda #{$orderId} telah selesai dijahit dan sekarang masuk ke proses finishing & pengecekan kualitas (QC) agar hasilnya maksimal.";
                    break;
                case 'Dikirim':
                    $messageText = "Hore! Pesanan Anda #{$orderId} telah selesai dikemas dan sekarang sedang dikirim oleh kurir. Nomor resi Anda adalah: {$resiNumber}. Terima kasih telah berbelanja di ramay.souvenir!";
                    break;
            }

            if (!empty($messageText)) {
                Message::create([
                    'order_id' => $orderId,
                    'sender' => 'system',
                    'message' => $messageText,
                ]);
            }
        }
    }
}
