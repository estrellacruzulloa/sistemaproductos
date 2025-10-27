<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProductosTableSeeder extends Seeder
{
    public function run()
    {
        // Evita insertar duplicados: si ya hay productos, no hacemos nada.
        if (DB::table('productos')->count() > 0) {
            return;
        }

        $now = Carbon::now();

        $rows = [
            // Bebidas (categoria_id = 1)
            ['descripcion' => 'Sprite 500ml', 'precio' => 3.20, 'cantidad' => 120, 'estado' => 1, 'categoria_id' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Fanta Naranja 500ml', 'precio' => 3.20, 'cantidad' => 90, 'estado' => 1, 'categoria_id' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Jugo Del Valle 1L', 'precio' => 6.50, 'cantidad' => 50, 'estado' => 1, 'categoria_id' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Red Bull 250ml', 'precio' => 9.00, 'cantidad' => 30, 'estado' => 1, 'categoria_id' => 1, 'created_at' => $now, 'updated_at' => $now],

            // Snacks (categoria_id = 2)
            ['descripcion' => 'Snack Mix 150g', 'precio' => 7.00, 'cantidad' => 45, 'estado' => 1, 'categoria_id' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Galletas Saltín Noel 150g', 'precio' => 3.50, 'cantidad' => 70, 'estado' => 1, 'categoria_id' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Pretzels 120g', 'precio' => 4.20, 'cantidad' => 40, 'estado' => 1, 'categoria_id' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Barra de Chocolate 90g', 'precio' => 2.80, 'cantidad' => 110, 'estado' => 1, 'categoria_id' => 2, 'created_at' => $now, 'updated_at' => $now],

            // Lácteos (categoria_id = 3)
            ['descripcion' => 'Mantequilla 200g', 'precio' => 8.50, 'cantidad' => 35, 'estado' => 1, 'categoria_id' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Crema de Leche 200ml', 'precio' => 4.50, 'cantidad' => 55, 'estado' => 1, 'categoria_id' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Queso Mozzarella 400g', 'precio' => 18.00, 'cantidad' => 22, 'estado' => 1, 'categoria_id' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Kefir Natural 500ml', 'precio' => 7.50, 'cantidad' => 28, 'estado' => 1, 'categoria_id' => 3, 'created_at' => $now, 'updated_at' => $now],

            // Aseo Personal (categoria_id = 4)
            ['descripcion' => 'Pasta Dental Colgate 90g', 'precio' => 5.50, 'cantidad' => 80, 'estado' => 1, 'categoria_id' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Cotonetes 100un', 'precio' => 2.20, 'cantidad' => 150, 'estado' => 1, 'categoria_id' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Cepillo Dental Adulto', 'precio' => 3.80, 'cantidad' => 60, 'estado' => 1, 'categoria_id' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Crema Corporal Nivea 200ml', 'precio' => 14.00, 'cantidad' => 30, 'estado' => 1, 'categoria_id' => 4, 'created_at' => $now, 'updated_at' => $now],

            // Limpieza del Hogar (categoria_id = 5)
            ['descripcion' => 'Esponja Multiuso 3un', 'precio' => 3.00, 'cantidad' => 90, 'estado' => 1, 'categoria_id' => 5, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Suavizante Ensueño 1L', 'precio' => 9.50, 'cantidad' => 35, 'estado' => 1, 'categoria_id' => 5, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Limpiador Piso 2L', 'precio' => 10.00, 'cantidad' => 28, 'estado' => 1, 'categoria_id' => 5, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Bolsas Basura 50L 20un', 'precio' => 12.00, 'cantidad' => 40, 'estado' => 1, 'categoria_id' => 5, 'created_at' => $now, 'updated_at' => $now],

            // Verduras y Frutas (categoria_id = 6)
            ['descripcion' => 'Naranja (kg)', 'precio' => 2.20, 'cantidad' => 70, 'estado' => 1, 'categoria_id' => 6, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Pepino (unidad)', 'precio' => 0.90, 'cantidad' => 120, 'estado' => 1, 'categoria_id' => 6, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Cebolla (kg)', 'precio' => 1.80, 'cantidad' => 85, 'estado' => 1, 'categoria_id' => 6, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Ajo (bolsa 100g)', 'precio' => 1.50, 'cantidad' => 60, 'estado' => 1, 'categoria_id' => 6, 'created_at' => $now, 'updated_at' => $now],

            // Carnes y Embutidos (categoria_id = 7)
            ['descripcion' => 'Carne Molida Res (kg)', 'precio' => 16.00, 'cantidad' => 30, 'estado' => 1, 'categoria_id' => 7, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Chuleta de Cerdo (kg)', 'precio' => 14.00, 'cantidad' => 18, 'estado' => 1, 'categoria_id' => 7, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Pavo Porciones 1kg', 'precio' => 13.50, 'cantidad' => 12, 'estado' => 1, 'categoria_id' => 7, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Salchicha Viena 1kg', 'precio' => 7.50, 'cantidad' => 25, 'estado' => 1, 'categoria_id' => 7, 'created_at' => $now, 'updated_at' => $now],

            // Panadería (categoria_id = 8)
            ['descripcion' => 'Croissant (unidad)', 'precio' => 1.20, 'cantidad' => 90, 'estado' => 1, 'categoria_id' => 8, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Baguette 400g', 'precio' => 2.20, 'cantidad' => 60, 'estado' => 1, 'categoria_id' => 8, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Muffin Chocolate', 'precio' => 2.80, 'cantidad' => 45, 'estado' => 1, 'categoria_id' => 8, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Rosca Dulce 500g', 'precio' => 6.00, 'cantidad' => 20, 'estado' => 1, 'categoria_id' => 8, 'created_at' => $now, 'updated_at' => $now],

            // Tecnología (categoria_id = 9)
            ['descripcion' => 'Memoria USB 16GB', 'precio' => 35.00, 'cantidad' => 25, 'estado' => 1, 'categoria_id' => 9, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Power Bank 10000mAh', 'precio' => 55.00, 'cantidad' => 18, 'estado' => 1, 'categoria_id' => 9, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Adaptador USB-C a USB-A', 'precio' => 10.00, 'cantidad' => 40, 'estado' => 1, 'categoria_id' => 9, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Soporte para Celular', 'precio' => 8.50, 'cantidad' => 60, 'estado' => 1, 'categoria_id' => 9, 'created_at' => $now, 'updated_at' => $now],

            // Mascotas (categoria_id = 10)
            ['descripcion' => 'Croquetas Puppy 2kg', 'precio' => 28.00, 'cantidad' => 30, 'estado' => 1, 'categoria_id' => 10, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Galletas Snack para Perro 200g', 'precio' => 6.00, 'cantidad' => 45, 'estado' => 1, 'categoria_id' => 10, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Collar Ajustable para Perro', 'precio' => 12.00, 'cantidad' => 20, 'estado' => 1, 'categoria_id' => 10, 'created_at' => $now, 'updated_at' => $now],
            ['descripcion' => 'Juguete Pelota para Perro', 'precio' => 5.00, 'cantidad' => 50, 'estado' => 1, 'categoria_id' => 10, 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('productos')->insert($rows);
    }
}
