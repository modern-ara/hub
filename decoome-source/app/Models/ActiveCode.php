<?php

namespace App\Models;

use App\Helpers\Configs;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ActiveCode extends Model
{


    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'code',
        'expired_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeCheckActiveCode($query, $user, $code): bool
    {
        if ((app()->environment() == 'demo' && !request()->session()->has('AccessDemo') || (app()->islocal()) && ($code == '123456'))) {
            return true;
        }

        // $result = $user->activecode()->where('code', '=', $code)->where('user_id', '=', $user->id)->first();
        $result = DB::table('active_codes')->where('user_id', $user->id)->where('code', $code)->exists();

        $now = now();
        $activeCodes = Activecode::all();
        foreach ($activeCodes as $activeCode) {
            if ($activeCode->expired_at >= $now) {
                $activeCode->delete();
            }
        }

        if ($result) {
            $user->activecode()->where('code', '=', $code)->where('user_id', '=', $user->id)->delete();

            return true;
        } else {
            return false;
        }
    }

    public function scopeGenerateActiveCode($query, $user)
    {
        if ($code = DB::table('active_codes')->where('user_id', $user->id)->first()) {
            $code = $code->code;
        } else {
            do {
                $code = mt_rand(100000, 999999);
            } while ((bool)DB::table('active_codes')->where('code', $code)->where('user_id', $user->id)->exists());
            DB::table('active_codes')->insert([
                'code' => $code,
                'expired_at' => now()->addMinutes(10),
                'user_id' => $user->id,
            ]);
        }

        return $code;
    }

    private function checkCodeIsUnique($user, int $code): bool
    {
        return (bool)$user->activecode()->wherecode($code)->first();
    }
}