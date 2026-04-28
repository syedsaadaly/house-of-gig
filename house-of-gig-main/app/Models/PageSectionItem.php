<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageSectionItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_section_id',
        'order',
    ];

    public function section()
    {
        return $this->belongsTo(PageSection::class, 'page_section_id');
    }

    public function fieldData()
    {
        return $this->hasMany(FieldData::class, 'item_id');
    }
}
