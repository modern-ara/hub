<div class="rounded-2xl p-2 min-h-[95vh] ScrollReveal"
     x-data="{
        activeTab: '{{ \App\Helpers\Configs::get('first_subscriptions_months' , 1) }}',
        discount: '{{ \App\Helpers\Configs::get('first_subscriptions_month_discount' , 0) }}'
    }">

    @push('scripts')
        <script
            src="/assets/js/lottie-player.js"></script>
    @endpush

    <div class="mb-2 ScrollReveal">
        <lottie-player
            class="max-w-full mx-auto"
            autoplay
            mode="normal"
            loop
            repeat
            speed="1.5"
            src="https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/animations/upgradeToPremium.json"
            style="width: 14rem"
        >
        </lottie-player>
    </div>

    <div class="container mx-auto text-center">
        <h2 class="inline-block mb-4 text-xl font-semibold tracking-tight text-transparent lg:text-3xl text-neutral-900 dark:text-white bg-gradient-to-r bg-clip-text "
            style="background-color: {{ \App\Helpers\Configs::get('pricing_bg_color_primary', '#f97316') }};">
            @lang('pricing.pricing_title')
        </h2>
    </div>

    @php
        $isDurationCardsMode = intval(\App\Helpers\Configs::get('subscriptions_pricing_mode', 1)) === 2;
    @endphp

    @if($isDurationCardsMode)
        @php
            $durationCards = [
                ['slot' => 1, 'months' => intval(\App\Helpers\Configs::get('first_subscriptions_months', 1)), 'discount' => floatval(\App\Helpers\Configs::get('first_subscriptions_month_discount', 0))],
                ['slot' => 2, 'months' => intval(\App\Helpers\Configs::get('second_subscriptions_months', 0)), 'discount' => floatval(\App\Helpers\Configs::get('second_subscriptions_month_discount', 0))],
                ['slot' => 3, 'months' => intval(\App\Helpers\Configs::get('third_subscriptions_months', 0)), 'discount' => floatval(\App\Helpers\Configs::get('third_subscriptions_month_discount', 0))],
            ];
            $monthlyPrice = floatval(\App\Helpers\Configs::get('first_subscriptions_monthly_price', 0));
        @endphp

        <div class="container grid grid-cols-1 gap-4 mx-auto md:grid-cols-2 xl:grid-cols-3">
            @foreach($durationCards as $durationCard)
                @php
                    $slot = intval($durationCard['slot']);
                    $months = intval($durationCard['months']);
                @endphp
                @continue($months < 1)
                @continue($monthlyPrice <= 0 && $slot !== 1)

                @php
                    $discount = max(floatval($durationCard['discount']), 0);
                    $rawAmount = $monthlyPrice * $months;
                    $payableAmount = max($rawAmount - (($rawAmount * $discount) / 100), 0);
                @endphp

                <div
                    class="w-full p-2 rounded-3xl shadow-sm flex flex-col dark:bg-gray-800 dark:bg-[radial-gradient(164.75%_100%_at_50%_0%,#334155_0%,#0F172A_48.73%)] dark:text-white"
                    style="background-color: {{ $discount > 0 ? \App\Helpers\Configs::get('pricing_bg_color_discount_light', '#fecdd3') : \App\Helpers\Configs::get('pricing_bg_color_light', '#fed7aa') }};">
                    <div class="py-6 text-white rounded-3xl bg-gradient-to-br"
                         style="background-color: {{ $discount > 0 ? \App\Helpers\Configs::get('pricing_bg_color_discount', '#ef4444') : \App\Helpers\Configs::get('pricing_bg_color_primary', '#f97316') }};">
                        <h2 class="text-center font-bold block rounded-full text-lg md:text-2xl mx-auto bg-white/30 text-white max-w-[80%] py-2">
                            {{ number_format($months) }} @lang('pricing.monthly')
                        </h2>

                        @if($monthlyPrice > 0)
                            <span class="block mt-2 text-3xl font-semibold text-center {{ $discount > 0 ? 'line-through text-sm opacity-50' : '' }}">
                                {{ number_format($rawAmount) }}
                                <span class="text-base">{{ \App\Helpers\Configs::getCurrency() }}</span>
                            </span>

                            @if($discount > 0)
                                <span class="block text-3xl font-semibold text-center text-rose-100 animate-pulse">
                                    {{ number_format($payableAmount) }}
                                    <span class="text-base">{{ \App\Helpers\Configs::getCurrency() }}</span>
                                </span>
                            @endif
                        @else
                            <span class="block my-2 text-lg font-semibold text-center text-white animate-pulse">
                                @lang('pricing.free_for_limited_time')
                            </span>
                        @endif
                    </div>

                    <div
                        class="flex flex-col gap-2 p-2 my-4 text-sm font-medium md:gap-4 lg:my-6 text-neutral-800 dark:text-white flex-1">
                        @if(\App\Helpers\Configs::get('show_ad_numbers_only_for_vip_users' , 0))
                            <div class="flex flex-row">
                                <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                                <label>@lang('pricing.full_access_to_numbers')</label>
                            </div>
                        @endif

                        @if(\App\Helpers\Configs::get('first_subscriptions_monthly_free_ads') && \App\Helpers\Configs::get('active_ads_per_person_simultaneously' , 0) != 1)
                            <div class="flex flex-row">
                                <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                                <label>
                                    @lang('pricing.free_ad') :
                                    {{ number_format(intval(\App\Helpers\Configs::get('first_subscriptions_monthly_free_ads')) * $months) }}
                                    @lang('ui.number')
                                </label>
                            </div>
                        @endif

                        @if(\App\Helpers\Configs::get('Wholesale_module' , 0))
                            <div class="flex flex-row">
                                <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                                <label>
                                    @lang('pricing.free_purchase_request') :
                                    {{ number_format(intval(\App\Helpers\Configs::get('first_subscriptions_monthly_free_wholesale_requests' , 10)) * $months) }}
                                    @lang('ui.number')
                                </label>
                            </div>
                        @endif

                        <div class="flex flex-row">
                            <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                            <label>
                                @lang('pricing.free_boost') :
                                {{ number_format(intval(\App\Helpers\Configs::get('first_subscriptions_monthly_free_republishes')) * $months) }}
                                @lang('ui.number')
                            </label>
                        </div>

                        <div class="flex flex-row">
                            <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                            <label>
                                @lang('pricing.free_pin') :
                                {{ number_format(intval(\App\Helpers\Configs::get('first_subscriptions_monthly_free_pins')) * $months) }}
                                @lang('ui.days')
                            </label>
                        </div>

                        <div class="flex flex-row">
                            <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                            <label>
                                @lang('pricing.free_special') :
                                {{ number_format(intval(\App\Helpers\Configs::get('first_subscriptions_monthly_free_specials')) * $months) }}
                                @lang('ui.number')
                            </label>
                        </div>

                        @if(\App\Helpers\Configs::get('ad_images_max_count' , 8) != \App\Helpers\Configs::get('vip_users_ad_images_max_count' , 8))
                            <div class="flex flex-row">
                                <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                                <label>
                                    @lang('pricing.increase_ad_images_to')
                                    {{ \App\Helpers\Configs::get('vip_users_ad_images_max_count') }}
                                    @lang('ui.number')
                                </label>
                            </div>
                        @endif
                    </div>

                    <button type="button"
                            wire:click="openPaymentModal({{ $slot }})"
                            wire:loading.attr="disabled"
                            wire:target="openPaymentModal,confirmPaymentModal"
                            class="block w-full py-4 mt-auto font-light text-center text-white rounded-full disabled:opacity-60"
                            style="background-color: {{ $discount > 0 ? \App\Helpers\Configs::get('pricing_bg_color_discount', '#ef4444') : \App\Helpers\Configs::get('pricing_bg_color_button', '#fb923c') }};">
                        @lang('pricing.select_this_plan')
                    </button>
                </div>
            @endforeach
        </div>
    @else
    <div class="mt-4 overflow-visible font-medium">
        <div role="tablist"
             class="container relative flex flex-row w-full p-1 mx-auto mb-4 text-sm text-center text-orange-800 align-middle bg-gradient-to-r from-white to-gray-50 rounded-xl shadow-lg border border-gray-100 pricing_months md:p-1.5 md:w-auto md:items-stretch md:justify-evenly md:text-base dark:from-slate-800 dark:to-slate-900 dark:text-white dark:border-slate-700 md:gap-2 lg:gap-3 xl:gap-4 overflow-visible"
             data-has-alpine-state="true">
            <a :style="activeTab === '{{ \App\Helpers\Configs::get('first_subscriptions_months') }}' ? 'background: linear-gradient(135deg, {{ \App\Helpers\Configs::get('pricing_bg_color_primary', '#f97316') }} 0%, {{ \App\Helpers\Configs::get('pricing_bg_color_primary', '#f97316') }}dd 100%); box-shadow: 0 4px 15px -3px {{ \App\Helpers\Configs::get('pricing_bg_color_primary', '#f97316') }}66, 0 0 0 1px {{ \App\Helpers\Configs::get('pricing_bg_color_primary', '#f97316') }}33; transform: scale(1.02);' : 'background: transparent;'"
               :class="{ 'text-white font-semibold dark:bg-slate-700': activeTab === '{{ \App\Helpers\Configs::get('first_subscriptions_months') }}', 'hover:bg-gray-100 dark:hover:bg-slate-800': activeTab !== '{{ \App\Helpers\Configs::get('first_subscriptions_months') }}' }"
               role="tab"
               class="relative w-full p-1.5 py-2 duration-300 ease-in-out rounded-lg cursor-pointer md:p-2 md:py-2.5 transition-all font-medium"
               @click="activeTab = '{{ \App\Helpers\Configs::get('first_subscriptions_months') }}'; discount = '{{\App\Helpers\Configs::get('first_subscriptions_month_discount')}}'">
                <span
                    class="block text-base font-bold md:text-lg">{{ \App\Helpers\Configs::get('first_subscriptions_months') }}</span>
                <span class="block text-[10px] opacity-90 md:text-xs">@lang('pricing.monthly')</span>

                @if(\App\Helpers\Configs::get('first_subscriptions_month_discount'))
                    <span
                        class="absolute top-2 rtl:left-2 ltr:right-2 text-white rounded-full text-[10px] font-bold px-1.5 py-0.5 md:px-2 md:py-1 inline-flex items-center justify-center shadow-md z-10 border border-white/50 dark:border-slate-900/50"
                        style="background: linear-gradient(135deg, {{ \App\Helpers\Configs::get('pricing_bg_color_discount', '#ef4444') }} 0%, {{ \App\Helpers\Configs::get('pricing_bg_color_discount', '#ef4444') }}dd 100%);">
                        <span class="text-[10px] md:text-xs">{{ \App\Helpers\Configs::get('first_subscriptions_month_discount' , 0) }}%</span>
                        <span class="hidden md:inline ml-0.5 text-[9px]">@lang('wallet.discount')</span>
                    </span>
                @endif

            </a>
            <a :style="activeTab === '{{ \App\Helpers\Configs::get('second_subscriptions_months') }}' ? 'background: linear-gradient(135deg, {{ \App\Helpers\Configs::get('pricing_bg_color_primary', '#f97316') }} 0%, {{ \App\Helpers\Configs::get('pricing_bg_color_primary', '#f97316') }}dd 100%); box-shadow: 0 4px 15px -3px {{ \App\Helpers\Configs::get('pricing_bg_color_primary', '#f97316') }}66, 0 0 0 1px {{ \App\Helpers\Configs::get('pricing_bg_color_primary', '#f97316') }}33; transform: scale(1.02);' : 'background: transparent;'"
               :class="{ 'text-white font-semibold dark:bg-slate-700': activeTab === '{{ \App\Helpers\Configs::get('second_subscriptions_months') }}', 'hover:bg-gray-100 dark:hover:bg-slate-800': activeTab !== '{{ \App\Helpers\Configs::get('second_subscriptions_months') }}' }"
               role="tab"
               class="relative w-full p-1.5 py-2 duration-300 ease-in-out rounded-lg cursor-pointer md:p-2 md:py-2.5 transition-all font-medium"
               @click="activeTab = '{{ \App\Helpers\Configs::get('second_subscriptions_months') }}'; discount = '{{\App\Helpers\Configs::get('second_subscriptions_month_discount')}}'">
                <span
                    class="block text-base font-bold md:text-lg">{{ \App\Helpers\Configs::get('second_subscriptions_months') }}</span>
                <span class="block text-[10px] opacity-90 md:text-xs">@lang('pricing.monthly')</span>

                @if(\App\Helpers\Configs::get('second_subscriptions_month_discount',0))
                    <span
                        class="absolute top-2 rtl:left-2 ltr:right-2 text-white rounded-full text-[10px] font-bold px-1.5 py-0.5 md:px-2 md:py-1 inline-flex items-center justify-center shadow-md z-10 border border-white/50 dark:border-slate-900/50"
                        style="background: linear-gradient(135deg, {{ \App\Helpers\Configs::get('pricing_bg_color_discount', '#ef4444') }} 0%, {{ \App\Helpers\Configs::get('pricing_bg_color_discount', '#ef4444') }}dd 100%);">
                        <span class="text-[10px] md:text-xs">{{ \App\Helpers\Configs::get('second_subscriptions_month_discount',0) }}%</span>
                        <span class="hidden md:inline ml-0.5 text-[9px]">@lang('wallet.discount')</span>
                    </span>
                @endif

            </a>
            <a :style="activeTab === '{{ \App\Helpers\Configs::get('third_subscriptions_months') }}' ? 'background: linear-gradient(135deg, {{ \App\Helpers\Configs::get('pricing_bg_color_primary', '#f97316') }} 0%, {{ \App\Helpers\Configs::get('pricing_bg_color_primary', '#f97316') }}dd 100%); box-shadow: 0 4px 15px -3px {{ \App\Helpers\Configs::get('pricing_bg_color_primary', '#f97316') }}66, 0 0 0 1px {{ \App\Helpers\Configs::get('pricing_bg_color_primary', '#f97316') }}33; transform: scale(1.02);' : 'background: transparent;'"
               :class="{ 'text-white font-semibold dark:bg-slate-700': activeTab === '{{ \App\Helpers\Configs::get('third_subscriptions_months') }}', 'hover:bg-gray-100 dark:hover:bg-slate-800': activeTab !== '{{ \App\Helpers\Configs::get('third_subscriptions_months') }}' }"
               role="tab"
               class="relative w-full p-1.5 py-2 duration-300 ease-in-out rounded-lg cursor-pointer md:p-2 md:py-2.5 transition-all font-medium"
               @click="activeTab = '{{ \App\Helpers\Configs::get('third_subscriptions_months') }}'; discount = '{{\App\Helpers\Configs::get('third_subscriptions_month_discount')}}'">
                <span
                    class="block text-base font-bold md:text-lg">{{ \App\Helpers\Configs::get('third_subscriptions_months') }}</span>
                <span class="block text-[10px] opacity-90 md:text-xs">@lang('pricing.monthly')</span>

                @if(\App\Helpers\Configs::get('third_subscriptions_month_discount'))
                    <span
                        class="absolute top-2 rtl:left-2 ltr:right-2 text-white rounded-full text-[10px] font-bold px-1.5 py-0.5 md:px-2 md:py-1 inline-flex items-center justify-center shadow-md z-10 border border-white/50 dark:border-slate-900/50"
                        style="background: linear-gradient(135deg, {{ \App\Helpers\Configs::get('pricing_bg_color_discount', '#ef4444') }} 0%, {{ \App\Helpers\Configs::get('pricing_bg_color_discount', '#ef4444') }}dd 100%);">
                        <span class="text-[10px] md:text-xs">{{ \App\Helpers\Configs::get('third_subscriptions_month_discount') }}%</span>
                        <span class="hidden md:inline ml-0.5 text-[9px]">@lang('wallet.discount')</span>
                    </span>
                @endif
            </a>
        </div>
    </div>

    <div class="container grid grid-cols-1 gap-4 mx-auto lg:grid-cols-2 xl:grid-cols-3">
        <div @if(!\App\Helpers\Configs::get('first_subscriptions_monthly_price')) x-show="activeTab == 1" @endif
        class="w-full p-2 rounded-3xl shadow-sm dark:bg-gray-800 dark:bg-[radial-gradient(164.75%_100%_at_50%_0%,#334155_0%,#0F172A_48.73%)] dark:text-white"
             :style="'background-color: ' + (discount > 0 ? '{{ \App\Helpers\Configs::get('pricing_bg_color_discount_light', '#fecdd3') }}' : '{{ \App\Helpers\Configs::get('pricing_bg_color_light', '#fed7aa') }}')">
            <div class="py-6 text-white rounded-3xl bg-gradient-to-br"
                 :style="'background-color: ' + (discount > 0 ? '{{ \App\Helpers\Configs::get('pricing_bg_color_discount', '#ef4444') }}' : '{{ \App\Helpers\Configs::get('pricing_bg_color_primary', '#f97316') }}')">
                <h2 class="text-center font-medium block rounded-full text-sm mx-auto bg-white/30 text-white max-w-[50%] py-1">
                    {{ \App\Helpers\Configs::get('first_subscriptions_name') }}
                </h2>
                @if(\App\Helpers\Configs::get('first_subscriptions_monthly_price'))
                    <span class="block mt-2 text-3xl font-semibold text-center "
                          :class="discount > 0 ? 'line-through text-sm opacity-50' : ''">
                        <span
                            x-text="(({{ \App\Helpers\Configs::get('first_subscriptions_monthly_price') }} * activeTab)).toLocaleString()"></span>
                        <span class="text-base">
                            {{ \App\Helpers\Configs::getCurrency() }}
                        </span>
                    </span>

                    <span x-show="discount > 0"
                          class="block text-3xl font-semibold text-center text-rose-100 animate-pulse">
                        <span
                            x-text="(((({{ \App\Helpers\Configs::get('first_subscriptions_monthly_price') }} * activeTab))) * (100 - discount) / 100 ) .toLocaleString()"></span>
                        <span class="text-base">
                            {{ \App\Helpers\Configs::getCurrency() }}
                        </span>
                    </span>
                @else
                    <span
                        class="block my-2 text-lg font-semibold text-center text-white animate-pulse">
                        <span>
                            🎁
                            @lang('pricing.free_for_limited_time')
                            🎁
                        </span>
                    </span>
                @endif
            </div>

            <div
                class="flex flex-col gap-2 p-2 my-4 text-sm font-medium md:gap-4 lg:my-6 text-neutral-800 dark:text-white">
                @if(\App\Helpers\Configs::get('show_ad_numbers_only_for_vip_users' , 0))
                    <div class="flex flex-row">
                        <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                        </svg>
                        <label>
                            @lang('pricing.full_access_to_numbers')
                        </label>
                    </div>
                @endif

                @if(\App\Helpers\Configs::get('first_subscriptions_monthly_free_ads') && \App\Helpers\Configs::get('active_ads_per_person_simultaneously' , 0) != 1)
                    <div class="flex flex-row">
                        <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                        </svg>
                        <label>
                            @lang('pricing.free_ad') :
                            <span
                                x-text="(({{ \App\Helpers\Configs::get('first_subscriptions_monthly_free_ads') }} * activeTab)).toLocaleString()"></span>
                            @lang('ui.number')
                        </label>
                    </div>
                @endif

                @if(\App\Helpers\Configs::get('Wholesale_module' , 0))
                    <div class="flex flex-row">
                        <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                        </svg>
                        <label>
                            @lang('pricing.free_purchase_request') :
                            <span
                                x-text="(({{ \App\Helpers\Configs::get('first_subscriptions_monthly_free_wholesale_requests' , 10) }} * activeTab)).toLocaleString()"></span>
                            @lang('ui.number')
                        </label>
                    </div>
                @endif

                <div class="flex flex-row">
                    <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round"></path>
                        </g>
                    </svg>
                    <label>
                        @lang('pricing.free_boost') :
                        <span
                            x-text="(({{ \App\Helpers\Configs::get('first_subscriptions_monthly_free_republishes') }} * activeTab)).toLocaleString()"></span>
                        @lang('ui.number')
                    </label>
                </div>

                <div class="flex flex-row">
                    <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round"></path>
                        </g>
                    </svg>
                    <label>
                        @lang('pricing.free_pin') :
                        <span
                            x-text="(({{ \App\Helpers\Configs::get('first_subscriptions_monthly_free_pins') }} * activeTab)).toLocaleString()"></span>
                        @lang('ui.days')
                    </label>
                </div>

                <div class="flex flex-row">
                    <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round"></path>
                        </g>
                    </svg>
                    <label>
                        @lang('pricing.free_special') :
                        <span
                            x-text="(({{ \App\Helpers\Configs::get('first_subscriptions_monthly_free_specials') }} * activeTab)).toLocaleString()">
                    </span>
                        @lang('ui.number')
                    </label>
                </div>

                @if(\App\Helpers\Configs::get('ad_images_max_count' , 8) != \App\Helpers\Configs::get('vip_users_ad_images_max_count' , 8))
                    <div class="flex flex-row">
                        <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                        </svg>
                        <label>
                            @lang('pricing.increase_ad_images_to')
                            {{ \App\Helpers\Configs::get('vip_users_ad_images_max_count') }}
                            @lang('ui.number')
                        </label>
                    </div>
                @endif

            </div>

            <button type="button"
                    wire:loading.attr="disabled"
                    wire:target="openPaymentModal,confirmPaymentModal"
                    @click="$wire.openPaymentModal(1, parseInt(activeTab, 10))"
                    class="block w-full py-4 mt-2 font-light text-center text-white rounded-full disabled:opacity-60"
                     :style="'background-color: ' + (discount > 0 ? '{{ \App\Helpers\Configs::get('pricing_bg_color_discount', '#ef4444') }}' : '{{ \App\Helpers\Configs::get('pricing_bg_color_button', '#fb923c') }}')">
                @lang('pricing.select_this_plan')
            </button>
        </div>

        <div
            class="w-full p-2 rounded-3xl shadow-sm dark:bg-gray-800 dark:bg-[radial-gradient(164.75%_100%_at_50%_0%,#334155_0%,#0F172A_48.73%)] dark:text-white"
            :style="'background-color: ' + (discount > 0 ? '{{ \App\Helpers\Configs::get('pricing_bg_color_discount_light', '#fecdd3') }}' : '{{ \App\Helpers\Configs::get('pricing_bg_color_light', '#fed7aa') }}')">
            <div class="py-6 text-white rounded-3xl bg-gradient-to-br"
                 :style="'background-color: ' + (discount > 0 ? '{{ \App\Helpers\Configs::get('pricing_bg_color_discount', '#ef4444') }}' : '{{ \App\Helpers\Configs::get('pricing_bg_color_primary', '#f97316') }}')">
                <h2 class="text-center font-medium block rounded-full text-sm mx-auto bg-white/30 text-white max-w-[50%] py-1">
                    {{ \App\Helpers\Configs::get('second_subscriptions_name') }}
                </h2>
                <span class="block mt-2 text-3xl font-semibold text-center "
                      :class="discount > 0 ? 'line-through text-sm opacity-50' : ''">
                        <span
                            x-text="(({{ \App\Helpers\Configs::get('second_subscriptions_monthly_price') }} * activeTab)).toLocaleString()"></span>
                        <span class="text-base">
                            {{ \App\Helpers\Configs::getCurrency() }}
                        </span>
                    </span>

                <span x-show="discount > 0"
                      class="block text-3xl font-semibold text-center text-rose-100 animate-pulse">
                        <span
                            x-text="(((({{ \App\Helpers\Configs::get('second_subscriptions_monthly_price') }} * activeTab))) * (100 - discount) / 100 ) .toLocaleString()"></span>
                        <span class="text-base">
                            {{ \App\Helpers\Configs::getCurrency() }}
                        </span>
                    </span>
            </div>

            <div
                class="flex flex-col gap-2 p-2 my-4 text-sm font-medium md:gap-4 lg:my-6 text-neutral-800 dark:text-white">

                @if(\App\Helpers\Configs::get('show_ad_numbers_only_for_vip_users' , 0))
                    <div class="flex flex-row">
                        <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                        </svg>
                        <label>
                            @lang('pricing.full_access_to_numbers')
                        </label>
                    </div>
                @endif

                @if(\App\Helpers\Configs::get('second_subscriptions_monthly_free_ads') && \App\Helpers\Configs::get('active_ads_per_person_simultaneously' , 0) != 1)
                    <div class="flex flex-row">
                        <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                        </svg>
                        <label>
                            @lang('pricing.free_ad') :
                            <span
                                x-text="(({{ \App\Helpers\Configs::get('second_subscriptions_monthly_free_ads') }} * activeTab)).toLocaleString()"></span>
                            @lang('ui.number')
                        </label>
                    </div>
                @endif

                @if(\App\Helpers\Configs::get('Wholesale_module' , 0))
                    <div class="flex flex-row">
                        <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                        </svg>
                        <label>
                            @lang('pricing.free_purchase_request') :
                            <span
                                x-text="(({{ \App\Helpers\Configs::get('second_subscriptions_monthly_free_wholesale_requests' , 10) }} * activeTab)).toLocaleString()"></span>
                            @lang('ui.number')
                        </label>
                    </div>
                @endif

                <div class="flex flex-row">
                    <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round"></path>
                        </g>
                    </svg>
                    <label>
                        @lang('pricing.free_boost') :
                        <span
                            x-text="(({{ \App\Helpers\Configs::get('second_subscriptions_monthly_free_republishes') }} * activeTab)).toLocaleString()"></span>
                        @lang('ui.number')
                    </label>
                </div>

                <div class="flex flex-row">
                    <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round"></path>
                        </g>
                    </svg>
                    <label>
                        @lang('pricing.free_pin') :
                        <span
                            x-text="(({{ \App\Helpers\Configs::get('second_subscriptions_monthly_free_pins') }} * activeTab)).toLocaleString()"></span>
                        @lang('ui.days')
                    </label>
                </div>

                <div class="flex flex-row">
                    <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round"></path>
                        </g>
                    </svg>
                    <label>
                        @lang('pricing.free_special') :
                        <span
                            x-text="(({{ \App\Helpers\Configs::get('second_subscriptions_monthly_free_specials') }} * activeTab)).toLocaleString()"></span>
                        @lang('ui.number')
                    </label>
                </div>

                @if(\App\Helpers\Configs::get('ad_images_max_count' , 8) != \App\Helpers\Configs::get('vip_users_ad_images_max_count' , 8))
                    <div class="flex flex-row">
                        <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                        </svg>
                        <label>
                            @lang('pricing.increase_ad_images_to')
                            {{ \App\Helpers\Configs::get('vip_users_ad_images_max_count') }}
                            @lang('ui.number')
                        </label>
                    </div>
                @endif

            </div>

            <button type="button"
                    wire:loading.attr="disabled"
                    wire:target="openPaymentModal,confirmPaymentModal"
                    @click="$wire.openPaymentModal(2, parseInt(activeTab, 10))"
                    class="block w-full py-4 mt-2 font-light text-center text-white rounded-full disabled:opacity-60"
                    :style="'background-color: ' + (discount > 0 ? '{{ \App\Helpers\Configs::get('pricing_bg_color_discount', '#ef4444') }}' : '{{ \App\Helpers\Configs::get('pricing_bg_color_button', '#fb923c') }}')">
                @lang('pricing.select_this_plan')
            </button>
        </div>

        <div
            class="w-full p-2 rounded-3xl shadow-sm dark:bg-gray-800 dark:bg-[radial-gradient(164.75%_100%_at_50%_0%,#334155_0%,#0F172A_48.73%)] dark:text-white"
            :style="'background-color: ' + (discount > 0 ? '{{ \App\Helpers\Configs::get('pricing_bg_color_discount_light', '#fecdd3') }}' : '{{ \App\Helpers\Configs::get('pricing_bg_color_light', '#fed7aa') }}')">
            <div class="py-6 text-white rounded-3xl bg-gradient-to-br"
                 :style="'background-color: ' + (discount > 0 ? '{{ \App\Helpers\Configs::get('pricing_bg_color_discount', '#ef4444') }}' : '{{ \App\Helpers\Configs::get('pricing_bg_color_primary', '#f97316') }}')">
                <h2 class="text-center font-medium block rounded-full text-sm mx-auto bg-white/30 text-white max-w-[50%] py-1">
                    {{ \App\Helpers\Configs::get('third_subscriptions_name') }}
                </h2>
                <span class="block mt-2 text-3xl font-semibold text-center "
                      :class="discount > 0 ? 'line-through text-sm opacity-50' : ''">
                        <span
                            x-text="(({{ \App\Helpers\Configs::get('third_subscriptions_monthly_price') }} * activeTab)).toLocaleString()"></span>
                        <span class="text-base">
                            {{ \App\Helpers\Configs::getCurrency() }}
                        </span>
                    </span>

                <span x-show="discount > 0"
                      class="block text-3xl font-semibold text-center text-rose-100 animate-pulse">
                        <span
                            x-text="(((({{ \App\Helpers\Configs::get('third_subscriptions_monthly_price') }} * activeTab))) * (100 - discount) / 100 ) .toLocaleString()"></span>
                        <span class="text-base">
                            {{ \App\Helpers\Configs::getCurrency() }}
                        </span>
                    </span>
            </div>

            <div
                class="flex flex-col gap-2 p-2 my-4 text-sm font-medium md:gap-4 lg:my-6 text-neutral-800 dark:text-white">

                @if(\App\Helpers\Configs::get('show_ad_numbers_only_for_vip_users' , 0))
                    <div class="flex flex-row">
                        <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                        </svg>
                        <label>
                            @lang('pricing.full_access_to_numbers')
                        </label>
                    </div>
                @endif

                @if(\App\Helpers\Configs::get('third_subscriptions_monthly_free_ads') && \App\Helpers\Configs::get('active_ads_per_person_simultaneously' , 0) != 1)
                    <div class="flex flex-row">
                        <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                        </svg>
                        <label>
                            @lang('pricing.free_ad') :
                            <span
                                x-text="(({{ \App\Helpers\Configs::get('third_subscriptions_monthly_free_ads') }} * activeTab)).toLocaleString()"></span>
                            @lang('ui.number')
                        </label>
                    </div>
                @endif

                @if(\App\Helpers\Configs::get('Wholesale_module' , 0))
                    <div class="flex flex-row">
                        <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                        </svg>
                        <label>
                            @lang('pricing.free_purchase_request') :
                            <span
                                x-text="(({{ \App\Helpers\Configs::get('third_subscriptions_monthly_free_wholesale_requests' , 10) }} * activeTab)).toLocaleString()"></span>
                            @lang('ui.number')
                        </label>
                    </div>
                @endif

                <div class="flex flex-row">
                    <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round"></path>
                        </g>
                    </svg>
                    <label>
                        @lang('pricing.free_boost') :
                        <span
                            x-text="(({{ \App\Helpers\Configs::get('third_subscriptions_monthly_free_republishes') }} * activeTab)).toLocaleString()"></span>
                        @lang('ui.number')
                    </label>
                </div>

                <div class="flex flex-row">
                    <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round"></path>
                        </g>
                    </svg>
                    <label>
                        @lang('pricing.free_pin') :
                        <span
                            x-text="(({{ \App\Helpers\Configs::get('third_subscriptions_monthly_free_pins') }} * activeTab)).toLocaleString()"></span>
                        @lang('ui.days')
                    </label>
                </div>

                <div class="flex flex-row">
                    <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round"></path>
                        </g>
                    </svg>
                    <label>
                        @lang('pricing.free_special') :
                        <span
                            x-text="(({{ \App\Helpers\Configs::get('third_subscriptions_monthly_free_specials') }} * activeTab)).toLocaleString()">
                        </span>
                        @lang('ui.number')
                    </label>

                </div>

                @if(\App\Helpers\Configs::get('ad_images_max_count' , 8) < \App\Helpers\Configs::get('vip_users_ad_images_max_count' , 8))
                    <div class="flex flex-row">
                        <svg class="size-6 me-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path d="M18 7L9.42857 17L6 13" stroke="#43c771" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M18 7L11.767 14.2718" stroke="#018e51" stroke-width="1.5"
                                      stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                        </svg>
                        <label>
                            @lang('pricing.increase_ad_images_to')
                            {{ \App\Helpers\Configs::get('vip_users_ad_images_max_count') }}
                            @lang('ui.number')
                        </label>
                    </div>
                @endif

            </div>

            <button type="button"
                    wire:loading.attr="disabled"
                    wire:target="openPaymentModal,confirmPaymentModal"
                    @click="$wire.openPaymentModal(3, parseInt(activeTab, 10))"
                    class="block w-full py-4 mt-2 font-light text-center text-white rounded-full disabled:opacity-60"
                    :style="'background-color: ' + (discount > 0 ? '{{ \App\Helpers\Configs::get('pricing_bg_color_discount', '#ef4444') }}' : '{{ \App\Helpers\Configs::get('pricing_bg_color_button', '#fb923c') }}')">
                @lang('pricing.select_this_plan')
            </button>
        </div>
    </div>
    @endif

    @if($showPaymentModal)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6 bg-slate-950/70 backdrop-blur-md"
             wire:click.self="closePaymentModal">
            <div class="relative w-full max-w-lg">
                <div class="pointer-events-none absolute -top-16 -right-12 h-36 w-36 rounded-full opacity-30 blur-2xl"
                     style="background-color: {{ \App\Helpers\Configs::get('pricing_bg_color_discount', '#ef4444') }};"></div>
                <div class="pointer-events-none absolute -bottom-16 -left-12 h-40 w-40 rounded-full opacity-30 blur-2xl"
                     style="background-color: {{ \App\Helpers\Configs::get('pricing_bg_color_primary', '#f97316') }};"></div>

                <div class="relative overflow-hidden rounded-2xl border border-white/35 bg-white/95 shadow-[0_20px_70px_-20px_rgba(0,0,0,0.55)] dark:bg-slate-900/95 dark:border-slate-700/70">
                    <div class="p-6 text-white"
                         style="background: linear-gradient(135deg, {{ \App\Helpers\Configs::get('pricing_bg_color_primary', '#f97316') }} 0%, {{ \App\Helpers\Configs::get('pricing_bg_color_discount', '#ef4444') }} 100%);">
                        <div class="inline-flex items-center gap-2 rounded-full border border-white/30 bg-white/20 px-3 py-1 text-xs font-medium">
                            <span class="h-2 w-2 rounded-full bg-white"></span>
                            تایید نهایی خرید اشتراک
                        </div>
                        <div class="mt-3 flex items-start justify-between gap-3">
                            <div>
                                <h3 class="text-xl font-semibold leading-tight">@lang('wallet.confirm_and_pay')</h3>
                                <p class="mt-1 text-sm text-white/90">لطفا جزئیات پرداخت را بررسی کنید.</p>
                            </div>
                            <button type="button"
                                    wire:click="closePaymentModal"
                                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/35 bg-white/20 text-white hover:bg-white/30 transition-colors"
                                    aria-label="close">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M18 6L6 18M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="p-6 space-y-3 text-sm text-slate-700 dark:text-slate-200">
                        <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 dark:border-slate-700 dark:bg-slate-800/70">
                            <span class="text-slate-500 dark:text-slate-300">پلن</span>
                            <span class="font-semibold">{{ $modalPlanName }}</span>
                        </div>
                        <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 dark:border-slate-700 dark:bg-slate-800/70">
                            <span class="text-slate-500 dark:text-slate-300">مدت</span>
                            <span class="font-semibold">{{ $modalMonths }} @lang('pricing.monthly')</span>
                        </div>
                        @if(floatval($modalPayableAmount) !== floatval($modalRawAmount))
                            <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 dark:border-slate-700 dark:bg-slate-800/70">
                                <span class="text-slate-500 dark:text-slate-300">مبلغ قبل از تخفیف</span>
                                <span class="font-semibold line-through opacity-80">{{ number_format($modalRawAmount) }} {{ \App\Helpers\Configs::getCurrency() }}</span>
                            </div>
                        @endif

                        <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 dark:border-slate-700 dark:bg-slate-800/70">
                            <span class="text-slate-500 dark:text-slate-300">موجودی کیف پول</span>
                            <span class="font-semibold">{{ number_format($modalMainBalance) }} {{ \App\Helpers\Configs::getCurrency() }}</span>
                        </div>

                        <div class="flex items-center justify-between rounded-2xl border px-4 py-3"
                             style="border-color: {{ \App\Helpers\Configs::get('pricing_bg_color_primary', '#f97316') }}33; background: linear-gradient(90deg, {{ \App\Helpers\Configs::get('pricing_bg_color_primary', '#f97316') }}10 0%, transparent 100%);">
                            <span class="text-slate-700 dark:text-slate-100">مبلغ قابل پرداخت</span>
                            <span class="text-lg font-bold"
                                  style="color: {{ \App\Helpers\Configs::get('pricing_bg_color_primary', '#f97316') }};">
                                @if(floatval($modalPayableAmount) > 0)
                                    {{ number_format($modalPayableAmount) }} {{ \App\Helpers\Configs::getCurrency() }}
                                @else
                                    رایگان
                                @endif
                            </span>
                        </div>
                    </div>

                    <div class="px-6 pb-6">
                        @if($modalRequireWalletTopUp)
                            <div class="rounded-2xl border border-amber-300 bg-amber-50/90 px-4 py-3 text-sm text-amber-800 dark:border-amber-500/40 dark:bg-amber-900/20 dark:text-amber-200">
                                <div class="flex items-start gap-2">
                                    <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M12 9v4m0 4h.01M5.07 19h13.86a2 2 0 0 0 1.73-3l-6.93-12a2 2 0 0 0-3.46 0l-6.93 12a2 2 0 0 0 1.73 3z"/>
                                    </svg>
                                    <p class="leading-6">
                                        ابتدا موجودی کیف پول خود را شارژ کنید و پس از شارژ کیف پول به این صفحه برگردید و مجددا پرداخت را انجام دهید.
                                    </p>
                                </div>
                                <a href="{{ route('wallet_top_up') }}"
                                   class="mt-3 inline-flex items-center justify-center rounded-xl bg-amber-600 px-3 py-2 text-xs font-medium text-white hover:bg-amber-700">
                                    افزایش موجودی کیف پول
                                </a>
                            </div>
                        @endif

                        <div class="mt-4 grid grid-cols-2 gap-3">
                            <button type="button"
                                    class="w-full rounded-2xl border border-slate-300 py-2.5 font-medium text-slate-700 transition-colors hover:bg-slate-100 dark:border-slate-600 dark:text-slate-200 dark:hover:bg-slate-800"
                                    wire:click="closePaymentModal">
                                انصراف
                            </button>
                            <button type="button"
                                    class="w-full rounded-2xl py-2.5 font-medium text-white shadow-lg transition-transform hover:scale-[1.02] disabled:cursor-not-allowed disabled:opacity-60"
                                    style="background: linear-gradient(135deg, {{ \App\Helpers\Configs::get('pricing_bg_color_button', '#fb923c') }} 0%, {{ \App\Helpers\Configs::get('pricing_bg_color_primary', '#f97316') }} 100%);"
                                    wire:click="confirmPaymentModal"
                                    wire:loading.attr="disabled"
                                    wire:loading.class="opacity-60"
                                    {{ $modalRequireWalletTopUp ? 'disabled' : '' }}
                                    wire:target="openPaymentModal,confirmPaymentModal,selectPlan">
                                <span wire:loading.remove wire:target="confirmPaymentModal,selectPlan">پرداخت</span>
                                <span wire:loading wire:target="confirmPaymentModal,selectPlan">در حال انتقال...</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

</div>
