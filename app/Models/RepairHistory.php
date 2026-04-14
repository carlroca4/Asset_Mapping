<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RepairHistory extends Model
{
    protected $fillable = [
        'asset_id',
        'request_id',
        'repair_description',
        'repair_date',
        'repair_cost',
        'result',
        'recorded_by',
        'technician_notes',
    ];

    protected $casts = [
        'repair_date' => 'datetime',
        'repair_cost' => 'decimal:2',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function request()
    {
        return $this->belongsTo(AssetRequest::class, 'request_id');
    }
}