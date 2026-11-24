<?php

namespace Modules\Listing\App\Models;

use App\Models\City;
use App\Models\User;
use App\Helpers\Configs;
use App\Traits\HasConfig;
use CyrildeWit\EloquentViewable\Contracts\Viewable;
use CyrildeWit\EloquentViewable\InteractsWithViews;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\AdComment\App\Models\AdComment;
use Modules\Brands\App\Models\Brand;
use Modules\ChildCategory\App\Models\ChildCategory;
use Modules\Listing\App\Models\Chat\Conversation;
use Modules\Listing\App\Observers\adObserver;
use Modules\Listing\Database\Factories\Models\AdFactory as ListingAdFactory;
use Modules\Tags\App\Models\Tag;
use App\Models\Payments\TopUpRequest;

// use Pishran\LaravelPersianString\HasPersianString;

#[observedBy([adObserver::class])]
class Ad extends Model implements Viewable
{
    use HasConfig, HasFactory, InteractsWithViews, softDeletes;

    public const RENEW_DURATION_DAYS = 30;

    protected $casts = [
        'configs' => 'array',
        'discount' => 'integer',
        'discount_start_at' => 'datetime',
        'discount_end_at' => 'datetime',
        'published_at' => 'datetime',
        'expired_at' => 'datetime',
        'inventory' => 'integer',
        'purchased_count' => 'integer',
        'discount_inventory' => 'integer',
    ];

    // use HasFactory, softDeletes, HasPersianString;
    protected $removeViewsOnDelete = false;

    protected $fillable = [
        'title',
        'description',
        'city_id',
        'description',
        'category_id',
        'main_category_id',
        'user_id',
        'status',
        'price',
        'slug',
        'type',
        'location',
        'published_at',
        'expired_at',
        'reject_reason',
        'thumb',
        'city_name',
        'details',
        'sub_category_id',
        'likes_count',
        'aparat_video',
        'submit_price',
        'payment_status',
        'content',
        'brand_id',
        'badges',
        'child_category_id',
        'discount',
        'discount_start_at',
        'discount_end_at',
        'discount_inventory',
        'inventory',
        'purchased_count',
        'neighborhood_id',
        'schedule',
        'pricing',
        'link',
        'labels',
        'currency',
        'tier',
    ];

    protected static function newFactory(): ListingAdFactory
    {
        return ListingAdFactory::new();
    }

    public function mainCategory()
    {
        return $this->belongsTo(MainCategory::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class);
    }

