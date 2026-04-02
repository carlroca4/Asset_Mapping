<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetRequest extends Model
{
    protected $table = 'asset_requests';

    protected $fillable = [
        'asset_id', 'user', 'request_type', 'description', 'status', 'request_date', 'approved_by'
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'user');
    }
}
