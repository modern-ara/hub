@extends('layout')
@section('dashboard_content')
    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
        <h2>@lang('settings.map_settings_title')</h2>
        <hr class="my-2">
        @php($currentMapProvider = (string)\App\Helpers\Configs::get('map_provider', 'OpenStreetMap'))
        <form action="{{ route('update_configs') }}" method="post"
              x-data="{ map_provider: '{{ \App\Helpers\Configs::get('map_provider' , 'OpenStreetMap') }}' }">
            @csrf

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.show_map_button_in_sidebar')</span></label>
                <select id="show_map_link_in_sidebar" name="show_map_link_in_sidebar"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('show_map_link_in_sidebar' , 0) == '0') selected
                            @endif value="0">@lang('settings.inactive')
                    </option>
                    <option @if(\App\Helpers\Configs::get('show_map_link_in_sidebar' , 0) != '0') selected
                            @endif value="1">@lang('settings.active')
                    </option>
                </select>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">ارائه دهنده نقشه</span></label>
                <select name="map_provider" x-model="map_provider"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('map_provider' , 'OpenStreetMap') == 'OpenStreetMap') selected
                            @endif value="OpenStreetMap">OpenStreetMap ( Free )
                    </option>
                    <option @if(\App\Helpers\Configs::get('map_provider' , 'OpenStreetMap') == 'Neshan') selected
                            @endif value="Neshan">Neshan
                    </option>
                </select>
            </div>

            <div class="w-full form-control mb-4" x-show="map_provider === 'Neshan'" x-cloak>
                <label class="label"><span
                        class="dark:text-white label-text">کلید API نشان</span></label>
                <input name="neshan_api_key"
                       value="{{ App\Helpers\Configs::get('neshan_api_key' , '') }}"
                       type="text"
                       placeholder="neshan_api_key"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.map_initial_coordinates')</span></label>
                <input name="map_init_geographic_coordinates"
                       value="{{ App\Helpers\Configs::get('map_init_geographic_coordinates' , '35.6892, 51.3890') }}"
                       type="text"
                       placeholder="map_init_geographic_coordinates"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.map_initial_zoom_level')</span></label>
                <input name="map_init_zoom_level"
                       value="{{ App\Helpers\Configs::get('map_init_zoom_level' , 7) }}"
                       type="text"
                       placeholder="map_init_zoom_level"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>


            <button type="submit"
                    class="group relative h-12 overflow-hidden rounded-md bg-blue-500 px-6 text-neutral-50 transition w-full">
                <span>@lang('ui.apply_changes')</span>
                <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
            </button>
        </form>
    </div>
@endsection
