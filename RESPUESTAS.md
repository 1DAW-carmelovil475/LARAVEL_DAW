# RESPUESTAS

## Bloque 1
**1.1** Un proyecto nuevo crea `users`, `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs` y la propia `migrations`. Esta tiene `id`, `migration` (nombre del archivo) y `batch`. `batch` agrupa las migraciones ejecutadas en un mismo `migrate`, y `rollback` revierte el último lote completo.

**1.2** La clase anónima (`return new class extends Migration`) evita colisiones de nombres de clase entre migraciones (dos migraciones con el mismo nombre en fechas distintas romperían PHP) y no obliga a inventar nombres únicos: Laravel identifica la migración por el nombre del archivo.

**1.3** Al hacer `rollback` desaparecen `editoriales` y `generos`, porque se ejecutaron en el mismo lote.
- `rollback`: revierte el último lote (o `--step=N` migraciones).
- `reset`: revierte todas las migraciones ejecutando sus `down()`.
- `refresh`: `reset` + `migrate`.
- `fresh`: borra todas las tablas y migra de nuevo. **No ejecuta nunca `down()`.**

**1.4** Con `dropIfExists('genero')` la tabla `generos` no se borra (no existe `genero`, no da error), pero el registro de `migrations` sí se elimina. Al volver a migrar falla con "table already exists". En equipo, un `down()` roto deja la BD y el historial desincronizados, rompe despliegues y rollbacks de otros compañeros y obliga a arreglar a mano.

## Bloque 2
**2.1** `isbn` es `string` porque es un identificador, no un número con el que se opere: puede llevar ceros a la izquierda, guiones o una `X` (ISBN-10) y no debe perder formato. `precio` es `decimal` porque almacena valores exactos; `float` usa binario aproximado y acumula errores de redondeo en importes.

**2.2** `softDeletes()` añade `deleted_at` (timestamp nullable). En `socios` conviene conservar el historial (préstamos, sanciones) aunque el socio se dé de baja; un género es dato de catálogo sin historial propio y borrarlo de verdad es aceptable.

**2.3** Nombres por defecto: `libros_titulo_index` y `autores_apellidos_nombre_index`. El índice compuesto ayuda en consultas por `apellidos` o por `apellidos` + `nombre` (prefijo izquierdo); no ayuda en consultas solo por `nombre`.

**2.4** Errores: (1) `->unique` sin paréntesis (no aplica el índice), (2) `->default()` sin argumento, (3) el `down()` borra `sala` en vez de `salas`.

## Bloque 3
**3.1**
1. `constrained()` deduce la tabla pluralizando el nombre de columna en inglés: `user_id` → `users`, pero `autor_id` → `autors` y `editorial_id` → `editorials`, que no existen; por eso se indica la tabla.
2. `nullable()` después de `constrained()` se aplica a la definición de la clave foránea y no a la columna, así que la columna sigue siendo NOT NULL. Debe ir antes: `foreignId(...)->nullable()->constrained(...)`.
3. Laravel ejecuta las migraciones por orden alfabético del nombre de archivo (el prefijo de fecha). La clave foránea exige que la tabla referenciada ya exista, así que `autores` debe tener fecha anterior.
4. Editar una migración ya ejecutada no vuelve a ejecutarla: otros entornos (compañeros, producción) no recibirían el cambio y los esquemas divergerían; solo se puede aplicar con `migrate:fresh`, que destruye los datos. Fuera de local, los cambios van en migraciones nuevas.

**3.2** La clave primaria compuesta evita filas duplicadas (el mismo libro asignado dos veces al mismo género). El borrado en cascada tiene sentido porque una fila de la pivote carece de significado si desaparece el libro o el género.

**3.3** `foreignIdFor(Socio::class)` genera la columna `socio_id`.

## Bloque 4
**4.1** Las filas existentes no tienen valor para la nueva columna: si fuera NOT NULL sin `default`, la migración fallaría (o se rellenaría con un valor arbitrario). Por eso `nullable()` o `default()`.

**4.3** Con `->string('telefono', 20)->change()` la columna se redefine con solo lo indicado: se pierde `nullable()` y pasa a ser NOT NULL, así que guardar un socio sin teléfono falla. Desde Laravel 11, `change()` exige repetir todos los modificadores que se quieran conservar (`->nullable()`).

**4.4** La columna vuelve pero **los datos no**: el `down()` solo recrea la estructura. Una migración que elimina datos no es realmente reversible. Antes de un `dropColumn` en producción: copia de seguridad, o copiar los datos a otra tabla/columna, y retirar la columna en un despliegue posterior cuando se confirme que ya no se usa.

**4.5** En MySQL/MariaDB, borrar la columna sin quitar antes la clave foránea da un error del tipo *"Cannot drop column 'grupo_id': needed in a foreign key constraint 'socios_grupo_id_foreign'"* (MySQL 8, errno 1828; en MariaDB suele aparecer 1553). El atajo es `dropConstrainedForeignId('grupo_id')`.

## Bloque 5
**5.1** El query builder no toca los timestamps, que solo gestiona Eloquent. Se arregla añadiendo `'created_at' => now(), 'updated_at' => now()` a cada fila.

**5.2** `db:seed` ejecuta los seeders con los modelos "desprotegidos" (`Model::unguarded`), por lo que la asignación masiva no está limitada. En un controlador sí se aplica la protección: sin `$fillable`/`#[Fillable]` los atributos se descartan o lanza `MassAssignmentException`.

**5.3** Al repetir el seeder aparece un error de duplicado (`Duplicate entry ... for key 'generos_nombre_unique'`). `firstOrCreate` lanza 1 `SELECT` por género y un `INSERT` si no existe: hasta 16 consultas (8 la segunda vez). `upsert` lanza **1** consulta para los 8.

**5.5** `WithoutModelEvents` desactiva los eventos de modelo durante el seeding (observers, listeners como envío de correos, generación de slugs...). Conviene quitarlo si los datos sembrados dependen de esos eventos. Con `APP_ENV=production`, `db:seed` pide confirmación; `--force` la omite y ejecuta sin preguntar.
