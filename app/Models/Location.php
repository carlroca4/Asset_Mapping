<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Location extends Model
{
    use HasFactory;

    /**
     * Primary key matches migrations
     * @var string
     */
    protected $primaryKey = 'location_id';

    protected $keyType = 'int';
    public $incrementing = true;

    protected $fillable = ['building', 'floor', 'room_number', 'description'];
}
