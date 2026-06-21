<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'name',
        'category',
        'brand',
        'buy_price',  // Menggantikan 'price' lama untuk harga modal
        'sell_price', // Tambahan untuk harga jual ke pelanggan
        'unit',
        'is_active',  // Memenuhi syarat fitur status produk
        'image_url'   // Memenuhi syarat fitur upload foto
    ];

    public function index()
{
    return response()->json(Product::paginate(20));
}

public function scopeActive($query)
{
    return $query->where('is_active', true);
}


}
