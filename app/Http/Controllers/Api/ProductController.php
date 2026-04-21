<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductIndexRequest;
use App\Http\Resources\ProductCollection;
use App\Services\ProductService;
use Illuminate\Routing\Attributes\Middleware;

#[Middleware('api')]
final class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $productService,
    ) {}

    /**
     * GET /api/products
     *
     */
    public function index(ProductIndexRequest $request): ProductCollection
    {
        return new ProductCollection(
            $this->productService->paginate($request)
        );
    }
}
