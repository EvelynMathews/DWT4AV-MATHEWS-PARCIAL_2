<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $search = request('search');

        $categories = Category::withCount('products');

        if ($search) {
            $categories = $categories->where('name', 'LIKE', "%{$search}%");
        }

        $categories = $categories->orderBy('display_order')->get();

        return view('admin.categories', compact('categories'));
    }

    public function create()
    {
        return view('admin.category-new');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:categories,code',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug',
            'description' => 'nullable|string',
            'display_order' => 'nullable|integer|min:0',
            'status' => 'required|in:Activa,Inactiva',
            'image' => 'nullable|image|max:2048',
        ]);

        if (empty($validated['display_order'])) {
            $validated['display_order'] = 0;
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/imgs/categories', $filename);

            $validated['image_url'] = 'imgs/categories/' . $filename;
        }

        Category::create($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Categoría creada exitosamente');
    }

    public function show(string $id)
    {
        $category = Category::withCount('products')
            ->with('products.images')
            ->findOrFail($id);
        return view('admin.category-view', compact('category'));
    }

    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        return view('admin.category-edit', compact('category'));
    }

    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:categories,code,' . $id,
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . $id,
            'description' => 'nullable|string',
            'display_order' => 'nullable|integer|min:0',
            'status' => 'required|in:Activa,Inactiva',
            'image' => 'nullable|image|max:2048',
        ]);

        if (empty($validated['display_order'])) {
            $validated['display_order'] = 0;
        }

        if ($request->hasFile('image')) {
            if ($category->image_url) {
                $oldImagePath = storage_path('app/public/' . $category->image_url);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/imgs/categories', $filename);

            $validated['image_url'] = 'imgs/categories/' . $filename;
        }

        $category->update($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Categoría actualizada exitosamente');
    }

    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);

        if ($category->image_url) {
            $imagePath = storage_path('app/public/' . $category->image_url);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Categoría eliminada exitosamente');
    }

    public function destroyImage(string $id)
    {
        $category = Category::findOrFail($id);

        if ($category->image_url) {
            $imagePath = storage_path('app/public/' . $category->image_url);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }

            $category->update(['image_url' => null]);
        }

        return response()->json(['success' => true, 'message' => 'Imagen eliminada exitosamente']);
    }
}
