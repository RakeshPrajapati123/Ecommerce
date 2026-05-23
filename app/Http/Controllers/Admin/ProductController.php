<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $data = $request->all();

        // Upload Image
        if($request->hasFile('image'))
        {
            $image = $request->file('image')->store('products', 'public');
            $data['image'] = $image;
        }

        Product::create($data);

        return redirect('/admin/products')
            ->with('success', 'Product added successfully');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->all();

        // Update Image
        if($request->hasFile('image'))
        {
            $image = $request->file('image')->store('products', 'public');
            $data['image'] = $image;
        }

        $product->update($data);

        return redirect('/admin/products')
            ->with('success', 'Product updated successfully');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect('/admin/products')
            ->with('success', 'Product deleted successfully');
    }
}
