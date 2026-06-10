<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\CreateProductRequest;
use App\Actions\Backend\CreateProductAction;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    protected CreateProductAction $createProductAction;

    public function __construct(CreateProductAction $createProductAction)
    {
        $this->createProductAction = $createProductAction;
    }

    /**
     * Store a newly created product.
     */
    public function store(CreateProductRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        $image = $request->file('image');

        $product = $this->createProductAction->execute($validatedData, $image);

        return response()->json([
            'message' => 'เพิ่มสินค้าสำเร็จ',
            'product' => $product,
        ], 201);
    }
}
