@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
    <h1>Edit Product</h1>
    <p class="page-sub">Update the details of “{{ $product->name }}”.</p>

    @include('partials.errors')

    <div class="card form-card">
        <form method="post" enctype="multipart/form-data" action="{{ url('/products/edit/' . $product->id) }}">
            @csrf

            <div class="form-group">
                <label>Name</label>
                <input class="form-control" type="text" name="name" value="{{ old('name', $product->name) }}" required>
            </div>

            <div class="form-group">
                <label>Price <span class="hint">(&#8369;)</span></label>
                <input class="form-control" type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price) }}" required>
            </div>

            <div class="form-group">
                <label>Stock Quantity</label>
                <input class="form-control" type="number" min="0" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" required>
            </div>

            <div class="form-group">
                <label>New Image <span class="hint">(optional — replaces the current one)</span></label>
                <input class="form-control" type="file" name="image" accept="image/*">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Product</button>
                <a class="btn btn-outline" href="{{ url('/products') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection
