@extends('layouts.app')

@section('title', 'IT0049 POS System')

@section('content')
    <div class="hero">
        <h1>IT0049 POS System</h1>
        <p>Point of Sale system — manage your product catalog, customers and staff,
            and record sales with automatic stock tracking.</p>
    </div>

    <div class="module-grid">
        <a class="module-card" href="{{ url('/products') }}">
            <div class="icon">&#128722;</div>
            <h2>Products</h2>
            <p>Manage the product catalog, prices and stock levels.</p>
        </a>

        <a class="module-card" href="{{ url('/customers') }}">
            <div class="icon">&#128100;</div>
            <h2>Customers</h2>
            <p>Keep customer records for walk-in and regular buyers.</p>
        </a>

        <a class="module-card" href="{{ url('/users') }}">
            <div class="icon">&#128101;</div>
            <h2>Users</h2>
            <p>Manage staff accounts who record the sales.</p>
        </a>

        <a class="module-card" href="{{ url('/sales') }}">
            <div class="icon">&#128196;</div>
            <h2>Sales History</h2>
            <p>Browse every recorded sale with totals and dates.</p>
        </a>

        <a class="module-card" href="{{ url('/sales/create') }}">
            <div class="icon">&#128176;</div>
            <h2>Record Sale</h2>
            <p>Create a new sale — stock is deducted automatically.</p>
        </a>
    </div>
@endsection
