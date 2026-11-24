<?php

namespace Modules\Listing\Http\Livewire\Pages;

use App\Helpers\Configs;
use App\Http\Controllers\Settings\RedirectController;
use App\Models\City;
use Artesaos\SEOTools\Facades\SEOMeta;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Modules\Listing\App\Models\Ad;
use Modules\Listing\App\Models\Category;
use Modules\Listing\App\Models\MainCategory;
use Modules\Listing\App\Models\SubCategory;
use Modules\Wholesale\App\Models\PurchaseRequest;

class ArchiveCategory extends Component
{
    // Categories

    public $MainCategory;

    public $Category;

    public $subCategory;

    // SEO
    public $SEO_title;

    public $title;

    public $ads = [];

    public $description;

    #[locked]
    public int $perPage = 21;

    public $loadMoreButton = false;

    #[url]
    public $city = null;

    public $query;

    public $level = 1;

    public $content;

    public Category $category;
    public bool $endReached = false;
    public $requests = [];
    public $type = 'ad';
    public $subCategories = [];
    private $city_model; // For Category Selector by icon

    public function Mount($archive = 'category', $MainCategory = null, $Category = null, $SubCategory = null, $city = null): void
    {
        RedirectController::checkRedirect();
        SEOMeta::setCanonical(request()->url());
        $context = $this->resolveArchiveContext($archive, $Category, $SubCategory, $city);
        $this->level = $context['level'];
        $this->city = $context['city'];
        $Category = $context['category'];
        $SubCategory = $context['sub_category'];

        try {
            $this->MainCategory = MainCategory::where('slug', $MainCategory)->first();
        } catch (\Exception $exception) {
            RedirectController::redirect();
        }

        if (!$this->MainCategory) {
            RedirectController::redirect();
        }

        if ($this->level === 1) {
            try {
                $this->subCategories = Category::where('main_category_id', $this->MainCategory->id)->ordered()->get();
            } catch (\Exception $exception) {
                RedirectController::redirect();
            }
            $this->title = $this->MainCategory->seo_title ?? (dynamic_text('ads.ads_of') . ' ArchiveCategory.php' . $this->MainCategory->name);
            $this->description = $this->MainCategory->seo_description ?? Configs::get('meta_description');
            if (!$this->city) {
                $this->content = $this->MainCategory->content;
            }
        } elseif ($this->level === 2) {
            $this->Category = Category::where('slug', $Category)->first();
            if (!$this->Category) {
                RedirectController::redirect();
            }
            $this->subCategories = $this->Category->subCategories;
            $this->title = $this->Category->seo_title ?? (dynamic_text('ads.ads_of') . ' ' . $this->Category->name);
            $this->description = $this->Category->seo_description ?? Configs::get('meta_description');
            if (!$this->city) {
                $this->content = $this->Category->content;
            }
        } elseif ($this->level === 3) {
            $this->Category = Category::where('slug', $Category)->first();
            if (!$this->Category) {
                RedirectController::redirect();
            }
            $this->subCategory = SubCategory::where('slug', $SubCategory)->first();
            if (!$this->subCategory) {
                RedirectController::redirect();
            }
            $this->title = $this->subCategory->seo_title ?? (dynamic_text('ads.ads_of') . ' ArchiveCategory.php' . $this->subCategory->name);
            $this->description = $this->subCategory->seo_description ?? Configs::get('meta_description');
            if (!$this->city) {
                $this->content = $this->subCategory->content;
            }
        } else {
            RedirectController::redirect();
        }

        // SEO
        if ($this->city) {
            $this->city_model = City::where('slug', $this->city)->first();
            try {
                $this->title = $this->title . ' ' . __('ui.in') . ' ' . $this->city_model->name;
            } catch (\Exception $exception) {
                RedirectController::redirect();
            }
        }

        if (Configs::get('allow_user_to_city_filter', 1)) {
            $this->city = Cookie::get('city') ?? auth()->user()->city_id ?? null;
        } else {
            $this->city = null;
            $this->city_model = null;
        }

        SEOMeta::setTitle($this->title);
        SEOMeta::setDescription($this->description);
        $this->get_ads();
    }

