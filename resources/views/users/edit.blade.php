@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
    <h1>Edit User</h1>
    <p class="page-sub">Update the account of “{{ $user->full_name }}”.</p>

    @include('partials.errors')

    <div class="card form-card">
        <form method="post" enctype="multipart/form-data" action="{{ url('/users/edit/' . $user->id) }}">
            @csrf

            <div class="form-group">
                <label>Username</label>
                <input class="form-control" type="text" name="username" value="{{ old('username', $user->username) }}" required>
            </div>

            <div class="form-group">
                <label>Full Name</label>
                <input class="form-control" type="text" name="full_name" value="{{ old('full_name', $user->full_name) }}" required>
            </div>

            <div class="form-group">
                <label>New Avatar <span class="hint">(optional — replaces the current one)</span></label>
                <input class="form-control" type="file" name="avatar" accept="image/*">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update User</button>
                <a class="btn btn-outline" href="{{ url('/users') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection
