<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach($ads as $ad)
        <url>
            <loc>{{ urldecode(route('ad.view' , ['ad' => $ad])) }}</loc>
            <lastmod>{{ \Carbon\Carbon::parse($ad->published_at)->toW3cString() }}</lastmod>
            <changefreq>daily</changefreq>
            <priority>0.8</priority>
        </url>
    @endforeach
</urlset>