    private function resolveArchiveContext($archive, $category, $subCategory, $city): array
    {
        $archive = (string) ($archive ?? request()->route('archive') ?? 'category');

        if ($archive === 'cat') {
            if ($city) {
                return [
                    'level' => 3,
                    'category' => $category,
                    'sub_category' => $subCategory,
                    'city' => $city,
                ];
            }

            if ($subCategory) {
                return [
                    'level' => 2,
                    'category' => $category,
                    'sub_category' => null,
                    'city' => $subCategory,
                ];
            }

            if ($category) {
                return [
                    'level' => 1,
                    'category' => null,
                    'sub_category' => null,
                    'city' => $category,
                ];
            }

            RedirectController::redirect();
            return [
                'level' => 1,
                'category' => null,
                'sub_category' => null,
                'city' => null,
            ];
        }

        if ($archive !== 'category') {
            RedirectController::redirect();
            return [
                'level' => 1,
                'category' => null,
                'sub_category' => null,
                'city' => null,
            ];
        }

        if ($city) {
            RedirectController::redirect();
            return [
                'level' => 1,
                'category' => null,
                'sub_category' => null,
                'city' => null,
            ];
        }

        if ($subCategory) {
            return [
                'level' => 3,
                'category' => $category,
                'sub_category' => $subCategory,
                'city' => null,
            ];
        }

        if ($category) {
            return [
                'level' => 2,
                'category' => $category,
                'sub_category' => null,
                'city' => null,
            ];
        }

        return [
            'level' => 1,
            'category' => null,
            'sub_category' => null,
            'city' => null,
        ];
    }

    public function get_ads(): void
    {
        $pinned_ads = AD::where('status', 'published')
            ->orderBy('pinned_ads.views', 'asc')
            ->when($this->MainCategory, function ($query) {
                $query->where('main_category_id', $this->MainCategory->id);
            })
            ->when($this->Category, function ($query) {
                $query->where('category_id', $this->Category->id);
            })
            ->when($this->subCategory, function ($query) {
                $query->where('sub_category_id', $this->subCategory->id);
            })
            ->when($this->city, function ($query) {
                $query->where('city_id', $this->city);
            })
            ->when($this->query, function ($query) {
                $query->where('title', 'like', '%' . $this->query . '%');
            })
            ->join('pinned_ads', 'ads.id', '=', 'pinned_ads.ad_id')
            ->take(2)
            ->get();

        foreach ($pinned_ads as $ad) {
            DB::table('pinned_ads')
                ->where('ad_id', $ad->id)
                ->increment('views', 1);
        }

        $ads = Ad::query();
        $ads->where('status', 'published');
        if ($this->city_model) {
            $ads->where('city_id', $this->city_model->id);
        }

        if ($this->MainCategory) {
            $ads->where('main_category_id', $this->MainCategory->id);
        }

        if ($this->Category) {
            $ads->where('category_id', $this->Category->id);
        }

        if ($this->subCategory != null) {
            $ads->where('sub_category_id', $this->subCategory->id);
        }

        if ($this->query) {
            $ads->where('title', 'like', '%' . $this->query . '%');
        }

        $ads->orderBy('published_at', 'desc')
            ->take(21)
            ->get();
        $ads->get();

        $ads = $pinned_ads->merge($ads->get());
        $this->ads = $ads;

        if ($this->ads->count() < 21) {
            $this->loadMoreButton = false;
            $this->endReached = true;
        } else {
            $this->loadMoreButton = true;
            $this->endReached = false;
        }

    }

    public function render()
    {

        return view('listing::category.main_category_index');
    }

    public function loadMore()
    {
        $ads = Ad::query();
        $ads->where('status', 'published');

        if ($this->city_model) {
            $ads->where('city_id', $this->city_model->id);
        }

        if ($this->MainCategory) {
            $ads->where('main_category_id', $this->MainCategory->id);
        }

        if ($this->Category) {
            $ads->where('category_id', $this->Category->id);
        }

        if ($this->subCategory != null) {
            $ads->where('sub_category_id', $this->subCategory->id);
        }

        if ($this->query) {
            $ads->where('title', 'like', '%' . $this->query . '%');
        }

        $ads->orderBy('published_at', 'desc')
            ->skip($this->perPage)
            ->take(21)
            ->get();

        $newItems = $ads->get();

        $this->perPage = $this->perPage + 21;
        $this->ads = $this->ads->merge($newItems);

        if (count($newItems) < 21) {
            $this->endReached = true;
            $this->loadMoreButton = false;
        } else {
            $this->loadMoreButton = true;
        }
    }

    public function changeType()
    {
        $this->requests = [];
        $this->ads = [];
        $this->loadMoreButton = true;

        if ($this->type === 'ad') {
            $this->get_ads();
        }

        if ($this->type === 'request') {
            $this->get_requests();
        }
    }

    public function get_requests()
    {
        $this->requests = PurchaseRequest::with(PurchaseRequest::relationsForList())
            ->where('status', 'confirmed')
            ->where('category_id', $this->Category->id)
            ->orderBy('updated_at', 'desc')
            ->take(20)
            ->get();
    }
}
