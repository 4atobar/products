<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->decimal('price', 10, 2);
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->boolean('in_stock')->default(true);
            $table->float('rating', 3, 1)->default(0); // 0.0 – 5.0
            $table->timestamps();

            $table->index('name');
            $table->index('price');
            $table->index('rating');
            $table->index('in_stock');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
