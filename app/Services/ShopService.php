<?php

namespace App\Services;

use App\Interfaces\ShopInterface;
use Illuminate\Support\Facades\DB;
use Exception;

class ShopService {
    protected $shopRepo;

    public function __construct(ShopInterface $shopRepo) {
        $this->shopRepo = $shopRepo;
    }

    public function processPurchase($userId, $productId, $quantity) {
        $product = $this->shopRepo->findProductById($productId);

        if (!$product || $product->stock < $quantity) {
            throw new Exception("Stok tidak mencukupi atau produk tidak ada.");
        }

        return DB::transaction(function () use ($userId, $product, $quantity) {
            $order = $this->shopRepo->createOrder([
                'user_id' => $userId,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'total_price' => $product->price * $quantity,
            ]);

            $this->shopRepo->updateProductStock($product->id, $quantity);
            return $order;
        });
    }
}