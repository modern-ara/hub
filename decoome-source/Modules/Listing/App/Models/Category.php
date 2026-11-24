<?php

namespace Modules\Listing\App\Models;

use App\Models\Media\Slide;
use App\Observers\CategoryObserver;
use App\Traits\HasConfig;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Modules\Wholesale\App\Models\PurchaseRequest;

#[ObservedBy([CategoryObserver::class])]
class Category extends Model
{
    public $timestamps = false;

    use HasConfig;

    protected $fillable = [
        'title',
        'slug',
        'Slogan',
        'seo_title',
        'seo_description',
        'content',
        'background_image',
        'number',
        'name',
        'type', 'hidden',
        'keyword',
        'main_category_id',
        'allowed_users',
        'svg',
        'NumberStatus',
        'price',
        'order',
        'hasPrice',
        'configs',
        'top_content',
    ];

    protected $casts = [
        'configs' => 'array',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function ads()
    {
        return $this->hasMany(Ad::class);
    }

    public function subCategories()
    {
        return $this->hasMany(SubCategory::class);
    }

    public function mainCategory()
    {
        return $this->belongsTo(MainCategory::class);
    }

    public function fields()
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

    public function parentCategory()
    {
        return $this->belongsTo(MainCategory::class, 'main_category_id');
    }
}
