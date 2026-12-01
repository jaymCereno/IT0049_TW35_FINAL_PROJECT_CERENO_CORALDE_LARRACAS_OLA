@extends('layouts.app')

@section('title', 'Customers')

@section('content')
    <div class="page-head">
        <div>
            <h1>Customers</h1>
            <p class="page-sub">Everyone who has bought from your store.</p>
        </div>
        <a class="btn btn-primary" href="{{ url('/customers/create') }}">+ Add Customer</a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td class="muted">{{ $customer->id }}</td>
                        <td>{{ $customer->full_name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td>
                            <div class="actions-cell">
                                <a class="btn btn-outline btn-sm" href="{{ url('/customers/edit/' . $customer->id) }}">Edit</a>
                                <button class="btn btn-danger btn-sm" onclick="if(confirm('Delete this customer?')) window.location.href='{{ url('/customers/delete/' . $customer->id) }}'">Delete</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="empty" colspan="5">No customers found. Add your first customer to get started.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
