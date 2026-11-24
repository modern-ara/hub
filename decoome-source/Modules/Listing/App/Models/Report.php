<?php

namespace Modules\Listing\App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = ['title', 'reason', 'content', 'user_id', 'reported_user_id', 'ad_id', 'conversation_id', 'status'];

    public function ad()
    {
        return $this->belongsTo(Ad::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function reportedUser()
    {
        return $this->belongsTo(\App\Models\User::class, 'reported_user_id');
    }

    public function conversation()
    {
        return $this->belongsTo(\Modules\Listing\App\Models\Chat\Conversation::class);
    }
}
