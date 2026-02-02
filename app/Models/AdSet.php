<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdSet extends Model
{

    protected $guarded = [];


    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'daily_budget_micros' => 'integer',
        'bid_micros' => 'integer',
        'placements' => 'array',
        'targeting' => 'array',
        'meta' => 'array',
        'external' => 'array',
    ];


    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function campaign()
    {
        return $this->belongsTo(AdCampaign::class, 'ad_campaign_id');
    }

    public function ads()
    {
        return $this->hasMany(Ad::class);
    }
}
