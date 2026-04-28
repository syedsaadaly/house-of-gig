<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Membership extends Model
{
    const TYPE_USER = 'user';
    const TYPE_VENDOR = 'vendor';

    protected $fillable = [
        'name',
        'description',
        'price',
        'currency',
        'interval',
        'interval_count',
        'stripe_product_id',
        'stripe_price_id',
        'status',
        'user_type',
        'package_type',
        'vendor_listings_count',
        'photos_allowed',
    ];

    protected $casts = [
        'price'        => 'decimal:2',
        'status'       => 'boolean',
        'interval_count' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeUser($query)
    {
        return $query->where('user_type', self::TYPE_USER);
    }

    public function scopeVendor($query)
    {
        return $query->where('user_type', self::TYPE_VENDOR);
    }

    public function getDurationTextAttribute()
    {
        if ($this->interval === 'month') {
            return $this->interval_count == 1
                ? 'Monthly'
                : $this->interval_count . ' Months';
        }

        if ($this->interval === 'year') {
            return 'Yearly';
        }

        return '';
    }
}
