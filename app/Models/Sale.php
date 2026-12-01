<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Sale extends Model
{
    protected $fillable = [
        'product_id',
        'customer_id',
        'sold_by',
        'quantity',
        'total_price',
        'created_at',
    ];

    public $timestamps = false;

    protected $casts = [
        'total_price' => 'decimal:2',
        'quantity' => 'integer',
        'created_at' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function staff()
    {
        return $this->belongsTo(User::class, 'sold_by');
    }

    /**
     * Port of SaleModel::getSalesHistory() from CodeIgniter.
     */
    public static function getSalesHistory()
    {
        return DB::table('sales')
            ->select(
                'sales.*',
                'products.name as product_name',
                'customers.full_name as customer_name',
                'users.full_name as staff_name'
            )
            ->join('products', 'products.id', '=', 'sales.product_id')
            ->leftJoin('customers', 'customers.id', '=', 'sales.customer_id')
            ->join('users', 'users.id', '=', 'sales.sold_by')
            ->orderByDesc('sales.created_at')
            ->get();
    }
}
