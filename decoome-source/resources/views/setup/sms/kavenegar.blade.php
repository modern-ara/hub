<!------------------------------------------------------------------------------------------------------------------------------->
<!------------------------------------------------------------------------------------------------------------------------------->
<!---------------------------------------------------------- kavenegar ------------------------------------------------------------>
<!------------------------------------------------------------------------------------------------------------------------------->
<!------------------------------------------------------------------------------------------------------------------------------->

<div class="option" x-show="gateway === 'kavenegar'" name="kavenegar">
    <div
        class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
        <label class="label"><span class="dark:text-white label-text">کد API وبسرویس پیامک سایت کاوه نگار</span></label>
        <input id="KAVENEGAR_API_KEY" name="KAVENEGAR_API_KEY"
               value="{{ App\Helpers\Configs::get('KAVENEGAR_API_KEY') }}" type="text"
               placeholder="KAVENEGAR_API_KEY"
               class="w-full bg-white border-gray-400 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white">
    </div>

    <div
        class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
        <label class="label"><span class="dark:text-white label-text">قالب کد ورود</span></label>
        <input id="KAVENEGAR_OTP_TEMPLATE" name="KAVENEGAR_OTP_TEMPLATE"
               value="{{ App\Helpers\Configs::get('KAVENEGAR_OTP_TEMPLATE') }}" type="text"
               placeholder="KAVENEGAR_OTP_TEMPLATE"
               class="w-full bg-white border-gray-400 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white">
        نمونه :
        <code class="bg-green-500 text-white py-1 px-2 rounded ms-auto block">
            کد تایید شما %token
            <br>
            {{ \App\Helpers\Configs::get('site_name') }}
        </code>
    </div>

    <div x-show="send_ad_confirmation_sms_to_user === '1'">
        <div
            class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
            <label class="label"><span class="dark:text-white label-text">شناسه قالب اطلاع تایید آگهی</span></label>
            <input id="KAVENEGAR_CONFIRM_TEMPLATE" name="KAVENEGAR_CONFIRM_TEMPLATE"
                   value="{{ App\Helpers\Configs::get('KAVENEGAR_CONFIRM_TEMPLATE') }}" type="text"
                   placeholder="شناسه قالب اطلاع تایید آگهی"
                   class="w-full bg-white border-gray-400 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white">
            نمونه :
            <code class="bg-green-500 text-white py-1 px-2 rounded ms-auto block">
                کاربر گرامی، آگهی %token20 تایید شد %token
                <br>
                {{ \App\Helpers\Configs::get('site_name') }}
            </code>
            <span class="bg-slate-100 dark:bg-gray-800 p-2 rounded-lg text-sm my-2 block">با توجه به الزام استفاده از %token در پنل پیامک کاوه نگار، به جای %token نقطه ارسال خواهد شد، پیشنهاد ما درج %token در انتهای جمله می‌باشد</span>
        </div>
    </div>
    <div x-show="send_ad_rejection_sms_to_user === '1'">
        <div
            class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
            <label class="label"><span
                    class="dark:text-white label-text">شناسه قالب اطلاع رد آگهی</span></label>
            <input id="KAVENEGAR_REJECT_CONFIRM_PATTERN" name="KAVENEGAR_REJECT_CONFIRM_PATTERN"
                   value="{{ App\Helpers\Configs::get('KAVENEGAR_REJECT_CONFIRM_PATTERN') }}"
                   type="text"
                   placeholder="شناسه قالب اطلاع رد آگهی"
                   class="w-full bg-white border-gray-400 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white">
            نمونه :
            <code class="bg-green-500 text-white py-1 px-2 rounded ms-auto block">
                کاربر گرامی، آگهی %token20 رد شد %token
                <br>
                {{ \App\Helpers\Configs::get('site_name') }}
            </code>
            <span class="bg-slate-100 dark:bg-gray-800 p-2 rounded-lg text-sm my-2 block">با توجه به الزام استفاده از %token در پنل پیامک کاوه نگار، به جای %token نقطه ارسال خواهد شد، پیشنهاد ما درج %token در انتهای جمله می‌باشد</span>
        </div>
    </div>
    <div x-show="new_ad_sms_to_admin === '1'">
        <div
            class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
            <label class="label"><span
                    class="dark:text-white label-text">شناسه قالب اطلاع ثبت آگهی جدید به مدیریت</span></label>
            <input id="KAVENEGAR_ADMIN_NOTICE_NEW_AD_PATTERN"
                   name="KAVENEGAR_ADMIN_NOTICE_NEW_AD_PATTERN"
                   value="{{ App\Helpers\Configs::get('KAVENEGAR_ADMIN_NOTICE_NEW_AD_PATTERN') }}"
                   type="text"
                   placeholder="شناسه قالب اطلاع ثبت آگهی جدید به مدیریت"
                   class="w-full bg-white border-gray-400 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white">
            نمونه :
            <code class="bg-green-500 text-white py-1 px-2 rounded ms-auto block">
                مدیر گرامی، آگهی %token20 در انتظار تایید می‌باشد %token
                <br>
                {{ \App\Helpers\Configs::get('site_name') }}
            </code>
            <span class="bg-slate-100 dark:bg-gray-800 p-2 rounded-lg text-sm my-2 block">با توجه به الزام استفاده از %token در پنل پیامک کاوه نگار، به جای %token نقطه ارسال خواهد شد، پیشنهاد ما درج %token در انتهای جمله می‌باشد</span>
        </div>
    </div>
    <div x-show="send_ad_renewal_sms_to_user === '1'">
        <div
            class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
            <label class="label"><span
                    class="dark:text-white label-text">شناسه قالب یادآوری تمدید آگهی</span></label>
            <input id="KAVENEGAR_AD_RENEWAL_PATTERN" name="KAVENEGAR_AD_RENEWAL_PATTERN"
                   value="{{ App\Helpers\Configs::get('KAVENEGAR_AD_RENEWAL_PATTERN') }}" type="text"
                   placeholder="شناسه قالب یادآوری تمدید آگهی"
                   class="w-full bg-white border-gray-400 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white">
            نمونه :
            <code class="bg-green-500 text-white py-1 px-2 rounded ms-auto block">
                کاربر گرامی، آگهی %token20 تا 3 روز آینده منقضی می‌شود %token
                <br>
                {{ \App\Helpers\Configs::get('site_name') }}
            </code>
            <span class="bg-slate-100 dark:bg-gray-800 p-2 rounded-lg text-sm my-2 block">با توجه به الزام استفاده از %token در پنل پیامک کاوه نگار، به جای %token نقطه ارسال خواهد شد، پیشنهاد ما درج %token در انتهای جمله می‌باشد</span>
        </div>
    </div>

    <!-- Payment Security Patterns -->
    <div class="w-full form-control mb-4 border-2 border-solid border-blue-300 dark:border-blue-500 p-2 rounded-lg">
        <h3 class="text-lg font-semibold text-blue-600 dark:text-blue-400 mb-3">پترن‌های پرداخت امن</h3>

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">شناسه قالب پذیرش پرداخت امن توسط فروشنده ( به خریدار )</span></label>
            <input id="KAVENEGAR_SECURE_PAYMENT_ACCEPT_PATTERN" name="KAVENEGAR_SECURE_PAYMENT_ACCEPT_PATTERN"
                   value="{{ App\Helpers\Configs::get('KAVENEGAR_SECURE_PAYMENT_ACCEPT_PATTERN') }}"
                   type="text" placeholder="شناسه قالب پذیرش پرداخت امن"
                   class="w-full bg-white border-gray-400 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white">
            نمونه :
            <code class="bg-blue-500 text-white py-1 px-2 rounded ms-auto block">
                خریدار گرامی، پرداخت امن برای آگهی %token20 پذیرفته شد %token
                <br>
                {{ \App\Helpers\Configs::get('site_name') }}
            </code>
            <span class="bg-slate-100 dark:bg-gray-800 p-2 rounded-lg text-sm my-2 block">با توجه به الزام استفاده از %token در پنل پیامک کاوه نگار، به جای %token نقطه ارسال خواهد شد، پیشنهاد ما درج %token در انتهای جمله می‌باشد</span>
        </div>

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">شناسه قالب رد پرداخت امن توسط فروشنده</span></label>
            <input id="KAVENEGAR_SECURE_PAYMENT_REJECT_PATTERN" name="KAVENEGAR_SECURE_PAYMENT_REJECT_PATTERN"
                   value="{{ App\Helpers\Configs::get('KAVENEGAR_SECURE_PAYMENT_REJECT_PATTERN') }}"
                   type="text" placeholder="شناسه قالب رد پرداخت امن"
                   class="w-full bg-white border-gray-400 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white">
            نمونه :
            <code class="bg-rose-500 text-white py-1 px-2 rounded ms-auto block">
                خریدار گرامی، پرداخت امن برای آگهی %token20 رد شد %token
                <br>
                {{ \App\Helpers\Configs::get('site_name') }}
            </code>
            <span class="bg-slate-100 dark:bg-gray-800 p-2 rounded-lg text-sm my-2 block">با توجه به الزام استفاده از %token در پنل پیامک کاوه نگار، به جای %token نقطه ارسال خواهد شد، پیشنهاد ما درج %token در انتهای جمله می‌باشد</span>
        </div>

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">شناسه قالب اطلاع پرداخت امن جدید به فروشنده</span></label>
            <input id="KAVENEGAR_SECURE_PAYMENT_NEW_PATTERN" name="KAVENEGAR_SECURE_PAYMENT_NEW_PATTERN"
                   value="{{ App\Helpers\Configs::get('KAVENEGAR_SECURE_PAYMENT_NEW_PATTERN') }}"
                   type="text" placeholder="شناسه قالب اطلاع پرداخت امن جدید"
                   class="w-full bg-white border-gray-400 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white">
            نمونه :
            <code class="bg-green-500 text-white py-1 px-2 rounded ms-auto block">
                فروشنده گرامی، درخواست پرداخت امن جدیدی برای آگهی %token20 دریافت شد %token
                <br>
                {{ \App\Helpers\Configs::get('site_name') }}
            </code>
            <span class="bg-slate-100 dark:bg-gray-800 p-2 rounded-lg text-sm my-2 block">با توجه به الزام استفاده از %token در پنل پیامک کاوه نگار، به جای %token نقطه ارسال خواهد شد، پیشنهاد ما درج %token در انتهای جمله می‌باشد</span>
        </div>

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">شناسه قالب شکایت از فروشنده</span></label>
            <input id="KAVENEGAR_SELLER_COMPLAINT_PATTERN" name="KAVENEGAR_SELLER_COMPLAINT_PATTERN"
                   value="{{ App\Helpers\Configs::get('KAVENEGAR_SELLER_COMPLAINT_PATTERN') }}"
                   type="text" placeholder="شناسه قالب شکایت از فروشنده"
                   class="w-full bg-white border-gray-400 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white">
            نمونه :
            <code class="bg-orange-500 text-white py-1 px-2 rounded ms-auto block">
                فروشنده گرامی، شکایتی در مورد آگهی %token20 ثبت شده است %token
                <br>
                {{ \App\Helpers\Configs::get('site_name') }}
            </code>
            <span class="bg-slate-100 dark:bg-gray-800 p-2 rounded-lg text-sm my-2 block">با توجه به الزام استفاده از %token در پنل پیامک کاوه نگار، به جای %token نقطه ارسال خواهد شد، پیشنهاد ما درج %token در انتهای جمله می‌باشد</span>
        </div>
    </div>
</div>
