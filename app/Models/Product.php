<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'name',
        'buyprice',
        'sellprice',
        'stock',
        'supplier_id',
        'gudang_id'
    ];

    protected $casts = [
        'buyprice' => 'integer',
        'sellprice' => 'integer',
        'stock' => 'integer',
        'supplier_id' => 'integer',
        'gudang_id' => 'integer'
    ];

    // Relationship to Supplier
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    // Relationship to Gudang
    public function gudang()
    {
        return $this->belongsTo(Gudang::class);
    }

    // Relationship to Transaction
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    // Relationship to Categories
    public function categories()
    {
        return $this->hasMany(Category::class);
    }
}