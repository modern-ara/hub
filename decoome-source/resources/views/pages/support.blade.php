@extends('layout')
@section('dashboard_content')
    @php
        $hour = date('H');
    @endphp
    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
        <div id="main_content" class="p-5 flex-1 animate__animated animate__fadeInUp">
            <h2 class="lg:text-3xl md:text-2xl text-lg font-semibold md:pe-20 lg:pe-0 mb-4">@lang('ui.contact_us')</h2>
            {!! nl2br($contactUsContent ?? \App\Helpers\Configs::getContent('contact_us') ?? __('settings.change_from_settings')) !!}
        </div>
    </div>

    @if(\App\Helpers\Configs::get('show_social_links_in','sidebar') == 'sidebar')
        @include('widgets.SocialMedia')
    @endif

@endsection
