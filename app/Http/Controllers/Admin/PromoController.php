<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    public function index()
    {
        $promos = Promo::latest()->paginate(15);
        return view('admin.promos.index', compact('promos'));
    }

    public function create()
    {
        return view('admin.promos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|unique:promos,code',
            'description' => 'required|string',
            'discount_type' => 'required|in:percent,fixed',
            'discount_value' => 'required|numeric|min:0',
        ]);

        Promo::create([
            'code' => strtoupper($request->code),
            'description' => $request->description,
            'discount_type' => $request->discount_type,
            'discount_value' => $request->discount_value,
            'min_purchase' => $request->min_purchase ?? 0,
            'max_discount' => $request->max_discount,
            'usage_limit' => $request->usage_limit,
            'is_active' => $request->has('is_active'),
            'expired_at' => $request->expired_at,
        ]);

        return redirect('/admin/promos')->with('success', 'Promo berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $promo = Promo::findOrFail($id);
        return view('admin.promos.edit', compact('promo'));
    }

    public function update(Request $request, $id)
    {
        $promo = Promo::findOrFail($id);
        $promo->update($request->only([
            'code', 'description', 'discount_type', 'discount_value',
            'min_purchase', 'max_discount', 'usage_limit', 'expired_at',
        ]) + ['is_active' => $request->has('is_active')]);

        return redirect('/admin/promos')->with('success', 'Promo berhasil diupdate.');
    }

    public function destroy($id)
    {
        Promo::findOrFail($id)->delete();
        return back()->with('success', 'Promo berhasil dihapus.');
    }
}
