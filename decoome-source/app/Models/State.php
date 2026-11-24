<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    protected $table = 'provinces';

    public $timestamps = false;

    protected $fillable = ['slug', 'name', 'localName', 'country_id'];

    public function cities()
    {
        return $this->hasMany(City::class, 'province_id');
    }
}