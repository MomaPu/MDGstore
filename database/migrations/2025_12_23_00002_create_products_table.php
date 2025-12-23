<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->decimal('old_price', 10, 2)->nullable();
            $table->integer('discount_percent')->nullable();
            $table->integer('stock')->default(0);
            $table->string('sku')->unique()->nullable();
            $table->string('image')->nullable();
            $table->json('images')->nullable();
            $table->string('icon')->nullable();

            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();

            $table->json('specifications')->nullable();

            $table->decimal('rating', 2, 1)->default(0);
            $table->integer('reviews_count')->default(0);
            $table->integer('sales_count')->default(0);

            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->boolean('in_stock')->storedAs('stock > 0');

            $table->timestamps();
            $table->softDeletes();

            $table->index('price');
            $table->index('rating');
            $table->index(['is_active', 'in_stock']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
