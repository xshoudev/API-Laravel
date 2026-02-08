<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    // Especificamos el modelo al que corresponde esta factory
    protected $model = \App\Models\Product::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Factory hecho con el fin de hacer pruebas con datos fake para los productos
        return [
           'name' => $this->faker->word(), 
           'description' => $this->faker->sentence(),
           'price' => $this->faker->randomFloat(2, 1, 500),
        ];
    }
}
