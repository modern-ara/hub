<div class="min-h-screen">
    @push('scripts')
        <script src="/assets/js/num2persian-min.js?v={{\App\Helpers\Configs::get('ASSETS_VERSION')}}"></script>
    @endpush

    <div class="container mx-auto px-4">
        <!-- Header Section -->
        <div class="text-center mb-8">
            <div
                class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full mb-4 shadow-lg">
                <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M21 12V11.2C21 10.0799 21 9.51984 20.782 9.09202C20.5903 8.71569 20.2843 8.40973 19.908 8.21799C19.4802 8 18.9201 8 17.8 8H3M21 12V16M21 12H19C17.8954 12 17 12.8954 17 14C17 15.1046 17.8954 16 19 16H21M21 16V16.8C21 17.9201 21 18.4802 20.782 18.908C20.5903 19.2843 20.2843 19.5903 19.908 19.782C19.4802 20 18.9201 20 17.8 20H6.2C5.0799 20 4.51984 20 4.09202 19.782C3.71569 19.5903 3.40973 19.2843 3.21799 18.908C3 18.4802 3 17.9201 3 16.8V8M18 8V7.2C18 6.0799 18 5.51984 17.782 5.09202C17.5903 4.71569 17.2843 4.40973 16.908 4.21799C16.4802 4 15.9201 4 14.8 4H6.2C5.07989 4 4.51984 4 4.09202 4.21799C3.71569 4.40973 3.40973 4.71569 3.21799 5.09202C3 5.51984 3 6.0799 3 7.2V8"/>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-2">@lang('wallet.wallet')</h1>
            <p class="text-lg text-gray-600 dark:text-gray-300">
                {{ $user->name }} • {{ $user->phone }}
            </p>
        </div>

        <!-- Wallet Balance Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Gift Balance Card -->
            <div
                class="bg-gradient-to-r from-yellow-400 to-orange-500 rounded-2xl p-6 text-white shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-yellow-100 text-sm font-medium mb-1">@lang('wallet.gift_balance_label')</p>
                        <p class="text-2xl font-bold">{{ number_format($wallet->gift_balance) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L13.09 8.26L20 9L13.09 9.74L12 16L10.91 9.74L4 9L10.91 8.26L12 2Z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Income Balance Card -->
            <div
                class="bg-gradient-to-r from-green-400 to-emerald-500 rounded-2xl p-6 text-white shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm font-medium mb-1">@lang('wallet.income_balance_label')</p>
                        <p class="text-2xl font-bold">{{ number_format($wallet->income_balance) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Direct Balance Card -->
            <div
                class="bg-gradient-to-r from-blue-400 to-cyan-500 rounded-2xl p-6 text-white shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium mb-1">@lang('wallet.direct_charge_label')</p>
                        <p class="text-2xl font-bold">{{ number_format($wallet->balance) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm5 11H7v-2h10v2z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Balance Card -->
        <div class="bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl p-8 text-white shadow-xl mb-8">
            <div class="text-center">
                <p class="text-purple-100 text-lg font-medium mb-2">@lang('wallet.total_wallet_balance')</p>
                <p class="text-4xl font-bold">{{ number_format($wallet->balance + $wallet->gift_balance + $wallet->income_balance) }}</p>
            </div>
        </div>

        <!-- Transaction Form -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-xl p-8 mb-8">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6 text-center">مدیریت کیف پول</h2>

            <div class="space-y-6">
                <!-- Amount Input -->
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                        @lang('wallet.amount')
                    </label>
                    <div class="relative">
                        <input
                            x-init="getAmountPrice()"
                            id="Amount_price"
                            name="Amount_price"
                            type="number"
                            wire:model="amount"
                            placeholder="@lang('wallet.amount')"
                            class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:text-white transition-all duration-200 text-lg">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                            <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.94-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/>
                            </svg>
                        </div>
                    </div>
                    <span id="price_label_Amount_price" class="text-sm text-gray-500 dark:text-gray-400"></span>
                </div>

                <!-- Description Input -->
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                        @lang('ui.description')
                    </label>
                    <textarea
                        wire:model="description"
                        id="description"
                        rows="3"
                        class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:text-white transition-all duration-200 resize-none"
                        placeholder="@lang('ui.description')">
                    </textarea>
                </div>

                <!-- Wallet Type Selection -->
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                        @lang('wallet.wallet_type_selection')
                    </label>
                    <select
                        id="type"
                        name="type"
                        wire:model="type"
                        class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:text-white transition-all duration-200 text-lg">
                        <option value="balance">@lang('wallet.direct_charge_option')</option>
                        <option value="gift_balance">@lang('wallet.gift_option')</option>
                        <option value="income_balance">@lang('wallet.income_option')</option>
                    </select>
                </div>

                <!-- Action Buttons -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4">
                    <button
                        class="group flex items-center justify-center px-6 py-4 bg-gradient-to-r from-green-500 to-emerald-600 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                        wire:click="charge">
                        <svg class="w-5 h-5 mr-2 group-hover:scale-110 transition-transform duration-200"
                             fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
                        </svg>
                        @lang('wallet.increase_balance_button')
                    </button>

                    <button
                        class="group flex items-center justify-center px-6 py-4 bg-gradient-to-r from-red-500 to-rose-600 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                        wire:click="deduct">
                        <svg class="w-5 h-5 mr-2 group-hover:scale-110 transition-transform duration-200"
                             fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19 13H5v-2h14v2z"/>
                        </svg>
                        @lang('wallet.decrease_balance_button')
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Transactions History -->
    <div class="rounded-2xl shadow-xl p-8">
        <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-6 text-center">تاریخچه تراکنش‌ها</h3>
        @livewire('payments.transactions' , [$user->id])
    </div>

    @if (in_array(\App\Helpers\Configs::get('currency', __('wallet.toman')), ['toman', '@lang("forms.toman_currency")']))
        <script>
            function getAmountPrice() {
                const input = document.getElementById('Amount_price');
                const label = document.getElementById('price_label_Amount_price');

                if (input && label) {
                    if (input.value !== '') {
                        label.textContent = input.value.num2persian() + ' @lang('wallet.toman')';
                        label.style.display = 'block';
                        label.classList.add('text-blue-600', 'dark:text-blue-400', 'font-medium');
                    } else {
                        label.style.display = 'none';
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', function () {
                const amountInput = document.getElementById('Amount_price');
                if (amountInput) {
                    amountInput.addEventListener('input', getAmountPrice);
                    amountInput.addEventListener('keyup', getAmountPrice);
                }
            });
        </script>
    @endif
</div>
