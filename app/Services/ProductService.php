<?php

namespace App\Services;

use App\Http\Requests\ProductIndexRequest;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class ProductService
{
    public function paginate(ProductIndexRequest $request): LengthAwarePaginator
    {
        $perPage = $request->integer('per_page', 15);

        return Product::query()
            ->with('category:id,name')
            ->search($request->string('q')->toString())
            ->priceFrom($request->string('price_from')->toString())
            ->priceTo($request->string('price_to')->toString())
            ->ofCategory($request->integer('category_id') ?: null)
            ->inStock($request->input('in_stock'))
            ->ratingFrom($request->string('rating_from')->toString())
            ->sorted($request->input('sort'))
            ->paginate($perPage)
            ->withQueryString();
    }
}
