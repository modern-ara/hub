<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

//use Pishran\LaravelPersianString\HasPersianString;


class City extends Model
{
    public $timestamps = false;
    protected $fillable = ['slug', 'name', 'longitude_and_latitude', 'featured', 'province_id'];

    protected $casts = [
        'featured' => 'boolean',
    ];

    //use HasFactory, HasPersianString;

    /**
     * Get the province that owns the city
     */
    public function province()
    {
        return $this->belongsTo(State::class, 'province_id');
    }

    public function ads(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\Modules\Listing\App\Models\Ad::class, 'city_id');
    }

    public function neighborhoods()
    {
        return $this->hasMany(\Modules\Listing\App\Models\Neighborhood::class, 'city_id');
    }
}