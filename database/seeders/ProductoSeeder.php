<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            ['nombre' => 'Taladro Percutor 500W',        'categoria' => 'Herramienta',   'precio' => 850,  'stock' => 12, 'descripcion' => 'Taladro industrial'],
            ['nombre' => 'Cable THW 12 AWG (m)',          'categoria' => 'Electricidad',  'precio' => 28,   'stock' => 340,'descripcion' => 'Cable eléctrico por metro'],
            ['nombre' => 'Tubo PVC 1/2" x 6m',           'categoria' => 'Plomería',      'precio' => 95,   'stock' => 4,  'descripcion' => 'Tubo para agua fría'],
            ['nombre' => 'Pintura Látex Blanca (gl)',     'categoria' => 'Pintura',       'precio' => 320,  'stock' => 22, 'descripcion' => 'Pintura interior/exterior'],
            ['nombre' => 'Broca para Concreto 3/8"',      'categoria' => 'Herramienta',   'precio' => 65,   'stock' => 3,  'descripcion' => 'Broca SDS plus'],
            ['nombre' => 'Interruptor Termomagnético 20A','categoria' => 'Electricidad',  'precio' => 185,  'stock' => 18, 'descripcion' => 'Breaker residencial'],
            ['nombre' => 'Llave de Paso 3/4"',            'categoria' => 'Plomería',      'precio' => 75,   'stock' => 0,  'descripcion' => 'Válvula de esfera'],
            ['nombre' => 'Sellador Acrílico 300ml',       'categoria' => 'Pintura',       'precio' => 45,   'stock' => 35, 'descripcion' => 'Sellador para grietas'],
            ['nombre' => 'Casco Seguridad Clase A',       'categoria' => 'Seguridad',     'precio' => 120,  'stock' => 8,  'descripcion' => 'Casco tipo sombrero'],
            ['nombre' => 'Flexómetro Stanley 5m',         'categoria' => 'Herramienta',   'precio' => 95,   'stock' => 25, 'descripcion' => 'Cinta métrica retráctil'],
        ];

        foreach ($productos as $p) {
            Producto::create($p);
        }
    }
}