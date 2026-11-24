@extends('layout')
@section('dashboard_content')
    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
        <div class="flex-row flex gap-4 items-center">
            <a href="{{ route('tools.index') }}"
               class="inline-block bg-slate-100 p-2 rounded-full dark:bg-gray-800 text-neutral-500"
               wire:navigate>
                <svg class="size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path d="M5 12H19M19 12L13 6M19 12L13 18" stroke="CurrentColor" stroke-width="2"
                              stroke-linecap="round"
                              stroke-linejoin="round"></path>
                    </g>
                </svg>
            </a>
            <h2>@lang('settings.ad_settings')</h2>
        </div>
        <hr class="my-4 border-slate-500">

        <form action="{{ route('update_configs') }}" method="post">
            @csrf

            <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-300 dark:border-blue-600 font-medium">
                @lang('settings.main_settings')</h3>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.show_ad_view_stats')</span></label>
                <select name="show_ad_insights"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('show_ad_insights' , 1) == '0') selected
                            @endif value="0">@lang('settings.inactive')
                    </option>
                    <option @if(\App\Helpers\Configs::get('show_ad_insights' , 1) == '1') selected
                            @endif value="1">@lang('settings.active')
                    </option>

                </select>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">انتشار آگهی ها بدون تایید</span></label>
                <select name="publish_ads_without_approval"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('publish_ads_without_approval', 0) == '0') selected
                            @endif value="0">@lang('settings.inactive')
                    </option>
                    <option @if(\App\Helpers\Configs::get('publish_ads_without_approval', 0) != '0') selected
                            @endif value="1">@lang('settings.active')
                    </option>
                </select>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label" for="search_in_ad_description"><span
                        class="dark:text-white label-text">نمایش نتیجه جستجو از متن آگهی</span></label>
                <select id="search_in_ad_description" name="search_in_ad_description"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @selected(\App\Helpers\Configs::get('search_in_ad_description', 1) == '0') value="0">جستجو فقط عنوان</option>
                    <option @selected(\App\Helpers\Configs::get('search_in_ad_description', 1) != '0') value="1">جستجو عنوان و متن</option>
                </select>
            </div>

            <div class="flex flex-col md:flex-row gap-2">
                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">@lang('settings.ad_expiry_duration_days')</span></label>
                    <input name="ads_expire_time"
                           value="{{ \App\Helpers\Configs::get('ads_expire_time') ?? '30' }}" type="number"
                           max="500000000000" maxlength="12"
                           class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8"
                           autocomplete="off">
                </div>

                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">@lang('settings.remove_expired_ads')</span></label>
                    <select name="remove_expired_ads"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                        <option @if(\App\Helpers\Configs::get('remove_expired_ads' , 0) == '0') selected
                                @endif value="0">@lang('settings.inactive')
                        </option>
                        <option @if(\App\Helpers\Configs::get('remove_expired_ads' , 0) != '0') selected
                                @endif value="1">@lang('settings.active')
                        </option>
                    </select>
                </div>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.show_contact_number_in_ad')</span></label>
                <select name="show_number"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('show_number' , 1) == '0') selected
                            @endif value="0">@lang('settings.inactive')
                    </option>
                    <option @if(\App\Helpers\Configs::get('show_number' , 1) != '0') selected
                            @endif value="1">@lang('settings.active')
                    </option>
                </select>
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('settings.contact_number_display_note')</span>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.show_contact_number_to')</span></label>
                <select name="show_number_to_guests"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('show_number_to_guests' , 1) == '1') selected
                            @endif value="1">@lang('settings.show_contact_number_to_all_users')
                    </option>
                    <option @if(\App\Helpers\Configs::get('show_number_to_guests' , 1) != '1') selected
                            @endif value="0">@lang('settings.show_contact_number_to_logged_in_users_only')
                    </option>
                </select>
            </div>

            <hr class="dark:border-slate-700 border-slate-300 w-full mx-auto my-12">


            <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-300 dark:border-blue-600 font-medium">
                @lang('settings.permanent_ads_section')</h3>
            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.allow_permanent_advertisement')</span></label>
                <select name="allow_permanent_advertisement"
                        class="bg-white border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0 hover:font-medium duration-500">
                    <option @if(\App\Helpers\Configs::get('allow_permanent_advertisement' , 1) == '0') selected
                            @endif value="0">@lang('settings.inactive')
                    </option>
                    <option @if(\App\Helpers\Configs::get('allow_permanent_advertisement' , 1) != '0') selected
                            @endif value="1">@lang('settings.active')
                    </option>
                </select>
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('settings.permanent_ad_deactivation_note')</span>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">
                    بروز رسانی مداوم تاریخ آگهی ها جهت بروز نشان دادن سایت
                    </span></label>
                <select name="free_auto_republish_ads"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('free_auto_republish_ads') == '0') selected
                            @endif value="0">@lang('settings.inactive')
                    </option>
                    <option @if(\App\Helpers\Configs::get('free_auto_republish_ads') != '0') selected
                            @endif value="1">@lang('settings.active')
                    </option>
                </select>
            </div>
            <span
                class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('settings.auto_update_permanent_note', ['days' => \App\Helpers\Configs::get('ads_expire_time' , 30)])</span>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.remove_permanent_ads_prices')</span></label>
                <select name="remove_permanent_ads_prices"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('remove_permanent_ads_prices' , 1) == '0') selected
                            @endif value="0">@lang('settings.inactive')
                    </option>
                    <option @if(\App\Helpers\Configs::get('remove_permanent_ads_prices' , 1) != '0') selected
                            @endif value="1">@lang('settings.active')
                    </option>
                </select>
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('settings.remove_permanent_prices_note')</span>
            </div>

            <hr class="dark:border-slate-700 border-slate-300 w-full mx-auto my-12">

            <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-300 dark:border-blue-600 font-medium">
                @lang('settings.location_section')</h3>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.allow_location_submission')</span></label>
                <select name="allow_user_to_submit_location"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('allow_user_to_submit_location' , 1) == '0') selected
                            @endif value="0">@lang('settings.inactive')
                    </option>
                    <option @if(\App\Helpers\Configs::get('allow_user_to_submit_location' , 1) != '0') selected
                            @endif value="1">@lang('settings.active')
                    </option>
                    <span
                        class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('settings.location_deactivation_note')</span>
                </select>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">انتخاب و نمایش نقشه برای کاربران</span></label>
                <select name="map_feature"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('map_feature' , 1) == '0') selected
                            @endif value="0">@lang('settings.inactive')
                    </option>
                    <option @if(\App\Helpers\Configs::get('map_feature' , 1) != '0') selected
                            @endif value="1">@lang('settings.active')
                    </option>
                    <span
                        class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('settings.location_deactivation_note')</span>
                </select>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.allow_city_filter_for_visitors')</span></label>
                <select name="allow_user_to_city_filter"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('allow_user_to_city_filter' , 1) == '0') selected
                            @endif value="0">@lang('settings.inactive')
                    </option>
                    <option @if(\App\Helpers\Configs::get('allow_user_to_city_filter' , 1) != '0') selected
                            @endif value="1">@lang('settings.active')
                    </option>
                </select>
            </div>

            <hr class="dark:border-slate-700 border-slate-300 w-full mx-auto my-12">

            <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-300 dark:border-blue-600 font-medium">
                @lang('settings.other_settings_section')</h3>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.like_feature')</span></label>
                <select name="allow_like"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('allow_like' , 1) == '0') selected
                            @endif value="0">@lang('settings.inactive')
                    </option>
                    <option @if(\App\Helpers\Configs::get('allow_like' , 1) != '0') selected
                            @endif value="1">@lang('settings.active')
                    </option>
                </select>
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('settings.like_deactivation_note')</span>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.auto_like_ads')</span></label>
                <select name="auto_liker"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('auto_liker' , 0) == '0') selected
                            @endif value="0">@lang('settings.inactive')
                    </option>
                    <option @if(\App\Helpers\Configs::get('auto_liker' , 0) != '0') selected
                            @endif value="1">@lang('settings.active')
                    </option>
                </select>
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('settings.auto_like_note')</span>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">نمایش فیلدهای خالی در صفحه آگهی</span></label>
                <select name="show_empty_ad_fields"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('show_empty_ad_fields' , 1) == '0') selected
                            @endif value="0">@lang('settings.inactive')
                    </option>
                    <option @if(\App\Helpers\Configs::get('show_empty_ad_fields' , 1) != '0') selected
                            @endif value="1">@lang('settings.active')
                    </option>
                </select>
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">وقتی غیرفعال باشد، فیلدهای با مقدار خالی، false یا null نمایش داده نمی‌شوند.</span>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.features_title')</span></label>
                <input name="features_title" value="{{ App\Helpers\Configs::get('features_title') }}" type="text"
                       placeholder="@lang('settings.desired_title_placeholder')"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>


            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.minimum_user_history_months')</span></label>
                <input name="minimum_user_history"
                       value="{{ \App\Helpers\Configs::get('minimum_user_history') ?? '9999' }}" type="number"
                       max="500000000000" maxlength="12"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8"
                       autocomplete="off">
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('settings.user_history_note')</span>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.ad_warning_text')</span></label>
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('settings.html_code_allowed_note')</span>
                <textarea style="height: 300px" name="danger_text"
                          class="w-full h-72 bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-gray-800 dark:text-white"
                          placeholder="@lang('settings.ad_warning_placeholder')">{{ \App\Helpers\Configs::get('danger_text') }}</textarea>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.ad_registration_guide')</span></label>
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('settings.ad_registration_guide_note')</span>
                <textarea style="height: 300px" name="new_ad_guide"
                          class="w-full h-72 bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-gray-800 dark:text-white"
                          placeholder="@lang('settings.ad_registration_placeholder')">{{ \App\Helpers\Configs::get('new_ad_guide') }}</textarea>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('ads.new_ad_upload_image_guide')</span></label>
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('settings.image_upload_guide_note')</span>
                <textarea style="height: 300px"
                          name="new_ad_upload_image_guide"
                          class="w-full h-72 bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-gray-800 dark:text-white"
                          placeholder="@lang('ads.new_ad_upload_image_guide')">{{ \App\Helpers\Configs::get('new_ad_upload_image_guide') }}</textarea>
            </div>

            <button type="submit"
                    class="group relative h-12 overflow-hidden rounded-md bg-blue-500 px-6 text-neutral-50 transition w-full">
                <span>@lang('ui.apply_changes')</span>
                <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
            </button>
        </form>
    </div>
@endsection
