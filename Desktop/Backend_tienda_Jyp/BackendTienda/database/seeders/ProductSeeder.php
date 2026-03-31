<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Periféricos (1)
            [
                'nombre' => 'Teclado Mecánico RGB',
                'descripcion' => 'Teclado mecánico de alta gama con iluminación RGB, switches hot-swap y programable. Ideal para gaming y programación.',
                'precio' => 120.50,
                'stock' => 25,
                'imagen_url' => 'https://via.placeholder.com/300x200?text=Teclado+Mecanico',
                'categoria_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Mouse Inalámbrico Pro',
                'descripcion' => 'Ratón inalámbrico con sensor óptico de alta precisión, 2400 DPI, batería de larga duración. Perfecto para oficina y gaming.',
                'precio' => 45.99,
                'stock' => 50,
                'imagen_url' => 'https://via.placeholder.com/300x200?text=Mouse+Inalambrico',
                'categoria_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Auriculares Inalámbricos',
                'descripcion' => 'Auriculares Bluetooth de calidad premium con cancelación de ruido, micrófono integrado y hasta 30 horas de batería.',
                'precio' => 199.99,
                'stock' => 15,
                'imagen_url' => 'https://via.placeholder.com/300x200?text=Auriculares',
                'categoria_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Componentes (2)
            [
                'nombre' => 'GPU RTX 4070',
                'descripcion' => 'Tarjeta gráfica NVIDIA RTX 4070 con 12GB de memoria GDDR6X. Excelente para gaming en 4K y rendering profesional.',
                'precio' => 599.99,
                'stock' => 8,
                'imagen_url' => 'https://via.placeholder.com/300x200?text=GPU+RTX',
                'categoria_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Procesador Intel i7-13700K',
                'descripcion' => 'CPU Intel de 13ª generación con 16 núcleos (8P+8E), ideal para gaming, renderizado y productividad.',
                'precio' => 399.99,
                'stock' => 12,
                'imagen_url' => 'https://via.placeholder.com/300x200?text=CPU+Intel',
                'categoria_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'RAM DDR5 32GB',
                'descripcion' => 'Memoria RAM DDR5 de 32GB (2x16GB) a 5600MHz. Compatible con placas base AM5 y LGA1700.',
                'precio' => 149.99,
                'stock' => 20,
                'imagen_url' => 'https://via.placeholder.com/300x200?text=RAM+DDR5',
                'categoria_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Accesorios (3)
            [
                'nombre' => 'Alfombrilla Gaming XXL',
                'descripcion' => 'Alfombrilla para ratón tamaño extra large (80x40cm) con base antideslizante y bordes reforzados. Ideal para mouse pad.',
                'precio' => 29.99,
                'stock' => 40,
                'imagen_url' => 'https://via.placeholder.com/300x200?text=Alfombrilla+Gaming',
                'categoria_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Soporte para Monitor',
                'descripcion' => 'Soporte elevador de monitor con almacenamiento integrado. Ajustable y resistente para monitores hasta 32 pulgadas.',
                'precio' => 54.50,
                'stock' => 30,
                'imagen_url' => 'https://via.placeholder.com/300x200?text=Soporte+Monitor',
                'categoria_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Monitores (4)
            [
                'nombre' => 'Monitor 4K 27 pulgadas',
                'descripcion' => 'Monitor UltraHD 4K de 27 pulgadas con panel IPS, 60Hz, HDR10 y puertos USB-C. Perfecto para edición y gaming.',
                'precio' => 449.99,
                'stock' => 10,
                'imagen_url' => 'https://via.placeholder.com/300x200?text=Monitor+4K',
                'categoria_id' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Monitor Gaming 240Hz',
                'descripcion' => 'Monitor 1080p de 24 pulgadas a 240Hz con tiempo de respuesta de 1ms. Ideal para competitivo FPS y esports.',
                'precio' => 279.99,
                'stock' => 18,
                'imagen_url' => 'https://via.placeholder.com/300x200?text=Monitor+Gaming',
                'categoria_id' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Cables y Conectores (5)
            [
                'nombre' => 'Cable HDMI 2.1',
                'descripcion' => 'Cable HDMI 2.1 de 2 metros que soporta 8K a 60Hz y 4K a 120Hz. Compatible con PS5, Xbox Series X y PC.',
                'precio' => 19.99,
                'stock' => 60,
                'imagen_url' => 'https://via.placeholder.com/300x200?text=Cable+HDMI',
                'categoria_id' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'Hub USB-C 7 puertos',
                'descripcion' => 'Concentrador USB-C multiusos con 3 puertos USB 3.0, 1 USB-C, 1 HDMI, 1 SD y lector de tarjetas microSD.',
                'precio' => 79.99,
                'stock' => 22,
                'imagen_url' => 'https://via.placeholder.com/300x200?text=Hub+USB',
                'categoria_id' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        Product::insert($products);
    }
}
