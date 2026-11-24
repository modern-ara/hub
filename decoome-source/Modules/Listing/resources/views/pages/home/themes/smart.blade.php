<div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto md:p-5">
    <div x-data="{ show_categories : false , search : false, show_searchBar : false }">
        <style>
            select, option {
                font: -moz-pull-down-menu;
            }
        </style>

        <div class="mb-3 overflow-hidden rounded-2xl bg-center bg-cover dark:text-white md:mb-5" wire:ignore.self>
            @if(file_exists(base_path('resources/views/custom/hero.blade.php')))
                @include('custom.hero')
                @if(\App\Helpers\Tools::isMobile())
                    @if(\App\Helpers\Configs::get('mobile_home_slides_count' , 0))
                        @livewire('sliders.home-slider')
                    @endif
                @else
                    @if(\App\Helpers\Configs::get('home_slides_count' , 0))
                        @livewire('sliders.home-slider')
                    @endif
                @endif
            @else
                <div class="rounded-2xl bg-opacity-25">
                    <h1 id="site_name"
                        class="text-balance mb-3 text-center text-2xl font-semibold text-slate-900 dark:text-white md:text-3xl">
                        @configs('site_name')
                        @if($this->city_name)
                            - {{ $this->city_name }}
                        @endif
                    </h1>
                    <h2 id="site_slogan"
                        class="text-center text-lg md:text-xl mb-4 ">{{ App\Helpers\Configs::get('site_slogan') }}</h2>
                    <div class=" font-medium mx-auto text-neutral-950 mt-2">

                        @if(\App\Helpers\Tools::isMobile())
                            @if(\App\Helpers\Configs::get('mobile_home_slides_count' , 0))
                                @livewire('sliders.home-slider')
                            @endif
                        @else
                            @if(\App\Helpers\Configs::get('home_slides_count' , 0))
                                @livewire('sliders.home-slider')
                            @endif
                        @endif
                    </div>
                </div>
            @endif
        </div>

        @php
            $featureBoxItems = json_decode(\App\Helpers\Configs::get('homepage_feature_box', '[]'), true);
        @endphp

        @if(file_exists(base_path('resources/views/custom/featureBox.blade.php')))
            @include('custom.featureBox')
        @elseif(count($featureBoxItems))
            @include('components.featureBoxItems')
        @endif

        @if(\App\Helpers\Configs::get('stories_count' , 0))
            <div x-show="search !== true" class="my-2 md:my-4">
                @livewire('widgets.stories')
            </div>
        @endif


        @if(\App\Helpers\Configs::get('allow_special_ads' , 1) && \App\Helpers\Configs::get('show_special_ads_widget' , 1) && \App\Helpers\Configs::get('special_ads_count' , 0))
            <div class="my-2 md:my-4">
                @livewire('listing::widgets.SpecialAdsWidget')
            </div>
        @endif


        @if(\App\Helpers\Configs::get('Auction_module' , 0))
            <div class="my-2 md:my-4">
                @livewire('auction::widgets.auction-ads-widget', [], key('smart-auction-ads-widget'))
            </div>
        @endif

        <div class="container mx-auto flex flex-col gap-3 md:gap-4">
            @include('listing::pages.home.themes.smart.categories_slider')
        </div>

        @if(\App\Helpers\Configs::get('Blog_module' , 0) && \App\Helpers\Configs::get('show_latest_posts_in_home' , 0))
            <div class="my-2 md:my-4">
                @livewire('listing::widgets.latest-blog-posts', [], key('smart-latest-blog-posts'))
            </div>
        @endif

        <div class="container mx-auto">
            @if(\App\Helpers\Configs::get('home_faq', 0) != 0)
                <div class="dark:bg-slate-900 bg-white mt-4 rounded-2xl p-2 md:p-4">
                    <div class="max-w-5xl mx-auto">
                        <div class="w-full px-2 mx-auto py-12 dark:bg-transparent dark:text-neutral-200">
                            <h3 class="mt-3 lg:px-4 text-xl font-medium md:text-2xl dark:text-neutral-100 text-blue-500">
                                @lang('forms.faq')
                            </h3>
                            <div class="grid mx-auto mt-6 divide-y divide-gray-200 dark:divide-gray-700">

                                @foreach(json_decode(\App\Helpers\Configs::get('home_faq') , true) as $faq)
                                    <details class="group py-4">
                                        <summary
                                            class="flex items-center justify-between font-medium list-none cursor-pointer">
                                <span>
                                    {{ $faq['title'] }}
                                </span>
                                            <span class="transition group-open:rotate-180">
                        <svg fill="none" height="24" shape-rendering="geometricPrecision" stroke="currentColor"
                             stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" viewBox="0 0 24 24"
                             width="24" class="dark:stroke-gray-400">
                            <path d="M6 9l6 6 6-6"></path>
                        </svg>
                    </span>
                                        </summary>
                                        <p class="mt-3 text-neutral-600 group-open:animate-fadeIn dark:text-neutral-300">
                                            {!! nl2br($faq['answer']) !!}
                                        </p>
                                    </details>

                                @endforeach

                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @include('components.ad_to_home_screen')

    <script>
        function getViewedAds() {
            const viewedAds = JSON.parse(localStorage.getItem('viewed_ads')) || [];

            viewedAds.forEach(function (slug) {
                const el = document.querySelector(`#ad-${slug} .viewed-label`);
                if (el) {
                    el.style.display = 'inline';
                }
            });
        }

        function setIosInstallPromptVisible(show) {
            const overlayEl = document.getElementById('ios-install-overlay');
            if (!overlayEl) {
                return;
            }
            if (show) {
                overlayEl.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
                document.documentElement.classList.add('overflow-hidden');
            } else {
                overlayEl.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
                document.documentElement.classList.remove('overflow-hidden');
            }
        }

        function initIosInstallPrompt() {
            const overlayEl = document.getElementById('ios-install-overlay');
            const closeButtons = document.querySelectorAll('[data-ios-install-dismiss]');
            if (!overlayEl || closeButtons.length === 0) {
                return;
            }

            const dismissKey = 'ios_install_prompt_dismissed_at';
            const dismissForDays = 7;
            const ua = navigator.userAgent || '';
            const isIPhone = /iPhone/i.test(ua);
            const isStandalone = ((window.matchMedia && window.matchMedia('(display-mode: standalone)').matches) || window.navigator.standalone === true);

            // Keep overlay at document root so no local stacking context can render above it.
            if (overlayEl.parentElement !== document.body) {
                document.body.appendChild(overlayEl);
            }

            let recentlyDismissed = false;
            try {
                const dismissedAt = parseInt(localStorage.getItem(dismissKey) || '0', 10);
                const daysSinceDismiss = (Date.now() - dismissedAt) / (1000 * 60 * 60 * 24);
                recentlyDismissed = dismissedAt > 0 && daysSinceDismiss < dismissForDays;
            } catch (e) {
                recentlyDismissed = false;
            }

            setIosInstallPromptVisible(isIPhone && !isStandalone && !recentlyDismissed);

            if (overlayEl.dataset.bound !== '1') {
                overlayEl.dataset.bound = '1';
                closeButtons.forEach(function (closeBtn) {
                    closeBtn.addEventListener('click', function () {
                        setIosInstallPromptVisible(false);
                        try {
                            localStorage.setItem(dismissKey, Date.now().toString());
                        } catch (e) {
                        }
                    });
                });
            }
        }

        document.addEventListener('visibilitychange', function () {
            if (document.visibilityState === 'visible') {
                initIosInstallPrompt();
            }
        });

        window.addEventListener('pageshow', function () {
            initIosInstallPrompt();
        });

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function () {
                initIosInstallPrompt();
                setTimeout(initIosInstallPrompt, 250);
            }, {once: true});
        } else {
            initIosInstallPrompt();
            setTimeout(initIosInstallPrompt, 250);
        }

        document.addEventListener('livewire:navigated', function () {
            initIosInstallPrompt();
            setTimeout(initIosInstallPrompt, 100);
        });
    </script>

    <style>
        html {
            scroll-behavior: auto !important;
        }
    </style>

</div>
