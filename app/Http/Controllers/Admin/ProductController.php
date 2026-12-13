<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()->orderBy('name');
        if ($request->q) {
            $query->where(fn ($x) => $x->where('name', 'like', "%{$request->q}%")->orWhere('sku', 'like', "%{$request->q}%"));
        }
        if ($request->category) {
            $query->where('category', $request->category);
        }

        return view('admin.products.index', [
            'products' => $query->paginate(20)->withQueryString(),
            'categories' => Product::whereNotNull('category')->distinct()->pluck('category'),
        ]);
    }

    public function create()
    {
        return view('admin.products.form', ['product' => new Product(['active' => true, 'stock' => 0])]);
    }

    public function store(Request $request)
    {
        Product::create($this->validated($request));

        return redirect()->route('admin.products.index')->with('success', 'تم إضافة المنتج');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $product->update($this->validated($request, $product));

        return redirect()->route('admin.products.index')->with('success', 'تم تحديث المنتج');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return back()->with('success', 'تم حذف المنتج');
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'sku' => ['nullable', 'string', 'max:60', Rule::unique('products', 'sku')->ignore($product?->id)],
            'category' => ['nullable', 'string', 'max:80'],
            'price' => ['required', 'numeric', 'min:0'],
            'cost' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);
        $data['cost'] = $data['cost'] ?? 0;
        $data['active'] = $request->boolean('active');

        return $data;
    }
}
