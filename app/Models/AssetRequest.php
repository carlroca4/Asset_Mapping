<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetRequest extends Model
{
    protected $table = 'asset_requests';
    protected $primaryKey = 'request_id';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = true;

    protected $fillable = [
        'create_asset_id',
        'user_id',
        'request_type',
        'sap_pr_description',
        'nature_of_request',
        'item_type',
        'type_of_request',
        'purpose',
        'special_instruction',
        'date_requested',
        'date_needed',
        'pr_number',
        'status',
        'academic_director_approved_by',
        'executive_assistant_approved_by',
        'final_admin_approved_by',
        'academic_director_approved_at',
        'executive_assistant_approved_at',
        'final_admin_approved_at',
        'notes',
        'charge_to',
        'image_path',
    ];

    protected $casts = [
        'date_requested' => 'date',
        'date_needed' => 'date',
        'academic_director_approved_at' => 'datetime',
        'executive_assistant_approved_at' => 'datetime',
        'final_admin_approved_at' => 'datetime',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class, 'create_asset_id');
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
