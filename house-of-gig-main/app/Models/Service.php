<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Service extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, SoftDeletes;

    protected $fillable = [
        'vendor_id',
        'name',
        'description',
        'details',
        'location',
        'price',
        'category_id',
        'content'
    ];

    protected $casts = [
        'details' => 'array',
        'content' => 'array',
    ];

    public function vendor()
    {
        return $this->belongsTo(VendorProfile::class, 'vendor_id');
    }

    public function category()
    {
        return $this->belongsTo(VendorCategory::class, 'category_id');
    }

    public function packages()
    {
        return $this->belongsToMany(Package::class);
    }

    public function reviews()
    {
        return $this->hasMany(\App\Models\Review::class);
    }

    public function subCategories()
    {
        return $this->belongsToMany(SubCategory::class, 'service_sub_category');
    }

    public function scopeSearch($query, $request)
    {
        return $query
            ->when($request->service, fn ($q) =>
                $q->where('name', 'like', "%{$request->service}%")
            )
            ->when($request->location, fn ($q) =>
                $q->where('location', 'like', "%{$request->location}%")
            )
            ->when($request->category_id, fn ($q) =>
                $q->where('category_id', $request->category_id)
            );
    }

    public function scopeForUserMembership($query, ?string $userPackage, int $allowedVendors) {
        if (!$userPackage || $allowedVendors === 0) {
            return $query->whereNull('id');
        }

        return $query
            ->whereHas('vendor', function ($q) use ($userPackage) {
                $q->allowedForUser($userPackage);
            })
            ->with(['vendor' => function ($q) use ($userPackage) {
                $priority = VendorProfile::packagePriority($userPackage);

                $q->orderByRaw(
                    "FIELD(package_type, '" . implode("','", $priority) . "')"
                );
            }])
            ->limit($allowedVendors);
    }
}
