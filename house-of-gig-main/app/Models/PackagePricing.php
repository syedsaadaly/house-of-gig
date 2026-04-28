<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackagePricing extends Model
{

    protected $fillable = [
        'package_id',
        'name',
        'stripe_price_id',
        'price',
        'interval',
        'interval_count',
    ];
    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}
