<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Collection;

class AprioriService
{
    /**
     * Mendapatkan rekomendasi produk pelengkap untuk suatu produk berdasarkan data transaksi historis.
     * 
     * @param int $productId ID produk yang sedang dilihat
     * @param float $minSupport Batas minimum support (default: 0.1 / 10%)
     * @param float $minConfidence Batas minimum confidence (default: 0.5 / 50%)
     * @param int $limit Jumlah maksimum rekomendasi yang dikembalikan
     * @return Collection Kumpulan model Product hasil rekomendasi
     */
    public function getRecommendations(int $productId, float $minSupport = 0.1, float $minConfidence = 0.5, int $limit = 3): Collection
    {
        // 1. Ambil data transaksi dari database
        // Setiap transaksi berisi array berisi product_id yang dibeli bersamaan
        $orders = Order::with('orderItems')->has('orderItems', '>', 0)->get();
        $transactions = [];
        
        foreach ($orders as $order) {
            $itemIds = $order->orderItems->pluck('product_id')->unique()->toArray();
            if (count($itemIds) > 0) {
                $transactions[] = $itemIds;
            }
        }

        $totalTransactions = count($transactions);
        if ($totalTransactions === 0) {
            return $this->getFallbackRecommendations($productId, $limit);
        }

        // 2. Hitung frekuensi masing-masing produk (Frequent 1-Itemsets)
        $itemCounts = [];
        foreach ($transactions as $transaction) {
            foreach ($transaction as $item) {
                if (!isset($itemCounts[$item])) {
                    $itemCounts[$item] = 0;
                }
                $itemCounts[$item]++;
            }
        }

        // Filter 1-itemset yang memenuhi minSupport
        $frequent1Itemsets = [];
        foreach ($itemCounts as $item => $count) {
            $support = $count / $totalTransactions;
            if ($support >= $minSupport) {
                $frequent1Itemsets[$item] = $support;
            }
        }

        // Jika produk target tidak memenuhi minSupport, atau tidak pernah ditransaksikan, return fallback
        if (!isset($frequent1Itemsets[$productId])) {
            return $this->getFallbackRecommendations($productId, $limit);
        }

        // 3. Hitung frekuensi pasangan produk (Frequent 2-Itemsets) yang mengandung produk target
        // Kita hanya fokus pada pasangan yang melibatkan $productId untuk menghemat komputasi
        $pairCounts = [];
        foreach ($transactions as $transaction) {
            if (in_array($productId, $transaction)) {
                foreach ($transaction as $item) {
                    if ($item == $productId) {
                        continue;
                    }
                    
                    // Pastikan item pasangan juga merupakan item yang sering dibeli (ada di frequent1Itemsets)
                    if (isset($frequent1Itemsets[$item])) {
                        if (!isset($pairCounts[$item])) {
                            $pairCounts[$item] = 0;
                        }
                        $pairCounts[$item]++;
                    }
                }
            }
        }

        // 4. Hitung Support dan Confidence untuk aturan asosiasi: {productId} -> {item}
        $rules = [];
        $targetCount = $itemCounts[$productId] ?? 0;

        if ($targetCount > 0) {
            foreach ($pairCounts as $item => $pairCount) {
                $supportPair = $pairCount / $totalTransactions;
                
                // Confidence = P(item | productId) = count(productId U item) / count(productId)
                $confidence = $pairCount / $targetCount;

                if ($supportPair >= $minSupport && $confidence >= $minConfidence) {
                    $rules[] = [
                        'product_id' => $item,
                        'support' => $supportPair,
                        'confidence' => $confidence
                    ];
                }
            }
        }

        // Urutkan aturan berdasarkan confidence tertinggi, lalu support tertinggi
        usort($rules, function ($a, $b) {
            if ($a['confidence'] == $b['confidence']) {
                return $b['support'] <=> $a['support'];
            }
            return $b['confidence'] <=> $a['confidence'];
        });

        // Ambil produk IDs dari aturan teratas
        $recommendedIds = array_column(array_slice($rules, 0, $limit), 'product_id');

        if (empty($recommendedIds)) {
            return $this->getFallbackRecommendations($productId, $limit);
        }

        // Ambil data produk berdasarkan ID yang direkomendasikan
        return Product::whereIn('id', $recommendedIds)
            ->get()
            ->sortBy(function ($product) use ($recommendedIds) {
                return array_search($product->id, $recommendedIds);
            })
            ->values();
    }

    /**
     * Memberikan rekomendasi alternatif (fallback) jika tidak ada aturan asosiasi yang ditemukan.
     * Mengambil produk lain dari kategori yang sama, atau produk acak jika tidak ada yang sekategori.
     */
    public function getFallbackRecommendations(int $productId, int $limit = 3): Collection
    {
        $targetProduct = Product::find($productId);
        
        if ($targetProduct) {
            // Ambil produk lain dalam kategori yang sama
            $recommendations = Product::where('id', '!=', $productId)
                ->where('category', $targetProduct->category)
                ->limit($limit)
                ->get();
            
            if ($recommendations->count() >= $limit) {
                return $recommendations;
            }
            
            // Jika kurang, tambahkan dari kategori apa saja
            $remainingLimit = $limit - $recommendations->count();
            $alreadyFetched = $recommendations->pluck('id')->push($productId)->toArray();
            
            $additional = Product::whereNotIn('id', $alreadyFetched)
                ->limit($remainingLimit)
                ->get();
                
            return $recommendations->concat($additional);
        }

        // Fallback total jika produk target tidak ditemukan
        return Product::limit($limit)->get();
    }
}
