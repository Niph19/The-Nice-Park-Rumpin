<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(): View
    {
        return view('catalog.index', [
            'products' => Product::query()
                ->where('is_active', true)
                ->orderByRaw("CASE category WHEN 'tiket_umum' THEN 0 WHEN 'paket_rombongan' THEN 1 ELSE 2 END")
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        return view('catalog.show', ['product' => $product]);
    }
}
