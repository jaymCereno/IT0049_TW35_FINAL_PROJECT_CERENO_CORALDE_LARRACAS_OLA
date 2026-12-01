<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Redirect;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('products.index', [
            'products' => Product::all(),
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'name' => 'required|min:2|max:100',
                'price' => 'required|numeric|gt:0',
                'stock_quantity' => 'required|integer|min:0',
                'image' => 'nullable|image|max:5120',
            ], [
                'name.required' => 'Product name is required.',
                'name.min' => 'Product name must be at least 2 characters.',
                'name.max' => 'Product name cannot exceed 100 characters.',
                'price.required' => 'Price is required.',
                'price.numeric' => 'Price must be a number.',
                'price.gt' => 'Price must be greater than 0.',
                'stock_quantity.required' => 'Stock quantity is required.',
                'stock_quantity.integer' => 'Stock quantity must be a whole number.',
                'stock_quantity.min' => 'Stock quantity cannot be negative.',
                'image.image' => 'The uploaded file must be an image.',
                'image.max' => 'The image cannot exceed 5MB.',
            ]);

            $imageName = null;

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                $imageName = $request->file('image')->hashName();
                $request->file('image')->move(
                    public_path('uploads/products'),
                    $imageName
                );
            }

            Product::create([
                'name' => $request->input('name'),
                'price' => $request->input('price'),
                'stock_quantity' => $request->input('stock_quantity'),
                'image' => $imageName,
                'created_at' => now(),
            ]);

            return Redirect::to('/products');
        }

        return view('products.create');
    }

    public function edit(Request $request, int $id): View|RedirectResponse
    {
        $product = Product::findOrFail($id);

        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'name' => 'required|min:2|max:100',
                'price' => 'required|numeric|gt:0',
                'stock_quantity' => 'required|integer|min:0',
                'image' => 'nullable|image|max:5120',
            ], [
                'name.required' => 'Product name is required.',
                'name.min' => 'Product name must be at least 2 characters.',
                'name.max' => 'Product name cannot exceed 100 characters.',
                'price.required' => 'Price is required.',
                'price.numeric' => 'Price must be a number.',
                'price.gt' => 'Price must be greater than 0.',
                'stock_quantity.required' => 'Stock quantity is required.',
                'stock_quantity.integer' => 'Stock quantity must be a whole number.',
                'stock_quantity.min' => 'Stock quantity cannot be negative.',
                'image.image' => 'The uploaded file must be an image.',
                'image.max' => 'The image cannot exceed 5MB.',
            ]);

            $data = [
                'name' => $request->input('name'),
                'price' => $request->input('price'),
                'stock_quantity' => $request->input('stock_quantity'),
            ];

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                $imageName = $request->file('image')->hashName();
                $request->file('image')->move(
                    public_path('uploads/products'),
                    $imageName
                );
                $data['image'] = $imageName;
            }

            $product->update($data);

            return Redirect::to('/products');
        }

        return view('products.edit', [
            'product' => $product,
        ]);
    }

    public function delete(int $id): RedirectResponse
    {
        $product = Product::findOrFail($id);

        try {
            $product->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return Redirect::to('/products')->with(
                'error',
                'Cannot delete this product because it has sales records.'
            );
        }

        return Redirect::to('/products')->with('success', 'Product deleted.');
    }
}
