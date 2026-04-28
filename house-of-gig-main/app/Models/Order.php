<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'package_pricing_id',
        'vendor_id',
        'package_id',
        'amount',
        'currency',
        'payment_intent_id',
        'status',
        'stripe_subscription_id',
    ];

    public function package()
    {
        return $this->belongsTo(Package::class)->withTrashed();
    }

    public function pricing()
    {
        // This connects the order to the specific price point (Monthly/Annual etc)
        return $this->belongsTo(PackagePricing::class, 'package_pricing_id');
    }
    public function vendor()
    {
        return $this->belongsTo(VendorProfile::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
