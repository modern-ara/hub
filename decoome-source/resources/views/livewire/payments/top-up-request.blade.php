<div class="min-h-screen pb-4 px-2 sm:px-4">
    <div class="max-w-2xl mx-auto">
        <!-- Header Section -->
        <div class="text-center mb-6 sm:mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 sm:w-20 sm:h-20 bg-blue-500 rounded-2xl shadow-lg mb-4 sm:mb-6">
                <svg class="w-8 h-8 sm:w-10 sm:h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white mb-2">
                @lang('wallet.upload_receipt')
            </h1>
            <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm px-4">
                ارسال رسید پرداخت برای شارژ کیف پول
            </p>
        </div>

        <!-- Main Card -->
        <div
            class="bg-white dark:bg-slate-900 rounded-2xl sm:rounded-3xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="p-4 sm:p-8">
                @push('scripts')
                    <script
                        src="/assets/js/lottie-player.js"></script>
                @endpush

                <div class="text-center mb-6 sm:mb-8">
                    <lottie-player
                        class="max-w-full mx-auto"
                        autoplay
                        mode="normal"
                        speed="0.1"
                        loop
                        src="https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/animations/Loading_transfer.json"
                        style="width: 4rem"
                    >
                    </lottie-player>
                </div>

                {{--
                <svg viewBox="0 0 1024 1024" class="size-24 mx-auto" version="1.1" xmlns="http://www.w3.org/2000/svg"
                     fill="CurrentColor" stroke="CurrentColor">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path d="M829.06 73.14h-6.48c-30.41 0-58.57 17.11-75.34 45.75-6.12 10.46-22.29 11.71-29.96 2.43-25.52-31.07-59.41-48.18-95.64-48.18-35.98 0-69.86 17.11-95.41 48.18-6.98 8.5-21.25 8.52-28.27-0.02-25.55-31.05-59.43-48.16-95.41-48.16s-69.86 17.11-95.41 48.18c-7.66 9.36-23.82 8.05-29.95-2.43-16.8-28.64-44.96-45.75-75.36-45.75h-7.23c-46.89 0-85.05 38.16-85.05 85.05V865.8c0 46.89 38.16 85.05 85.05 85.05h7.23c30.39 0 58.55-17.11 75.38-45.79 6.07-10.45 22.23-11.79 29.93-2.38 25.55 31.05 59.43 48.16 95.41 48.16s69.86-17.11 95.41-48.18c7.02-8.52 21.29-8.5 28.27 0.02 25.55 31.05 59.43 48.16 95.66 48.16 35.98 0 69.88-17.11 95.38-48.14 7.73-9.36 23.89-8 29.96 2.36 16.79 28.68 44.95 45.79 75.36 45.79h6.48c46.89 0 85.05-38.16 85.05-85.05V158.2c0-46.9-38.17-85.06-85.06-85.06z m11.91 792.66c0 6.57-5.34 11.91-11.91 11.91h-6.48c-6.14 0-10.91-7.34-12.23-9.61-16.36-27.91-46.61-45.25-78.93-45.25-27.43 0-53.16 12.16-70.64 33.39-6.59 8.02-20.41 21.46-39.14 21.46-18.48 0-32.32-13.46-38.91-21.46-34.84-42.45-106.39-42.46-141.27-0.02-6.59 8.02-20.43 21.48-38.91 21.48-18.48 0-32.32-13.46-38.91-21.46-17.43-21.23-43.18-33.39-70.62-33.39-32.36 0-62.61 17.36-78.93 45.25-1.32 2.25-6.11 9.61-12.25 9.61h-7.23c-6.57 0-11.91-5.34-11.91-11.91V158.2c0-6.57 5.34-11.91 11.91-11.91h7.23c6.14 0 10.93 7.36 12.23 9.57 16.34 27.93 46.59 45.29 78.95 45.29 27.45 0 53.2-12.16 70.62-33.38 6.59-8.02 20.43-21.48 38.91-21.48 18.48 0 32.32 13.46 38.91 21.46 34.88 42.48 106.43 42.43 141.27 0.02 6.59-8.02 20.43-21.48 39.16-21.48 18.48 0 32.3 13.45 38.91 21.5 17.46 21.2 43.2 33.36 70.62 33.36 32.32 0 62.57-17.34 78.95-45.29 1.3-2.23 6.07-9.57 12.21-9.57h6.48c6.57 0 11.91 5.34 11.91 11.91v707.6z"
                              fill="CurrentColor"></path>
                        <path d="M255.93 548.66h365.71v73.14H255.93zM255.92 694.93h511.82v73.14H255.92zM621.54 329.23h58l-83.85 83.86 51.71 51.71 83.86-83.85v58h73.14V256.09H621.54z"
                              fill="CurrentColor"></path>
                    </g>
                </svg>
                --}}

                <!-- Instruction Section -->
                <div class="mb-6 sm:mb-8">
                    <div
                        class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-xl sm:rounded-2xl p-4 sm:p-6">
                        <div class="flex items-start gap-2 sm:gap-3">
                            <div class="flex-shrink-0">
                                <div class="w-6 h-6 sm:w-8 sm:h-8 bg-blue-500 rounded-md sm:rounded-lg flex items-center justify-center">
                                    <svg class="w-3 h-3 sm:w-4 sm:h-4 text-white" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-xs sm:text-sm font-semibold text-blue-900 dark:text-blue-100 mb-2">راهنمای ارسال
                                    رسید</h3>
                                <div class="text-xs sm:text-sm text-blue-800 dark:text-blue-200 mb-2">
                                    {!! \App\Helpers\Configs::get('top_up_description') !!}
                                </div>
                                <p class="text-xs sm:text-sm text-blue-700 dark:text-blue-300">
                                    @lang('wallet.upload_receipt_instruction')
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Amount Input Section -->
                <div
                    class="mb-6 sm:mb-8 @if($errors->has('amount')) bg-rose-50 dark:bg-rose-900/20 border border-rose-200 dark:border-rose-700 rounded-xl sm:rounded-2xl p-3 sm:p-4 @endif">
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 sm:mb-3">
                        <div class="flex items-center gap-2">
                            <svg class="w-3 h-3 sm:w-4 sm:h-4 text-blue-500" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path opacity="0.5"
                                      d="M9 19C6.19108 19 4.78661 19 3.77772 18.3259C3.34096 18.034 2.96596 17.659 2.67412 17.2223C2 16.2134 2 14.8089 2 12C2 9.19108 2 7.78661 2.67412 6.77772C2.96596 6.34096 3.34096 5.96596 3.77772 5.67412C4.78661 5 6.19108 5 9 5L15 5C17.8089 5 19.2134 5 20.2223 5.67412C20.659 5.96596 21.034 6.34096 21.3259 6.77772C22 7.78661 22 9.19108 22 12C22 14.8089 22 16.2134 21.3259 17.2223C21.034 17.659 20.659 18.034 20.2223 18.3259C19.2134 19 17.8089 19 15 19H9Z"
                                      stroke="currentColor" stroke-width="1.5"></path>
                                <path
                                    d="M12 9C13.6569 9 15 10.3431 15 12C15 13.6569 13.6569 15 12 15C10.3431 15 9 13.6569 9 12C9 10.3431 10.3431 9 12 9Z"
                                    stroke="currentColor" stroke-width="1.5"></path>
                                <path d="M5.5 15L5.5 9" stroke="currentColor" stroke-width="1.5"
                                      stroke-linecap="round"></path>
                                <path d="M18.5 15L18.5 9" stroke="currentColor" stroke-width="1.5"
                                      stroke-linecap="round"></path>
                            </svg>
                            @lang('ui.amount_optional')
                        </div>
                    </label>

                    <div class="relative">
                        <input wire:model="amount" id="amount" name="amount" value="{{ old('amount') }}"
                               x-mode="amount"
                               max="500000000000"
                               type="tel"
                               oninput="amountChanged()"
                               placeholder="@lang('wallet.enter_amount_in_toman')"
                               class="w-full bg-gray-50 dark:bg-gray-700 rounded-xl sm:rounded-2xl border-2 border-gray-200 dark:border-gray-600 focus:border-blue-500 dark:focus:border-blue-500 px-3 sm:px-4 py-3 sm:py-4 text-center text-base sm:text-lg font-semibold text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 transition-colors duration-200"
                               autocomplete="off"/>
                    </div>

                    <div class="mt-3 text-center" id="amount_label"></div>
                    <script>

                        function formatNumber(num) {
                            num = num.toString();
                            num = num.replace(/,/g, "");
                            return num.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                        }

                        function amountChanged() {
                            var amount = document.getElementById('amount').value.replace(',', '');
                            if (document.getElementById('amount').value !== '') {
                                document.getElementById('amount_label').textContent = (amount.num2persian()) +
                                    ' @lang('ui.currency')';
                                document.getElementById('amount').value = formatNumber(amount);
                                document.getElementById('amount_label').style.display = 'block';
                            } else {
                                document.getElementById('amount_label').style.display = 'none';
                            }
                        }

                        setTimeout(function () {
                            amountChanged()
                        }, 1000);

                    </script>

                </div>

                <!-- Description Section -->
                <div class="mb-6 sm:mb-8">
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 sm:mb-3">
                        <div class="flex items-center gap-2">
                            <svg class="w-3 h-3 sm:w-4 sm:h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            @lang('ui.description')
                        </div>
                    </label>
                    <textarea id="description" name="description"
                              wire:model="description"
                              style="min-height: 100px"
                              class="w-full bg-gray-50 dark:bg-gray-700 rounded-xl sm:rounded-2xl border-2 border-gray-200 dark:border-gray-600 focus:border-blue-500 dark:focus:border-blue-500 px-3 sm:px-4 py-3 sm:py-4 text-sm sm:text-base text-gray-800 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 transition-colors duration-200 resize-none"
                              placeholder="@lang('ui.description')"></textarea>
                    @error('description')
                    <div class="mt-2 text-xs sm:text-sm text-rose-500 dark:text-rose-400">{{ $message }}</div>
                    @enderror
                </div>

                <!-- File Upload Section -->
                <div class="mb-6 sm:mb-8">
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 sm:mb-3">
                        <div class="flex items-center gap-2">
                            <svg class="w-3 h-3 sm:w-4 sm:h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                            @lang('wallet.payment_receipt')
                        </div>
                    </label>

                    <!-- Photo Preview -->
                    @if($this->photo_preview)
                        <div class="mb-4 relative">
                            <div class="relative group">
                                @if(strtolower($this->photo->getClientOriginalExtension()) === 'pdf')
                                    <!-- PDF Preview -->
                                    <div class="flex flex-col items-center justify-center w-full h-48 sm:h-64 border-2 border-blue-300 dark:border-blue-600 rounded-xl sm:rounded-2xl bg-blue-50 dark:bg-blue-900/20 p-4">
                                        <svg class="w-16 h-16 sm:w-20 sm:h-20 mb-4 text-blue-500 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                        </svg>
                                        <p class="text-sm sm:text-base font-semibold text-blue-700 dark:text-blue-300 mb-1">{{ $this->photo->getClientOriginalName() }}</p>
                                        <p class="text-xs text-blue-600 dark:text-blue-400">فایل PDF انتخاب شده</p>
                                    </div>
                                @else
                                    <!-- Image Preview -->
                                    <div class="relative w-full rounded-xl sm:rounded-2xl overflow-hidden border-2 border-blue-300 dark:border-blue-600 shadow-lg">
                                        <img src="{{ $this->photo_preview }}"
                                             alt="پیش‌نمایش رسید پرداخت"
                                             class="w-full h-auto max-h-96 sm:max-h-[500px] object-contain bg-gray-50 dark:bg-gray-800">
                                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-colors duration-200"></div>
                                    </div>
                                @endif

                                <!-- Remove Button -->
                                <button type="button"
                                        wire:click="$set('photo', null)"
                                        class="absolute top-2 right-2 sm:top-3 sm:right-3 bg-rose-500 hover:bg-rose-600 text-white rounded-full p-2 sm:p-2.5 shadow-lg transition-all duration-200 hover:scale-110 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                            <p class="mt-2 text-xs sm:text-sm text-center text-gray-600 dark:text-gray-400">
                                <span class="font-medium">{{ $this->photo->getClientOriginalName() }}</span>
                                <span class="mx-1">•</span>
                                <span>{{ number_format($this->photo->getSize() / 1024, 2) }} KB</span>
                            </p>
                        </div>
                    @endif

                    <!-- Upload Area -->
                    <div class="relative">
                        <div class="flex items-center justify-center w-full">
                            <label for="photo"
                                   class="flex flex-col items-center justify-center w-full h-24 sm:h-32 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-xl sm:rounded-2xl cursor-pointer bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors duration-200 @if($this->photo_preview) opacity-50 @endif">
                                <div class="flex flex-col items-center justify-center pt-3 sm:pt-5 pb-4 sm:pb-6">
                                    <svg class="w-6 h-6 sm:w-8 sm:h-8 mb-2 sm:mb-4 text-gray-500 dark:text-gray-400" fill="none"
                                         stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                    </svg>
                                    <p class="mb-1 sm:mb-2 text-xs sm:text-sm text-gray-500 dark:text-gray-400">
                                        <span class="font-semibold">@if($this->photo_preview) تغییر فایل @else کلیک کنید تا فایل را انتخاب کنید @endif</span>
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">PNG, JPG یا PDF (حداکثر
                                        10MB)</p>
                                </div>
                                <input id="photo" type="file" wire:model="photo" class="hidden" accept="image/*,.pdf"/>
                            </label>
                        </div>
                    </div>

                    @error('photo')
                    <div class="mt-2 text-xs sm:text-sm text-rose-500 dark:text-rose-400">{{ $message }}</div>
                    @enderror

                    <!-- Loading Indicator -->
                    <div wire:loading wire:target="photo" class="mt-2 text-center">
                        <div class="inline-flex items-center gap-2 text-sm text-blue-600 dark:text-blue-400">
                            <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>در حال آپلود...</span>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <button wire:click="submit()" wire:loading.class="animate-pulse"
                        class="group relative w-full bg-blue-500 hover:bg-blue-600 text-white font-semibold py-3 sm:py-4 px-4 sm:px-6 rounded-xl sm:rounded-2xl shadow-lg hover:shadow-xl transform hover:scale-[1.02] transition-all duration-300 ease-in-out focus:outline-none focus:ring-4 focus:ring-blue-500/50 dark:focus:ring-blue-400/50">
                    <span class="flex items-center justify-center gap-2 sm:gap-3">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                        <span class="text-sm sm:text-base">@lang('ui.submit_request')</span>
                    </span>
                    <div
                        class="absolute inset-0 bg-white/20 rounded-xl sm:rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </button>
            </div>
        </div>
    </div>
</div>
