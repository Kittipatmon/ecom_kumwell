<?php

namespace App\Actions\Frontend;

use App\Services\CategoryService;
use App\Services\ProductService;
use App\Services\PromotionService;

class GetLandingPageDataAction
{
    protected CategoryService $categoryService;
    protected ProductService $productService;
    protected PromotionService $promotionService;

    public function __construct(
        CategoryService $categoryService,
        ProductService $productService,
        PromotionService $promotionService
    ) {
        $this->categoryService = $categoryService;
        $this->productService = $productService;
        $this->promotionService = $promotionService;
    }

    /**
     * Fetch all necessary data for rendering the home/landing page.
     */
    public function execute(): array
    {
        return [
            'categories' => $this->categoryService->getCategories(),
            'bestSellers' => $this->productService->getBestSellers(),
            'popularProducts' => $this->productService->getPopularProducts(),
            'promotions' => $this->promotionService->getActivePromotions(),
        ];
    }
}
