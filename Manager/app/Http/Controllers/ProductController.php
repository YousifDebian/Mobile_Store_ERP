<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Requests\Product\ProductCreateRequest;
use App\Http\Requests\Product\ProductUpdateRequest;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
{
    $query = Product::latest();

    if ($request->filled('search')) {
        $search = $request->input('search');
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('SKU', 'like', "%{$search}%");
        });
    }

    if ($request->input('archive') == 'true') {
        $products = Product::onlyTrashed()->paginate(10);
    } else {
        $products = $query->paginate(10);
    }

    // Return JSON if API request, otherwise return view
    if ($request->expectsJson() || $request->is('api/*')) {
        return response()->json($products);
    }

    return view('manager.products.index', compact('products'));
    }

    public function create()
    {
        return view('manager.products.create');
    }

    public function store(ProductCreateRequest $request)
{
    $validatedData = $request->validated();
    $validatedData['inventory_id'] = 1; // temporary fix for testing

    $product = Product::create($validatedData);

    if ($request->expectsJson() || $request->is('api/*')) {
        return response()->json($product, 201);
    }

    return redirect()->route('products.index')->with('success', 'Product created successfully.');
}

    public function show($product_id)
    {
        $product = Product::findOrFail($product_id);
        return view('manager.products.show', compact('product'));
    }

    public function edit($product_id)
    {
        $product = Product::findOrFail($product_id);
        return view('manager.products.edit', compact('product'));
    }

    public function update(ProductUpdateRequest $request, $product_id)
    {
        $product = Product::findOrFail($product_id);
        $product->update($request->validated());
        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy($product_id)
    {
        $product = Product::findOrFail($product_id);
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }

    public function restore($product_id)
    {
        $product = Product::withTrashed()->findOrFail($product_id);
        $product->restore();
        return redirect()->route('products.index')->with('success', 'Product restored successfully.');
    }
}
