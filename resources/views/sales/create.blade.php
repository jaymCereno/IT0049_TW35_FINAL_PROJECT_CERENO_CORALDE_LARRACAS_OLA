@extends('layouts.app')

@section('title', 'Record Sale')

@section('content')
    <h1>Record Sale</h1>
    <p class="page-sub">Stock is deducted automatically and the total is computed from the product price.</p>

    <div class="sale-layout">
        <div class="card">
            <form action="{{ url('/sales/create') }}" method="post">
                @csrf

                <div class="form-group">
                    <label for="sold_by">Staff</label>
                    <select class="form-control" name="sold_by" id="sold_by" required>
                        <option value="">-- Select Staff --</option>

                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" {{ old('sold_by') == $user->id ? 'selected' : '' }}>
                                {{ $user->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="product_id">Product</label>
                    <select class="form-control" name="product_id" id="product_id" required>
                        <option value="">-- Select Product --</option>

                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                {{ $product->name }} - &#8369;{{ number_format((float) $product->price, 2) }} (Stock: {{ $product->stock_quantity }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="customer_id">Customer <span class="hint">(optional)</span></label>
                    <select class="form-control" name="customer_id" id="customer_id">
                        <option value="">-- Walk-in Customer --</option>

                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="quantity">Quantity</label>
                    <input class="form-control" type="number" name="quantity" id="quantity" min="1" value="{{ old('quantity', 1) }}" required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Record Sale</button>
                    <a class="btn btn-outline" href="{{ url('/products') }}">Back to Products</a>
                </div>
            </form>
        </div>

        <div class="summary-box">
            <h3>How it works</h3>
            <ul>
                <li>Pick the staff member who made the sale.</li>
                <li>Select the product — stock must cover the quantity.</li>
                <li>Attach a customer, or leave it as a walk-in sale.</li>
                <li>The total is computed automatically: price × quantity.</li>
                <li>Both the stock update and the sale record are saved in a single database transaction.</li>
            </ul>
        </div>
    </div>
@endsection
