<div id="ios-install-overlay"
     class="hidden fixed inset-0 z-[2147483647] bg-white dark:bg-slate-950 overflow-y-auto">
    <div class="min-h-screen max-w-md mx-auto px-4 text-slate-900 dark:text-slate-100 flex flex-col"
         style="padding-top: max(1.4rem, env(safe-area-inset-top)); padding-bottom: max(1.4rem, env(safe-area-inset-bottom));">
        <div class="mt-2">
            @if(\App\Helpers\Configs::get('has_dark_logo'))
                <a href="{{ route('home') }}" wire:navigate.hover>
                    <img
                        src="/storage/photos/logo-v1.png?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid(6))}}"
                        :class="show_searchBar ? 'hidden' : ''"
                        class="mx-auto block dark:hidden md:hidden md:dark:hidden max-h-14 flex-1 logo-mobile"
                        style="max-width: 68%"
                        alt="LOGO">
                </a>

                <a href="{{ route('home') }}" wire:navigate.hover>
                    <img
                        src="/storage/photos/logo-dark.png?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid(6))}}"
                        :class="show_searchBar ? 'hidden md:hidden' : 'dark:block'"
                        class="mx-auto hidden md:hidden md:dark:hidden max-h-14 flex-1 logo-mobile-dark"
                        style="max-width: 68%"
                        alt="LOGO">
                </a>
            @else
                <a href="{{ route('home') }}" wire:navigate.hover><img
                        src="/storage/photos/logo-v1.png?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid(6))}}"
                        :class="show_searchBar ? 'hidden' : ''"
                        class="mx-auto md:hidden max-h-14 flex-1 logo-mobile" style="max-width: 68%"
                        alt="LOGO"></a>
            @endif
        </div>

        <h3 class="text-center text-[22px] leading-[1.6] font-semibold tracking-tight mt-7">
            @lang('install_prompt.title_line_1')
            <br>
            @lang('install_prompt.title_line_2')
        </h3>

        <div
            class="mt-8 rounded-3xl border border-slate-300 dark:border-slate-700 overflow-hidden bg-slate-50 dark:bg-slate-900/85 shadow-sm">
            <div class="px-4 py-4 flex items-center gap-3">
                <div
                    class="w-10 h-10 rounded-xl bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-200 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none"
                         xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                        <path d="M12 15.5V4.5" stroke-width="2" stroke-linecap="round"></path>
                        <path d="M8.5 8L12 4.5L15.5 8" stroke-width="2" stroke-linecap="round"
                              stroke-linejoin="round"></path>
                        <path d="M6 13V17C6 18.1046 6.89543 19 8 19H16C17.1046 19 18 18.1046 18 17V13"
                              stroke-width="2" stroke-linecap="round"></path>
                    </svg>
                </div>
                <p class="text-[16px] leading-[1.9] font-medium">
                    @lang('install_prompt.step_1')
                </p>
            </div>

            <div class="border-t border-slate-200 dark:border-slate-700 px-4 py-4 flex items-center gap-3">
                <div
                    class="w-10 h-10 rounded-xl bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-200 flex items-center justify-center shrink-0 text-3xl leading-none font-medium">
                    +
                </div>
                <p class="text-[16px] leading-[1.9] font-medium">
                    @lang('install_prompt.step_2')
                </p>
            </div>

            <div class="border-t border-slate-200 dark:border-slate-700 px-4 py-4 flex items-center gap-3">
                <div
                    class="min-w-[56px] h-10 px-2 rounded-xl bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-200 flex items-center justify-center shrink-0 text-[18px] leading-none font-semibold">
                    @lang('install_prompt.add')
                </div>
                <p class="text-[16px] leading-[1.9] font-medium">
                    @lang('install_prompt.step_3')
                </p>
            </div>
        </div>

        <button id="ios-install-prompt-close"
                data-ios-install-dismiss
                type="button"
                class="mt-8 w-full rounded-2xl py-3.5 text-[17px] font-medium bg-slate-800 border border-slate-800 text-white hover:bg-slate-900 dark:bg-slate-100 dark:border-slate-100 dark:text-slate-900 dark:hover:bg-white">
            @lang('install_prompt.dismiss')
        </button>
    </div>
</div>

<script>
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
