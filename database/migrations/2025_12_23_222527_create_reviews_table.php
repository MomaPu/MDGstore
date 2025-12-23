<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->foreignId('product_id')->constrained()->cascadeOnDelete();

            $table->integer('rating')->default(5);
            $table->string('title')->nullable();
            $table->text('comment');
            $table->text('advantages')->nullable(); // Достоинства
            $table->text('disadvantages')->nullable(); // Недостатки

            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');

            $table->integer('helpful_count')->default(0);
            $table->integer('unhelpful_count')->default(0);

            $table->text('admin_reply')->nullable();
            $table->timestamp('replied_at')->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('rating');
            $table->index(['product_id', 'status']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
