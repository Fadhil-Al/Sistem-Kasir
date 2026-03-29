<?php

namespace Database\Factories;

use App\Models\Produk;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Produk>
 */
class ProdukFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_produk' => fake()->word(),
            'harga' => fake()->numberBetween(10000, 100000),
            'kategori' => fake()->randomElement(['makanan', 'minuman']),
            'image' => fake()->image(),
            'deskripsi' => fake()->sentence()
        ];
    }
}
