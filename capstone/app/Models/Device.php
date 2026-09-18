<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    protected $fillable = [
        'serial',
        'model',
        'status',
    ];

    public function bandwidthLogs()
    {
        return $this->hasMany(BandwidthLog::class);
    }
}