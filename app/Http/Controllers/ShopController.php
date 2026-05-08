<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\BuyRequest;
use App\Http\Resources\ProductResource;
use App\Services\ShopService;
use App\Interfaces\ShopInterface;

class ShopController extends Controller
{
    protected $shopService;
    protected $shopRepo;

    public function __construct(ShopService $shopService, ShopInterface $shopRepo) {
        $this->shopService = $shopService;
        $this->shopRepo = $shopRepo;
    }

    public function index() {
        $products = $this->shopRepo->getAllAvailableProducts();
        return ProductResource::collection($products);
    }

    public function buy(BuyRequest $request, $id) {
        try {
            $order = $this->shopService->processPurchase(
                $request->user()->id, 
                $id, 
                $request->quantity
            );

            return response()->json([
                'status' => 'success',
                'message' => 'Transaksi berhasil',
                'data' => $order
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
