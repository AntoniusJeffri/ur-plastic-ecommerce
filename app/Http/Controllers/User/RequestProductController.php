<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ProductRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class RequestProductController extends Controller
{
    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('user.request-product.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email',
            'product_type' => 'required|string|max:100',
            'quantity' => 'required|integer|min:1',
        ]);

        ProductRequest::create($request->only([
            'full_name', 'company_name', 'email', 'product_type', 'quantity', 'message',
        ]));

        return back()->with('success', 'Request produk berhasil dikirim!');
    }
}
