@extends('layouts.app')

@section('title', 'Add User')

@section('content')
    <h1>Add User</h1>
    <p class="page-sub">Create a staff account. Passwords are stored securely hashed.</p>

    @include('partials.errors')

    <div class="card form-card">
        <form method="post" enctype="multipart/form-data" action="{{ url('/users/create') }}">
            @csrf

            <div class="form-group">
                <label>Username</label>
                <input class="form-control" type="text" name="username" value="{{ old('username') }}" required>
            </div>

            <div class="form-group">
                <label>Full Name</label>
                <input class="form-control" type="text" name="full_name" value="{{ old('full_name') }}" required>
            </div>

            <div class="form-group">
                <label>Password <span class="hint">(min. 8 characters)</span></label>
                <input class="form-control" type="password" name="password" required>
            </div>

            <div class="form-group">
                <label>Avatar <span class="hint">(optional)</span></label>
                <input class="form-control" type="file" name="avatar" accept="image/*">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save User</button>
                <a class="btn btn-outline" href="{{ url('/users') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection
