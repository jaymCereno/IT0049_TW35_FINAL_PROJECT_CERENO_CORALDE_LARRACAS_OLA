@extends('layouts.app')

@section('title', 'Sales History')

@section('content')
    <div class="page-head">
        <div>
            <h1>Sales History</h1>
            <p class="page-sub">Every recorded sale, newest first.</p>
        </div>
        <a class="btn btn-primary" href="{{ url('/sales/create') }}">+ Record New Sale</a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Customer</th>
                    <th>Staff</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sales as $sale)
                    <tr>
                        <td>{{ $sale->product_name }}</td>
                        <td>{{ $sale->customer_name ?? 'Walk-in Customer' }}</td>
                        <td>{{ $sale->staff_name }}</td>
                        <td>{{ $sale->quantity }}</td>
                        <td class="amount">&#8369;{{ number_format((float) $sale->total_price, 2) }}</td>
                        <td class="muted">{{ \Carbon\Carbon::parse($sale->created_at)->format('M d, Y h:i A') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="empty" colspan="6">No sales recorded yet. Record your first sale to see it here.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
