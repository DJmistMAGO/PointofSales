<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'barcode', 'price'];

    public function productStocks()
    {
        return $this->hasMany(ProductStock::class);
    }

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }
}
