<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class VendorCategory extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = ['name', 'status', 'description', 'is_feature'];

    public function services()
    {
        return $this->hasMany(Service::class, 'category_id');
    }

    public function subCategories()
    {
        return $this->belongsToMany(
            SubCategory::class,
            'category_sub_category',
            'category_id',
            'sub_category_id'
        )->withTimestamps();
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_feature', 1);
    }

    public function scopeNotFeatured($query)
    {
        return $query->where('is_feature', 0);
    }
}
