@extends('layout')
@section('dashboard_content')
    <script
        src="/assets/vendor/tinymce/tinymce.min.js"></script>
    <script src="/assets/vendor/tinymce/langs/fa.js"></script>

    <div
        class="border-2 border-blue-200 dark:bg-slate-900 bg-white mb-4 p-2 text-center rounded-2xl text-blue-600 dark:text-blue-500 container mx-auto text-sm font-medium shadow-sm shadow-blue-500 dark:border-blue-800">
        <span class="dark:text-white text-neutral-900">
            نقشه سایت ( SiteMap )
        </span>
        <br>
        <span
            class="dark:bg-gray-800 bg-slate-100 dark:text-blue-300  text-blue-800 py-1 px-2 rounded ms-auto block text-left mt-2 text-sm"
            style="font-family: Arial,serif;direction: ltr;line-break:anywhere">
                    {{ 'https://' . $_SERVER['SERVER_NAME'] . '/sitemap.xml'}}
                </span>
        <span
            class="dark:bg-gray-800 bg-slate-100 dark:text-blue-300  text-blue-800 py-1 px-2 rounded ms-auto block text-left mt-2 text-sm"
            style="font-family: Arial,serif;direction: ltr;line-break:anywhere">
                    {{ 'https://' . $_SERVER['SERVER_NAME'] . '/sitemap/ads.xml'}}
                </span>
        <span
            class="dark:bg-gray-800 bg-slate-100 dark:text-blue-300  text-blue-800 py-1 px-2 rounded ms-auto block text-left mt-2 text-sm"
            style="font-family: Arial,serif;direction: ltr;line-break:anywhere">
                    {{ 'https://' . $_SERVER['SERVER_NAME'] . '/sitemap/categories.xml'}}
                </span>

        @if(\App\Helpers\Configs::get('Tags_module' , 0))
            <span
                class="dark:bg-gray-800 bg-slate-100 dark:text-blue-300  text-blue-800 py-1 px-2 rounded ms-auto block text-left mt-2 text-sm"
                style="font-family: Arial,serif;direction: ltr;line-break:anywhere">
                    {{ 'https://' . $_SERVER['SERVER_NAME'] . '/sitemap/tags.xml'}}
                </span>
        @endif

        <span class="text-right mt-2 block text-xs">
                    نقشه سایت به طور خودکار در ساعات مختلف بروزرسانی خواهد شد، ساختار نقشه سایت بر اساس استاندارد Sitemaps 0.9 می‌باشد و بجای ادغام تمامی فایل‌ها در یک فایل، هر فایل به صورت جداگانه ایجاد شده و در فایل نقشه اصلی به آن‌ها ارجاع شده است و با ثبت نقشه سایت اصلی ( لینک اول ) سایر لینک‌ها به طور خودکار برای موتور جستجو در دسترس خواهد بود
                </span>
    </div>

    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
        <h2>تنظیمات سئو</h2>
        <hr class="my-2">
        <form method="post" action="{{ route('update_configs') }}">
            @csrf

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">تگ‌های سفارشی در head</span></label>
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
                    کد‌هایی که اینجا وارد میکنید داخل تگ head قرار میگیرد، تگ سرچ کنسول را اینجا می‌توانید استفاده کنید
                </span>
                <textarea style="direction: ltr;height: 300px" id="custom_head_content" name="custom_head_content"
                          class="w-full h-72 bg-slate-100 border-slate-300 dark:border-0 input input-bordeblue dark:bg-gray-800 dark:text-white"
                          placeholder="Custom head Content">{{ App\Helpers\Configs::get('custom_head_content') }}</textarea>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">تگ‌های سفارشی در انتهای صفحه ( مناسب اسکریپت آنالیتیکس گوگل )</span></label>
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
                    کد‌هایی که اینجا وارد میکنید در انتهای تگ body قرار میگیرد، تگ گوگل آنالیتیکس را اینجا می‌توانید استفاده کنید
                </span>
                <textarea style="direction: ltr;height: 300px" id="custom_footer_content" name="custom_footer_content"
                          class="w-full h-72 bg-slate-100 border-slate-300 dark:border-0 input input-bordeblue dark:bg-gray-800 dark:text-white"
                          placeholder="Custom footer Content">{{ App\Helpers\Configs::get('custom_footer_content') }}</textarea>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">title صفحه اصلی</span></label>
                <input id="home_title" name="home_title"
                       value="{{ App\Helpers\Configs::get('home_title') }}"
                       type="text"
                       placeholder="title صفحه اصلی"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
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

            <span
                class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">جهت جلوگیری از حملات DDOS به نقشه سایت و جلوگیری از کاهش سرعت سایت، فایل
                sitemap.xml به
                صورت فایل ساخته می‌شود و داینامیک نمی‌باشد و هر چند ساعت یکبار بروزرسانی میگردد </span>


            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">کد meta وریفای گوگل</span></label>
                <input id="google_verify_meta_tag" name="google_verify_meta_tag"
                       value="{{ App\Helpers\Configs::get('google_verify_meta_tag') }}"
                       type="text" placeholder="<meta ................. />"
                       style="direction: ltr"
                       class="w-full bg-white border-slate-300 dark:border-0 input input-bordeblue dark:bg-gray-800 dark:text-white text-left">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">ایجاد خودکار ریدایرکت از لینک آگهی حذف شده به دسته بندی همان آگهی</span></label>
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">با فعال بودن این گزینه، در صورت حذف آگهی، صفحه آگهی به دسته بندی همان آگهی به مدت 6 ماه ریدایرکت خواهد شد</span>
                <select id="create_deleted_ads_redirect" name="create_deleted_ads_redirect"
                        class="bg-slate-100 border-slate-300 select select-bordeblue dark:bg-gray-800 dark:text-white dark:border-0">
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
                          value="{!! \App\Helpers\Configs::get('HomePageContent' , '') !!}"
                          type="text"
                          style="direction: rtl ; height: 200px ;display: none !important;"
                          class="hidden w-full bg-white border-slate-300 dark:border-0 input input-bordeblue dark:bg-gray-800 dark:text-white text-left">{!! \App\Helpers\Configs::get('HomePageContent' , '') !!}</textarea>
            </div>

            <textarea wire:model="content"
                      id="my-editor">{!! \App\Helpers\Configs::get('HomePageContent') !!}</textarea>

            @if(\App\Helpers\Configs::get('use_cdn_for_assets' , 0))
                <script>
                    tinymce.init({
                        selector: '#my-editor',
                        plugins: 'lists link image table code directionality',
                        toolbar: 'undo redo | styles | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | ltr rtl | link image table | code',
                        directionality: 'rtl',
                        height: 300,
                        language: 'fa',
                        content_css: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/custom-content.css',
                        relative_urls: false,
                        remove_script_host: false,
                        convert_urls: true
                    });
                </script>
            @else
                <script>
                    tinymce.init({
                        selector: '#my-editor',
                        plugins: 'lists link image table code directionality',
                        toolbar: 'undo redo | styles | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | ltr rtl | link image table | code',
                        directionality: 'rtl',
                        height: 300,
                        language: 'fa',
                        content_css: '/assets/vendor/tinymce/custom-content.css',
                        relative_urls: false,
                        remove_script_host: false,
                        convert_urls: true
                    });
                </script>
            @endif

            <script>
                function changeContent() {
                    let content = tinymce.get('my-editor').getContent();
                    document.getElementById("HomePageContent").value = content;
                    document.getElementById("HomePageContent").dispatchEvent(new Event('input'));
                }

            </script>

            <style>
                .ql-picker-label svg {
                    margin-right: -20px;
                }


                .ql-editor,
                .ql-editor * {
                    text-align: right;
                    direction: rtl;
                }


                .ql-picker-label svg {
                    height: 20px;
                }


            </style>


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
                        class="dark:text-white label-text">تبدیل پاراگراف‌های زیر 10 کلمه به h2 در داخل متن آگهی‌ها</span></label>
                <select id="convertShortLinesToH2" name="convertShortLinesToH2"
                        class="bg-slate-100 border-slate-300 select select-border-blue dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('convertShortLinesToH2' , 0) == '0') selected
                            @endif value="0">غیر فعال
                    </option>
                    <option @if(\App\Helpers\Configs::get('convertShortLinesToH2' , 0) != '0') selected
                            @endif value="1">فعال
                    </option>
                </select>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">استفاده از CDN برای فایل های JS / CSS عمومی ( ادیتور و ... )</span></label>
                <select id="use_cdn_for_assets" name="use_cdn_for_assets"
                        class="bg-slate-100 border-slate-300 select select-border-blue dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('use_cdn_for_assets' , 0) == '0') selected
                            @endif value="0">غیر فعال
                    </option>
                    <option @if(\App\Helpers\Configs::get('use_cdn_for_assets' , 0) != '0') selected
                            @endif value="1">فعال
                    </option>
                </select>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">ریدایرکت تمام صفحات 404 به صفحه اصلی</span></label>
                <select id="redirectAllNotFoundsToHome" name="redirectAllNotFoundsToHome"
                        class="bg-slate-100 border-slate-300 select select-border-blue dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('redirectAllNotFoundsToHome' , 0) == '0') selected
                            @endif value="0">غیر فعال
                    </option>
                    <option @if(\App\Helpers\Configs::get('redirectAllNotFoundsToHome' , 0) != '0') selected
                            @endif value="1">فعال
                    </option>
                </select>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">محدودیت کاراکتر اسلاگ آگهی</span></label>
                <input name="MAX_SLUG_LENGTH"
                       value="{{ \App\Helpers\Configs::get('MAX_SLUG_LENGTH' , 70)}}" type="number"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8"
                       autocomplete="off">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">ساختار Slug آگهی ها</span></label>
                <select name="AdsSlugType"
                        class="bg-slate-100 border-slate-300 select select-border-blue dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('AdsSlugType' , 'sluggable') == 'sluggable') selected
                            @endif value="sluggable">خودکار از عنوان آگهی - مثال : (
                        {{  Illuminate\Support\Str::random(4) . '-' .  Illuminate\Support\Str::slug(\App\Helpers\Configs::get('site_slogan')) }}
                        )
                    </option>

                    <option @if(\App\Helpers\Configs::get('AdsSlugType' , 'sluggable') == 'randomNumber') selected
                            @endif value="randomNumber">عدد تصادفی - مثال : (
                        {{ rand(100000 , 99999999999) }}
                        )
                    </option>

                    <option @if(\App\Helpers\Configs::get('AdsSlugType' , 'sluggable') == 'randomString') selected
                            @endif value="randomString">رشته تصادفی - مثال : (
                        {{ strtolower(\Illuminate\Support\Str::random('7')) }}
                        )
                    </option>

                    <option
                        @if(\App\Helpers\Configs::get('AdsSlugType' , 'sluggable') == 'titleWithRandomString') selected
                        @endif value="titleWithRandomString">
                        عنوان + رشته تصادفی
                        {{ strtolower(\Illuminate\Support\Str::random('7')) }}
                    </option>

                    <option @if(\App\Helpers\Configs::get('AdsSlugType' , 'sluggable') == 'exact_title') selected
                            @endif value="exact_title">@lang('ui.title')
                    </option>
                </select>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">اعمال no index برای صفحات بدون آگهی</span></label>
                <select id="add_noindex_to_empty_archive_pages" name="add_noindex_to_empty_archive_pages"
                        class="bg-slate-100 border-slate-300 select select-border-blue dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('add_noindex_to_empty_archive_pages' , 0) == '0') selected
                            @endif value="0">غیر فعال
                    </option>
                    <option @if(\App\Helpers\Configs::get('add_noindex_to_empty_archive_pages' , 0) != '0') selected
                            @endif value="1">فعال
                    </option>
                </select>
            </div>

            @if(\App\Helpers\Configs::get('Scraper_module', 0))
                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">افزودن noindex دسته بندی های بدون توضیحات سئو</span></label>
                    <select id="scraper_noindex_categories_without_seo_description"
                            name="scraper_noindex_categories_without_seo_description"
                            aria-label="افزودن noindex دسته بندی های بدون توضیحات سئو"
                            class="bg-slate-100 border-slate-300 select select-border-blue dark:bg-gray-800 dark:text-white dark:border-0">
                        <option @selected(\App\Helpers\Configs::get('scraper_noindex_categories_without_seo_description', 0) == '0') value="0">غیر فعال</option>
                        <option @selected(\App\Helpers\Configs::get('scraper_noindex_categories_without_seo_description', 0) != '0') value="1">فعال</option>
                    </select>
                </div>
            @endif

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
                        class="dark:text-white label-text">پیشوند پیشفرض h1 آگهی‌ها ( اختیاری )</span></label>
                <input id="default_ads_h1_prefix" name="default_ads_h1_prefix"
                       value="{{ App\Helpers\Configs::get('default_ads_h1_prefix' , null) }}"
                       type="text"
                       placeholder="پیشوند پیشفرض آگهی‌ها"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">پسوند پیشفرض h1 آگهی‌ها ( اختیاری )</span></label>
                <input id="default_ads_h1_extension" name="default_ads_h1_extension"
                       value="{{ App\Helpers\Configs::get('default_ads_h1_extension' , null) }}"
                       type="text"
                       placeholder="پیشوند پیشفرض آگهی‌ها"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>

            <hr class="dark:border-slate-700 border-slate-300 w-full mx-auto my-12">


            @if(\App\Helpers\Configs::get('Tags_module' , 0))
                <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-300 dark:border-blue-600 font-medium">
                    @lang('settings.tags')
                </h3>
                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">
                        وضعیت برچسب های بدون آگهی
                    </span></label>
                    <select name="empty_tags_status"
                            class="bg-white border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0 hover:font-medium duration-500">
                        <option @if(\App\Helpers\Configs::get('empty_tags_status' , 'no_index') == '410') selected
                                @endif value="410">
                            410
                        </option>
                        <option @if(\App\Helpers\Configs::get('empty_tags_status' , 'no_index') == '404') selected
                                @endif value="404">
                            404
                        </option>
                        <option @if(\App\Helpers\Configs::get('empty_tags_status' , 'no_index') == 'no_index') selected
                                @endif value="no_index">
                            No Index & No Follow
                        </option>
                    </select>
                </div>

                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">
                        نمایش برچسب ها در صفحه بایگانی دسته
                    </span></label>
                    <select name="show_tags_in_category_page"
                            class="bg-white border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0 hover:font-medium duration-500">
                        <option @if(\App\Helpers\Configs::get('show_tags_in_category_page' , '0') == '1') selected
                                @endif value="1">
                            نمایش
                        </option>
                        <option @if(\App\Helpers\Configs::get('show_tags_in_category_page' , '0') == '0') selected
                                @endif value="0">
                            عدم نمایش
                        </option>
                    </select>
                </div>

            @endif

            <button type="submit" onclick="changeContent()"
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

        .ql-picker-label svg {
            height: 20px;
        }

    </style>

@endsection
