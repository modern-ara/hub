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
            <h2>@lang('settings.invite_settings_title')</h2>
        </div>
        <hr class="my-2">
        <form action="{{ route('update_configs') }}" method="post">
            @csrf

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">نمایش پنل بازاریاب به بازاریاب ها و مدیر ها</span></label>
                <select name="show_marketer_panel"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('show_marketer_panel' , 0) == '0') selected @endif value="0">
                        @lang('settings.inactive')
                    </option>
                    <option @if(\App\Helpers\Configs::get('show_marketer_panel' , 0) != '0') selected @endif value="1">
                        @lang('settings.active')
                    </option>
                    <option @if(\App\Helpers\Configs::get('show_marketer_panel' , 0) != '0') selected
                            @endif value="everyone">
                        @lang('filters.all')
                    </option>
                </select>
            </div>

            <div class="flex flex-col md:flex-row gap-4">
                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">@lang('settings.allow_invite_feature')</span></label>
                    <select id="allow_invite" name="allow_invite"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                        <option @if(\App\Helpers\Configs::get('allow_invite' , 0) == '0') selected @endif value="0">
                            @lang('settings.inactive')
                        </option>
                        <option @if(\App\Helpers\Configs::get('allow_invite' , 0) != '0') selected @endif value="1">
                            @lang('settings.active')
                        </option>
                    </select>
                </div>

                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">@lang('settings.invite_wallet_type')</span></label>
                    <select id="invite_wallet" name="invite_wallet"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                        <option @if(\App\Helpers\Configs::get('invite_wallet' , 'gift') == 'gift') selected
                                @endif value="gift">
                            @lang('settings.gift_wallet_non_withdrawable')
                        </option>
                        <option @if(\App\Helpers\Configs::get('invite_wallet') == 'income') selected
                                @endif value="income">
                            @lang('settings.income_wallet_withdrawable')
                        </option>
                    </select>
                </div>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">مبلغ هدیه دعوت دوستان ( تومان )</span></label>
                <input id="invite_income_amount" name="invite_income_amount"
                       value="{{ \App\Helpers\Configs::get('invite_income_amount') ?? '0' }}" type="number"
                       max="500000000000" maxlength="12"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8"
                       autocomplete="off">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">مبلغ هدیه دعوت دوستان پس از انتشار اولین آگهی ( تومان )</span></label>
                <input name="invite_income_amount_on_first_ad"
                       value="{{ \App\Helpers\Configs::get('invite_income_amount_on_first_ad') ?? '0' }}" type="number"
                       max="500000000000" maxlength="12"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8"
                       autocomplete="off">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">درصد درامد دریافتی از تراکنش ها به معرف</span></label>
                <input id="refer_commission" name="refer_commission"
                       value="{{ \App\Helpers\Configs::get('refer_commission',0) ?? '0' }}"
                       type="number"
                       min="0"
                       max="100"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8"
                       autocomplete="off">
            </div>
            <span
                class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
                    از تمامی مبالغ پرداخت شده توسط کاربر معرفی شده درصد مشخص شده به حساب درامد معرف واریز می شود.
                </span>

            <button type="submit"
                    class="group relative h-12 overflow-hidden rounded-md bg-blue-500 px-6 text-neutral-50 transition w-full mt-2">
                <span>@lang('ui.apply_changes')</span>
                <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
            </button>
        </form>
@endsection
