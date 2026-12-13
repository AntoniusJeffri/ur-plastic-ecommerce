<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'product_id', 'variant_id', 'quantity'];

    protected $casts = ['variant_id' => 'integer', 'quantity' => 'integer'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }

    public function getUnitPriceAttribute()
    {
        return $this->product->final_price + ($this->variant->additional_price ?? 0);
    }

    public function getSubtotalAttribute()
    {
        return round($this->unit_price * $this->quantity, 2);
    }

    public function availableQuantity(int $otherQuantity): int
    {
        $available = max(0, $this->product->stock - $otherQuantity);

        return $this->variant ? min($available, $this->variant->stock) : $available;
    }

    public static function validateQuantities(Collection $items): void
    {
        foreach ($items->groupBy('product_id') as $productItems) {
            $product = $productItems->first()->product;
            $totalQuantity = $productItems->sum('quantity');
            $variantQuantities = $productItems->groupBy('variant_id')
                ->map(fn ($variantItems) => $variantItems->sum('quantity'));

            foreach ($productItems as $item) {
                if (!$product->is_active) {
                    throw ValidationException::withMessages(['quantity' => "{$product->name} sudah tidak tersedia."]);
                }

                if ($item->variant ? $item->variant->product_id !== $product->id : $product->variants_count > 0) {
                    throw ValidationException::withMessages(['quantity' => "Pilih varian yang tersedia untuk {$product->name}."]);
                }

                $minimum = max(1, $product->min_order);
                if ($item->quantity < $minimum) {
                    throw ValidationException::withMessages(['quantity' => "Minimum pembelian {$product->name} adalah {$minimum} pcs."]);
                }

                $variantQuantity = $variantQuantities[$item->variant_id];
                if ($variantQuantity > $item->availableQuantity($totalQuantity - $variantQuantity)) {
                    throw ValidationException::withMessages(['quantity' => "Jumlah pesanan {$product->name} melebihi stok yang tersedia."]);
                }
            }
        }
    }
}
