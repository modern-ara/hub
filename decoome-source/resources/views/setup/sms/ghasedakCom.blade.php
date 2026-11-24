<div class="option" x-show="gateway === 'ghasedak_com'" name="ghasedak_com">
    <div class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
        <label for="GHASEDAK_COM_API_KEY" class="label"><span class="dark:text-white label-text">API Key قاصدک ( api.ghasedaksms.com )</span></label>
        <input id="GHASEDAK_COM_API_KEY" name="GHASEDAK_COM_API_KEY" value="{{ \App\Helpers\Configs::get('GHASEDAK_COM_API_KEY') }}" type="text" autocomplete="off" placeholder="API Key" aria-label="API Key قاصدک" class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
    </div>

    @foreach([
        'GHASEDAK_COM_TEMPLATE_NAME' => 'نام قالب کد ورود',
        'GHASEDAK_COM_AD_CONFIRM_PATTERN' => 'نام قالب تایید آگهی',
        'GHASEDAK_COM_REJECT_CONFIRM_PATTERN' => 'نام قالب رد آگهی',
        'GHASEDAK_COM_ADMIN_NOTICE_NEW_AD_PATTERN' => 'نام قالب آگهی جدید برای مدیریت',
        'GHASEDAK_COM_AD_RENEWAL_PATTERN' => 'نام قالب یادآوری تمدید آگهی',
    ] as $key => $label)
        <div class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg"
             @if($key === 'GHASEDAK_COM_AD_CONFIRM_PATTERN') x-show="send_ad_confirmation_sms_to_user === '1'"
             @elseif($key === 'GHASEDAK_COM_REJECT_CONFIRM_PATTERN') x-show="send_ad_rejection_sms_to_user === '1'"
             @elseif($key === 'GHASEDAK_COM_ADMIN_NOTICE_NEW_AD_PATTERN') x-show="new_ad_sms_to_admin === '1'"
             @elseif($key === 'GHASEDAK_COM_AD_RENEWAL_PATTERN') x-show="send_ad_renewal_sms_to_user === '1'" @endif>
            <label for="{{ $key }}" class="label"><span class="dark:text-white label-text">{{ $label }}</span></label>
            <input id="{{ $key }}" name="{{ $key }}" value="{{ \App\Helpers\Configs::get($key) }}" type="text" autocomplete="off" placeholder="{{ $label }}" aria-label="{{ $label }}" class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            <code class="block mt-2 px-2 py-1 text-white bg-green-500 rounded ms-auto">پارامترها: %param1%، %param2%، %param3%</code>
        </div>
    @endforeach
</div>
