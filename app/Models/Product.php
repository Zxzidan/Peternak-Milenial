<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'product_category_id',
        'region_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'unit',
        'image_path',
        'is_verified',
        'verification_status',
        'rejection_reason',
        'status',
    ];

    protected static function booted(): void
    {
        static::creating(function (Product $product): void {
            if ($product->verification_status === 'verified') {
                $product->is_verified = true;
                $product->rejection_reason = null;
            } elseif (in_array($product->verification_status, ['pending', 'rejected'], true)) {
                $product->is_verified = false;
            } else {
                $product->verification_status = $product->is_verified ? 'verified' : 'pending';
            }
        });

        static::updating(function (Product $product): void {
            if ($product->isDirty('verification_status') && ! $product->isDirty('is_verified')) {
                if ($product->verification_status === 'verified') {
                    $product->is_verified = true;
                    $product->rejection_reason = null;
                } else {
                    $product->is_verified = false;
                }
            } elseif ($product->isDirty('is_verified') && ! $product->isDirty('verification_status')) {
                if ($product->is_verified) {
                    $product->verification_status = 'verified';
                    $product->rejection_reason = null;
                } elseif ($product->verification_status !== 'rejected') {
                    $product->verification_status = 'pending';
                }
            }
        });
    }

    public function isRejected(): bool
    {
        return $this->verification_status === 'rejected';
    }

    public function isPendingVerification(): bool
    {
        return ! $this->is_verified && ! $this->isRejected();
    }

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'is_verified' => 'boolean',
        ];
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
