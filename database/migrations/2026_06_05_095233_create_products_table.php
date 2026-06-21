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
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // Identitas Produk
            $table->string('sku')->unique();
            $table->string('name');
            $table->string('category');
            $table->string('brand')->nullable();

            // Harga (Beli & Jual untuk Margin)
            $table->decimal('buy_price', 12, 2);
            $table->decimal('sell_price', 12, 2);

            // Satuan & Status
            $table->string('unit'); // kg, liter, pcs
            $table->boolean('is_active')->default(true); // Status aktif/nonaktif

            // Foto Produk
            $table->string('image_url')->nullable();

            $table->timestamps();
        });
}
};
