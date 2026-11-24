<?php

namespace Modules\Listing\App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'user_id',
        'business_type_id',
        'activation_payment_mode',
        'description',
        'physical_address',
        'website_url',
        'website_label',
        'social_links',
        'business_details',
        'business_shipping_cost',
        'status',
        'is_special',
        'special_approved_at',
        'business_approved_at',
        'activation_expires_at',
        'profile',
        'cover_image',
        'name',
        'slug',
        'details',
        'registered_at'
    ];

    protected $casts = [
        'social_links' => 'array',
        'business_details' => 'array',
        'is_special' => 'boolean',
        'registered_at' => 'datetime',
        'special_approved_at' => 'datetime',
        'business_approved_at' => 'datetime',
        'activation_expires_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function businessType()
    {
        return $this->belongsTo(\Modules\Business\App\Models\BusinessType::class, 'business_type_id');
    }

    public function followers()
    {
        return $this->hasMany(\Modules\Business\App\Models\BusinessFollower::class);
    }
}
