<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = ['type', 'user_id', 'data', 'subject', 'read_at', 'link', 'id'];
}
