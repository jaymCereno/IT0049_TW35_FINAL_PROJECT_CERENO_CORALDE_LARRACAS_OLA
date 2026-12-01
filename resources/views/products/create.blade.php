@extends('layouts.app')

@section('title', 'Add Product')

@section('content')
    <h1>Add Product</h1>
    <p class="page-sub">Create a new product in the catalog.</p>

    @include('partials.errors')

    <div class="card form-card">
        <form method="post" enctype="multipart/form-data" action="{{ url('/products/create') }}">
            @csrf

            <div class="form-group">
                <label>Product Name</label>
                <input class="form-control" type="text" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label>Price <span class="hint">(&#8369;, greater than 0)</span></label>
                <input class="form-control" type="number" step="0.01" min="0" name="price" value="{{ old('price') }}" required>
            </div>

            <div class="form-group">
                <label>Stock Quantity</label>
                <input class="form-control" type="number" min="0" name="stock_quantity" value="{{ old('stock_quantity') }}" required>
            </div>

            <div class="form-group">
                <label>Image <span class="hint">(optional)</span></label>
                <input class="form-control" type="file" name="image" accept="image/*">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Product</button>
                <a class="btn btn-outline" href="{{ url('/products') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection
