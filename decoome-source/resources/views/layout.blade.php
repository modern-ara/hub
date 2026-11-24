@if(\App\Helpers\Configs::get('Scraper_module'))
    @include('scraper::layouts.master')
@elseif(\App\Helpers\Configs::get('Listing_module'))
    @include('listing::layouts.master')
@elseif(\App\Helpers\Configs::get('Commerce_module'))
    @include('commerce::layouts.master')
@else
    @if(\Nwidart\Modules\Facades\Module::find('Listing') && \Nwidart\Modules\Facades\Module::find('Listing')->isEnabled())
        @php
            \App\Helpers\Configs::set('Listing_module', 1);
        @endphp
    @elseif(\Nwidart\Modules\Facades\Module::find('Commerce') && \Nwidart\Modules\Facades\Module::find('Commerce')->isEnabled())
        @php
            \App\Helpers\Configs::set('Commerce_module', 1);
        @endphp
    @elseif(\Nwidart\Modules\Facades\Module::find('Scraper') && \Nwidart\Modules\Facades\Module::find('Scraper')->isEnabled())
        @php
            \App\Helpers\Configs::set('Scraper_module', 1);
        @endphp
    @else
        <div>
            ERROR
        </div>
    @endif
@endif
