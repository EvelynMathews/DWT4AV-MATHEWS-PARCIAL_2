<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $search = request('search');

        $products = Product::with(['category', 'images']);

        if ($search) {
            $products = $products->where(function($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('sku', 'LIKE', "%{$search}%");
            });
        }

        $products = $products->orderBy('created_at', 'desc')->get();

        return view('admin.products', compact('products'));
    }

    public function create()
    {
        $categories = Category::where('status', 'Activa')->orderBy('name')->get();
        return view('admin.product-new', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:products,sku',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:Activo,Inactivo,Borrador',
            'short_description' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'weight' => 'nullable|numeric|min:0',
            'dimensions' => 'nullable|string|max:255',
            'material' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:255',
            'finish' => 'nullable|string|max:255',
            'origin' => 'nullable|string|max:255',
            'warranty_years' => 'nullable|integer|min:0|max:10',
            'care_instructions' => 'nullable|string|max:500',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'keywords' => 'nullable|string|max:255',
            'primary_image' => 'required|image|max:2048',
            'additional_images.*' => 'nullable|image|max:2048',
        ], [
            'name.required' => 'El nombre del producto es obligatorio',
            'sku.required' => 'El SKU es obligatorio',
            'sku.unique' => 'Este SKU ya existe',
            'category_id.required' => 'La categoría es obligatoria',
            'status.required' => 'El estado es obligatorio',
            'short_description.required' => 'La descripción corta es obligatoria',
            'description.required' => 'La descripción completa es obligatoria',
            'price.required' => 'El precio de venta es obligatorio',
            'price.numeric' => 'El precio debe ser un número',
            'price.min' => 'El precio no puede ser negativo',
            'stock_quantity.required' => 'El stock inicial es obligatorio',
            'stock_quantity.integer' => 'El stock debe ser un número entero',
            'stock_quantity.min' => 'El stock no puede ser negativo',
            'min_stock.required' => 'El stock mínimo es obligatorio',
            'min_stock.integer' => 'El stock mínimo debe ser un número entero',
            'min_stock.min' => 'El stock mínimo no puede ser negativo',
            'primary_image.required' => 'La imagen principal es obligatoria',
            'primary_image.image' => 'El archivo debe ser una imagen',
            'primary_image.max' => 'La imagen no puede superar los 2MB',
        ]);

        $product = Product::create([
            'name' => $validated['name'],
            'sku' => $validated['sku'],
            'category_id' => $validated['category_id'],
            'status' => $validated['status'],
            'short_description' => $validated['short_description'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'cost_price' => $validated['cost_price'] ?? null,
            'stock_quantity' => $validated['stock_quantity'],
            'min_stock' => $validated['min_stock'],
            'weight' => $validated['weight'] ?? null,
            'dimensions' => $validated['dimensions'] ?? null,
            'material' => $validated['material'] ?? null,
            'color' => $validated['color'] ?? null,
            'finish' => $validated['finish'] ?? null,
            'origin' => $validated['origin'] ?? null,
            'warranty_years' => $validated['warranty_years'] ?? null,
            'care_instructions' => $validated['care_instructions'] ?? null,
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'keywords' => $validated['keywords'] ?? null,
            'featured' => $request->has('featured'),
            'visible' => $request->has('visible'),
        ]);

        if ($request->hasFile('primary_image')) {
            $file = $request->file('primary_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/imgs/products', $filename);

            $product->images()->create([
                'image_url' => 'imgs/products/' . $filename,
                'alt_text' => $validated['name'],
                'is_primary' => true,
                'display_order' => 0,
            ]);
        }

        if ($request->hasFile('additional_images')) {
            $order = 1;
            foreach ($request->file('additional_images') as $file) {
                $filename = time() . '_' . $order . '_' . $file->getClientOriginalName();
                $file->storeAs('public/imgs/products', $filename);

                $product->images()->create([
                    'image_url' => 'imgs/products/' . $filename,
                    'alt_text' => $validated['name'],
                    'is_primary' => false,
                    'display_order' => $order,
                ]);
                $order++;
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Producto creado exitosamente');
    }

    public function show(string $id)
    {
        $product = Product::with(['category', 'images'])->findOrFail($id);
        return view('admin.product-view', compact('product'));
    }

    public function edit(string $id)
    {
        $product = Product::with(['category', 'images'])->findOrFail($id);
        $categories = Category::where('status', 'Activa')->orderBy('name')->get();
        return view('admin.product-edit', compact('product', 'categories'));
    }

    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:products,sku,' . $id,
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:Activo,Inactivo,Borrador,Agotado',
            'short_description' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'weight' => 'nullable|numeric|min:0',
            'dimensions' => 'nullable|string|max:255',
            'material' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:255',
            'finish' => 'nullable|string|max:255',
            'origin' => 'nullable|string|max:255',
            'warranty_years' => 'nullable|integer|min:0|max:10',
            'care_instructions' => 'nullable|string|max:500',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'keywords' => 'nullable|string|max:255',
            'primary_image' => 'nullable|image|max:2048',
            'additional_images.*' => 'nullable|image|max:2048',
        ], [
            'name.required' => 'El nombre del producto es obligatorio',
            'sku.required' => 'El SKU es obligatorio',
            'sku.unique' => 'Este SKU ya existe',
            'category_id.required' => 'La categoría es obligatoria',
            'status.required' => 'El estado es obligatorio',
            'short_description.required' => 'La descripción corta es obligatoria',
            'description.required' => 'La descripción completa es obligatoria',
            'price.required' => 'El precio de venta es obligatorio',
            'price.numeric' => 'El precio debe ser un número',
            'price.min' => 'El precio no puede ser negativo',
            'stock_quantity.required' => 'El stock inicial es obligatorio',
            'stock_quantity.integer' => 'El stock debe ser un número entero',
            'stock_quantity.min' => 'El stock no puede ser negativo',
            'min_stock.required' => 'El stock mínimo es obligatorio',
            'min_stock.integer' => 'El stock mínimo debe ser un número entero',
            'min_stock.min' => 'El stock mínimo no puede ser negativo',
            'primary_image.image' => 'El archivo debe ser una imagen',
            'primary_image.max' => 'La imagen no puede superar los 2MB',
        ]);

        $product->update([
            'name' => $validated['name'],
            'sku' => $validated['sku'],
            'category_id' => $validated['category_id'],
            'status' => $validated['status'],
            'short_description' => $validated['short_description'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'cost_price' => $validated['cost_price'] ?? null,
            'stock_quantity' => $validated['stock_quantity'],
            'min_stock' => $validated['min_stock'],
            'weight' => $validated['weight'] ?? null,
            'dimensions' => $validated['dimensions'] ?? null,
            'material' => $validated['material'] ?? null,
            'color' => $validated['color'] ?? null,
            'finish' => $validated['finish'] ?? null,
            'origin' => $validated['origin'] ?? null,
            'warranty_years' => $validated['warranty_years'] ?? null,
            'care_instructions' => $validated['care_instructions'] ?? null,
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'keywords' => $validated['keywords'] ?? null,
            'featured' => $request->has('featured'),
            'visible' => $request->has('visible'),
        ]);

        if ($request->hasFile('primary_image')) {
            $oldPrimaryImage = $product->images()->where('is_primary', true)->first();
            if ($oldPrimaryImage) {
                $oldImagePath = storage_path('app/public/' . $oldPrimaryImage->image_url);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
                $oldPrimaryImage->delete();
            }

            $file = $request->file('primary_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/imgs/products', $filename);

            $product->images()->create([
                'image_url' => 'imgs/products/' . $filename,
                'alt_text' => $validated['name'],
                'is_primary' => true,
                'display_order' => 0,
            ]);
        }

        if ($request->hasFile('additional_images')) {
            $maxOrder = $product->images()->where('is_primary', false)->max('display_order') ?? 0;
            $order = $maxOrder + 1;

            foreach ($request->file('additional_images') as $file) {
                $filename = time() . '_' . $order . '_' . $file->getClientOriginalName();
                $file->storeAs('public/imgs/products', $filename);

                $product->images()->create([
                    'image_url' => 'imgs/products/' . $filename,
                    'alt_text' => $validated['name'],
                    'is_primary' => false,
                    'display_order' => $order,
                ]);
                $order++;
            }
        }

        foreach ($request->allFiles() as $key => $file) {
            if (strpos($key, 'replace_image_') === 0) {
                $imageId = str_replace('replace_image_', '', $key);
                $image = $product->images()->find($imageId);

                if ($image) {
                    $oldImagePath = storage_path('app/public/' . $image->image_url);
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }

                    $filename = time() . '_' . $imageId . '_' . $file->getClientOriginalName();
                    $file->storeAs('public/imgs/products', $filename);

                    $image->update([
                        'image_url' => 'imgs/products/' . $filename,
                        'alt_text' => $validated['name'],
                    ]);
                }
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Producto actualizado exitosamente');
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        foreach ($product->images as $image) {
            $imagePath = storage_path('app/public/' . $image->image_url);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
            $image->delete();
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Producto eliminado exitosamente');
    }

    public function destroyImage(string $productId, string $imageId)
    {
        $product = Product::findOrFail($productId);
        $image = $product->images()->findOrFail($imageId);

        $imagePath = storage_path('app/public/' . $image->image_url);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }

        $image->delete();

        return response()->json(['success' => true, 'message' => 'Imagen eliminada exitosamente']);
    }
}
