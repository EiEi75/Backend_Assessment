<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductStoreRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Http\Resources\ProductResource;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(private ProductService $service) {}

    public function index(Request $request)
    {
        $products = $this->service->list($request->only('search', 'per_page'));
        return ProductResource::collection($products);
    }

    public function store(ProductStoreRequest $request)
    {
        $product = $this->service->create($request->validated());
        return new ProductResource($product);
    }

    public function update(ProductUpdateRequest $request, int $id)
    {
        $product = $this->service->update($id, $request->validated());
        return new ProductResource($product);
    }
}
