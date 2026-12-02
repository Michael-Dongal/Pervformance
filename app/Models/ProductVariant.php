<?php
// app/Models/ProductVariant.php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    use HasImage;

    protected $fillable = [
        'product_id',
        'name',
        'image',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
