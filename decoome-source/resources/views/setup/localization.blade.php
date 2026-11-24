@extends('layout')
@section('dashboard_content')
    <div class="container p-4 mx-auto bg-white rounded-2xl dark:bg-slate-900">
        <div class="flex flex-row items-center gap-4">
            <a href="{{ route('tools.index') }}"
               class="inline-block p-2 rounded-full bg-slate-100 dark:bg-gray-800 text-neutral-500"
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
            <h2>@lang('settings.localization_settings_title')</h2>
        </div>
        <hr class="my-4 border-slate-500">

        <form action="{{ route('update_configs') }}" method="post">
            @csrf

            <div class="w-full mb-4 form-control ltr:text-left">
                <label class="label"><span class="dark:text-white label-text">@lang('settings.website_language')</span></label>
                <span
                    class="block p-2 my-2 text-sm font-light text-white rounded-lg bg-rose-500">
            @lang('settings.localization_experimental_warning')
        </span>
                <select id="app_locale" name="app_locale"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0"
                        style="direction: ltr; text-align: left; padding-left: 0.75rem; padding-right: 2.5rem; background-image: url('data:image/svg+xml;charset=US-ASCII,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 4 5%22><path fill=%22%23666%22 d=%22M2 0L0 2h4zm0 5L0 3h4z%22/></svg>'); background-repeat: no-repeat; background-position: right 0.7rem center; background-size: 0.65rem auto; -webkit-appearance: none; -moz-appearance: none; appearance: none;"
                >
                    <option @if(\App\Helpers\Configs::get('app_locale' , 'fa') == 'fa') selected
                            @endif value="fa">
                        @lang('settings.persian_language')
                    </option>

                    <option @if(\App\Helpers\Configs::get('app_locale') == 'en') selected
                            @endif value="en">
                        @lang('settings.english_language')
                    </option>

                    <option @if(\App\Helpers\Configs::get('app_locale') == 'cn') selected
                            @endif value="cn">
                        Chinese
                    </option>

                    <option @if(\App\Helpers\Configs::get('app_locale') == 'ar') selected
                            @endif value="ar">
                        Arabic
                    </option>

                </select>
            </div>

            <div class="w-full mb-4 form-control ltr:text-left">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.currency_unit')</span></label>
                <span
                    class="block p-2 my-2 text-sm font-light text-white rounded-lg bg-rose-500">
            @lang('settings.currency_warning')
        </span>
                <select id="currency" name="currency"
                        style="direction: ltr; text-align: left; padding-left: 0.75rem; padding-right: 2.5rem; background-image: url('data:image/svg+xml;charset=US-ASCII,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 4 5%22><path fill=%22%23666%22 d=%22M2 0L0 2h4zm0 5L0 3h4z%22/></svg>'); background-repeat: no-repeat; background-position: right 0.7rem center; background-size: 0.65rem auto; -webkit-appearance: none; -moz-appearance: none; appearance: none;"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('currency' , 'تومان') == 'تومان') selected
                            @endif value="تومان">
                        Toman ( تومان )
                    </option>

                    <option @if(\App\Helpers\Configs::get('currency') == '$') selected
                            @endif value="$">
                        Dollar ($)
                    </option>

                    <option @if(\App\Helpers\Configs::get('currency') == '€') selected
                            @endif value="€">
                        Euro (€)
                    </option>

                    <option @if(\App\Helpers\Configs::get('currency') == '£') selected
                            @endif value="£">
                        Pound (£)
                    </option>


                    <option @if(\App\Helpers\Configs::get('currency') == '£') selected
                            @endif value="افغانی">
                        AFGHANI (افغانی)
                    </option>

                </select>
            </div>

            <div class="w-full mb-4 form-control ltr:text-left">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.calendar_type')</span></label>
                <select id="calendar_type" name="calendar_type"
                        style="direction: ltr; text-align: left; padding-left: 0.75rem; padding-right: 2.5rem; background-image: url('data:image/svg+xml;charset=US-ASCII,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 4 5%22><path fill=%22%23666%22 d=%22M2 0L0 2h4zm0 5L0 3h4z%22/></svg>'); background-repeat: no-repeat; background-position: right 0.7rem center; background-size: 0.65rem auto; -webkit-appearance: none; -moz-appearance: none; appearance: none;"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option
                        @if(\App\Helpers\Configs::get('calendar_type' , 'jalali' , 'gregorian') == 'jalali') selected
                        @endif value="jalali">
                        @lang('settings.jalali_calendar')
                    </option>

                    <option @if(\App\Helpers\Configs::get('calendar_type' , 'gregorian') == 'gregorian') selected
                            @endif value="gregorian">
                        @lang('settings.gregorian_calendar')
                    </option>

                    <option @if(\App\Helpers\Configs::get('calendar_type' , 'gregorian') == 'hijri') selected
                            @endif value="hijri">
                        @lang('settings.hijri_calendar')
                    </option>

                </select>
            </div>

            <button type="submit"
                    class="relative w-full h-12 px-6 overflow-hidden transition bg-blue-500 rounded-md group text-neutral-50">
                <span>@lang('ui.apply_changes')</span>
                <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
            </button>
        </form>
    </div>
@endsection
