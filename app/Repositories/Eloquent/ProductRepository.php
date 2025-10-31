<?php

namespace App\Repositories\Eloquent;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;

class ProductRepository implements ProductRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 15)
    {
        $q = Product::query();
        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $q->where(fn($w) => $w->where('name', 'like', "%$s%")->orWhere('sku', 'like', "%$s%"));
        }
        return $q->latest()->paginate($perPage);
    }
    public function find(int $id): ?Product
    {
        return Product::find($id);
    }
    public function create(array $data): Product
    {
        return Product::create($data);
    }
    public function update(int $id, array $data): Product
    {
        $p = Product::findOrFail($id);
        $p->update($data);
        return $p;
    }
}
