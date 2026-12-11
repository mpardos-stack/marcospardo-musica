# Música

Proyecto de Laravel 12 para practicar SQL directo, Query Builder y Eloquent con canciones.

## Preparación

1. Instalar dependencias:

   ```bash
   composer install
   ```

2. Crear la base de datos `musica_marcospardo` en MySQL.
3. Copiar `.env.example` a `.env` y configurar los datos de conexión a MySQL.
4. Generar la clave y ejecutar las migraciones:

   ```bash
   php artisan key:generate
   php artisan migrate
   ```

La migración crea la tabla `canciones` y añade seis registros inventados.

## Rutas

Todas las rutas devuelven JSON. Sustituye `{id}`, `{artista}`, `{segundos}` y `{texto}` por sus valores.

### Nivel 1: SQL directo

- `GET /nivel1/canciones`
- `GET /nivel1/canciones/{id}`
- `GET /nivel1/canciones/filtro/{artista}`
- `GET /nivel1/canciones/duracion-maxima/{segundos}`
- `GET /nivel1/canciones/stats`
- `GET /nivel1/canciones/insertar`
- `GET /nivel1/canciones/actualizar/{id}/{reproducciones}`
- `GET /nivel1/canciones/eliminar/{id}`

### Nivel 2: Query Builder

- `GET /nivel2/canciones`
- `GET /nivel2/canciones/{id}`
- `GET /nivel2/canciones/filtro/{artista}`
- `GET /nivel2/canciones/duracion-maxima/{segundos}`
- `GET /nivel2/stats`
- `GET /nivel2/canciones/buscar/{texto}`
- `GET /nivel2/canciones/insertar`
- `GET /nivel2/canciones/actualizar/{id}/{reproducciones}`
- `GET /nivel2/canciones/eliminar/{id}`

### Nivel 3: Eloquent

- `GET /nivel3/canciones`
- `GET /nivel3/canciones/{id}`
- `GET /nivel3/canciones/filtro/{artista}`
- `GET /nivel3/canciones/insertar`
- `GET /nivel3/canciones/actualizar/{id}`
- `GET /nivel3/canciones/eliminar/{id}`

La tabla de canciones no tiene un campo de precio, así que el filtro equivalente a “baratos” devuelve canciones cuya duración no supera los segundos indicados.

## Comparación

| Aspecto | Nivel 1: SQL directo | Nivel 2: Query Builder | Nivel 3: Eloquent |
| --- | --- | --- | --- |
| Líneas para listar | Una consulta `DB::select(...)` | Una cadena `DB::table(...)->get()` | Una llamada `Cancion::all()` |
| ¿Hay que escribir SQL? | Sí | No | No |
| ¿Qué devuelve? | Array de objetos `stdClass` | Colección de objetos `stdClass` | Colección de modelos `Cancion` |
| ¿Cuál me resulta más legible? | Es claro para ver la consulta, pero es más largo | Es fácil de seguir para filtrar | Es el más claro cuando trabajo con canciones como objetos |
| ¿Cuál usaría en un proyecto real? | Para consultas SQL muy concretas | Para consultas y listados sencillos | Eloquent, porque relaciona las consultas con el modelo |

## Pruebas

```bash
php artisan test
```
