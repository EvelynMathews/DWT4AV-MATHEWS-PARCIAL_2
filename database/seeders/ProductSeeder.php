<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $collares = Category::where('slug', 'collares')->first();
        $brazaletes = Category::where('slug', 'brazaletes')->first();
        $aros = Category::where('slug', 'aros')->first();
        $anillos = Category::where('slug', 'anillos')->first();
        $destacados = Category::where('slug', 'destacados')->first();

        $products = [
            [
                'product' => [
                    'category_id' => $collares->id,
                    'sku' => 'COL-MED-001',
                    'name' => 'Collar Mediterráneo',
                    'short_description' => 'Plateado con detalles en azul marino',
                    'description' => 'Plateado con detalles en azul marino, inspirado en el mar Mediterráneo. Cada pieza refleja la belleza de las aguas del Mediterráneo con tonos azules profundos y detalles plateados.',
                    'price' => 89.00,
                    'cost_price' => 45.00,
                    'stock_quantity' => 15,
                    'min_stock' => 5,
                    'status' => 'Activo',
                    'weight' => 35.5,
                    'dimensions' => '45cm x 1.5cm x 0.5cm',
                    'material' => 'Plata 925, Esmalte azul',
                    'color' => 'Plateado, Azul marino',
                    'finish' => 'Pulido brillante',
                    'origin' => 'Artesanal, Barcelona',
                    'warranty_years' => 2,
                ],
                'images' => [
                    ['image_url' => 'assets/imgs/products/necklace/necklace-mediterraneo.webp', 'is_primary' => true, 'display_order' => 1],
                ],
            ],
            [
                'product' => [
                    'category_id' => $collares->id,
                    'sku' => 'COL-BAR-002',
                    'name' => 'Collar Barceloneta',
                    'short_description' => 'Inspirado en la playa de Barceloneta',
                    'description' => 'Inspirado en las olas y la brisa marina de la playa de Barceloneta. Diseño fluido que captura el movimiento del mar.',
                    'price' => 95.00,
                    'cost_price' => 48.00,
                    'stock_quantity' => 12,
                    'min_stock' => 4,
                    'status' => 'Activo',
                    'weight' => 38.0,
                    'dimensions' => '42cm x 1.8cm x 0.6cm',
                    'material' => 'Plata 925, Cristal azul',
                    'color' => 'Plateado, Azul claro',
                    'finish' => 'Pulido brillante',
                    'origin' => 'Artesanal, Barcelona',
                    'warranty_years' => 2,
                ],
                'images' => [
                    ['image_url' => 'assets/imgs/products/necklace/necklace-barceloneta.webp', 'is_primary' => true, 'display_order' => 1],
                ],
            ],
            [
                'product' => [
                    'category_id' => $collares->id,
                    'sku' => 'COL-MON-003',
                    'name' => 'Collar Montjuïc',
                    'short_description' => 'Elegante collar inspirado en Montjuïc',
                    'description' => 'Elegante collar que captura las vistas panorámicas de Barcelona desde Montjuïc. Diseño inspirado en la magia de la montaña de Barcelona, elaborado con materiales de alta calidad que reflejan la belleza y el misterio de este emblemático lugar.',
                    'price' => 110.00,
                    'cost_price' => 55.00,
                    'stock_quantity' => 7,
                    'min_stock' => 3,
                    'status' => 'Activo',
                    'weight' => 45.0,
                    'dimensions' => '45cm x 2cm x 0.5cm',
                    'material' => 'Plata 925, Esmalte azul',
                    'color' => 'Plateado, Azul',
                    'finish' => 'Pulido brillante',
                    'origin' => 'Artesanal, Barcelona',
                    'warranty_years' => 2,
                ],
                'images' => [
                    ['image_url' => 'assets/imgs/products/necklace/necklace-montjuic.webp', 'is_primary' => true, 'display_order' => 1],
                    ['image_url' => 'assets/imgs/products/necklace/product-detail1.webp', 'is_primary' => false, 'display_order' => 2],
                    ['image_url' => 'assets/imgs/products/necklace/product-detail2.webp', 'is_primary' => false, 'display_order' => 3],
                ],
            ],

            [
                'product' => [
                    'category_id' => $brazaletes->id,
                    'sku' => 'BRA-GAU-004',
                    'name' => 'Brazalete Gaudí',
                    'short_description' => 'Inspirado en Antoni Gaudí',
                    'description' => 'Inspirado en la arquitectura modernista de Antoni Gaudí. Formas orgánicas que recuerdan las obras del genial arquitecto.',
                    'price' => 75.00,
                    'cost_price' => 38.00,
                    'stock_quantity' => 8,
                    'min_stock' => 3,
                    'status' => 'Activo',
                    'weight' => 42.0,
                    'dimensions' => '18cm x 2.5cm x 0.8cm',
                    'material' => 'Plata 925, Esmalte multicolor',
                    'color' => 'Dorado, Multicolor',
                    'finish' => 'Pulido brillante',
                    'origin' => 'Artesanal, Barcelona',
                    'warranty_years' => 2,
                ],
                'images' => [
                    ['image_url' => 'assets/imgs/products/bracelets/bracelet-modernista.webp', 'is_primary' => true, 'display_order' => 1],
                ],
            ],
            [
                'product' => [
                    'category_id' => $brazaletes->id,
                    'sku' => 'BRA-EIX-005',
                    'name' => 'Brazalete Eixample',
                    'short_description' => 'Diseño modernista catalán',
                    'description' => 'Diseño inspirado en el modernismo catalán con formas orgánicas y fluidas. Refleja la arquitectura del distrito Eixample de Barcelona.',
                    'price' => 68.00,
                    'cost_price' => 34.00,
                    'stock_quantity' => 10,
                    'min_stock' => 4,
                    'status' => 'Activo',
                    'weight' => 40.0,
                    'dimensions' => '18cm x 2cm x 0.7cm',
                    'material' => 'Plata 925',
                    'color' => 'Plateado',
                    'finish' => 'Mate',
                    'origin' => 'Artesanal, Barcelona',
                    'warranty_years' => 2,
                ],
                'images' => [
                    ['image_url' => 'assets/imgs/products/bracelets/bracelet-eixample.webp', 'is_primary' => true, 'display_order' => 1],
                ],
            ],
            [
                'product' => [
                    'category_id' => $brazaletes->id,
                    'sku' => 'BRA-COS-006',
                    'name' => 'Brazalete Costa Brava',
                    'short_description' => 'Inspirado en la Costa Brava',
                    'description' => 'Conchas naturales y cristal azul que evocan las calas de la Costa Brava. Diseño que captura la esencia del mar Mediterráneo.',
                    'price' => 72.00,
                    'cost_price' => 36.00,
                    'stock_quantity' => 9,
                    'min_stock' => 3,
                    'status' => 'Activo',
                    'weight' => 38.5,
                    'dimensions' => '18cm x 2.2cm x 0.7cm',
                    'material' => 'Plata 925, Cristal, Conchas',
                    'color' => 'Plateado, Azul, Beige',
                    'finish' => 'Pulido brillante',
                    'origin' => 'Artesanal, Barcelona',
                    'warranty_years' => 2,
                ],
                'images' => [
                    ['image_url' => 'assets/imgs/products/bracelets/bracelet-costa-brava.webp', 'is_primary' => true, 'display_order' => 1],
                ],
            ],

            [
                'product' => [
                    'category_id' => $aros->id,
                    'sku' => 'ARO-PAR-007',
                    'name' => 'Aros Park Güell',
                    'short_description' => 'Inspirados en Park Güell',
                    'description' => 'Inspirados en los mosaicos coloridos del Park Güell de Barcelona. Diseño vibrante que refleja el arte de Gaudí.',
                    'price' => 55.00,
                    'cost_price' => 28.00,
                    'stock_quantity' => 14,
                    'min_stock' => 5,
                    'status' => 'Activo',
                    'weight' => 8.5,
                    'dimensions' => '3cm x 3cm x 0.5cm',
                    'material' => 'Plata 925, Esmalte',
                    'color' => 'Multicolor',
                    'finish' => 'Pulido brillante',
                    'origin' => 'Artesanal, Barcelona',
                    'warranty_years' => 2,
                ],
                'images' => [
                    ['image_url' => 'assets/imgs/products/earrings/earrings-park-guell.webp', 'is_primary' => true, 'display_order' => 1],
                ],
            ],
            [
                'product' => [
                    'category_id' => $aros->id,
                    'sku' => 'ARO-BOR-008',
                    'name' => 'Aros Born',
                    'short_description' => 'Estilo bohemio del Born',
                    'description' => 'Minimalistas con toque bohemio inspirados en el barrio El Born de Barcelona. Diseño elegante y versátil.',
                    'price' => 48.00,
                    'cost_price' => 24.00,
                    'stock_quantity' => 16,
                    'min_stock' => 6,
                    'status' => 'Activo',
                    'weight' => 7.0,
                    'dimensions' => '2.5cm x 2.5cm x 0.4cm',
                    'material' => 'Plata 925',
                    'color' => 'Dorado',
                    'finish' => 'Pulido brillante',
                    'origin' => 'Artesanal, Barcelona',
                    'warranty_years' => 2,
                ],
                'images' => [
                    ['image_url' => 'assets/imgs/products/earrings/earrings-el-born.webp', 'is_primary' => true, 'display_order' => 1],
                ],
            ],

            [
                'product' => [
                    'category_id' => $anillos->id,
                    'sku' => 'ANI-GOT-009',
                    'name' => 'Anillo Gótico',
                    'short_description' => 'Inspirado en el Barrio Gótico',
                    'description' => 'Elegante anillo inspirado en la arquitectura del Barrio Gótico de Barcelona. Diseño sofisticado con detalles arquitectónicos.',
                    'price' => 120.00,
                    'cost_price' => 60.00,
                    'stock_quantity' => 8,
                    'min_stock' => 3,
                    'status' => 'Activo',
                    'weight' => 12.0,
                    'dimensions' => 'Talla ajustable',
                    'material' => 'Plata 925',
                    'color' => 'Plateado envejecido',
                    'finish' => 'Envejecido',
                    'origin' => 'Artesanal, Barcelona',
                    'warranty_years' => 2,
                ],
                'images' => [
                    ['image_url' => 'assets/imgs/products/rings/ring-gotico.webp', 'is_primary' => true, 'display_order' => 1],
                ],
            ],
            [
                'product' => [
                    'category_id' => $anillos->id,
                    'sku' => 'ANI-SAG-010',
                    'name' => 'Anillo Sagrada Familia',
                    'short_description' => 'Inspirado en la Sagrada Familia',
                    'description' => 'Delicado anillo inspirado en los vitrales de la Sagrada Familia. Diseño único que captura la luz como los vitrales de Gaudí.',
                    'price' => 95.00,
                    'cost_price' => 48.00,
                    'stock_quantity' => 12,
                    'min_stock' => 4,
                    'status' => 'Activo',
                    'weight' => 10.5,
                    'dimensions' => 'Talla ajustable',
                    'material' => 'Plata 925, Cristal',
                    'color' => 'Plateado, Multicolor',
                    'finish' => 'Pulido brillante',
                    'origin' => 'Artesanal, Barcelona',
                    'warranty_years' => 2,
                ],
                'images' => [
                    ['image_url' => 'assets/imgs/products/rings/ring-sagrada-familia.webp', 'is_primary' => true, 'display_order' => 1],
                ],
            ],
        ];

        foreach ($products as $data) {
            $product = Product::create($data['product']);
            foreach ($data['images'] as $image) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_url' => $image['image_url'],
                    'alt_text' => $product->name,
                    'display_order' => $image['display_order'],
                    'is_primary' => $image['is_primary'],
                ]);
            }
        }
    }
}
