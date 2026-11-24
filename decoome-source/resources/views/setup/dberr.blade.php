<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light dark">
    <meta name="google" content="notranslate"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/vendor.css', 'resources/css/components.css', 'resources/css/app.css'])
</head>
<body style="direction: rtl"
      class="relative justify-center items-center min-h-screen bg-gray-100   text-sm">
<div
    class="relative flex justify-center items-center min-h-screen bg-gray-100  ">
    <div class="w-full sm:w-3/4 xl:w-1/2 mx-auto p-2">
        <img src="https://www.zhaket.com/_next/static/media/zhk-dark-logo.ab40b3b1.svg" class="mx-auto h-16 mb-6">
        <div
            class="px-6 py-4 bg-white from-gray-700/50 via-transparent rounded-lg shadow-2xl shadow-gray-500/20 items-center focus:outline focus:outline-2 focus:outline-red-500">
            <p class="bg-green-500/10 text-green-800 rounded p-2 mt-2 text-right text-sm">
                جهت شروع نصب اطلاعات دیتابیس را وارد نمایید. 
                <br>
                ممکن است در اولین تلاش، خطا دریافت نمایید، در صورت دریافت خطای 419 آدرس را بررسی نمایید تا با https
                بازشده باشد
            </p>

            @if(request()->err)
                <div class="bg-rose-200 text-rose-800 my-2 py-2 text-center text-sm">
                    خطا در اتصال به دیتابیس
                    {{ request()->err }}
                </div>
            @endif

            <form action="{{route('db-init')}}" method="post" class="mt-4 mb-0">
                @csrf

                <div class="mb-2">
                    <label class="text-right me-auto">نام دیتابیس ( از کاراکتر # استفاده نکنید )</label>
                    <input style="direction: ltr" name="db_name" type="text" placeholder="Database Name"
                           value="{{old('db_name') ?? env('DB_DATABASE')}}"
                           class="w-full border-slate-300  bg-slate-100 input input-bordered   text-center mt-2"/>
                </div>

                <div class="mb-2">
                    <label class="text-right me-auto">نام کاربری دیتابیس ( از کاراکتر # استفاده نکنید )</label>
                    <input style="direction: ltr" name="db_user" type="text" placeholder="User Name"
                           value="{{ env('DB_USERNAME') }}"
                           class="w-full border-slate-300  bg-slate-100 input input-bordered   text-center mt-2"/>
                </div>

                <div class="mb-2">
                    <label class="text-right me-auto">رمز عبور دیتابیس ( از کاراکتر # استفاده نکنید )</label>
                    <input style="direction: ltr" name="db_password" type="text" placeholder="User Password"
                           value="{{ env('DB_PASSWORD') }}"
                           class="w-full border-slate-300  bg-slate-100 input input-bordered   text-center mt-2"/>
                </div>

                <div class="mb-2">
                    <label class="text-right me-auto">آدرس سایت</label>
                    <input style="direction: ltr" name="app_url" type="text" placeholder="site url"
                           value="{{ 'https://' . $_SERVER['SERVER_NAME'] }}"
                           class="w-full border-slate-300  bg-slate-100 input input-bordered   text-center mt-2"/>
                </div>

                <button type="submit"
                        class=" text-white mt-2 me-2 ms-auto bg-blue-500  px-3 py-2 rounded w-full">
                    مرحله
                    بعد
                </button>
            </form>
        </div>
    </div>
</div>
</body>
