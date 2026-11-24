<?php

namespace Modules\Listing\App\Models;

use Illuminate\Database\Eloquent\Model;

class BookMark extends Model
{


    protected $fillable = ['user_id', 'ad_id'];

    public function ad(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Ad::class);
    }
}