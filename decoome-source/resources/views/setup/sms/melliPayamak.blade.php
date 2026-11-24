<!------------------------------------------------------------------------------------------------------------------------------->
<!------------------------------------------------------------------------------------------------------------------------------->
<!---------------------------------------------------------- melipayamak ------------------------------------------------------------>
<!------------------------------------------------------------------------------------------------------------------------------->
<!------------------------------------------------------------------------------------------------------------------------------->

<div class="option" x-show="gateway === 'melipayamak'" name="MELIPAYAMAK">
    <div
        class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
        <label class="label"><span class="dark:text-white label-text">نام کاربری ( شماره تلفن اصلی شما ) در سایت ملی پیامک</span></label>
        <input id="MELI_PAYAMAK_USERNAME" name="MELI_PAYAMAK_USERNAME"
               value="{{ App\Helpers\Configs::get('MELI_PAYAMAK_USERNAME') }}" type="text"
               placeholder="MELI_PAYAMAK_USERNAME"
               class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
    </div>

    <div
        class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
        <label class="label"><span class="dark:text-white label-text">کد API وبسرویس پیامک سایت ملی پیامک</span></label>
        <input id="MELI_PAYAMAK_API_KEY" name="MELI_PAYAMAK_API_KEY"
               value="{{ App\Helpers\Configs::get('MELI_PAYAMAK_API_KEY') }}" type="text"
               placeholder="MELI_PAYAMAK_API_KEY"
               class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
    </div>

    <div
        class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
        <label class="label"><span class="dark:text-white label-text">قالب کد ورود</span></label>
        <input id="MELIPAYAMAK_OTP_TEMPLATE" name="MELIPAYAMAK_OTP_TEMPLATE"
               value="{{ App\Helpers\Configs::get('MELIPAYAMAK_OTP_TEMPLATE') }}" type="text"
               placeholder="MELIPAYAMAK_OTP_TEMPLATE"
               class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
        نمونه :
        <code class="bg-green-500 text-white py-1 px-2 rounded ms-auto block">
            کد تایید شما {0}
            <br>
            {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
        </code>
    </div>

    <div x-show="send_ad_confirmation_sms_to_user === '1'">
        <div
            class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
            <label class="label"><span class="dark:text-white label-text">شناسه قالب اطلاع تایید آگهی</span></label>
            <input id="MELIPAYAMAK_CONFIRM_TEMPLATE" name="MELIPAYAMAK_CONFIRM_TEMPLATE"
                   value="{{ App\Helpers\Configs::get('MELIPAYAMAK_CONFIRM_TEMPLATE') }}"
                   type="text"
                   placeholder="شناسه قالب اطلاع تایید آگهی"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            نمونه :
            <code class="bg-green-500 text-white py-1 px-2 rounded ms-auto block">
                کاربر گرامی، آگهی {0} تایید شد
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>
    </div>

    <div x-show="send_ad_rejection_sms_to_user === '1'">
        <div
            class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
            <label class="label"><span
                    class="dark:text-white label-text">شناسه قالب اطلاع رد آگهی</span></label>
            <input id="MELIPAYAMAK_REJECT_PATTERN" name="MELIPAYAMAK_REJECT_PATTERN"
                   value="{{ App\Helpers\Configs::get('MELIPAYAMAK_REJECT_PATTERN') }}" type="text"
                   placeholder="شناسه قالب اطلاع رد آگهی"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            نمونه :
            <code class="bg-green-500 text-white py-1 px-2 rounded ms-auto block">
                کاربر گرامی، آگهی {0} رد شد
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>
    </div>
    <div x-show="new_ad_sms_to_admin === '1'">
        <div
            class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
            <label class="label"><span
                    class="dark:text-white label-text">شناسه قالب اطلاع ثبت آگهی جدید به مدیریت</span></label>
            <input id="MELIPAYAMAK_ADMIN_NOTICE_NEW_AD_PATTERN"
                   name="MELIPAYAMAK_ADMIN_NOTICE_NEW_AD_PATTERN"
                   value="{{ App\Helpers\Configs::get('MELIPAYAMAK_ADMIN_NOTICE_NEW_AD_PATTERN') }}"
                   type="text"
                   placeholder="شناسه قالب اطلاع ثبت آگهی جدید به مدیریت"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            نمونه :
            <code class="bg-green-500 text-white py-1 px-2 rounded ms-auto block">
                مدیر گرامی، آگهی {0} در انتظار تایید می‌باشد
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>
    </div>
    <div x-show="send_ad_renewal_sms_to_user === '1'">
        <div
            class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
            <label class="label"><span
                    class="dark:text-white label-text">شناسه قالب یادآوری تمدید آگهی</span></label>
            <input id="MELIPAYAMAK_AD_RENEWAL_PATTERN" name="MELIPAYAMAK_AD_RENEWAL_PATTERN"
                   value="{{ App\Helpers\Configs::get('MELIPAYAMAK_AD_RENEWAL_PATTERN') }}"
                   type="text"
                   placeholder="شناسه قالب یادآوری تمدید آگهی"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            نمونه :
            <code class="bg-green-500 text-white py-1 px-2 rounded ms-auto block">
                کاربر گرامی، آگهی {0} تا 3 روز آینده منقضی می‌شود
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>
    </div>

    <!-- Payment Security Patterns -->
    <div class="w-full form-control mb-4 border-2 border-solid border-blue-300 dark:border-blue-500 p-2 rounded-lg">
        <h3 class="text-lg font-semibold text-blue-600 dark:text-blue-400 mb-3">پترن‌های پرداخت امن</h3>

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">شناسه قالب پذیرش پرداخت امن توسط فروشنده ( به خریدار )</span></label>
            <input id="MELIPAYAMAK_SECURE_PAYMENT_ACCEPT_PATTERN" name="MELIPAYAMAK_SECURE_PAYMENT_ACCEPT_PATTERN"
                   value="{{ App\Helpers\Configs::get('MELIPAYAMAK_SECURE_PAYMENT_ACCEPT_PATTERN') }}"
                   type="text" placeholder="شناسه قالب پذیرش پرداخت امن"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            نمونه :
            <code class="bg-blue-500 text-white py-1 px-2 rounded ms-auto block">
                خریدار گرامی، پرداخت امن برای آگهی {0} پذیرفته شد
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">شناسه قالب رد پرداخت امن توسط فروشنده</span></label>
            <input id="MELIPAYAMAK_SECURE_PAYMENT_REJECT_PATTERN" name="MELIPAYAMAK_SECURE_PAYMENT_REJECT_PATTERN"
                   value="{{ App\Helpers\Configs::get('MELIPAYAMAK_SECURE_PAYMENT_REJECT_PATTERN') }}"
                   type="text" placeholder="شناسه قالب رد پرداخت امن"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            نمونه :
            <code class="bg-rose-500 text-white py-1 px-2 rounded ms-auto block">
                خریدار گرامی، پرداخت امن برای آگهی {0} رد شد
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">شناسه قالب اطلاع پرداخت امن جدید به فروشنده</span></label>
            <input id="MELIPAYAMAK_SECURE_PAYMENT_NEW_PATTERN" name="MELIPAYAMAK_SECURE_PAYMENT_NEW_PATTERN"
                   value="{{ App\Helpers\Configs::get('MELIPAYAMAK_SECURE_PAYMENT_NEW_PATTERN') }}"
                   type="text" placeholder="شناسه قالب اطلاع پرداخت امن جدید"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            نمونه :
            <code class="bg-green-500 text-white py-1 px-2 rounded ms-auto block">
                فروشنده گرامی، درخواست پرداخت امن جدیدی برای آگهی {0} دریافت شد
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">شناسه قالب شکایت از فروشنده</span></label>
            <input id="MELIPAYAMAK_SELLER_COMPLAINT_PATTERN" name="MELIPAYAMAK_SELLER_COMPLAINT_PATTERN"
                   value="{{ App\Helpers\Configs::get('MELIPAYAMAK_SELLER_COMPLAINT_PATTERN') }}"
                   type="text" placeholder="شناسه قالب شکایت از فروشنده"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            نمونه :
            <code class="bg-orange-500 text-white py-1 px-2 rounded ms-auto block">
                فروشنده گرامی، شکایتی در مورد آگهی {0} ثبت شده است
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>
    </div>
</div>
