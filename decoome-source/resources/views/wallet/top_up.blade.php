@extends('layout')
@section('dashboard_content')
    @php
        $bazaarPayOnlyMode = $bazaarPayOnlyMode ?? false;
        $hasSiteOnlineGateway = $hasSiteOnlineGateway ?? false;
    @endphp

    @if(app()->getLocale() == 'fa' && in_array(\App\Helpers\Configs::get('currency', __('wallet.toman')), ['toman', 'تومان']))
        <script src="/assets/js/num2persian-min.js?v={{\App\Helpers\Configs::get('ASSETS_VERSION')}}"></script>
    @endif

    <div class="min-h-screen pb-4">
        <div class="max-w-2xl mx-auto">
            <!-- Header Section -->
            <div class="text-center mb-6 sm:mb-8">
                <div
                    class="inline-flex items-center justify-center w-16 h-16 sm:w-20 sm:h-20 bg-blue-500 rounded-2xl shadow-lg mb-4 sm:mb-6">
                    <svg class="w-8 h-8 sm:w-10 sm:h-10 text-white" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                </div>
                <h1 class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mb-2">
                    @lang('wallet.wallet_top_up')
                </h1>
                <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm px-4">
                    شارژ کیف پول خود را افزایش دهید
                </p>
            </div>

            <!-- Main Card -->
            <div
                class="bg-white dark:bg-slate-900 rounded-2xl sm:rounded-3xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden"
                x-init="init()"
                x-data="{ amount: {{ \App\Helpers\Configs::get('min_wallet_charge' , 0) ?? old('amount', 0) }}, discountCode: '' }">
                <form action="{{ route('start_top_up') }}" method="post" class="p-4 sm:p-8">
                    @csrf

                    <!-- Amount Input Section -->
                    <div class="mb-6 sm:mb-8">
                        <label for="amount" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
                            @lang('wallet.amount')
                            @if(\App\Helpers\Configs::get('min_wallet_charge' ,0))
                                <span
                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300 ml-1 sm:ml-2">
                                    @lang('wallet.min_wallet_charge_is', ['amount' => number_format(\App\Helpers\Configs::get('min_wallet_charge' , 1000)) . ' ' .\App\Helpers\Configs::getCurrency() ])
                                </span>
                            @endif
                        </label>

                        <!-- Amount Input Container -->
                        <div class="relative">
                            <div
                                class="flex items-center bg-gray-50 dark:bg-gray-700 rounded-2xl border-2 border-gray-200 dark:border-gray-600 focus-within:border-blue-500 dark:focus-within:border-blue-500 transition-colors duration-200">
                                @if(in_array(\App\Helpers\Configs::get('currency', __('wallet.toman')), ['toman', 'تومان']))
                                    <button type="button" @click="amount = Math.max(0, amount - 50000)"
                                            class="flex items-center justify-center w-10 h-10 sm:w-12 sm:h-12 text-gray-500 hover:text-blue-500 hover:bg-blue-100 dark:hover:bg-blue-900/30 rounded-l-2xl transition-all duration-200">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M20 12H4"></path>
                                        </svg>
                                    </button>
                                @endif

                                <input id="amount" name="amount" x-model="amount"
                                       type="number" placeholder="مبلغ شارژ"
                                       min="{{ \App\Helpers\Configs::get('min_wallet_charge' , 0) }}"
                                       class="flex-1 px-2 sm:px-4 py-3 sm:py-4 text-center text-base sm:text-lg font-semibold bg-transparent border-0 focus:ring-0 text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 ts"/>

                                @if(in_array(\App\Helpers\Configs::get('currency', __('wallet.toman')), ['toman', 'تومان']))
                                    <button type="button" @click="amount += 50000"
                                            class="flex items-center justify-center w-10 h-10 sm:w-12 sm:h-12 text-gray-500 hover:text-blue-500 hover:bg-blue-100 dark:hover:bg-blue-900/30 rounded-r-2xl transition-all duration-200">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                    </button>
                                @endif
                            </div>

                            @if(app()->getLocale() == 'fa' && in_array(\App\Helpers\Configs::get('currency', __('wallet.toman')), ['toman', 'تومان']))
                                <div class="mt-3 text-center">
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-50 text-green-700 dark:bg-green-900/30 dark:text-green-300"
                                        x-text="amount.num2persian() + ' تومان'"></span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Quick Amount Buttons -->
                    @if(app()->getLocale() == 'fa' && in_array(\App\Helpers\Configs::get('currency', __('wallet.toman')), ['toman', 'تومان']))
                        <div class="mb-6 sm:mb-8">
                            <p class="text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-3 sm:mb-4 text-center">
                                مبالغ
                                پیشنهادی</p>
                            <div class="grid grid-cols-3 gap-2 sm:gap-3">
                                <button type="button" @click="amount = 100000"
                                        class="group relative bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-lg sm:rounded-xl p-3 sm:p-4 hover:bg-blue-100 dark:hover:bg-blue-900/30 transition-all duration-200 transform hover:scale-105">
                                    <div class="text-center">
                                        <div class="text-sm sm:text-lg font-bold text-blue-700 dark:text-blue-300">۱۰۰
                                        </div>
                                        <div class="text-xs text-blue-600 dark:text-blue-400">هزار</div>
                                    </div>
                                </button>
                                <button type="button" @click="amount = 250000"
                                        class="group relative bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-lg sm:rounded-xl p-3 sm:p-4 hover:bg-blue-100 dark:hover:bg-blue-900/30 transition-all duration-200 transform hover:scale-105">
                                    <div class="text-center">
                                        <div class="text-sm sm:text-lg font-bold text-blue-700 dark:text-blue-300">۲۵۰
                                        </div>
                                        <div class="text-xs text-blue-600 dark:text-blue-400">هزار</div>
                                    </div>
                                </button>
                                <button type="button" @click="amount = 500000"
                                        class="group relative bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-lg sm:rounded-xl p-3 sm:p-4 hover:bg-blue-100 dark:hover:bg-blue-900/30 transition-all duration-200 transform hover:scale-105">
                                    <div class="text-center">
                                        <div class="text-sm sm:text-lg font-bold text-blue-700 dark:text-blue-300">۵۰۰
                                        </div>
                                        <div class="text-xs text-blue-600 dark:text-blue-400">هزار</div>
                                    </div>
                                </button>
                            </div>
                        </div>
                    @endif

                    {{--
                    @if(\App\Helpers\Configs::get('allow_use_discount_code_for_top_up' , 0))
                        <div x-data="{ showDiscount: false, discountCode: '' }">
                            <label class="inline-flex items-center cursor-pointer group my-4">
                                <input type="checkbox" id="agreement" class="sr-only peer" x-model="showDiscount">
                                <div
                                    class="w-5 h-5 bg-gray-300 dark:bg-gray-600 rounded-md flex items-center justify-center peer-checked:bg-blue-600 dark:peer-checked:bg-blue-500 transition-colors duration-200">
                                    <svg
                                        class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity duration-200"
                                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                                <span class="me-3 ms-2 text-sm text-neutral-700 dark:text-neutral-100 select-none">
                            کد تخفیف دارم
                        </span>
                            </label>

                            <div class="w-full form-control mt-4 mb-6" x-show="showDiscount" x-transition>
                                <label for="discount_code" class="label">
                                    <span class="dark:text-white label-text">کد تخفیف (اختیاری)</span>
                                </label>
                                <input id="discount_code" name="discount_code" x-model="discountCode"
                                       type="text" placeholder="کد تخفیف خود را وارد کنید"
                                       class="text-center w-full bg-white border-slate-300 dark:border-0 input input-bordered dark:bg-gray-800 dark:text-white"/>
                            </div>
                        </div>
                    @endif
                    --}}


                    <!-- Payment Method Selection -->
                    <div class="mb-6 sm:mb-8">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3 sm:mb-4">
                            نحوه پرداخت
                        </label>

                        <div id="payment-options" class="space-y-2 sm:space-y-3">
                            @if($bazaarPayOnlyMode)
                                <div
                                    class="payment-option group relative bg-blue-50 dark:bg-blue-900/20 border-2 border-blue-200 dark:border-blue-700 rounded-xl sm:rounded-2xl p-4 sm:p-6 cursor-pointer transition-all duration-300 hover:shadow-lg hover:scale-[1.02]"
                                    data-value="online">
                                    <div class="flex items-center gap-3 sm:gap-4">
                                        <div class="flex-shrink-0">
                                            <div
                                                class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-500 rounded-lg sm:rounded-xl flex items-center justify-center">
                                                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none"
                                                     stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="flex-1">
                                            <h3 class="text-base sm:text-lg font-semibold text-gray-800 dark:text-white mb-1">
                                                پرداخت با بازارپی</h3>
                                            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">پرداخت مستقیم از درگاه بازارپی</p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div
                                                class="w-5 h-5 sm:w-6 sm:h-6 rounded-full border-2 border-gray-300 dark:border-gray-600 bg-transparent flex items-center justify-center payment-radio transition-all duration-200">
                                                <div
                                                    class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-transparent transition-all duration-200"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @elseif($hasSiteOnlineGateway)
                                <div
                                    class="payment-option group relative bg-blue-50 dark:bg-blue-900/20 border-2 border-blue-200 dark:border-blue-700 rounded-xl sm:rounded-2xl p-4 sm:p-6 cursor-pointer transition-all duration-300 hover:shadow-lg hover:scale-[1.02]"
                                    data-value="online">
                                    <div class="flex items-center gap-3 sm:gap-4">
                                        <div class="flex-shrink-0">
                                            <div
                                                class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-500 rounded-lg sm:rounded-xl flex items-center justify-center">
                                                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none"
                                                     stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="flex-1">
                                            <h3 class="text-base sm:text-lg font-semibold text-gray-800 dark:text-white mb-1">
                                                پرداخت
                                                آنلاین</h3>
                                            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">پرداخت سریع و
                                                امن از
                                                طریق درگاه بانکی</p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div
                                                class="w-5 h-5 sm:w-6 sm:h-6 rounded-full border-2 border-gray-300 dark:border-gray-600 bg-transparent flex items-center justify-center payment-radio transition-all duration-200">
                                                <div
                                                    class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-transparent transition-all duration-200"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if(!$bazaarPayOnlyMode && \App\Helpers\Configs::get('allow_to_charge_using_receipt' , 0))
                                <div
                                    class="payment-option group relative bg-blue-50 dark:bg-blue-900/20 border-2 border-blue-200 dark:border-blue-700 rounded-xl sm:rounded-2xl p-4 sm:p-6 cursor-pointer transition-all duration-300 hover:shadow-lg hover:scale-[1.02]"
                                    data-value="charge_using_receipt">
                                    <div class="flex items-center gap-3 sm:gap-4">
                                        <div class="flex-shrink-0">
                                            <div
                                                class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-500 rounded-lg sm:rounded-xl flex items-center justify-center">
                                                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none"
                                                     stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="flex-1">
                                            <h3 class="text-base sm:text-lg font-semibold text-gray-800 dark:text-white mb-1">
                                                پرداخت
                                                به حساب و ارسال رسید</h3>
                                            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">واریز دستی و
                                                ارسال تصویر
                                                رسید</p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <div
                                                class="w-5 h-5 sm:w-6 sm:h-6 rounded-full border-2 border-gray-300 dark:border-gray-600 bg-transparent flex items-center justify-center payment-radio transition-all duration-200">
                                                <div
                                                    class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-transparent transition-all duration-200"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <input type="hidden" name="payment_method" id="payment_method" value="online">
                    </div>

                    @push('onload_scripts')
                        <script>
                            function init() {
                                const options = document.querySelectorAll('.payment-option');
                                const hiddenInput = document.getElementById('payment_method');

                                @if($bazaarPayOnlyMode)
                                const defaultValue = 'online';
                                @elseif($hasSiteOnlineGateway)
                                const defaultValue = 'online';
                                @elseif(\App\Helpers\Configs::get('allow_to_charge_using_receipt' , 0))
                                const defaultValue = 'charge_using_receipt';
                                @else
                                const defaultValue = 'false';
                                @endif

                                    hiddenInput.value = defaultValue;

                                options.forEach(opt => {
                                    const radio = opt.querySelector('.payment-radio');
                                    const radioInner = radio.querySelector('div');

                                    if (opt.dataset.value === defaultValue) {
                                        opt.classList.add('ring-2', 'ring-blue-500', 'ring-offset-2');
                                        radio.classList.add('scale-110');
                                        // Set selected state
                                        radio.classList.remove('border-gray-300', 'dark:border-gray-600', 'bg-transparent');
                                        radio.classList.add('border-blue-500', 'bg-blue-500');
                                        radioInner.classList.remove('bg-transparent');
                                        radioInner.classList.add('bg-white');
                                    } else {
                                        opt.classList.remove('ring-2', 'ring-blue-500', 'ring-offset-2');
                                        radio.classList.remove('scale-110');
                                        // Set unselected state
                                        radio.classList.remove('border-blue-500', 'bg-blue-500');
                                        radio.classList.add('border-gray-300', 'dark:border-gray-600', 'bg-transparent');
                                        radioInner.classList.remove('bg-white');
                                        radioInner.classList.add('bg-transparent');
                                    }

                                    opt.addEventListener('click', () => {
                                        // Remove active state from all options
                                        options.forEach(o => {
                                            const oRadio = o.querySelector('.payment-radio');
                                            const oRadioInner = oRadio.querySelector('div');

                                            o.classList.remove('ring-2', 'ring-blue-500', 'ring-offset-2');
                                            oRadio.classList.remove('scale-110');

                                            // Set unselected state
                                            oRadio.classList.remove('border-blue-500', 'bg-blue-500');
                                            oRadio.classList.add('border-gray-300', 'dark:border-gray-600', 'bg-transparent');
                                            oRadioInner.classList.remove('bg-white');
                                            oRadioInner.classList.add('bg-transparent');
                                        });

                                        // Add active state to clicked option
                                        opt.classList.add('ring-2', 'ring-blue-500', 'ring-offset-2');
                                        radio.classList.add('scale-110');

                                        // Set selected state
                                        radio.classList.remove('border-gray-300', 'dark:border-gray-600', 'bg-transparent');
                                        radio.classList.add('border-blue-500', 'bg-blue-500');
                                        radioInner.classList.remove('bg-transparent');
                                        radioInner.classList.add('bg-white');

                                        hiddenInput.value = opt.dataset.value;
                                    });
                                });
                            }

                            const inputs = document.querySelectorAll(".ts");

                            inputs.forEach((input) => {
                                if (input.type === "number") {
                                    input.type = "text";
                                }

                                function formatInput(el) {
                                    let value = el.value.replace(/\D/g, "");
                                    if (value) {
                                        el.value = Number(value).toLocaleString("en-US");
                                    }
                                }

                                input.addEventListener("input", function () {
                                    formatInput(this);
                                });

                                input.addEventListener("click", function () {
                                    formatInput(this);
                                });

                                input.addEventListener("blur", function () {
                                    this.value = this.value.replace(/,/g, "");
                                });
                            });

                        </script>
                    @endpush

                    <!-- Submit Button -->
                    <button type="submit"
                            class="group relative w-full bg-blue-500 hover:bg-blue-600 text-white font-semibold py-3 sm:py-4 px-4 sm:px-6 rounded-xl sm:rounded-2xl shadow-lg hover:shadow-xl transform hover:scale-[1.02] transition-all duration-300 ease-in-out focus:outline-none focus:ring-4 focus:ring-blue-500/50 dark:focus:ring-blue-400/50">
                        <span class="flex items-center justify-center gap-2 sm:gap-3">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                            <span class="text-sm sm:text-base">@lang('wallet.confirm_and_pay')</span>
                        </span>
                        <div
                            class="absolute inset-0 bg-white/20 rounded-xl sm:rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </button>
                </form>
            </div>
        </div>
    </div>

@endsection
