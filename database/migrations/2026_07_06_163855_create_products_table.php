<?php

use Illuminate\Database\Migrations\Migration; // Class មេ ដែល Migration ទាំងអស់ត្រូវ extend
use Illuminate\Database\Schema\Blueprint; // ប្រើសម្រាប់កំណត់រចនាសម្ព័ន្ធតារាង (columns, types)
use Illuminate\Support\Facades\Schema; // ប្រើសម្រាប់បង្កើត/លុប/កែប្រែតារាងក្នុង database

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // $table->id() = បង្កើត column ឈ្មោះ 'id' ជា primary key, auto-increment (លេខកើនស្វ័យប្រវត្តិ), type BIGINT UNSIGNED
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('sku')->unique()->nullable();
            $table->string('model')->nullable();
            $table->string('image')->nullable();
            $table->string('color')->nullable();
            $table->decimal('price', 10, 2);
            $table->integer('quantity')->default(0);
            $table->unsignedTinyInteger('stock_status_id')->default(1);
            $table->unsignedBigInteger('manufacturer_id')->nullable();
            $table->unsignedTinyInteger('tax_class_id')->nullable();
            $table->decimal('weight', 8, 2)->nullable();
            $table->decimal('length', 8, 2)->nullable();
            $table->decimal('width', 8, 2)->nullable();
            $table->decimal('height', 8, 2)->nullable();
            $table->integer('minimum')->default(1);
            $table->decimal('rating', 2, 1)->default(0);
            $table->integer('sort_order')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
