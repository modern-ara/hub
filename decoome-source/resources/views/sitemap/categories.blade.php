<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach($level1_cats as $level1_cat)
        <url>
            <loc>{{ urldecode(route('showMainCategoryCountry' , ['MainCategory' => $level1_cat])) }}</loc>
            <lastmod>{{ \Carbon\Carbon::parse(now())->toW3cString() }}</lastmod>
            <changefreq>daily</changefreq>
            <priority>0.8</priority>
        </url>
    @endforeach
    @foreach($level2_cats as $level2_cat)
        @php
            $CurrentMainCategory = \Modules\Listing\App\Models\MainCategory::where('id' , $level2_cat->main_category_id)->first();
        @endphp
        <url>
            <loc>{{ urldecode(route('showMainCategoryCountry' , ['MainCategory' => $CurrentMainCategory , 'Category' => $level2_cat])) }}</loc>
            <lastmod>{{ \Carbon\Carbon::parse(now())->toW3cString() }}</lastmod>
            <changefreq>daily</changefreq>
            <priority>0.8</priority>
        </url>
    @endforeach
    @foreach($level3_cats as $level3_cat)
        @php
            $CurrentCategory = \Modules\Listing\App\Models\Category::where('id' , $level3_cat->category_id)->first();
            $CurrentMainCategory = \Modules\Listing\App\Models\MainCategory::where('id' , $CurrentCategory->main_category_id)->first();
        @endphp
        <url>
            <loc>{{ urldecode(route('showMainCategoryCountry' , ['MainCategory' => $CurrentMainCategory , 'Category' => $CurrentCategory , 'SubCategory' => $level3_cat])) }}</loc>
            <lastmod>{{ \Carbon\Carbon::parse(now())->toW3cString() }}</lastmod>
            <changefreq>daily</changefreq>
            <priority>0.8</priority>
        </url>
    @endforeach
</urlset>
