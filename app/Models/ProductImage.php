<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    public const PLACEHOLDER_PATH = 'products/placeholder.png';

    use HasFactory;

    protected $fillable = ['product_id', 'image_path', 'is_primary', 'order_number'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
