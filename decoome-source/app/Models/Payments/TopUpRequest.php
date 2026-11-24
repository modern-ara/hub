<?php

namespace App\Models\Payments;

use Modules\Listing\App\Models\Ad;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class TopUpRequest extends Model
{
    public const PURPOSE_WALLET_TOP_UP = 'wallet_top_up';

    public const PURPOSE_AD_SUBMIT = 'ad_submit';

    public const PURPOSE_AD_BOOST_PIN = 'ad_boost_pin';

    public const PURPOSE_AD_BOOST_REPUBLISH = 'ad_boost_republish';

    public const PURPOSE_AD_BOOST_RENEW = 'ad_boost_renew';

    public const PURPOSE_AD_BOOST_SPECIAL = 'ad_boost_special';

    public const PURPOSE_AD_BOOST_STORY = 'ad_boost_story';

    public const PURPOSE_AD_BOOST_SOCIAL_SHARE = 'ad_boost_social_share';

    protected $fillable = [
        'amount',
        'description',
        'status',
        'user_id',
        'receipt_path',
        'ad_id',
        'purpose',
        'boost_days',
        'boost_image_id',
        'boost_schedule_at',
    ];

    protected $casts = [
        'boost_days' => 'integer',
        'boost_image_id' => 'integer',
        'boost_schedule_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ad()
    {
        return $this->belongsTo(Ad::class, 'ad_id');
    }

    public function resolvedPurpose(): string
    {
        if (filled($this->purpose)) {
            return (string) $this->purpose;
        }

        return $this->ad_id ? self::PURPOSE_AD_SUBMIT : self::PURPOSE_WALLET_TOP_UP;
    }

    public function isAdSubmitPurpose(): bool
    {
        return $this->resolvedPurpose() === self::PURPOSE_AD_SUBMIT;
    }

    public function isBoostPurpose(): bool
    {
        return in_array($this->resolvedPurpose(), [
            self::PURPOSE_AD_BOOST_PIN,
            self::PURPOSE_AD_BOOST_REPUBLISH,
            self::PURPOSE_AD_BOOST_RENEW,
            self::PURPOSE_AD_BOOST_SPECIAL,
            self::PURPOSE_AD_BOOST_STORY,
            self::PURPOSE_AD_BOOST_SOCIAL_SHARE,
        ], true);
    }
}
