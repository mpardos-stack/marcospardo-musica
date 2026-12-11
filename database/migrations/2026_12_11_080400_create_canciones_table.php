<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('canciones', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('artista');
            $table->string('album');
            $table->unsignedInteger('duracion_seg');
            $table->unsignedInteger('reproducciones');
            $table->timestamps();
        });

        $ahora = now();

        DB::table('canciones')->insert([
            [
                'titulo' => 'Niebla en la estación',
                'artista' => 'Alba Serrano',
                'album' => 'Kilómetros de vuelta',
                'duracion_seg' => 214,
                'reproducciones' => 3850,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            [
                'titulo' => 'Bajo la lluvia de abril',
                'artista' => 'Leo Montalvo',
                'album' => 'Días de papel',
                'duracion_seg' => 187,
                'reproducciones' => 5290,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            [
                'titulo' => 'Mapa de sal',
                'artista' => 'Vera Campos',
                'album' => 'Casa frente al mar',
                'duracion_seg' => 243,
                'reproducciones' => 2710,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            [
                'titulo' => 'Domingo sin prisa',
                'artista' => 'Nico Valdés',
                'album' => 'Las horas claras',
                'duracion_seg' => 198,
                'reproducciones' => 7420,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            [
                'titulo' => 'Faros encendidos',
                'artista' => 'Irene Soler',
                'album' => 'Kilómetros de vuelta',
                'duracion_seg' => 226,
                'reproducciones' => 3160,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
            [
                'titulo' => 'La última terraza',
                'artista' => 'Bruno Alcázar',
                'album' => 'Ciudad pequeña',
                'duracion_seg' => 175,
                'reproducciones' => 6180,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('canciones');
    }
};
