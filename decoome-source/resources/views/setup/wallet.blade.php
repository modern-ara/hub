@extends('layout')
@section('dashboard_content')
    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">

        <h2>تنظیمات کیف پول</h2>
        <hr class="my-2">
        <form action="{{ route('update_configs') }}" method="post">
            @csrf

            <div
                class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
                هر کاربر دارای یک کیف پول بوده و هر کیف پول به سه بخش، کیف پول پرداخت مستقیم، کیف
                پول هدایا ( مانند کد شارژ ) و کیف پول درامد خواهد بود
                <br>
                اولویت استفاده به ترتیب با کیف پول هدیه، کیف پول درامد و کیف پول شارژ مستقیم خواهد بود
                <br>
                علت جداسازی کیف پول‌ها، جلوگیری از مشکلات مختلف و امکان جدا سازی مبالغ در شرایط مختلف از همدیگر می‌باشد
            </div>

            <div class="flex flex-col md:flex-row gap-2 md:gap-4 mb-4">
                <div class="w-full form-control">
                    <label class="label"><span
                            class="dark:text-white label-text">امکان استفاده از کد شارژ</span></label>
                    <select id="allow_use_gift_card" name="allow_use_gift_card"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                        <option @if(\App\Helpers\Configs::get('allow_use_gift_card' , 0) == '0') selected
                                @endif value="0">
                            غیر
                            فعال
                        </option>
                        <option @if(\App\Helpers\Configs::get('allow_use_gift_card' , 0) != '0') selected
                                @endif value="1">
                            فعال
                        </option>
                    </select>
                </div>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">سقف موجودی کیف پول ( جهت جلوگیری از پولشویی و فیشینگ )</span></label>
                <input id="max_user_balance" name="max_user_balance"
                       value="{{ \App\Helpers\Configs::get('max_user_balance' ,0) }}" type="number"
                       max="500000000000" maxlength="12"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8"
                       autocomplete="off">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">حداقل میزان مجاز شارژ کیف پول در هر پرداخت</span></label>
                <input id="min_wallet_charge" name="min_wallet_charge"
                       value="{{ \App\Helpers\Configs::get('min_wallet_charge') ?? '1000' }}" type="number"
                       max="500000000000" maxlength="12"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8"
                       autocomplete="off">
            </div>
            <div
                class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
                این محدودیت فقط در شارژ کیف پول مستقیم بوده و کاربر اجازه شارژ کیف پول کمتر این مبلغ را نخواهد داشت
            </div>

            <div class="flex flex-col md:flex-row gap-2 md:gap-4 mb-4">
                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">هدیه ثبت‌نام کاربر جدید</span></label>
                    <input id="new_user_wallet_gift" name="new_user_wallet_gift"
                           value="{{ \App\Helpers\Configs::get('new_user_wallet_gift') ?? '0' }}" type="number"
                           max="500000000000" maxlength="12"
                           class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8"
                           autocomplete="off">
                </div>

                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">هدیه دعوت دوستان</span></label>
                    <input id="invite_income_amount" name="invite_income_amount"
                           value="{{ \App\Helpers\Configs::get('invite_income_amount') ?? '0' }}" type="number"
                           max="500000000000" maxlength="12"
                           class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8"
                           autocomplete="off">
                </div>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">درصد بونوس شارژ کیف پول</span></label>
                <div
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
                    مبلغ بونوس هدیه ای می‌باشد که در ازای شارژ پول به کاربر هدیه داده می‌شود، برای مثال اگر مقدار بونوس
                    را بر روی 50 درصد تنظیم نمایید، مبلغ کیف پول کاربر 50 درصد بیشتر از مبلغ پرداختی شارژ خواهد شد ،
                    مبلغ هدیه فقط قابل استفاده در وبسایت خواهد بود و کاربر امکان برداشت مبلغ هدیه را نخواهد داشت
                </div>
                <input id="wallet_charge_bonus_percentage" name="wallet_charge_bonus_percentage"
                       value="{{ \App\Helpers\Configs::get('wallet_charge_bonus_percentage') ?? '0' }}" type="number"
                       max="10000" maxlength="12" min="0"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8"
                       autocomplete="off">
            </div>

            <button type="submit" onclick="changeContent()"
                    class="group relative h-12 overflow-hidden rounded-md bg-blue-500 px-6 text-neutral-50 transition w-full mt-2">
                <span>@lang('ui.apply_changes')</span>
                <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
            </button>
        </form>
    </div>
@endsection
