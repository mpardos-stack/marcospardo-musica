<?php

use App\Models\Cancion;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('nivel1')->group(function () {
    Route::get('/canciones/duracion-maxima/{segundos}', function (string $segundos) {
        $canciones = DB::select(
            'SELECT * FROM canciones WHERE duracion_seg <= ? ORDER BY duracion_seg ASC',
            [$segundos]
        );

        return response()->json($canciones);
    })->whereNumber('segundos');

    Route::get('/canciones/stats', function () {
        $stats = DB::select(
            'SELECT COUNT(*) AS total, AVG(reproducciones) AS media_reproducciones FROM canciones'
        );

        return response()->json($stats[0]);
    });

    Route::get('/canciones/filtro/{artista}', function (string $artista) {
        $canciones = DB::select('SELECT * FROM canciones WHERE artista = ?', [$artista]);

        return response()->json($canciones);
    });

    Route::get('/canciones/insertar', function () {
        $ahora = now();

        DB::insert(
            'INSERT INTO canciones (titulo, artista, album, duracion_seg, reproducciones, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?)',
            ['Otra oportunidad', 'Clara Beltrán', 'Tardes abiertas', 205, 1840, $ahora, $ahora]
        );

        return response()->json(['mensaje' => 'Canción insertada'], 201);
    });

    Route::get('/canciones/actualizar/{id}/{reproducciones}', function (string $id, string $reproducciones) {
        $actualizadas = DB::update(
            'UPDATE canciones SET reproducciones = ?, updated_at = ? WHERE id = ?',
            [$reproducciones, now(), $id]
        );

        return response()->json(['actualizadas' => $actualizadas]);
    })->whereNumber(['id', 'reproducciones']);

    Route::get('/canciones/eliminar/{id}', function (string $id) {
        $eliminadas = DB::delete('DELETE FROM canciones WHERE id = ?', [$id]);

        return response()->json(['eliminadas' => $eliminadas]);
    })->whereNumber('id');

    Route::get('/canciones/{id}', function (string $id) {
        $canciones = DB::select('SELECT * FROM canciones WHERE id = ?', [$id]);

        if (count($canciones) === 0) {
            return response()->json(['mensaje' => 'Canción no encontrada'], 404);
        }

        return response()->json($canciones[0]);
    })->whereNumber('id');

    Route::get('/canciones', function () {
        return response()->json(DB::select('SELECT * FROM canciones ORDER BY id'));
    });
});

Route::prefix('nivel2')->group(function () {
    Route::get('/canciones/duracion-maxima/{segundos}', function (string $segundos) {
        $canciones = DB::table('canciones')
            ->where('duracion_seg', '<=', $segundos)
            ->orderBy('duracion_seg')
            ->get();

        return response()->json($canciones);
    })->whereNumber('segundos');

    Route::get('/stats', function () {
        $stats = DB::table('canciones')
            ->selectRaw('COUNT(*) AS total, AVG(reproducciones) AS media, MAX(reproducciones) AS maximo, MIN(reproducciones) AS minimo')
            ->first();

        return response()->json($stats);
    });

    Route::get('/canciones/buscar/{texto}', function (string $texto) {
        $canciones = DB::table('canciones')
            ->where(function ($consulta) use ($texto) {
                $consulta->where('titulo', 'like', "%{$texto}%")
                    ->orWhere('artista', 'like', "%{$texto}%")
                    ->orWhere('album', 'like', "%{$texto}%");
            })
            ->get();

        return response()->json($canciones);
    });

    Route::get('/canciones/filtro/{artista}', function (string $artista) {
        $canciones = DB::table('canciones')->where('artista', $artista)->get();

        return response()->json($canciones);
    });

    Route::get('/canciones/insertar', function () {
        $ahora = now();
        $insertada = DB::table('canciones')->insert([
            'titulo' => 'Voces al norte',
            'artista' => 'Dani Fuentes',
            'album' => 'Pájaros de neón',
            'duracion_seg' => 232,
            'reproducciones' => 945,
            'created_at' => $ahora,
            'updated_at' => $ahora,
        ]);

        return response()->json(['insertada' => $insertada], 201);
    });

    Route::get('/canciones/actualizar/{id}/{reproducciones}', function (string $id, string $reproducciones) {
        $actualizadas = DB::table('canciones')
            ->where('id', $id)
            ->update([
                'reproducciones' => $reproducciones,
                'updated_at' => now(),
            ]);

        return response()->json(['actualizadas' => $actualizadas]);
    })->whereNumber(['id', 'reproducciones']);

    Route::get('/canciones/eliminar/{id}', function (string $id) {
        $eliminadas = DB::table('canciones')->where('id', $id)->delete();

        return response()->json(['eliminadas' => $eliminadas]);
    })->whereNumber('id');

    Route::get('/canciones/{id}', function (string $id) {
        $cancion = DB::table('canciones')->where('id', $id)->first();

        if ($cancion === null) {
            return response()->json(['mensaje' => 'Canción no encontrada'], 404);
        }

        return response()->json($cancion);
    })->whereNumber('id');

    Route::get('/canciones', function () {
        return response()->json(DB::table('canciones')->orderBy('id')->get());
    });
});

Route::prefix('nivel3')->group(function () {
    Route::get('/canciones/insertar', function () {
        $cancion = Cancion::create([
            'titulo' => 'Viento de vuelta',
            'artista' => 'Mara Ríos',
            'album' => 'Punto de partida',
            'duracion_seg' => 219,
            'reproducciones' => 1520,
        ]);

        return response()->json($cancion, 201);
    });

    Route::get('/canciones/actualizar/{id}', function (string $id) {
        $cancion = Cancion::find($id);

        if ($cancion === null) {
            return response()->json(['mensaje' => 'Canción no encontrada'], 404);
        }

        $cancion->reproducciones++;
        $cancion->save();

        return response()->json($cancion);
    })->whereNumber('id');

    Route::get('/canciones/eliminar/{id}', function (string $id) {
        $cancion = Cancion::find($id);

        if ($cancion === null) {
            return response()->json(['mensaje' => 'Canción no encontrada'], 404);
        }

        $cancion->delete();

        return response()->json(['mensaje' => 'Canción eliminada']);
    })->whereNumber('id');

    Route::get('/canciones/filtro/{artista}', function (string $artista) {
        $canciones = Cancion::where('artista', $artista)->get();

        return response()->json($canciones);
    });

    Route::get('/canciones/{id}', function (string $id) {
        try {
            $cancion = Cancion::findOrFail($id);
        } catch (ModelNotFoundException) {
            return response()->json(['mensaje' => 'Canción no encontrada'], 404);
        }

        return response()->json($cancion);
    })->whereNumber('id');

    Route::get('/canciones', function () {
        return response()->json(Cancion::all());
    });
});
