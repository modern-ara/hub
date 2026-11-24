@extends('layout')
@section('dashboard_content')
    @if(auth()->id() == '1')
        <div
            class="border-2 border-red-500 dark:bg-slate-900 bg-white mb-4 md:mb-6 p-4 text-center rounded-2xl text-rose-600 dark:text-rose-500 font-semibold container mx-auto">
            لینک ورود اضطراری
            <br>
            این لینک را در اختیار کسی قرار ندهید، با این لینک در صورت بروز مشکل برای سرویس‌های پیامکی امکان ورود
            خواهید داشت ! این لینک را در مکانی امن ذخیره نمایید
            <span class="bg-gray-800 text-green-300 py-1 px-2 rounded ms-auto block text-left mt-2 text-sm"
                  style="font-family: Arial,serif;direction: ltr;line-break:anywhere">{{ $emergency_route }}</span>
        </div>
    @endif

    <div
        x-data="{ gateway: '{{ $panel }}' , send_ad_confirmation_sms_to_user: '{{ \App\Helpers\Configs::get('send_ad_confirmation_sms_to_user' , 0) }}' , send_ad_rejection_sms_to_user: '{{ \App\Helpers\Configs::get('send_ad_rejection_sms_to_user' , 0) }}'  , new_ad_sms_to_admin: '{{ \App\Helpers\Configs::get('new_ad_sms_to_admin' , 0) }}' , send_ad_renewal_sms_to_user: '{{ \App\Helpers\Configs::get('send_ad_renewal_sms_to_user' , 0) }}', send_purchase_request_confirmation_sms_to_user: '{{ \App\Helpers\Configs::get('send_purchase_request_confirmation_sms_to_user', 0) }}' }">
        <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
            <form action="{{ route('update_configs') }}" method="post">
                @csrf
                <h2>تنظیمات پیامک</h2>
                <hr class="my-2">

                <div class="w-full form-control mb-4">
                    <label class="label"><span class="dark:text-white label-text">پنل پیامکی</span></label>
                    <select x-model="gateway" id="gateway" name="SMS_PANEL"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                        <option value="null" disabled="" selected>انتخاب کنید</option>
                        <option value="twilio">twilio</option>
                        <option @if($panel == 'kavenegar') selected @endif value="kavenegar">kavenegar.com</option>
                        @if(app()->getLocale() == 'fa')
                            <option value="ippanel">ippanel.co</option>
                            <option value="ippanel">ippanel.com</option>
                            <option value="ippanel">Farazsms.com</option>
                            <option value="ippanel">MaxSms</option>
                            <option value="ippanel">nooransms.ir</option>
                            <option value="ippanel">farsipayamak.ir</option>
                            @if($panel == 'ippanel')
                                <option selected value="ippanel">API سراسری ippanel</option>
                            @endif
                            <option @if($panel == 'iranpayamak') selected @endif value="iranpayamak">iranpayamak.com
                            </option>
                            <option @if($panel == 'ghasedak') selected @endif value="ghasedak">ghasedak.me</option>
                            <option @if($panel == 'ghasedak_com') selected @endif value="ghasedak_com">api.ghasedaksms.com</option>
                            <option @if($panel == 'smsir') selected @endif value="smsir">sms.ir</option>
                            <option @if($panel == 'panelchi') selected @endif value="panelchi">panelchi.com</option>
                            <option @if($panel == 'melipayamak') selected @endif value="melipayamak">melipayamak
                            </option>
                            <option @if($panel == 'payamresan') selected @endif value="payamresan">payam-resan.com
                            </option>
                        @endif
                        {{--
                        <option value="ippanel">پارس اس ام اس</option>
                        <option value="ippanel">پیام رسان</option>
                        <option value="sms_ir">SMS.ir</option>
                        --}}

                    </select>
                </div>

                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">ارسال پیامک‌ها با کرون جاب</span></label>
                    <select id="send_sms_messages_using_cronjob" name="send_sms_messages_using_cronjob"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                        <option @if(\App\Helpers\Configs::get('send_sms_messages_using_cronjob' , 0) == '0') selected
                                @endif value="0">غیر فعال
                        </option>
                        <option @if(\App\Helpers\Configs::get('send_sms_messages_using_cronjob' , 0) != '0') selected
                                @endif value="1">فعال
                        </option>
                    </select>
                </div>

                @if(\App\Helpers\Configs::get('Listing_module'))
                    <div class="w-full form-control mb-4">
                        <label class="label"><span
                                class="dark:text-white label-text">صرفه جویی در ارسال پیامک</span></label>
                        <select id="reduce_sending_additional_sms" name="reduce_sending_additional_sms"
                                class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                            <option @if(\App\Helpers\Configs::get('reduce_sending_additional_sms' , 0) == '0') selected
                                    @endif value="0">غیر فعال
                            </option>
                            <option @if(\App\Helpers\Configs::get('reduce_sending_additional_sms' , 0) != '0') selected
                                    @endif value="1">فعال
                            </option>
                        </select>
                    </div>

                    <div class="w-full form-control mb-4">
                        <label class="label"><span
                                class="dark:text-white label-text">ارسال پیامک تایید آگهی</span></label>
                        <select x-model="send_ad_confirmation_sms_to_user" id="send_ad_confirmation_sms_to_user"
                                name="send_ad_confirmation_sms_to_user"
                                class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                            <option
                                @if(\App\Helpers\Configs::get('send_ad_confirmation_sms_to_user' , 0) == '0') selected
                                @endif value="0">غیر فعال
                            </option>
                            <option
                                @if(\App\Helpers\Configs::get('send_ad_confirmation_sms_to_user' , 0) != '0') selected
                                @endif value="1">فعال
                            </option>
                        </select>
                    </div>
                    <div class="w-full form-control mb-4">
                        <label class="label"><span class="dark:text-white label-text">ارسال پیامک رد آگهی</span></label>
                        <select x-model="send_ad_rejection_sms_to_user" id="send_ad_rejection_sms_to_user"
                                name="send_ad_rejection_sms_to_user"
                                class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                            <option @if(\App\Helpers\Configs::get('send_ad_rejection_sms_to_user' , 0) == '0') selected
                                    @endif value="0">غیر فعال
                            </option>
                            <option @if(\App\Helpers\Configs::get('send_ad_rejection_sms_to_user' , 0) != '0') selected
                                    @endif value="1">فعال
                            </option>
                        </select>
                    </div>
                    <div class="w-full form-control mb-4">
                        <label class="label"><span
                                class="dark:text-white label-text">ارسال پیامک آگهی جدید به مدیریت</span></label>
                        <select x-model="new_ad_sms_to_admin" id="new_ad_sms_to_admin" name="new_ad_sms_to_admin"
                                class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                            <option @if(\App\Helpers\Configs::get('new_ad_sms_to_admin' , 0) == '0') selected
                                    @endif value="0">غیر فعال
                            </option>
                            <option @if(\App\Helpers\Configs::get('new_ad_sms_to_admin' , 0) != '0') selected
                                    @endif value="1">فعال
                            </option>
                        </select>
                    </div>
                    <div class="w-full form-control mb-4">
                        <label class="label"><span
                                class="dark:text-white label-text">ارسال پیامک یادآوری تمدید آگهی</span></label>
                        <select x-model="send_ad_renewal_sms_to_user" id="send_ad_renewal_sms_to_user"
                                name="send_ad_renewal_sms_to_user"
                                class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                            <option @if(\App\Helpers\Configs::get('send_ad_renewal_sms_to_user' , 0) == '0') selected
                                    @endif value="0">غیر فعال
                            </option>
                            <option @if(\App\Helpers\Configs::get('send_ad_renewal_sms_to_user' , 0) != '0') selected
                                    @endif value="1">فعال
                            </option>
                        </select>
                    </div>
                @endif

                @if(\App\Helpers\Configs::get('Wholesale_module', 0))
                    <div class="w-full form-control mb-4">
                        <label for="send_purchase_request_confirmation_sms_to_user" class="label"><span class="dark:text-white label-text">ارسال پیامک تایید درخواست خرید</span></label>
                        <select x-model="send_purchase_request_confirmation_sms_to_user" id="send_purchase_request_confirmation_sms_to_user" name="send_purchase_request_confirmation_sms_to_user" class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                            <option value="0" @selected(!\App\Helpers\Configs::get('send_purchase_request_confirmation_sms_to_user', 0))>غیر فعال</option>
                            <option value="1" @selected(\App\Helpers\Configs::get('send_purchase_request_confirmation_sms_to_user', 0))>فعال</option>
                        </select>
                    </div>
                @endif

                @if(\App\Helpers\Configs::get('Business_module', 0))
                    <section class="mb-5 rounded-2xl border border-slate-200 p-4 dark:border-slate-700">
                        <h3 class="font-bold dark:text-white">قالب‌های پیامک فروشگاه کسب‌وکار</h3>
                        <p class="mb-4 mt-1 text-sm text-slate-500">پارامترهای قابل استفاده: order، amount و status</p>
                        <div class="mb-4 form-control">
                            <label for="business_sms_enabled" class="label"><span class="label-text dark:text-white">ارسال پیامک‌های فروشگاه</span></label>
                            <select id="business_sms_enabled" name="business_sms_enabled" class="select select-bordered bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white">
                                <option value="0" @selected(!\App\Helpers\Configs::get('business_sms_enabled', 0))>غیرفعال</option>
                                <option value="1" @selected(\App\Helpers\Configs::get('business_sms_enabled', 0))>فعال</option>
                            </select>
                        </div>
                        <div class="grid gap-4 md:grid-cols-2">
                            @foreach([
                                'BUSINESS_SMS_NEW_ORDER_PATTERN' => 'سفارش جدید و پرداخت موفق',
                                'BUSINESS_SMS_COMPLAINT_PATTERN' => 'شکایت جدید',
                                'BUSINESS_SMS_ORDER_CANCELLED_PATTERN' => 'لغو سفارش',
                                'BUSINESS_SMS_ORDER_STATUS_PATTERN' => 'تغییر وضعیت سفارش',
                                'BUSINESS_SMS_PAYMENT_RELEASED_PATTERN' => 'آزادسازی وجه فروشنده',
                            ] as $key => $label)
                                <div class="form-control">
                                    <label for="{{ $key }}" class="label"><span class="label-text dark:text-white">{{ $label }}</span></label>
                                    <input id="{{ $key }}" name="{{ $key }}" value="{{ \App\Helpers\Configs::get($key, '') }}" type="text" autocomplete="off" class="h-12 w-full rounded-lg border-slate-200 bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white" placeholder="کد الگو">
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                <div class="">


                    @include('setup.sms.ippanel')
                    @include('setup.sms.iranpayamak')
                    @include('setup.sms.panelchi')
                    @include('setup.sms.ghasedak')
                    @include('setup.sms.ghasedakCom')
                    @include('setup.sms.sms_ir')
                    @include('setup.sms.kavenegar')
                    @include('setup.sms.melliPayamak')
                    @include('setup.sms.payamResan')
                    @include('setup.sms.twilio')
                    @if(\App\Helpers\Configs::get('Wholesale_module', 0))
                        @include('setup.sms.wholesale')
                    @endif

                    <div x-show="new_ad_sms_to_admin === '1'"
                         class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
                        <label class="label"><span class="dark:text-white label-text">شماره موبایل مدیر جهت ارسال پیامک آگهی جدید ( شماره پیشفرض {{ \App\Models\User::find(1)->phone }} ) </span></label>
                        <input
                            oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                            maxlength="11" id="phone" name="new_ad_notice_sms_number"
                            value="{{ \App\Helpers\Configs::get('new_ad_notice_sms_number' , \App\Models\User::find(1)->phone) }}"
                            type="text" placeholder="شماره موبایل مدیر دریافت کننده پیامک آگهی جدید"
                            class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                    </div>

                </div>
                <button type="submit" aria-label="@lang('ui.apply_changes')"
                        class="px-3 py-2 mt-2 ms-auto text-white w-full bg-blue-500 rounded-lg">@lang('ui.apply_changes')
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
            @livewire('settings.sms-otp-tester')
        </div>
@endsection
