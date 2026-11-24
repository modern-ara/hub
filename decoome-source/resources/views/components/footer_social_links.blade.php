@if(\App\Helpers\Configs::get('show_social_links_in','sidebar') == 'footer')
    @include('widgets.SocialMedia')
@endif
