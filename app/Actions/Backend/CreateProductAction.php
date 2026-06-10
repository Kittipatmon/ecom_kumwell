<?php

namespace App\Actions\Backend;

use App\Services\ProductService;
use App\Models\Product;
use Illuminate\Http\UploadedFile;

class CreateProductAction
{
    protected ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * Coordinate creating a product, including file upload if present.
     */
    public function execute(array $data, ?UploadedFile $image = null): Product
    {
        if ($image) {
            $path = $image->store('products', 'public');
            $data['image_path'] = '/storage/' . $path;
        }

        if (isset($data['category'])) {
            $categoryName = $data['category'];
            $slug = \Illuminate\Support\Str::slug($categoryName);
            $category = \App\Models\Category::firstOrCreate(
                ['slug' => $slug ?: 'uncategorized'],
                ['name' => $categoryName]
            );
            $data['category_id'] = $category->id;
            unset($data['category']);
        }

        return $this->productService->createProduct($data);
    }
}
