<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'asset_id';

    /**
     * The "type" of the primary key ID.
     *
     * @var string
     */
    protected $keyType = 'int';

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = true;

    protected $fillable = [
        'asset_code',
        'qr_code_value',
        'barcode_value',
        'asset_name',
        'department',
        'category',
        'acquisition_date',
        'acquisition_cost',
        'status',
        'qr_code_path',
        'unit_heads_id',
    ];

    public function accountabilities()
    {
        return $this->hasMany(AssetAccountability::class, 'asset_id');
    }

    public function assetLocations()
    {
        return $this->hasMany(\App\Models\AssetLocation::class, 'asset_id');
    }

    /**
     * Most recent assigned location (if any).
     */
    public function latestLocation()
    {
        // Use assign_date as the column for determining the "latest" record
        return $this->hasOne(\App\Models\AssetLocation::class, 'asset_id')->latestOfMany('assign_date');
    }

    public function requests()
    {
        // migration created the foreign key as `create_asset_id`, use that
        return $this->hasMany(AssetRequest::class, 'create_asset_id');
    }
    
    /**
     * The user who is currently assigned to the asset (accountable user).
     */
    public function accountableUser()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
}
