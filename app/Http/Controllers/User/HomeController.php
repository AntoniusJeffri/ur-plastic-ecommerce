<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Promo;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)->get();
        $featuredProducts = Product::active()->featured()
            ->with('images', 'category')
            ->take(8)
            ->get();

        return view('user.home', compact('categories', 'featuredProducts'));
    }
}
