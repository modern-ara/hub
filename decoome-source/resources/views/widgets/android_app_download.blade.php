@if(\App\Helpers\Configs::get('android_app_link' , '#') != '#' && \App\Helpers\Tools::isMobile())
    <div
        x-data="{
        showBanner: localStorage.getItem('appBannerDismissed_v2') !== 'true',
        closeBanner() {
            this.showBanner = false;
            localStorage.setItem('appBannerDismissed_v2', 'true');
        }
    }"
        x-show="showBanner"
        x-transition:enter="transition ease-out duration-300 transform"
        x-transition:enter-start="opacity-0 translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200 transform"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-4"
        class="fixed bottom-0 inset-x-0 pb-16 sm:pb-14 z-50"
        style="display: none;">
        <div class="max-w-lg mx-auto px-4 sm:px-6 lg:px-8">
            <div
                class="p-4 rounded-lg bg-white dark:bg-gray-800 shadow-xl flex items-center justify-between flex-wrap gap-y-3 gap-x-4">
                <div class="flex items-center gap-x-3 flex-1 min-w-0">
                    <div class="flex-shrink-0">
                        <svg class="h-10 w-10 text-blue-600 dark:text-text-400" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <p class="text-sm font-medium text-neutral-900 dark:text-neutral-100 truncate">
                        <span class="md:hidden">اپلیکیشن ما را دانلود کنید!</span> <span class="hidden md:inline">با دانلود اپلیکیشن ما، تجربه کاربری بهتری داشته باشید.</span>
                    </p>
                </div>

                <div class="flex items-center gap-x-3 flex-shrink-0 order-last sm:order-none w-full sm:w-auto">
                    <a href="{{ \App\Helpers\Configs::get('android_app_link') }}" target="_blank"
                       class="w-full sm:w-auto flex items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-500 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 dark:focus:ring-offset-gray-800">
                        دانلود اپ
                    </a>
                </div>

                <div class="order-2 sm:order-last flex-shrink-0">
                    <button
                        @click="closeBanner()"
                        type="button"
                        class="-ms-1 flex p-2 rounded-md hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-white dark:focus:ring-gray-600"
                        aria-label="بستن"
                    >
                        <svg class="h-6 w-6 text-neutral-700 dark:text-neutral-300" xmlns="http://www.w3.org/2000/svg"
                             fill="none"
                             viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endif