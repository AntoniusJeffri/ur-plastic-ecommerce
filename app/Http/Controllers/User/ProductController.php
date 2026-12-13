<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('is_active', true)->withCount('products')->get();
        $products = Product::active()
            ->with('images', 'category')
            ->filter($request)
            ->paginate(12);

        $totalProducts = Product::active()->count();

        return view('user.products.index', compact('products', 'categories', 'totalProducts'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->with(['images', 'variants', 'category', 'reviews.user'])
            ->firstOrFail();

        $canReview = false;
        if (auth()->check()) {
            $canReview = $product->orderItems()
                ->whereHas('order', function ($q) {
                    $q->where('user_id', auth()->id())
                      ->awaitingReview();
                })
                ->exists();
        }

        $ratingDistribution = [];
        for ($i = 5; $i >= 1; $i--) {
            $ratingDistribution[$i] = $product->reviews()->where('rating', $i)->count();
        }

        return view('user.products.show', compact('product', 'canReview', 'ratingDistribution'));
    }

    public function search(Request $request)
    {
        $products = Product::active()
            ->where('name', 'like', '%' . $request->q . '%')
            ->with('images')
            ->take(10)
            ->get();

        return response()->json($products);
    }
}
