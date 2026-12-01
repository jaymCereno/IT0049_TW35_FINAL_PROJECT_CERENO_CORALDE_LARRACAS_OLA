<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(): View
    {
        return view('customers.index', [
            'customers' => Customer::all(),
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'full_name' => 'required|min:2|max:100',
                'email' => 'required|email|max:100',
                'phone' => 'required|max:20',
            ], [
                'full_name.required' => 'Customer name is required.',
                'full_name.min' => 'Customer name must be at least 2 characters.',
                'full_name.max' => 'Customer name cannot exceed 100 characters.',
                'email.required' => 'Email is required.',
                'email.email' => 'Please enter a valid email address.',
                'email.max' => 'Email cannot exceed 100 characters.',
                'phone.required' => 'Phone number is required.',
                'phone.max' => 'Phone number cannot exceed 20 characters.',
            ]);

            Customer::create([
                'full_name' => $request->input('full_name'),
                'email' => $request->input('email'),
                'phone' => $request->input('phone'),
                'created_at' => now(),
            ]);

            return Redirect::to('/customers');
        }

        return view('customers.create');
    }

    public function edit(Request $request, int $id): View|RedirectResponse
    {
        $customer = Customer::findOrFail($id);

        if ($request->isMethod('post')) {
            $request->validate([
                'full_name' => 'required|min:2|max:100',
                'email' => 'required|email|max:100',
                'phone' => 'required|max:20',
            ], [
                'full_name.required' => 'Customer name is required.',
                'full_name.min' => 'Customer name must be at least 2 characters.',
                'full_name.max' => 'Customer name cannot exceed 100 characters.',
                'email.required' => 'Email is required.',
                'email.email' => 'Please enter a valid email address.',
                'email.max' => 'Email cannot exceed 100 characters.',
                'phone.required' => 'Phone number is required.',
                'phone.max' => 'Phone number cannot exceed 20 characters.',
            ]);

            $customer->update([
                'full_name' => $request->input('full_name'),
                'email' => $request->input('email'),
                'phone' => $request->input('phone'),
            ]);

            return Redirect::to('/customers');
        }

        return view('customers.edit', [
            'customer' => $customer,
        ]);
    }

    public function delete(int $id): RedirectResponse
    {
        $customer = Customer::findOrFail($id);

        try {
            // customer_id is ON DELETE SET NULL, so sales survive as "Walk-in".
            $customer->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return Redirect::to('/customers')->with(
                'error',
                'Cannot delete this customer because they have sales records.'
            );
        }

        return Redirect::to('/customers')->with('success', 'Customer deleted.');
    }
}
