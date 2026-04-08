<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetRequest extends Model
{
    protected $table = 'asset_requests';

    protected $fillable = [
        'asset_id',
        'user',           // your migration uses 'user' (not user_id)
        'request_type',
        'description',
        'status',
        'request_date',
        'approved_by',
        'image_path'
    ];

    protected $casts = [
        'request_date' => 'datetime',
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
?>