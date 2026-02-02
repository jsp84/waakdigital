<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdAccount extends Model
{


    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
        'meta' => 'array',
        'external' => 'array',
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

    public function campaigns()
    {
        return $this->hasMany(AdCampaign::class);
    }

    public function connection()
    {
        return $this->belongsTo(AdConnection::class, 'ad_connection_id');
    }

}
