<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SyncLog extends Model
{



    protected $guarded = [];


    protected $casts = [
        'details' => 'array',
    ];

    /*
     |--------------------------------------------------------------------------
     | Relationships
     |--------------------------------------------------------------------------
     */

    public function job()
    {
        return $this->belongsTo(\App\Models\SyncJob::class, 'sync_job_id');
    }


}
