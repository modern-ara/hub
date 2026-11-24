<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{


    public $timestamps = false;
    protected $fillable = ['user_id', 'balance', 'gift_balance', 'income_balance', 'blocked_balance'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function increase($amount, $type = 'main'): void
    {

        if ($type == 'main' || $type == 'balance') {
            try {
                $this->balance = intval($this->balance) + $amount;
            } catch (\Exception $exception) {
                $this->balance = $amount;
            }
        }

        if ($type == 'gift') {
            try {
                $this->gift_balance = intval($this->gift) + $amount;
            } catch (\Exception $exception) {
                $this->gift_balance = $amount;
            }
        }

        if ($type == 'income') {
            try {
                $this->income_balance = intval($this->income_balance) + $amount;
            } catch (\Exception $exception) {
                $this->income_balance = $amount;
            }
        }
    }
}