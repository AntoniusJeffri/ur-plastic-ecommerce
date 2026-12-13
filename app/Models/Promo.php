<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'description', 'discount_type', 'discount_value',
        'min_purchase', 'max_discount', 'usage_limit', 'used_count',
        'is_active', 'expired_at',
    ];

    protected $casts = [
        'expired_at' => 'datetime',
    ];

    public function isValid($subtotal = 0)
    {
        if (!$this->is_active) return false;
        if ($this->expired_at && $this->expired_at->isPast()) return false;
        if ($this->usage_limit && $this->used_count >= $this->usage_limit) return false;
        if ($subtotal < $this->min_purchase) return false;
        return true;
    }

    public function calculateDiscount($subtotal)
    {
        $discount = $this->discount_value;
        if ($this->discount_type === 'percent') {
            $discount = $subtotal * $this->discount_value / 100;
            if ($this->max_discount) {
                $discount = min($discount, $this->max_discount);
            }
        }

        return round(max(0, min($discount, $subtotal)), 2);
    }
}
