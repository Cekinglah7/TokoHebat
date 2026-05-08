<?php

namespace App;

interface ShopInterface
{
    public function getAllAvailableProducts();
    public function findProductById($id);
    public function createOrder($userId, $productId, $quantity);
    public function updateProductStock($productId, $quantity);
}
