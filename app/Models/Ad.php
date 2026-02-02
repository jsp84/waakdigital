<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{



    protected $casts = [
        'meta' => 'array',
        'external' => 'array',
    ];


    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function adSet()
    {
        return $this->belongsTo(AdSet::class);
    }

    public function creatives()
    {
        return $this->belongsToMany(Creative::class, 'ad_creative')->withPivot(['is_active', 'meta']);
    }
}
