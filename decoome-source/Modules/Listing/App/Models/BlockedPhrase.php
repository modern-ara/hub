<?php

namespace Modules\Listing\App\Models;

use Illuminate\Database\Eloquent\Model;

//use Modules\Listing\Database\factories\BlockedPhraseFactory;

class BlockedPhrase extends Model
{
    //use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    protected static function newFactory(): BlockedPhraseFactory
    {
        //return BlockedPhraseFactory::new();
    }
}