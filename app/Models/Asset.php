<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;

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
    ];

    public function accountabilities()
    {
        return $this->hasMany(AssetAccountability::class, 'asset_id');
    }

    public function requests()
    {
        return $this->hasMany(AssetRequest::class, 'asset_id');
    }
}
