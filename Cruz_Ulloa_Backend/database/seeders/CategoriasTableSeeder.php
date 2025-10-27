<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CategoriasTableSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        $rows = [
            ['descripcion' => 'Bebidas', 'estado' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Snacks', 'estado' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Lácteos', 'estado' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Aseo Personal', 'estado' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Limpieza del Hogar', 'estado' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Verduras y Frutas', 'estado' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Carnes y Embutidos', 'estado' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Panadería', 'estado' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Tecnología', 'estado' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Mascotas', 'estado' => 1, 'created_at' => $now, 'updated_at' => $now],
        ];

        // Inserta sin duplicar (si ya existe, lo ignora)
        DB::table('categorias')->insertOrIgnore($rows);
    }
}
