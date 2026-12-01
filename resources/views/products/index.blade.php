@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <div class="page-head">
        <div>
            <h1>Products</h1>
            <p class="page-sub">Your product catalog and current stock levels.</p>
        </div>
        <a class="btn btn-primary" href="{{ url('/products/create') }}">+ Add Product</a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td class="muted">{{ $product->id }}</td>
                        <td>
                            @if ($product->image)
                                <img class="thumb" src="{{ asset('uploads/products/' . $product->image) }}" alt="{{ $product->name }}">
                            @else
                                <div class="thumb-placeholder">&#128722;</div>
                            @endif
                        </td>
                        <td>{{ $product->name }}</td>
                        <td class="amount">&#8369;{{ number_format((float) $product->price, 2) }}</td>
                        <td>{{ $product->stock_quantity }}</td>
                        <td>
                            <div class="actions-cell">
                                <a class="btn btn-outline btn-sm" href="{{ url('/products/edit/' . $product->id) }}">Edit</a>
                                <button class="btn btn-danger btn-sm" onclick="if(confirm('Delete this product?')) window.location.href='{{ url('/products/delete/' . $product->id) }}'">Delete</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="empty" colspan="6">No products found. Add your first product to get started.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
