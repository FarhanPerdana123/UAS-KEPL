<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gudang extends Model
{
    use HasFactory;

    protected $table = 'gudang';

    protected $fillable = [
        'name',
        'address',
        'phone'
    ];

    // Relationship to Products
    public function products()
    {
        return $this->hasMany(Product::class, 'gudang_id');
    }
}
