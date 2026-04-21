<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('products')]
class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'category_id',
        'in_stock',
        'rating',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'in_stock' => 'boolean',
            'rating' => 'float',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeSearch(Builder $builder, ?string $query): Builder
    {
        return blank($query)
            ? $builder
            : $builder->where('name', 'LIKE', '%' . $query . '%');
    }

    public function scopePriceFrom(Builder $builder, ?string $from): Builder
    {
        return blank($from) ? $builder : $builder->where('price', '>=', $from);
    }

    public function scopePriceTo(Builder $builder, ?string $to): Builder
    {
        return blank($to) ? $builder : $builder->where('price', '<=', $to);
    }

    public function scopeOfCategory(Builder $builder, ?int $categoryId): Builder
    {
        return blank($categoryId) ? $builder : $builder->where('category_id', $categoryId);
    }

    public function scopeInStock(Builder $builder, ?string $value): Builder
    {
        return is_null($value)
            ? $builder
            : $builder->where('in_stock', filter_var($value, FILTER_VALIDATE_BOOLEAN));
    }

    public function scopeRatingFrom(Builder $builder, ?string $rating): Builder
    {
        return blank($rating) ? $builder : $builder->where('rating', '>=', $rating);
    }

    public function scopeSorted(Builder $builder, ?string $sort): Builder
    {
        return match ($sort) {
            'price_asc' => $builder->orderBy('price'),
            'price_desc' => $builder->orderByDesc('price'),
            'rating_desc' => $builder->orderByDesc('rating'),
            default => $builder->orderByDesc('created_at'),
        };
    }
}
