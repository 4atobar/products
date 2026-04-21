<?php

use App\Models\Category;
use App\Models\Product;

it('Возвращает ожидаемую структуру', function (): void {
    $category = Category::factory()->create(['name' => 'Phones']);
    Product::factory()->count(3)->create(['category_id' => $category->id]);

    $response = $this->getJson('/api/products?per_page=2');

    $response
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'price',
                    'in_stock',
                    'rating',
                    'created_at',
                    'updated_at',
                    'category' => ['id', 'name'],
                ],
            ],
            'meta' => ['current_page', 'last_page', 'per_page', 'total', 'from', 'to'],
            'links' => ['first', 'last', 'prev', 'next'],
        ]);

    $meta = $response->json('meta');
    expect($meta)->toBeArray();
});

it('Фильтры и сортировка', function (): void {
    $targetCategory = Category::factory()->create();
    $otherCategory = Category::factory()->create();

    $firstExpected = Product::factory()->create([
        'name' => 'Alpha Max',
        'price' => 100.00,
        'category_id' => $targetCategory->id,
        'in_stock' => true,
        'rating' => 4.8,
    ]);

    $secondExpected = Product::factory()->create([
        'name' => 'Alpha Mini',
        'price' => 80.00,
        'category_id' => $targetCategory->id,
        'in_stock' => true,
        'rating' => 4.1,
    ]);

    Product::factory()->create([
        'name' => 'Alpha Pro',
        'price' => 200.00,
        'category_id' => $targetCategory->id,
        'in_stock' => false,
        'rating' => 5.0,
    ]);

    Product::factory()->create([
        'name' => 'Alpha Other',
        'price' => 150.00,
        'category_id' => $otherCategory->id,
        'in_stock' => true,
        'rating' => 4.9,
    ]);

    $response = $this->getJson('/api/products?category_id=' . $targetCategory->id . '&q=Alpha&in_stock=true&rating_from=4&sort=price_desc');

    $response
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('data.0.id', $firstExpected->id)
        ->assertJsonPath('data.1.id', $secondExpected->id);
});

it('Неверные параметры', function (): void {
    $response = $this->getJson('/api/products?price_from=100&price_to=50&in_stock=maybe&sort=wrong&per_page=101');

    $response
        ->assertStatus(422)
        ->assertJsonValidationErrors([
            'price_to',
            'in_stock',
            'sort',
            'per_page',
        ]);
});
