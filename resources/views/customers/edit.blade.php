@extends('layouts.app')

@section('title', 'Edit Customer')

@section('content')
    <h1>Edit Customer</h1>
    <p class="page-sub">Update the details of “{{ $customer->full_name }}”.</p>

    @include('partials.errors')

    <div class="card form-card">
        <form method="post" action="{{ url('/customers/edit/' . $customer->id) }}">
            @csrf

            <div class="form-group">
                <label>Full Name</label>
                <input class="form-control" type="text" name="full_name" value="{{ old('full_name', $customer->full_name) }}" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input class="form-control" type="email" name="email" value="{{ old('email', $customer->email) }}" required>
            </div>

            <div class="form-group">
                <label>Phone</label>
                <input class="form-control" type="text" name="phone" value="{{ old('phone', $customer->phone) }}" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Customer</button>
                <a class="btn btn-outline" href="{{ url('/customers') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection
