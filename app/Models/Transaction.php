<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $table = 'transactions';

    protected $fillable = [
        'product_id',
        'transactionDate',
        'price',
        'amount',
        'sold'
    ];

    protected $casts = [
        'product_id' => 'integer',
        'transactionDate' => 'date',
        'price' => 'integer',
        'amount' => 'integer',
        'sold' => 'integer'
    ];

    // Relationship to Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}