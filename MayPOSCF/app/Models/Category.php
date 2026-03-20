<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'image'];

    public function products()
    {
        // hasMany nghĩa là "Có nhiều"
        return $this->hasMany(Product::class);
    }
}
