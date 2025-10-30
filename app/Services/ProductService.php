<?php

namespace App\Services;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductService
{
    // Inject the Product repository.
    public function __construct(private ProductRepositoryInterface $repo) {}

    public function list(array $filters): LengthAwarePaginator
    {
        $per = (int)($filters['per_page'] ?? 15);
        return $this->repo->paginate($filters, $per);
    }
    public function create(array $data): Product
    {
        return $this->repo->create($data);
    }
    public function update(int $id, array $data): Product
    {
        return $this->repo->update($id, $data);
    }
}
