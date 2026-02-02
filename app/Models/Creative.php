<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Creative extends Model
{


    protected $guarded = [];


    protected $casts = [
        'meta' => 'array',
    ];


    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function assets()
    {
        return $this->hasMany(CreativeAsset::class);
    }

    public function ads()
    {
        return $this->belongsToMany(Ad::class, 'ad_creative')->withPivot(['is_active', 'meta']);;
    }
}
