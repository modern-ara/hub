<!------------------------------------------------------------------------------------------------------------------------------->
<!------------------------------------------------------------------------------------------------------------------------------->
<!---------------------------------------------------------- smsir ------------------------------------------------------------>
<!------------------------------------------------------------------------------------------------------------------------------->
<!------------------------------------------------------------------------------------------------------------------------------->

<div class="option" x-show="gateway === 'smsir'" name="smsir">

    <div
        class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
        <label class="label"><span class="dark:text-white label-text">کد API وبسرویس پیامک سایت sms.ir</span></label>
        <input id="SMSIR_API_KEY" name="SMSIR_API_KEY"
               value="{{ App\Helpers\Configs::get('SMSIR_API_KEY') }}"
               type="text" placeholder="SMSIR_API_KEY"
               class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
    </div>

    <div
        class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
        <label class="label"><span
                class="dark:text-white label-text">شناسه قالب کد ورود</span></label>
        <input id="SMSIR_OTP_TEMPLATE_ID" name="SMSIR_OTP_TEMPLATE_ID"
               value="{{ App\Helpers\Configs::get('SMSIR_OTP_TEMPLATE_ID') }}" type="text"
               placeholder="SMSIR_OTP_TEMPLATE_ID"
               class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
        نمونه :
        <code class="bg-green-500 text-white py-1 px-2 rounded ms-auto block">
            کد تایید شما #OTPCODE#
            <br>
            {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
        </code>
    </div>

    <div x-show="send_ad_confirmation_sms_to_user === '1'">
        <div
            class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
            <label class="label"><span
                    class="dark:text-white label-text">شناسه عددی قالب اطلاع تایید آگهی</span></label>
            <input id="SMSIR_AD_CONFIRM_PATTERN" name="SMSIR_AD_CONFIRM_PATTERN"
                   value="{{ App\Helpers\Configs::get('SMSIR_AD_CONFIRM_PATTERN') }}" type="text"
                   placeholder="شناسه قالب اطلاع تایید آگهی"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            نمونه :
            <code class="bg-green-500 text-white py-1 px-2 rounded ms-auto block">
                آگهی #AD_NAME# منتشر شد
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>

    </div>
    <div x-show="send_ad_rejection_sms_to_user === '1'">
        <div
            class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
            <label class="label"><span class="dark:text-white label-text">شناسه عددی قالب اطلاع رد آگهی</span></label>
            <input id="SMSIR_AD_REJECT_PATTERN" name="SMSIR_AD_REJECT_PATTERN"
                   value="{{ App\Helpers\Configs::get('SMSIR_AD_REJECT_PATTERN') }}" type="text"
                   placeholder="شناسه قالب اطلاع رد آگهی"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            نمونه :
            <code class="bg-green-500 text-white py-1 px-2 rounded ms-auto block">
                آگهی #AD_NAME# رد شد
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>

    </div>
    <div x-show="new_ad_sms_to_admin === '1'">
        <div
            class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
            <label class="label"><span
                    class="dark:text-white label-text">شناسه عددی قالب اطلاع ثبت آگهی جدید به مدیریت</span></label>
            <input id="SMSIR_ADMIN_NOTICE_NEW_AD_PATTERN" name="SMSIR_ADMIN_NOTICE_NEW_AD_PATTERN"
                   value="{{ App\Helpers\Configs::get('SMSIR_ADMIN_NOTICE_NEW_AD_PATTERN') }}"
                   type="text"
                   placeholder="شناسه قالب اطلاع ثبت آگهی جدید به مدیریت"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            نمونه :
            <code class="bg-green-500 text-white py-1 px-2 rounded ms-auto block">
                مدیر گرامی، آگهی #AD_NAME# ثبت شده و در انتظار تایید می‌باشد
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>
    </div>
    <div x-show="send_ad_renewal_sms_to_user === '1'">
        <div
            class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
            <label class="label"><span
                    class="dark:text-white label-text">شناسه عددی قالب یادآوری تمدید آگهی</span></label>
            <input id="SMSIR_AD_RENEWAL_PATTERN" name="SMSIR_AD_RENEWAL_PATTERN"
                   value="{{ App\Helpers\Configs::get('SMSIR_AD_RENEWAL_PATTERN') }}" type="text"
                   placeholder="شناسه قالب یادآوری تمدید آگهی"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            نمونه :
            <code class="bg-green-500 text-white py-1 px-2 rounded ms-auto block">
                آگهی #AD_NAME# تا 3 روز آینده منقضی می‌شود
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>
    </div>

    <!-- Payment Security Patterns -->
    <div class="w-full form-control mb-4 border-2 border-solid border-blue-300 dark:border-blue-500 p-2 rounded-lg">
        <h3 class="text-lg font-semibold text-blue-600 dark:text-blue-400 mb-3">پترن‌های پرداخت امن</h3>

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">شناسه عددی قالب پذیرش پرداخت امن توسط فروشنده ( به خریدار )</span></label>
            <input id="SMSIR_SECURE_PAYMENT_ACCEPT_PATTERN" name="SMSIR_SECURE_PAYMENT_ACCEPT_PATTERN"
                   value="{{ App\Helpers\Configs::get('SMSIR_SECURE_PAYMENT_ACCEPT_PATTERN') }}"
                   type="text" placeholder="شناسه قالب پذیرش پرداخت امن"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            نمونه :
            <code class="bg-blue-500 text-white py-1 px-2 rounded ms-auto block">
                خریدار گرامی، پرداخت امن برای آگهی #AD_NAME# پذیرفته شد
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">شناسه عددی قالب رد پرداخت امن توسط فروشنده</span></label>
            <input id="SMSIR_SECURE_PAYMENT_REJECT_PATTERN" name="SMSIR_SECURE_PAYMENT_REJECT_PATTERN"
                   value="{{ App\Helpers\Configs::get('SMSIR_SECURE_PAYMENT_REJECT_PATTERN') }}"
                   type="text" placeholder="شناسه قالب رد پرداخت امن"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            نمونه :
            <code class="bg-rose-500 text-white py-1 px-2 rounded ms-auto block">
                خریدار گرامی، پرداخت امن برای آگهی #AD_NAME# رد شد
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">شناسه عددی قالب اطلاع پرداخت امن جدید به فروشنده</span></label>
            <input id="SMSIR_SECURE_PAYMENT_NEW_PATTERN" name="SMSIR_SECURE_PAYMENT_NEW_PATTERN"
                   value="{{ App\Helpers\Configs::get('SMSIR_SECURE_PAYMENT_NEW_PATTERN') }}"
                   type="text" placeholder="شناسه قالب اطلاع پرداخت امن جدید"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            نمونه :
            <code class="bg-green-500 text-white py-1 px-2 rounded ms-auto block">
                فروشنده گرامی، درخواست پرداخت امن جدیدی برای آگهی #AD_NAME# دریافت شد
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">شناسه عددی قالب شکایت از فروشنده</span></label>
            <input id="SMSIR_SELLER_COMPLAINT_PATTERN" name="SMSIR_SELLER_COMPLAINT_PATTERN"
                   value="{{ App\Helpers\Configs::get('SMSIR_SELLER_COMPLAINT_PATTERN') }}"
                   type="text" placeholder="شناسه قالب شکایت از فروشنده"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            نمونه :
            <code class="bg-orange-500 text-white py-1 px-2 rounded ms-auto block">
                فروشنده گرامی، شکایتی در مورد آگهی #AD_NAME# ثبت شده است
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>
    </div>
</div>
