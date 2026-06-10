<?php

namespace App\Repositories\Eloquent;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductRepository implements ProductRepositoryInterface
{
    public function all(): Collection
    {
        return Product::all();
    }

    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return Product::paginate($perPage);
    }

    public function find(int $id): ?Product
    {
        return Product::find($id);
    }

    public function findByCategory(string $category): Collection
    {
        return Product::whereHas('category', function ($query) use ($category) {
            $query->where('slug', $category);
        })->get();
    }

    public function getBestSellers(): Collection
    {
        return Product::where('is_best_seller', true)->with(['category', 'specifications'])->get();
    }

    public function getPopularProducts(): Collection
    {
        return Product::where('is_popular', true)->with(['category', 'specifications'])->get();
    }

    public function create(array $data): Product
    {
        return Product::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $product = $this->find($id);
        if ($product) {
            return $product->update($data);
        }
        return false;
    }

    public function delete(int $id): bool
    {
        $product = $this->find($id);
        if ($product) {
            return $product->delete();
        }
        return false;
    }

    public function decreaseStock(int $id, int $quantity): bool
    {
        $product = $this->find($id);
        if ($product && $product->stock >= $quantity) {
            $product->decrement('stock', $quantity);
            return true;
        }
        return false;
    }
}
