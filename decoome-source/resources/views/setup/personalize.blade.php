@extends('layout')
@section('dashboard_content')
    <div class="p-5 pb-3 bg-white rounded-2xl dark:bg-slate-900 container mx-auto">
        <form method="post" enctype="multipart/form-data">
            <h2>@lang('settings.site_template')</h2>
            <hr>

            {{---------------------------------------------------------------------------------------------}}
            {{-- ℹ️ℹ️ℹ️ℹ️ℹ️ℹ️ℹ️ℹ️ℹ️ℹ️ℹ️ℹ️ℹ️ Listing Module Settings ℹ️ℹ️ℹ️ℹ️ℹ️ℹ️ℹ️ℹ️ℹ️ℹ️ℹ️ℹ️ℹ️ --}}
            {{---------------------------------------------------------------------------------------------}}
            @if(\App\Helpers\Configs::get('Listing_module',1))

                <div class="w-full form-control mb-8">
                    <label class="label"><span
                            class="dark:text-white label-text">@lang('settings.select_template')</span></label>
                    <select id="theme" name="theme"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                        <option @if($theme == 'default') selected
                                @endif value="default">@lang('settings.default_template')</option>
                        <option @if($theme == 'smart') selected
                                @endif value="smart">@lang('settings.smart_template')</option>
                        <option @if($theme == 'car_one') selected
                                @endif value="car_one">@lang('settings.car_template')</option>
                        <option @if($theme == 'car_two') selected
                                @endif value="car_two">@lang('settings.car_template_two')</option>
                        <option @if($theme == 'realestate_1') selected
                                @endif value="realestate_1">@lang('settings.realestate_template')</option>
                        {{--
                        <option @if($theme == 'shop_1') selected
                                @endif value="shop_1">@lang('settings.shop_template')</option>
                                --}}
                    </select>
                </div>

                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">نمایش عمودی جعبه آگهی ها</span></label>
                    <select name="use_vertical_card"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                        <option @if(\App\Helpers\Configs::get('use_vertical_card' , 0) == '0') selected
                                @endif value="0">غیر فعال
                        </option>
                        <option @if(\App\Helpers\Configs::get('use_vertical_card' , 0) != '0') selected
                                @endif value="1">فعال
                        </option>
                    </select>
                </div>

                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">نمایش بازدید‌ها در فوتر</span></label>
                    <select name="show_stats_in_footer"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                        <option @if(\App\Helpers\Configs::get('show_stats_in_footer' , 0) == '0') selected
                                @endif value="0">غیر فعال
                        </option>
                        <option @if(\App\Helpers\Configs::get('show_stats_in_footer' , 0) != '0') selected
                                @endif value="1">فعال
                        </option>
                    </select>
                </div>

                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">آیکون دسته بندی صفحه اصلی</span></label>
                    <select name="MainPageCategoriesStyle"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">

                        <option @if(\App\Helpers\Configs::get('MainPageCategoriesStyle' , 'svg') == 'svg') selected
                                @endif value="svg">
                            آیکون SVG دسته بندی
                        </option>

                        <option @if(\App\Helpers\Configs::get('MainPageCategoriesStyle' , 'svg') == 'image') selected
                                @endif value="image">
                            تصویر دسته بندی
                        </option>

                    </select>
                </div>

                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">حذف رنگ svg دسته بندی ها در زمان ثبت</span></label>
                    <select name="remove_categories_svg_color"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">

                        <option @if(\App\Helpers\Configs::get('remove_categories_svg_color' , 0) == 1) selected
                                @endif value="1">
                            فعال
                        </option>

                        <option @if(\App\Helpers\Configs::get('remove_categories_svg_color' , 0) == 0) selected
                                @endif value="0">
                            غیرفعال
                        </option>

                    </select>
                </div>

                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">@lang('settings.mobile_category_display')</span></label>
                    <span
                        class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('settings.mobile_only_option')</span>
                    <select id="homeScreen_Categories_style" name="homeScreen_Categories_style"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                        <option
                            @if(\App\Helpers\Configs::get('homeScreen_Categories_style' , 'horizontal') == 'horizontal') selected
                            @endif value="horizontal">
                            @lang('ui.horizontal')
                        </option>
                        <option
                            @if(\App\Helpers\Configs::get('homeScreen_Categories_style' , 'horizontal') != 'horizontal') selected
                            @endif value="grid">
                            @lang('ui.grid')
                        </option>
                    </select>
                </div>

            @endif




            @if(\App\Helpers\Configs::get('Blog_module' , 0))
                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">نمایش آخرین مطالب وبلاگ در صفحه اصلی</span></label>
                    <select name="show_latest_posts_in_home"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                        <option @if(\App\Helpers\Configs::get('show_latest_posts_in_home' , 0) == '0') selected
                                @endif value="0">غیر فعال
                        </option>
                        <option @if(\App\Helpers\Configs::get('show_latest_posts_in_home' , 0) != '0') selected
                                @endif value="1">فعال
                        </option>
                    </select>
                </div>
            @endif

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.initial_dark_mode_settings')</span></label>
                <select id="darkMode" name="darkMode"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">

                    <option @if(\App\Helpers\Configs::get('darkMode' , 'auto') == 'auto') selected
                            @endif value="auto">
                        @lang('settings.auto_based_on_user_device')
                    </option>

                    <option @if(\App\Helpers\Configs::get('darkMode' , 'auto') == 'light') selected
                            @endif value="light">
                        @lang('settings.light_mode_default')
                    </option>

                    <option @if(\App\Helpers\Configs::get('darkMode' , 'auto') == 'dark') selected
                            @endif value="dark">
                        @lang('settings.dark_mode_default')
                    </option>

                </select>
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('settings.only_on_first_visit')</span>
            </div>


            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.mobile_navigation_labels')</span></label>
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('settings.mobile_only_option')</span>
                <select id="showMobileBar_label" name="showMobileBar_label"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('showMobileBar_label' , '0') == '0') selected
                            @endif value="0">
                        @lang('ui.disable')
                    </option>
                    <option @if(\App\Helpers\Configs::get('showMobileBar_label' , '0') != '0') selected
                            @endif value="1">
                        @lang('ui.enable')
                    </option>
                </select>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.site_ui_color')</span></label>
                <input name="theme_color" type="color"
                       value="{{ \App\Helpers\Configs::get('theme_color' , '#ffffff') }}">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.second_ui_color_light')</span></label>
                <input name="second_theme_color" type="color"
                       value="{{ \App\Helpers\Configs::get('second_theme_color' , '#ffffff')}}">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.second_ui_color_dark')</span></label>
                <input name="second_theme_color_dark" type="color"
                       value="{{ \App\Helpers\Configs::get('second_theme_color_dark' , '#ffffff')}}">
            </div>

            @csrf

            <h2>@lang('settings.logo_and_identity_settings')</h2>
            <hr>
            <p class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
                @lang('settings.image_optimization_tip')</p>
            <div class="bordered border-2 border-slate-200 dark:border-slate-700 p-2 rounded-lg my-2">
                <img alt="website-logo"
                     src="/storage/photos/logo-v1.png?v={{\App\Helpers\Configs::get('ASSETS_VERSION')}}"
                     class="my-auto mt-5 mb-5 bordered border-solid border-1 mx-auto border-black"
                     width="250px" height="auto">
                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">@lang('settings.change_logo')</span></label>
                    <p class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
                        @lang('settings.logo_dimensions_tip')</p>
                    <input id="logo" name="logo" type="file" placeholder="logo"
                           class="file-input file-input-bordered w-full max-w-xs"/>
                    <div class="mt-1 text-left text-rose-500 dark:text-white text-sm" id="title_validation"></div>
                </div>
            </div>

            <div class="bordered border-2 border-slate-200 dark:border-slate-700 p-2 rounded-lg my-2">
                <img alt="website-logo"
                     src="/storage/photos/logo-dark.png?v={{\App\Helpers\Configs::get('ASSETS_VERSION')}}"
                     class="my-auto mt-5 mb-5 bordered border-solid border-1 mx-auto border-black"
                     width="250px" height="auto">
                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">@lang('settings.change_dark_logo')</span></label>
                    <p class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
                        @lang('settings.logo_dimensions_tip')</p>
                    <input id="logo-dark" name="logo-dark" type="file" placeholder="logo"
                           class="file-input file-input-bordered w-full max-w-xs"/>
                    <div class="mt-1 text-left text-rose-500 dark:text-white text-sm" id="title_validation"></div>
                </div>
            </div>


            <div class="bordered border-2 border-slate-200 dark:border-slate-700 p-2 rounded-lg my-2">
                <img alt="website-logo"
                     src="/storage/photos/Apple-touch.png?v={{\App\Helpers\Configs::get('ASSETS_VERSION')}}"
                     class="my-auto mt-5 mb-5 bordered border-solid border-1 mx-auto border-black"
                     width="80px" height="auto">

                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">@lang('settings.app_icon')</span></label>
                    <p class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
                        @lang('settings.favicon_upload_tip')
                    </p>
                    <input id="apple" name="apple" type="file" placeholder="fav"
                           class="file-input file-input-bordered w-full max-w-xs"/>
                    <div class="mt-1 text-left text-rose-500 dark:text-white text-sm" id="title_validation"></div>
                </div>
            </div>

            <button type="submit"
                    class="group relative h-12 overflow-hidden rounded-md bg-blue-500 px-6 text-neutral-50 transition w-full">
                <span>@lang('ui.apply_changes')</span>
                <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
            </button>
        </form>
    </div>

@endsection
