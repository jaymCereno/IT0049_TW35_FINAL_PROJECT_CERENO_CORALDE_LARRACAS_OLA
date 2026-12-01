<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('users.index', [
            'users' => User::all(),
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'username' => ['required', 'min:3', 'max:50', Rule::unique('users', 'username')],
                'full_name' => 'required|min:2|max:100',
                'password' => 'required|min:8|max:255',
                'avatar' => 'nullable|image|max:5120',
            ], [
                'username.required' => 'Username is required.',
                'username.min' => 'Username must be at least 3 characters.',
                'username.max' => 'Username cannot exceed 50 characters.',
                'username.unique' => 'That username is already taken.',
                'full_name.required' => 'Full name is required.',
                'full_name.min' => 'Full name must be at least 2 characters.',
                'full_name.max' => 'Full name cannot exceed 100 characters.',
                'password.required' => 'Password is required.',
                'password.min' => 'Password must be at least 8 characters.',
                'password.max' => 'Password cannot exceed 255 characters.',
                'avatar.image' => 'The uploaded file must be an image.',
                'avatar.max' => 'The avatar cannot exceed 5MB.',
            ]);

            $avatarName = null;

            if ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {
                $avatarName = $request->file('avatar')->hashName();
                $request->file('avatar')->move(
                    public_path('uploads/avatars'),
                    $avatarName
                );
            }

            User::create([
                'username' => $request->input('username'),
                'full_name' => $request->input('full_name'),
                'password' => $request->input('password'),
                'avatar' => $avatarName,
                'created_at' => now(),
            ]);

            return Redirect::to('/users');
        }

        return view('users.create');
    }

    public function edit(Request $request, int $id): View|RedirectResponse
    {
        $user = User::findOrFail($id);

        if ($request->isMethod('post')) {
            $request->validate([
                'username' => [
                    'required',
                    'min:3',
                    'max:50',
                    Rule::unique('users', 'username')->ignore($user->id),
                ],
                'full_name' => 'required|min:2|max:100',
                'avatar' => 'nullable|image|max:5120',
            ], [
                'username.required' => 'Username is required.',
                'username.min' => 'Username must be at least 3 characters.',
                'username.max' => 'Username cannot exceed 50 characters.',
                'username.unique' => 'That username is already taken.',
                'full_name.required' => 'Full name is required.',
                'full_name.min' => 'Full name must be at least 2 characters.',
                'full_name.max' => 'Full name cannot exceed 100 characters.',
                'avatar.image' => 'The uploaded file must be an image.',
                'avatar.max' => 'The avatar cannot exceed 5MB.',
            ]);

            $data = [
                'username' => $request->input('username'),
                'full_name' => $request->input('full_name'),
            ];

            if ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {
                $avatarName = $request->file('avatar')->hashName();
                $request->file('avatar')->move(
                    public_path('uploads/avatars'),
                    $avatarName
                );
                $data['avatar'] = $avatarName;
            }

            $user->update($data);

            return Redirect::to('/users');
        }

        return view('users.edit', [
            'user' => $user,
        ]);
    }

    public function delete(int $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        try {
            $user->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return Redirect::to('/users')->with(
                'error',
                'Cannot delete this user because they have recorded sales.'
            );
        }

        return Redirect::to('/users')->with('success', 'User deleted.');
    }
}
