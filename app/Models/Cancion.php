<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cancion extends Model
{
    protected $table = 'canciones';

    protected $fillable = [
        'titulo',
        'artista',
        'album',
        'duracion_seg',
        'reproducciones',
    ];

    protected $casts = [
        'duracion_seg' => 'integer',
        'reproducciones' => 'integer',
    ];
}
