<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Message;
use App\Services\AprioriService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StoreController extends Controller
{
    protected AprioriService $aprioriService;

    public function __construct(AprioriService $aprioriService)
    {
        $this->aprioriService = $aprioriService;
    }

    /**
     * Tampilan katalog utama.
     */
    public function index(Request $request)
    {
        $query = Product::query();

        // Pencarian
        if ($request->has('q') && !empty($request->q)) {
            $query->where('name', 'like', '%' . $request->q . '%')
                  ->orWhere('description', 'like', '%' . $request->q . '%');
        }

        // Filter Kategori
        if ($request->has('category') && !empty($request->category)) {
            $query->where('category', $request->category);
        }

        // Pengurutan
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'latest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $products = $query->get();
        return view('store.catalog', compact('products'));
    }

    /**
     * Tampilan detail produk + rekomendasi Apriori.
     */
    public function show($id)
    {
        $product = Product::findOrFail($id);
        
        // Dapatkan rekomendasi produk menggunakan Algoritma Apriori
        $recommendations = $this->aprioriService->getRecommendations($product->id, 0.1, 0.5, 4);

        return view('store.product-detail', compact('product', 'recommendations'));
    }

    /**
     * Tampilan keranjang belanja.
     */
    public function cart(Request $request)
    {
        // Keranjang disimpan di session Laravel
        $cart = session()->get('cart', []);
        
        // Rekomendasi Apriori berdasarkan produk pertama di keranjang (jika ada)
        $recommendations = collect();
        if (count($cart) > 0) {
            $firstItem = reset($cart);
            $firstItemId = (int) ($firstItem['id'] ?? 0);
            $recommendations = $this->aprioriService->getRecommendations($firstItemId, 0.1, 0.5, 4);
        } else {
            // Jika kosong, ambil produk acak terlaris/terbaru
            $recommendations = Product::inRandomOrder()->limit(4)->get();
        }

        return view('store.cart', compact('cart', 'recommendations'));
    }

    /**
     * Tambah item ke keranjang.
     */
    public function addToCart(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        // Kustomisasi khusus tas
        $customName = $request->input('custom_name', null);
        $bagColor = $request->input('bag_color', null);
        $variation = $request->input('variation', null);
        $notes = $request->input('notes', null);
        $quantity = $request->input('quantity', 1);

        // Validasi minimum order
        if ($quantity < $product->min_order) {
            $quantity = $product->min_order;
        }

        // Menangani unggahan file referensi desain
        $designPath = null;
        if ($request->hasFile('design_reference')) {
            $file = $request->file('design_reference');
            $fileName = time() . '_' . $file->getClientOriginalName();
            // Simpan di public/uploads
            $file->move(public_path('uploads'), $fileName);
            $designPath = 'uploads/' . $fileName;
        }

        // Simpan data kustomisasi sebagai item unik di keranjang
        // Kita menggunakan hash dari kustomisasi sebagai kunci keranjang
        $cartKey = $id . '_' . md5(serialize([$customName, $bagColor, $designPath, $notes, $variation]));

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $quantity;
        } else {
            $cart[$cartKey] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'category' => $product->category,
                'image_url' => $product->image_url,
                'custom_name' => $customName,
                'bag_color' => $bagColor,
                'variation' => $variation,
                'design_reference' => $designPath,
                'notes' => $notes
            ];
        }

        session()->put('cart', $cart);

        if ($request->input('action') === 'buy_now') {
            return redirect()->route('cart')->with('success', 'Produk berhasil ditambahkan!');
        }

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    /**
     * Hapus item dari keranjang.
     */
    public function removeFromCart($key)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$key])) {
            unset($cart[$key]);
            session()->put('cart', $cart);
        }
        return redirect()->route('cart')->with('success', 'Item berhasil dihapus dari keranjang.');
    }

    /**
     * Proses Checkout.
     */
    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('catalog')->with('error', 'Keranjang belanja Anda kosong.');
        }

        $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string',
        ]);

        // Hitung total harga
        $totalPrice = 0;
        foreach ($cart as $item) {
            $totalPrice += $item['price'] * $item['quantity'];
        }

        // Karena satu pesanan bisa berisi beberapa produk, namun kustomisasinya bisa berbeda, 
        // kita akan mengambil data kustomisasi dari item utama pertama di keranjang untuk disimpan di tabel order.
        // Jika ada banyak item, kita tetap simpan item-item tersebut di order_items.
        $firstItem = reset($cart);

        // Buat Pesanan Baru (FSM awal: Menunggu Verifikasi)
        $order = Order::create([
            'customer_name' => $request->customer_name,
            'user_id' => auth()->id(),
            'phone' => $request->phone,
            'address' => $request->address,
            'status' => 'Menunggu Verifikasi',
            'resi_number' => null,
            'custom_name' => $firstItem['custom_name'] ?? null,
            'design_reference' => $firstItem['design_reference'] ?? null,
            'bag_color' => $firstItem['bag_color'] ?? null,
            'variation' => $firstItem['variation'] ?? null,
            'notes' => $firstItem['notes'] ?? null,
            'total_price' => $totalPrice
        ]);

        // Simpan setiap item ke order_items
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'quantity' => $item['quantity'],
                'price' => $item['price']
            ]);
        }

        // Buat pesan sambutan awal otomatis untuk chat pesanan
        Message::create([
            'order_id' => $order->id,
            'sender' => 'system',
            'message' => "Halo {$request->customer_name}! Pesanan Anda #{$order->id} berhasil dibuat. Rincian kustomisasi dan desain Anda saat ini sedang ditinjau oleh admin untuk perhitungan total tagihan & ongkos kirim. Silakan tunggu update tagihan pembayaran dari kami."
        ]);

        // Kosongkan keranjang
        session()->forget('cart');

        return redirect()->route('tracking', $order->id)->with('success', 'Pesanan Anda berhasil dibuat!');
    }

    /**
     * Mengunggah bukti transfer pembayaran.
     */
    public function uploadPaymentProof(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        if ($order->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'bukti_transfer' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'payment_type' => 'nullable|string|in:dp,full',
        ]);

        if ($request->hasFile('bukti_transfer')) {
            $file = $request->file('bukti_transfer');
            $filename = time() . '_' . rand(100, 999) . '_' . $file->getClientOriginalName();
            
            $destPath = public_path('uploads/payments');
            if (!file_exists($destPath)) {
                mkdir($destPath, 0777, true);
            }
            $file->move($destPath, $filename);

            if ($order->payment_status === 'dp_paid' && $order->status === 'Diproses Finishing') {
                $order->bukti_transfer_pelunasan = 'payments/' . $filename;
                $order->payment_status = 'pending_lunas';
                $order->save();

                Message::create([
                    'order_id' => $order->id,
                    'sender' => 'system',
                    'message' => "Pelanggan telah mengunggah bukti transfer pelunasan (50% sisa). Menunggu konfirmasi admin."
                ]);

                return redirect()->back()->with('success', 'Bukti pelunasan berhasil diunggah! Menunggu konfirmasi admin.');
            } else {
                $order->bukti_transfer = 'payments/' . $filename;
                $order->payment_type = $request->input('payment_type', 'full');
                $order->payment_status = $request->input('payment_type') === 'dp' ? 'pending_dp' : 'pending_lunas';
                
                $order->transitionTo('Menunggu Konfirmasi Pembayaran');
                $order->save();

                $typeLabel = $order->payment_type === 'dp' ? 'Uang Muka (DP 50%)' : 'Lunas (100%)';
                Message::create([
                    'order_id' => $order->id,
                    'sender' => 'system',
                    'message' => "Pelanggan telah memilih pembayaran {$typeLabel} dan mengunggah bukti transfer. Menunggu konfirmasi admin."
                ]);

                return redirect()->back()->with('success', 'Bukti pembayaran berhasil diunggah! Menunggu konfirmasi admin.');
            }
        }

        return redirect()->back()->with('error', 'Gagal mengunggah bukti pembayaran.');
    }

    /**
     * Halaman pelacakan pesanan & live chat pelanggan.
     */
    public function tracking($id)
    {
        $order = Order::with(['orderItems.product', 'messages'])->findOrFail($id);
        return view('store.tracking', compact('order'));
    }

    /**
     * Mengirim pesan chat dari pelanggan.
     */
    public function sendMessage(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'message' => 'required|string',
        ]);

        Message::create([
            'order_id' => $order->id,
            'sender' => 'customer',
            'message' => $request->message
        ]);

        return redirect()->route('tracking', $order->id);
    }

    /**
     * Halaman Konsol Chat & Riwayat Pesanan Customer.
     */
    public function customerChats()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with(['orderItems.product'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('store.customer-chats', compact('orders'));
    }

    /**
     * API Endpoint untuk polling pesan chat secara realtime.
     */
    public function getMessages($id)
    {
        $order = Order::with('messages')->findOrFail($id);

        // Validasi keamanan akses: hanya pemilik pesanan atau admin yang boleh membaca chat
        if (auth()->user()->role !== 'admin' && $order->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return response()->json($order->messages);
    }
}
