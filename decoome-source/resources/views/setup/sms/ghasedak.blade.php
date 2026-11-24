<!------------------------------------------------------------------------------------------------------------------------------->
<!------------------------------------------------------------------------------------------------------------------------------->
<!---------------------------------------------------------- ghasedak ------------------------------------------------------------>
<!------------------------------------------------------------------------------------------------------------------------------->
<!------------------------------------------------------------------------------------------------------------------------------->

<div class="option" x-show="gateway === 'ghasedak'" name="ghasedak">
    <div
        class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
        <label class="label"><span
                class="dark:text-white label-text">نام قالب وبسرویس پیامک قاصدک ( سایت ghasedak.me )</span></label>
        <input id="GHASEDAK_TEMPLATE_NAME" name="GHASEDAK_TEMPLATE_NAME"
               value="{{ App\Helpers\Configs::get('GHASEDAK_TEMPLATE_NAME') }}" type="text"
               placeholder="@lang('validation.attributes.GHASEDAK_SMS_API_KEY')"
               class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
    </div>
    <div
        class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
        <label class="label"><span
                class="dark:text-white label-text">کد API وبسرویس پیامک قاصدک ( سایت ghasedak.me )</span></label>
        <input id="GHASEDAK_API_KEY" name="GHASEDAK_API_KEY"
               value="{{ App\Helpers\Configs::get('GHASEDAK_API_KEY') }}"
               type="text" placeholder="@lang('validation.attributes.GHASEDAK_SMS_API_KEY')"
               class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
        نمونه :
        <code style="direction: ltr"
              class="bg-green-500 text-neutral-900 py-1 px-2 rounded ms-auto block">
            کد ورود شما : <code style="direction: ltr !important;">%param1%</code>
            <br>
            {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
        </code>
    </div>

    <div x-show="send_ad_confirmation_sms_to_user === '1'">
        <div
            class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
            <label class="label"><span
                    class="dark:text-white label-text">نام قالب اطلاع تایید آگهی</span></label>
            <input id="GHASEDAK_AD_CONFIRM_PATTERN" name="GHASEDAK_AD_CONFIRM_PATTERN"
                   value="{{ App\Helpers\Configs::get('GHASEDAK_AD_CONFIRM_PATTERN') }}" type="text"
                   placeholder="نام قالب اطلاع تایید آگهی"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            نمونه :
            <code style="direction: ltr" class="bg-green-500 text-white py-1 px-2 rounded ms-auto block">
                آگهی %param1% تایید شد
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>
    </div>

    <div x-show="send_ad_rejection_sms_to_user === '1'">
        <div
            class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
            <label class="label"><span
                    class="dark:text-white label-text">نام قالب اطلاع رد آگهی</span></label>
            <input id="GHASEDAK_REJECT_CONFIRM_PATTERN" name="GHASEDAK_REJECT_CONFIRM_PATTERN"
                   value="{{ App\Helpers\Configs::get('GHASEDAK_REJECT_CONFIRM_PATTERN') }}" type="text"
                   placeholder="نام قالب اطلاع رد آگهی"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            نمونه :
            <code style="direction: ltr" class="bg-green-500 text-white py-1 px-2 rounded ms-auto block">
                آگهی %param1% رد شد
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>
    </div>

    <div x-show="new_ad_sms_to_admin === '1'">
        <div
            class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
            <label class="label"><span
                    class="dark:text-white label-text">نام قالب اطلاع ثبت آگهی جدید به مدیریت</span></label>
            <input id="GHASEDAK_ADMIN_NOTICE_NEW_AD_PATTERN" name="GHASEDAK_ADMIN_NOTICE_NEW_AD_PATTERN"
                   value="{{ App\Helpers\Configs::get('GHASEDAK_ADMIN_NOTICE_NEW_AD_PATTERN') }}" type="text"
                   placeholder="نام قالب اطلاع ثبت آگهی جدید به مدیریت"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            نمونه :
            <code style="direction: ltr" class="bg-green-500 text-white py-1 px-2 rounded ms-auto block">
                مدیر گرامی، آگهی %param1% ثبت شد
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>
    </div>
    <div x-show="send_ad_renewal_sms_to_user === '1'">
        <div
            class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
            <label class="label"><span
                    class="dark:text-white label-text">نام قالب یادآوری تمدید آگهی</span></label>
            <input id="GHASEDAK_AD_RENEWAL_PATTERN" name="GHASEDAK_AD_RENEWAL_PATTERN"
                   value="{{ App\Helpers\Configs::get('GHASEDAK_AD_RENEWAL_PATTERN') }}" type="text"
                   placeholder="نام قالب یادآوری تمدید آگهی"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            نمونه :
            <code style="direction: ltr" class="bg-green-500 text-white py-1 px-2 rounded ms-auto block">
                آگهی %param1% تا 3 روز آینده منقضی می‌شود
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>
    </div>

    <!-- Payment Security Patterns -->
    <div class="w-full form-control mb-4 border-2 border-solid border-blue-300 dark:border-blue-500 p-2 rounded-lg">
        <h3 class="text-lg font-semibold text-blue-600 dark:text-blue-400 mb-3">پترن‌های پرداخت امن</h3>

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">نام قالب پذیرش پرداخت امن توسط فروشنده ( به خریدار )</span></label>
            <input id="GHASEDAK_SECURE_PAYMENT_ACCEPT_PATTERN" name="GHASEDAK_SECURE_PAYMENT_ACCEPT_PATTERN"
                   value="{{ App\Helpers\Configs::get('GHASEDAK_SECURE_PAYMENT_ACCEPT_PATTERN') }}"
                   type="text" placeholder="نام قالب پذیرش پرداخت امن"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            نمونه :
            <code style="direction: ltr" class="bg-blue-500 text-white py-1 px-2 rounded ms-auto block">
                خریدار گرامی، پرداخت امن برای آگهی %param1% پذیرفته شد
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">نام قالب رد پرداخت امن توسط فروشنده</span></label>
            <input id="GHASEDAK_SECURE_PAYMENT_REJECT_PATTERN" name="GHASEDAK_SECURE_PAYMENT_REJECT_PATTERN"
                   value="{{ App\Helpers\Configs::get('GHASEDAK_SECURE_PAYMENT_REJECT_PATTERN') }}"
                   type="text" placeholder="نام قالب رد پرداخت امن"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            نمونه :
            <code style="direction: ltr" class="bg-rose-500 text-white py-1 px-2 rounded ms-auto block">
                خریدار گرامی، پرداخت امن برای آگهی %param1% رد شد
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">نام قالب اطلاع پرداخت امن جدید به فروشنده</span></label>
            <input id="GHASEDAK_SECURE_PAYMENT_NEW_PATTERN" name="GHASEDAK_SECURE_PAYMENT_NEW_PATTERN"
                   value="{{ App\Helpers\Configs::get('GHASEDAK_SECURE_PAYMENT_NEW_PATTERN') }}"
                   type="text" placeholder="نام قالب اطلاع پرداخت امن جدید"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            نمونه :
            <code style="direction: ltr" class="bg-green-500 text-white py-1 px-2 rounded ms-auto block">
                فروشنده گرامی، درخواست پرداخت امن جدیدی برای آگهی %param1% دریافت شد
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">نام قالب شکایت از فروشنده</span></label>
            <input id="GHASEDAK_SELLER_COMPLAINT_PATTERN" name="GHASEDAK_SELLER_COMPLAINT_PATTERN"
                   value="{{ App\Helpers\Configs::get('GHASEDAK_SELLER_COMPLAINT_PATTERN') }}"
                   type="text" placeholder="نام قالب شکایت از فروشنده"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            نمونه :
            <code style="direction: ltr" class="bg-orange-500 text-white py-1 px-2 rounded ms-auto block">
                فروشنده گرامی، شکایتی در مورد آگهی %param1% ثبت شده است
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>
    </div>
</div>
