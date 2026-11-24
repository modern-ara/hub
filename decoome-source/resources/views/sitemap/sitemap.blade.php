<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>


<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    {{-- Ads sitemaps (multiple files) --}}
    @foreach($adsSitemaps as $adsFile)
    <sitemap>
        <loc>{{ route('home') }}/sitemap/{{ $adsFile }}</loc>
        <lastmod>{{ now()->toW3cString() }}</lastmod>
    </sitemap>
    @endforeach

    {{-- Pages sitemap --}}
    @if($hasPagesSitemap)
    <sitemap>
        <loc>{{ route('home') }}/sitemap/pages.xml</loc>
        <lastmod>{{ now()->toW3cString() }}</lastmod>
    </sitemap>
    @endif

    {{-- Categories sitemaps (single/multiple files) --}}
    @foreach($categorySitemaps as $categoriesFile)
    <sitemap>
        <loc>{{ route('home') }}/sitemap/{{ $categoriesFile }}</loc>
        <lastmod>{{ now()->toW3cString() }}</lastmod>
    </sitemap>
    @endforeach

    @foreach($citySitemaps as $citiesFile)
    <sitemap>
        <loc>{{ route('home') }}/sitemap/{{ $citiesFile }}</loc>
        <lastmod>{{ now()->toW3cString() }}</lastmod>
    </sitemap>
    @endforeach

    @foreach($cityCategorySitemaps as $cityCategoryFile)
    <sitemap>
        <loc>{{ route('home') }}/sitemap/{{ $cityCategoryFile }}</loc>
        <lastmod>{{ now()->toW3cString() }}</lastmod>
    </sitemap>
    @endforeach

    {{-- Blog posts sitemaps (single/multiple files) --}}
    @foreach($blogPostSitemaps as $blogPostsFile)
    <sitemap>
        <loc>{{ route('home') }}/sitemap/{{ $blogPostsFile }}</loc>
        <lastmod>{{ now()->toW3cString() }}</lastmod>
    </sitemap>
    @endforeach

    {{-- Brands sitemap --}}
    @if(\App\Helpers\Configs::get('Brands_module' , 0))
    <sitemap>
        <loc>{{ route('home') }}/sitemap/brands.xml</loc>
        <lastmod>{{ now()->toW3cString() }}</lastmod>
    </sitemap>
    @endif

    {{-- Tags sitemaps (multiple files) --}}
    @if(\App\Helpers\Configs::get('Tags_module' , 0))
        @foreach($tagsSitemaps as $tagsFile)
    <sitemap>
        <loc>{{ route('home') }}/sitemap/{{ $tagsFile }}</loc>
        <lastmod>{{ now()->toW3cString() }}</lastmod>
    </sitemap>
        @endforeach
    @endif

</sitemapindex>
