<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Event extends Model implements HasMedia
{
    use InteractsWithMedia;
    
    protected $fillable = [
        'event_name',
        'description',
        'event_date',
        'location',
        'image',
        'ticket_info',
        'organizer_name',
        'organizer_email',
        'organizer_phone'
    ];
}
