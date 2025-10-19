<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

class ProductoApiTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function puede_crear_un_producto()
    {
        $categoria = Categoria::factory()->create();

        $response = $this->postJson('/api/guardar-producto', [
            'nombre' => 'Producto de prueba',
            'precio' => 99.99,
            'sku' => 'ABC123',
            'stock' => 10,
            'categoria_id' => $categoria->id,
        ]);

        $response->assertStatus(201)
                 ->assertJsonFragment(['nombre' => 'Producto de prueba']);

        $this->assertDatabaseHas('productos', ['sku' => 'ABC123']);
    }

    #[Test]
    public function no_puede_crear_producto_sin_datos_requeridos()
    {
        $response = $this->postJson('/api/guardar-producto', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors([
                     'nombre',
                     'precio',
                     'sku',
                     'stock',
                     'categoria_id'
                 ]);
    }

    #[Test]
    public function puede_obtener_lista_de_productos()
    {
        Producto::factory()->count(2)->create();

        $response = $this->getJson('/api/todos-los-productos');

        $response->assertStatus(200);
        $this->assertCount(2, $response->json('data'));
    }
}