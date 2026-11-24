@php
    $showPriceSection = $hasPrice && !($allowPricing ?? false);
    $showInventorySection = $allowInventoryOnAd ?? false;
    $hasBothSections = $showPriceSection && $showInventorySection;
@endphp

@if($showPriceSection || $showInventorySection)
    <div class="grid grid-cols-1 gap-4 mb-4 md:grid-cols-2">
        @if($showPriceSection)
            @php
                $initialPriceValue = old('price', $price ?? null);
                $autoCheckNoPriceWhenEmpty = $autoCheckNoPriceWhenEmpty ?? false;
                $isNoPriceSelected = $autoCheckNoPriceWhenEmpty && ($initialPriceValue === null || $initialPriceValue === '');
            @endphp
            <div
                class="@if(! $hasBothSections) md:col-span-2 @endif flex flex-col self-stretch w-full min-w-0 h-full rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-800/60 p-4 shadow-sm"
                x-data="{
            price: @js($initialPriceValue),
            noPrice: {{ $isNoPriceSelected ? 'true' : 'false' }},
            hasDiscount: {{ ((isset($discount) && $discount !== null && $discount !== '') || !empty($discount_start_at) || !empty($discount_end_at)) ? 'true' : 'false' }},
            discountDuration: null,
            discountedPriceText: '',
            normalizeDigits(value) {
                const input = String(value ?? '');
                const persianDigits = '۰۱۲۳۴۵۶۷۸۹';
                const arabicDigits = '٠١٢٣٤٥٦٧٨٩';

                return input
                    .replace(/[۰-۹]/g, (d) => persianDigits.indexOf(d))
                    .replace(/[٠-٩]/g, (d) => arabicDigits.indexOf(d));
            },
            parseNumber(value) {
                const normalized = this.normalizeDigits(value).replace(/[^0-9]/g, '');
                if (!normalized) {
                    return 0;
                }
                return Number.parseInt(normalized, 10) || 0;
            },
            formatNumber(value) {
                return Number(value || 0).toLocaleString('en-US');
            },
            updateDiscountedPrice() {
                if (this.noPrice || !this.hasDiscount) {
                    this.discountedPriceText = '';
                    return;
                }

                const priceInput = document.getElementById('price');
                const discountInput = document.getElementById('discount');
                const rawPrice = priceInput ? priceInput.value : this.price;
                const priceValue = this.parseNumber(rawPrice);
                const discountValue = this.parseNumber(discountInput ? discountInput.value : '');

                if (!priceValue || discountValue < 1 || discountValue > 100) {
                    this.discountedPriceText = '';
                    return;
                }

                const discountedPrice = Math.floor(priceValue - ((priceValue * discountValue) / 100));
                this.discountedPriceText = this.formatNumber(discountedPrice);
            },
            formatDateTime(date) {
                const year = date.getFullYear();
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const day = String(date.getDate()).padStart(2, '0');
                const hour = String(date.getHours()).padStart(2, '0');
                const minute = String(date.getMinutes()).padStart(2, '0');
                const second = String(date.getSeconds()).padStart(2, '0');
                return `${year}-${month}-${day} ${hour}:${minute}:${second}`;
            },
            calculateEndByDuration(duration) {
                const end = new Date();
                switch (duration) {
                    case '1_day':
                        end.setDate(end.getDate() + 1);
                        break;
                    case '2_days':
                        end.setDate(end.getDate() + 2);
                        break;
                    case '3_days':
                        end.setDate(end.getDate() + 3);
                        break;
                    case '1_week':
                        end.setDate(end.getDate() + 7);
                        break;
                    case '2_weeks':
                        end.setDate(end.getDate() + 14);
                        break;
                    case '1_month':
                        end.setMonth(end.getMonth() + 1);
                        break;
                    default:
                        return null;
                }
                return this.formatDateTime(end);
            },
            syncDiscountDates() {
                if (!this.$wire) {
                    return;
                }

                if (!this.hasDiscount) {
                    this.discountDuration = null;
                    this.$wire.set('discount_start_at', null);
                    this.$wire.set('discount_end_at', null);
                    this.discountedPriceText = '';
                    return;
                }

                const nowDate = this.formatDateTime(new Date());
                this.$wire.set('discount_start_at', nowDate);

                if (this.discountDuration) {
                    this.$wire.set('discount_end_at', this.calculateEndByDuration(this.discountDuration));
                } else {
                    this.$wire.set('discount_end_at', null);
                }
            },
            init() {
                if (
                    {{ $autoCheckNoPriceWhenEmpty ? 'true' : 'false' }} &&
                    this.$wire &&
                    (this.$wire.price === null || this.$wire.price === '')
                ) {
                    this.noPrice = true;
                }
                this.$nextTick(() => this.updateDiscountedPrice());
                this.$watch('hasDiscount', () => this.updateDiscountedPrice());
                this.$watch('noPrice', () => this.updateDiscountedPrice());
            }
        }">
                <div class="flex items-center justify-between gap-4 mb-3">
            <span
                class="flex items-center justify-center w-9 h-9 rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </span>
                    <div class="flex items-center justify-between w-full">
                        <div>
                            <div
                                class="text-sm font-semibold text-slate-700 dark:text-slate-200">@lang('wallet.amount')</div>
                            <div class="text-xs text-slate-500 dark:text-slate-400">
                                @if(!\App\Helpers\Configs::get('multi_currency' ,0))
                                    {{ \App\Helpers\Configs::get('currency') }}
                                @endif
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-4">
                            @if(!\App\Helpers\Configs::get('require_ad_price' , 0) && !\App\Helpers\Configs::get('DigitalFile_module', 0))
                                <label
                                    class="inline-flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
                                    <input type="checkbox"
                                           class="rounded border-slate-300 text-blue-600 focus:ring-blue-500 dark:bg-slate-700 dark:border-slate-500 dark:checked:bg-blue-500 dark:checked:border-blue-500"
                                           x-model="noPrice"
                                           @change="
                                        if (noPrice) {
                                            if ($wire) { $wire.set('price', null); }
                                            const priceInput = document.getElementById('price');
                                            if (priceInput) { priceInput.value = ''; }
                                            const priceLabel = document.getElementById('price_label');
                                            if (priceLabel) { priceLabel.style.display = 'none'; }

                                            if (hasDiscount) {
                                                hasDiscount = false;
                                                syncDiscountDates();
                                            }
                                            if ($wire) {
                                                $wire.set('discount', null);
                                            }
                                            updateDiscountedPrice();
                                        }
                                   ">
                                    <span>@text('ads.agreed_price')</span>
                                </label>
                            @endif

                            @if(\App\Helpers\Configs::get('allow_discount_on_ad', 0))
                                <label
                                    class="inline-flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
                                    <input type="checkbox"
                                           class="rounded border-slate-300 text-blue-600 focus:ring-blue-500 dark:bg-slate-700 dark:border-slate-500 dark:checked:bg-blue-500 dark:checked:border-blue-500"
                                           x-model="hasDiscount"
                                           @change="
                                        if (hasDiscount && noPrice) {
                                            noPrice = false;
                                        }
                                        syncDiscountDates();
                                        if (!hasDiscount && $wire) {
                                            $wire.set('discount', null);
                                        }
                                        updateDiscountedPrice();
                                   ">
                                    <span>@lang('wallet.discount')</span>
                                </label>
                            @endif
                        </div>
                    </div>
                </div>

                <div
                    class="w-full form-control @if($errors->has('price')) text-rose-500 font-medium @endif">
                    <div x-show="!noPrice" x-cloak>
                        <input wire:model="price" id="price" name="price" value="{{ old('price', $price ?? '') }}"
                               x-model="price"
                               max="500000000000"
                               type="tel"
                               x-on:input.debounce.100ms="updateDiscountedPrice()"
                               @if(\App\Helpers\Configs::get('currency') == __("forms.toman_currency") && app()->getLocale() == 'fa')
                                   oninput="priceChanged()"
                               placeholder="@lang('forms.enter_price')"
                               @endif
                               class="w-full h-12 text-sm duration-75 rounded-lg bg-white dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"
                               autocomplete="off"/>
                        <div class="mt-2 text-sm text-left text-neutral-500 dark:text-neutral-300"
                             id="price_label"></div>
                    </div>
                </div>

                @if(\App\Helpers\Configs::get('allow_discount_on_ad', 0))
                    <div x-show="hasDiscount" x-cloak class="mt-4 space-y-4">
                        <input type="hidden" wire:model="discount_start_at">
                        <div class="flex flex-col md:flex-row items-center gap-4">
                            <div
                                class="w-full form-control @if($errors->has('discount_end_at')) text-rose-500 font-medium @endif">
                                <label class="label">
                        <span class="dark:text-white label-text">
                            مدت تخفیف
                        </span>
                                </label>
                                <select x-model="discountDuration"
                                        @change="syncDiscountDates()"
                                        class="w-full h-12 text-sm rounded-lg bg-white dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 placeholder:text-xs border-slate-200 placeholder:text-neutral-500">
                                    <option value="">@lang('ui.select')</option>
                                    <option value="1_day">1 روز</option>
                                    <option value="2_days">2 روز</option>
                                    <option value="3_days">3 روز</option>
                                    <option value="1_week">یک هفته</option>
                                    <option value="2_weeks">دو هفته</option>
                                    <option value="1_month">یک ماه</option>
                                </select>
                                @if($errors->has('discount_end_at'))
                                    <p class="flex items-center gap-1 mt-2 text-sm text-rose-500">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                  d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                                  clip-rule="evenodd"></path>
                                        </svg>
                                        {{ $errors->first('discount_end_at') }}
                                    </p>
                                @endif
                            </div>

                            <div
                                class="w-full form-control @if($errors->has('discount')) text-rose-500 font-medium @endif">
                                <label class="label">
                        <span class="dark:text-white label-text">
                            @lang('wallet.discount_percentage')
                        </span>
                                </label>
                                <input wire:model="discount"
                                       id="discount"
                                       name="discount"
                                       type="number"
                                       min="0"
                                       max="100"
                                       step="1"
                                       x-on:input.debounce.100ms="updateDiscountedPrice()"
                                       oninput="this.value = this.value.replace(/[^0-9]/g, ''); if (this.value !== '') { this.value = Math.min(100, Math.max(0, parseInt(this.value, 10))); }"
                                       inputmode="numeric"
                                       placeholder="0 - 100"
                                       class="w-full h-12 text-sm duration-75 rounded-lg bg-white dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"
                                       autocomplete="off"/>
                                <div x-show="discountedPriceText !== ''" x-cloak
                                     class="mt-2 text-sm text-rose-600 dark:text-rose-400">
                                    قیمت با تخفیف : <span class="font-semibold" x-text="discountedPriceText"></span>
                                </div>
                                @if($errors->has('discount'))
                                    <p class="flex items-center gap-1 mt-2 text-sm text-rose-500">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                  d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                                  clip-rule="evenodd"></path>
                                        </svg>
                                        {{ $errors->first('discount') }}
                                    </p>
                                @endif
                            </div>

                            <div
                                class="w-full form-control @if($errors->has('discount_inventory')) text-rose-500 font-medium @endif">
                                <label class="label">
                        <span class="dark:text-white label-text">
                            تعداد کالای تخفیف‌دار
                        </span>
                                </label>
                                <input wire:model="discount_inventory"
                                       id="discount_inventory"
                                       name="discount_inventory"
                                       type="number"
                                       min="0"
                                       step="1"
                                       inputmode="numeric"
                                       oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                                       placeholder="مثلا 5"
                                       class="w-full h-12 text-sm duration-75 rounded-lg bg-white dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"
                                       autocomplete="off"/>
                                @if($errors->has('discount_inventory'))
                                    <p class="flex items-center gap-1 mt-2 text-sm text-rose-500">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                  d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                                  clip-rule="evenodd"></path>
                                        </svg>
                                        {{ $errors->first('discount_inventory') }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                @if(\App\Helpers\Configs::get('multi_currency' ,0))
                    <div
                        class="w-full mt-4 form-control @if($errors->has('currency')) text-rose-500 font-medium @endif">
                        <label class="label">
                    <span class="dark:text-white label-text">
                        @lang('forms.currency_label')
                    </span>
                        </label>
                        <select wire:model="currency" id="currency" name="currency"
                                class="w-full h-12 text-sm rounded-lg bg-white dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 placeholder:text-xs border-slate-200 placeholder:text-neutral-500">
                            @if(file_exists(base_path('resources/views/custom/currencies_form.blade.php')))
                                <option disabled>@lang('ui.select')</option>
                                @include('custom.currencies_form')
                            @else
                                <option disabled>@lang('ui.select')</option>
                                <option value="IRT">@lang('forms.toman_currency')</option>
                                <option value="EUR">@lang('forms.euro_currency')</option>
                                <option value="USD">@lang('forms.dollar_currency')</option>
                                <option value="GBP">@lang('forms.pound_currency')</option>
                                <option value="AED">@lang('forms.aed_currency')</option>
                            @endif
                        </select>
                        @if($errors->has('currency'))
                            <p class="flex items-center gap-1 mt-2 text-sm text-rose-500">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                          clip-rule="evenodd"></path>
                                </svg>
                                {{ $errors->first('currency') }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>
        @endif

        @if($showInventorySection)
            <div
                class="@if(! $hasBothSections) md:col-span-2 @endif flex flex-col self-stretch w-full min-w-0 h-full rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-800/60 p-4 shadow-sm">
                <div class="flex items-center justify-between gap-4 mb-3">
            <span
                class="flex items-center justify-center w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M20 13V7a2 2 0 00-2-2h-3V3.5A1.5 1.5 0 0013.5 2h-3A1.5 1.5 0 009 3.5V5H6a2 2 0 00-2 2v10a2 2 0 002 2h6m5-5l2 2 4-4"/>
                </svg>
            </span>
                    <div>
                        <div class="text-sm font-semibold text-slate-700 dark:text-slate-200">موجودی انبار</div>
                        <div class="text-xs text-slate-500 dark:text-slate-400">برای ناموجود شدن، مقدار را روی 0
                            بگذارید
                        </div>
                    </div>
                </div>

                <div
                    class="w-full mt-auto form-control @if($errors->has('inventory')) text-rose-500 font-medium @endif">
                    <label class="label">
                        <span class="dark:text-white label-text">تعداد موجودی</span>
                    </label>
                    <input wire:model="inventory"
                           id="inventory"
                           name="inventory"
                           type="number"
                           min="0"
                           step="1"
                           inputmode="numeric"
                           oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                           placeholder="مثلا 12"
                           class="w-full h-12 text-sm duration-75 rounded-lg bg-white dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-emerald-500 focus:dark:ring-emerald-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"
                           autocomplete="off"/>
                    @if($errors->has('inventory'))
                        <p class="flex items-center gap-1 mt-2 text-sm text-rose-500">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                      clip-rule="evenodd"></path>
                            </svg>
                            {{ $errors->first('inventory') }}
                        </p>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endif
