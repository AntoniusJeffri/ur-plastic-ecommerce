<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name', 'company_name', 'email', 'product_type',
        'quantity', 'message', 'status', 'admin_reply',
    ];
}
