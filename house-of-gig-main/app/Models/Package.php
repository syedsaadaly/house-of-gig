<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Package extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'vendor_id',
        'name',
        'price',
        'description',
        'details',
        'stripe_product_id'
    ];
    protected $casts = [
        'details' => 'array',
    ];

    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    public function vendorProfile()
    {
        return $this->belongsTo(VendorProfile::class, 'vendor_id');
    }

    public function services()
    {
        return $this->belongsToMany(Service::class);
    }


    public function pricings()
    {
        return $this->hasMany(PackagePricing::class);
    }
}
