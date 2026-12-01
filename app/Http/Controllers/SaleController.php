<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(): View
    {
        return view('sales.index', [
            'sales' => Sale::getSalesHistory(),
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        if ($request->isMethod('post')) {
            $productId = $request->input('product_id');
            $customerId = $request->input('customer_id');
            $soldBy = $request->input('sold_by');
            $quantity = (int) $request->input('quantity');

            // Validate quantity
            if ($quantity <= 0) {
                return Redirect::back()
                    ->withInput()
                    ->with('error', 'Quantity must be greater than 0.');
            }

            // Check if product exists
            $product = Product::find($productId);

            if (!$product) {
                return Redirect::back()
                    ->withInput()
                    ->with('error', 'Selected product does not exist.');
            }

            // Check if staff/user exists
            $user = User::find($soldBy);

            if (!$user) {
                return Redirect::back()
                    ->withInput()
                    ->with('error', 'Selected staff member does not exist.');
            }

            // Check optional customer
            if (!empty($customerId)) {
                $customer = Customer::find($customerId);

                if (!$customer) {
                    return Redirect::back()
                        ->withInput()
                        ->with('error', 'Selected customer does not exist.');
                }
            } else {
                $customerId = null;
            }

            // Check available stock
            if ($quantity > $product->stock_quantity) {
                return Redirect::back()
                    ->withInput()
                    ->with(
                        'error',
                        'Not enough stock. Available stock: ' .
                        $product->stock_quantity
                    );
            }

            // Calculate total price
            $totalPrice = $product->price * $quantity;

            // Start database transaction
            DB::beginTransaction();

            try {
                // Deduct stock
                $product->update([
                    'stock_quantity' => $product->stock_quantity - $quantity,
                ]);

                // Save sale
                Sale::insert([
                    'product_id' => $productId,
                    'customer_id' => $customerId,
                    'sold_by' => $soldBy,
                    'quantity' => $quantity,
                    'total_price' => $totalPrice,
                    'created_at' => now(),
                ]);

                // Complete transaction
                DB::commit();
            } catch (\Throwable $e) {
                DB::rollBack();

                return Redirect::back()
                    ->withInput()
                    ->with('error', 'Sale could not be recorded.');
            }

            return Redirect::to('/sales/create')->with(
                'success',
                'Sale recorded successfully. Total: ₱' .
                number_format((float) $totalPrice, 2)
            );
        }

        return view('sales.create', [
            'products' => Product::all(),
            'customers' => Customer::all(),
            'users' => User::all(),
        ]);
    }
}
