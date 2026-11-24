<!------------------------------------------------------------------------------------------------------------------------------->
<!------------------------------------------------------------------------------------------------------------------------------->
<!---------------------------------------------------------- ippanel ------------------------------------------------------------>
<!------------------------------------------------------------------------------------------------------------------------------->
<!------------------------------------------------------------------------------------------------------------------------------->

<div class="option" x-show="gateway === 'ippanel'" name="ippanel">

    @if($panel == 'ippanel')
        <p class="block p-2 my-2 text-sm font-light rounded-lg bg-slate-100/30 dark:bg-gray-800/30 text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
            وبسایت انتخابی شما از وبسرویس
            سراسری ippanel استفاده می‌کند، انتخاب شما برروی سرویس api سراسری تنظیم گردید</p>
    @endif

    <div
        class="w-full p-2 mb-4 border-2 border-gray-300 border-solid rounded-lg form-control dark:border-gray-500">
        <label class="label"><span class="dark:text-white label-text">API KEY</span></label>
        <input id="IPPANNEL_API" name="IPPANNEL_API"
               value="{{ App\Helpers\Configs::get('IPPANNEL_API') }}" type="text"
               placeholder="API KEY"
               class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200">
    </div>
    <div
        class="w-full p-2 mb-4 border-2 border-gray-300 border-solid rounded-lg form-control dark:border-gray-500">
        <label class="label"><span
                class="dark:text-white label-text">شماره پیامک ( با 98 شروع شود - بدون + )</span></label>
        <input style="direction: ltr;" id="IPPANNEL_NUMBER" name="IPPANNEL_NUMBER"
               value="{{ App\Helpers\Configs::get('IPPANNEL_NUMBER') }}" type="text"
               placeholder="شماره"
               class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200">
    </div>

    <div
        class="w-full p-2 mb-4 border-2 border-gray-300 border-solid rounded-lg form-control dark:border-gray-500">
        <label class="label"><span class="dark:text-white label-text">کد پترن کد ورود</span></label>
        <input id="IPPANNEL_PATTERN" name="IPPANNEL_PATTERN"
               value="{{ App\Helpers\Configs::get('IPPANNEL_PATTERN') }}"
               type="text" placeholder="کد پترن"
               class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200">
        نمونه :
        <code class="block px-2 py-1 text-white bg-green-500 rounded ms-auto">
            کد تایید شما %otp_code% می‌باشد
            <br>
            {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
        </code>
    </div>

    <div x-show="send_ad_confirmation_sms_to_user === '1'">
        <div
            class="w-full p-2 mb-4 border-2 border-gray-300 border-solid rounded-lg form-control dark:border-gray-500">
            <label class="label"><span
                    class="dark:text-white label-text">کد پترن اطلاع تایید آگهی</span></label>
            <input id="IPPANNEL_AD_CONFIRM_PATTERN" name="IPPANNEL_AD_CONFIRM_PATTERN"
                   value="{{ App\Helpers\Configs::get('IPPANNEL_AD_CONFIRM_PATTERN') }}" type="text"
                   placeholder="کد پترن اطلاع تایید آگهی"
                   class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200">
            نمونه :
            <code class="block px-2 py-1 text-white bg-green-500 rounded ms-auto">
                آگهی %ad_title% تایید شد
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>

    </div>
    <div x-show="send_ad_rejection_sms_to_user === '1'">
        <div
            class="w-full p-2 mb-4 border-2 border-gray-300 border-solid rounded-lg form-control dark:border-gray-500">
            <label class="label"><span
                    class="dark:text-white label-text">کد پترن اطلاع رد آگهی</span></label>
            <input id="IPPANNEL_REJECT_CONFIRM_PATTERN" name="IPPANNEL_REJECT_CONFIRM_PATTERN"
                   value="{{ App\Helpers\Configs::get('IPPANNEL_REJECT_CONFIRM_PATTERN') }}"
                   type="text"
                   placeholder="کد پترن اطلاع تایید آگهی"
                   class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200">
            نمونه :
            <code class="block px-2 py-1 text-white bg-green-500 rounded ms-auto">
                آگهی %ad_title% رد شد
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>
    </div>
    <div x-show="new_ad_sms_to_admin === '1'">
        <div
            class="w-full p-2 mb-4 border-2 border-gray-300 border-solid rounded-lg form-control dark:border-gray-500">
            <label class="label"><span
                    class="dark:text-white label-text">کد پترن اطلاع اطلاع رسانی آگهی جدید به مدیریت</span></label>
            <input id="IPPANNEL_ADMIN_NOTICE_NEW_AD_PATTERN"
                   name="IPPANNEL_ADMIN_NOTICE_NEW_AD_PATTERN"
                   value="{{ App\Helpers\Configs::get('IPPANNEL_ADMIN_NOTICE_NEW_AD_PATTERN') }}"
                   type="text"
                   placeholder="کد پترن اطلاع تایید آگهی"
                   class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200">
            نمونه :
            <code class="block px-2 py-1 text-white bg-green-500 rounded ms-auto">
                مدیر گرامی، آگهی جدیدی با عنوان %ad_title% ثبت شد
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>
    </div>
    <div x-show="send_ad_renewal_sms_to_user === '1'">
        <div
            class="w-full p-2 mb-4 border-2 border-gray-300 border-solid rounded-lg form-control dark:border-gray-500">
            <label class="label"><span
                    class="dark:text-white label-text">کد پترن یادآوری تمدید آگهی</span></label>
            <input id="IPPANNEL_AD_RENEWAL_PATTERN" name="IPPANNEL_AD_RENEWAL_PATTERN"
                   value="{{ App\Helpers\Configs::get('IPPANNEL_AD_RENEWAL_PATTERN') }}" type="text"
                   placeholder="کد پترن یادآوری تمدید آگهی"
                   class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200">
            نمونه :
            <code class="block px-2 py-1 text-white bg-green-500 rounded ms-auto">
                آگهی %ad_title% تا 3 روز آینده منقضی می‌شود
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>
    </div>

    <!-- Payment Security Patterns -->
    <div class="w-full p-2 mb-4 border-2 border-blue-300 border-solid rounded-lg form-control dark:border-blue-500">
        <h3 class="mb-3 text-lg font-semibold text-blue-600 dark:text-blue-400">پترن‌های پرداخت امن</h3>

        <div class="w-full mb-4 form-control">
            <label class="label"><span class="dark:text-white label-text">کد پترن پذیرش پرداخت امن توسط فروشنده ( به خریدار )</span></label>
            <input id="IPPANNEL_SECURE_PAYMENT_ACCEPT_PATTERN" name="IPPANNEL_SECURE_PAYMENT_ACCEPT_PATTERN"
                   value="{{ App\Helpers\Configs::get('IPPANNEL_SECURE_PAYMENT_ACCEPT_PATTERN') }}"
                   type="text" placeholder="کد پترن پذیرش پرداخت امن"
                   class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200">
            نمونه :
            <code class="block px-2 py-1 text-white bg-blue-500 rounded ms-auto">
                خریدار گرامی، پرداخت امن برای آگهی %ad_title% پذیرفته شد
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>

        <div class="w-full mb-4 form-control">
            <label class="label"><span class="dark:text-white label-text">کد پترن رد پرداخت امن توسط فروشنده</span></label>
            <input id="IPPANNEL_SECURE_PAYMENT_REJECT_PATTERN" name="IPPANNEL_SECURE_PAYMENT_REJECT_PATTERN"
                   value="{{ App\Helpers\Configs::get('IPPANNEL_SECURE_PAYMENT_REJECT_PATTERN') }}"
                   type="text" placeholder="کد پترن رد پرداخت امن"
                   class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200">
            نمونه :
            <code class="block px-2 py-1 text-white bg-rose-500 rounded ms-auto">
                خریدار گرامی، پرداخت امن برای آگهی %ad_title% رد شد
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>

        <div class="w-full mb-4 form-control">
            <label class="label"><span class="dark:text-white label-text">کد پترن اطلاع پرداخت امن جدید به فروشنده</span></label>
            <input id="IPPANNEL_SECURE_PAYMENT_NEW_PATTERN" name="IPPANNEL_SECURE_PAYMENT_NEW_PATTERN"
                   value="{{ App\Helpers\Configs::get('IPPANNEL_SECURE_PAYMENT_NEW_PATTERN') }}"
                   type="text" placeholder="کد پترن اطلاع پرداخت امن جدید"
                   class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200">
            نمونه :
            <code class="block px-2 py-1 text-white bg-green-500 rounded ms-auto">
                فروشنده گرامی، درخواست پرداخت امن جدیدی برای آگهی %ad_title% دریافت شد
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>

        <div class="w-full mb-4 form-control">
            <label class="label"><span class="dark:text-white label-text">کد پترن شکایت از فروشنده</span></label>
            <input id="IPPANNEL_SELLER_COMPLAINT_PATTERN" name="IPPANNEL_SELLER_COMPLAINT_PATTERN"
                   value="{{ App\Helpers\Configs::get('IPPANNEL_SELLER_COMPLAINT_PATTERN') }}"
                   type="text" placeholder="کد پترن شکایت از فروشنده"
                   class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200">
            نمونه :
            <code class="block px-2 py-1 text-white bg-orange-500 rounded ms-auto">
                فروشنده گرامی، شکایتی در مورد آگهی %ad_title% ثبت شده است
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>
    </div>
</div>
