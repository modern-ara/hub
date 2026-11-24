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
            @if ($errors->any())
                <div
                    class="bg-rose-300 text-rose-800 px-2 mb-4 md:mb-6 text-center py-4 rounded-2xl   text-sm">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="size-6 inline stroke-current " fill="none"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0M3.124 7.5A8.969 8.969 0 015.292 3m13.416 0a8.969 8.969 0 012.168 4.5"/>
                    </svg>
                    <hr class="my-2">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li class="mb-1">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <p class="bg-green-500/10 text-green-800 rounded p-2 mt-2">
                حساب کاربری ادمین با این شناسه کاربری ساخته خواهد شد و به عنوان مدیر کل به تمام بخش‌ها دسترسی خواهد داشت
            </p>
            <form method="post" class="mt-4 mb-0" action="{{ route('init') }}">
                @csrf
                <div class="mb-2">
                    <label class="text-right me-auto">@lang('user.full_name')</label>
                    <input name="full_name" type="text" placeholder="@lang('user.full_name')"
                           value="{{old('name')}}"
                           class="w-full border-slate-300  bg-slate-100 input input-bordered   text-center mt-2"/>
                </div>

                <div class="mb-2">
                    <label class="text-right me-auto">@lang('user.phone')</label>
                    <input maxlength="11" id="phone" name="phone" type="text" placeholder="@lang('user.phone')"
                           value="{{old('phone')}}"
                           class="w-full border-slate-300 bg-slate-100  input input-bordered   text-center mt-2"/>
                </div>

                @if(\Nwidart\Modules\Facades\Module::find('Listing'))
                    <div class="w-full form-control mb-4">
                        <label class="label">
                            <span class="label-text ">وارد کردن اطلاعات پیشفرض</span>
                        </label>
                        <select id="imports" name="imports"
                                class="border-slate-300 bg-slate-100 select select-bordered   ">
                            <option value="default" selected>دسته بندی‌ها،استان‌ها،شهر‌ها و محله‌ها</option>
                            <option value="categories">فقط دسته بندی‌ها</option>
                            <option value="cities">فقط شهر‌ها و محله‌ها</option>
                            <option value="none">هیچ کدام</option>
                        </select>
                    </div>
                @endif

                <hr class="my-2">

                <div class="mb-2">
                    <label class="text-right me-auto">@lang('settings.licence_key')</label>
                    <input name="zhaket_licence" type="text" placeholder="لایسنس خرید خود را اینجا وارد نمایید"
                           value="{{old('zhaket_licence')}}"
                           class="w-full border-slate-300  bg-slate-100 input input-bordered   text-center mt-2"/>
                </div>

                <div
                    class="bg-slate-100/30  p-2 rounded-lg text-sm font-light my-2 block">
                    در صورتی که قصد تست در این دامنه را دارید، در قسمت لایسنس چیزی ننویسید
                </div>

                <button type="submit"
                        class="  text-white mt-2 me-2 ms-auto bg-blue-500 px-3 py-2 rounded w-full">
                    مرحله بعد
                </button>
            </form>
            @vite('resources/js/app.js')
        </div>
    </div>
</div>
</body>
