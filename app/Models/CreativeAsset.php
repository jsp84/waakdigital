<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreativeAsset extends Model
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

    public function creative()
    {
        return $this->belongsTo(Creative::class);
    }

    public function hotelImage()
    {
        return $this->belongsTo(HotelImage::class);
    }
}
