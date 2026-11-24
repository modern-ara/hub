@extends('layout')
@section('dashboard_content')
    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto"
         x-data="{ allowSubscriptions : '{{ \App\Helpers\Configs::get('allowSubscriptions' , 0) }}' ,
          subscriptions_pricing_mode : '{{ \App\Helpers\Configs::get('subscriptions_pricing_mode' , 1) }}',
          first_subscriptions_months :'{{ \App\Helpers\Configs::get('first_subscriptions_months' , 1)}}',
          second_subscriptions_months :'{{ \App\Helpers\Configs::get('second_subscriptions_months'  , 6)}}',
          third_subscriptions_months :'{{ \App\Helpers\Configs::get('third_subscriptions_months' , 12)}}',
          first_subscriptions_name :'{{ \App\Helpers\Configs::get('first_subscriptions_name' , __('ui.first_subscriptions_name'))}}',
          second_subscriptions_name :'{{ \App\Helpers\Configs::get('second_subscriptions_name' , __('ui.second_subscriptions_name'))}}',
          third_subscriptions_name :'{{ \App\Helpers\Configs::get('third_subscriptions_name' , __('ui.third_subscriptions_name'))}}',


          }">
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
            <p x-text="sitext"></p>
            <h2>تنظیمات عضویت ویژه</h2>
        </div>
        <hr class="my-4 border-slate-500">

        <form action="{{ route('update_configs') }}" method="post">
            @csrf

            {{--
            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">هزینه ثبت آگهی</span></label>
                <input id="public_ad_price" name="public_ad_price" value="{{ \App\Helpers\Configs::get('public_ad_price') ?? '0' }}" type="number" max="500000000000" maxlength="12" class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts" autocomplete="off">
                <span class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">توجه : این هزینه عمومی بوده و برای تمام دسته بندی‌های بدون قیمت اعمال خواهد ( واحد به تومان می‌باشد )</span>
            </div>
            --}}

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">امکان عضویت ویژه</span></label>
                <select id="allowSubscriptions" name="allowSubscriptions"
                        x-model="allowSubscriptions"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('allowSubscriptions' , 0) == '0') selected
                            @endif value="0">غیر فعال
                    </option>
                    <option @if(\App\Helpers\Configs::get('allowSubscriptions' , 0) != '0') selected
                            @endif value="1">فعال
                    </option>
                </select>
                {{--
                <span class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">با استفاده از این گزینه، می‌توانید نمایش شماره تماس را در تمام آگهی‌ها از دسترس خارج کنید</span>
                --}}
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">نوع نمایش تعرفه‌ها</span></label>
                <select id="subscriptions_pricing_mode" name="subscriptions_pricing_mode"
                        x-model="subscriptions_pricing_mode"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(intval(\App\Helpers\Configs::get('subscriptions_pricing_mode' , 1)) === 1) selected
                            @endif value="1">حالت اول: سه سطح با زمان‌های مختلف
                    </option>
                    <option @if(intval(\App\Helpers\Configs::get('subscriptions_pricing_mode' , 1)) === 2) selected
                            @endif value="2">حالت دوم: یک سطح (پلن اول) با سه بازه زمانی
                    </option>
                </select>
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
                    در حالت دوم، هر ۳ کارت صفحه قیمت‌گذاری از پلن اول استفاده می‌کنند و فقط بازه زمانی و درصد تخفیف تفاوت دارد.
                </span>
            </div>

            <div>
                <div class="w-full form-control mb-4">
                    <label class="label"><span class="dark:text-white label-text">
                نمایش شماره‌ها فقط برای اعضای ویژه
                    </span></label>
                    <select id="show_ad_numbers_only_for_vip_users" name="show_ad_numbers_only_for_vip_users"
                            class="bg-white border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0 hover:font-medium duration-500">
                        <option @if(\App\Helpers\Configs::get('show_ad_numbers_only_for_vip_users' , 0) == '0') selected
                                @endif value="0">غیر فعال
                        </option>
                        <option @if(\App\Helpers\Configs::get('show_ad_numbers_only_for_vip_users' , 0) != '0') selected
                                @endif value="1">فعال
                        </option>
                    </select>
                </div>

                <div class="w-full form-control mb-4">
                    <label class="label"><span class="dark:text-white label-text">
                 نیاز به اشتراک فعال برای ثبت آگهی
                    </span></label>
                    <select id="require_active_subscription_for_submitting_ad"
                            name="require_active_subscription_for_submitting_ad"
                            class="bg-white border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0 hover:font-medium duration-500">
                        <option
                            @if(\App\Helpers\Configs::get('require_active_subscription_for_submitting_ad' , 0) == '0') selected
                            @endif value="0">غیر فعال
                        </option>
                        <option
                            @if(\App\Helpers\Configs::get('require_active_subscription_for_submitting_ad' , 0) != '0') selected
                            @endif value="1">فعال
                        </option>
                    </select>
                </div>

                <div class="w-full form-control mb-4" x-show="subscriptions_pricing_mode == '1'">
                    <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-300 dark:border-blue-600 font-medium">
                        نام پلن‌های عضویت</h3>
                    <div class="flex flex-col gap-2 lg:flex-row">
                        <div class="w-full">
                            <label class="label"><span
                                    class="dark:text-white label-text text"
                                    x-text="first_subscriptions_name">پلن اول</span></label>
                            <input id="first_subscriptions_name" name="first_subscriptions_name"
                                   x-model="first_subscriptions_name"
                                   value="{{ \App\Helpers\Configs::get('first_subscriptions_name' , __('ui.first_subscriptions_name')) }}"
                                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                                   autocomplete="off">
                        </div>
                        <div class="w-full" x-show="subscriptions_pricing_mode == '1'">
                            <label class="label"><span
                                    class="dark:text-white label-text text"
                                    x-text="second_subscriptions_name">پلن دوم</span></label>
                            <input id="second_subscriptions_name" name="second_subscriptions_name"
                                   x-model="second_subscriptions_name"
                                   value="{{ \App\Helpers\Configs::get('second_subscriptions_name' , __('ui.second_subscriptions_name')) }}"
                                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                                   autocomplete="off">
                        </div>
                        <div class="w-full" x-show="subscriptions_pricing_mode == '1'">
                            <label class="label"><span
                                    class="dark:text-white label-text text"
                                    x-text="third_subscriptions_name">پلن سوم</span></label>
                            <input id="third_subscriptions_name" name="third_subscriptions_name"
                                   x-model="third_subscriptions_name"
                                   value="{{ \App\Helpers\Configs::get('third_subscriptions_name' , __('ui.third_subscriptions_name')) }}"
                                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                                   autocomplete="off">
                        </div>
                    </div>
                </div>

                <div class="w-full form-control mb-4">
                    <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-300 dark:border-blue-600 font-medium">
                        هزینه ماهانه
                    </h3>
                    <div class="flex flex-col gap-2 lg:flex-row">
                        <div class="w-full">
                            <label class="label" x-show="subscriptions_pricing_mode == '1'"><span
                                    class="dark:text-white label-text text"
                                    x-text="first_subscriptions_name">پلن اول</span></label>
                            <input id="first_subscriptions_monthly_price" name="first_subscriptions_monthly_price"
                                   value="{{ \App\Helpers\Configs::get('first_subscriptions_monthly_price' , 100000 ) }}"
                                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                                   type="number"
                                   autocomplete="off">
                        </div>
                        <div class="w-full" x-show="subscriptions_pricing_mode == '1'">
                            <label class="label"><span
                                    class="dark:text-white label-text text"
                                    x-text="second_subscriptions_name">پلن دوم</span></label>
                            <input id="second_subscriptions_monthly_price" name="second_subscriptions_monthly_price"
                                   value="{{ \App\Helpers\Configs::get('second_subscriptions_monthly_price' , 150000) }}"
                                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                                   type="number"
                                   autocomplete="off">
                        </div>
                        <div class="w-full" x-show="subscriptions_pricing_mode == '1'">
                            <label class="label"><span
                                    class="dark:text-white label-text text"
                                    x-text="third_subscriptions_name">پلن سوم</span></label>
                            <input id="third_subscriptions_monthly_price" name="third_subscriptions_monthly_price"
                                   value="{{ \App\Helpers\Configs::get('third_subscriptions_monthly_price' , 200000) }}"
                                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                                   type="number"
                                   autocomplete="off">
                        </div>
                    </div>
                </div>

                <div class="w-full form-control mb-4">
                    <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-300 dark:border-blue-600 font-medium">
                        دوره‌های قابل انتخاب ( ماه )
                    </h3>
                    <div class="flex flex-col gap-4 md:flex-row">
                        <input
                            x-model="first_subscriptions_months"
                            value="{{ \App\Helpers\Configs::get('first_subscriptions_months' , 1)}}"
                            readonly
                            class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts cursor-not-allowed"
                            autocomplete="off">
                        <input id="second_subscriptions_months" name="second_subscriptions_months"
                               x-model="second_subscriptions_months"
                               value="{{ \App\Helpers\Configs::get('second_subscriptions_months'  , 6)}}"
                               class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                               autocomplete="off">
                        <input id="third_subscriptions_months" name="third_subscriptions_months"
                               x-model="third_subscriptions_months"
                               value="{{ \App\Helpers\Configs::get('third_subscriptions_months' , 12)}}"
                               class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                               autocomplete="off">
                    </div>
                </div>

                <div class="w-full form-control mb-4">
                    <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-300 dark:border-blue-600 font-medium">
                        درصد تخفیف
                    </h3>
                    <div class="flex flex-col gap-2 lg:flex-row">
                        <div class="w-full">
                            <label class="label"><span
                                    x-text="first_subscriptions_months + '@lang('validation.attributes.month')'"
                                    class="dark:text-white label-text text"></span>
                            </label>
                            <input id="first_subscriptions_month_discount" name="first_subscriptions_month_discount"
                                   value="{{ \App\Helpers\Configs::get('first_subscriptions_month_discount' , 0 ) }}"
                                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                                   type="number"
                                   autocomplete="off">
                        </div>
                        <div class="w-full">
                            <label class="label"><span
                                    x-text="second_subscriptions_months + '@lang('validation.attributes.month')'"
                                    class="dark:text-white label-text text"></span>
                            </label>
                            <input id="second_subscriptions_month_discount"
                                   name="second_subscriptions_month_discount"
                                   value="{{ \App\Helpers\Configs::get('second_subscriptions_month_discount' , 20) }}"
                                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                                   type="number"
                                   autocomplete="off">
                        </div>
                        <div class="w-full">
                            <label class="label"><span
                                    x-text="third_subscriptions_months + '@lang('validation.attributes.month')'"
                                    class="dark:text-white label-text text"></span>
                            </label>
                            <input id="third_subscriptions_month_discount" name="third_subscriptions_month_discount"
                                   value="{{ \App\Helpers\Configs::get('third_subscriptions_month_discount' , 30) }}"
                                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                                   type="number"
                                   autocomplete="off">
                        </div>
                    </div>
                </div>

                <div
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
                    تعداد موارد زیر را به صورت ماهانه وارد نمایید، به صورت خودکار بر اساس ماه‌های انتخابی کاربر محاسبه
                    خواهد شد
                </div>

                <div class="w-full form-control mb-4">
                    <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-300 dark:border-blue-600 font-medium">
                        تعداد ثبت آگهی رایگان
                    </h3>
                    <div class="flex flex-col gap-2 lg:flex-row">
                        <div class="w-full">
                            <label class="label" x-show="subscriptions_pricing_mode == '1'"><span
                                    class="dark:text-white label-text text"
                                    x-text="first_subscriptions_name">پلن اول</span></label>
                            <input id="first_subscriptions_monthly_free_ads" name="first_subscriptions_monthly_free_ads"
                                   value="{{ \App\Helpers\Configs::get('first_subscriptions_monthly_free_ads' , 20 ) }}"
                                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                                   type="number"
                                   autocomplete="off">
                        </div>
                        <div class="w-full" x-show="subscriptions_pricing_mode == '1'">
                            <label class="label"><span
                                    class="dark:text-white label-text text"
                                    x-text="second_subscriptions_name">پلن دوم</span></label>
                            <input id="second_subscriptions_monthly_free_ads"
                                   name="second_subscriptions_monthly_free_ads"
                                   value="{{ \App\Helpers\Configs::get('second_subscriptions_monthly_free_ads' , 40) }}"
                                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                                   type="number"
                                   autocomplete="off">
                        </div>
                        <div class="w-full" x-show="subscriptions_pricing_mode == '1'">
                            <label class="label"><span
                                    class="dark:text-white label-text text"
                                    x-text="third_subscriptions_name">پلن سوم</span></label>
                            <input id="third_subscriptions_monthly_free_ads" name="third_subscriptions_monthly_free_ads"
                                   value="{{ \App\Helpers\Configs::get('third_subscriptions_monthly_free_ads' , 50) }}"
                                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                                   type="number"
                                   autocomplete="off">
                        </div>
                    </div>
                </div>

                <div class="w-full form-control mb-4">
                    <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-300 dark:border-blue-600 font-medium">
                        تعداد نردبان آگهی رایگان
                    </h3>
                    <div class="flex flex-col gap-2 lg:flex-row">
                        <div class="w-full">
                            <label class="label" x-show="subscriptions_pricing_mode == '1'"><span
                                    class="dark:text-white label-text text"
                                    x-text="first_subscriptions_name">پلن اول</span></label>
                            <input id="first_subscriptions_monthly_free_republishes"
                                   name="first_subscriptions_monthly_free_republishes"
                                   value="{{ \App\Helpers\Configs::get('first_subscriptions_monthly_free_republishes' , 25 ) }}"
                                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                                   type="number"
                                   autocomplete="off">
                        </div>
                        <div class="w-full" x-show="subscriptions_pricing_mode == '1'">
                            <label class="label"><span
                                    class="dark:text-white label-text text"
                                    x-text="second_subscriptions_name">پلن دوم</span></label>
                            <input id="second_subscriptions_monthly_free_republishes"
                                   name="second_subscriptions_monthly_free_republishes"
                                   value="{{ \App\Helpers\Configs::get('second_subscriptions_monthly_free_republishes' , 45) }}"
                                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                                   type="number"
                                   autocomplete="off">
                        </div>
                        <div class="w-full" x-show="subscriptions_pricing_mode == '1'">
                            <label class="label"><span
                                    class="dark:text-white label-text text"
                                    x-text="third_subscriptions_name">پلن سوم</span></label>
                            <input id="third_subscriptions_monthly_free_republishes"
                                   name="third_subscriptions_monthly_free_republishes"
                                   value="{{ \App\Helpers\Configs::get('third_subscriptions_monthly_free_republishes' , 55) }}"
                                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                                   type="number"
                                   autocomplete="off">
                        </div>
                    </div>
                </div>

                <div class="w-full form-control mb-4">
                    <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-300 dark:border-blue-600 font-medium">
                        تعداد استوری رایگان
                    </h3>
                    <div class="flex flex-col gap-2 lg:flex-row">
                        <div class="w-full">
                            <label class="label" x-show="subscriptions_pricing_mode == '1'"><span
                                    class="dark:text-white label-text text"
                                    x-text="first_subscriptions_name">پلن اول</span></label>
                            <input id="first_subscriptions_monthly_free_stories"
                                   name="first_subscriptions_monthly_free_stories"
                                   value="{{ \App\Helpers\Configs::get('first_subscriptions_monthly_free_stories' , 25 ) }}"
                                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                                   type="number"
                                   autocomplete="off">
                        </div>
                        <div class="w-full" x-show="subscriptions_pricing_mode == '1'">
                            <label class="label"><span
                                    class="dark:text-white label-text text"
                                    x-text="second_subscriptions_name">پلن دوم</span></label>
                            <input id="second_subscriptions_monthly_free_stories"
                                   name="second_subscriptions_monthly_free_stories"
                                   value="{{ \App\Helpers\Configs::get('second_subscriptions_monthly_free_stories' , 45) }}"
                                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                                   type="number"
                                   autocomplete="off">
                        </div>
                        <div class="w-full" x-show="subscriptions_pricing_mode == '1'">
                            <label class="label"><span
                                    class="dark:text-white label-text text"
                                    x-text="third_subscriptions_name">پلن سوم</span></label>
                            <input id="third_subscriptions_monthly_free_stories"
                                   name="third_subscriptions_monthly_free_stories"
                                   value="{{ \App\Helpers\Configs::get('third_subscriptions_monthly_free_stories' , 55) }}"
                                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                                   type="number"
                                   autocomplete="off">
                        </div>
                    </div>
                </div>

                <div class="w-full form-control mb-4">
                    <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-300 dark:border-blue-600 font-medium">
                        تعداد آگهی ویژه رایگان
                    </h3>
                    <div class="flex flex-col gap-2 lg:flex-row">
                        <div class="w-full">
                            <label class="label" x-show="subscriptions_pricing_mode == '1'"><span
                                    class="dark:text-white label-text text"
                                    x-text="first_subscriptions_name">پلن اول</span></label>
                            <input id="first_subscriptions_monthly_free_specials"
                                   name="first_subscriptions_monthly_free_specials"
                                   value="{{ \App\Helpers\Configs::get('first_subscriptions_monthly_free_specials' , 25 ) }}"
                                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                                   type="number"
                                   autocomplete="off">
                        </div>
                        <div class="w-full" x-show="subscriptions_pricing_mode == '1'">
                            <label class="label"><span
                                    class="dark:text-white label-text text"
                                    x-text="second_subscriptions_name">پلن دوم</span></label>
                            <input id="second_subscriptions_monthly_free_specials"
                                   name="second_subscriptions_monthly_free_specials"
                                   value="{{ \App\Helpers\Configs::get('second_subscriptions_monthly_free_specials' , 45) }}"
                                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                                   type="number"
                                   autocomplete="off">
                        </div>
                        <div class="w-full" x-show="subscriptions_pricing_mode == '1'">
                            <label class="label"><span
                                    class="dark:text-white label-text text"
                                    x-text="third_subscriptions_name">پلن سوم</span></label>
                            <input id="third_subscriptions_monthly_free_specials"
                                   name="third_subscriptions_monthly_free_specials"
                                   value="{{ \App\Helpers\Configs::get('third_subscriptions_monthly_free_specials' , 55) }}"
                                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                                   type="number"
                                   autocomplete="off">
                        </div>
                    </div>
                </div>

                <div class="w-full form-control mb-4">
                    <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-300 dark:border-blue-600 font-medium">
                        تعداد روز‌های پله رایگان
                    </h3>
                    <div class="flex flex-col gap-2 lg:flex-row">
                        <div class="w-full">
                            <label class="label" x-show="subscriptions_pricing_mode == '1'"><span
                                    class="dark:text-white label-text text"
                                    x-text="first_subscriptions_name">پلن اول</span></label>
                            <input id="first_subscriptions_monthly_free_pins"
                                   name="first_subscriptions_monthly_free_pins"
                                   value="{{ \App\Helpers\Configs::get('first_subscriptions_monthly_free_pins' , 10 ) }}"
                                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                                   type="number"
                                   autocomplete="off">
                        </div>
                        <div class="w-full" x-show="subscriptions_pricing_mode == '1'">
                            <label class="label"><span
                                    class="dark:text-white label-text text"
                                    x-text="second_subscriptions_name">پلن دوم</span></label>
                            <input id="second_subscriptions_monthly_free_pins"
                                   name="second_subscriptions_monthly_free_pins"
                                   value="{{ \App\Helpers\Configs::get('second_subscriptions_monthly_free_pins' , 15) }}"
                                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                                   type="number"
                                   autocomplete="off">
                        </div>
                        <div class="w-full" x-show="subscriptions_pricing_mode == '1'">
                            <label class="label"><span
                                    class="dark:text-white label-text text"
                                    x-text="third_subscriptions_name">پلن سوم</span></label>
                            <input id="third_subscriptions_monthly_free_pins"
                                   name="third_subscriptions_monthly_free_pins"
                                   value="{{ \App\Helpers\Configs::get('third_subscriptions_monthly_free_pins' , 20) }}"
                                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                                   type="number"
                                   autocomplete="off">
                        </div>
                    </div>
                </div>

                @if(\App\Helpers\Configs::get('Wholesale_module' , 0))
                    <div class="w-full form-control mb-4">
                        <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-300 dark:border-blue-600 font-medium">
                            تعداد درخواست خرید عمده رایگان
                        </h3>
                        <div class="flex flex-col gap-2 lg:flex-row">
                            <div class="w-full">
                                <label class="label" x-show="subscriptions_pricing_mode == '1'"><span
                                        class="dark:text-white label-text text" x-text="first_subscriptions_name">پلن اول</span></label>
                                <input id="first_subscriptions_monthly_free_wholesale_requests"
                                       name="first_subscriptions_monthly_free_wholesale_requests"
                                       value="{{ \App\Helpers\Configs::get('first_subscriptions_monthly_free_wholesale_requests' , 25 ) }}"
                                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                                       type="number"
                                       autocomplete="off">
                            </div>
                            <div class="w-full" x-show="subscriptions_pricing_mode == '1'">
                                <label class="label"><span
                                        class="dark:text-white label-text text" x-text="second_subscriptions_name">پلن دوم</span></label>
                                <input id="second_subscriptions_monthly_free_wholesale_requests"
                                       name="second_subscriptions_monthly_free_wholesale_requests"
                                       value="{{ \App\Helpers\Configs::get('second_subscriptions_monthly_free_wholesale_requests' , 45) }}"
                                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                                       type="number"
                                       autocomplete="off">
                            </div>
                            <div class="w-full" x-show="subscriptions_pricing_mode == '1'">
                                <label class="label"><span
                                        class="dark:text-white label-text text" x-text="third_subscriptions_name">پلن سوم</span></label>
                                <input id="third_subscriptions_monthly_free_wholesale_requests"
                                       name="third_subscriptions_monthly_free_wholesale_requests"
                                       value="{{ \App\Helpers\Configs::get('third_subscriptions_monthly_free_wholesale_requests' , 55) }}"
                                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                                       type="number"
                                       autocomplete="off">
                            </div>
                        </div>
                    </div>
                @endif

            </div>


            {{--
            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">نمایش شماره تماس در آگهی</span></label>
                <select id="show_number" name="show_number"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('show_number' , 1) == '0') selected
                            @endif value="0">غیر فعال
                    </option>
                    <option @if(\App\Helpers\Configs::get('show_number' , 1) != '0') selected
                            @endif value="1">فعال
                    </option>
                </select>
                <span class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">با استفاده از این گزینه، می‌توانید نمایش شماره تماس را در تمام آگهی‌ها از دسترس خارج کنید</span>
            </div>

            <hr class="dark:border-slate-700 border-slate-300 w-full mx-auto my-12">

            @if(\App\Helpers\Configs::get('allow_permanent_advertisement' , true))
                <div class="w-full form-control mb-4">
                    <label class="label"><span
                                class="dark:text-white label-text">بروز رسانی خودکار تاریخ آگهی‌های دائمی</span></label>
                    <select id="auto_update_permanent_advertisement" name="auto_update_permanent_advertisement"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                        <option @if(\App\Helpers\Configs::get('auto_update_permanent_advertisement') == '0') selected
                                @endif value="0">غیر فعال
                        </option>
                        <option @if(\App\Helpers\Configs::get('auto_update_permanent_advertisement') != '0') selected
                                @endif value="1">فعال
                        </option>
                    </select>
                </div>
                <span class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">در صورت فعال بودن این گزینه آگهی‌های دائمی پس از {{ \App\Helpers\Configs::get('ads_expire_time' , 30) }} روز به صورت خودکار نردبان خواهند شد ( جهت شلوغ نشان دادن سایت مناسب است )</span>
            @endif

            <div class="w-full form-control mb-4">
                <label class="label"><span
                            class="dark:text-white label-text">حذف قیمت آگهی‌های دائمی</span></label>
                <select id="remove_permanent_ads_prices" name="remove_permanent_ads_prices"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('remove_permanent_ads_prices' , 1) == '0') selected
                            @endif value="0">غیر فعال
                    </option>
                    <option @if(\App\Helpers\Configs::get('remove_permanent_ads_prices' , 1) != '0') selected
                            @endif value="1">فعال
                    </option>
                </select>
                <span class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">با فعال بودن این گزینه، قیمت آگهی‌های دائمی در زمان ثبت حذف خواهد شد</span>
            </div>

            <hr class="dark:border-slate-700 border-slate-300 w-full mx-auto my-12">

            <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-300 dark:border-blue-600 font-medium">
                موقعیت مکانی</h3>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">اجازه ثبت موقعیت مکانی</span></label>
                <select id="allow_user_to_submit_location" name="allow_user_to_submit_location"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('allow_user_to_submit_location' , 1) == '0') selected
                            @endif value="0">غیر فعال
                    </option>
                    <option @if(\App\Helpers\Configs::get('allow_user_to_submit_location' , 1) != '0') selected
                            @endif value="1">فعال
                    </option>
                    <span class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">در صورت غیر فعال سازی این گزینه، ویژگی ثبت و نمایش موقعیت مکانی به طور کامل غیر فعال خواهد شد</span>
                </select>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">امکان قفل آگهی‌ها برای بازدیدکنندگان بر روی یک شهر خاص</span></label>
                <select id="allow_user_to_city_filter" name="allow_user_to_city_filter"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('allow_user_to_city_filter' , 1) == '0') selected
                            @endif value="0">غیر فعال
                    </option>
                    <option @if(\App\Helpers\Configs::get('allow_user_to_city_filter' , 1) != '0') selected
                            @endif value="1">فعال
                    </option>
                </select>
            </div>

            <hr class="dark:border-slate-700 border-slate-300 w-full mx-auto my-12">

            <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-300 dark:border-blue-600 font-medium">
                سایر</h3>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">قابلیت لایک</span></label>
                <select id="allow_like" name="allow_like"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('allow_like' , 0) == '0') selected
                            @endif value="0">غیر فعال
                    </option>
                    <option @if(\App\Helpers\Configs::get('allow_like' , 0) != '0') selected
                            @endif value="1">فعال
                    </option>
                </select>
                <span class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">در صورت غیر فعال سازی، قابلیت لایک به طور کامل از دسترس خارج خواهد شد</span>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">لایک خودکار آگهی‌ها</span></label>
                <select id="auto_liker" name="auto_liker"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('auto_liker' , 0) == '0') selected
                            @endif value="0">غیر فعال
                    </option>
                    <option @if(\App\Helpers\Configs::get('auto_liker' , 0) != '0') selected
                            @endif value="1">فعال
                    </option>
                </select>
                <span class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">به صورت رندوم تعدادی از آگهی‌ها به صورت خودکار در ساعات مختلف لایک خواهند شد</span>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">عنوان ویژگی‌ها</span></label>
                <input name="features_title" value="{{ App\Helpers\Configs::get('features_title') }}" type="text"
                       placeholder="عنوان مورد نظر"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>


            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">تعداد حداقل ماه‌ها برای نمایش سابقه عضویت آگهی دهنده</span></label>
                <input id="minimum_user_history" name="minimum_user_history"
                       value="{{ \App\Helpers\Configs::get('minimum_user_history') ?? '9999' }}" type="number"
                       max="500000000000" maxlength="12"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 ts"
                       autocomplete="off">
                <span class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">برای نمایش برای همه کاربران عدد 0 و برای غیرفعال سازی عدد 9999 را وارد نمایید</span>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">متن هشدار آگهی‌ها</span></label>
                <span class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">از کد‌های html می‌توانید استفاده نمایید</span>
                <textarea style="height: 300px" id="danger_text" name="danger_text"
                          class="w-full h-72 bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-gray-800 dark:text-white"
                          placeholder="متن هشدار زیر آگهی‌ها">{{ \App\Helpers\Configs::get('danger_text') }}</textarea>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">توضیحات ثبت آگهی</span></label>
                <span class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">این متن در زمان ثبت آگهی به کاربران نمایش داده خواهد شد، از کد‌های html می‌توانید استفاده نمایید</span>
                <textarea style="height: 300px" id="new_ad_guide" name="new_ad_guide"
                          class="w-full h-72 bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-gray-800 dark:text-white"
                          placeholder="توضیحات ثبت آگهی">{{ \App\Helpers\Configs::get('new_ad_guide') }}</textarea>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                            class="dark:text-white label-text">@lang('ads.new_ad_upload_image_guide')</span></label>
                <span class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">این متن در زمان آپلود تصاویر آگهی به کاربران نمایش داده خواهد شد، از کد‌های html می‌توانید استفاده نمایید</span>
                <textarea style="height: 300px" id="new_ad_upload_image_guide"
                          name="new_ad_upload_image_guide"
                          class="w-full h-72 bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-gray-800 dark:text-white"
                          placeholder="@lang('ads.new_ad_upload_image_guide')">{{ \App\Helpers\Configs::get('new_ad_upload_image_guide') }}</textarea>
            </div>
            --}}

            <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-300 dark:border-blue-600 font-medium">
                رنگ بندی صفحه قیمت‌گذاری
            </h3>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">رنگ اصلی (تب‌ها و هدر کارت‌ها)</span></label>
                <input name="pricing_bg_color_primary" type="color"
                       value="{{ \App\Helpers\Configs::get('pricing_bg_color_primary' , '#f97316') }}">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">رنگ روشن (پس‌زمینه کارت‌ها)</span></label>
                <input name="pricing_bg_color_light" type="color"
                       value="{{ \App\Helpers\Configs::get('pricing_bg_color_light' , '#fed7aa') }}">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">رنگ دکمه (دکمه انتخاب پلن)</span></label>
                <input name="pricing_bg_color_button" type="color"
                       value="{{ \App\Helpers\Configs::get('pricing_bg_color_button' , '#fb923c') }}">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">رنگ تخفیف (زمان فعال بودن تخفیف)</span></label>
                <input name="pricing_bg_color_discount" type="color"
                       value="{{ \App\Helpers\Configs::get('pricing_bg_color_discount' , '#ef4444') }}">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">رنگ روشن تخفیف (پس‌زمینه کارت‌ها در حالت تخفیف)</span></label>
                <input name="pricing_bg_color_discount_light" type="color"
                       value="{{ \App\Helpers\Configs::get('pricing_bg_color_discount_light' , '#fecdd3') }}">
            </div>

            <button type="submit"
                    class="group relative h-12 overflow-hidden rounded-md bg-blue-500 px-6 text-neutral-50 transition w-full">
                <span>@lang('ui.apply_changes')</span>
                <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
            </button>
        </form>
    </div>

    @push('onload_scripts')
        <script>
            const inputs = document.querySelectorAll(".ts");

            inputs.forEach((input) => {
                if (input.type === "number") {
                    input.type = "text";
                }

                function formatInput(el) {
                    let value = el.value.replace(/\D/g, "");
                    if (value) {
                        el.value = Number(value).toLocaleString("en-US");
                    }
                }

                input.addEventListener("input", function () {
                    formatInput(this);
                });

                input.addEventListener("click", function () {
                    formatInput(this);
                });

                input.addEventListener("blur", function () {
                    this.value = this.value.replace(/,/g, "");
                });
            });
        </script>
    @endpush

@endsection
