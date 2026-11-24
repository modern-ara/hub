@extends('layout')
@section('dashboard_content')

    @push('scripts')
        @if(\App\Helpers\Configs::get('use_cdn_for_assets' , 0))
            <script
                src="https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/tinymce.min.js"></script>
            <script src="https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/langs/fa.js"></script>
        @else
            <script
                src="/assets/vendor/tinymce/tinymce.min.js"></script>
            <script src="/assets/vendor/tinymce/langs/fa.js"></script>
        @endif
    @endpush

    <div class="container p-4 mx-auto bg-white rounded-2xl dark:bg-slate-900" x-init="tinyMceInit()">
        <div class="flex flex-row items-center gap-4">
            <a href="{{ route('tools.index') }}"
               class="inline-block p-2 rounded-full bg-slate-100 dark:bg-gray-800 text-neutral-500"
               wire:navigate>
                <svg class="size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarriRer">
                        <path d="M5 12H19M19 12L13 6M19 12L13 18" stroke="CurrentColor" stroke-width="2"
                              stroke-linecap="round"
                              stroke-linejoin="round"></path>
                    </g>
                </svg>
            </a>
            <h2>@lang('settings.secure_payment_settings_title')</h2>
        </div>
        <hr class="my-4 border-slate-500">

        <form action="{{ route('update_configs') }}" method="post">
            @csrf

            <div class="w-full mb-4 form-control">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.enable_global_secure_payment')</span></label>
                <select name="allow_secure_payment"
                        class="duration-500 bg-white border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0 hover:font-medium">
                    <option @if(\App\Helpers\Configs::get('allow_secure_payment' , 0) == '0') selected
                            @endif value="0">@lang('settings.inactive')
                    </option>
                    <option @if(\App\Helpers\Configs::get('allow_secure_payment' , 0) == '1') selected
                            @endif value="1">@lang('settings.active')
                    </option>
                </select>
            </div>

            <div class="w-full mb-4 form-control">
                <label class="label"><span class="dark:text-white label-text">امکان پرداخت از کیف پول برای پرداخت امن</span></label>
                <select name="allow_secure_payment_wallet"
                        class="duration-500 bg-white border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0 hover:font-medium">
                    <option @if(\App\Helpers\Configs::get('allow_secure_payment_wallet', 0) == '0') selected @endif value="0">@lang('settings.inactive')</option>
                    <option @if(\App\Helpers\Configs::get('allow_secure_payment_wallet', 0) == '1') selected @endif value="1">@lang('settings.active')</option>
                </select>
            </div>

            <div
                class="block p-2 my-2 text-sm font-light text-orange-500 rounded-lg  bg-orange-500/10">
                @lang('settings.secure_payment_category_note')
                را در
                دسته بندی‌های مورد نظر فعال نمایید
            </div>

            <div class="w-full mb-4 form-control">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.global_secure_payment_for_all_ads')</span></label>
                <select name="global_secure_payment"
                        class="duration-500 bg-white border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0 hover:font-medium">
                    <option @if(\App\Helpers\Configs::get('global_secure_payment' , 0) == '0') selected
                            @endif value="0">@lang('settings.only_specified_categories')
                    </option>
                    <option @if(\App\Helpers\Configs::get('global_secure_payment' , 0) == '1') selected
                            @endif value="1">@lang('settings.active_for_all_ads')
                    </option>
                </select>
            </div>

            <div class="w-full mb-4 form-control">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.global_multiple_secure_payment_for_all_ads')</span></label>
                <select name="global_multiple_secure_payment"
                        class="duration-500 bg-white border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0 hover:font-medium">
                    <option @if(\App\Helpers\Configs::get('global_multiple_secure_payment' , 0) == '0') selected
                            @endif value="0">@lang('settings.only_specified_categories')
                    </option>
                    <option @if(\App\Helpers\Configs::get('global_multiple_secure_payment' , 0) == '1') selected
                            @endif value="1">@lang('settings.active_for_all_ads')
                    </option>
                </select>
            </div>

            <hr class="w-full mx-auto my-12 dark:border-slate-700 border-slate-300">

            <div class="w-full mb-4 form-control">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.site_commission_percentage_from_buyer')</span></label>
                <input name="secure_payment_buyer_commission"
                       value="{{ \App\Helpers\Configs::get('secure_payment_buyer_commission', 2)}}"
                       type="number"
                       min="0"
                       max="100"
                       step="0.01"
                       required
                       class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"
                       autocomplete="off">
            </div>

            <div class="w-full mb-4 form-control">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.site_commission_percentage_from_seller')</span></label>
                <input name="secure_payment_seller_commission"
                       value="{{ \App\Helpers\Configs::get('secure_payment_seller_commission',2)}}"
                       type="number"
                       min="0"
                       max="100"
                       step="0.01"
                       required
                       class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"
                       autocomplete="off">
            </div>

            <div class="w-full mb-4 form-control">
                <label class="label"><span
                        class="dark:text-white label-text">سقف کارمزد سایت</span></label>
                <input name="secure_payment_max_commission"
                       value="{{ \App\Helpers\Configs::get('secure_payment_max_commission',200000) ?? '200000' }}"
                       type="number"
                       min="0"
                       required
                       class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"
                       autocomplete="off">
            </div>

            @if(\App\Helpers\Configs::get('DigitalFile_module', 0))
                <div class="w-full mb-4 form-control">
                    <label class="label"><span
                            class="dark:text-white label-text">@lang('settings.digital_file_platform_fee_percent')</span></label>
                    <input name="digital_file_platform_fee_percent"
                           value="{{ \App\Helpers\Configs::get('digital_file_platform_fee_percent', 0) }}"
                           type="number"
                           min="0"
                           max="100"
                           required
                           class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"
                           autocomplete="off">
                </div>
            @endif
            <hr class="w-full mx-auto my-12 dark:border-slate-700 border-slate-300">

            <div class="w-full mb-4 form-control">
                <label class="label"><span
                        class="dark:text-white label-text">نحوه محاسبه مالیات</span></label>
                <select name="secure_payment_tax_type"
                        class="duration-500 bg-white border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0 hover:font-medium">
                    <option
                        @if(\App\Helpers\Configs::get('secure_payment_tax_type' , 'just_fee') == 'just_fee') selected
                        @endif value="just_fee">
                        مالیات فقط بر کارمزد
                    </option>
                    <option @if(\App\Helpers\Configs::get('secure_payment_tax_type' , 'just_fee') == 'total') selected
                            @endif value="total">مالیات بر روی مبلغ معامله + کارمزد
                    </option>
                </select>
            </div>

            <div class="w-full mb-4 form-control">
                <label class="label"><span
                        class="dark:text-white label-text">درصد مالیات پرداخت امن</span></label>
                <input name="secure_payment_tax"
                       value="{{ \App\Helpers\Configs::get('secure_payment_tax',0) }}"
                       type="number"
                       required
                       min="0"
                       max="100"
                       step="0.01"
                       class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"
                       autocomplete="off">
            </div>

            <hr class="w-full mx-auto my-12 dark:border-slate-700 border-slate-300">

            <div class="w-full mb-4 form-control">
                <label class="label"><span
                        class="dark:text-white label-text">حداقل مبلغ معامله امن</span></label>
                <input name="secure_payment_minimum_amount"
                       value="{{ \App\Helpers\Configs::get('secure_payment_minimum_amount',200000) ?? '200000' }}"
                       type="number"
                       required
                       class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"
                       autocomplete="off">
            </div>

            <div class="w-full mb-4 form-control">
                <label class="label"><span
                        class="dark:text-white label-text">حداکثر مبلغ معامله امن</span></label>
                <input name="secure_payment_maximum_amount"
                       value="{{ \App\Helpers\Configs::get('secure_payment_maximum_amount',20000000) ?? '20000000' }}"
                       type="number"
                       required
                       class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"
                       autocomplete="off">
            </div>

            <hr class="w-full mx-auto my-12 dark:border-slate-700 border-slate-300">

            <div class="w-full mb-4 form-control">
                <label class="label"><span
                        class="dark:text-white label-text">مهلت ارسال کالا / انجام خدمات توسط آگهی دهنده ( روز )</span></label>
                <input
                    value="{{ \App\Helpers\Configs::get('secure_payment_service_or_goods_due',7) }}"
                    type="number"
                    min="1"
                    name="secure_payment_service_or_goods_due"
                    max="30"
                    class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"
                    autocomplete="off">
            </div>

            <hr class="w-full mx-auto my-12 dark:border-slate-700 border-slate-300">

            @if(\App\Helpers\Configs::get('BetaFeatures' , 0))
                <div
                    x-data="{ securePaymentMode: '{{ \App\Helpers\Configs::get('secure_payment_payment_mode', 'site_gateway') }}' }">
                    <div class="w-full mb-4 form-control">
                        <label class="label"><span
                                class="dark:text-white label-text">حالت پرداخت امن</span></label>
                        <select name="secure_payment_payment_mode"
                                x-model="securePaymentMode"
                                class="duration-500 bg-white border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0 hover:font-medium">
                            <option
                                @if(\App\Helpers\Configs::get('secure_payment_payment_mode', 'site_gateway') == 'site_gateway') selected
                                @endif value="site_gateway">
                                پرداخت توسط درگاه سایت
                            </option>
                            <option
                                @if(\App\Helpers\Configs::get('secure_payment_payment_mode', 'site_gateway') == 'toman_collaboration') selected
                                @endif value="toman_collaboration">
                                پرداخت با همکاری سایت تومن
                            </option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2"
                         x-show="securePaymentMode === 'toman_collaboration'" x-cloak>
                        <div class="w-full mb-4 form-control">
                            <label class="label"><span class="dark:text-white label-text">Toman Client ID</span></label>
                            <input name="secure_payment_toman_client_id"
                                   value="{{ \App\Helpers\Configs::get('secure_payment_toman_client_id', '') }}"
                                   type="text"
                                   class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white border-slate-200 placeholder:text-neutral-500"
                                   autocomplete="off">
                        </div>
                        <div class="w-full mb-4 form-control">
                            <label class="label"><span
                                    class="dark:text-white label-text">Toman Client Secret</span></label>
                            <input name="secure_payment_toman_client_secret"
                                   value="{{ \App\Helpers\Configs::get('secure_payment_toman_client_secret', '') }}"
                                   type="text"
                                   class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white border-slate-200 placeholder:text-neutral-500"
                                   autocomplete="off">
                        </div>
                        <div class="w-full mb-4 form-control">
                            <label class="label"><span class="dark:text-white label-text">Toman Username</span></label>
                            <input name="secure_payment_toman_username"
                                   value="{{ \App\Helpers\Configs::get('secure_payment_toman_username', '') }}"
                                   type="text"
                                   class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white border-slate-200 placeholder:text-neutral-500"
                                   autocomplete="off">
                        </div>
                        <div class="w-full mb-4 form-control">
                            <label class="label"><span class="dark:text-white label-text">Toman Password</span></label>
                            <input name="secure_payment_toman_password"
                                   value="{{ \App\Helpers\Configs::get('secure_payment_toman_password', '') }}"
                                   type="text"
                                   class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white border-slate-200 placeholder:text-neutral-500"
                                   autocomplete="off">
                        </div>
                        <div class="w-full mb-4 form-control md:col-span-2">
                            <label class="label"><span class="dark:text-white label-text">Toman Scope</span></label>
                            <input name="secure_payment_toman_scope"
                                   value="{{ \App\Helpers\Configs::get('secure_payment_toman_scope', 'profile payment.create payment.read') }}"
                                   type="text"
                                   class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white border-slate-200 placeholder:text-neutral-500"
                                   autocomplete="off">
                        </div>
                    </div>
                </div>
            @endif

            <hr class="w-full mx-auto my-12 dark:border-slate-700 border-slate-300">

            <div class="w-full mb-4 form-control">
                <label class="label"><span
                        class="dark:text-white label-text">اجازه درج توضیحات توسط مشتری</span></label>
                <select name="secure_payment_buyer_description_enabled"
                        class="duration-500 bg-white border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0 hover:font-medium">
                    <option
                        @if(\App\Helpers\Configs::get('secure_payment_buyer_description_enabled' , 'before_payment') == 'disabled') selected
                        @endif value="disabled">غیرفعال
                    </option>
                    <option
                        @if(\App\Helpers\Configs::get('secure_payment_buyer_description_enabled' , 'before_payment') == 'before_payment') selected
                        @endif value="before_payment">فعال قبل از پرداخت
                    </option>
                    <option
                        @if(\App\Helpers\Configs::get('secure_payment_buyer_description_enabled' , 'before_payment') == 'after_payment') selected
                        @endif value="after_payment">فعال بعد از پرداخت
                    </option>
                </select>
            </div>

            <hr class="w-full mx-auto my-12 dark:border-slate-700 border-slate-300">

            <div class="flex flex-col gap-2 md:flex-row">
                <div class="w-full mb-4 form-control">
                    <label class="label"><span
                            class="dark:text-white label-text">احراز هویت فروشنده و خریدار</span></label>
                    <select
                        name="secure_transaction_parties_authentication"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">


                        @if(\App\Helpers\Configs::get('Shahkar_module' , 0) || app()->environment() == 'demo')
                            <option
                                @if(\App\Helpers\Configs::get('secure_transaction_parties_authentication' , 'none') == 'none') selected
                                @endif value="none">
                                هیچ کدام
                            </option>
                            <option
                                @if(\App\Helpers\Configs::get('secure_transaction_parties_authentication' , 'none') == 'both') selected
                                @endif value="both">
                                هردو
                            </option>
                            <option
                                @if(\App\Helpers\Configs::get('secure_transaction_parties_authentication' , 'none') == 'seller_only') selected
                                @endif value="seller_only">
                                فقط فروشنده
                            </option>
                            <option
                                @if(\App\Helpers\Configs::get('secure_transaction_parties_authentication' , 'none') == 'buyer_only') selected
                                @endif value="buyer_only">
                                فقط خریدار
                            </option>
                        @else
                            <option
                                @if(\App\Helpers\Configs::get('secure_transaction_parties_authentication' , 'none') == 'none') selected
                                @endif value="none">
                                هیچ کدام
                            </option>

                            <option disabled>
                                فقط خریدار ( نیازمند ماژول شاهکار )
                            </option>

                            <option disabled>
                                فقط فروشنده ( نیازمند ماژول شاهکار )
                            </option>

                            <option disabled>
                                هر دو ( نیازمند ماژول شاهکار )
                            </option>
                        @endif

                    </select>
                </div>

                @if(\App\Helpers\Configs::get('Shahkar_module', 0))
                    <div class="w-full mb-4 form-control">
                        <label class="label"><span
                                class="dark:text-white label-text">سطح مورد نیاز برای معامله امن</span></label>
                        <select
                            name="secure_transaction_parties_required_verification_level"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                            <option
                                @if(\App\Helpers\Configs::get('secure_transaction_parties_required_verification_level' , 'basicVerified') == 'basicVerified') selected
                                @endif value="basicVerified">
                                پایه
                            </option>
                            <option
                                @if(\App\Helpers\Configs::get('secure_transaction_parties_required_verification_level' , 'basicVerified') == 'fullyVerified') selected
                                @endif value="fullyVerified">
                                پیشرفته
                            </option>
                        </select>
                    </div>
                @endif
            </div>

            <hr class="w-full mx-auto my-12 dark:border-slate-700 border-slate-300">

            <label class="label"><span
                    class="dark:text-white label-text">قوانین شروع پرداخت امن ( خریدار )</span></label>
            <textarea name="securePaymentRules"
                      id="securePaymentRules">{!! \App\Helpers\Configs::getContent('securePaymentRules') !!}</textarea>

            <label class="label"><span
                    class="dark:text-white label-text">قوانین شروع پرداخت امن ( فروشنده )</span></label>
            <textarea name="securePaymentTerms"
                      id="securePaymentTerms">{!! \App\Helpers\Configs::getContent('securePaymentTerms') !!}</textarea>

            <button type="submit"
                    class="relative w-full h-12 px-6 overflow-hidden transition bg-blue-500 rounded-md group text-neutral-50">
                <span>@lang('ui.apply_changes')</span>
                <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
            </button>
        </form>
    </div>

    @if(\App\Helpers\Configs::get('use_cdn_for_assets' , 0))
        <script>
            function tinyMceInit() {
                tinymce.init({
                    selector: '#securePaymentRules,#securePaymentTerms',
                    plugins: 'lists link image table code directionality a11ychecker advcode advtable advtemplate autocorrect casechange checklist editimage export footnotes formatpainter inlinecss linkchecker mediaembed mentions mergetags pageembed permanentpen powerpaste tableofcontents template tinymcespellchecker typography',
                    //plugins: 'lists link image table code directionality a11ychecker advcode advtable advtemplate ai autocorrect casechange checklist editimage export footnotes formatpainter inlinecss linkchecker mediaembed mentions mergetags pageembed permanentpen powerpaste tableofcontents template tinycomments tinymcespellchecker typography',
                    external_plugins: {
                        a11ychecker: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/a11ychecker/plugin.min.js',
                        advcode: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/advcode/plugin.min.js',
                        advtable: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/advtable/plugin.min.js',
                        advtemplate: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/advtemplate/plugin.min.js',
                        //ai: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/ai/plugin.min.js',
                        autocorrect: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/autocorrect/plugin.min.js',
                        casechange: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/casechange/plugin.min.js',
                        checklist: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/checklist/plugin.min.js',
                        editimage: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/editimage/plugin.min.js',
                        export: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/export/plugin.min.js',
                        footnotes: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/footnotes/plugin.min.js',
                        formatpainter: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/formatpainter/plugin.min.js',
                        inlinecss: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/inlinecss/plugin.min.js',
                        linkchecker: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/linkchecker/plugin.min.js',
                        mediaembed: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/mediaembed/plugin.min.js',
                        mentions: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/mentions/plugin.min.js',
                        mergetags: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/mergetags/plugin.min.js',
                        pageembed: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/pageembed/plugin.min.js',
                        permanentpen: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/permanentpen/plugin.min.js',
                        powerpaste: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/powerpaste/plugin.min.js',
                        tableofcontents: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/tableofcontents/plugin.min.js',
                        template: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/template/plugin.min.js',
                        //tinycomments: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/tinycomments/plugin.min.js',
                        tinymcespellchecker: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/tinymcespellchecker/plugin.min.js',
                        typography: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/typography/plugin.min.js'
                    },
                    toolbar: 'undo redo | styles | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | ltr rtl | link image table media template checklist a11ycheck formatpainter footnotes pageembed permanentpen tableofcontents addcomment showcomments resolve spellchecker typography | code',
                    skin: document.documentElement.classList.contains('dark') ? 'oxide-dark' : 'oxide',
                    content_css: document.documentElement.classList.contains('dark') ? 'dark' : 'default',
                    language: 'fa',
                    directionality: 'rtl',
                    height: 400,

                    link_title: true,
                    target_list: [
                        {title: 'باز شدن در همین صفحه', value: ''},
                        {title: 'باز شدن در صفحه جدید', value: '_blank'}
                    ],
                    link_rel_list: [
                        {title: 'بدون rel', value: ''},
                        {title: 'nofollow', value: 'nofollow'},
                        {title: 'sponsored', value: 'sponsored'},
                        {title: 'ugc', value: 'ugc'}
                    ],

                    relative_urls: false,
                    remove_script_host: false,
                    convert_urls: true,

                    automatic_uploads: true,
                    file_picker_types: 'image',
                    image_title: true,
                    images_upload_handler: (blobInfo, progress) => new Promise((resolve, reject) => {
                        const token = @json(csrf_token());

                        const xhr = new XMLHttpRequest();
                        xhr.withCredentials = false;
                        xhr.open('POST', '{{ route("admin.upload.image") }}');
                        xhr.setRequestHeader("X-CSRF-TOKEN", token);

                        xhr.upload.onprogress = (e) => {
                            progress(e.loaded / e.total * 100);
                        };

                        xhr.onload = () => {
                            if (xhr.status < 200 || xhr.status >= 300) {
                                reject('HTTP Error: ' + xhr.status);
                                return;
                            }

                            const json = JSON.parse(xhr.responseText);
                            if (!json || typeof json.location != 'string') {
                                reject('Invalid JSON: ' + xhr.responseText);
                                return;
                            }

                            resolve(json.location);
                        };

                        xhr.onerror = () => {
                            reject('Image upload failed due to a network error or server error.');
                        };

                        const formData = new FormData();
                        formData.append('file', blobInfo.blob(), blobInfo.filename());

                        xhr.send(formData);
                    })
                });
            }
        </script>
    @else
        <script>
            function tinyMceInit() {
                tinymce.init({
                    selector: '#securePaymentRules,#securePaymentTerms',
                    plugins: 'lists link image table code directionality a11ychecker advcode advtable advtemplate autocorrect casechange checklist editimage export footnotes formatpainter inlinecss linkchecker mediaembed mentions mergetags pageembed permanentpen powerpaste tableofcontents template tinymcespellchecker typography',
                    //plugins: 'lists link image table code directionality a11ychecker advcode advtable advtemplate ai autocorrect casechange checklist editimage export footnotes formatpainter inlinecss linkchecker mediaembed mentions mergetags pageembed permanentpen powerpaste tableofcontents template tinycomments tinymcespellchecker typography',
                    external_plugins: {
                        a11ychecker: '/assets/vendor/tinymce/plugins/a11ychecker/plugin.min.js',
                        advcode: '/assets/vendor/tinymce/plugins/advcode/plugin.min.js',
                        advtable: '/assets/vendor/tinymce/plugins/advtable/plugin.min.js',
                        advtemplate: '/assets/vendor/tinymce/plugins/advtemplate/plugin.min.js',
                        autocorrect: '/assets/vendor/tinymce/plugins/autocorrect/plugin.min.js',
                        casechange: '/assets/vendor/tinymce/plugins/casechange/plugin.min.js',
                        checklist: '/assets/vendor/tinymce/plugins/checklist/plugin.min.js',
                        editimage: '/assets/vendor/tinymce/plugins/editimage/plugin.min.js',
                        export: '/assets/vendor/tinymce/plugins/export/plugin.min.js',
                        footnotes: '/assets/vendor/tinymce/plugins/footnotes/plugin.min.js',
                        formatpainter: '/assets/vendor/tinymce/plugins/formatpainter/plugin.min.js',
                        inlinecss: '/assets/vendor/tinymce/plugins/inlinecss/plugin.min.js',
                        linkchecker: '/assets/vendor/tinymce/plugins/linkchecker/plugin.min.js',
                        mediaembed: '/assets/vendor/tinymce/plugins/mediaembed/plugin.min.js',
                        mentions: '/assets/vendor/tinymce/plugins/mentions/plugin.min.js',
                        mergetags: '/assets/vendor/tinymce/plugins/mergetags/plugin.min.js',
                        pageembed: '/assets/vendor/tinymce/plugins/pageembed/plugin.min.js',
                        permanentpen: '/assets/vendor/tinymce/plugins/permanentpen/plugin.min.js',
                        powerpaste: '/assets/vendor/tinymce/plugins/powerpaste/plugin.min.js',
                        tableofcontents: '/assets/vendor/tinymce/plugins/tableofcontents/plugin.min.js',
                        template: '/assets/vendor/tinymce/plugins/template/plugin.min.js',
                        tinymcespellchecker: '/assets/vendor/tinymce/plugins/tinymcespellchecker/plugin.min.js',
                        typography: '/assets/vendor/tinymce/plugins/typography/plugin.min.js'
                    },
                    toolbar: 'undo redo | styles | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | ltr rtl | link image table media template checklist a11ycheck formatpainter footnotes pageembed permanentpen tableofcontents addcomment showcomments resolve spellchecker typography | code',
                    skin: document.documentElement.classList.contains('dark') ? 'oxide-dark' : 'oxide',
                    content_css: document.documentElement.classList.contains('dark') ? 'dark' : 'default',
                    language: 'fa',
                    directionality: 'rtl',
                    height: 400,

                    link_title: true,
                    target_list: [
                        {title: 'باز شدن در همین صفحه', value: ''},
                        {title: 'باز شدن در صفحه جدید', value: '_blank'}
                    ],
                    link_rel_list: [
                        {title: 'بدون rel', value: ''},
                        {title: 'nofollow', value: 'nofollow'},
                        {title: 'sponsored', value: 'sponsored'},
                        {title: 'ugc', value: 'ugc'}
                    ],

                    relative_urls: false,
                    remove_script_host: false,
                    convert_urls: true,

                    automatic_uploads: true,
                    file_picker_types: 'image',
                    image_title: true,
                    images_upload_handler: (blobInfo, progress) => new Promise((resolve, reject) => {
                        const token = @json(csrf_token());

                        const xhr = new XMLHttpRequest();
                        xhr.withCredentials = false;
                        xhr.open('POST', '{{ route("admin.upload.image") }}');
                        xhr.setRequestHeader("X-CSRF-TOKEN", token);

                        xhr.upload.onprogress = (e) => {
                            progress(e.loaded / e.total * 100);
                        };

                        xhr.onload = () => {
                            if (xhr.status < 200 || xhr.status >= 300) {
                                reject('HTTP Error: ' + xhr.status);
                                return;
                            }

                            const json = JSON.parse(xhr.responseText);
                            if (!json || typeof json.location != 'string') {
                                reject('Invalid JSON: ' + xhr.responseText);
                                return;
                            }

                            resolve(json.location);
                        };

                        xhr.onerror = () => {
                            reject('Image upload failed due to a network error or server error.');
                        };

                        const formData = new FormData();
                        formData.append('file', blobInfo.blob(), blobInfo.filename());

                        xhr.send(formData);
                    })
                });
            }
        </script>
    @endif

    <script>
        function changeContent() {
            let content = tinymce.get('my-editor').getContent();
            document.getElementById("seoContent").value = content;
            document.getElementById("seoContent").dispatchEvent(new Event('input'));
        }

    </script>

@endsection
