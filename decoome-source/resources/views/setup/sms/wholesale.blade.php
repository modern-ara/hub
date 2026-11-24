<div x-show="send_purchase_request_confirmation_sms_to_user === '1'" class="w-full form-control mb-4 border-2 border-solid border-gray-300 dark:border-gray-500 p-2 rounded-lg">
    <label class="label"><span class="dark:text-white label-text">قالب پیامک تایید درخواست خرید</span></label>
    <p class="mb-2 text-sm text-slate-500">پارامتر قابل استفاده: عنوان درخواست خرید</p>

    @foreach([
        'ippanel' => 'IPPANNEL_PURCHASE_REQUEST_CONFIRM_PATTERN',
        'iranpayamak' => 'IRANPAYAMAK_PURCHASE_REQUEST_CONFIRM_PATTERN',
        'ghasedak' => 'GHASEDAK_PURCHASE_REQUEST_CONFIRM_PATTERN',
        'ghasedak_com' => 'GHASEDAK_COM_PURCHASE_REQUEST_CONFIRM_PATTERN',
        'smsir' => 'SMSIR_PURCHASE_REQUEST_CONFIRM_PATTERN',
        'kavenegar' => 'KAVENEGAR_PURCHASE_REQUEST_CONFIRM_PATTERN',
        'melipayamak' => 'MELIPAYAMAK_PURCHASE_REQUEST_CONFIRM_PATTERN',
        'payamresan' => 'PAYAMRESAN_PURCHASE_REQUEST_CONFIRM_PATTERN',
        'panelchi' => 'PANELCHI_PURCHASE_REQUEST_CONFIRM_PATTERN',
    ] as $provider => $key)
        <div x-show="gateway === '{{ $provider }}'">
            <label for="{{ $key }}" class="sr-only">قالب پیامک تایید درخواست خرید</label>
            <input id="{{ $key }}" name="{{ $key }}" value="{{ \App\Helpers\Configs::get($key, '') }}" type="text" autocomplete="off" placeholder="کد یا نام قالب پیامک" aria-label="قالب پیامک تایید درخواست خرید" class="h-12 w-full rounded-lg border-slate-200 bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white">
            <code class="block mt-2 px-2 py-1 text-white bg-green-500 rounded ms-auto">@if($provider === 'smsir') پارامتر: #PURCHASE_REQUEST_TITLE# @elseif($provider === 'ippanel' || $provider === 'iranpayamak' || $provider === 'panelchi') پارامتر: purchase_request_title @else پارامتر اول: عنوان درخواست خرید @endif</code>
        </div>
    @endforeach

    <div x-show="gateway === 'twilio'">
        <label for="TWILIO_PURCHASE_REQUEST_CONFIRM_MESSAGE" class="label"><span class="dark:text-white label-text">متن پیامک تایید درخواست خرید Twilio</span></label>
        <textarea id="TWILIO_PURCHASE_REQUEST_CONFIRM_MESSAGE" name="TWILIO_PURCHASE_REQUEST_CONFIRM_MESSAGE" placeholder="متن پیامک تایید درخواست خرید" aria-label="متن پیامک تایید درخواست خرید Twilio" class="h-20 w-full rounded-lg border-slate-200 bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white">{{ \App\Helpers\Configs::get('TWILIO_PURCHASE_REQUEST_CONFIRM_MESSAGE', 'درخواست خرید شما با عنوان {purchase_request_title} تایید شد') }}</textarea>
        <code class="block mt-2 px-2 py-1 text-white bg-green-500 rounded ms-auto">پارامتر: {purchase_request_title}</code>
    </div>
</div>
