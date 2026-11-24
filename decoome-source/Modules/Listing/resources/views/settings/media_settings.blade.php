@extends('layout')
@section('dashboard_content')
    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
        <h2>تنظیمات رسانه ها</h2>
        <hr class="my-2">
        <form enctype="multipart/form-data" action="{{ route('update_configs') }}" method="post">
            @csrf


            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">@lang('ads.upload_video')</span></label>
                @php
                    $videoMethod = \App\Helpers\Configs::get('video_method', 'local');
                    // Support old values for backward compatibility
                    if ($videoMethod == '1') $videoMethod = 'local';
                    if ($videoMethod == '0') $videoMethod = 'disable';
                @endphp
                <select name="video_method"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if($videoMethod == 'local') selected @endif value="local">Local / FTP
                    </option>
                    <option @if($videoMethod == 'aparat') selected
                            @endif value="aparat">@lang('settings.aparat_video_link')
                    </option>
                    <option @if($videoMethod == 'disable') selected @endif value="disable">@lang('ui.disabled')
                    </option>
                </select>
            </div>

            <hr class="w-full mx-auto my-12 dark:border-slate-700 border-slate-300">

            <div class="bordered border-2 border-slate-200 dark:border-slate-700 p-2 rounded-lg my-2">
                <img alt="website-logo"
                     src="/storage/photos/watermark.png?v={{rand('0' , 9999999999)}}"
                     class="my-auto mt-5 mb-5 bordered border-solid border-1 mx-auto border-black" height="auto"
                     style="max-width: 400px">

                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">@lang('settings.change_water_mark')</span></label>
                    <p class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
                        سایز عکس را در نرم افزار
                        ‌های
                        ویرایش عکس تغییر دهید و بررسی نمایید، حداکثر ابعاد پیشنهادی ما 400 * 400 پیکسل می‌باشد </p>
                    <div
                        class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white mb-2">
                        توجه، واتر مارک تصاویر به صورت لحظه ای نبوده و در پس زمینه انجام خواهد شد !
                        <br>
                        سایز تصویر واتر مارک خود را در نرم افزار‌های ویرایش عکس تغییر دهید
                    </div>
                    <input id="watermark" name="watermark" type="file" placeholder="watermark"
                           class="file-input file-input-bordered w-full max-w-xs"/>
                    <div class="mt-1 text-left text-rose-500 dark:text-white text-sm" id="title_validation"></div>
                </div>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">واتر مارک تصاویر</span></label>
                <select id="watermark_ads_images" name="watermark_ads_images"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('watermark_ads_images' , '0') == '0') selected
                            @endif value="0">غیر فعال
                    </option>
                    <option @if(\App\Helpers\Configs::get('watermark_ads_images' , '0') == '1') selected
                            @endif value="1">فعال
                    </option>
                </select>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">فاصله واتر مارک تصاویر ( پیشفرض 50 )</span></label>
                <input id="watermark_x_padding" name="watermark_x_padding"
                       value="{{ \App\Helpers\Configs::get('watermark_x_padding' , 50)}}" type="number"
                       max="500000000000" maxlength="12"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8"
                       autocomplete="off">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">عرض تصاویر کاور ( پیشفرض 150 )</span></label>
                <input id="cover_images_width" name="cover_images_width"
                       value="{{ \App\Helpers\Configs::get('cover_images_width' , 150)}}" type="number"
                       max="500000000000" maxlength="12"
                       min="100"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8"
                       autocomplete="off">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">میزان شفافیت واتر مارک ( از 1 تا 100 - پیشفرض 50 )</span></label>
                <input id="watermark_opacity" name="watermark_opacity"
                       value="{{ \App\Helpers\Configs::get('watermark_opacity' , 50)}}" type="number"
                       max="100" maxlength="3" min="1"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8"
                       autocomplete="off">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label">
                    <span
                        class="dark:text-white label-text">عرض تصاویر آپلود شده آگهی‌ها ( پیشفرض 1200 )</span></label>
                <p class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
                    این عدد هرچه بیشتر شود کیفیت تصاویر آپلود شده افزایش خواهد یافت و حجم آن بیشتر خواهد شد و هرچه
                    عدد کمتر باشد کیفیت کمتری خواهد داشت و حجم کمتری اشغال خواهد کرد
                </p>
                <input id="optimize_images_width" name="optimize_images_width"
                       value="{{ \App\Helpers\Configs::get('optimize_images_width' , 1200)}}" type="number"
                       maxlength="5" min="1"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8"
                       autocomplete="off">
            </div>

            <button type="submit"
                    class="group relative h-12 overflow-hidden rounded-md bg-blue-500 px-6 text-neutral-50 transition w-full">
                <span>@lang('ui.apply_changes')</span>
                <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
            </button>
        </form>
    </div>
@endsection
