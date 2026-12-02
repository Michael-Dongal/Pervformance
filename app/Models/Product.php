<?php
// app/Models/Product.php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasImage;

    protected $fillable = [
        'name',
        'category',
        'kind',
        'requestable',
        'description',
        'image',
    ];

    // One product can have many variants (styles)
    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }
}