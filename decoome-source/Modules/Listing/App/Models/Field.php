<?php

namespace Modules\Listing\App\Models;

use Illuminate\Database\Eloquent\Model;

//use Pishran\LaravelPersianString\HasPersianString;


class Field extends Model
{


    //use HasFactory, HasPersianString;

    public $timestamps = false;

    protected $fillable = [
        'name',
        'help_text',
        'unique_id',
        'validations',
        'answers',
        'type',
        'fieldable_type',
        'fieldable_id',
        'suffix',
        'icon',
        'order',
        'translations',
        'lang',
        'labeled',
        'list_id',
        'searchable',
        'admin_only',
        'conditional_logic',
    ];

    protected $casts = [
        'conditional_logic' => 'array',
    ];

    public function fieldable(): \Illuminate\Database\Eloquent\Relations\MorphTo
    {
        return $this->morphTo();
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }
}
