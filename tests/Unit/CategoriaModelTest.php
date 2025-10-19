<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

class CategoriaModelTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function puede_crear_categoria_correctamente()
    {
        $categoria = Categoria::create([
            'nombre' => 'Ropa',
            'descripcion' => 'Categoría de ropa',
            'activa' => true,
        ]);

        $this->assertDatabaseHas('categorias', ['nombre' => 'Ropa']);
    }

    #[Test]
    public function valida_relacion_con_productos()
    {
        $categoria = Categoria::factory()->create();
        $producto = Producto::factory()->create(['categoria_id' => $categoria->id]);

        $this->assertTrue($categoria->productos->contains($producto));
    }

    #[Test]
    public function valida_fillable_del_modelo()
    {
        $categoria = new Categoria();

        $this->assertEquals(['nombre', 'descripcion', 'activa'], $categoria->getFillable());
    }
}