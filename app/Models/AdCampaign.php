<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdCampaign extends Model
{


    protected $guarded = [];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'daily_budget_micros' => 'integer',
        'total_budget_micros' => 'integer',
        'targeting' => 'array',
        'meta' => 'array',
        'external' => 'array',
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

    public function adSets()
    {
        return $this->hasMany(AdSet::class);
    }
}
