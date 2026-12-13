<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category', 'images');
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }
        $products = $query->latest()->paginate(15);
        $categories = Category::all();
        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'weight_gram' => 'required|integer|min:1',
            'min_order' => 'required|integer|min:1',
        ]);

        $product = Product::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . Str::random(5),
            'category_id' => $request->category_id,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'weight_gram' => $request->weight_gram,
            'min_order' => $request->min_order,
            'condition' => $request->condition ?? 'baru',
            'is_active' => $request->has('is_active'),
            'is_featured' => $request->has('is_featured'),
            'is_discount' => $request->has('is_discount'),
            'discount_percent' => $request->discount_percent,
        ]);

        if ($request->hasFile('images')) {
            $uploadDir = public_path('uploads/products');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            foreach ($request->file('images') as $i => $image) {
                $filename = strtolower(str_replace(' ', '_', time() . '_' . $image->getClientOriginalName()));
                $image->move($uploadDir, $filename);
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => 'uploads/products/' . $filename,
                    'is_primary' => $i === 0,
                    'order_number' => $i,
                ]);
            }
        }

        if ($request->has('variant_names')) {
            foreach ($request->variant_names as $i => $name) {
                if ($name) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'color_name' => $name,
                        'color_code' => $request->variant_codes[$i] ?? null,
                        'stock' => $request->variant_stocks[$i] ?? 0,
                    ]);
                }
            }
        }

        return redirect('/admin/products')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $product = Product::with('images', 'variants')->findOrFail($id);
        $categories = Category::where('is_active', true)->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->update([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'weight_gram' => $request->weight_gram,
            'min_order' => $request->min_order,
            'condition' => $request->condition ?? 'baru',
            'is_active' => $request->has('is_active'),
            'is_featured' => $request->has('is_featured'),
            'is_discount' => $request->has('is_discount'),
            'discount_percent' => $request->discount_percent,
        ]);

        if ($request->hasFile('images')) {
            $uploadDir = public_path('uploads/products');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            foreach ($request->file('images') as $i => $image) {
                $filename = strtolower(str_replace(' ', '_', time() . '_' . $image->getClientOriginalName()));
                $image->move($uploadDir, $filename);
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => 'uploads/products/' . $filename,
                    'is_primary' => false,
                    'order_number' => $product->images->count() + $i,
                ]);
            }
        }

        if ($request->has('deleted_images')) {
            foreach ($request->deleted_images as $imageId) {
                $img = ProductImage::find($imageId);
                if ($img && $img->product_id == $product->id) {
                    $filePath = public_path($img->image_path);
                    if ($img->image_path !== ProductImage::PLACEHOLDER_PATH && file_exists($filePath)) {
                        unlink($filePath);
                    }
                    $img->delete();
                }
            }
        }

        if ($request->has('primary_image_id')) {
            ProductImage::where('product_id', $product->id)->update(['is_primary' => false]);
            ProductImage::where('id', $request->primary_image_id)->update(['is_primary' => true]);
        } else {
            // Ensure at least one primary image exists if there are images
            if ($product->images()->count() > 0 && !$product->images()->where('is_primary', true)->exists()) {
                $product->images()->first()->update(['is_primary' => true]);
            }
        }

        return redirect('/admin/products')->with('success', 'Produk berhasil diupdate.');
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return redirect('/admin/products')->with('success', 'Produk berhasil dihapus.');
    }
}
