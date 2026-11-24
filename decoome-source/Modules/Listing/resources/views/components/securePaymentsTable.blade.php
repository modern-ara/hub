<div
    class="relative flex flex-col bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/50 dark:border-slate-700/50 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden group">
    <!-- Status Accent Bar -->
    <div
        class="absolute top-0 left-0 right-0 h-1 @if($payment->status == 'in_progress')bg-blue-500 @elseif($payment->status == 'pending')bg-amber-500 @elseif($payment->status == 'disputed')bg-purple-500 @elseif(in_array($payment->status, ['shipped', 'received', 'completed', 'paid']))bg-green-500 @elseif($payment->status == 'refunded')bg-rose-500 @endif"></div>

    <div class="p-5">
        @if($payment->ad)
            <a href="{{ route('ad.view' , ['ad' => $payment->ad]) }}" wire:navigate class="block">
                @endif

                <!-- Header Section -->
                <div
                    class="flex items-start justify-between gap-4 mb-5 pb-4 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-2">
                            <div @class([
                        'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest',
                        'bg-blue-500/10 dark:bg-blue-500/20 text-blue-700 dark:text-blue-300' => $payment->status == 'in_progress',
                        'bg-amber-500/10 dark:bg-amber-500/20 text-amber-700 dark:text-amber-300' => $payment->status == 'pending',
                        'bg-purple-500/10 dark:bg-purple-500/20 text-purple-700 dark:text-purple-300' => $payment->status == 'disputed',
                        'bg-green-500/10 dark:bg-green-500/20 text-green-700 dark:text-green-300' => in_array($payment->status, ['shipped', 'received', 'completed', 'paid']),
                        'bg-rose-500/10 dark:bg-rose-500/20 text-rose-700 dark:text-rose-300' => $payment->status == 'refunded',
                    ])>
                                @if($payment->status == 'in_progress')
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                    @lang('ui.in_progress')
                                @elseif($payment->status == 'pending')
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    @lang('ui.pending_accept')
                                @elseif($payment->status == 'disputed')
                                    <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                                    @lang('ui.status_conflict_under_investigation')
                                @elseif($payment->status == 'shipped' || $payment->status == 'received' || $payment->status == 'completed' || $payment->status == 'paid')
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                    @lang('ui.received/shipped')
                                @elseif($payment->status == 'refunded')
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    @lang('wallet.refunded')
                                @endif
                            </div>
                        </div>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-slate-100 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors leading-tight">
                            {{ str($payment->ad->title ?? $AdInfo->ad_title)->words(5) }}
                        </h2>
                    </div>
                    <div
                        class="flex-shrink-0 w-8 h-8 rounded-xl bg-slate-50 dark:bg-slate-800 flex items-center justify-center group-hover:bg-blue-50 dark:group-hover:bg-blue-900/20 transition-all group-hover:scale-105">
                        <svg
                            class="size-4 text-slate-400 dark:text-slate-500 group-hover:text-blue-500 transition-colors"
                            viewBox="0 0 24 24" fill="none">
                            <path
                                d="M16.1795 3.26875C15.7889 2.87823 15.1558 2.87823 14.7652 3.26875L8.12078 9.91322C6.94952 11.0845 6.94916 12.9833 8.11996 14.155L14.6903 20.7304C15.0808 21.121 15.714 21.121 16.1045 20.7304C16.495 20.3399 16.495 19.7067 16.1045 19.3162L9.53246 12.7442C9.14194 12.3536 9.14194 11.7205 9.53246 11.33L16.1795 4.68297C16.57 4.29244 16.57 3.65928 16.1795 3.26875Z"
                                fill="CurrentColor"></path>
                        </svg>
                    </div>
                </div>

                @if($payment->tracking_code)
                    <div
                        class="mb-4 flex items-center justify-between gap-3 px-4 py-2.5 rounded-xl bg-orange-50/50 dark:bg-orange-900/10 border-l-4 border-orange-400 dark:border-orange-500">
                        <span
                            class="text-xs font-semibold text-orange-700 dark:text-orange-300">@lang('securePayment.shipping_info')</span>
                        <code
                            class="px-3 py-1 text-xs font-bold text-orange-900 dark:text-orange-100 bg-orange-100 dark:bg-orange-900/30 rounded-md font-mono">
                            {{ $payment->tracking_code }}
                        </code>
                    </div>
                @endif

                <!-- Notice Banner -->
                <div @class([
            'mb-5 px-4 py-3 rounded-xl text-xs leading-relaxed',
            'bg-amber-50/50 dark:bg-amber-900/10 text-amber-800 dark:text-amber-200 border-l-4 border-amber-400 dark:border-amber-500' => in_array($payment->status, ['pending', 'in_progress']),
            'bg-green-50/50 dark:bg-green-900/10 text-green-800 dark:text-green-200 border-l-4 border-green-400 dark:border-green-500' => in_array($payment->status, ['completed', 'paid', 'received', 'shipped']),
            'bg-rose-50/50 dark:bg-rose-900/10 text-rose-800 dark:text-rose-200 border-l-4 border-red-400 dark:border-red-500' => $payment->status == 'refunded',
            'hidden' => $role == 'admin'
        ])>
                    @if($payment->status == 'pending')
                        @if($role == 'seller')
                            @lang('securePayment.notice_order_confirmation_deadline_to_seller', ['days' => \App\Helpers\Configs::get('secure_payment_service_or_goods_due', 7)])
                        @elseif($role == 'buyer')
                            @lang('securePayment.notice_order_confirmation_deadline_to_buyer')
                        @endif
                    @elseif($payment->status == 'in_progress')
                        @if($role == 'seller')
                            @lang('securePayment.notice_order_confirmed_action_required', ['days' => \App\Helpers\Configs::get('secure_payment_service_or_goods_due', 7)])
                        @elseif($role == 'buyer')
                            @lang('securePayment.notice_order_confirmed_to_buyer', ['days' => \App\Helpers\Configs::get('secure_payment_service_or_goods_due', 7)])
                        @endif
                    @elseif($payment->status == 'completed' || $payment->status == 'paid')
                        @if($role == 'seller')
                            @lang('securePayment.notice_secure_transaction_completed_to_seller')
                        @elseif($role == 'buyer')
                            @lang('securePayment.notice_secure_transaction_completed_to_customer')
                        @endif
                    @elseif($payment->status == 'refunded')
                        @if($role == 'seller')
                            @lang('securePayment.notice_secure_transaction_refunded_to_seller')
                        @elseif($role == 'buyer')
                            @lang('securePayment.notice_secure_transaction_refunded_to_customer')
                        @endif
                    @elseif($payment->status == 'shipped' || $payment->status == 'received')
                        @if($role == 'seller')
                            @lang('securePayment.notice_secure_transaction_shipped_to_seller')
                        @elseif($role == 'buyer')
                            @lang('securePayment.notice_secure_transaction_received_to_customer')
                        @endif
                    @endif
                </div>

                <!-- Beautiful Data Grid -->
                <div class="mb-5 grid grid-cols-1 gap-3">
                    <!-- Seller Card -->
                    <div
                        class="group relative px-4 py-3 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700/50 hover:border-slate-300 dark:hover:border-slate-600 transition-all duration-200 hover:shadow-sm">
                        <div class="flex items-center gap-2 mb-1.5">
                            <div
                                class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center flex-shrink-0">
                                <svg class="size-4 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24"
                                     stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <span
                                class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide">@lang('ui.seller')</span>
                        </div>
                        <div
                            class="text-sm font-bold text-slate-900 dark:text-slate-100 truncate pl-10">{{ $payment->seller->name ?? 'DELETED USER' }}</div>
                    </div>

                    <!-- Buyer Card -->
                    <div
                        class="group relative px-4 py-3 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700/50 hover:border-slate-300 dark:hover:border-slate-600 transition-all duration-200 hover:shadow-sm">
                        <div class="flex items-center gap-2 mb-1.5">
                            <div
                                class="w-8 h-8 rounded-lg bg-green-100 dark:bg-green-900/30 flex items-center justify-center flex-shrink-0">
                                <svg class="size-4 text-green-600 dark:text-green-400" fill="none" viewBox="0 0 24 24"
                                     stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <span
                                class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide">@lang('ui.buyer')</span>
                        </div>
                        <div
                            class="text-sm font-bold text-slate-900 dark:text-slate-100 truncate pl-10">{{ $payment->buyer->name ?? 'DELETED USER' }}</div>
                    </div>

                    <!-- Description Card -->
                    <div
                        class="group relative px-4 py-3 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700/50 hover:border-slate-300 dark:hover:border-slate-600 transition-all duration-200 hover:shadow-sm lg:col-span-2">
                        <div class="flex items-center gap-2 mb-1.5">
                            <div
                                class="w-8 h-8 rounded-lg bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center flex-shrink-0">
                                <svg class="size-4 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24"
                                     stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <span
                                class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide">@lang('ui.description')</span>
                        </div>
                        <div
                            class="text-xs text-slate-700 dark:text-slate-300 leading-relaxed line-clamp-2 pl-10">{{ $payment->ad->title ?? $AdInfo->ad_title }}</div>
                    </div>

                    <!-- Amount Card -->
                    <div
                        class="group relative px-4 py-3 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700/50 hover:border-slate-300 dark:hover:border-slate-600 transition-all duration-200 hover:shadow-sm">
                        <div class="flex items-center gap-2 mb-1.5">
                            <div
                                class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center flex-shrink-0">
                                <svg class="size-4 text-emerald-600 dark:text-emerald-400" fill="none"
                                     viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <span
                                class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide">@lang('wallet.amount')</span>
                        </div>
                        <div class="text-base font-bold text-slate-900 dark:text-slate-100 pl-10">
                            {{ number_format($payment->amount) }}
                            <span
                                class="text-xs font-normal text-slate-500 ml-1">{{ \App\Helpers\Configs::getCurrency() }}</span>
                        </div>
                    </div>

                    <!-- Created At Card -->
                    <div
                        class="group relative px-4 py-3 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700/50 hover:border-slate-300 dark:hover:border-slate-600 transition-all duration-200 hover:shadow-sm">
                        <div class="flex items-center gap-2 mb-1.5">
                            <div
                                class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center flex-shrink-0">
                                <svg class="size-4 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24"
                                     stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <span
                                class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide">@lang('ui.created_at')</span>
                        </div>
                        <div class="text-xs font-semibold text-slate-700 dark:text-slate-300 pl-10">
                            {{ app()->getLocale() === 'fa' ? Verta($payment->created_at)->format('Y/m/d') : \Carbon\Carbon::parse($payment->created_at)->format('Y/m/d') }}
                        </div>
                    </div>

                    <!-- Service Deadline Card -->
                    <div
                        class="group relative px-4 py-3 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700/50 hover:border-slate-300 dark:hover:border-slate-600 transition-all duration-200 hover:shadow-sm">
                        <div class="flex items-center gap-2 mb-1.5">
                            <div
                                class="w-8 h-8 rounded-lg bg-rose-100 dark:bg-rose-900/30 flex items-center justify-center flex-shrink-0">
                                <svg class="size-4 text-rose-600 dark:text-rose-400" fill="none" viewBox="0 0 24 24"
                                     stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <span
                                class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide">@lang('ui.service_deadline')</span>
                        </div>
                        <div class="text-xs font-semibold text-slate-700 dark:text-slate-300 pl-10">
                            @php
                                if ($payment->due_date) {
                                    $deadlineDate = $payment->due_date;
                                } else {
                                    $deadlineDate = \Carbon\Carbon::parse($payment->created_at)->addDays(intval(\App\Helpers\Configs::get('secure_payment_service_or_goods_due', 7)));
                                }
                            @endphp
                            {{ app()->getLocale() === 'fa' ? Verta($deadlineDate)->format('Y/m/d') : $deadlineDate->format('Y/m/d') }}
                        </div>
                    </div>
                </div>

                @if($payment->ad)
            </a>
        @endif

        <!-- Action Buttons -->
        @if($payment->ad)
            <div class="flex flex-wrap items-center gap-2.5 mb-4">
                @if(\App\Helpers\Configs::get('Chat_feature', 1))
                    @if($role == 'seller')
                        <button
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-medium text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 rounded-lg transition-colors hover:bg-blue-50 dark:hover:bg-blue-900/20"
                            wire:click="conversation('{{ $payment->id }}')" wire:navigate>
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                 stroke="CurrentColor">
                                <path
                                    d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 13.5997 2.37562 15.1116 3.04346 16.4525C3.22094 16.8088 3.28001 17.2161 3.17712 17.6006L2.58151 19.8267C2.32295 20.793 3.20701 21.677 4.17335 21.4185L6.39939 20.8229C6.78393 20.72 7.19121 20.7791 7.54753 20.9565C8.88837 21.6244 10.4003 22 12 22Z"
                                    stroke="CurrentColor" stroke-width="1.5"></path>
                                <path d="M8 10.5H16" stroke="CurrentColor" stroke-width="1.5"
                                      stroke-linecap="round"></path>
                                <path d="M8 14H13.5" stroke="CurrentColor" stroke-width="1.5"
                                      stroke-linecap="round"></path>
                            </svg>
                            @lang('messages.online_chat')
                        </button>
                    @else
                        <a class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-medium text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 rounded-lg transition-colors hover:bg-blue-50 dark:hover:bg-blue-900/20"
                           href="{{ route('ad_conversation', ['ad' => $payment->ad]) }}" wire:navigate>
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                 stroke="CurrentColor">
                                <path
                                    d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 13.5997 2.37562 15.1116 3.04346 16.4525C3.22094 16.8088 3.28001 17.2161 3.17712 17.6006L2.58151 19.8267C2.32295 20.793 3.20701 21.677 4.17335 21.4185L6.39939 20.8229C6.78393 20.72 7.19121 20.7791 7.54753 20.9565C8.88837 21.6244 10.4003 22 12 22Z"
                                    stroke="CurrentColor" stroke-width="1.5"></path>
                                <path d="M8 10.5H16" stroke="CurrentColor" stroke-width="1.5"
                                      stroke-linecap="round"></path>
                                <path d="M8 14H13.5" stroke="CurrentColor" stroke-width="1.5"
                                      stroke-linecap="round"></path>
                            </svg>
                            @lang('messages.online_chat')
                        </a>
                    @endif
                @endif

                @if($payment->status == 'pending')
                    @if($role == 'seller')
                        <button
                            class="inline-flex items-center gap-2 px-4 py-2.5 text-xs font-semibold text-white bg-blue-500 hover:bg-blue-700 dark:bg-blue-600 dark:hover:bg-blue-800 rounded-xl transition-all shadow-sm hover:shadow-md"
                            onclick="confirmPayment({{ $payment->id }})">
                            <svg class="size-4" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"
                                 fill="CurrentColor">
                                <path
                                    d="M213.333333,3.55271368e-14 C95.51296,3.55271368e-14 3.55271368e-14,95.51296 3.55271368e-14,213.333333 C3.55271368e-14,331.153707 95.51296,426.666667 213.333333,426.666667 C331.153707,426.666667 426.666667,331.153707 426.666667,213.333333 C426.666667,95.51296 331.153707,3.55271368e-14 213.333333,3.55271368e-14 Z M213.333333,384 C119.227947,384 42.6666667,307.43872 42.6666667,213.333333 C42.6666667,119.227947 119.227947,42.6666667 213.333333,42.6666667 C307.43872,42.6666667 384,119.227947 384,213.333333 C384,307.43872 307.438933,384 213.333333,384 Z M293.669333,137.114453 L323.835947,167.281067 L192,299.66912 L112.916693,220.585813 L143.083307,190.4192 L192,239.335893 L293.669333,137.114453 Z"></path>
                            </svg>
                            @lang('securePayment.accept_secure_payment')
                        </button>
                        <button
                            class="inline-flex items-center gap-2 px-4 py-2.5 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 dark:bg-rose-600 dark:hover:bg-rose-800 rounded-xl transition-all shadow-sm hover:shadow-md"
                            onclick="rejectPayment({{ $payment->id }})">
                            <svg class="size-4" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg"
                                 fill="CurrentColor">
                                <path
                                    d="M73.15 182.86v146.29h-0.01v73.14h0.01v438.86h402.29V768H146.29V402.29h731.43V544.5h73.14V182.86H73.15z m73.14 146.28V256h731.43v73.14H146.29z"></path>
                                <path
                                    d="M182.86 585.14h219.43v73.14H182.86zM822.87 585.14h-76.29l47.29-47.29-51.71-51.71-135.58 135.57 135.57 135.57 51.71-51.71-47.29-47.29h76.29c30.25 0 54.86 24.61 54.86 54.86S853.12 768 822.87 768H548.58v73.14h274.29c70.57 0 128-57.43 128-128s-57.43-128-128-128z"></path>
                            </svg>
                            @lang('securePayment.reject_secure_payment')
                        </button>
                    @elseif($role == 'buyer')
                        <button wire:confirm="@lang('ui.are_you_sure')"
                                class="inline-flex items-center gap-2 px-4 py-2.5 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 dark:bg-rose-600 dark:hover:bg-rose-800 rounded-xl transition-all shadow-sm hover:shadow-md"
                                wire:click="cancelPayment({{ $payment->id }})">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                 stroke="CurrentColor">
                                <circle cx="12" cy="12" r="9" stroke="CurrentColor" stroke-width="2"></circle>
                                <path d="M18 18L6 6" stroke="CurrentColor" stroke-width="2"></path>
                            </svg>
                            @lang('ui.cancel')
                        </button>
                    @endif
                @elseif($payment->status == 'in_progress')
                    @if($role == 'seller')
                        <button
                            class="inline-flex items-center gap-2 px-4 py-2.5 text-xs font-semibold text-white bg-blue-500 hover:bg-blue-700 dark:bg-blue-600 dark:hover:bg-blue-800 rounded-xl transition-all shadow-sm hover:shadow-md"
                            wire:click="openCompleteActionModal({{ $payment->id }})">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                 stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M9 12.75L11.25 15L15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            @lang('securePayment.complete_action')
                        </button>
                    @endif
                @endif

                @if($role == 'buyer' && in_array($payment->status, ['shipped', 'in_progress']))
                    <button
                        class="inline-flex items-center gap-2 px-4 py-2.5 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 dark:bg-rose-600 dark:hover:bg-rose-800 rounded-xl transition-all shadow-sm hover:shadow-md"
                        wire:click="openComplaintModal({{ $payment->id }})">
                        <svg class="size-4" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="CurrentColor">
                            <path fill-rule="nonzero"
                                  d="M7.05 13.406l3.534 3.536-1.413 1.414 1.415 1.415-1.414 1.414-2.475-2.475-2.829 2.829-1.414-1.414 2.829-2.83-2.475-2.474 1.414-1.414 1.414 1.413 1.413-1.414zM3 3l3.546.003 11.817 11.818 1.415-1.414 1.414 1.414-2.474 2.475 2.828 2.829-1.414 1.414-2.829-2.829-2.475 2.475-1.414-1.414 1.414-1.415L3.003 6.531 3 3zm14.457 0L21 3.003l.002 3.523-4.053 4.052-3.536-3.535L17.457 3z"></path>
                        </svg>
                        @lang('securePayment.submit_complaint')
                    </button>
                @endif
            </div>

            @if($role == 'buyer' && in_array($payment->status, ['shipped', 'in_progress']))
                <div class="mb-5 space-y-4">
                    <div
                        class="px-4 py-3 rounded-xl bg-rose-50/50 dark:bg-rose-900/10 border-l-4 border-red-400 dark:border-red-500">
                        <div class="flex items-center gap-2 mb-1">
                            <svg class="size-4 text-rose-600 dark:text-rose-400 flex-shrink-0" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <span
                                class="text-xs font-semibold text-rose-800 dark:text-rose-200">@lang('securePayment.notice_complaint_deadline')</span>
                        </div>
                        @php
                            if ($payment->due_date) {
                                $deadlineDate = $payment->due_date;
                            } else {
                                // Fallback to accepted_at + days, or created_at + days if accepted_at is null
                                $baseDate = $payment->accepted_at ?? $payment->created_at;
                                $deadlineDate = \Carbon\Carbon::parse($baseDate)->addDays(intval(\App\Helpers\Configs::get('secure_payment_service_or_goods_due', 7)));
                            }
                            $date = app()->getLocale() === 'fa'
                                ? Verta($deadlineDate)->format('Y/n/j H:i')
                                : $deadlineDate->format('Y/m/d H:i');
                        @endphp
                        <div class="text-xs text-rose-700 dark:text-rose-300 font-medium">{{ $date }}</div>
                    </div>

                    @php
                        if ($payment->due_date) {
                            $expireDate = $payment->due_date;
                        } else {
                            // Fallback to accepted_at + days, or created_at + days if accepted_at is null
                            $baseDate = $payment->accepted_at ?? $payment->created_at;
                            $expireDate = \Carbon\Carbon::parse($baseDate)->addDays(intval(\App\Helpers\Configs::get('secure_payment_service_or_goods_due', 7)));
                        }
                    @endphp
                    <div
                        class="px-5 py-5 rounded-2xl bg-blue-50/50 dark:bg-blue-900/10 border-l-4 border-blue-400 dark:border-blue-500 text-center countdown-card"
                        data-expire="{{ $expireDate->format('Y-m-d\TH:i:s') }}">
                        <p class="mb-4 text-xs font-bold text-blue-900 dark:text-blue-100 flex items-center justify-center gap-1.5">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            @lang('securePayment.remaining_time_until_release')
                        </p>
                        <div class="flex flex-row-reverse justify-center gap-5 font-mono">
                            <div class="flex flex-col items-center">
                                <div class="text-3xl font-black text-blue-700 dark:text-blue-300 mb-1" data-days>--
                                </div>
                                <div
                                    class="text-[10px] font-semibold text-blue-600 dark:text-blue-400 uppercase tracking-wider">@lang('ui.day')</div>
                            </div>
                            <div class="flex flex-col items-center">
                                <div class="text-3xl font-black text-blue-700 dark:text-blue-300 mb-1" data-hours>--
                                </div>
                                <div
                                    class="text-[10px] font-semibold text-blue-600 dark:text-blue-400 uppercase tracking-wider">@lang('ui.hour')</div>
                            </div>
                            <div class="flex flex-col items-center">
                                <div class="text-3xl font-black text-blue-700 dark:text-blue-300 mb-1" data-minutes>--
                                </div>
                                <div
                                    class="text-[10px] font-semibold text-blue-600 dark:text-blue-400 uppercase tracking-wider">@lang('ui.minute')</div>
                            </div>
                            <div class="flex flex-col items-center">
                                <div class="text-3xl font-black text-blue-700 dark:text-blue-300 mb-1" data-seconds>--
                                </div>
                                <div
                                    class="text-[10px] font-semibold text-blue-600 dark:text-blue-400 uppercase tracking-wider">@lang('ui.second')</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

        @else
            <div
                class="px-4 py-3 text-center text-xs font-semibold text-rose-700 dark:text-rose-400 rounded-xl bg-rose-50/50 dark:bg-rose-900/10 border-l-4 border-red-400 dark:border-red-500">
                @lang('securePayment.ad_expired_deleted')
            </div>
        @endif

        <!-- Admin Section -->
        @if($role == 'admin')
            <div class="mt-6 pt-6 border-t border-slate-100 dark:border-slate-800 space-y-4">
                <div
                    class="px-4 py-3.5 rounded-xl bg-amber-50/50 dark:bg-amber-900/10 border-l-4 border-amber-400 dark:border-amber-500">
                    <h3 class="mb-2 text-xs font-bold text-amber-900 dark:text-amber-200 uppercase tracking-wide flex items-center gap-2">
                        <svg class="size-3.5 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        @lang('securePayment.seller_note')
                    </h3>
                    <p class="text-xs text-slate-700 dark:text-slate-300 leading-relaxed">
                        {{ $payment->seller_note ?? __('securePayment.no_seller_note') }}
                    </p>
                </div>

                <div
                    class="px-4 py-3.5 rounded-xl bg-amber-50/50 dark:bg-amber-900/10 border-l-4 border-amber-400 dark:border-amber-500">
                    <h3 class="mb-2 text-xs font-bold text-amber-900 dark:text-amber-200 uppercase tracking-wide flex items-center gap-2">
                        <svg class="size-3.5 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        @lang('securePayment.buyer_note')
                    </h3>
                    <p class="text-xs text-slate-700 dark:text-slate-300 leading-relaxed">
                        {{ $payment->buyer_note }}
                    </p>
                </div>

                @if($payment->buyer_description || (\App\Helpers\Configs::get('secure_payment_buyer_description_enabled', 'before_payment') == 'after_payment' && $role == 'buyer' && $payment->buyer_id == auth()->id() && in_array($payment->status, ['in_progress', 'shipped', 'received', 'completed'])))
                    <div
                        class="px-4 py-3.5 rounded-xl bg-blue-50/50 dark:bg-blue-900/10 border-l-4 border-blue-400 dark:border-blue-500">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-xs font-bold text-blue-900 dark:text-blue-200 uppercase tracking-wide flex items-center gap-2">
                                <svg class="size-3.5 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24"
                                     stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                @lang('securePayment.buyer_description')
                            </h3>
                            @if(\App\Helpers\Configs::get('secure_payment_buyer_description_enabled', 'before_payment') == 'after_payment' && $role == 'buyer' && $payment->buyer_id == auth()->id() && in_array($payment->status, ['in_progress', 'shipped', 'received', 'completed']))
                                <button wire:click="$parent.openDescriptionModal({{ $payment->id }})"
                                        class="text-xs text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 font-medium">
                                    {{ $payment->buyer_description ? 'ویرایش' : 'افزودن' }}
                                </button>
                            @endif
                        </div>
                        @if($payment->buyer_description)
                            <p class="text-xs text-slate-700 dark:text-slate-300 leading-relaxed whitespace-pre-wrap">
                                {{ $payment->buyer_description }}
                            </p>
                        @else
                            <p class="text-xs text-slate-500 dark:text-slate-400 italic">
                                توضیحاتی ثبت نشده است
                            </p>
                        @endif
                    </div>
                @endif

                @if($payment->buyer_attachment)
                    @php
                        $attachments = json_decode($payment->buyer_attachment, true);
                        if (!is_array($attachments)) {
                            // For backward compatibility with old records where attachment is stored as string
                            $attachments = [['path' => $payment->buyer_attachment, 'original_name' => __('securePayment.attachment_file')]];
                        }
                    @endphp
                    @if(!empty($attachments))
                        <div
                            class="px-4 py-3.5 rounded-xl bg-green-50/50 dark:bg-green-900/10 border-l-4 border-green-400 dark:border-green-500">
                            <h3 class="mb-3 text-xs font-bold text-green-900 dark:text-green-200 uppercase tracking-wide flex items-center gap-2">
                                <svg class="size-3.5 text-green-600 dark:text-green-400" fill="none" viewBox="0 0 24 24"
                                     stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                </svg>
                                @lang('securePayment.initial_attachments')
                                <span class="text-xs font-normal text-gray-500">(@lang('securePayment.files_count', ['count' => count($attachments)]))</span>
                            </h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                                @foreach($attachments as $attachment)
                                    @php
                                        $filePath = is_array($attachment) ? $attachment['path'] : $attachment;
                                        $fileName = is_array($attachment) ? ($attachment['original_name'] ?? basename($filePath)) : basename($filePath);
                                        $isImage = is_array($attachment) && isset($attachment['mime_type']) && strpos($attachment['mime_type'], 'image/') === 0;
                                        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                                        $isImagePreview = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                    @endphp
                                    <div
                                        class="flex flex-col gap-2 p-3 bg-white dark:bg-gray-800 rounded-lg border border-green-200 dark:border-green-800 h-full">
                                        @if($isImagePreview)
                                            <div
                                                class="flex-shrink-0 w-full aspect-square overflow-hidden rounded-lg border border-gray-300 dark:border-gray-600">
                                                <img src="{{ \Illuminate\Support\Facades\Storage::url($filePath) }}"
                                                     alt="{{ $fileName }}"
                                                     class="w-full h-full object-cover">
                                            </div>
                                        @else
                                            <div
                                                class="flex-shrink-0 w-full aspect-square bg-gray-200 dark:bg-gray-700 rounded-lg flex items-center justify-center">
                                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                            </div>
                                        @endif
                                        <div class="flex-1 min-w-0 flex flex-col gap-1">
                                            <p class="text-xs font-medium text-gray-900 dark:text-gray-100 truncate"
                                               title="{{ $fileName }}">
                                                {{ $fileName }}
                                            </p>
                                            @if(is_array($attachment) && isset($attachment['size']))
                                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                                    {{ number_format($attachment['size'] / 1024 / 1024, 2) }} MB
                                                </p>
                                            @endif
                                        </div>
                                        <a href="{{ \Illuminate\Support\Facades\Storage::url($filePath) }}"
                                           target="_blank"
                                           class="flex-shrink-0 self-start mt-auto p-2 text-green-600 dark:text-green-400 hover:bg-green-50 dark:hover:bg-green-900/20 rounded-lg transition-colors">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                            </svg>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endif
                @endif

                <!-- Additional Attachments Section (for all users) -->
                @if($payment->additional_attachments)
                    @php
                        $additionalAttachments = is_string($payment->additional_attachments)
                            ? json_decode($payment->additional_attachments, true)
                            : $payment->additional_attachments;
                        if (!is_array($additionalAttachments)) {
                            $additionalAttachments = [];
                        }
                    @endphp
                    @if(!empty($additionalAttachments))
                        <div
                            class="px-4 py-3.5 rounded-xl bg-blue-50/50 dark:bg-blue-900/10 border-l-4 border-blue-400 dark:border-blue-500 mt-4">
                            <h3 class="mb-3 text-xs font-bold text-blue-900 dark:text-blue-200 uppercase tracking-wide flex items-center gap-2">
                                <svg class="size-3.5 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24"
                                     stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                                @lang('securePayment.additional_attachments')
                                <span class="text-xs font-normal text-gray-500">(@lang('securePayment.files_count', ['count' => count($additionalAttachments)]))</span>
                            </h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                                @foreach($additionalAttachments as $attachment)
                                    @php
                                        $filePath = is_array($attachment) ? $attachment['path'] : $attachment;
                                        $fileName = is_array($attachment) ? ($attachment['original_name'] ?? basename($filePath)) : basename($filePath);
                                        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                                        $isImagePreview = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                    @endphp
                                    <div
                                        class="flex flex-col gap-2 p-3 bg-white dark:bg-gray-800 rounded-lg border border-blue-200 dark:border-blue-800 h-full">
                                        @if($isImagePreview)
                                            <div
                                                class="flex-shrink-0 w-full aspect-square overflow-hidden rounded-lg border border-gray-300 dark:border-gray-600">
                                                <img src="{{ \Illuminate\Support\Facades\Storage::url($filePath) }}"
                                                     alt="{{ $fileName }}"
                                                     class="w-full h-full object-cover">
                                            </div>
                                        @else
                                            <div
                                                class="flex-shrink-0 w-full aspect-square bg-gray-200 dark:bg-gray-700 rounded-lg flex items-center justify-center">
                                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                            </div>
                                        @endif
                                        <div class="flex-1 min-w-0 flex flex-col gap-1">
                                            <p class="text-xs font-medium text-gray-900 dark:text-gray-100 truncate"
                                               title="{{ $fileName }}">
                                                {{ $fileName }}
                                            </p>
                                            @if(is_array($attachment) && isset($attachment['size']))
                                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                                    {{ number_format($attachment['size'] / 1024 / 1024, 2) }} MB
                                                    @if(isset($attachment['uploaded_at']))
                                                        <span class="mx-1">•</span>
                                                        <span>{{ \Carbon\Carbon::parse($attachment['uploaded_at'])->format('Y/m/d H:i') }}</span>
                                                    @endif
                                                </p>
                                            @endif
                                        </div>
                                        <a href="{{ \Illuminate\Support\Facades\Storage::url($filePath) }}"
                                           target="_blank"
                                           class="flex-shrink-0 self-start mt-auto p-2 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition-colors">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                            </svg>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endif

                <!-- File Upload Section (for buyers and sellers) -->
                @if(\App\Helpers\Configs::get('allow_attachment_to_secure_payments', 0) && in_array($payment->status, ['in_progress', 'shipped', 'received']) && (($role == 'buyer' && $payment->buyer_id == auth()->id()) || ($role == 'seller' && $payment->seller_id == auth()->id())))
                    @php
                        // Determine max files based on role: 30 for seller, 10 for buyer
                        $maxFiles = ($role == 'seller' && $payment->seller_id == auth()->id()) ? 30 : 10;
                        // Get existing attachments count
                        $existingAttachments = [];
                        if ($payment->additional_attachments) {
                            $existingAttachments = is_string($payment->additional_attachments)
                                ? json_decode($payment->additional_attachments, true)
                                : $payment->additional_attachments;
                            if (!is_array($existingAttachments)) {
                                $existingAttachments = [];
                            }
                        }
                        $existingCount = count($existingAttachments);
                        $newFilesCount = count($additional_attachments ?? []);
                        $totalFilesCount = $existingCount + $newFilesCount;
                        $canUploadMore = $totalFilesCount < $maxFiles;
                        $remainingSlots = max(0, $maxFiles - $existingCount);
                    @endphp
                    <div
                        class="px-4 py-3.5 rounded-xl bg-purple-50/50 dark:bg-purple-900/10 border-l-4 border-purple-400 dark:border-purple-500 mt-4">
                        <h3 class="mb-3 text-xs font-bold text-purple-900 dark:text-purple-200 uppercase tracking-wide flex items-center gap-2">
                            <svg class="size-3.5 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                            @lang('securePayment.upload_additional_files')
                            @if($role == 'seller')
                                <span class="text-xs font-normal text-purple-700 dark:text-purple-300">(حداکثر {{ $maxFiles }} فایل)</span>
                            @endif
                        </h3>

                        @if($uploadingPaymentId == $payment->id)
                            <div class="relative">
                                <div class="flex items-center justify-center w-full">
                                    <label for="additional_attachments_{{ $payment->id }}"
                                           class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl cursor-pointer bg-gray-50 dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors @if(!$canUploadMore) opacity-50 cursor-not-allowed @endif">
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
                                                @if($newFilesCount > 0)
                                                    {{ $newFilesCount }} فایل انتخاب شده
                                                    @if($existingCount > 0)
                                                        ({{ $existingCount }} فایل موجود)
                                                    @endif
                                                @else
                                                    حداکثر {{ $maxFiles }} فایل
                                                    @if($existingCount > 0)
                                                        ({{ $existingCount }} فایل موجود، {{ $remainingSlots }} فایل
                                                        باقی مانده)
                                                    @endif
                                                @endif
                                            </p>
                                        </div>
                                        <input
                                            type="file"
                                            wire:model="additional_attachments"
                                            id="additional_attachments_{{ $payment->id }}"
                                            multiple
                                            @if(!$canUploadMore) disabled @endif
                                            accept="image/*,.psd,.pdf,.txt,.zip,.mp4,.avi,.mov,.wmv,.flv,.webm"
                                            class="hidden">
                                    </label>
                                </div>

                                <!-- Loading Indicator -->
                                <div wire:loading wire:target="additional_attachments"
                                     class="absolute inset-0 flex items-center justify-center bg-white/90 dark:bg-gray-900/90 rounded-xl backdrop-blur-sm z-10">
                                    <div class="flex flex-col items-center gap-3">
                                        <svg class="animate-spin h-8 w-8 text-purple-600 dark:text-purple-400"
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

                            @error('additional_attachments')
                            <p class="mt-2 text-sm text-rose-600 dark:text-rose-400 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                          clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                            @enderror
                            @error('additional_attachments.*')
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
                            @if(!empty($additional_attachments))
                                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3"
                                     wire:loading.remove wire:target="additional_attachments">
                                    @foreach($additional_attachments as $index => $file)
                                        <div
                                            class="group relative flex flex-col gap-2 p-3 bg-gray-50 dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 hover:shadow-lg hover:border-purple-300 dark:hover:border-purple-700 transition-all">
                                            <!-- Preview for images -->
                                            @if(isset($attachment_previews[$index]))
                                                <div
                                                    class="w-full aspect-square rounded-lg overflow-hidden border border-gray-300 dark:border-gray-600">
                                                    <img src="{{ $attachment_previews[$index] }}" alt="Preview"
                                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                                </div>
                                            @else
                                                <div
                                                    class="w-full aspect-square bg-gradient-to-br from-gray-200 to-gray-300 dark:from-gray-700 dark:to-gray-600 rounded-lg flex items-center justify-center">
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
                                                class="absolute top-2 right-2 p-1.5 text-white bg-rose-500 hover:bg-rose-600 rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed shadow-lg backdrop-blur-sm">
                                                <svg wire:loading.remove wire:target="removeAttachment({{ $index }})"
                                                     class="w-4 h-4" fill="none" stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                                <svg wire:loading wire:target="removeAttachment({{ $index }})"
                                                     class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                                            stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor"
                                                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Loading state for files being uploaded -->
                                <div wire:loading wire:target="additional_attachments"
                                     class="mt-4 p-4 bg-purple-50 dark:bg-purple-900/20 rounded-xl border border-purple-200 dark:border-purple-800">
                                    <div class="flex items-center gap-3">
                                        <svg class="animate-spin h-5 w-5 text-purple-600 dark:text-purple-400"
                                             xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                                    stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor"
                                                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <span
                                            class="text-sm text-purple-700 dark:text-purple-300 font-medium">@lang('securePayment.uploading_files')</span>
                                    </div>
                                </div>
                            @endif

                            <div class="mt-4 flex gap-2">
                                <button
                                    type="button"
                                    wire:click="uploadAdditionalFiles({{ $payment->id }})"
                                    wire:loading.attr="disabled"
                                    wire:target="uploadAdditionalFiles"
                                    class="flex-1 px-4 py-2.5 text-xs font-semibold text-white bg-purple-600 hover:bg-purple-700 dark:bg-purple-600 dark:hover:bg-purple-800 rounded-xl transition-all shadow-sm hover:shadow-md disabled:opacity-50 disabled:cursor-not-allowed">
                                    <span wire:loading.remove
                                          wire:target="uploadAdditionalFiles">@lang('securePayment.upload_files')</span>
                                    <span wire:loading wire:target="uploadAdditionalFiles">@lang('securePayment.uploading')...</span>
                                </button>
                                <button
                                    type="button"
                                    wire:click="$set('uploadingPaymentId', null)"
                                    class="px-4 py-2.5 text-xs font-semibold text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 rounded-xl transition-all">
                                    @lang('ui.cancel')
                                </button>
                            </div>
                        @else
                            <button
                                type="button"
                                wire:click="setUploadingPayment({{ $payment->id }})"
                                class="w-full px-4 py-2.5 text-xs font-semibold text-purple-700 dark:text-purple-300 bg-purple-100 dark:bg-purple-900/30 hover:bg-purple-200 dark:hover:bg-purple-900/50 rounded-xl transition-all">
                                @lang('securePayment.add_files')
                            </button>
                        @endif
                    </div>
                @endif

                <!-- Admin Section -->
                @if($role == 'admin')
                    <div class="mt-6 pt-6 border-t border-slate-100 dark:border-slate-800 space-y-4">
                        <button
                            class="inline-flex items-center gap-2 px-4 py-2.5 text-xs font-semibold text-white bg-blue-500 hover:bg-blue-700 dark:bg-blue-600 dark:hover:bg-blue-800 rounded-xl transition-all shadow-sm hover:shadow-md"
                            wire:click="Confirm()">
                            <svg class="size-4" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"
                                 fill="CurrentColor">
                                <path
                                    d="M213.333333,3.55271368e-14 C95.51296,3.55271368e-14 3.55271368e-14,95.51296 3.55271368e-14,213.333333 C3.55271368e-14,331.153707 95.51296,426.666667 213.333333,426.666667 C331.153707,426.666667 426.666667,331.153707 426.666667,213.333333 C426.666667,95.51296 331.153707,3.55271368e-14 213.333333,3.55271368e-14 Z M213.333333,384 C119.227947,384 42.6666667,307.43872 42.6666667,213.333333 C42.6666667,119.227947 119.227947,42.6666667 213.333333,42.6666667 C307.43872,42.6666667 384,119.227947 384,213.333333 C384,307.43872 307.438933,384 213.333333,384 Z M293.669333,137.114453 L323.835947,167.281067 L192,299.66912 L112.916693,220.585813 L143.083307,190.4192 L192,239.335893 L293.669333,137.114453 Z"></path>
                            </svg>
                            <span class="text-xs">@lang('securePayment.accept_complaint')</span>
                        </button>

                        <button
                            class="inline-flex items-center gap-2 px-4 py-2.5 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 dark:bg-rose-600 dark:hover:bg-rose-800 rounded-xl transition-all shadow-sm hover:shadow-md"
                            onclick="rejectPayment({{ $payment->id }})">
                            <svg class="size-4" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg"
                                 fill="CurrentColor">
                                <path
                                    d="M73.15 182.86v146.29h-0.01v73.14h0.01v438.86h402.29V768H146.29V402.29h731.43V544.5h73.14V182.86H73.15z m73.14 146.28V256h731.43v73.14H146.29z"></path>
                                <path
                                    d="M182.86 585.14h219.43v73.14H182.86zM822.87 585.14h-76.29l47.29-47.29-51.71-51.71-135.58 135.57 135.57 135.57 51.71-51.71-47.29-47.29h76.29c30.25 0 54.86 24.61 54.86 54.86S853.12 768 822.87 768H548.58v73.14h274.29c70.57 0 128-57.43 128-128s-57.43-128-128-128z"></path>
                            </svg>
                            <span class="text-xs">@lang('securePayment.reject_complaint')</span>
                        </button>

                        @php
                            $conversion = \Modules\Listing\App\Models\Chat\Conversation::where('ad_id', $payment->ad_id)->first();
                        @endphp
                    </div>
                    @if($conversion)
                        <a class="mt-4 inline-flex items-center gap-2 px-4 py-2.5 text-xs font-medium text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 rounded-xl transition-colors hover:bg-blue-50 dark:hover:bg-blue-900/20"
                           href="{{ route('monitor_conversation', [$conversion]) }}" wire:navigate>
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                 stroke="CurrentColor">
                                <path
                                    d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 13.5997 2.37562 15.1116 3.04346 16.4525C3.22094 16.8088 3.28001 17.2161 3.17712 17.6006L2.58151 19.8267C2.32295 20.793 3.20701 21.677 4.17335 21.4185L6.39939 20.8229C6.78393 20.72 7.19121 20.7791 7.54753 20.9565C8.88837 21.6244 10.4003 22 12 22Z"
                                    stroke="CurrentColor" stroke-width="1.5"></path>
                                <path d="M8 10.5H16" stroke="CurrentColor" stroke-width="1.5"
                                      stroke-linecap="round"></path>
                                <path d="M8 14H13.5" stroke="CurrentColor" stroke-width="1.5"
                                      stroke-linecap="round"></path>
                            </svg>
                            @lang('messages.enter_to_conversion')
                        </a>
                    @endif
                @endif
            </div>

            @include('widgets.securePayment_ad_details')
    </div>
