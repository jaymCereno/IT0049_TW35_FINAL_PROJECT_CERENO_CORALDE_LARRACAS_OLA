@extends('layouts.app')

@section('title', 'Users')

@section('content')
    <div class="page-head">
        <div>
            <h1>Users</h1>
            <p class="page-sub">Staff accounts who can record sales.</p>
        </div>
        <a class="btn btn-primary" href="{{ url('/users/create') }}">+ Add User</a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Avatar</th>
                    <th>Username</th>
                    <th>Full Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td class="muted">{{ $user->id }}</td>
                        <td>
                            @if (!empty($user->avatar))
                                <img class="thumb" src="{{ asset('uploads/avatars/' . $user->avatar) }}" alt="{{ $user->username }}">
                            @else
                                <div class="thumb-placeholder">&#128100;</div>
                            @endif
                        </td>
                        <td>{{ $user->username }}</td>
                        <td>{{ $user->full_name }}</td>
                        <td>
                            <div class="actions-cell">
                                <a class="btn btn-outline btn-sm" href="{{ url('/users/edit/' . $user->id) }}">Edit</a>
                                <button class="btn btn-danger btn-sm" onclick="if(confirm('Delete this user?')) window.location.href='{{ url('/users/delete/' . $user->id) }}'">Delete</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="empty" colspan="5">No users found. Add your first staff account to get started.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
