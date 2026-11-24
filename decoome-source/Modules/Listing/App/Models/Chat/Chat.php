<?php

namespace Modules\Listing\App\Models\Chat;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    public $timestamps = false;

    protected $fillable = ['conversation_id', 'user_id', 'body', 'send_at', 'status', 'type'];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}