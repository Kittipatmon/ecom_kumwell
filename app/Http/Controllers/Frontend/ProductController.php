<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Actions\Frontend\GetLandingPageDataAction;
use App\Services\ProductService;
use App\Services\PromotionService;

class ProductController extends Controller
{
    protected GetLandingPageDataAction $getLandingPageDataAction;
    protected ProductService $productService;
    protected PromotionService $promotionService;

    public function __construct(
        GetLandingPageDataAction $getLandingPageDataAction,
        ProductService $productService,
        PromotionService $promotionService
    ) {
        $this->getLandingPageDataAction = $getLandingPageDataAction;
        $this->productService = $productService;
        $this->promotionService = $promotionService;
    }

    public function index()
    {
        $data = $this->getLandingPageDataAction->execute();
        return view('welcome', $data);
    }

    public function show($id)
    {
        $product = $this->productService->getProductById((int)$id);
        if (!$product) {
            abort(404);
        }
        
        $product->load(['category', 'specifications']);
        
        $relatedProducts = $this->productService->getProductsByCategory($product->category->slug ?? '')
            ->where('id', '!=', $product->id)
            ->take(3);
            
        if ($relatedProducts->isEmpty()) {
            $relatedProducts = $this->productService->getBestSellers()
                ->where('id', '!=', $product->id)
                ->take(3);
        }

        $promotions = $this->promotionService->getActivePromotions();

        return view('products.show', compact('product', 'relatedProducts', 'promotions'));
    }
}
