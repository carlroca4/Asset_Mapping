<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $primaryKey = 'reports_id';

    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'maintenance_id',
        'repair_id',
        'user_id',
        'description',
        'status',
        'notes',
    ];

    protected $casts = [
        'notes' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}

