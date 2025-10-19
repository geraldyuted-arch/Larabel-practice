<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Categoria;
use App\Models\Producto;

class ProductoFactory extends Factory
{
    protected $model = Producto::class;

    public function definition(): array
    {
        return [
            'nombre'       => $this->faker->unique()->words(3, true),
            'sku'          => strtoupper($this->faker->unique()->bothify('SKU-#####')),
            'precio'       => $this->faker->randomFloat(2, 1, 500),
            'stock'        => $this->faker->numberBetween(0, 200),
            'categoria_id' => Categoria::factory(), // ✅ Relación con categoría
            'activo'       => $this->faker->boolean(90), // ✅ 90% probabilidad de true
        ];
    }
}
