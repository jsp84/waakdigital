<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdDailyMetric extends Model
{


    protected $guarded = [];


    protected $casts = [
        'date' => 'date',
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

}
