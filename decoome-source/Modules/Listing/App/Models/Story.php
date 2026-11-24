<?php

namespace Modules\Listing\App\Models;

use Illuminate\Database\Eloquent\Model;

class Story extends Model
{
    protected $fillable = [
        'title',
        'type',
        'link',
        'expire_at',
        'media_path',
    ];

    protected $casts = [
        'expire_at' => 'datetime',
    ];
}