<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class VendorProfile extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'user_id',
        'profession',
        'location',
        'tagline',
        'about',
        'experience',
        'phone',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
     public function services()
    {
        return $this->hasMany(Service::class, 'vendor_id');
    }

    public function packages()
    {
        return $this->hasMany(Package::class, 'vendor_id');
    }

    // public function reviews()
    // {
    //     return $this->hasMany(Review::class);
    // }
}
