<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = ['name', 'origin_region', 'contact_phone', 'address'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}