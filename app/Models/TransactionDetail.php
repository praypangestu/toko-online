<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionDetail extends Model
{
    //
    protected $fillable =
    [
        'transactions_id',
        'products_id',
        'price',
        'shipping_status',
        'resi',
        'code'
    ];

    protected $hidden =
    [];

    public function product()
    {
        // Relasi yang benar adalah belongsTo
        return $this->belongsTo(Product::class, 'products_id', 'id');
    }

    public function transaction()
    {
        // Relasi yang benar adalah belongsTo
        return $this->belongsTo(Transaction::class, 'transactions_id', 'id');
    }
}
