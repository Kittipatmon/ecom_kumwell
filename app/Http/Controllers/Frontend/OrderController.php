<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\PlaceOrderRequest;
use App\Actions\Frontend\PlaceOrderAction;
use Illuminate\Http\JsonResponse;

class OrderController extends Controller
{
    protected PlaceOrderAction $placeOrderAction;

    public function __construct(PlaceOrderAction $placeOrderAction)
    {
        $this->placeOrderAction = $placeOrderAction;
    }

    /**
     * Store a newly created order.
     */
    public function store(PlaceOrderRequest $request): JsonResponse
    {
        $order = $this->placeOrderAction->execute($request->validated());

        return response()->json([
            'message' => 'สั่งซื้อสินค้าสำเร็จ',
            'order' => $order->load('orderItems.product'),
        ], 201);
    }
}
