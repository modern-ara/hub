@extends('layout')
@section('dashboard_content')
    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
        <h2>محدودیت‌ها و اعتبار سنجی‌ها</h2>
        <hr class="my-2">
        <form action="{{ route('update_configs') }}" method="post">
            @csrf
            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">حداکثر تعداد آگهی‌های همزمان هر شخص ( برای عدم محدودیت عدد 0 را وارد نمایید )</span></label>
                <input name="active_ads_per_person_simultaneously"
                       value="{{ App\Helpers\Configs::get('active_ads_per_person_simultaneously' , 0) }}"
                       type="number"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>

            <hr class="w-full mx-auto my-12 dark:border-slate-700 border-slate-300">

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">حداقل تعداد کاراکتر عنوان آگهی ( پیشفرض 10 )</span></label>
                <input name="min_ad_title_validation"
                       value="{{ App\Helpers\Configs::get('min_ad_title_validation' , 10) }}"
                       type="number"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">حداکثر تعداد کاراکتر عنوان آگهی ( پیشفرض 70 )</span></label>
                <input name="max_ad_title_validation"
                       value="{{ App\Helpers\Configs::get('max_ad_title_validation' , 70) }}"
                       type="number"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>

            <hr class="w-full mx-auto my-12 dark:border-slate-700 border-slate-300">

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">حداقل تعداد کاراکتر متن آگهی ( پیشفرض 10 )</span></label>
                <input name="min_ad_text_validation"
                       value="{{ App\Helpers\Configs::get('min_ad_text_validation' , 10) }}"
                       type="number"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">حداکثر تعداد کاراکتر متن آگهی ( پیشفرض 30,000 )</span></label>
                <input name="max_ad_text_validation"
                       value="{{ App\Helpers\Configs::get('max_ad_text_validation' , 30000) }}"
                       type="number"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">اجباری بودن متن آگهی</span></label>
                <select id="require_ad_description" name="require_ad_description"
                        class="bg-slate-100 border-slate-300 select select-border-blue dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('require_ad_description' , 1) == '1') selected
                            @endif value="1">اجباری
                    </option>
                    <option @if(\App\Helpers\Configs::get('require_ad_description' , 1) == '0') selected
                            @endif value="0">اختیاری
                    </option>
                    <option @if(\App\Helpers\Configs::get('require_ad_description' , 1) == 'hidden') selected
                            @endif value="hidden">مخفی
                    </option>
                </select>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">اجباری بودن حداقل یک تصویر</span></label>
                <select name="require_ad_image"
                        class="bg-slate-100 border-slate-300 select select-border-blue dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('require_ad_image' , 1) == '1') selected
                            @endif value="1">اجباری
                    </option>
                    <option @if(\App\Helpers\Configs::get('require_ad_image' , 1) == '0') selected
                            @endif value="0">اختیاری
                    </option>
                </select>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">حذف خودکار لینک ها از متن آگهی</span></label>
                <select id="remove_links_from_ad_description" name="remove_links_from_ad_description"
                        class="bg-slate-100 border-slate-300 select select-border-blue dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('remove_links_from_ad_description' , 0) == '0') selected
                            @endif value="0">غیر فعال
                    </option>
                    <option @if(\App\Helpers\Configs::get('remove_links_from_ad_description' , 0) == '1') selected
                            @endif value="1">فعال
                    </option>
                </select>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">حذف خودکار شماره تماس از آگهی</span></label>
                <select id="remove_phone_from_ad_description" name="remove_phone_from_ad_description"
                        class="bg-slate-100 border-slate-300 select select-border-blue dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('remove_phone_from_ad_description' , 0) == '0') selected
                            @endif value="0">غیر فعال
                    </option>
                    <option @if(\App\Helpers\Configs::get('remove_phone_from_ad_description' , 0) == '1') selected
                            @endif value="1">فعال
                    </option>
                </select>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">حذف خودکار آیدی از متن آگهی</span></label>
                <select name="remove_social_id_from_ad_description"
                        class="bg-slate-100 border-slate-300 select select-border-blue dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('remove_social_id_from_ad_description' , 0) == '0') selected
                            @endif value="0">غیر فعال
                    </option>
                    <option @if(\App\Helpers\Configs::get('remove_social_id_from_ad_description' , 0) == '1') selected
                            @endif value="1">فعال
                    </option>
                </select>
            </div>

            <hr class="w-full mx-auto my-12 dark:border-slate-700 border-slate-300">

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">حداکثر تعداد تصاویر آگهی برای کاربران عادی</span></label>
                <input name="ad_images_max_count"
                       value="{{ App\Helpers\Configs::get('ad_images_max_count' , 8) }}"
                       type="number"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">حداکثر تعداد تصاویر آگهی برای کاربران دارای اشتراک</span></label>
                <input name="vip_users_ad_images_max_count"
                       value="{{ App\Helpers\Configs::get('vip_users_ad_images_max_count' , 8) }}"
                       type="number"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>

            <hr class="w-full mx-auto my-12 dark:border-slate-700 border-slate-300">

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">جلوگیری از ثبت آگهی تکراری</span></label>
                <select id="prevent_duplicate_ad_registration" name="prevent_duplicate_ad_registration"
                        class="bg-slate-100 border-slate-300 select select-border-blue dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('prevent_duplicate_ad_registration' , 0) == '0') selected
                            @endif value="0">غیر فعال
                    </option>
                    <option @if(\App\Helpers\Configs::get('prevent_duplicate_ad_registration' , 0) != '0') selected
                            @endif value="1">فعال
                    </option>
                </select>
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
                    با فعال سازی این گزینه اگر عنوان آگهی قبلا ثبت شده باشد کاربر دیگری امکان ثبت همان عنوان آگهی را نخواهد داشت
                </span>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">اجباری بودن قیمت آگهی در دسته بندی های قیمت دار</span></label>
                <select id="require_ad_price" name="require_ad_price"
                        class="bg-slate-100 border-slate-300 select select-border-blue dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('require_ad_price' , 0) == '1') selected
                            @endif value="1">اجباری
                    </option>
                    <option @if(\App\Helpers\Configs::get('require_ad_price' , 0) == '0') selected
                            @endif value="0">اختیاری
                    </option>
                </select>
            </div>

            <button type="submit"
                    class="group relative h-12 overflow-hidden rounded-md bg-blue-500 px-6 text-neutral-50 transition w-full">
                <span>@lang('ui.apply_changes')</span>
                <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
            </button>
        </form>
    </div>
@endsection
