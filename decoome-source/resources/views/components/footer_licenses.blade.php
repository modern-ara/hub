@php
    $licenseItems = [];

    if (\App\Helpers\Configs::get('site_licenses', 0) != 0) {
        $decoded = json_decode(\App\Helpers\Configs::get('site_licenses'), true);
        if (is_array($decoded)) {
            $licenseItems = array_values(array_filter($decoded, function ($item) {
                return is_array($item) && !empty($item['code']);
            }));
        }
    }
@endphp

@if(count($licenseItems))
    <div class="flex flex-wrap items-center justify-center gap-2 mt-5">
        @foreach($licenseItems as $license)
            <div class="w-20 h-20 shrink-0 rounded-lg p-1.5 bg-white/70 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 flex items-center justify-center overflow-hidden [&_a]:w-full [&_a]:h-full [&_a]:inline-flex [&_a]:items-center [&_a]:justify-center [&_img]:w-16 [&_img]:h-16 [&_img]:object-contain [&_iframe]:w-16 [&_iframe]:h-16">
                {!! $license['code'] !!}
            </div>
        @endforeach
    </div>
@endif
