<?php

namespace Modules\Listing\App\Models;

use Illuminate\Database\Eloquent\Model;

class like extends Model
{


    public $timestamps = false;

    protected $fillable = ['user_id', 'ad_id'];

    public function ad(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Ad::class);
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}