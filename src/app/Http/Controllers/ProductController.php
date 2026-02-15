<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Models\Product;

class ProductController extends Controller
{
public function index(Request $request)
{
    $q = trim((string) $request->query('q', ''));

    $products = Product::query()
        ->when($q !== '', function ($query) use ($q) {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('origin', 'like', "%{$q}%");
            });
        })
        ->latest()
        ->paginate(9)
        ->withQueryString();

    return view('products.index', compact('products', 'q'));
}

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }
}
