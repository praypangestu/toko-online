<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    //

    protected $fillable =
    [
        'users_id',
        'insurance_price',
        'transaction_status',
        'shipping_price',
        'total_price',
        'code'
    ];

    protected $hidden =
    [];

    public function user()
    {
        return $this->belongsTo(User::class, 'users_id', 'id');
    }
}
