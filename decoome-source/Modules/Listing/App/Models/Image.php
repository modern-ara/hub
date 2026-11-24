<?php

namespace Modules\Listing\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Image extends Model
{
    use softDeletes;

    public $timestamps = false;

    protected $fillable = ['path', 'ad_id', 'order'];

    public function ad()
    {
        return $this->belongsTo(Ad::class);
    }
}
