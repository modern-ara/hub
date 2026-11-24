@extends('layout')
@section('dashboard_content')
    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
        <h2>@lang('settings.chat_settings_title')</h2>
        <hr class="my-2">
        <form action="{{ route('update_configs') }}" method="post">
            @csrf

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.chat_feature')</span></label>
                <select id="Chat_feature" name="Chat_feature"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('Chat_feature' , 1) == 1) selected
                            @endif value="1">@lang('settings.active')
                    </option>
                    <option @if(\App\Helpers\Configs::get('Chat_feature' , 1) == 0) selected
                            @endif value="0">@lang('settings.inactive')
                    </option>
                </select>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.conversation_rules')</span></label>
                <textarea id="conversation_rules" name="conversation_rules" style="min-height: 200px"
                          type="text"
                          value="{{ App\Helpers\Configs::get('conversation_rules')}}"
                          placeholder="{{App\Helpers\Configs::get('conversation_rules')}}"
                          class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200"
                >{{App\Helpers\Configs::get('conversation_rules')}}</textarea>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.delete_messages_after')</span></label>
                <select id="conversations_expiry_days" name="conversations_expiry_days"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">

                    <option @if(\App\Helpers\Configs::get('conversations_expiry_days' , 180) == 7) selected
                            @endif value="365">@lang('ads.one_week')
                    </option>

                    <option @if(\App\Helpers\Configs::get('conversations_expiry_days' , 180) == 14) selected
                            @endif value="365">دو هفته
                    </option>

                    <option @if(\App\Helpers\Configs::get('conversations_expiry_days' , 180) == 30) selected
                            @endif value="365">@lang('settings.one_month')
                    </option>

                    <option @if(\App\Helpers\Configs::get('conversations_expiry_days' , 180) == 60) selected
                            @endif value="365">@lang('settings.two_months')
                    </option>

                    <option @if(\App\Helpers\Configs::get('conversations_expiry_days' , 180) == 90) selected
                            @endif value="365">@lang('settings.three_months')
                    </option>

                    <option @if(\App\Helpers\Configs::get('conversations_expiry_days' , 180) == 180) selected
                            @endif value="180">@lang('settings.six_months')
                    </option>
                    <option @if(\App\Helpers\Configs::get('conversations_expiry_days' , 180) == 365) selected
                            @endif value="365">@lang('settings.one_year')
                    </option>
                    <option @if(\App\Helpers\Configs::get('conversations_expiry_days' , 180) == 730) selected
                            @endif value="730">@lang('settings.two_years')
                    </option>
                    <option @if(\App\Helpers\Configs::get('conversations_expiry_days' , 180) == 1826) selected
                            @endif value="1826">@lang('settings.five_years')
                    </option>
                </select>
            </div>

            <button type="submit"
                    class="group relative h-12 overflow-hidden rounded-md bg-blue-500 px-6 text-neutral-50 transition w-full">
                <span>@lang('ui.apply_changes')</span>
                <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
            </button>
        </form>
    </div>
@endsection
