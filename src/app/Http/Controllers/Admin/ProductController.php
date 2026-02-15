<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
        ->paginate(10)        // 管理は10件/ページ（好みでOK）
        ->withQueryString();  // 検索語をページ移動に引き継ぐ

    return view('admin.products.index', compact('products', 'q'));
}
    public function create()
    {
        return view('admin.products.create');
    }

public function store(Request $request)
{
    $data = $request->validate([
        'name' => ['required','string','max:255'],
        'price' => ['required','integer','min:0'],
        'origin' => ['required','string','max:255'],
        'description' => ['nullable','string'],
        'image' => ['nullable','image','max:2048'], // 2MB
    ]);

    // 画像があれば保存して image_path に入れる
    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('products', 'public');
        $data['image_path'] = $path; // 例: products/xxx.jpg
    }

    Product::create($data);

    return redirect()->route('admin.products.index')
        ->with('status', '商品を追加しました');
}

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

public function update(Request $request, Product $product)
{
    $data = $request->validate([
        'name' => ['required','string','max:255'],
        'price' => ['required','integer','min:0'],
        'origin' => ['required','string','max:255'],
        'description' => ['nullable','string'],
        'image' => ['nullable','image','max:2048'],
        'remove_image' => ['nullable','boolean'],
    ]);

    // 画像削除チェック
    if ($request->boolean('remove_image')) {
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }
        $data['image_path'] = null;
    }

    // 新しい画像が来たら差し替え（古いの削除→新規保存）
    if ($request->hasFile('image')) {
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }
        $path = $request->file('image')->store('products', 'public');
        $data['image_path'] = $path;
    }

    $product->update($data);

    return redirect()->route('admin.products.index')
        ->with('status', '商品を更新しました');
}

public function destroy(Product $product)
{
    if ($product->image_path) {
        Storage::disk('public')->delete($product->image_path);
    }

    $product->delete();

    return redirect()->route('admin.products.index')
        ->with('status', '商品を削除しました');
}
}
