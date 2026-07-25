<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'customer_name',
        'table_number',
        'people_count',
        'total_price',
        'payment_method'
    ];

    protected $casts = [
        'total_price'  => 'integer',
        'table_number' => 'integer',
        'people_count' => 'integer',
    ];

    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}