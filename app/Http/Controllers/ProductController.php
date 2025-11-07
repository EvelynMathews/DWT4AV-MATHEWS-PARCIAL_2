<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    /**
     * Mostrar todos los productos (página pública)
     */
    public function index()
    {
        $products = Product::with(['category', 'images'])
            ->where('status', 'Activo')
            ->orderBy('created_at', 'desc')
            ->get();

        $categories = Category::where('status', 'Activa')
            ->orderBy('display_order')
            ->get();

        return view('public.products', compact('products', 'categories'));
    }

    /**
     * Mostrar detalle de un producto
     */
    public function show($id)
    {
        $product = Product::with(['category', 'images'])
            ->where('status', 'Activo')
            ->findOrFail($id);

        $relatedProducts = Product::with('images')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'Activo')
            ->limit(3)
            ->get();

        return view('public.product', compact('product', 'relatedProducts'));
    }
}
