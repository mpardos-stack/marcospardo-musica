<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CancionesTest extends TestCase
{
    use RefreshDatabase;

    public function test_los_tres_niveles_listan_las_canciones_iniciales(): void
    {
        foreach (['nivel1', 'nivel2', 'nivel3'] as $nivel) {
            $this->getJson("/{$nivel}/canciones")
                ->assertOk()
                ->assertJsonCount(6);
        }
    }

    public function test_sql_directo_filtra_con_bindings_y_calcula_estadisticas(): void
    {
        $this->getJson('/nivel1/canciones/filtro/Alba%20Serrano')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.titulo', 'Niebla en la estación');

        $this->getJson('/nivel1/canciones/filtro/'.rawurlencode("' OR 1=1 --"))
            ->assertOk()
            ->assertExactJson([]);

        $stats = $this->getJson('/nivel1/canciones/stats')
            ->assertOk()
            ->assertJsonPath('total', 6);

        $this->assertEqualsWithDelta(4768.3333, (float) $stats->json('media_reproducciones'), 0.001);
    }

    public function test_query_builder_busca_y_devuelve_agregaciones(): void
    {
        $this->getJson('/nivel2/canciones/buscar/Niebla')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.artista', 'Alba Serrano');

        $this->getJson('/nivel2/stats')
            ->assertOk()
            ->assertJsonPath('total', 6)
            ->assertJsonPath('maximo', 7420)
            ->assertJsonPath('minimo', 2710);
    }

    public function test_sql_y_query_builder_pueden_insertar_actualizar_y_eliminar(): void
    {
        $this->getJson('/nivel1/canciones/insertar')
            ->assertCreated()
            ->assertJsonPath('mensaje', 'Canción insertada');
        $sqlId = $this->getJson('/nivel1/canciones')
            ->assertJsonCount(7)
            ->json('6.id');

        $this->getJson("/nivel1/canciones/actualizar/{$sqlId}/8000")
            ->assertOk()
            ->assertJsonPath('actualizadas', 1);
        $this->getJson("/nivel1/canciones/eliminar/{$sqlId}")
            ->assertOk()
            ->assertJsonPath('eliminadas', 1);

        $this->getJson('/nivel2/canciones/insertar')
            ->assertCreated()
            ->assertJsonPath('insertada', true);
        $builderId = $this->getJson('/nivel2/canciones')
            ->assertJsonCount(7)
            ->json('6.id');

        $this->getJson("/nivel2/canciones/actualizar/{$builderId}/9000")
            ->assertOk()
            ->assertJsonPath('actualizadas', 1);
        $this->getJson("/nivel2/canciones/eliminar/{$builderId}")
            ->assertOk()
            ->assertJsonPath('eliminadas', 1);
    }

    public function test_eloquent_crea_actualiza_y_elimina_canciones(): void
    {
        $creada = $this->getJson('/nivel3/canciones/insertar')
            ->assertCreated()
            ->assertJsonPath('reproducciones', 1520);
        $id = $creada->json('id');

        $this->getJson("/nivel3/canciones/actualizar/{$id}")
            ->assertOk()
            ->assertJsonPath('reproducciones', 1521);

        $this->getJson("/nivel3/canciones/{$id}")
            ->assertOk()
            ->assertJsonPath('titulo', 'Viento de vuelta');

        $this->getJson("/nivel3/canciones/eliminar/{$id}")
            ->assertOk()
            ->assertJsonPath('mensaje', 'Canción eliminada');

        $this->getJson('/nivel3/canciones/99999')
            ->assertNotFound()
            ->assertJsonPath('mensaje', 'Canción no encontrada');
    }
}
