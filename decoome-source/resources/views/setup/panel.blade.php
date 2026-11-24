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
            <h2>@lang('settings.panel_settings_title')</h2>
        </div>
        <hr class="my-4 border-slate-500">
        <form method="post">
            @csrf
            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">@lang('settings.maintenance_mode')</span></label>
                <select id="maintain_mode" name="maintain_mode"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if($maintain_mode == '0') selected @endif value="0">@lang('settings.inactive')</option>
                    <option @if($maintain_mode == '1') selected @endif value="1">@lang('settings.active')</option>
                </select>
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('settings.maintenance_mode_note')</span>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">@lang('settings.site_name')</span></label>
                <input name="site_name" value="{{ old('site_name') ?? App\Helpers\Configs::get('site_name') }}"
                       type="text"
                       required
                       placeholder="@lang('settings.site_name_placeholder')"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.site_slogan')</span></label>
                <input name="site_slogan" value="{{ old('site_slogan') ?? App\Helpers\Configs::get('site_slogan') }}"
                       type="text" placeholder="@lang('settings.site_slogan_placeholder')"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('settings.site_slogan_note')</span>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">
                        ایمیل مدیریت
                    </span></label>
                <input name="admin_email" value="{{ old('admin_email') ?? App\Helpers\Configs::get('admin_email') }}"
                       type="text" placeholder="ایمیل ادمین"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
                    اطلاع رسانی‌های مهم به این ایمیل ارسال خواهد شد، از ایمیل واقعی و در دسترس استفاده نمایید
                </span>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">متن کپی رایت</span></label>
                <input name="copyright_text"
                       value="{{ old('copyright_text') ?? App\Helpers\Configs::get('copyright_text' , null) }}"
                       type="text" placeholder="متن کپی رایت"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">متن کپی رایت در انتهای صفحه نمایش داده خواهد شد</span>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">بازدید‌های سایت</span></label>
                <input name="views" value="{{ old('views') ?? App\Helpers\Configs::get('views') }}"
                       type="number" placeholder="بازدید‌های سایت"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">آمار بازدید در سایدبار را می‌توانید تنظیم کنید</span>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">کد اینماد</span></label>
                <textarea
                    value="{{ old('enamad_html') ?? App\Helpers\Configs::get('enamad_html') }}"
                    type="text"
                    style="direction: ltr ; height: 200px ; text-align: left"
                    name="enamad_html"
                    placeholder="کد html اینماد را کامل اینجا وارد نمایید"
                    class="w-full bg-white border-slate-300 dark:border-0 input input-bordered dark:bg-gray-800 dark:text-white text-left">{{ old('enamad_html') ?? App\Helpers\Configs::get('enamad_html') }}</textarea>
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">توجه : اگر اینماد خود را تازه دریافت کرده اید، ممکن هست در چند هفته اول اینماد شما نشان داده نشود، این مشکل از سمت اینماد بوده و پس از چند هفته از دریافت اینماد، نشان داده خواهد شد</span>
            </div>


            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">کد لایسنس</span></label>
                <input id="licence_key" name="licence_key"
                       value="{{ old('licence_key') ?? App\Helpers\Configs::get('licence_key') }}"
                       type="text" placeholder="@lang('validation.attributes.licence_key')"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">کد لایسنس مربوط به این دامنه را وارد نمایید، پس از ثبت تغییرات کد لایسنس بررسی خواهد شد</span>
            </div>

            <hr class="my-8">

            {{--
            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">دریافت بروز رسانی‌های آزمایشی</span></label>
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">بروز رسانی‌های آزمایشی برای کاربرانی می‌باشد که می‌خواهند زودتر از سایر کاربران بروز رسانی‌ها را دریافت نمایند، این بروز رسانی‌ها ممکن است دارای مشکلاتی باشند، مسئولیت فعال سازی بر عهده شما می‌باشد</span>
                <select id="get_beta_updates" name="get_beta_updates"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('get_beta_updates' , 0) == '0') selected
                            @endif value="0">غیر فعال
                    </option>
                    <option @if(\App\Helpers\Configs::get('get_beta_updates' , 0) != '0') selected
                            @endif value="1">فعال
                    </option>
                    <span
                        class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">در صورت غیر فعال سازی این گزینه، ویژگی ثبت و نمایش موقعیت مکانی به طور کامل غیر فعال خواهد شد</span>
                </select>
            </div>
            --}}


            <button type="submit"
                    class="group relative h-12 overflow-hidden rounded-md bg-blue-500 px-6 text-neutral-50 transition w-full">
                <span>@lang('ui.apply_changes')</span>
                <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
            </button>
        </form>
    </div>
@endsection
