<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products');
            $table->string('sku')->unique();
            $table->string('color');
            $table->string('storage');
            $table->decimal('price', 10, 2);
            $table->unsignedInteger('stock')->default(0);
            $table->unique(['product_id','color','storage']);
            $table->timestamps();
        }); 
    }

   
    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
