<div
    class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto border border-slate-200/70 shadow-sm dark:border-slate-800">

    <div
        class="mb-4 rounded-2xl border border-slate-100 bg-slate-50/70 px-4 py-4 text-center dark:border-slate-800 dark:bg-slate-950/30">
        <div
            class="inline-flex items-center justify-center w-14 h-14 mb-3 shadow-sm rounded-2xl bg-sky-50 ring-1 ring-sky-100 dark:bg-sky-950/30 dark:ring-sky-900/60">
            <svg class="text-blue-600 size-7 dark:text-blue-400" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                 fill="CurrentColor">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <g>
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path fill-rule="nonzero"
                              d="M11 2l7.298 2.28a1 1 0 0 1 .702.955V7h2a1 1 0 0 1 1 1v2H9V8a1 1 0 0 1 1-1h7V5.97l-6-1.876L5 5.97v7.404a4 4 0 0 0 1.558 3.169l.189.136L11 19.58 14.782 17H10a1 1 0 0 1-1-1v-4h13v4a1 1 0 0 1-1 1l-3.22.001c-.387.51-.857.96-1.4 1.33L11 22l-5.38-3.668A6 6 0 0 1 3 13.374V5.235a1 1 0 0 1 .702-.954L11 2z"></path>
                    </g>
                </g>
            </svg>
        </div>
        <h2 class="mb-1 text-xl font-bold sm:text-2xl text-slate-900 dark:text-white">
            @lang('securePayment.activate_secure_payment')
        </h2>
        <p class="text-sm text-slate-600 dark:text-slate-400">
            <span class="font-semibold text-blue-600 dark:text-blue-400">"{{ $ad->title }}"</span>
        </p>
    </div>

    <div class=" mb-6">
        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
            @if(str_word_count(\App\Helpers\Configs::get('securePaymentTerms')) > 5)
                <div class="text-sm leading-relaxed text-slate-700 dark:text-slate-300 [&_strong]:font-semibold">
                    {!! \App\Helpers\Configs::get('securePaymentTerms') !!}
                </div>
            @else
                <div class="space-y-3">
                    <h3 class="font-semibold text-slate-900 dark:text-white">@lang('securePayment.rules_and_important_notes')
                        :</h3>
                    <ul class="space-y-2 text-sm text-slate-700 dark:text-slate-300 list-disc list-inside ms-2">
                        <li>@lang('securePayment.one_secure_payment_per_ad')</li>
                        <li>@lang('securePayment.activation_only_for_this_ad')</li>
                        <li>@lang('securePayment.only_one_payment_accepted')</li>
                        <li>@lang('securePayment.no_other_payments_until_completion')</li>
                    </ul>
                </div>
            @endif
        </div>
    </div>

    <div
        class=" mb-6 overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-900">
        <div class="border-b border-slate-200 bg-slate-50 px-4 py-3 dark:border-slate-700 dark:bg-slate-800">
            <h3 class="font-semibold text-slate-900 dark:text-white">@lang('securePayment.commission_table_title')</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-slate-700 dark:text-slate-200">
                <thead class="bg-slate-50/70 text-xs text-slate-500 dark:bg-slate-800/50 dark:text-slate-400">
                <tr>
                    <th scope="col"
                        class="px-4 py-3 text-right font-semibold">@lang('securePayment.commission_title')</th>
                    <th scope="col"
                        class="px-4 py-3 text-center font-semibold">@lang('securePayment.commission_amount')</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                <tr>
                    <td class="px-4 py-3 font-semibold text-slate-900 dark:text-white">@lang('securePayment.goods_price')</td>
                    <td class="px-4 py-3 text-center font-semibold text-slate-900 tabular-nums dark:text-white">{{ number_format($adAmount) }} {{ \App\Helpers\Configs::getCurrency() }}</td>
                </tr>
                <tr>
                    <td class="px-4 py-3 font-semibold text-slate-900 dark:text-white">@lang('securePayment.your_commission')
                        <span class="text-xs font-normal text-slate-500 dark:text-slate-400">({{ $sellerCommissionPercent }}٪)</span>
                    </td>
                    <td class="px-4 py-3 text-center tabular-nums">
                        <span
                            class="font-semibold text-slate-900 dark:text-white">{{ number_format($sellerCommissionAmount) }} {{ \App\Helpers\Configs::getCurrency() }}</span>
                        @if($maxCommission > 0)
                            <span
                                class="block mt-1 text-xs text-slate-500 dark:text-slate-400">@lang('securePayment.commission_cap', ['amount' => number_format($maxCommission), 'currency' => \App\Helpers\Configs::getCurrency()])</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="px-4 py-3 font-semibold text-slate-900 dark:text-white">@lang('securePayment.tax') <span
                            class="text-xs font-normal text-slate-500 dark:text-slate-400">({{ $taxPercent }}٪)</span>
                    </td>
                    <td class="px-4 py-3 text-center font-semibold text-slate-900 tabular-nums dark:text-white">{{ number_format($taxAmount) }} {{ \App\Helpers\Configs::getCurrency() }}</td>
                </tr>
                <tr class="bg-slate-50 dark:bg-slate-800/60">
                    <td class="px-4 py-3.5 text-base font-bold text-slate-900 dark:text-white">@lang('securePayment.total_amount')</td>
                    <td class="px-4 py-3.5 text-center text-lg font-bold text-slate-900 tabular-nums dark:text-white">{{ number_format($settlementAmount) }} {{ \App\Helpers\Configs::getCurrency() }}</td>
                </tr>
                </tbody>
            </table>
        </div>
        <p class="border-t border-slate-200 bg-amber-50 px-4 py-3 text-sm text-amber-800 dark:border-slate-700 dark:bg-amber-900/20 dark:text-amber-200">
            @lang('securePayment.commission_settlement_notice')
        </p>
    </div>

    @if(!$allowSecurePayment)
        <div class=" mb-6">
            @if($globalSecurePayment)
                <div
                    class="mb-5 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-900 shadow-sm shadow-emerald-100/60 dark:border-emerald-800/60 dark:bg-emerald-900/30 dark:text-emerald-100">
                    <span
                        class="mt-0.5 inline-flex size-8 items-center justify-center rounded-full bg-white/80 text-emerald-600 dark:bg-emerald-900/40 dark:text-emerald-300">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5 12.5L9 16.5L19 7.5" stroke="currentColor" stroke-width="2.2"
                                  stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </span>
                    <span>پرداخت امن سراسری برای تمام آگهی‌ها فعال می‌باشد.</span>
                </div>
            @endif
            @unless($globalSecurePayment)
                <div
                    class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm shadow-slate-100/70 dark:border-slate-700 dark:bg-slate-900/60 dark:shadow-none">
                    <div
                        class="flex items-center justify-between gap-3 border-b border-slate-200 bg-slate-50/70 px-4 py-3 text-sm font-semibold text-slate-900 dark:border-slate-700 dark:bg-slate-800/60 dark:text-white">
                        <span>وضعیت شرایط پرداخت امن</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm text-slate-700 dark:text-slate-200">
                            <thead class="text-xs uppercase text-slate-500 dark:text-slate-400">
                            <tr>
                                <th class="px-4 py-3 font-semibold text-left rtl:text-right">عنوان شرط</th>
                                <th class="px-4 py-3 font-semibold text-center">وضعیت</th>
                            </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @foreach($securePaymentChecklist as $item)
                                <tr class="transition-colors hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                                    <td class="px-4 py-3 font-semibold text-left rtl:text-right text-slate-900 dark:text-white">
                                        {{ $item['title'] }}
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        @if($item['status'])
                                            <span
                                                class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 p-1.5 text-emerald-700 dark:border-emerald-800/70 dark:bg-emerald-900/40 dark:text-emerald-300">
                                                <span
                                                    class="inline-flex size-5 items-center justify-center rounded-full bg-emerald-600 text-white dark:bg-emerald-500">
                                                    <svg class="size-3" viewBox="0 0 24 24" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M5 12.5L9 16.5L19 7.5" stroke="currentColor"
                                                              stroke-width="2.5" stroke-linecap="round"
                                                              stroke-linejoin="round"></path>
                                                    </svg>
                                                </span>
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center rounded-full border border-rose-200 bg-rose-50 p-1.5 text-rose-700 dark:border-rose-800/70 dark:bg-rose-900/40 dark:text-rose-300">
                                                <span
                                                    class="inline-flex size-5 items-center justify-center rounded-full bg-rose-600 text-white dark:bg-rose-500">
                                                    <svg class="size-3" viewBox="0 0 24 24" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M7 7L17 17M17 7L7 17" stroke="currentColor"
                                                              stroke-width="2.5" stroke-linecap="round"
                                                              stroke-linejoin="round"></path>
                                                    </svg>
                                                </span>
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endunless
        </div>
    @elseif(!$has_SecurePayment)
        <div class="space-y-3 px-4 pb-6">
            <div
                class="rounded-2xl border border-slate-200 bg-slate-50/80 p-3.5 dark:border-slate-700 dark:bg-slate-800/50">
                <label for="accept-secure-payment-terms"
                       class="flex cursor-pointer items-start gap-3 text-sm leading-6 text-slate-700 dark:text-slate-200">
                    <input id="accept-secure-payment-terms" type="checkbox" wire:model="acceptSecurePaymentTerms"
                           class="mt-1 size-4 shrink-0 rounded border-slate-300 text-blue-600 focus:ring-blue-500 dark:border-slate-600 dark:bg-slate-800">
                    <span class="text-pretty">@lang('securePayment.terms_agreement')</span>
                </label>
                @error('acceptSecurePaymentTerms')
                <p class="mt-2 text-sm text-rose-600 dark:text-rose-400">{{ __('validation.accepted', ['attribute' => __('securePayment.terms')]) }}</p>
                @enderror
            </div>
            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center">
                <button aria-label="@lang('securePayment.activate_secure_payment')"
                        class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 font-semibold text-white shadow-sm transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900"
                        wire:click="active()">
                    @lang('securePayment.activate_secure_payment')
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path
                                d="M6.25 14.75C6.25 15.1642 6.58579 15.5 7 15.5C7.41421 15.5 7.75 15.1642 7.75 14.75V8.75C7.75 8.33579 7.41421 8 7 8C6.58579 8 6.25 8.33579 6.25 8.75V14.75Z"
                                fill="CurrentColor"></path>
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                  d="M21.1884 8.00377C21.1262 7.99995 21.0584 7.99998 20.9881 8L20.9706 8.00001H18.2149C15.9435 8.00001 14 9.73607 14 12C14 14.2639 15.9435 16 18.2149 16H20.9706L20.9881 16C21.0584 16 21.1262 16 21.1884 15.9962C22.111 15.9397 22.927 15.2386 22.9956 14.2594C23.0001 14.1952 23 14.126 23 14.0619L23 14.0444V9.95556L23 9.93815C23 9.874 23.0001 9.80479 22.9956 9.74058C22.927 8.76139 22.111 8.06034 21.1884 8.00377ZM17.9706 13.0667C18.5554 13.0667 19.0294 12.5891 19.0294 12C19.0294 11.4109 18.5554 10.9333 17.9706 10.9333C17.3858 10.9333 16.9118 11.4109 16.9118 12C16.9118 12.5891 17.3858 13.0667 17.9706 13.0667Z"
                                  fill="CurrentColor"></path>
                            <path opacity="0.5"
                                  d="M21.1394 8.00152C21.1394 6.82091 21.0965 5.55447 20.3418 4.64658C20.2689 4.55894 20.1914 4.47384 20.1088 4.39124C19.3604 3.64288 18.4114 3.31076 17.239 3.15314C16.0998 2.99997 14.6442 2.99999 12.8064 3H10.6936C8.85583 2.99999 7.40019 2.99997 6.26098 3.15314C5.08856 3.31076 4.13961 3.64288 3.39124 4.39124C2.64288 5.13961 2.31076 6.08856 2.15314 7.26098C1.99997 8.40019 1.99999 9.85581 2 11.6936V11.8064C1.99999 13.6442 1.99997 15.0998 2.15314 16.239C2.31076 17.4114 2.64288 18.3604 3.39124 19.1088C4.13961 19.8571 5.08856 20.1892 6.26098 20.3469C7.40018 20.5 8.8558 20.5 10.6935 20.5H12.8064C14.6442 20.5 16.0998 20.5 17.239 20.3469C18.4114 20.1892 19.3604 19.8571 20.1088 19.1088C20.3133 18.9042 20.487 18.6844 20.6346 18.4486C21.0851 17.7291 21.1394 16.8473 21.1394 15.9985C21.0912 16 21.0404 16 20.9882 16L18.2149 16C15.9435 16 14 14.2639 14 12C14 9.73607 15.9435 8.00001 18.2149 8.00001L20.9881 8.00001C21.0403 7.99999 21.0912 7.99997 21.1394 8.00152Z"
                                  fill="CurrentColor"></path>
                        </g>
                    </svg>
                </button>
                <a href="{{ route('ad_boost', ['ad' => $ad]) }}" wire:navigate
                   class="flex items-center justify-center rounded-xl bg-slate-100 px-5 py-3 text-sm font-medium text-slate-800 ring-1 ring-slate-200 transition-colors hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-100 dark:ring-slate-700 dark:hover:bg-slate-700">
                    بازگشت
                </a>
            </div>
        </div>
    @elseif(!\App\Helpers\Configs::get('global_secure_payment' , 0) || $has_SecurePayment)
        <div class="flex flex-col gap-3 px-4 pb-6 lg:flex-row">
            <button
                class="flex items-center justify-center gap-2 w-full px-5 py-3.5 font-semibold text-white transition-all duration-200 bg-rose-600 rounded-xl hover:bg-rose-700 "
                wire:click="deactive()">
                @lang('securePayment.deactivate_secure_payment')
                <svg class="size-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path
                            d="M6.25 14.75C6.25 15.1642 6.58579 15.5 7 15.5C7.41421 15.5 7.75 15.1642 7.75 14.75V8.75C7.75 8.33579 7.41421 8 7 8C6.58579 8 6.25 8.33579 6.25 8.75V14.75Z"
                            fill="CurrentColor"></path>
                        <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M21.1884 8.00377C21.1262 7.99995 21.0584 7.99998 20.9881 8L20.9706 8.00001H18.2149C15.9435 8.00001 14 9.73607 14 12C14 14.2639 15.9435 16 18.2149 16H20.9706L20.9881 16C21.0584 16 21.1262 16 21.1884 15.9962C22.111 15.9397 22.927 15.2386 22.9956 14.2594C23.0001 14.1952 23 14.126 23 14.0619L23 14.0444V9.95556L23 9.93815C23 9.874 23.0001 9.80479 22.9956 9.74058C22.927 8.76139 22.111 8.06034 21.1884 8.00377ZM17.9706 13.0667C18.5554 13.0667 19.0294 12.5891 19.0294 12C19.0294 11.4109 18.5554 10.9333 17.9706 10.9333C17.3858 10.9333 16.9118 11.4109 16.9118 12C16.9118 12.5891 17.3858 13.0667 17.9706 13.0667Z"
                              fill="CurrentColor"></path>
                        <path opacity="0.5"
                              d="M21.1394 8.00152C21.1394 6.82091 21.0965 5.55447 20.3418 4.64658C20.2689 4.55894 20.1914 4.47384 20.1088 4.39124C19.3604 3.64288 18.4114 3.31076 17.239 3.15314C16.0998 2.99997 14.6442 2.99999 12.8064 3H10.6936C8.85583 2.99999 7.40019 2.99997 6.26098 3.15314C5.08856 3.31076 4.13961 3.64288 3.39124 4.39124C2.64288 5.13961 2.31076 6.08856 2.15314 7.26098C1.99997 8.40019 1.99999 9.85581 2 11.6936V11.8064C1.99999 13.6442 1.99997 15.0998 2.15314 16.239C2.31076 17.4114 2.64288 18.3604 3.39124 19.1088C4.13961 19.8571 5.08856 20.1892 6.26098 20.3469C7.40018 20.5 8.8558 20.5 10.6935 20.5H12.8064C14.6442 20.5 16.0998 20.5 17.239 20.3469C18.4114 20.1892 19.3604 19.8571 20.1088 19.1088C20.3133 18.9042 20.487 18.6844 20.6346 18.4486C21.0851 17.7291 21.1394 16.8473 21.1394 15.9985C21.0912 16 21.0404 16 20.9882 16L18.2149 16C15.9435 16 14 14.2639 14 12C14 9.73607 15.9435 8.00001 18.2149 8.00001L20.9881 8.00001C21.0403 7.99999 21.0912 7.99997 21.1394 8.00152Z"
                              fill="CurrentColor"></path>
                    </g>
                </svg>
            </button>
            <a href="{{ route('ad_boost', ['ad' => $ad]) }}" wire:navigate
               class="flex items-center justify-center w-full px-5 py-3 font-medium rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 ring-1 ring-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-100 dark:ring-slate-700 transition-all duration-200">
                بازگشت
            </a>
        </div>
    @endif
</div>
