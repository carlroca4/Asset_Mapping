<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Location;
use App\Models\Asset;

class AssetLocation extends Model
{
    use HasFactory;

    /**
     * Primary key for this model (matches migration)
     * @var string
     */
    protected $primaryKey = 'asset_location_id';

    /**
     * The "type" of the primary key ID.
     * @var string
     */
    protected $keyType = 'int';

    /**
     * Indicates if the IDs are auto-incrementing.
     * @var bool
     */
    public $incrementing = true;
    protected $fillable = ['asset_id', 'location_id', 'assign_date', 'is_current'];

    public function location()
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }
}
