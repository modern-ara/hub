<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Log extends Model
{
    protected $fillable = ['ip', 'description', 'user_id', 'json'];

    

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}