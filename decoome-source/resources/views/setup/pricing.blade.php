@extends('layout')
@section('dashboard_content')
    <script src="/assets/js/num2persian-min.js?v={{\App\Helpers\Configs::get('ASSETS_VERSION')}}"></script>
    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
        <h2>@lang('settings.pricing_settings_title')</h2>
        <hr class="my-2">
        <form method="post" action="{{ route('update_configs') }}">
            @csrf

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.allow_boost_ads_for_users')</span></label>
                <select id="allow_boost_ads" name="allow_boost_ads"
                        class="bg-white border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0 hover:font-medium duration-500">
                    <option @if(\App\Helpers\Configs::get('allow_boost_ads' , 1) == '0') selected
                            @endif value="0">@lang('settings.inactive')
                    </option>
                    <option @if(\App\Helpers\Configs::get('allow_boost_ads' , 1) != '0') selected
                            @endif value="1">@lang('settings.active')
                    </option>
                </select>
            </div>

            @if(\App\Helpers\Configs::get('Wholesale_module', 0))
                <div class="w-full form-control mb-4">
                    <label class="label"><span class="dark:text-white label-text">نمایش شماره تماس درخواست‌های خرید فقط برای اعضای ویژه</span></label>
                    <select id="wholesale_request_numbers_only_for_vip_users" name="wholesale_request_numbers_only_for_vip_users" aria-label="نمایش شماره تماس درخواست‌های خرید فقط برای اعضای ویژه"
                            class="bg-white border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                        <option value="0" @selected(\App\Helpers\Configs::get('wholesale_request_numbers_only_for_vip_users', 0) == 0)>غیرفعال</option>
                        <option value="1" @selected(\App\Helpers\Configs::get('wholesale_request_numbers_only_for_vip_users', 0) != 0)>فعال</option>
                    </select>
                    <span class="mt-2 block text-xs text-slate-500">این گزینه فقط شماره تماس درخواست‌های خرید را محدود می‌کند و روی آگهی‌های عادی اثری ندارد.</span>
                </div>
            @endif

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">نمایش ارتقا ها در زمان ثبت آگهی</span></label>
                <select id="show_boosts_in_ad_submit" name="show_boosts_in_ad_submit"
                        class="bg-white border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0 hover:font-medium duration-500">
                    <option @if(\App\Helpers\Configs::get('show_boosts_in_ad_submit' , 1) == '0') selected
                            @endif value="0">@lang('settings.inactive')
                    </option>
                    <option @if(\App\Helpers\Configs::get('show_boosts_in_ad_submit' , 1) != '0') selected
                            @endif value="1">@lang('settings.active')
                    </option>
                </select>
            </div>

            <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-300 dark:border-blue-600 font-medium">
                @lang('settings.special_ads_section')
            </h3>

            <div class="flex flex-col md:flex-row gap-2">
                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">@lang('settings.allow_special_ads_feature')</span></label>
                    <select id="allow_special_ads" name="allow_special_ads"
                            class="bg-white border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0 hover:font-medium duration-500">
                        <option @if(\App\Helpers\Configs::get('allow_special_ads' , 1) == '0') selected
                                @endif value="0">@lang('settings.inactive')
                        </option>
                        <option @if(\App\Helpers\Configs::get('allow_special_ads' , 1) != '0') selected
                                @endif value="1">@lang('settings.active')
                        </option>
                    </select>
                </div>

                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">@lang('settings.show_special_ads_widget_on_homepage')</span></label>
                    <select id="show_special_ads_widget" name="show_special_ads_widget"
                            class="bg-white border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0 hover:font-medium duration-500">
                        <option @if(\App\Helpers\Configs::get('show_special_ads_widget' , 1) == '0') selected
                                @endif value="0">@lang('settings.inactive')
                        </option>
                        <option @if(\App\Helpers\Configs::get('show_special_ads_widget' , 1) != '0') selected
                                @endif value="1">@lang('settings.active')
                        </option>
                    </select>
                </div>

            </div>

            <div class="flex flex-col md:flex-row gap-2">
                <div class="w-full form-control mb-2">
                    <label class="label"><span
                            class="dark:text-white label-text">هزینه ویژه کردن آگهی</span></label>
                    <input
                        @if (in_array(\App\Helpers\Configs::get('currency', __('wallet.toman')), ['toman', 'تومان'])) x-init="getSpecialPrice()"
                        @endif id="Special_price" name="Special_price"
                        value="{{ App\Helpers\Configs::get('Special_price' , 20000) }}"
                        type="number"
                        placeholder="هزینه ویژه کردن آگهی"
                        class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                    <span id="price_label_Special_price" class="mt-4 text-xs"></span>
                </div>

                <div class="w-full form-control mb-2">
                    <label class="label"><span
                            class="dark:text-white label-text">
                        تعداد روز‌های دوره آگهی ویژه
                    </span></label>
                    <input id="special_period" name="special_period"
                           value="{{ App\Helpers\Configs::get('special_period' , 10) }}"
                           type="number"
                           placeholder="تعداد روز‌های دوره آگهی ویژه"
                           class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                    <span id="price_label_Special_price" class="mt-4 text-xs"></span>
                </div>
            </div>

            <hr class="dark:border-slate-700 border-slate-300 w-full mx-auto my-12">

            <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-300 dark:border-blue-600 font-medium">
                تمدید آگهی
            </h3>
            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">هزینه هر بار تمدید آگهی</span></label>
                <input
                    @if (in_array(\App\Helpers\Configs::get('currency', __('wallet.toman')), ['toman', 'تومان'])) x-init="getRenewPrice()"
                    @endif id="AdRenew_price" name="AdRenew_price"
                    value="{{ App\Helpers\Configs::get('AdRenew_price' , 20000) }}"
                    type="number"
                    placeholder="هزینه تمدید آگهی"
                    class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                <span id="price_label_AdRenew_price" class="mt-4 text-xs"></span>
            </div>

            <hr class="dark:border-slate-700 border-slate-300 w-full mx-auto my-12">

            <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-300 dark:border-blue-600 font-medium">
                نردبان آگهی
            </h3>
            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">هزینه هر بار نردبان آگهی</span></label>
                <input
                    @if (in_array(\App\Helpers\Configs::get('currency', __('wallet.toman')), ['toman', 'تومان'])) x-init="getBoostPrice()"
                    @endif id="Republish_price" name="Republish_price"
                    value="{{ App\Helpers\Configs::get('Republish_price' , 20000) }}"
                    type="number"
                    placeholder="هزینه استوری"
                    class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                <span id="price_label_Republish_price" class="mt-4 text-xs"></span>
            </div>

            <hr class="dark:border-slate-700 border-slate-300 w-full mx-auto my-12">


            <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-300 dark:border-blue-600 font-medium">
                پله آگهی
            </h3>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">هزینه روزانه پله آگهی ( پین )</span></label>
                <input
                    @if (in_array(\App\Helpers\Configs::get('currency', __('wallet.toman')), ['toman', 'تومان'])) x-init="getPinPrice()"
                    @endif id="Pin_price" name="Pin_price"
                    value="{{ App\Helpers\Configs::get('Pin_price' , 60000) }}"
                    type="number"
                    placeholder="هزینه پله آگهی ( پین )"
                    class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                <span id="price_label_Pin_price" class="mt-4 text-xs"></span>
            </div>

            <hr class="dark:border-slate-700 border-slate-300 w-full mx-auto my-12">

            <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-300 dark:border-blue-600 font-medium">
                استوری
            </h3>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.story_cost')</span></label>
                <input
                    @if (in_array(\App\Helpers\Configs::get('currency', __('wallet.toman')), ['toman', 'تومان'])) x-init="getStoryPrice()"
                    @endif id="story_price" name="story_price"
                    value="{{ App\Helpers\Configs::get('story_price' , 20000) }}"
                    type="number"
                    placeholder="@lang('settings.story_cost')"
                    class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                <span id="price_label_story_price" class="mt-4 text-xs"></span>
            </div>

            <hr class="dark:border-slate-700 border-slate-300 w-full mx-auto my-12">

            <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-300 dark:border-blue-600 font-medium">
                انتشار در شبکه‌های اجتماعی
            </h3>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">هزینه انتشار آگهی در شبکه‌های اجتماعی</span></label>
                <input
                    @if (in_array(\App\Helpers\Configs::get('currency', __('wallet.toman')), ['toman', 'تومان'])) x-init="getSocialSharePrice()"
                    @endif id="SocialShare_price" name="SocialShare_price"
                    value="{{ App\Helpers\Configs::get('SocialShare_price' , 20000) }}"
                    type="number"
                    placeholder="هزینه انتشار در شبکه‌های اجتماعی"
                    class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                <span id="price_label_SocialShare_price" class="mt-4 text-xs"></span>
            </div>

            <hr class="dark:border-slate-700 border-slate-300 w-full mx-auto my-12">

            <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-300 dark:border-blue-600 font-medium">
                تیک احراز هویت
            </h3>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">فعال بودن امکان خرید برچسب احراز هویت شده</span></label>
                <select id="allow_verified_badge_boost" name="allow_verified_badge_boost"
                        class="bg-white border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0 hover:font-medium duration-500">
                    <option @if(\App\Helpers\Configs::get('allow_verified_badge_boost' , 0) == '0') selected
                            @endif value="0">غیر فعال
                    </option>
                    @if(\App\Helpers\Configs::get('Shahkar_module',0))
                        <option @if(\App\Helpers\Configs::get('allow_verified_badge_boost' , 0) != '0') selected
                                @endif value="1">فعال
                        </option>
                    @else
                        <option disabled value="0">فعال ( نیازمند ماژول شاهکار )
                        </option>
                    @endif
                </select>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">هزینه تیک احراز هویت</span></label>
                <input
                    @if (in_array(\App\Helpers\Configs::get('currency', __('wallet.toman')), ['toman', 'تومان'])) x-init="getVerify_badgePrice()"
                    @endif id="VerifiedBadge_price" name="VerifiedBadge_price"
                    value="{{ App\Helpers\Configs::get('VerifiedBadge_price' , 50000) }}"
                    type="number"
                    placeholder="هزینه تیک احراز هویت شده"
                    class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                <span id="price_label_verify_badge_price" class="mt-4 text-xs"></span>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">عنوان متن برچسب احراز هویت شده ( پیش فرض : احراز هویت شده )</span></label>
                <input name="verified_badge_label"
                       value="{{ App\Helpers\Configs::get('verified_badge_label' , __('user.verified_user')) }}"
                       type="text"
                       placeholder="عنوان متن احراز هویت شده"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>


            <button type="submit"
                    class="px-3 py-2 mt-2 ms-auto text-white w-full bg-blue-500 rounded-lg  dark:bg-blue-800">@lang('ui.apply_changes')
                <svg class="size-6 inline-block ms-2" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path
                            d="M15 22.75H9C3.57 22.75 1.25 20.43 1.25 15V9C1.25 3.57 3.57 1.25 9 1.25H15C20.43 1.25 22.75 3.57 22.75 9V15C22.75 20.43 20.43 22.75 15 22.75ZM9 2.75C4.39 2.75 2.75 4.39 2.75 9V15C2.75 19.61 4.39 21.25 9 21.25H15C19.61 21.25 21.25 19.61 21.25 15V9C21.25 4.39 19.61 2.75 15 2.75H9Z"
                            fill="CurrentColor"></path>
                        <path
                            d="M10.5795 15.5801C10.3795 15.5801 10.1895 15.5001 10.0495 15.3601L7.21945 12.5301C6.92945 12.2401 6.92945 11.7601 7.21945 11.4701C7.50945 11.1801 7.98945 11.1801 8.27945 11.4701L10.5795 13.7701L15.7195 8.6301C16.0095 8.3401 16.4895 8.3401 16.7795 8.6301C17.0695 8.9201 17.0695 9.4001 16.7795 9.6901L11.1095 15.3601C10.9695 15.5001 10.7795 15.5801 10.5795 15.5801Z"
                            fill="CurrentColor"></path>
                    </g>
                </svg>
            </button>
        </form>

        @if (in_array(\App\Helpers\Configs::get('currency', __('wallet.toman')), ['toman', 'تومان']))
            <script>
                function getSpecialPrice() {
                    if (document.getElementById('Special_price').value !== '') {
                        document.getElementById('price_label_Special_price').textContent = (document.getElementById('Special_price').value.num2persian()) +
                            ' تومان';
                        document.getElementById('price_label_Special_price').style.display = 'block';
                    } else {
                        document.getElementById('price_label_Special_price').style.display = 'none';
                    }
                }

                document.getElementById('Special_price').onkeyup = function () {
                    getSpecialPrice();
                };
            </script>
            <script>

                function getVerify_badgePrice() {
                    if (document.getElementById('VerifiedBadge_price').value !== '') {
                        document.getElementById('price_label_verify_badge_price').textContent = (document.getElementById('VerifiedBadge_price').value.num2persian()) +
                            ' تومان';
                        document.getElementById('price_label_verify_badge_price').style.display = 'block';
                    } else {
                        document.getElementById('price_label_verify_badge_price').style.display = 'none';
                    }
                }

                document.getElementById('VerifiedBadge_price').onkeyup = function () {
                    getVerify_badgePrice();
                };
            </script>
            <script>

                function getStoryPrice() {
                    if (document.getElementById('story_price').value !== '') {
                        document.getElementById('price_label_story_price').textContent = (document.getElementById('story_price').value.num2persian()) +
                            ' تومان';
                        document.getElementById('price_label_story_price').style.display = 'block';
                    } else {
                        document.getElementById('price_label_story_price').style.display = 'none';
                    }
                }

                document.getElementById('story_price').onkeyup = function () {
                    getStoryPrice();
                };
            </script>
            <script>
                function getSocialSharePrice() {
                    if (document.getElementById('SocialShare_price').value !== '') {
                        document.getElementById('price_label_SocialShare_price').textContent = (document.getElementById('SocialShare_price').value.num2persian()) + ' تومان';
                        document.getElementById('price_label_SocialShare_price').style.display = 'block';
                    } else {
                        document.getElementById('price_label_SocialShare_price').style.display = 'none';
                    }
                }

                document.getElementById('SocialShare_price').onkeyup = function () {
                    getSocialSharePrice();
                };
            </script>
            <script>
                function getPinPrice() {
                    if (document.getElementById('Pin_price').value !== '') {
                        document.getElementById('price_label_Pin_price').textContent = (document.getElementById('Pin_price').value.num2persian()) +
                            ' تومان';
                        document.getElementById('price_label_Pin_price').style.display = 'block';
                    } else {
                        document.getElementById('price_label_Pin_price').style.display = 'none';
                    }
                }

                document.getElementById('Pin_price').onkeyup = function () {
                    getPinPrice();
                };
            </script>
            <script>
                function getRenewPrice() {
                    if (document.getElementById('AdRenew_price').value !== '') {
                        document.getElementById('price_label_AdRenew_price').textContent = (document.getElementById('AdRenew_price').value.num2persian()) +
                            ' تومان';
                        document.getElementById('price_label_AdRenew_price').style.display = 'block';
                    } else {
                        document.getElementById('price_label_AdRenew_price').style.display = 'none';
                    }
                }

                document.getElementById('AdRenew_price').onkeyup = function () {
                    getRenewPrice();
                };
            </script>
            <script>
                function getBoostPrice() {
                    if (document.getElementById('Republish_price').value !== '') {
                        document.getElementById('price_label_Republish_price').textContent = (document.getElementById('Republish_price').value.num2persian()) +
                            ' تومان';
                        document.getElementById('price_label_Republish_price').style.display = 'block';
                    } else {
                        document.getElementById('price_label_Republish_price').style.display = 'none';
                    }
                }

                document.getElementById('Republish_price').onkeyup = function () {
                    getBoostPrice();
                };
            </script>
        @endif

    </div>
@endsection