    public function childCategory()
    {
        return $this->belongsTo(ChildCategory::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function likes()
    {
        return $this->hasMany(like::class);
    }

    public function bookmarks()
    {
        return $this->hasMany(BookMark::class);
    }

    public function notes(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Note::class);
    }

    public function numericPrice()
    {
        if ($this->price == '0' || (!$this->price)) {
            return dynamic_text('ads.agreed_price');
        } elseif (is_numeric($this->price)) {
            return number_format($this->price);
        } else {
            return null;
        }
    }

    public function comments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(AdComment::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function first_image_url(): string
    {
        if ($this->thumb) {
            return str_replace('\\', '/', 'storage/' . $this->images()->first()->path);
        } else {
            return '/storage/photos/default_image.png';
        }
    }

    public function images()
    {
        return $this->hasMany(Image::class);
    }

    public function videos()
    {
        return $this->hasMany(Video::class);
    }

    public function is_published_before()
    {
        return DB::table('published_ads')->where('ad_id', $this->id)->count();
    }

    public function is_draft()
    {
        return DB::table('draft_ads')->where('ad_id', $this->id)->count();
    }

    public function publish()
    {
        try {
            DB::table('published_ads')->insert([
                'ad_id' => $this->id,
                'published_at' => now(),
            ]);
            DB::table('draft_ads')->where('ad_id', $this->id)->delete();
            $this->update([
                'published_at' => now(),
            ]);
        } catch (\Exception $exception) {

        }
        $this->republish();
    }

    public function republish()
    {
        $this->update([
            'published_at' => now(),
        ]);
    }

    public function getLeafCategoryModel()
    {
        return (Configs::get('ChildCategory_module', 0) ? $this->childCategory : null)
            ?? $this->subCategory
            ?? $this->category
            ?? $this->mainCategory;
    }

    public function getExpiryDurationDays(): int
    {
        $defaultDays = max(1, (int) \App\Helpers\Configs::get('ads_expire_time', 30));
        $category = $this->getLeafCategoryModel();

        if (! $category) {
            return $defaultDays;
        }

        $configs = $category->configs;

        if (is_string($configs)) {
            $configs = json_decode($configs, true);
        }

        $days = data_get($configs, 'ad_expiry_days', 0);

        if (! is_numeric($days)) {
            return $defaultDays;
        }

        $days = (int) $days;

        if ($days === 0) {
            return $defaultDays;
        }

        return max(1, $days);
    }

    public function refreshExpiryFrom(?Carbon $from = null): Carbon
    {
        $from ??= now();
        $expiredAt = $from->copy()->addDays($this->getExpiryDurationDays());

        $this->update([
            'expired_at' => $expiredAt,
        ]);

        return $expiredAt;
    }

    public function extendExpiry(int $days = self::RENEW_DURATION_DAYS): Carbon
    {
        $baseDate = $this->expired_at instanceof Carbon && $this->expired_at->isFuture()
            ? $this->expired_at->copy()
            : now();

        $expiredAt = $baseDate->copy()->addDays(max(1, $days));

        $this->update([
            'expired_at' => $expiredAt,
        ]);

        return $expiredAt;
    }

    public function ensureExpiredAt(): ?Carbon
    {
        if ($this->expired_at instanceof Carbon) {
            return $this->expired_at;
        }

        $baseDate = $this->published_at instanceof Carbon
            ? $this->published_at->copy()
            : ($this->created_at instanceof Carbon ? $this->created_at->copy() : null);

        if (! $baseDate) {
            return null;
        }

        return $this->refreshExpiryFrom($baseDate);
    }

    public function isRenewWindowOpen(int $days = 10): bool
    {
        if (! \App\Helpers\Configs::get('remove_expired_ads', 0)) {
            return false;
        }

        if ($this->status !== 'published') {
            return false;
        }

        $expiredAt = $this->expired_at instanceof Carbon
            ? $this->expired_at
            : $this->ensureExpiredAt();

        if (! $expiredAt) {
            return false;
        }

        return $expiredAt->lte(now()->addDays($days));
    }

    public function getRejectReason()
    {
        return DB::table('ads_data')->where('ad_id', $this->id);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function Conversation(): HasOne
    {
        return $this->hasOne(Conversation::class);
    }

    public function topUpRequests()
    {
        return $this->hasMany(TopUpRequest::class, 'ad_id')
            ->where(function ($query) {
                $query->whereNull('purpose')
                    ->orWhere('purpose', TopUpRequest::PURPOSE_AD_SUBMIT);
            });
    }

    public function latestTopUpRequest(): HasOne
    {
        return $this->hasOne(TopUpRequest::class, 'ad_id')
            ->where(function ($query) {
                $query->whereNull('purpose')
                    ->orWhere('purpose', TopUpRequest::PURPOSE_AD_SUBMIT);
            })
            ->latestOfMany();
    }

    public function neighborhood(): BelongsTo
    {
        return $this->belongsTo(Neighborhood::class);
    }

    public function isOpen($currentDay = null, $currentHour = null): ?bool
    {
        if ($this->schedule) {
            $schedule = json_decode($this->schedule, true);
            foreach ($schedule as $entry) {
                if ($entry['day'] === $currentDay) {
                    foreach ($entry['ranges'] as $range) {
                        if ($currentHour >= $range['start'] && $currentHour <= $range['end']) {
                            return true;
                        }
                    }
                }
            }

            return false;
        } else {
            return null;
        }
    }

    public function isFullTime(string $dayName): bool
    {
        $schedule = $this->schedule;

        if (is_null($schedule)) {
            return false;
        }

        if (!is_array($schedule)) {
            $schedule = json_decode($schedule, true);
        }

        foreach ($schedule as $entry) {
            if (isset($entry['day']) && $entry['day'] === $dayName) {
                return isset($entry['is_full_time']) && $entry['is_full_time'] === true;
            }
        }

        return false;
    }

    public function configs(string $key)
    {
        return $this->getEffectiveConfig($key, false) === true;
    }

    public function getEffectiveConfig(string $key, $default = null)
    {
        if ($this->configs && array_key_exists($key, $this->configs)) {
            return $this->configs[$key];
        }

        $child = Configs::get('ChildCategory_module', 0) ? $this->childCategory : null;
        $sub = $child?->parentCategory ?? $this->subCategory;
        $cat = $sub?->parentCategory ?? $this->category;
        $main = $cat?->parentCategory ?? $this->mainCategory;

        foreach ([$child, $sub, $cat, $main] as $category) {
            if ($category && method_exists($category, 'getEffectiveConfig')) {
                $value = $category->getEffectiveConfig($key);
                if (!is_null($value)) {
                    return $value;
                }
            }
        }

        return $this->defaultConfigs[$key] ?? $default;
    }

    public function hasActiveDiscount(?Carbon $at = null): bool
    {
        $at ??= now();

        if (! is_numeric($this->price) || (float) $this->price <= 0) {
            return false;
        }

        if (! is_numeric($this->discount) || (int) $this->discount <= 0) {
            return false;
        }

        if ($this->discount_start_at instanceof Carbon && $this->discount_start_at->greaterThan($at)) {
            return false;
        }

        if ($this->discount_end_at instanceof Carbon && $this->discount_end_at->lessThanOrEqualTo($at)) {
            return false;
        }

        if (is_numeric($this->discount_inventory) && (int) $this->discount_inventory > 0) {
            $remainingDiscountInventory = (int) $this->discount_inventory - (int) ($this->purchased_count ?? 0);
            if ($remainingDiscountInventory <= 0) {
                return false;
            }
        }

        return true;
    }

    public function getDiscountedPrice(): ?float
    {
        if (! $this->hasActiveDiscount()) {
            return is_numeric($this->price) ? (float) $this->price : null;
        }

        $price = (float) $this->price;
        $discountPercent = min(100, max(0, (int) $this->discount));

        return max(0, $price - (($price * $discountPercent) / 100));
    }
}
