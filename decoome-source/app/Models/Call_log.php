<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Call_log extends Model
{
    

    protected $table = 'calllogs';

    protected $fillable = ['number', 'refferlink', 'ip'];

    protected $attributes = [
        'refferlink' => '#',
        'ip' => '1.1.1.1',
    ];
}