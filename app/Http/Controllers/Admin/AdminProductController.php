<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = [
            'ankara-gowns' => 'Ankara Gowns',
            'two-pieces' => 'Two-Piece Outfits',
            'palazzo-sets' => 'Palazzo Sets',
            'dresses' => 'Dresses',
            'womens-wear' => 'Women\'s Wear'
        ];
        
        $availableSizes = ['S', 'M', 'L', 'XL', 'XXL', 'Custom'];

        return view('admin.products.create', compact('categories', 'availableSizes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lt:price',
            'category' => 'required|string',
            'sizes' => 'required|array',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:4096',
            'is_featured' => 'nullable|boolean',
            'in_stock' => 'nullable|boolean',
        ]);

        $slug = $request->slug ? Str::slug($request->slug) : Str::slug($request->name);
        
        // Ensure slug is unique
        $originalSlug = $slug;
        $counter = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        // Handle Image Upload
        $imagesArray = [];
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . Str::slug($request->name) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/products'), $filename);
            $imagesArray[] = 'images/products/' . $filename;
        }

        Product::create([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'category' => $request->category,
            'images' => $imagesArray,
            'sizes' => $request->sizes,
            'is_featured' => $request->boolean('is_featured'),
            'in_stock' => $request->exists('in_stock') ? $request->boolean('in_stock') : true,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Product uploaded successfully!');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        
        $categories = [
            'ankara-gowns' => 'Ankara Gowns',
            'two-pieces' => 'Two-Piece Outfits',
            'palazzo-sets' => 'Palazzo Sets',
            'dresses' => 'Dresses',
            'womens-wear' => 'Women\'s Wear'
        ];
        
        $availableSizes = ['S', 'M', 'L', 'XL', 'XXL', 'Custom'];

        return view('admin.products.edit', compact('product', 'categories', 'availableSizes'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug,' . $product->id,
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lt:price',
            'category' => 'required|string',
            'sizes' => 'required|array',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'is_featured' => 'nullable|boolean',
            'in_stock' => 'nullable|boolean',
        ]);

        $slug = $request->slug ? Str::slug($request->slug) : Str::slug($request->name);
        
        // Handle Image Upload if provided
        $imagesArray = $product->images;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . Str::slug($request->name) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/products'), $filename);
            $imagesArray = ['images/products/' . $filename];
        }

        $product->update([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'category' => $request->category,
            'images' => $imagesArray,
            'sizes' => $request->sizes,
            'is_featured' => $request->boolean('is_featured'),
            'in_stock' => $request->boolean('in_stock'),
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully!');
    }
}
