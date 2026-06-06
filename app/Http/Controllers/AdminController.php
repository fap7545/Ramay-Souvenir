<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\Message;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Dashboard Admin: Ringkasan & Tabel Pesanan.
     */
    public function index()
    {
        $orders = Order::with('orderItems.product')->orderBy('created_at', 'desc')->get();
        
        // Hitung Ringkasan Statistik
        $totalOrders = $orders->count();
        $totalRevenue = $orders->whereIn('payment_status', ['dp_paid', 'lunas'])->sum('total_price'); // Pendapatan dari pesanan terbayar
        $pendingOrders = $orders->whereNotIn('status', ['Dikirim'])->count(); // Semua pesanan aktif non-kirim
        $shippedOrders = $orders->where('status', 'Dikirim')->count();

        return view('admin.dashboard', compact('orders', 'totalOrders', 'totalRevenue', 'pendingOrders', 'shippedOrders'));
    }

    /**
     * Memverifikasi pesanan kustom dan menambahkan ongkos kirim.
     */
    public function verifyOrder(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'shipping_cost' => 'required|integer|min:0',
        ]);

        $shippingCost = $request->input('shipping_cost');
        
        $order->shipping_cost = $shippingCost;
        $order->total_price = $order->total_price + $shippingCost;
        
        $order->transitionTo('Menunggu Pembayaran');
        $order->save();

        Message::create([
            'order_id' => $order->id,
            'sender' => 'system',
            'message' => "Pesanan telah diverifikasi oleh admin. Ongkos kirim cargo ditetapkan sebesar Rp " . number_format($shippingCost, 0, ',', '.') . ". Total tagihan Anda menjadi Rp " . number_format($order->total_price, 0, ',', '.') . ". Silakan melakukan transfer pembayaran (DP 50% atau Lunas)."
        ]);

        return redirect()->route('admin.dashboard')->with('success', "Pesanan #{$order->id} berhasil diverifikasi dengan ongkir Rp " . number_format($shippingCost, 0, ',', '.') . "!");
    }

    /**
     * Mengonfirmasi bukti pembayaran transfer manual.
     */
    public function confirmPayment(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        if ($order->payment_status === 'pending_lunas' && $order->status === 'Diproses Finishing') {
            $order->payment_status = 'lunas';
            $order->save();

            Message::create([
                'order_id' => $order->id,
                'sender' => 'system',
                'message' => "Pembayaran pelunasan sisa 50% Anda telah diverifikasi dan dikonfirmasi oleh admin. Tagihan Lunas!"
            ]);

            return redirect()->route('admin.dashboard')->with('success', "Pembayaran pelunasan pesanan #{$order->id} berhasil dikonfirmasi!");
        } else {
            if ($order->payment_status === 'pending_dp') {
                $order->payment_status = 'dp_paid';
                $label = 'Uang Muka (DP 50%)';
            } else {
                $order->payment_status = 'lunas';
                $label = 'Lunas (100%)';
            }

            $order->transitionTo('Dikemas');
            $order->save();

            Message::create([
                'order_id' => $order->id,
                'sender' => 'system',
                'message' => "Pembayaran awal [{$label}] Anda telah berhasil diverifikasi dan dikonfirmasi oleh admin. Pesanan Anda kini masuk ke tahap [Dikemas] untuk memulai proses produksi!"
            ]);

            return redirect()->route('admin.dashboard')->with('success', "Pembayaran awal pesanan #{$order->id} berhasil dikonfirmasi! Status pesanan kini [Dikemas].");
        }
    }

    /**
     * Memperbarui status pesanan (Logika FSM).
     */
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        $request->validate([
            'status' => 'required|string',
            'resi_number' => 'nullable|string',
        ]);

        try {
            $oldStatus = $order->status;
            $order->transitionTo($request->status, $request->resi_number);
            
            // Kirim pesan otomatis dari sistem ke chat
            $messageText = "Status pesanan Anda diperbarui dari [{$oldStatus}] menjadi [{$order->status}].";
            if ($order->status === 'Dikirim' && $order->resi_number) {
                $messageText .= " Nomor resi pengiriman Anda adalah: {$order->resi_number}.";
            }
            
            Message::create([
                'order_id' => $order->id,
                'sender' => 'system',
                'message' => $messageText
            ]);

            return redirect()->route('admin.dashboard')->with('success', "Status pesanan #{$order->id} berhasil diubah menjadi {$order->status}!");
        } catch (\InvalidArgumentException $e) {
            // Tangani error FSM (lompat status atau resi kosong)
            return redirect()->route('admin.dashboard')->with('error', $e->getMessage());
        }
    }

    /**
     * Konsol Chat Admin.
     */
    public function chats(Request $request, $selectedOrderId = null)
    {
        // Ambil semua pesanan yang memiliki pesan chat
        $orders = Order::has('messages')
            ->with(['messages' => function ($q) {
                $q->orderBy('created_at', 'asc');
            }])
            ->get()
            ->sortByDesc(function ($order) {
                return $order->messages->last()?->created_at;
            })->values();

        // Tentukan pesanan aktif (dari query param atau param route atau pesanan pertama)
        $activeId = $selectedOrderId ?? $request->query('order');
        if ($activeId) {
            $active = Order::with(['messages' => fn($q) => $q->orderBy('created_at')])->findOrFail($activeId);
        } elseif ($orders->count() > 0) {
            $active = Order::with(['messages' => fn($q) => $q->orderBy('created_at')])->findOrFail($orders->first()->id);
        } else {
            $active = null;
        }

        return view('admin.chats', compact('orders', 'active'));
    }

    /**
     * Membalas chat pelanggan dari sisi admin.
     */
    public function replyMessage(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'message' => 'required|string',
        ]);

        Message::create([
            'order_id' => $order->id,
            'sender' => 'admin',
            'message' => $request->message
        ]);

        return redirect()->to(route('admin.chats') . '?order=' . $order->id);
    }

    /**
     * Daftar Produk & Form Tambah Produk.
     */
    public function products()
    {
        $products = Product::orderBy('created_at', 'desc')->get();
        return view('admin.products', compact('products'));
    }

    /**
     * Menyimpan produk baru.
     */
    public function createProduct(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'description'=> 'nullable|string',
            'price'      => 'required|numeric|min:0',
            'category'   => 'required|string',
            'stock_type' => 'required|in:ready,preorder',
            'stock'      => 'nullable|integer|min:0',
            'min_order'  => 'nullable|integer|min:1',
            'colors'     => 'nullable|string',
            'variations' => 'nullable|string',
            'image'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imageName = 'default.jpg';
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $imageName);
        }

        $colorsArray = null;
        if ($request->filled('colors')) {
            $colorsArray = array_values(array_filter(array_map('trim', explode(',', $request->colors))));
        }

        $variationsArray = null;
        if ($request->filled('variations')) {
            $variationsArray = array_values(array_filter(array_map('trim', explode(',', $request->variations))));
        }

        Product::create([
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'category'    => $request->category,
            'stock_type'  => $request->stock_type,
            'stock'       => $request->stock_type === 'ready' ? (int)($request->stock ?? 0) : 0,
            'min_order'   => (int)($request->min_order ?? 1),
            'colors'      => $colorsArray,
            'variations'  => $variationsArray,
            'image_url'   => $imageName,
        ]);

        return redirect()->route('admin.products')->with('success', 'Produk baru berhasil ditambahkan!');
    }

    /**
     * Menghapus produk.
     */
    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);
        // Hapus file gambar jika bukan gambar bawaan seeder
        if ($product->image_url && $product->image_url !== 'default.jpg' && file_exists(public_path('uploads/' . $product->image_url))) {
            unlink(public_path('uploads/' . $product->image_url));
        }
        $product->delete();

        return redirect()->route('admin.products')->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * Memperbarui produk yang sudah ada.
     */
    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'category'    => 'required|string',
            'stock_type'  => 'required|in:ready,preorder',
            'stock'       => 'nullable|integer|min:0',
            'min_order'   => 'nullable|integer|min:1',
            'colors'      => 'nullable|string',
            'variations'  => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Proses gambar baru jika ada upload baru
        $imageName = $product->image_url;
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika bukan default
            if ($product->image_url && $product->image_url !== 'default.jpg'
                && file_exists(public_path('uploads/' . $product->image_url))) {
                unlink(public_path('uploads/' . $product->image_url));
            }
            $file = $request->file('image');
            $imageName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $imageName);
        }

        $colorsArray = null;
        if ($request->filled('colors')) {
            $colorsArray = array_values(array_filter(array_map('trim', explode(',', $request->colors))));
        }

        $variationsArray = null;
        if ($request->filled('variations')) {
            $variationsArray = array_values(array_filter(array_map('trim', explode(',', $request->variations))));
        }

        $product->update([
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'category'    => $request->category,
            'stock_type'  => $request->stock_type,
            'stock'       => $request->stock_type === 'ready' ? (int)($request->stock ?? 0) : 0,
            'min_order'   => (int)($request->min_order ?? 1),
            'colors'      => $colorsArray,
            'variations'  => $variationsArray,
            'image_url'   => $imageName,
        ]);

        return redirect()->route('admin.products')->with('success', "Produk \"{$product->name}\" berhasil diperbarui!");
    }
}
