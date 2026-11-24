@extends('layout')
@section('dashboard_content')
    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
        <h2>تنظیمات شبکه‌های اجتماعی</h2>
        <hr class="my-2">
        <form enctype="multipart/form-data" action="{{ route('update_configs') }}" method="post">
            @csrf

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">مکان نمایش شبکه های اجتماعی</span></label>
                <select name="show_social_links_in"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('show_social_links_in' , 'sidebar') == 'sidebar') selected
                            @endif value="sidebar">سایدبار
                    </option>
                    <option @if(\App\Helpers\Configs::get('show_social_links_in' , 'footer') == 'footer') selected
                            @endif value="footer">فوتر
                    </option>
                </select>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">لینک اینستاگرام</span></label>
                <input id="instagram_url" name="instagram_url"
                       value="{{ \App\Helpers\Configs::get('instagram_url' , '#')}}" type="text" style="direction: ltr"
                       class="w-full text-left bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white"
                       autocomplete="off">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">لینک یوتیوب</span></label>
                <input id="youtube_url" name="youtube_url"
                       value="{{ \App\Helpers\Configs::get('youtube_url' , '#')}}" type="text" style="direction: ltr"
                       class="w-full text-left bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white"
                       autocomplete="off">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">لینک تلگرام</span></label>
                <input id="telegram_url" name="telegram_url"
                       value="{{ \App\Helpers\Configs::get('telegram_url', '#')}}" type="text" style="direction: ltr"
                       class="w-full text-left bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white"
                       autocomplete="off">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">لینک واتس اپ</span></label>
                <input id="whatsapp_url" name="whatsapp_url"
                       value="{{ \App\Helpers\Configs::get('whatsapp_url', '#')}}" type="text" style="direction: ltr"
                       class="w-full text-left bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white"
                       autocomplete="off">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">لینک توییتر</span></label>
                <input id="twitter_url" name="twitter_url"
                       value="{{ \App\Helpers\Configs::get('twitter_url', '#')}}" type="text" style="direction: ltr"
                       class="w-full text-left bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white"
                       autocomplete="off">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">لینک پیام رسان بله</span></label>
                <input id="bale_url" name="bale_url"
                       value="{{ \App\Helpers\Configs::get('bale_url', '#')}}" type="text" style="direction: ltr"
                       class="w-full text-left bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white"
                       autocomplete="off">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">لینک پیام رسان روبیکا</span></label>
                <input id="rubika_url" name="rubika_url"
                       value="{{ \App\Helpers\Configs::get('rubika_url', '#')}}" type="text" style="direction: ltr"
                       class="w-full text-left bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white"
                       autocomplete="off">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">لینک پیام رسان ایتا</span></label>
                <input id="eita_url" name="eita_url"
                       value="{{ \App\Helpers\Configs::get('eita_url', '#')}}" type="text" style="direction: ltr"
                       class="w-full text-left bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white"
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
