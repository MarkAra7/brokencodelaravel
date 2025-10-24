<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index() {
        $products = Product::all();
        $productCount =Product::count();
        return view('products.index', compact('products','productCount'));
    }

    public function create() {
        $productCount =Product::count();
        return view('products.create',compact('productCount'))->with('message', "Product created successfully");;
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|unique:products|max:255',
            'quantity' => 'required|integer',
            'description' => 'required',
        ]);
        $product = Product::create($validated);

        return redirect()
                ->route('products.show', compact('product')) // vai ['product' => $product]
                ->with('message', "Product created successfully");
    }

    public function show(Product $product) {
         $productCount =Product::count();
        return view('products.show', compact('product','productCount'));
    }

    public function destroy(Product $product) {
        $product->delete();
        return redirect()
                ->route('products.index')
                ->with('message', "Product deleted successfully");
    }

    public function edit(Product $product) {
         $productCount =Product::count();
        return view('products.edit', compact('product','productCount'));
    }

    public function update(Request $request, Product $product) {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'quantity' => 'required|integer',
            'description' => 'required',
        ]);

        $product->update($validated);
        return redirect()
                ->route('products.show', [$product])
                ->with('message', "Product updated successfully");
    }

}
