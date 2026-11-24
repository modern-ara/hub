<?php

namespace Modules\Listing\App\Models;

use App\Models\City;
use Illuminate\Database\Eloquent\Model;

class Neighborhood extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name',
        'city_id',
        'description',
    ];

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function ads()
    {
        return $this->hasMany(Ad::class);
    }
}
