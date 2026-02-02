<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlatformAsset extends Model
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

    public function adAccount()
    {
        return $this->belongsTo(AdAccount::class);
    }

    public function hotelImage()
    {
        return $this->belongsTo(HotelImage::class);
    }

    public function creativeAsset()
    {
        return $this->belongsTo(CreativeAsset::class);
    }

}
