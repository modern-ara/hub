<?php

namespace Modules\Listing\App\Models;

use Illuminate\Database\Eloquent\Model;

class SecurePayment extends Model
{
    public $timestamps = true;
    protected $fillable = ['status', 'accepted_at', 'due_date', 'ad_details', 'amount', 'seller_id', 'buyer_id', 'ad_id', 'buyer_note', 'seller_note', 'released_at', 'inventory_applied_at', 'tracking_code', 'transaction_id', 'refund_transaction_id', 'tax_amount', 'buyer_commission_amount', 'seller_commission_amount', 'total_paid_amount', 'buyer_description', 'buyer_attachment', 'additional_attachments', 'quantity'];
    protected $casts = [
        'inventory_applied_at' => 'datetime',
        'quantity' => 'integer',
    ];

    public function seller()
    {
        return $this->hasOne('App\Models\User', 'id', 'seller_id');
    }

    public function buyer()
    {
        return $this->hasOne('App\Models\User', 'id', 'buyer_id');
    }

    public function ad()
    {
        return $this->hasOne(Ad::class, 'id', 'ad_id');
    }
}
