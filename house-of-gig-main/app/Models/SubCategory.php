<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model
{
    use HasFactory;

    protected $table = 'vendor_subcategories';

    protected $fillable = ['vendor_category_id', 'name', 'status'];

    public function categories()
    {
        return $this->belongsToMany(
            VendorCategory::class,
            'category_sub_category',
            'sub_category_id',
            'category_id'
        )->withTimestamps();
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'service_sub_category');
    }
}
