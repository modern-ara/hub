<div>
    <div
        class="container mx-auto max-w-4xl rounded-2xl border border-slate-200/70 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-6">
        <!-- Header Card -->
        <div
            class="mb-6 rounded-2xl border border-slate-100 bg-slate-50/70 px-4 py-5 text-center dark:border-slate-800 dark:bg-slate-950/30">
            <div>
                <div class="mb-3 flex items-center justify-center">
                    <div
                        class="flex size-14 items-center justify-center rounded-2xl bg-sky-50 shadow-sm ring-1 ring-sky-100 dark:bg-sky-950/30 dark:ring-sky-900/60">
                        <svg class="size-7 text-blue-600 dark:text-blue-400" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor"
                             stroke-width="2">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                        </svg>
                    </div>
                </div>
                <h1 class="mb-1 text-balance text-xl font-bold text-slate-900 dark:text-white sm:text-2xl">
                    @lang('securePayment.secure_payment_for_ad')
                </h1>
                <p class="text-pretty text-sm text-slate-600 dark:text-slate-400">
                    <span class="font-semibold text-blue-600 dark:text-blue-400">"{{ $ad->title }}"</span>
                </p>
            </div>
        </div>

        <!-- Rules Section -->
        @if(str_word_count(\App\Helpers\Configs::get('securePaymentRules')) > 5)
            <div
                class="mb-6 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm leading-relaxed text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 [&_strong]:font-semibold">
                {!! \App\Helpers\Configs::get('securePaymentRules') !!}
            </div>
        @else
            <div
                class="mb-6 rounded-xl border border-amber-200 bg-amber-50 p-4 dark:border-amber-800/50 dark:bg-amber-900/20">
                <div class="flex items-start gap-3">
                    <div
                        class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-amber-500 text-white dark:bg-amber-600">
                        <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="mb-2 font-semibold text-amber-900 dark:text-amber-200">@lang('securePayment.physical_goods_rules')</h3>
                        <ul class="space-y-2 text-sm text-amber-800 dark:text-amber-300">
                            <li class="flex items-start gap-2">
                                <span class="text-amber-500 mt-1">•</span>
                                <span>@lang('securePayment.unboxing_video_required')</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-amber-500 mt-1">•</span>
                                <span>@lang('securePayment.product_must_match_description')</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-amber-500 mt-1">•</span>
                                <span>@lang('securePayment.payment_held_until_confirmation')</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-amber-500 mt-1">•</span>
                                <span>@lang('securePayment.dispute_resolution_evidence')</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        @php
            $paymentData ??= null;
            $quantity = (int) ($paymentData['quantity'] ?? max(1, (int) ($this->quantity ?? 1)));
            $unitAmount = (float) ($paymentData['unit_amount'] ?? 0);
            $amount = (float) ($paymentData['base_amount'] ?? ($unitAmount * $quantity));
            $buyerCommission = (float) ($paymentData['buyer_commission_amount'] ?? 0);
            $sellerCommission = (float) ($paymentData['seller_commission_amount'] ?? 0);
            $tax = (float) ($paymentData['tax_amount'] ?? 0);
            $totalPaidAmount = (float) ($paymentData['total_paid_amount'] ?? ($amount + $tax + $buyerCommission));
            $buyerCommissionPercent = \App\Helpers\Configs::get('secure_payment_buyer_commission', 0);
        @endphp

            <!-- Payment Summary Card -->
        <div
            class="mb-6 overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-900">
            <div class="border-b border-slate-200 bg-slate-50 px-4 py-3 dark:border-slate-700 dark:bg-slate-800">
                <h2 class="flex items-center gap-2 font-semibold text-slate-900 dark:text-white">
                    <svg class="size-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    @lang('securePayment.payment_summary')
                </h2>
            </div>

            <div class="p-4">

                @php
                    $securePaymentMode = \App\Helpers\Configs::get('secure_payment_payment_mode', 'site_gateway');
                    $securePaymentModeLabel = $securePaymentMode === 'toman_collaboration'
                        ? 'پرداخت با همکاری سایت تومن'
                        : 'پرداخت توسط درگاه سایت';
                @endphp
                <div
                    class="mb-4 inline-flex items-center rounded-lg bg-slate-100 px-3 py-2 text-sm font-medium text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                    {{ $securePaymentModeLabel }}
                </div>

                @if($this->canSelectQuantity())
                    <div class="mb-4">
                        <label for="quantity" class="mb-2 block text-sm font-semibold text-slate-900 dark:text-white">
                            تعداد
                        </label>
                        <div class="w-full md:w-64">
                            <div
                                class="flex items-center rounded-xl border border-slate-200 bg-slate-50 p-1 dark:border-slate-700 dark:bg-slate-800">
                                <button
                                    type="button"
                                    wire:click="decrementQuantity"
                                    @disabled((int) ($this->quantity ?? 1) <= 1)
                                    aria-label="کاهش تعداد"
                                    class="size-11 shrink-0 rounded-lg bg-white text-xl font-bold text-slate-700 transition-colors hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-40 dark:bg-slate-700 dark:text-slate-200 dark:hover:bg-slate-600"
                                >
                                    -
                                </button>
                                <input
                                    id="quantity"
                                    type="number"
                                    min="1"
                                    max="{{ $this->getMaxPurchasableQuantity() }}"
                                    wire:model.live="quantity"
                                    class="h-11 w-full border-0 bg-transparent text-center text-base font-bold text-slate-900 focus:ring-0 dark:text-white"
                                >
                                <button
                                    type="button"
                                    wire:click="incrementQuantity"
                                    @disabled((int) ($this->quantity ?? 1) >= $this->getMaxPurchasableQuantity())
                                    aria-label="افزایش تعداد"
                                    class="size-11 shrink-0 rounded-lg bg-blue-600 text-xl font-bold text-white transition-colors hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-40 dark:bg-blue-600 dark:hover:bg-blue-500"
                                >
                                    +
                                </button>
                            </div>
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                حداکثر قابل خرید: {{ number_format($this->getMaxPurchasableQuantity()) }}
                            </p>
                        </div>
                        @error('quantity')
                        <p class="mt-2 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                <div class="overflow-hidden rounded-xl border border-slate-200 dark:border-slate-700">
                    <!-- Amount -->
                    <div
                        class="flex items-center justify-between gap-4 border-b border-slate-100 px-4 py-3 dark:border-slate-800">
                        <span class="font-semibold text-slate-900 dark:text-white">@lang('ui.amount')</span>
                        <span
                            class="font-semibold text-slate-900 tabular-nums dark:text-white">{{ number_format($amount) . ' ' . \App\Helpers\Configs::getCurrency() }}</span>
                    </div>

                    @if($buyerCommission)
                        <!-- Buyer Commission -->
                        <div
                            class="flex items-center justify-between gap-4 border-b border-slate-100 px-4 py-3 dark:border-slate-800">
                    <span class="font-semibold text-slate-900 dark:text-white">
                        @lang('ui.your_commission_buyer')
                        <span class="text-xs text-gray-500">({{ $buyerCommissionPercent }}%)</span>
                    </span>
                            <span
                                class="font-semibold text-slate-900 tabular-nums dark:text-white">{{ number_format($buyerCommission) . ' ' . \App\Helpers\Configs::getCurrency() }}</span>
                        </div>
                    @endif

                    <!-- Tax -->
                    <div
                        class="flex items-center justify-between gap-4 border-b border-slate-100 px-4 py-3 dark:border-slate-800">
                <span class="font-semibold text-slate-900 dark:text-white">
                    @lang('ui.vat_tax')
                    <span
                        class="text-xs text-gray-500">({{ \App\Helpers\Configs::get('secure_payment_tax',0) }}%)</span>
                </span>
                        <span
                            class="font-semibold text-slate-900 tabular-nums dark:text-white">{{ number_format($tax) . ' ' . \App\Helpers\Configs::getCurrency() }}</span>
                    </div>

                    <!-- Total -->
                    <div
                        class="flex items-center justify-between gap-4 bg-slate-50 px-4 py-4 dark:bg-slate-800">
                        <span class="text-lg font-bold text-gray-900 dark:text-white">@lang('ui.total')</span>
                        <span
                            class="text-xl font-bold text-slate-900 tabular-nums dark:text-white">{{ number_format($totalPaidAmount) . ' ' . \App\Helpers\Configs::getCurrency() }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Section -->
        <div
            class="mb-6 overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-900">
            <div class="border-b border-slate-200 bg-slate-50 px-4 py-3 dark:border-slate-700 dark:bg-slate-800">
                <h2 class="flex items-center gap-2 font-semibold text-slate-900 dark:text-white">
                    <svg class="size-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    @lang('securePayment.additional_information')
                </h2>
            </div>

            <div class="p-4">

                <!-- Optional buyer description (only if enabled before payment) -->
                @if(\App\Helpers\Configs::get('secure_payment_buyer_description_enabled', 'before_payment') == 'before_payment')
                    <div class="mb-6">
                        <label for="buyer_description"
                               class="mb-2 block text-sm font-semibold text-slate-900 dark:text-white">
                            @lang('securePayment.buyer_description')
                            <span class="text-gray-500 text-xs font-normal">(@lang('ui.optional'))</span>
                        </label>
                        <textarea
                            wire:model="buyer_description"
                            id="buyer_description"
                            rows="4"
                            class="w-full resize-none rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 transition-colors focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:focus:border-blue-400"
                            placeholder="@lang('securePayment.buyer_description_placeholder')"></textarea>
                        @error('buyer_description')
                        <p class="mt-2 text-sm text-rose-600 dark:text-rose-400 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                      clip-rule="evenodd"/>
                            </svg>
                            {{ $message }}
                        </p>
                        @enderror
                    </div>
                @endif

                @if(\App\Helpers\Configs::get('allow_attachment_to_secure_payments_on_start' , 0))
                    <!-- Optional attachment files -->
                    <div>
                        <label for="buyer_attachments"
                               class="mb-2 block text-sm font-semibold text-slate-900 dark:text-white">
                            @lang('securePayment.buyer_attachment')
                            <span class="text-gray-500 text-xs font-normal">(@lang('ui.optional'))</span>
                        </label>
                        <div class="relative">
                            <div class="flex items-center justify-center w-full">
                                <label for="buyer_attachments"
                                       class="flex h-32 w-full cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 transition-colors hover:bg-slate-100 dark:border-slate-600 dark:bg-slate-800 dark:hover:bg-slate-700 @if(count($buyer_attachments ?? []) >= 10) cursor-not-allowed opacity-50 @endif">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <svg class="w-10 h-10 mb-3 text-gray-400" fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                        </svg>
                                        <p class="mb-2 text-sm text-gray-500 dark:text-gray-400">
                                    <span
                                        class="font-semibold">@lang('securePayment.click_here')</span> @lang('securePayment.drag_files_here')
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                            @if(count($buyer_attachments ?? []) > 0)
                                                @lang('securePayment.files_selected', ['count' => count($buyer_attachments)])
                                            @else
                                                @lang('securePayment.max_files')
                                            @endif
                                        </p>
                                    </div>
                                    <input
                                        type="file"
                                        wire:model="buyer_attachments"
                                        id="buyer_attachments"
                                        multiple
                                        @if(count($buyer_attachments ?? []) >= 10) disabled @endif
                                        accept="image/*,.psd,.pdf,.txt,.zip,.mp4,.avi,.mov,.wmv,.flv,.webm"
                                        class="hidden">
                                </label>
                            </div>

                            <!-- Loading Indicator -->
                            <div wire:loading wire:target="buyer_attachments"
                                 class="absolute inset-0 z-10 flex items-center justify-center rounded-xl bg-white/90 dark:bg-slate-900/90">
                                <div class="flex flex-col items-center gap-3">
                                    <svg class="animate-spin h-8 w-8 text-blue-600 dark:text-blue-400"
                                         xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                                stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span
                                        class="text-sm font-medium text-gray-700 dark:text-gray-300">@lang('securePayment.uploading')</span>
                                </div>
                            </div>
                        </div>

                        @error('buyer_attachments')
                        <p class="mt-2 text-sm text-rose-600 dark:text-rose-400 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                      clip-rule="evenodd"/>
                            </svg>
                            {{ $message }}
                        </p>
                        @enderror
                        @error('buyer_attachments.*')
                        <p class="mt-2 text-sm text-rose-600 dark:text-rose-400 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                      clip-rule="evenodd"/>
                            </svg>
                            {{ $message }}
                        </p>
                        @enderror

                        <!-- Display selected files -->
                        @if(!empty($buyer_attachments))
                            <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3" wire:loading.remove
                                 wire:target="buyer_attachments">
                                @foreach($buyer_attachments as $index => $file)
                                    <div
                                        class="group relative flex flex-col gap-2 p-3 bg-gray-50 dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 hover:border-slate-400 dark:hover:border-slate-500 transition-colors">
                                        <!-- Preview for images -->
                                        @if(isset($attachment_previews[$index]))
                                            <div
                                                class="w-full aspect-square rounded-lg overflow-hidden border border-gray-300 dark:border-gray-600">
                                                <img src="{{ $attachment_previews[$index] }}" alt="Preview"
                                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                            </div>
                                        @else
                                            <div
                                                class="w-full aspect-square bg-gray-200 dark:bg-gray-700 rounded-lg flex items-center justify-center">
                                                <svg class="w-12 h-12 text-gray-400 dark:text-gray-500" fill="none"
                                                     stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                            </div>
                                        @endif

                                        <!-- File information -->
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs font-medium text-gray-900 dark:text-gray-100 truncate"
                                               title="{{ $file->getClientOriginalName() }}">
                                                {{ $file->getClientOriginalName() }}
                                            </p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                {{ number_format($file->getSize() / 1024 / 1024, 2) }} MB
                                                <span class="mx-1">•</span>
                                                {{ strtoupper($file->getClientOriginalExtension()) }}
                                            </p>
                                        </div>

                                        <!-- Remove button -->
                                        <button
                                            type="button"
                                            wire:click="removeAttachment({{ $index }})"
                                            wire:loading.attr="disabled"
                                            wire:target="removeAttachment"
                                            aria-label="حذف فایل {{ $file->getClientOriginalName() }}"
                                            class="absolute top-2 right-2 p-1.5 text-white bg-rose-500 hover:bg-rose-600 rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                                            <svg wire:loading.remove wire:target="removeAttachment({{ $index }})"
                                                 class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                            <svg wire:loading wire:target="removeAttachment({{ $index }})"
                                                 class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                                        stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor"
                                                      d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                        </button>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Loading state for files being uploaded -->
                            <div wire:loading wire:target="buyer_attachments"
                                 class="mt-4 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-xl border border-blue-200 dark:border-blue-800">
                                <div class="flex items-center gap-3">
                                    <svg class="animate-spin h-5 w-5 text-blue-600 dark:text-blue-400"
                                         xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                                stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span
                                        class="text-sm text-blue-700 dark:text-blue-300 font-medium">@lang('securePayment.uploading_files')</span>
                                </div>
                            </div>
                        @endif

                        <p class="mt-3 text-xs text-gray-500 dark:text-gray-400 text-center">
                            @lang('securePayment.attachment_hint')
                        </p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Agreement & Submit -->
        <div
            class="overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-900">
            <div class="p-4">
                @if($allowWalletPayment && ($hasWalletBalance || $canPay))
                    <div
                        class="mb-6 rounded-xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-700 dark:bg-slate-800">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                                    پرداخت از کیف پول
                                </p>
                                <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">
                                    موجودی
                                    فعلی: {{ number_format($fullBalance) }} {{ \App\Helpers\Configs::getCurrency() }}
                                </p>
                            </div>
                            <span
                                class="rounded-full px-3 py-1 text-xs font-semibold @if($canPay) bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300 @else bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300 @endif">
                            @if($canPay)
                                    موجودی کافی
                                @else
                                    موجودی ناکافی
                                @endif
                        </span>
                        </div>
                    </div>
                @endif

                <!-- Agreement Checkbox -->
                <label
                    class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-slate-50/80 p-4 text-sm leading-6 text-slate-700 transition-colors hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800/50 dark:text-slate-200 dark:hover:bg-slate-800">
                    <input type="checkbox" id="agreement" onchange="toggleButton()" class="sr-only peer">
                    <div
                        class="mt-0.5 flex size-5 shrink-0 items-center justify-center rounded-md border-2 border-slate-300 bg-white transition-colors peer-checked:border-blue-600 peer-checked:bg-blue-600 dark:border-slate-600 dark:bg-slate-700 dark:peer-checked:border-blue-500 dark:peer-checked:bg-blue-500">
                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity"
                             fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <span class="text-pretty">
                @lang('securePayment.terms_agreement')
            </span>
                </label>

                <div class="mt-6 grid gap-3">
                    @if($canPay)
                        <button
                            disabled
                            wire:click="use_wallet_balance"
                            aria-label="پرداخت از کیف پول"
                            class="payment-action flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3.5 font-semibold text-white shadow-sm transition-colors hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-slate-400 dark:bg-blue-600 dark:hover:bg-blue-500 dark:disabled:bg-slate-700">
                            <span>@lang('ads.pay_from_wallet_button')</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 7a2 2 0 012-2h11a2 2 0 012 2v1h1a2 2 0 012 2v4a2 2 0 01-2 2h-1v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M18 10h3v4h-3a2 2 0 110-4z"/>
                            </svg>
                        </button>
                    @endif

                    @if($canUseOnlinePayment)
                        <button
                            disabled
                            wire:click="directCharge"
                            aria-label="پرداخت از درگاه بانکی"
                            class="payment-action flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3.5 font-semibold text-white shadow-sm transition-colors hover:bg-blue-700 disabled:cursor-not-allowed disabled:bg-slate-400 dark:bg-blue-600 dark:hover:bg-blue-500 dark:disabled:bg-slate-700">
                            <span>@lang('ads.pay_from_bank_gateway_button')</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 4v16m8-8H4"/>
                            </svg>
                        </button>
                    @endif
                </div>

                @if($hasWalletBalance && ! $canPay && $canUseOnlinePayment)
                    <p class="mt-3 text-xs text-amber-600 dark:text-amber-400">
                        موجودی کیف پول برای این پرداخت کافی نیست. از درگاه بانکی استفاده کنید.
                    </p>
                @endif

                @if(! $canPay && ! $canUseOnlinePayment)
                    <div
                        class="mt-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-700 dark:border-amber-800 dark:bg-amber-900/20 dark:text-amber-300">
                        در حال حاضر روش پرداخت فعالی برای این پرداخت امن در دسترس نیست.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        function toggleButton() {
            const checkbox = document.getElementById('agreement');
            const buttons = document.querySelectorAll('.payment-action');

            buttons.forEach((btn) => {
                btn.disabled = !checkbox.checked;
            });
        }
    </script>

</div>
