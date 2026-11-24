<?php

namespace Modules\Listing\App\Models\Chat;

use App\Models\User;
use App\Observers\ConversationObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Modules\Listing\App\Models\Ad;

#[observedBy([ConversationObserver::class])]
class Conversation extends Model
{


    //public $timestamps = false;

    protected $fillable = ['slug', 'receiver_id', 'sender_id', 'ad_id', 'status', 'preview_text', 'sender_unread_messages_count', 'receiver_unread_messages_count'];

    public function Ad()
    {
        return $this->belongsTo(Ad::class);
    }

    public function Sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function Receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function chats()
    {
        return $this->hasMany(Chat::class, 'conversation_id');
    }
}