<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $products = [
            'Beras Ramos 5kg',
            'Beras Premium 10kg',
            'Minyak Goreng 1L',
            'Gula Pasir 1kg',
            'Tepung Terigu 1kg',
            'Telur Ayam 1kg',
            'Mie Instan Goreng',
            'Mie Instan Soto',
            'Kopi Bubuk 200gr',
            'Teh Celup',
            'Susu Kental Manis',
            'Kecap Manis',
            'Saus Sambal',
            'Garam Dapur',
            'Sabun Cuci Piring',
            'Detergen 800gr',
            'Air Mineral 600ml',
            'Air Mineral 1.5L',
            'Biskuit Kaleng',
            'Margarin 200gr',
        ];

        return [
            'name' => fake()->randomElement($products),
            'description' => fake()->sentence(),
            'price' => fake()->numberBetween(5000, 150000),
            'stock' => fake()->numberBetween(10, 200),
        ];
    }
}
