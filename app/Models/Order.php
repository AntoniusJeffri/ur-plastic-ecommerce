<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'order_number', 'recipient_name', 'email', 'phone',
        'address', 'city', 'province', 'postal_code', 'company',
        'shipping_method', 'shipping_cost', 'subtotal', 'discount_amount',
        'total', 'promo_code', 'special_note', 'payment_method',
        'payment_status', 'order_status', 'paid_at', 'invoice_number',
        'payment_expires_at', 'reserved_promo_id',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'payment_expires_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function scopeAwaitingPayment($query)
    {
        return $query->where('payment_status', 'pending')->where('order_status', '!=', 'cancelled');
    }

    public function scopeAwaitingReview($query)
    {
        return $query->where('payment_status', 'paid')->where('order_status', 'delivered')->doesntHave('reviews');
    }

    public function getAwaitingPaymentAttribute(): bool
    {
        return $this->payment_status === 'pending' && $this->order_status !== 'cancelled';
    }

    public function getPaymentExpiredAttribute(): bool
    {
        return $this->awaiting_payment && $this->payment_expires_at !== null
            && $this->payment_expires_at->lte(now());
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => 'warning',
            'confirmed' => 'info',
            'processing' => 'primary',
            'shipped' => 'secondary',
            'delivered' => 'success',
            'cancelled' => 'danger',
        ];
        return $badges[$this->order_status] ?? 'secondary';
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            'pending' => 'Pending',
            'confirmed' => 'Dikonfirmasi',
            'processing' => 'Diproses',
            'shipped' => 'Dikirim',
            'delivered' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];
        return $labels[$this->order_status] ?? $this->order_status;
    }

    public function getPaymentMethodLabelAttribute()
    {
        $labels = [
            'bca_va' => 'BCA Virtual Account',
            'bri_va' => 'BRI Virtual Account',
            'cimb_va' => 'CIMB Virtual Account',
            'mandiri_va' => 'Mandiri Virtual Account',
            'qris' => 'QRIS',
        ];
        return $labels[$this->payment_method] ?? $this->payment_method;
    }
}
