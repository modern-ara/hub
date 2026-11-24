@stack('onload_scripts')

@if(\App\Helpers\Configs::get('cpt',1) && !\App\Helpers\Configs::get('Agency_mode'))
    <!-- ASANYAB SCRIPT ( v{{ Config::get('env.APP_VERSION') }} ) BY STERLEX  -->
@endif

@vite('resources/js/app.js')

{!! App\Helpers\Configs::get('custom_footer_content' , null) !!}


