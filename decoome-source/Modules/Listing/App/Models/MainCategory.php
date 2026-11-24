<?php

namespace Modules\Listing\App\Models;

use App\Models\Media\Slide;
use App\Observers\MainCategoryObserver;
use App\Traits\HasConfig;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\Wholesale\App\Models\PurchaseRequest;

#[ObservedBy([MainCategoryObserver::class])]
class MainCategory extends Model
{
    public $timestamps = false;

    use HasConfig;

    protected $casts = [
        'configs' => 'array',
    ];

    protected $fillable = ['name', 'slug', 'allowed_users', 'svg', 'NumberStatus', 'price', 'seo_title', 'seo_description', 'order', 'hasPrice', 'content', 'icon', 'quota', 'configs', 'top_content', 'configs', 'visibility'];

    protected $table = 'main_categories';

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function ads(): HasMany
    {
        return $this->hasMany(Ad::class);
    }

    public function fields(): MorphMany
    {
        return $this->morphMany(Field::class, 'fieldable');
    }

    public function purchaseRequests()
    {
        return $this->hasMany(PurchaseRequest::class);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    public function slides()
    {
        return $this->morphMany(Slide::class, 'slidable');
    }
}
