@extends('layout')
@section('dashboard_content')
    <script src="/assets/js/num2persian-min.js?v={{\App\Helpers\Configs::get('ASSETS_VERSION')}}"></script>
    <link href="/assets/css/quill.snow.css"
          rel="stylesheet"/>
    <script src="/assets/js/quill.js"></script>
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
            <h2>تنظیمات فروشگاه</h2>
        </div>
        <hr class="my-4 border-slate-500">
        <form method="post" action="{{ route('update_configs') }}">
            @csrf
            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text"> قابلیت فروشگاه</span></label>
                <select id="shop_module" name="shop_module"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('shop_module' , 0) == '0') selected
                            @endif value="0">غیر فعال
                    </option>
                    <option @if(\App\Helpers\Configs::get('shop_module' , 0) != '0') selected
                            @endif value="1">فعال
                    </option>
                </select>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">نمایش پروفایل کاربران عادی در صورت نداشتن فروشگاه</span></label>
                <select id="show_users_profile" name="show_users_profile"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('show_users_profile' , 0) == '0') selected
                            @endif value="0">غیر فعال
                    </option>
                    <option @if(\App\Helpers\Configs::get('show_users_profile' , 0) != '0') selected
                            @endif value="1">فعال
                    </option>
                </select>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">اجازه ایجاد فروشگاه</span></label>
                <select id="allow_users_to_create_shop" name="allow_users_to_create_shop"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('allow_users_to_create_shop' , 0) == '0') selected
                            @endif value="0">غیر فعال
                    </option>
                    <option @if(\App\Helpers\Configs::get('allow_users_to_create_shop' , 0) != '0') selected
                            @endif value="1">فعال
                    </option>
                </select>
            </div>

            {{--
            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">هزینه ایجاد فروشگاه</span></label>
                <input x-init="get_register_shop_price()" id="register_shop_price" name="register_shop_price"
                       value="{{ App\Helpers\Configs::get('register_shop_price' , 0) }}"
                       type="number"
                       placeholder="هزینه ایجاد فروشگاه"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                <span id="register_shop_price_label" class="mt-4 text-xs"></span>
            </div>
            --}}

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">متن دعوت کاربر به ایجاد فروشگاه</span></label>
                <textarea id="shop_register_message" name="shop_register_message" style="min-height: 200px"
                          type="text"
                          value="{{ App\Helpers\Configs::get('shop_register_message' , __('ui.register_your_shop_to_allow_use_services')) }}"
                          placeholder="{{App\Helpers\Configs::get('shop_register_message' , __('ui.register_your_shop_to_allow_use_services'))}}"
                          class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200"
                >{{App\Helpers\Configs::get('shop_register_message' , __('ui.register_your_shop_to_allow_use_services'))}}</textarea>
            </div>

            <script>
                function get_register_shop_price() {
                    if (document.getElementById('register_shop_price').value !== '') {
                        document.getElementById('register_shop_price_label').textContent = (document.getElementById('register_shop_price').value.num2persian()) +
                            ' تومان';
                        document.getElementById('register_shop_price_label').style.display = 'block';
                    } else {
                        document.getElementById('register_shop_price_label').style.display = 'none';
                    }
                }

                document.getElementById('register_shop_price').onkeyup = function () {
                    get_register_shop_price();
                };
            </script>

            {{--

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">اجازه ایجاد فروشگاه</span></label>
                <span class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">کد‌هایی که اینجا وارد میکنید داخل تگ head قرار میگیرد، تگ‌های سرچ کنسول و گوگل آنالیتیکس را اینجا می‌توانید استفاده کنید</span>
                <textarea style="direction: ltr;height: 300px" id="custom_head_content"
                          name="allow_users_to_create_shop"
                          class="w-full h-72 bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-gray-800 dark:text-white"
                          placeholder="Custom head Content">{{ App\Helpers\Configs::get('allow_users_to_create_shop') }}</textarea>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                            class="dark:text-white label-text">متن meta description صفحه اصلی</span></label>
                <input id="meta_description" name="meta_description"
                       value="{{ App\Helpers\Configs::get('meta_description') }}"
                       type="text"
                       placeholder="meta description"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>

            <span class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">جهت جلوگیری از حملات DDOS به نقشه سایت و جلوگیری از کاهش سرعت سایت، فایل
                sitemap.xml به
                صورت فایل ساخته می‌شود و داینامیک نمی‌باشد و هر چند ساعت یکبار بروزرسانی میگردد </span>


            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">کد meta وریفای گوگل</span></label>
                <input id="google_verify_meta_tag" name="google_verify_meta_tag"
                       value="{{ App\Helpers\Configs::get('google_verify_meta_tag') }}"
                       type="text" placeholder="<meta ................. />"
                       style="direction: ltr"
                       class="w-full bg-white border-slate-300 dark:border-0 input input-bordered dark:bg-gray-800 dark:text-white text-left">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                            class="dark:text-white label-text">ایجاد خودکار ریدایرکت از لینک آگهی حذف شده به دسته بندی همان آگهی</span></label>
                <span class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">با فعال بودن این گزینه، در صورت حذف آگهی، صفحه آگهی به دسته بندی همان آگهی به مدت 6 ماه ریدایرکت خواهد شد</span>
                <select id="create_deleted_ads_redirect" name="create_deleted_ads_redirect"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('create_deleted_ads_redirect' , 0) == '0') selected
                            @endif value="0">غیر فعال
                    </option>
                    <option @if(\App\Helpers\Configs::get('create_deleted_ads_redirect' , 0) != '0') selected
                            @endif value="1">فعال
                    </option>
                </select>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                            class="dark:text-white label-text">محتوای صفحه اصلی ( زیر آگهی‌ها )</span></label>
                <textarea id="HomePageContent" name="HomePageContent"
                          value="{!! \App\Helpers\Configs::get('HomePageContent') !!}"
                          type="text"
                          style="direction: rtl ; height: 200px ;display: none !important;"
                          class="hidden w-full bg-white border-slate-300 dark:border-0 input input-bordered dark:bg-gray-800 dark:text-white text-left">{!! \App\Helpers\Configs::get('HomePageContent') !!}</textarea>
            </div>

            <div id="editor" class="dark:bg-gray-800">
                {!! \App\Helpers\Configs::get('HomePageContent') !!}
            </div>

            <script>

                const quill = new Quill('#editor', {
                    theme: 'snow'
                });


                if (typeof (quill) !== 'object') {
                    location.reload();
                }


                function changeContent() {
                    var delta = quill.getContents();
                    document.getElementById("seoContent").value = quill.root.innerHTML;
                    document.getElementById("seoContent").dispatchEvent(new Event('input'));
                }

            </script>


            <div class="w-full form-control mb-4">
                <label class="label"><span
                            class="dark:text-white label-text">پیشوند پیشفرض title آگهی‌ها ( اختیاری )</span></label>
                <input id="default_ads_title_prefix" name="default_ads_title_prefix"
                       value="{{ App\Helpers\Configs::get('default_ads_title_prefix' , null) }}"
                       type="text"
                       placeholder="پیشوند پیشفرض آگهی‌ها"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                            class="dark:text-white label-text">پسوند پیشفرض title آگهی‌ها ( اختیاری )</span></label>
                <input id="default_ads_title_extension" name="default_ads_title_extension"
                       value="{{ App\Helpers\Configs::get('default_ads_title_extension' , null) }}"
                       type="text"
                       placeholder="پیشوند پیشفرض آگهی‌ها"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                            class="dark:text-white label-text">پیشوند پیشفرض description آگهی‌ها ( اختیاری )</span></label>
                <input id="default_ads_description_prefix" name="default_ads_description_prefix"
                       value="{{ App\Helpers\Configs::get('default_ads_description_prefix' , null) }}"
                       type="text"
                       placeholder="پیشوند پیشفرض آگهی‌ها"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                            class="dark:text-white label-text">پسوند پیشفرض description آگهی‌ها ( اختیاری )</span></label>
                <input id="default_ads_description_extension" name="default_ads_description_extension"
                       value="{{ App\Helpers\Configs::get('default_ads_description_extension' , null) }}"
                       type="text"
                       placeholder="پیشوند پیشفرض آگهی‌ها"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>

            <style>
                .ql-picker-label svg {
                    margin-right: -20px;
                }

                .ql-editor,
                .ql-editor * {
                    text-align: right;
                    direction: rtl;
                }

                #HomePageContent {
                    display: none !important;
                }

            </style>
            --}}

            <button type="submit"
                    class="group relative h-12 overflow-hidden rounded-md bg-blue-500 px-6 text-neutral-50 transition w-full">
                <span>@lang('ui.apply_changes')</span>
                <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
            </button>
        </form>
    </div>
@endsection
