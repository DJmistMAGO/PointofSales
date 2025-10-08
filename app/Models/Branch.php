<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $fillable = ['name', 'address'];

    public function productStocks()
    {
        return $this->hasMany(ProductStock::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}
