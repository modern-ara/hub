<head>
    <title>
        Welcome
    </title>
    @include('layouts.default_meta_tags')
    @yield('head')
    @livewireStyles
</head>

<body class="bg-slate-100 text-sm dark:bg-gray-800">
<div
    class="relative flex justify-center items-center min-h-screen bg-gray-100 dark:bg-gray-800">
    <div
        class="px-6 py-4 bg-white dark:bg-slate-700 from-gray-700/50 via-transparent rounded-lg shadow-2xl shadow-gray-500/20 items-center focus:outline focus:outline-2 focus:outline-red-500 w-[90%] sm:w-[80%] md:min-w-[70%] lg:min-w-[50%] text-center">
        <div class="font-medium">

            <p class="text-neutral-700 dark:text-white mb-4">
                نصب با موفقیت انجام شد
            </p>

            <hr class="my-4 w-[80%] mx-auto opacity-50">

            <div class="dark:text-white">
                لینک ورود اضطراری :
                این لینک را در اختیار کسی قرار ندهید، با این لینک در صورت بروز مشکل برای سرویس‌های پیامکی امکان ورود
                بدون نیاز به رمز عبور و پیامک را
                خواهید داشت ! این لینک را در مکانی امن ذخیره نمایید
                <span class="bg-gray-800 text-green-300 py-1 px-2 rounded ms-auto block text-left mt-2 text-sm"
                      style="font-family: Arial,serif;direction: ltr;line-break:anywhere">{{ $emergency_login_route }}</span>
            </div>

            <hr class="my-4 w-[80%] mx-auto opacity-50">

            <h2>
                کلید رمزنگاری اطلاعات : این کلید را در مکانی امن ذخیره نمایید
            </h2>
            <span class="bg-gray-800 text-green-300 py-1 px-2 rounded ms-auto block text-left mt-2 text-center"
                  style="font-family: Arial,serif;direction: ltr;line-break:anywhere">{{ env('APP_KEY') ?? Config::get('app.key') }}</span>

            <hr class="my-4 w-[80%] mx-auto opacity-50">

            <div class="flex flex-col md:flex-row gap-2 text-white mt-4">

                <a href="{{ $emergency_login_route }}&route=settings" target="_blank"
                   class="w-full bg-blue-500 p-2 rounded-lg">
                    تنظیمات
                </a>

                <a href="{{ $emergency_login_route }}&route=home" target="_blank"
                   class="w-full bg-blue-500 p-2 rounded-lg">
                    صفحه اصلی
                </a>

            </div>

        </div>

        <script>
            switch_theme();
        </script>

    </div>
</div>