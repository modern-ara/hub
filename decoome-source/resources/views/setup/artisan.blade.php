@extends('layout')
@section('dashboard_content')
    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
        <form method="post" style="direction: ltr !important;">
            @csrf
            <label for="command">Artisan command</label>
            <input type="text" style="direction: ltr !important;" name="command" id="command"
                   value="{{ request()->command ?? old('command') }}"
                   class="bg-gray-800 text-green-400 font-bold block w-full rounded-lg p-4">
            <button type="submit"
                    class="px-3 py-2 mt-2 ms-auto text-white w-full bg-rose-600 dark:bg-rose-800 rounded-lg">اجرا
            </button>
        </form>

        <div class="text-rose-500 p-2 rounded-md text-sm my-2 font-semibold">
            هشدار جدی : در صورتی که آشنایی با این بخش ندارید، هیچ کدی را جز کد‌های آماده اجرا نکنید !
            <br>
            توصیه می‌شود قبل از وارد کردن هر کدی در این بخش از دیتابیس خود نسخه پشتیبان تهیه کنید
        </div>
    </div>

    <div
        class="bg-white mt-4 rounded-2xl p-4 text-sm font-medium flex-col flex gap-4 dark:bg-slate-900 container mx-auto">
        <h2 class="text-lg font-semibold mb-4">دستورات آماده</h2>

        <h3 class="text-blue-500 dark:text-blue-600 font-semibold textarea-md">آگهی‌ها</h3>
        <div class="mb-4">
            <span class="w-full p-1 rounded block">
                حذف لینک‌های ثبت شده در توضیحات آگهی‌ها از آگهی‌های ثبت شده در دو ماه اخیر
        </span>
            <span style="direction: ltr !important;"
                  class="bg-slate-100 w-full p-1 rounded text-left block dark:bg-gray-800">
            app:delete_links_from_ads
        </span>
        </div>

        <div class="mb-4">
            <span class="w-full p-1 rounded block">
                حذف پوشه‌ها و تصاویر آگهی‌های حذف شده ( حذف پوشه‌ها و تصاویر اضافه به صورت خودکار انجام می‌شود و نیازی به اجرای مداوم این دستور نمی‌باشد )
        </span>
            <span style="direction: ltr !important;"
                  class="bg-slate-100 w-full p-1 rounded text-left block dark:bg-gray-800">
            app:remove_unused_images
        </span>
        </div>

        <h3 class="text-blue-500 dark:text-blue-600 font-semibold textarea-md">لایک‌ها</h3>
        <div class="mb-4">
            <span class="w-full p-1 rounded block">
                لایک تمام آگهی‌ها ( هر آگهی رندوم 0 الی 30 لایک )
        </span>
            <span style="direction: ltr !important;"
                  class="bg-slate-100 w-full p-1 rounded text-left block dark:bg-gray-800">
            app:like_ads
        </span>
        </div>
        <div class="mb-4">
            <span class="w-full p-1 rounded block">
                حذف تمام لایک‌ها
        </span>
            <span style="direction: ltr !important;"
                  class="bg-slate-100 w-full p-1 rounded text-left block dark:bg-gray-800">
            app:reset_likes
        </span>
        </div>

        <hr class="mt-4">
        <h3 class="text-blue-500 dark:text-blue-600 font-semibold textarea-md">دیتابیس و ورودی‌ها</h3>

        <div class="mb-4">
            <span class="w-full p-1 rounded block">
                تبدیل تمامی آگهی‌ها به آگهی دائمی
        </span>
            <span style="direction: ltr !important;"
                  class="bg-slate-100 w-full p-1 rounded text-left block dark:bg-gray-800">
            app:convert_all_ads_to_permanent
        </span>
        </div>


        <div class="mb-4">
            <span class="w-full p-1 rounded block">
                ایمپورت دسته  بندی‌های پیشفرض ( جهت جلوگیری از تداخل، قبل از اجرا تمام دسته بندی‌های فعلی را حذف کنید )
        </span>
            <span style="direction: ltr !important;"
                  class="bg-slate-100 w-full p-1 rounded text-left block dark:bg-gray-800">
            app:import_default_categories
        </span>
        </div>

        <div class="mb-4">
            <span class="w-full p-1 rounded block">
                ایمپورت استان‌ها، شهر‌ها و محله‌های ایران
        </span>
            <span style="direction: ltr !important;"
                  class="bg-slate-100 w-full p-1 rounded text-left block dark:bg-gray-800">
            app:import_iran_cities
        </span>
        </div>

        <div class="mb-4">
            <span class="w-full p-1 rounded block">
                ایمپورت محله‌ها برای شهرهای تهران، شیراز، رشت، اصفهان، قم، مشهد، کرج، اهواز
        </span>
            <span style="direction: ltr !important;"
                  class="bg-slate-100 w-full p-1 rounded text-left block dark:bg-gray-800">
            app:import_iran_cities
        </span>
        </div>

        <hr class="mt-4">
        <h3 class="text-blue-500 dark:text-blue-600 font-semibold textarea-md">امنیتی</h3>
        <div class="mb-4">
            <span class="w-full p-1 rounded block">
                تغییر لینک ورود اضطراری
        </span>
            <span style="direction: ltr !important;"
                  class="bg-slate-100 w-full p-1 rounded text-left block dark:bg-gray-800">
            app:regenerate_auth_token
        </span>
        </div>

        @if(!\App\Helpers\Configs::get('Agency_mode' , 0))
            <hr class="mt-4">
            <h3 class="text-blue-500 dark:text-blue-600 font-semibold textarea-md">سایر</h3>
            <div class="mb-4">
            <span class="w-full p-1 rounded block">
                فعال سازی حالت Agency
                <p class="opacity-50">
                    اگر شما یک شرکت طراحی و اجرای سایت می‌باشید می‌توانید با اجرای دستور زیر بروز رسانی آنلاین، تنظیمات artisan و بخش‌های غیر ضروری را از دید مشتری خارج نمایید، پس از فعال سازی این دستور امکان بروزرسانی آنلاین برای سایت شما غیرفعال خواهد شد و دستورات Artisan فقط از طریق آدرس همین صفحه در دسترس خواهد بود
                </p>
        </span>
                <span style="direction: ltr !important;"
                      class="bg-slate-100 w-full p-1 rounded text-left block dark:bg-gray-800">
            app:enable_agency_mode
        </span>
            </div>
        @else
            <hr class="mt-4">
            <h3 class="text-blue-500 dark:text-blue-600 font-semibold textarea-md">سایر</h3>
            <div class="mb-4">
            <span class="w-full p-1 rounded block">
                غیرفعال سازی حالت Agency
                <p class="opacity-50">
                    با غیرفعال سازی حالت Agency تمام موارد غیرفعال شده فعال خواهد شد
                </p>
        </span>
                <span style="direction: ltr !important;"
                      class="bg-slate-100 w-full p-1 rounded text-left block dark:bg-gray-800">
            app:disable_agency_mode
        </span>
            </div>
        @endif
    </div>

@endsection
