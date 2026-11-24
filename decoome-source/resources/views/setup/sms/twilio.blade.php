<!------------------------------------------------------------------------------------------------------------------------------->
<!------------------------------------------------------------------------------------------------------------------------------->
<!----------------------------------------------------------- twilio ------------------------------------------------------------>
<!------------------------------------------------------------------------------------------------------------------------------->
<!------------------------------------------------------------------------------------------------------------------------------->

<div class="option" x-show="gateway === 'twilio'" name="twilio">

    <div
        class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
        <label class="label"><span class="dark:text-white label-text">TWILIO SID</span></label>
        <input id="TWILIO_SID" name="TWILIO_SID"
               value="{{ App\Helpers\Configs::get('TWILIO_SID') }}" type="text"
               placeholder="API KEY"
               class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
    </div>

    <div
        class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
        <label class="label"><span class="dark:text-white label-text">TWILIO AUTH TOKEN</span></label>
        <input id="TWILIO_AUTH_TOKEN" name="TWILIO_AUTH_TOKEN"
               value="{{ App\Helpers\Configs::get('TWILIO_AUTH_TOKEN') }}" type="text"
               placeholder="API KEY"
               class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
    </div>

    <div
        class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
        <label class="label"><span class="dark:text-white label-text">TWILIO PHONE NUMBER</span></label>
        <input id="TWILIO_PHONE_NUMBER" name="TWILIO_PHONE_NUMBER"
               value="{{ App\Helpers\Configs::get('TWILIO_PHONE_NUMBER') }}" type="text"
               placeholder="API KEY"
               class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
    </div>

    <!-- Payment Security Patterns -->
    <div class="w-full form-control mb-4 border-2 border-solid border-blue-300 dark:border-blue-500 p-2 rounded-lg">
        <h3 class="text-lg font-semibold text-blue-600 dark:text-blue-400 mb-3">پترن‌های پرداخت امن</h3>

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">پیام پذیرش پرداخت امن توسط فروشنده ( به خریدار )</span></label>
            <textarea id="TWILIO_SECURE_PAYMENT_ACCEPT_MESSAGE" name="TWILIO_SECURE_PAYMENT_ACCEPT_MESSAGE"
                      placeholder="پیام پذیرش پرداخت امن"
                      class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-20 border-slate-200">{{ App\Helpers\Configs::get('TWILIO_SECURE_PAYMENT_ACCEPT_MESSAGE', 'خریدار گرامی، پرداخت امن برای آگهی {ad_title} پذیرفته شد') }}</textarea>
            نمونه :
            <code class="bg-blue-500 text-white py-1 px-2 rounded ms-auto block">
                خریدار گرامی، پرداخت امن برای آگهی {ad_title} پذیرفته شد
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">پیام رد پرداخت امن توسط فروشنده</span></label>
            <textarea id="TWILIO_SECURE_PAYMENT_REJECT_MESSAGE" name="TWILIO_SECURE_PAYMENT_REJECT_MESSAGE"
                      placeholder="پیام رد پرداخت امن"
                      class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-20 border-slate-200">{{ App\Helpers\Configs::get('TWILIO_SECURE_PAYMENT_REJECT_MESSAGE', 'خریدار گرامی، پرداخت امن برای آگهی {ad_title} رد شد') }}</textarea>
            نمونه :
            <code class="bg-rose-500 text-white py-1 px-2 rounded ms-auto block">
                خریدار گرامی، پرداخت امن برای آگهی {ad_title} رد شد
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">پیام اطلاع پرداخت امن جدید به فروشنده</span></label>
            <textarea id="TWILIO_SECURE_PAYMENT_NEW_MESSAGE" name="TWILIO_SECURE_PAYMENT_NEW_MESSAGE"
                      placeholder="پیام اطلاع پرداخت امن جدید"
                      class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-20 border-slate-200">{{ App\Helpers\Configs::get('TWILIO_SECURE_PAYMENT_NEW_MESSAGE', 'فروشنده گرامی، درخواست پرداخت امن جدیدی برای آگهی {ad_title} دریافت شد') }}</textarea>
            نمونه :
            <code class="bg-green-500 text-white py-1 px-2 rounded ms-auto block">
                فروشنده گرامی، درخواست پرداخت امن جدیدی برای آگهی {ad_title} دریافت شد
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">پیام شکایت از فروشنده</span></label>
            <textarea id="TWILIO_SELLER_COMPLAINT_MESSAGE" name="TWILIO_SELLER_COMPLAINT_MESSAGE"
                      placeholder="پیام شکایت از فروشنده"
                      class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-20 border-slate-200">{{ App\Helpers\Configs::get('TWILIO_SELLER_COMPLAINT_MESSAGE', 'فروشنده گرامی، شکایتی در مورد آگهی {ad_title} ثبت شده است') }}</textarea>
            نمونه :
            <code class="bg-orange-500 text-white py-1 px-2 rounded ms-auto block">
                فروشنده گرامی، شکایتی در مورد آگهی {ad_title} ثبت شده است
                <br>
                {{ \App\Helpers\Configs::get('site_name') . ' - ' . $_SERVER['SERVER_NAME']}}
            </code>
        </div>
    </div>
</div>
