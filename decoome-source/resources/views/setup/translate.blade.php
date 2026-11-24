@extends('layout')
@section('dashboard_content')
    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
        <h2>تنظیمات عبارات سایت</h2>
        <hr class="my-2">
        <form method="post" action="{{ route('update_configs') }}">
            @csrf

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">تغییر کلمه آگهی به ...</span></label>
                <input name="textReplace_ad"
                       value="{{ App\Helpers\Configs::get('textReplace_ad' , __('ads.ad')) }}" type="text"
                       placeholder="تغییر کلمه آگهی به"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">تغییر کلمه فروشگاه به ...</span></label>
                <input name="textReplace_shop"
                       value="{{ App\Helpers\Configs::get('textReplace_shop' , __('ui.shop')) }}" type="text"
                       placeholder="تغییر کلمه فروشگاه به"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">تغییر کلمه استان به ...</span></label>
                <input name="textReplace_province"
                       value="{{ App\Helpers\Configs::get('textReplace_province' , __('ui.province')) }}"
                       type="text"
                       placeholder="تغییر کلمه استان به"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">تغییر کلمه معاوضه به ...</span></label>
                <input name="textReplace_exchange"
                       value="{{ App\Helpers\Configs::get('textReplace_exchange' , __('ui.exchange')) }}"
                       type="text"
                       placeholder="تغییر کلمه معاوضه به"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">تغییر کلمه توافقی به ...</span></label>
                <input name="textReplace_agreed_price"
                       value="{{ App\Helpers\Configs::get('textReplace_agreed_price' , __('ads.agreed_price')) }}"
                       type="text"
                       placeholder="تغییر کلمه توافقی به"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>

            <button type="submit"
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
@endsection
