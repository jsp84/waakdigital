<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdConnection extends Model
{

    protected $guarded = [];



    protected $casts = [
        'expires_at' => 'datetime',
        'credentials' => 'array',
        'meta' => 'array',
    ];

    public function adAccounts()
    {
        return $this->hasMany(AdAccount::class);
    }


}
