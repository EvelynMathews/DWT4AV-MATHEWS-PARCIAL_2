<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    /**
     * Mostrar la página principal
     */
    public function index()
    {
        $featuredProducts = Product::with(['category', 'images'])
            ->where('status', 'Activo')
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        $categories = Category::where('status', 'Activa')
            ->whereIn('slug', ['collares', 'brazaletes', 'aros'])
            ->orderBy('display_order')
            ->get();

        $limitedEditionCategory = Category::where('slug', 'edicion-limitada')
            ->where('status', 'Activa')
            ->first();

        return view('public.index', compact('featuredProducts', 'categories', 'limitedEditionCategory'));
    }
}
