@extends('layout')
@section('dashboard_content')

    @php
        $requestIp = request()->ip();
        $serverOutgoingIp = null;

        try {
            $ipLookupContext = stream_context_create([
                'http' => ['timeout' => 8],
            ]);
            $serverOutgoingIp = trim((string) @file_get_contents('https://api.ipify.org', false, $ipLookupContext)) ?: null;
        } catch (\Throwable) {
            // نمایش «نامشخص» در صورت در دسترس نبودن سرویس تشخیص IP
        }
    @endphp

    @if(app()->isLocal())
        <div class="text-left mt-4" style="direction: ltr">
            @dump('$gateway = ' . $gateway)
        </div>
    @endif

    <link href="/assets/css/quill.snow.css"
          rel="stylesheet"/>
    <script src="/assets/js/quill.js"></script>

    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto" x-data="{ gateway : '{{ $gateway }}'}">
        <h2>@lang('settings.payment_gateway_settings_title')</h2>
        <hr class="my-2">
        <div class="mb-6 overflow-hidden rounded-xl border border-sky-100 bg-sky-50/70 dark:border-sky-900/60 dark:bg-slate-800">
            <div class="border-b border-sky-100 px-4 py-3 dark:border-sky-900/60">
                <h3 class="font-semibold text-slate-800 dark:text-white">اطلاعات IP اتصال</h3>
                <p class="mt-1 text-sm leading-6 text-slate-600 dark:text-slate-300">
                    در صورتی که ارائه‌دهنده درگاه پرداخت شما محدودیت IP دارد، لطفاً IP خروجی سرور زیر را در فهرست IPهای مجاز آن درگاه ثبت نمایید.
                </p>
            </div>
            <div class="grid gap-px bg-sky-100 dark:bg-sky-900/60 sm:grid-cols-2">
                <div class="bg-white px-4 py-3 dark:bg-slate-900">
                    <span class="block text-xs font-medium text-slate-500 dark:text-slate-400">IP خروجی سرور برای درخواست‌های API</span>
                    <span class="mt-1 block font-mono text-base font-semibold tracking-wide text-slate-900 dark:text-white" dir="ltr">{{ $serverOutgoingIp ?? 'نامشخص' }}</span>
                </div>
                <div class="bg-white px-4 py-3 dark:bg-slate-900">
                    <span class="block text-xs font-medium text-slate-500 dark:text-slate-400">IP درخواست فعلی شما</span>
                    <span class="mt-1 block font-mono text-base font-semibold tracking-wide text-slate-900 dark:text-white" dir="ltr">{{ $requestIp }}</span>
                </div>
            </div>
        </div>
        <form method="post" action="{{ route('update_configs') }}">
            @csrf
            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.payment_gateway')</span></label>
                <select x-model="gateway" name="PAYMENT_GATEWAY"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if($gateway == 'local') selected
                            @endif value="local">@lang('settings.payment_gateway_disabled')</option>
                    <option @if($gateway == 'stripe') selected @endif value="stripe">Stripe</option>
                    @if(app()->getLocale() == 'fa')
                        <option @if($gateway == 'zarinpal') selected
                                @endif value="zarinpal">@lang('settings.zarinpal_gateway')</option>
                        <option @if($gateway == 'aqayepardakht') selected
                                @endif value="aqayepardakht">@lang('settings.aqayepardakht_gateway')
                        </option>
                        <option @if($gateway == 'behpardakht') selected
                                @endif value="behpardakht">@lang('settings.behpardakht_gateway')
                        </option>
                        <option @if($gateway == 'bitpay') selected
                                @endif value="bitpay">@lang('settings.bitpay_gateway')</option>
                        <option @if($gateway == 'zibal') selected
                                @endif value="zibal">@lang('settings.zibal_gateway')</option>
                        <option @if($gateway == 'Jibit') selected
                                @endif value="Jibit">JIBIT
                        </option>
                    @endif
                </select>
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('settings.payment_gateway_note')</span>
            </div>

            <div x-show="gateway === 'zarinpal'" class="option" name="zarinpal">
                <div class="w-full form-control mb-4">
                    <label class="label"><span class="dark:text-white label-text">ZARINPAL API KEY</span></label>
                    <input name="ZARINPAL_API_KEY"
                           value="{{ Config::get('env.ZARINPAL_API_KEY') }}"
                           type="text" placeholder="ZARINPAL API KEY"
                           class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                </div>
            </div>

            <div x-show="gateway === 'bitpay'" class="option" name="bitpay">
                <div class="w-full form-control mb-4">
                    <label class="label"><span class="dark:text-white label-text">BITPAY API KEY</span></label>
                    <input name="BITPAY_API_KEY" value="{{ Config::get('env.BITPAY_API_KEY') }}"
                           type="text" placeholder="BITPAY API KEY"
                           class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                </div>
            </div>

            <div x-show="gateway === 'zibal'" class="option" name="zibal">
                <div class="w-full form-control mb-4">
                    <label class="label"><span class="dark:text-white label-text">ZIBAL API KEY</span></label>
                    <input name="ZIBAL_PAYMENT_API_KEY" value="{{ Config::get('env.ZIBAL_PAYMENT_API_KEY') }}"
                           type="text" placeholder="ZIBAL API KEY"
                           class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                </div>
            </div>

            <div x-show="gateway === 'Jibit'" class="option" name="Jibit">
                <div class="w-full form-control mb-4">
                    <label class="label"><span class="dark:text-white label-text">JIBIT API KEY</span></label>
                    <input name="JIBIT_PAYMENT_API_KEY" value="{{ Config::get('env.JIBIT_PAYMENT_API_KEY') }}"
                           type="text" placeholder="JIBIT API KEY"
                           class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                </div>
                <div class="w-full form-control mb-4">
                    <label class="label"><span class="dark:text-white label-text">JIBIT SECRET KEY</span></label>
                    <input name="JIBIT_PAYMENT_SECRET_KEY" value="{{ Config::get('env.JIBIT_PAYMENT_SECRET_KEY') }}"
                           type="text" placeholder="JIBIT PAYMENT SECRET KEY"
                           class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                </div>
            </div>

            <div x-show="gateway === 'aqayepardakht'" class="option" name="aqayepardakht">
                <div class="w-full form-control mb-4">
                    <label class="label"><span class="dark:text-white label-text">AQAYEPARDAKHT API KEY</span></label>
                    <input name="AQAYEPARDAKHT_API_KEY"
                           value="{{ \App\Helpers\Configs::get('AQAYEPARDAKHT_API_KEY') }}" type="text"
                           placeholder="AQAYEPARDAKHT API KEY"
                           class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                </div>
            </div>

            <div x-show="gateway === 'behpardakht'">
                <div class="w-full form-control mb-4">
                    <label class="label"><span class="dark:text-white label-text">BEHPARDAKHT_USERNAME</span></label>
                    <input name="BEHPARDAKHT_USERNAME"
                           value="{{ Config::get('env.BEHPARDAKHT_USERNAME') }}"
                           type="text" placeholder="BEHPARDAKHT_USERNAME"
                           class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                </div>

                <div class="w-full form-control mb-4">
                    <label class="label"><span class="dark:text-white label-text">BEHPARDAKHT_PASSWORD</span></label>
                    <input name="BEHPARDAKHT_PASSWORD"
                           value="{{ Config::get('env.BEHPARDAKHT_PASSWORD') }}"
                           type="text" placeholder="BEHPARDAKHT_PASSWORD"
                           class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                </div>

                <div class="w-full form-control mb-4">
                    <label class="label"><span class="dark:text-white label-text">BEHPARDAKHT terminal Id</span></label>
                    <input name="BEHPARDAKHT_TERMINAL_ID"
                           value="{{ Config::get('env.BEHPARDAKHT_TERMINAL_ID') }}"
                           type="text" placeholder="BEHPARDAKHT terminalId"
                           class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                </div>
            </div>

            <div x-show="gateway === 'stripe'" class="*:text-left">
                <div class="w-full form-control mb-4">
                    <label class="label"><span class="dark:text-white label-text">STRIPE NAME</span></label>
                    <input name="STRIPE_NAME"
                           value="{{ Config::get('env.STRIPE_NAME') }}"
                           type="text" placeholder="stripe NAME"
                           class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                </div>

                <div class="w-full form-control mb-4">
                    <label class="label"><span class="dark:text-white label-text">stripe SECRET</span></label>
                    <input name="STRIPE_SECRET"
                           value="{{ Config::get('env.STRIPE_SECRET') }}"
                           type="text" placeholder="STRIPE_SECRET"
                           class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                </div>

                <div class="w-full form-control mb-4 ltr:text-left">
                    <label class="label"><span class="dark:text-white label-text">stripe CURRENCY</span></label>
                    <select name="STRIPE_CURRENCY"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                        <option @if(\App\Helpers\Configs::get('currency') == 'usd') selected
                                @endif value="usd">
                            USD
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'usd') selected @endif value="usd">USD
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'eur') selected @endif value="eur">EUR
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'gbp') selected @endif value="gbp">GBP
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'aud') selected @endif value="aud">AUD
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'cad') selected @endif value="cad">CAD
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'jpy') selected @endif value="jpy">JPY
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'cny') selected @endif value="cny">CNY
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'inr') selected @endif value="inr">INR
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'brl') selected @endif value="brl">BRL
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'mxn') selected @endif value="mxn">MXN
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'chf') selected @endif value="chf">CHF
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'sek') selected @endif value="sek">SEK
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'nok') selected @endif value="nok">NOK
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'dkk') selected @endif value="dkk">DKK
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'sgd') selected @endif value="sgd">SGD
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'hkd') selected @endif value="hkd">HKD
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'zar') selected @endif value="zar">ZAR
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'krw') selected @endif value="krw">KRW
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'nzd') selected @endif value="nzd">NZD
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'pln') selected @endif value="pln">PLN
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'czk') selected @endif value="czk">CZK
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'huf') selected @endif value="huf">HUF
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'ils') selected @endif value="ils">ILS
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'myr') selected @endif value="myr">MYR
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'php') selected @endif value="php">PHP
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'thb') selected @endif value="thb">THB
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'idr') selected @endif value="idr">IDR
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'vnd') selected @endif value="vnd">VND
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'try') selected @endif value="try">TRY
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'aed') selected @endif value="aed">AED
                        </option>
                        <option @if(\App\Helpers\Configs::get('currency') == 'sar') selected @endif value="sar">SAR
                        </option>
                    </select>
                </div>
            </div>


            <div class="mt-6 border-t border-slate-200 dark:border-slate-700 pt-6">
                <h3 class="text-lg font-semibold dark:text-white mb-3">تنظیمات مستقل بازارپی (BazaarPay)</h3>

                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">BAZARPAY DESTINATION</span></label>
                    <input name="bazarpay_destination"
                           value="{{ \App\Helpers\Configs::get('bazarpay_destination', 'developers') }}"
                           type="text" placeholder="developers"
                           class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                </div>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">امکان شارژ با پرداخت به حساب بانکی یا کارت به کارت</span></label>
                <select id="allow_to_charge_using_receipt" name="allow_to_charge_using_receipt"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('allow_to_charge_using_receipt' , 0) == '0') selected
                            @endif value="0">
                        غیر
                        فعال
                    </option>
                    <option @if(\App\Helpers\Configs::get('allow_to_charge_using_receipt' , 0) != '0') selected
                            @endif value="1">
                        فعال
                    </option>
                </select>
            </div>

            <div
                class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white mb-2">
                توضیحات مربوط به واریز ( شماره حساب، شماره کارت و ... ) اینجا وارد نمایید، این مورد به کاربر نمایش
                داده خواهد شد، این مورد وابسته به فعال بودن گزینه " امکان شارژ با پرداخت به حساب بانکی یا کارت به کارت
                " کاربرد دارد
            </div>

            <div id="top_up_descriptionToolbar">
  <span class="ql-formats">
    <select class="ql-font"></select>
    <select class="ql-size"></select>
  </span>

                <span class="ql-formats">
      <select class="ql-font"></select>
      <select class="ql-header">
        <option value="1">Heading 1</option>
        <option value="2">Heading 2</option>
        <option value="3">Heading 3</option>
        <option value="4">Heading 4</option>
        <option value="5">Heading 5</option>
        <option value="6">Heading 6</option>
        <option value="">Normal</option>
      </select>
    </span>

                <span class="ql-formats">
    <button class="ql-bold"></button>
    <button class="ql-italic"></button>
    <button class="ql-underline"></button>
    <button class="ql-strike"></button>
  </span>
                <span class="ql-formats">
    <select class="ql-color"></select>
    <select class="ql-background"></select>
  </span>
                <span class="ql-formats">
    <button class="ql-script" value="sub"></button>
    <button class="ql-script" value="super"></button>
  </span>
                <span class="ql-formats">

    <button class="ql-blockquote"></button>
    <button class="ql-code-block"></button>
  </span>
                <span class="ql-formats">
    <button class="ql-list" value="ordered"></button>
    <button class="ql-list" value="bullet"></button>
    <button class="ql-indent" value="-1"></button>
    <button class="ql-indent" value="+1"></button>
  </span>
                <span class="ql-formats">
    <button class="ql-direction" value="rtl"></button>
    <select class="ql-align"></select>
  </span>
                <span class="ql-formats">
    <button class="ql-link"></button>
    <button class="ql-image"></button>
    <button class="ql-video"></button>
  </span>
                <span class="ql-formats">
    <button class="ql-clean"></button>
  </span>
            </div>

            <textarea id="top_up_description" name="top_up_description"
                      value="{!! \App\Helpers\Configs::get('top_up_description') !!}"
                      type="text"
                      style="direction: rtl ; height: 200px ;display: none !important;"
                      class="hidden w-full bg-white border-slate-300 dark:border-0 input input-bordered dark:bg-gray-800 dark:text-white text-left">{!! \App\Helpers\Configs::get('HomePageContent' , '') !!}</textarea>

            <div id="top_up_description_editor" class="bg-slate-100 dark:bg-gray-800">
                {!! \App\Helpers\Configs::get('top_up_description' , 'Card : 6666-2222-3333-4444<br>Sheba : IR22222222222222222222222') !!}
            </div>
            {{----}}

            <button type="submit" onclick="changeContent()"
                    class="group relative h-12 overflow-hidden rounded-md bg-blue-500 px-6 text-neutral-50 transition w-full mt-4">
                <span>@lang('ui.apply_changes')</span>
                <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
            </button>
        </form>

        <script>
            const top_up_description = new Quill('#top_up_description_editor', {
                theme: 'snow',
                modules: {
                    toolbar: {
                        container: '#top_up_descriptionToolbar',
                        handlers: {
                            image: imageHandler
                        }
                    }
                },
            });


            function imageHandler() {
                var range = this.quill.getSelection();
                var value = prompt('@lang('ui.insert_image_url')');
                if (value) {
                    this.quill.insertEmbed(range.index, 'image', value, Quill.sources.USER);
                }
            }

            function changeContent() {
                document.getElementById("top_up_description").textContent = top_up_description.root.innerHTML;
            }

        </script>

        <style>
            .ql-picker-label svg {
                margin-right: -20px;
            }

            .ql-editor,
            .ql-editor * {
                text-align: right;
                direction: rtl;
            }

            #HomePageContent {
                display: none !important;
            }

            .ql-picker-label svg {
                height: 20px;
            }

        </style>

    </div>

@endsection
