<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'code' => 'COL',
                'name' => 'Collares',
                'slug' => 'collares',
                'description' => 'Piezas únicas que realzan tu elegancia',
                'status' => 'Activa',
                'image_url' => 'assets/imgs/products/necklace/product-detail1.webp',
            ],
            [
                'code' => 'BRA',
                'name' => 'Brazaletes',
                'slug' => 'brazaletes',
                'description' => 'Adornos artesanales para tu muñeca',
                'status' => 'Activa',
                'image_url' => 'assets/imgs/products/bracelets/main-bracelet.webp',
            ],
            [
                'code' => 'ARO',
                'name' => 'Aros',
                'slug' => 'aros',
                'description' => 'Detalles que enmarcan tu rostro',
                'status' => 'Activa',
                'image_url' => 'assets/imgs/products/earrings/main-earrings.webp',
            ],
            [
                'code' => 'ANI',
                'name' => 'Anillos',
                'slug' => 'anillos',
                'description' => 'Elegantes piezas para tus manos',
                'status' => 'Activa',
                'image_url' => 'assets/imgs/products/rings/ring-gotico.webp',
            ],
            [
                'code' => 'LIM',
                'name' => 'Edición Limitada',
                'slug' => 'edicion-limitada',
                'description' => 'Piezas exclusivas y únicas',
                'status' => 'Activa',
                'image_url' => 'assets/imgs/products/limited/limited-picasso.webp',
            ],
            [
                'code' => 'DES',
                'name' => 'Destacados',
                'slug' => 'destacados',
                'description' => 'Nuestras joyas más especiales',
                'status' => 'Activa',
                'image_url' => 'assets/imgs/products/necklace/necklace-mediterraneo.webp',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
