<?php

namespace App\Repositories;

use App\Models\Product;
use App\Models\Order;
use App\Interfaces\ShopInterface;

class ShopRepository implements ShopInterface {
    public function getAllAvailableProducts() {
        return Product::where('stock', '>', 0)->get();
    }

    public function findProductById($id) {
        return Product::find($id);
    }

    public function createOrder(array $data) {
        return Order::create($data);
    }

    public function updateProductStock($id, $quantity) {
        $product = Product::findOrFail($id);
        return $product->decrement('stock', $quantity);
    }
}