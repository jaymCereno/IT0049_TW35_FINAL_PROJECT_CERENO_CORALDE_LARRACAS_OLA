@extends('layouts.app')

@section('title', 'Add Customer')

@section('content')
    <h1>Add Customer</h1>
    <p class="page-sub">Register a new customer.</p>

    @include('partials.errors')

    <div class="card form-card">
        <form method="post" action="{{ url('/customers/create') }}">
            @csrf

            <div class="form-group">
                <label>Full Name</label>
                <input class="form-control" type="text" name="full_name" value="{{ old('full_name') }}" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input class="form-control" type="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label>Phone</label>
                <input class="form-control" type="text" name="phone" value="{{ old('phone') }}" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Customer</button>
                <a class="btn btn-outline" href="{{ url('/customers') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection
