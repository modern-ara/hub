@extends('layout')
@section('dashboard_content')
    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto"
         x-data="{ allow_register_new_user : '{{ \App\Helpers\Configs::get('allow_register_new_user' , 1) }}' }">
        <h2>@lang('settings.authentication_settings')</h2>
        <hr class="my-2">
        <form action="{{ route('update_configs') }}" method="post">
            @csrf

            <div>
                <div class="w-full form-control mb-4"
                >
                    <label class="label"><span
                            class="dark:text-white label-text">امکان ورود و ثبت نام با ایمیل</span></label>
                    <select
                        name="email_authentication"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                        <option @if(\App\Helpers\Configs::get('email_authentication' , 0) == '0') selected
                                @endif value="0">غیرفعال
                        </option>
                        <option @if(\App\Helpers\Configs::get('email_authentication' , 0) != '0') selected
                                @endif value="1">فعال
                        </option>
                    </select>
                </div>

                <div class="w-full form-control mb-4"
                >
                    <label class="label"><span
                            class="dark:text-white label-text">امکان ورود و ثبت نام با شماره موبایل</span></label>
                    <select
                        name="mobile_authentication"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                        <option @if(\App\Helpers\Configs::get('mobile_authentication' , 1) == '0') selected
                                @endif value="0">غیرفعال
                        </option>
                        <option @if(\App\Helpers\Configs::get('mobile_authentication' , 1) != '0') selected
                                @endif value="1">فعال
                        </option>
                    </select>
                </div>

                <div class="w-full form-control mb-4"
                >
                    <label class="label"><span
                            class="dark:text-white label-text">اجبار به ثبت شماره موبایل جهت ثبت آگهی</span></label>
                    <select
                        name="require_phone_for_activity"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                        <option @if(\App\Helpers\Configs::get('require_phone_for_activity' , 1) != '0') selected
                                @endif value="1">اجباری
                        </option>
                        <option @if(\App\Helpers\Configs::get('require_phone_for_activity' , 1) == '0') selected
                                @endif value="0">اختیاری
                        </option>
                    </select>
                </div>

                @if (\App\Helpers\Configs::get('Beta_features' , 0))
                    <div class="w-full form-control mb-4"
                    >
                        <label class="label"><span
                                class="dark:text-white label-text">امکان ورود با گوگل</span></label>
                        <select
                            name="allow_login_by_google"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                            <option @if(\App\Helpers\Configs::get('allow_login_by_google' , 0) == '0') selected
                                    @endif value="0">غیرفعال
                            </option>
                            <option @if(\App\Helpers\Configs::get('allow_login_by_google' , 0) != '0') selected
                                    @endif value="1">فعال
                            </option>
                        </select>
                    </div>

                    <!-- Google OAuth Credentials -->
                    <div style="text-align: left;direction: ltr">
                        <div class="w-full form-control mb-4"
                        >
                            <label class="label"><span
                                    class="dark:text-white label-text">Google Client ID</span></label>
                            <input name="GOOGLE_CLIENT_ID"
                                   value="{{ \App\Helpers\Configs::get('GOOGLE_CLIENT_ID') }}"
                                   type="text"
                                   class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"
                                   placeholder="Google Client ID"
                                   autocomplete="off">
                        </div>

                        <div class="w-full form-control mb-4"
                        >
                            <label class="label"><span
                                    class="dark:text-white label-text">Google Client Secret</span></label>
                            <input name="GOOGLE_CLIENT_SECRET"
                                   value="{{ \App\Helpers\Configs::get('GOOGLE_CLIENT_SECRET') }}"
                                   class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"
                                   placeholder="Google Client Secret"
                                   autocomplete="off">
                        </div>

                        <div class="w-full form-control mb-4"
                        >
                            <label class="label"><span
                                    class="dark:text-white label-text">Google Redirect URI</span></label>
                            <input name="GOOGLE_REDIRECT_URI" readonly
                                   value="{{ \App\Helpers\Configs::get('GOOGLE_REDIRECT_URI', url('/auth/google/callback')) }}"
                                   type="text"
                                   class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"
                                   placeholder="Google Redirect URI"
                                   autocomplete="off">
                            <span class="bg-slate-100 dark:bg-gray-800 p-2 rounded-lg text-sm mb-2 text-blue-500 mt-2">
                        این URL را در Google Console تنظیم کنید: {{ url('/auth/google/callback') }}
                    </span>
                        </div>
                    </div>
                @endif

                <div
                    x-data="{login_using_bale: {{ \App\Helpers\Configs::get('login_using_bale' , 0) }}}">
                    <div class="flex flex-col md:flex-row gap-2 md:gap-4 mb-4">
                        <div class="w-full form-control">
                            <label class="label"><span
                                    class="dark:text-white label-text">ارسال کد ورود در پیام رسان بله</span></label>
                            <select name="login_using_bale"
                                    x-model="login_using_bale"
                                    class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                                <option @if(!\App\Helpers\Configs::get('login_using_bale' , false)) selected
                                        @endif value="0">
                                    غیر
                                    فعال
                                </option>
                                <option @if(\App\Helpers\Configs::get('login_using_bale' , false)) selected
                                        @endif value="1">
                                    فعال
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="w-full form-control mb-4" x-show="login_using_bale == true">
                        <label class="label"><span
                                class="dark:text-white label-text">
                            نوع ارسال OTP در بله
                        </span></label>
                        <select name="bale_otp_send_mode"
                                class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                            <option
                                @if(\App\Helpers\Configs::get('bale_otp_send_mode', 'public_bot_otp') === 'public_bot_otp') selected
                                @endif value="public_bot_otp">
                                ارسال از طریق ربات عمومی بله
                            </option>
                            <option
                                @if(\App\Helpers\Configs::get('bale_otp_send_mode', 'public_bot_otp') === 'text_message') selected
                                @endif value="text_message">
                                ارسال متنی استاندارد
                            </option>
                        </select>
                    </div>

                    <div class="w-full form-control mb-4" x-show="login_using_bale == true">
                        <label class="label"><span
                                class="dark:text-white label-text">
                            توکن ورود بله
                        </span></label>
                        <input name="bale_api_access_key"
                               value="{{ \App\Helpers\Configs::get('bale_api_access_key' , '#')}}" type="text"
                               style="direction: ltr"
                               class="w-full text-left bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white"
                               autocomplete="off">
                    </div>

                    <div class="w-full form-control mb-4" x-show="login_using_bale == true">
                        <label class="label"><span
                                class="dark:text-white label-text">
                            شناسه عددی ربات بله
                        </span></label>
                        <input name="bale_bot_id"
                               value="{{ \App\Helpers\Configs::get('bale_bot_id' , '#')}}" type="text"
                               style="direction: ltr"
                               class="w-full text-left bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white"
                               autocomplete="off">
                    </div>

                </div>

            </div>

            <hr class="w-full mx-auto my-12 dark:border-slate-700 border-slate-300">

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.allow_new_user_registration')</span></label>
                <select x-model="allow_register_new_user" id="allow_register_new_user" name="allow_register_new_user"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('allow_register_new_user' , 1) != '0') selected
                            @endif value="1">@lang('settings.active')
                    </option>
                    <option @if(\App\Helpers\Configs::get('allow_register_new_user' , 1) == '0') selected
                            @endif value="0">@lang('settings.inactive')
                    </option>
                </select>
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('settings.new_user_registration_disabled_note')</span>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">حذف مرحله ثبت نام</span></label>
                <select name="skip_register"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('skip_register' , 0) == '0') selected
                            @endif value="0">@lang('settings.inactive')
                    </option>
                    <option @if(\App\Helpers\Configs::get('skip_register' , 0) != '0') selected
                            @endif value="1">@lang('settings.active')
                    </option>
                </select>
            </div>

            <div x-show="allow_register_new_user === '0'" class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.new_user_deny_warning_text')</span></label>
                <textarea style="height: 300px" id="new_user_deny_text" name="new_user_deny_text"
                          class="w-full h-72 bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-gray-800 dark:text-white"
                          placeholder="@lang('settings.new_user_deny_warning_placeholder')">{{ \App\Helpers\Configs::get('new_user_deny_text' , __('ui.it_is_not_possible_to_register_a_new_user')) }}</textarea>
            </div>

            @if(\App\Helpers\Configs::get('Shahkar_module' , 0))
                <div class="w-full form-control">
                    <label class="label"><span
                            class="dark:text-white label-text">@lang('settings.verification_required_for_ad_submission')</span></label>
                    <select id="ad_submit_required_verification_level" name="ad_submit_required_verification_level"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">

                        <option
                            @if(\App\Helpers\Configs::get('ad_submit_required_verification_level' , 'free') == '0') selected
                            @endif value="free">
                            @lang('settings.no_verification_required')
                        </option>

                        @if(\App\Helpers\Configs::get('Shahkar_module'))
                            <option
                                @if(\App\Helpers\Configs::get('ad_submit_required_verification_level') == 'basicVerified') selected
                                @endif value="basicVerified">
                                @lang('settings.basic_verification_auto')
                            </option>

                            <option
                                @if(\App\Helpers\Configs::get('ad_submit_required_verification_level') == 'fullyVerified') selected
                                @endif value="fullyVerified">
                                @lang('settings.full_verification_manual')
                            </option>
                        @else
                            <option disabled>
                                @lang('settings.basic_verification_requires_shahkar')
                            </option>

                            <option disabled>
                                @lang('settings.full_verification_requires_shahkar')
                            </option>
                        @endif


                    </select>
                    <span
                        class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('settings.verification_national_code_note')</span>
                    @if(app()->environment() != 'demo' && !\App\Helpers\Configs::get('Shahkar_module'))
                        <span class="bg-slate-100 dark:bg-gray-800 p-2 rounded-lg text-sm mb-2 text-rose-500">
                    @lang('settings.shahkar_module_required_note')
                </span>
                    @endif
                </div>
            @endif

            <div class="w-full mb-4 form-control text-left">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.session_driver_settings')</span></label>
                <select name="SESSION_CONNECTION"
                        class="duration-500 bg-white border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0 hover:font-medium">
                    <option @if(\App\Helpers\Configs::get('SESSION_CONNECTION' , 'cookie') == 'cookie') selected
                            @endif value="cookie">@lang('settings.session_driver_cookie')
                    </option>
                    <option @if(\App\Helpers\Configs::get('SESSION_CONNECTION' , 'cookie') == 'database') selected
                            @endif value="database">@lang('settings.session_driver_database')
                    </option>
                    <option @if(\App\Helpers\Configs::get('SESSION_CONNECTION' , 'cookie') == 'file') selected
                            @endif value="file">@lang('settings.session_driver_file')
                    </option>
                </select>
                <span class="bg-slate-100 dark:bg-gray-800 p-2 rounded-lg text-sm mb-2 text-rose-500 mt-2">
                    @lang('settings.session_driver_warning')
                </span>
            </div>

            <div class="w-full mb-4 form-control">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.session_lifetime_settings')</span></label>
                <input name="SESSION_LIFETIME"
                       value="{{ \App\Helpers\Configs::get('SESSION_LIFETIME',2592000) }}"
                       type="number"
                       min="600"
                       class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"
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
