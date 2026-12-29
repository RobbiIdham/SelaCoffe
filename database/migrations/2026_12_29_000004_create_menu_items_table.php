<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('menu_categories')->restrictOnDelete();
            $table->foreignId('media_id')->nullable()->constrained('media_assets')->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->decimal('price', 12, 2)->default(0);
            $table->text('description')->nullable();
            $table->string('stock_status', 20)->default('available');
            $table->jsonb('tags')->default('[]');
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->softDeletes();
            $table->timestamps();

            $table->index('category_id');
            $table->index('stock_status');
            $table->index('deleted_at');
            $table->index(['category_id', 'stock_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
