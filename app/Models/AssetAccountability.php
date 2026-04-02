<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetAccountability extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_id',
        'user',
        'assign_date',
        'is_current',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }

    public function userObj()
    {
        return $this->belongsTo(User::class, 'user');
    }
}
