<?php

namespace Modules\Listing\App\Models;

use App\Models\Media\Slide;
use App\Observers\SubCategoryObserver;
use App\Traits\HasConfig;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Modules\ChildCategory\App\Models\ChildCategory;
use Modules\Wholesale\App\Models\PurchaseRequest;

#[ObservedBy([SubCategoryObserver::class])]
class SubCategory extends Model
{
    public $timestamps = false;

    use HasConfig;

    protected $casts = [
        'configs' => 'array',
    ];

    protected $fillable = [
        'name',
        'slug',
        'category_id',
        'main_category_id',
        'allowed_users',
        'svg',
        'NumberStatus',
        'price',
        'seo_title',
        'seo_description',
        'order',
        'content',
        'hasPrice',
        'configs',
        'top_content',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function fields()
    {
        return $this->morphMany(Field::class, 'fieldable');
    }

    public function ads()
    {
        return $this->hasMany(Ad::class);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    public function childCategories()
    {
        return $this->hasMany(ChildCategory::class);
    }

    public function mainCategory()
    {
        return $this->belongsTo(MainCategory::class);
    }

    public function purchaseRequests()
    {
        return $this->hasMany(PurchaseRequest::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function slides()
    {
        return $this->morphMany(Slide::class, 'slidable');
    }

    public function parentCategory()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
