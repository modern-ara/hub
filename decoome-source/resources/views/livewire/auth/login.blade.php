@php
    $rtlLocales = ['fa', 'ar', 'ur', 'he'];
    $isRtl = in_array(app()->getLocale(), $rtlLocales, true);
    $forwardHoverClass = $isRtl ? 'group-hover:-translate-x-1' : 'group-hover:translate-x-1';
    $forwardLinePath = 'M5 12h14';
    $forwardArrowPath = $isRtl ? 'M11 5l-7 7 7 7' : 'M13 5l7 7-7 7';
    $backArrowPath = $isRtl ? 'M9 5l7 7-7 7' : 'M15 19l-7-7 7-7';
@endphp

<div class="container relative min-h-[100dvh] mx-auto overflow-x-hidden p-3 sm:p-4"
     x-data="{
        activeField: null,
        initialViewportHeight: window.visualViewport?.height ?? window.innerHeight,
        pageScrollLocked: false,
        pageScrollY: 0,
        keyboardLockTimer: null,
        originalBodyStyles: null,
        originalHtmlOverflow: '',
        isKeyboardOpen() {
            const viewportHeight = window.visualViewport?.height ?? window.innerHeight

            return viewportHeight < this.initialViewportHeight - 120
        },
        keepFocusedFieldVisible(behavior = 'auto') {
            const field = this.activeField
            const viewportHeight = window.visualViewport?.height ?? window.innerHeight

            if (!field?.isConnected || !this.isKeyboardOpen()) {
                return
            }

            const fieldBounds = field.getBoundingClientRect()
            const safeOffset = 24

            if (fieldBounds.top < safeOffset || fieldBounds.bottom > viewportHeight - safeOffset) {
                field.scrollIntoView({ block: 'center', behavior })
            }
        },
        lockPageScroll() {
            if (this.pageScrollLocked || !this.isKeyboardOpen()) {
                return
            }

            const body = document.body
            this.pageScrollY = window.scrollY
            this.originalHtmlOverflow = document.documentElement.style.overflow
            this.originalBodyStyles = {
                position: body.style.position,
                top: body.style.top,
                left: body.style.left,
                right: body.style.right,
                width: body.style.width,
                overflow: body.style.overflow,
            }

            document.documentElement.style.overflow = 'hidden'
            body.style.position = 'fixed'
            body.style.top = `-${this.pageScrollY}px`
            body.style.left = '0'
            body.style.right = '0'
            body.style.width = '100%'
            body.style.overflow = 'hidden'
            this.pageScrollLocked = true
        },
        unlockPageScroll() {
            if (!this.pageScrollLocked) {
                return
            }

            const body = document.body
            document.documentElement.style.overflow = this.originalHtmlOverflow
            Object.assign(body.style, this.originalBodyStyles)
            this.pageScrollLocked = false
            window.scrollTo({ top: this.pageScrollY, behavior: 'auto' })
        },
        init() {
            this.syncKeyboardScrollLock = () => {
                if (!this.isKeyboardOpen()) {
                    this.unlockPageScroll()
                    return
                }

                if (this.activeField && !this.pageScrollLocked) {
                    this.keepFocusedFieldVisible()
                    clearTimeout(this.keyboardLockTimer)
                    this.keyboardLockTimer = setTimeout(() => this.lockPageScroll(), 100)
                }
            }

            window.visualViewport?.addEventListener('resize', this.syncKeyboardScrollLock)
        },
        destroy() {
            clearTimeout(this.keyboardLockTimer)
            window.visualViewport?.removeEventListener('resize', this.syncKeyboardScrollLock)
            this.unlockPageScroll()
        }
     }"
     @focusin.window="
        if (window.matchMedia('(max-width: 1023px)').matches && $event.target.matches('input, textarea, select')) {
            activeField = $event.target
            setTimeout(() => {
                keepFocusedFieldVisible('smooth')
                setTimeout(() => lockPageScroll(), 350)
            }, 300)
        }
     ">

    <div class="relative z-10 flex min-h-[calc(100dvh-1.5rem)] items-start justify-center px-0 py-2 sm:min-h-[calc(100dvh-2rem)] sm:items-center sm:px-2 sm:py-8 lg:px-8">
        <div class="w-full">
            <div
                class="relative max-w-5xl mx-auto overflow-hidden border border-slate-200 bg-white rounded-2xl dark:border-slate-800 dark:bg-slate-950">

                <div class="grid lg:grid-cols-[1fr_1.05fr]">
                    <div
                        class="relative hidden min-h-[640px] overflow-hidden border-e border-slate-200 bg-slate-50 lg:flex dark:border-slate-800 dark:bg-slate-900">
                        <div
                            class="absolute inset-8 rounded-[2rem] border border-slate-200 dark:border-slate-800"></div>
                        <div
                            class="absolute -top-24 -start-24 h-72 w-72 rounded-full border border-slate-200 dark:border-slate-800"></div>
                        <div
                            class="absolute bottom-16 end-10 h-40 w-40 rounded-full border border-slate-200 dark:border-slate-800"></div>
                        <div class="absolute start-10 top-14 flex gap-2">
                            <span class="h-3 w-3 rounded-full bg-rose-400"></span>
                            <span class="h-3 w-3 rounded-full bg-amber-400"></span>
                            <span class="h-3 w-3 rounded-full bg-emerald-400"></span>
                        </div>

                        <div
                            class="relative m-auto flex h-[430px] w-[280px] items-center justify-center rounded-[2.6rem] border border-slate-300 bg-white p-3.5 dark:border-slate-700 dark:bg-slate-950">
                            <div class="absolute top-4 h-1.5 w-20 rounded-full bg-slate-200 dark:bg-slate-800"></div>
                            <div
                                class="h-full w-full rounded-[1.8rem] border border-slate-200 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-900">
                                <div class="mt-10 flex justify-center">
                                    <div
                                        class="flex h-20 w-20 items-center justify-center rounded-2xl border border-slate-200 bg-white text-blue-500 dark:border-slate-800 dark:bg-slate-950 dark:text-blue-300">
                                        <svg class="h-9 w-9" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                            <path d="M7 10V8a5 5 0 0 1 10 0v2" stroke="currentColor" stroke-width="1.5"
                                                  stroke-linecap="round"/>
                                            <rect x="5" y="10" width="14" height="10" rx="3" stroke="currentColor"
                                                  stroke-width="1.5"/>
                                            <path d="M12 14v2.5" stroke="currentColor" stroke-width="1.5"
                                                  stroke-linecap="round"/>
                                        </svg>
                                    </div>
                                </div>
                                <div class="mt-10 space-y-3">
                                    <div class="h-3 rounded-full bg-slate-200 dark:bg-slate-800"></div>
                                    <div class="h-3 w-3/4 rounded-full bg-slate-200 dark:bg-slate-800"></div>
                                    <div class="h-3 w-1/2 rounded-full bg-slate-200 dark:bg-slate-800"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="relative px-4 py-5 sm:px-8 sm:py-10 lg:px-10">
                        <div class="flex flex-col items-center gap-3 sm:gap-4">
                            <div
                                class="flex min-h-16 min-w-16 items-center justify-center px-3">
                                @if(\App\Helpers\Configs::get('has_dark_logo' ,0))
                                    <img id="logo-desktop" alt="website-logo"
                                         src="/storage/photos/logo-v1.png?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid(6))}}"
                                         class="block h-9 dark:hidden" wire:ignore>
                                    <img id="logo-desktop" alt="website-logo"
                                         src="/storage/photos/logo-dark.png?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid(6))}}"
                                         class="hidden h-9 dark:block" wire:ignore>
                                @else
                                    <img id="logo-desktop" alt="website-logo"
                                         src="/storage/photos/logo-v1.png?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid(6))}}"
                                         class="h-9" wire:ignore>
                                @endif
                            </div>
                            <div class="space-y-2 text-center">
                                <h2 class="text-xl font-medium text-slate-950 dark:text-white">
                                    @lang('auth.login_register')
                                </h2>
                                @if($mobile_authentication_enabled && $email_authentication_enabled)
                                    <p class="text-sm font-normal leading-6 text-slate-500 dark:text-slate-400">
                                        {{ __('auth.login_page.card_subtitle') }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div class="mt-5 space-y-3 sm:mt-6">
                            @if (session()->has('success'))
                                <div
                                    class="flex items-start gap-3 px-4 py-3 text-sm border rounded-2xl border-emerald-200/70 bg-emerald-50 text-emerald-700 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-200">
                                <span class="mt-0.5 h-5 w-5 text-emerald-500 dark:text-emerald-200">
                                    <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd"
                                                                                       d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.07 7.142a1 1 0 0 1-1.423.006L3.29 8.93a1 1 0 1 1 1.414-1.414l3.519 3.519 6.364-6.364a1 1 0 0 1 1.414-.006z"
                                                                                       clip-rule="evenodd"/></svg>
                                </span>
                                    <span>{{ session('success') }}</span>
                                </div>
                            @endif

                            @if (session()->has('error'))
                                <div
                                    class="flex items-start gap-3 px-4 py-3 text-sm border rounded-2xl border-rose-200/70 bg-rose-50 text-rose-600 dark:border-rose-500/30 dark:bg-rose-500/10 dark:text-rose-200">
                                <span class="mt-0.5 h-5 w-5 text-rose-400 dark:text-rose-200">
                                    <svg viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd"
                                                                                       d="M9 2a1 1 0 0 1 2 0v6a1 1 0 1 1-2 0V2zm.293 12.293a1 1 0 0 1 1.414 1.414l-1.293 1.293a1 1 0 0 1-1.414 0L6.707 15.707a1 1 0 0 1 1.414-1.414L10 16.172l-.707-.879z"
                                                                                       clip-rule="evenodd"/></svg>
                                </span>
                                    <span>{{ session('error') }}</span>
                                </div>
                            @endif

                            @if (session()->has('info'))
                                <div
                                    class="flex items-start gap-3 px-4 py-3 text-sm text-blue-600 border rounded-2xl border-blue-200/70 bg-blue-50 dark:border-blue-500/30 dark:bg-blue-500/10 dark:text-blue-200">
                                <span class="mt-0.5 h-5 w-5 text-blue-400 dark:text-blue-200">
                                    <svg viewBox="0 0 20 20" fill="currentColor"><path
                                            d="M10 3a1.5 1.5 0 0 1 1.118 2.497l-.004.005a1.5 1.5 0 1 1-2.23-1.992A1.5 1.5 0 0 1 10 3zM8.25 8a.75.75 0 0 0 0 1.5H9v4.25a.75.75 0 0 0 1.5 0v-5A.75.75 0 0 0 9.75 8h-1.5z"/></svg>
                                </span>
                                    <span>{{ session('info') }}</span>
                                </div>
                            @endif
                        </div>

                        @if(!$show_password_form && !$is_register && !$show_otp_form)
                            @if($show_tabs)
                                <div
                                    class="mt-6 rounded-2xl border border-slate-200/80 bg-slate-50/80 p-1.5 text-sm font-medium text-slate-500 sm:mt-8 dark:border-white/10 dark:bg-white/5 dark:text-slate-300">
                                    <div class="grid grid-cols-2 gap-1">
                                        @if($mobile_authentication_enabled)
                                            <button type="button"
                                                    wire:click="setLoginType('phone')"
                                                    wire:loading.attr="disabled"
                                                    wire:target="setLoginType"
                                                @class([
                                                    'flex items-center justify-center gap-2 px-4 py-3 transition rounded-xl disabled:cursor-not-allowed disabled:opacity-70',
                                                    'bg-white text-slate-950 dark:bg-slate-950 dark:text-white' => $selected_login_type === 'phone',
                                                    'bg-transparent hover:text-slate-700 dark:hover:text-slate-100' => $selected_login_type !== 'phone',
                                                ])>
                                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none">
                                                    <rect x="7" y="2" width="10" height="20" rx="3"
                                                          stroke="currentColor"
                                                          stroke-width="1.5"></rect>
                                                    <circle cx="12" cy="18" r="1" fill="currentColor"></circle>
                                                </svg>
                                                موبایل
                                            </button>
                                        @endif
                                        @if($email_authentication_enabled)
                                            <button type="button"
                                                    wire:click="setLoginType('email')"
                                                    wire:loading.attr="disabled"
                                                    wire:target="setLoginType"
                                                @class([
                                                    'flex items-center justify-center gap-2 px-4 py-3 transition rounded-xl disabled:cursor-not-allowed disabled:opacity-70',
                                                    'bg-white text-slate-950 dark:bg-slate-950 dark:text-white' => $selected_login_type === 'email',
                                                    'bg-transparent hover:text-slate-700 dark:hover:text-slate-100' => $selected_login_type !== 'email',
                                                ])>
                                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none">
                                                    <path
                                                        d="M3 5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5Z"
                                                        stroke="currentColor" stroke-width="1.5"/>
                                                    <path d="M5 7l7 6 7-6" stroke="currentColor" stroke-width="1.5"
                                                          stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                                ایمیل
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <div
                                class="w-full h-px my-5 sm:my-8 bg-slate-200/70 dark:bg-white/10"></div>

                            <div class="space-y-3">
                                @if($selected_login_type === 'phone' && $mobile_authentication_enabled)
                                    <label for="phone"
                                           class="block text-sm font-medium text-slate-600 dark:text-slate-200">
                                        {{ __('auth.login_page.phone_label') }}
                                    </label>
                                    <input dir="ltr" id="phone" type="tel" maxlength="11" wire:model="phone" required
                                           autofocus
                                           wire:keydown.enter="proceedToPassword"
                                           placeholder="{{ __('auth.login_page.phone_placeholder') }}"
                                        @class([
                                            'w-full rounded-2xl border bg-white px-4 py-3 text-center text-base tracking-[0.2em] text-slate-800 transition focus:outline-none focus:ring placeholder:text-slate-500/70 focus:border-blue-400 focus:ring-blue-200/70 dark:border-white/10 dark:bg-slate-800/70 dark:text-white dark:placeholder:text-slate-300',
                                            'border-slate-200/80 focus:border-blue-500 focus:ring-blue-200/60 dark:border-white/10 dark:focus:border-blue-400 dark:focus:ring-blue-500/30' => !$errors->has('phone'),
                                            'border-rose-400 focus:border-rose-400 focus:ring-rose-200/60 placeholder:text-rose-400/70 dark:border-rose-500/40 dark:focus:border-rose-400 dark:focus:ring-rose-400/30 dark:placeholder:text-rose-300/70' => $errors->has('phone'),
                                        ])>
                                    @error('phone') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                                @elseif($selected_login_type === 'email' && $email_authentication_enabled)
                                    <label for="email"
                                           class="block text-sm font-medium text-slate-600 dark:text-slate-200">
                                        {{ __('auth.login_page.email_label') }}
                                    </label>
                                    <input dir="ltr" id="email" type="email" wire:model="email" required autofocus
                                           wire:keydown.enter="proceedToPassword"
                                           placeholder="{{ __('auth.login_page.email_placeholder') }}"
                                        @class([
                                            'w-full rounded-2xl border bg-white px-4 py-3 text-center text-base text-slate-800 transition focus:outline-none focus:ring placeholder:text-slate-500/70 focus:border-blue-400 focus:ring-blue-200/70 dark:border-white/10 dark:bg-slate-800/70 dark:text-white dark:placeholder:text-slate-300',
                                            'border-slate-200/80 focus:border-blue-500 focus:ring-blue-200/60 dark:border-white/10 dark:focus:border-blue-400 dark:focus:ring-blue-500/30' => !$errors->has('email'),
                                            'border-rose-400 focus:border-rose-400 focus:ring-rose-200/60 placeholder:text-rose-400/70 dark:border-rose-500/40 dark:focus:border-rose-400 dark:focus:ring-rose-400/30 dark:placeholder:text-rose-300/70' => $errors->has('email'),
                                        ])>
                                    @error('email') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                                @endif
                            </div>

                            <button wire:click="proceedToPassword" wire:loading.attr="disabled"
                                    wire:target="proceedToPassword"
                                    class="flex items-center justify-center w-full px-6 py-3 mt-6 text-sm font-medium text-white transition bg-blue-500 group rounded-2xl hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-white disabled:cursor-not-allowed disabled:opacity-70 dark:focus:ring-offset-slate-900">
                            <span class="flex items-center gap-2">
                                {{ __('auth.login_page.continue_button') }}
                                <span class="inline-flex">
                                    <svg wire:loading.remove wire:target="proceedToPassword"
                                         class="w-5 h-5 transition transform {{ $forwardHoverClass }}" fill="none"
                                         stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                         stroke-linejoin="round" viewBox="0 0 24 24">
                                        <path d="{{ $forwardLinePath }}"/>
                                        <path d="{{ $forwardArrowPath }}"/>
                                    </svg>
                                    <span wire:loading wire:target="proceedToPassword" class="inline-flex">
                                        <svg class="w-5 h-5 animate-spin" viewBox="0 0 24 24" fill="none"
                                             aria-hidden="true">
                                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                                    stroke="currentColor" stroke-width="3"></circle>
                                            <path class="opacity-75" d="M4 12a8 8 0 0 1 8-8"
                                                  stroke="currentColor" stroke-width="3"
                                                  stroke-linecap="round"></path>
                                        </svg>
                                        <span class="sr-only">{{ __('ui.loading') }}</span>
                                    </span>
                                </span>
                            </span>
                            </button>

                            @if($google_login_enabled)
                                <div class="mt-4">
                                    <button wire:click="loginWithGoogle" wire:loading.attr="disabled"
                                            wire:target="loginWithGoogle"
                                            class="flex items-center justify-center w-full gap-3 px-4 py-3 text-sm font-medium transition border rounded-2xl border-slate-200/80 bg-white/80 text-slate-600 hover:border-slate-300 hover:bg-white focus:outline-none focus:ring-2 focus:ring-blue-400/50 focus:ring-offset-2 focus:ring-offset-white disabled:cursor-not-allowed dark:border-white/10 dark:bg-white/10 dark:text-slate-200 dark:hover:border-white/20 dark:hover:bg-white/5 dark:focus:ring-blue-500/30 dark:focus:ring-offset-slate-900">
                                    <span class="flex items-center gap-3">
                                        <span class="inline-flex">
                                            <svg wire:loading.remove wire:target="loginWithGoogle"
                                                 class="w-5 h-5" viewBox="0 0 24 24">
                                                <path fill="#4285F4"
                                                      d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                                <path fill="#34A853"
                                                      d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                                <path fill="#FBBC05"
                                                      d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                                <path fill="#EA4335"
                                                      d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                                            </svg>
                                            <span wire:loading wire:target="loginWithGoogle" class="inline-flex">
                                                <svg class="w-5 h-5 animate-spin" viewBox="0 0 24 24" fill="none"
                                                     aria-hidden="true">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                                            stroke="currentColor" stroke-width="3"></circle>
                                                    <path class="opacity-75" d="M4 12a8 8 0 0 1 8-8"
                                                          stroke="currentColor" stroke-width="3"
                                                          stroke-linecap="round"></path>
                                                </svg>
                                                <span class="sr-only">{{ __('ui.loading') }}</span>
                                            </span>
                                        </span>
                                        {{ __('auth.login_page.google_button') }}
                                    </span>
                                    </button>
                                </div>
                            @endif
                        @endif

                        @if($show_password_form)
                            <div class="mt-6">
                                <button wire:click="backToLoginType" wire:loading.attr="disabled"
                                        wire:target="backToLoginType"
                                        class="flex items-center gap-2 text-sm font-medium transition text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200">
                                <span class="flex items-center gap-2">
                                    <span class="inline-flex">
                                        <svg wire:loading.remove wire:target="backToLoginType"
                                             class="w-4 h-4" fill="none" viewBox="0 0 24 24">
                                            <path d="{{ $isRtl ? 'M9 18l6-6-6-6' : 'M15 18l-6-6 6-6' }}"
                                                  stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                  stroke-linejoin="round"/>
                                        </svg>
                                        <span wire:loading wire:target="backToLoginType" class="inline-flex">
                                            <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none"
                                                 aria-hidden="true">
                                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                                        stroke="currentColor" stroke-width="3"></circle>
                                                <path class="opacity-75" d="M4 12a8 8 0 0 1 8-8"
                                                      stroke="currentColor" stroke-width="3"
                                                      stroke-linecap="round"></path>
                                            </svg>
                                            <span class="sr-only">{{ __('ui.loading') }}</span>
                                        </span>
                                    </span>
                                    {{ __('auth.login_page.back_button') }}
                                </span>
                                </button>
                            </div>

                            <div class="mt-6 space-y-3">
                                <label for="password"
                                       class="block text-sm font-medium text-slate-600 dark:text-slate-200">
                                    {{ __('auth.login_page.password_label') }}
                                </label>
                                <input dir="ltr" id="password" type="password" wire:model="password" required autofocus
                                       wire:keydown.enter="loginWithPassword"
                                       placeholder="{{ __('auth.login_page.password_placeholder') }}"
                                    @class([
                                        'w-full rounded-2xl border bg-white/80 px-4 py-3 text-center text-base text-slate-800 transition focus:outline-none focus:ring placeholder:text-slate-400/70 dark:bg-slate-900/60 dark:text-white dark:placeholder:text-slate-500/70',
                                        'border-slate-200/80 focus:border-blue-500 focus:ring-blue-200/60 dark:border-white/10 dark:focus:border-blue-400 dark:focus:ring-blue-500/30' => !$errors->has('password'),
                                        'border-rose-400 focus:border-rose-400 focus:ring-rose-200/60 placeholder:text-rose-400/70 dark:border-rose-500/40 dark:focus:border-rose-400 dark:focus:ring-rose-400/30 dark:placeholder:text-rose-300/70' => $errors->has('password'),
                                    ])>
                                @error('password') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                            </div>

                            <div class="mt-8 space-y-3">
                                <button wire:click="loginWithPassword" wire:loading.attr="disabled"
                                        wire:target="loginWithPassword"
                                        class="flex items-center justify-center w-full px-6 py-3 text-sm font-medium text-white transition bg-blue-500 group rounded-2xl hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-white disabled:cursor-not-allowed disabled:opacity-70 dark:focus:ring-offset-slate-900">
                                <span class="flex items-center gap-2">
                                    {{ __('auth.login_page.login_button') }}
                                    <span class="inline-flex">
                                        <svg wire:loading.remove wire:target="loginWithPassword"
                                             class="w-5 h-5 transition transform {{ $forwardHoverClass }}"
                                             fill="none" stroke="currentColor" stroke-width="1.5"
                                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                            <path d="{{ $forwardLinePath }}"/>
                                            <path d="{{ $forwardArrowPath }}"/>
                                        </svg>
                                        <span wire:loading wire:target="loginWithPassword" class="inline-flex">
                                            <svg class="w-5 h-5 animate-spin" viewBox="0 0 24 24" fill="none"
                                                 aria-hidden="true">
                                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                                        stroke="currentColor" stroke-width="3"></circle>
                                                <path class="opacity-75" d="M4 12a8 8 0 0 1 8-8"
                                                      stroke="currentColor" stroke-width="3"
                                                      stroke-linecap="round"></path>
                                            </svg>
                                            <span class="sr-only">{{ __('ui.loading') }}</span>
                                        </span>
                                    </span>
                                </span>
                                </button>

                                <button wire:click="loginWithOtp" wire:loading.attr="disabled"
                                        wire:target="loginWithOtp"
                                        class="flex items-center justify-center w-full gap-2 px-4 py-3 text-sm font-medium text-blue-600 transition border rounded-2xl border-slate-200/80 bg-white/80 hover:border-blue-300 hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-400/40 focus:ring-offset-2 focus:ring-offset-white disabled:cursor-not-allowed dark:border-white/10 dark:bg-white/5 dark:text-blue-300 dark:hover:border-white/20 dark:hover:bg-white/10 dark:focus:ring-blue-500/30 dark:focus:ring-offset-slate-900">
                                <span class="flex items-center gap-2">
                                    <span class="inline-flex">
                                        <svg wire:loading.remove wire:target="loginWithOtp"
                                             class="w-4 h-4" viewBox="0 0 24 24" fill="none">
                                            <path d="M4 5h16M4 12h16M4 19h10" stroke="currentColor"
                                                  stroke-width="1.5" stroke-linecap="round"
                                                  stroke-linejoin="round"/>
                                        </svg>
                                        <span wire:loading wire:target="loginWithOtp" class="inline-flex">
                                            <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none"
                                                 aria-hidden="true">
                                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                                        stroke="currentColor" stroke-width="3"></circle>
                                                <path class="opacity-75" d="M4 12a8 8 0 0 1 8-8"
                                                      stroke="currentColor" stroke-width="3"
                                                      stroke-linecap="round"></path>
                                            </svg>
                                            <span class="sr-only">{{ __('ui.loading') }}</span>
                                        </span>
                                    </span>
                                    {{ __('auth.login_page.login_with_otp') }}
                                </span>
                                </button>
                            </div>
                        @endif

                        @if($is_register)
                            <div class="mt-6">
                                <button wire:click="backToLoginType" wire:loading.attr="disabled"
                                        wire:target="backToLoginType"
                                        class="flex items-center gap-2 text-sm font-medium transition text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200">
                                <span class="flex items-center gap-2">
                                    <span class="inline-flex">
                                        <svg wire:loading.remove wire:target="backToLoginType"
                                             class="w-4 h-4" fill="none" viewBox="0 0 24 24">
                                            <path d="{{ $isRtl ? 'M9 18l6-6-6-6' : 'M15 18l-6-6 6-6' }}"
                                                  stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                  stroke-linejoin="round"/>
                                        </svg>
                                        <span wire:loading wire:target="backToLoginType" class="inline-flex">
                                            <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none"
                                                 aria-hidden="true">
                                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                                        stroke="currentColor" stroke-width="3"></circle>
                                                <path class="opacity-75" d="M4 12a8 8 0 0 1 8-8"
                                                      stroke="currentColor" stroke-width="3"
                                                      stroke-linecap="round"></path>
                                            </svg>
                                            <span class="sr-only">{{ __('ui.loading') }}</span>
                                        </span>
                                    </span>
                                    {{ __('auth.login_page.back_button') }}
                                </span>
                                </button>
                            </div>

                            <div class="mt-6 space-y-4">
                                <div class="space-y-2">
                                    <label for="full_name"
                                           class="block text-sm font-medium text-slate-600 dark:text-slate-200">
                                        {{ __('auth.login_page.full_name_label') }}
                                    </label>
                                    <input id="full_name" type="text" wire:model="full_name" required autofocus
                                           wire:keydown.enter="register"
                                           placeholder="{{ __('auth.login_page.full_name_label') }}"
                                        @class([
                                        'w-full rounded-2xl border bg-white/80 px-4 py-3 text-center text-base text-slate-800 transition focus:outline-none focus:ring placeholder:text-slate-400/70 dark:bg-slate-900/60 dark:text-white dark:placeholder:text-slate-500/70',
                                            'border-slate-200/80 focus:border-blue-500 focus:ring-blue-200/60 dark:border-white/10 dark:focus:border-blue-400 dark:focus:ring-blue-500/30' => !$errors->has('full_name'),
                                            'border-rose-400 focus:border-rose-400 focus:ring-rose-200/60 placeholder:text-rose-400/70 dark:border-rose-500/40 dark:focus:border-rose-400 dark:focus:ring-rose-400/30 dark:placeholder:text-rose-300/70' => $errors->has('full_name'),
                                        ])>
                                    @error('full_name') <span
                                        class="text-xs text-rose-500">{{ $message }}</span> @enderror
                                </div>

                                @if($selected_login_type === 'phone' && $mobile_authentication_enabled)
                                    <div class="space-y-2">
                                        <label for="phone_register"
                                               class="block text-sm font-medium text-slate-600 dark:text-slate-200">
                                            {{ __('auth.login_page.phone_label') }}
                                        </label>
                                        <input dir="ltr" id="phone_register" type="tel" maxlength="11"
                                               wire:model="phone"
                                               readonly
                                               class="w-full px-4 py-3 text-base tracking-[0.2em] text-center border cursor-not-allowed rounded-2xl border-slate-200/80 bg-slate-100/80 text-slate-600 dark:border-white/10 dark:bg-slate-800/60 dark:text-slate-300">
                                    </div>
                                @elseif($selected_login_type === 'email' && $email_authentication_enabled)
                                    <div class="space-y-2">
                                        <label for="email_register"
                                               class="block text-sm font-medium text-slate-600 dark:text-slate-200">
                                            {{ __('auth.login_page.email_label') }}
                                        </label>
                                        <input dir="ltr" id="email_register" type="email" wire:model="email" readonly
                                               class="w-full px-4 py-3 text-base text-center border cursor-not-allowed rounded-2xl border-slate-200/80 bg-slate-100/80 text-slate-600 dark:border-white/10 dark:bg-slate-800/60 dark:text-slate-300">
                                    </div>

                                    @php
                                        $registerPasswordClasses = 'w-full rounded-2xl border px-4 py-3 text-center text-base text-slate-800 transition focus:outline-none focus:ring placeholder:text-slate-400/70 dark:bg-slate-900/60 dark:text-white dark:placeholder:text-slate-500/70';
                                        if ($errors->has('password')) {
                                            $registerPasswordClasses .= ' border-rose-400 bg-white/80 focus:border-rose-400 focus:ring-rose-200/60 placeholder:text-rose-400/70 dark:border-rose-500/40 dark:focus:border-rose-400 dark:focus:ring-rose-400/30 dark:placeholder:text-rose-300/70';
                                        } else {
                                            $registerPasswordClasses .= ' border-slate-200/80 bg-white/80 focus:border-blue-500 focus:ring-blue-200/60 dark:border-white/10 dark:focus:border-blue-400 dark:focus:ring-blue-500/30';
                                        }
                                    @endphp
                                    <div class="space-y-2">
                                        <label for="password_register"
                                               class="block text-sm font-medium text-slate-600 dark:text-slate-200">
                                            {{ __('auth.login_page.password_label') }}
                                        </label>
                                        <input dir="ltr" id="password_register" type="password" wire:model="password"
                                               required
                                               wire:keydown.enter="register"
                                               placeholder="{{ __('auth.login_page.register_password_placeholder') }}"
                                               class="{{ $registerPasswordClasses }}">
                                        @error('password') <span
                                            class="text-xs text-rose-500">{{ $message }}</span> @enderror
                                    </div>
                                @endif

                                <div
                                    class="flex items-start gap-3 p-3 text-sm border rounded-2xl border-slate-200/80 bg-white/70 text-slate-600 dark:border-white/10 dark:bg-white/5 dark:text-slate-300">
                                    <input id="accept_terms" type="checkbox" wire:model.defer="accept_terms"
                                           class="w-4 h-4 mt-1 text-blue-600 rounded shrink-0 border-slate-300 focus:ring-blue-500 dark:border-slate-600 dark:bg-slate-800 dark:text-blue-400">
                                    <label for="accept_terms" class="leading-6">
                                        {!! __('auth.login_page.accept_terms_html', ['url' => url('/terms')]) !!}
                                    </label>
                                </div>
                                @error('accept_terms') <span
                                    class="text-xs text-rose-500">{{ $message }}</span> @enderror

                                @php
                                    $hasRefInSession = \Illuminate\Support\Facades\Session::has('ref');
                                @endphp

                                @if(!$hasRefInSession && \App\Helpers\Configs::get('allow_invite' , 0))
                                    <div
                                        class="flex items-start gap-3 p-3 text-sm border rounded-2xl border-slate-200/80 bg-white/70 text-slate-600 dark:border-white/10 dark:bg-white/5 dark:text-slate-300">
                                        <input id="show_referral_code" type="checkbox"
                                               wire:model.live="show_referral_code"
                                               class="w-4 h-4 mt-1 text-blue-600 rounded shrink-0 border-slate-300 focus:ring-blue-500 dark:border-slate-600 dark:bg-slate-800 dark:text-blue-400">
                                        <label for="show_referral_code" class="leading-6 cursor-pointer">
                                            @lang('auth.login_page.referral_code_checkbox')
                                        </label>
                                    </div>

                                    @if($show_referral_code)
                                        <div class="space-y-2">
                                            <label for="referral_code_input"
                                                   class="block text-sm font-medium text-slate-600 dark:text-slate-200">
                                                @lang('auth.login_page.referral_code_label')
                                            </label>
                                            <input dir="ltr" id="referral_code_input" type="text"
                                                   wire:model="referral_code_input"
                                                   maxlength="6"
                                                   wire:keydown.enter="register"
                                                   placeholder="@lang('auth.login_page.referral_code_placeholder')"
                                                @class([
                                                    'w-full rounded-2xl border bg-white/80 px-4 py-3 text-center text-base text-slate-800 transition focus:outline-none focus:ring placeholder:text-slate-400/70 dark:bg-slate-900/60 dark:text-white dark:placeholder:text-slate-500/70',
                                                    'border-slate-200/80 focus:border-blue-500 focus:ring-blue-200/60 dark:border-white/10 dark:focus:border-blue-400 dark:focus:ring-blue-500/30' => true,
                                                ])>
                                        </div>
                                    @endif
                                @endif
                            </div>

                            <button wire:click="register" wire:loading.attr="disabled"
                                    wire:target="register"
                                    class="flex items-center justify-center w-full px-6 py-3 mt-8 text-sm font-medium text-white transition bg-blue-500 group rounded-2xl hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-white disabled:cursor-not-allowed disabled:opacity-70 dark:focus:ring-offset-slate-900">
                            <span class="flex items-center gap-2">
                                {{ __('auth.login_page.register_button') }}
                                <span class="inline-flex">
                                    <svg wire:loading.remove wire:target="register"
                                         class="w-5 h-5 transition transform {{ $forwardHoverClass }}" fill="none"
                                         stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                         stroke-linejoin="round" viewBox="0 0 24 24">
                                        <path d="{{ $forwardLinePath }}"/>
                                        <path d="{{ $forwardArrowPath }}"/>
                                    </svg>
                                    <span wire:loading wire:target="register" class="inline-flex">
                                        <svg class="w-5 h-5 animate-spin" viewBox="0 0 24 24" fill="none"
                                             aria-hidden="true">
                                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                                    stroke="currentColor" stroke-width="3"></circle>
                                            <path class="opacity-75" d="M4 12a8 8 0 0 1 8-8"
                                                  stroke="currentColor" stroke-width="3"
                                                  stroke-linecap="round"></path>
                                        </svg>
                                        <span class="sr-only">{{ __('ui.loading') }}</span>
                                    </span>
                                </span>
                            </span>
                            </button>
                        @endif

                        @if($show_otp_form)
                            @php
                                $otpInputClasses = 'w-full rounded-2xl border border-slate-200/80 bg-white/80 px-4 py-3 text-center text-xl tracking-[0.35rem] text-slate-800 transition focus:outline-none focus:ring placeholder:text-slate-400/70 dark:border-white/10 dark:bg-slate-900/60 dark:text-white dark:placeholder:text-slate-500/70';
                                if ($errors->has('otp_code')) {
                                    $otpInputClasses = str_replace('border-slate-200/80', 'border-rose-400', $otpInputClasses);
                                    $otpInputClasses .= ' focus:border-rose-400 focus:ring-rose-200/60 placeholder:text-rose-400/70 dark:border-rose-500/40 dark:focus:border-rose-400 dark:focus:ring-rose-400/30 dark:placeholder:text-rose-300/70';
                                } else {
                                    $otpInputClasses .= ' focus:border-blue-500 focus:ring-blue-200/60 dark:focus:border-blue-400 dark:focus:ring-blue-500/30';
                                }

                                $otpRemainingSeconds = 0;
                                $otpLastSentAt = \Illuminate\Support\Facades\Session::get('otp_last_sent_at');
                                if ($otpLastSentAt) {
                                    $currentCount = \Illuminate\Support\Facades\Session::get('otp_resend_count', $otp_resend_count);
                                    $delayIndex = min($currentCount, count($otp_resend_delays) - 1);
                                    $delaySeconds = $otp_resend_delays[$delayIndex] ?? 0;
                                    if ($delaySeconds > 0) {
                                        $nextAvailableAt = \Carbon\Carbon::parse($otpLastSentAt)->addSeconds($delaySeconds);
                                        if (now()->lt($nextAvailableAt)) {
                                            $otpRemainingSeconds = now()->diffInSeconds($nextAvailableAt);
                                        }
                                    }
                                }
                            @endphp
                            <div x-data="otpCountdown(@js($otpRemainingSeconds))" x-init="init()" x-cloak
                                 class="mt-6 space-y-5">
                                <button wire:click="backToLoginType" wire:loading.attr="disabled"
                                        wire:target="backToLoginType"
                                        class="flex items-center gap-2 text-sm font-medium transition text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200">
                                <span class="flex items-center gap-2">
                                    <span class="inline-flex">
                                        <svg wire:loading.remove wire:target="backToLoginType"
                                             class="w-4 h-4" fill="none" viewBox="0 0 24 24">
                                            <path d="{{ $isRtl ? 'M9 18l6-6-6-6' : 'M15 18l-6-6 6-6' }}"
                                                  stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                  stroke-linejoin="round"/>
                                        </svg>
                                        <span wire:loading wire:target="backToLoginType" class="inline-flex">
                                            <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none"
                                                 aria-hidden="true">
                                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                                        stroke="currentColor" stroke-width="3"></circle>
                                                <path class="opacity-75" d="M4 12a8 8 0 0 1 8-8"
                                                      stroke="currentColor" stroke-width="3"
                                                      stroke-linecap="round"></path>
                                            </svg>
                                            <span class="sr-only">{{ __('ui.loading') }}</span>
                                        </span>
                                    </span>
                                    {{ __('auth.login_page.back_button') }}
                                </span>
                                </button>

                                <div class="space-y-2">
                                    <label for="otp_code"
                                           class="block text-sm font-medium text-slate-600 dark:text-slate-200">
                                        {{ __('auth.login_page.otp_label') }}
                                    </label>
                                    <input dir="ltr" id="otp_code" type="tel" inputmode="numeric" autocomplete="one-time-code"
                                           maxlength="6" wire:model.live="otp_code"
                                           @if(\Illuminate\Support\Facades\Session::get('otp_type') === 'phone') data-auto-verify-otp @endif
                                           @if(\Illuminate\Support\Facades\Session::get('otp_type') === 'phone' && \Illuminate\Support\Facades\Session::get('otp_last_channel') === 'sms') data-webotp-input @endif
                                           required
                                           autofocus
                                           wire:keydown.enter="verifyOtp"
                                           class="{{ $otpInputClasses }}"
                                           placeholder="{{ __('auth.login_page.otp_placeholder') }}">
                                    @error('otp_code') <span
                                        class="text-xs text-rose-500">{{ $message }}</span> @enderror
                                </div>

                                <button wire:click="verifyOtp" wire:loading.attr="disabled"
                                        wire:target="verifyOtp"
                                        @if(\Illuminate\Support\Facades\Session::get('otp_type') === 'phone') data-auto-verify-otp-button @endif
                                        aria-label="{{ __('auth.login_page.verify_code_button') }}"
                                        class="flex items-center justify-center w-full px-6 py-3 text-sm font-medium text-white transition bg-blue-500 group rounded-2xl hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-white disabled:cursor-not-allowed disabled:opacity-70 dark:focus:ring-offset-slate-900">
                                <span class="flex items-center gap-2">
                                    {{ __('auth.login_page.verify_code_button') }}
                                    <span class="inline-flex">
                                        <svg wire:loading.remove wire:target="verifyOtp"
                                             class="w-5 h-5 transition transform {{ $forwardHoverClass }}"
                                             fill="none" stroke="currentColor" stroke-width="1.5"
                                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                            <path d="{{ $forwardLinePath }}"/>
                                            <path d="{{ $forwardArrowPath }}"/>
                                        </svg>
                                        <span wire:loading wire:target="verifyOtp" class="inline-flex">
                                            <svg class="w-5 h-5 animate-spin" viewBox="0 0 24 24" fill="none"
                                                 aria-hidden="true">
                                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                                        stroke="currentColor" stroke-width="3"></circle>
                                                <path class="opacity-75" d="M4 12a8 8 0 0 1 8-8"
                                                      stroke="currentColor" stroke-width="3"
                                                      stroke-linecap="round"></path>
                                            </svg>
                                            <span class="sr-only">{{ __('ui.loading') }}</span>
                                        </span>
                                    </span>
                                </span>
                                </button>

                                @if($otp_resend_count >= $max_resend_attempts)
                                    <button disabled
                                            class="flex items-center justify-center w-full gap-2 px-4 py-3 text-sm font-medium border rounded-2xl border-slate-200/80 bg-slate-100/80 text-slate-400 dark:border-white/10 dark:bg-white/5 dark:text-slate-500">
                                        {{ __('auth.login_page.resend_disabled', ['count' => $otp_resend_count, 'max' => $max_resend_attempts]) }}
                                    </button>
                                @else
                                    <button wire:click="resendOtp" wire:loading.attr="disabled"
                                            wire:target="resendOtp"
                                            x-bind:disabled="remaining > 0"
                                            :class="remaining > 0 ? 'text-slate-400 border-slate-200 bg-slate-100 cursor-not-allowed dark:border-white/5 dark:bg-white/5 dark:text-slate-500' : 'text-blue-600 border-blue-200 bg-white hover:bg-blue-100 dark:border-blue-500/30 dark:bg-blue-500/10 dark:text-blue-300 dark:hover:bg-blue-500/20'"
                                            class="flex items-center justify-center w-full gap-2 px-4 py-3 text-sm font-medium transition border rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-400/40 focus:ring-offset-2 focus:ring-offset-white dark:focus:ring-blue-500/30 dark:focus:ring-offset-slate-900 disabled:cursor-not-allowed">
                                    <span wire:loading wire:target="resendOtp" class="inline-flex">
                                        <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none"
                                             aria-hidden="true">
                                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                                    stroke="currentColor" stroke-width="3"></circle>
                                            <path class="opacity-75" d="M4 12a8 8 0 0 1 8-8"
                                                  stroke="currentColor" stroke-width="3"
                                                  stroke-linecap="round"></path>
                                        </svg>
                                        <span class="sr-only">{{ __('ui.loading') }}</span>
                                    </span>
                                        <span>
                                        <span x-show="remaining <= 0">
                                            @if(\Illuminate\Support\Facades\Session::get('otp_type') === 'phone' && \Illuminate\Support\Facades\Session::get('otp_sms_fallback_pending', false))
                                                {{ __('auth.login_page.resend_sms_button') }}
                                            @else
                                                {{ __('auth.login_page.resend_button', ['count' => $otp_resend_count, 'max' => $max_resend_attempts]) }}
                                            @endif
                                        </span>
                                        <span x-show="remaining > 0">
                                            {{ __('auth.login_page.resend_wait_prefix') }} <span
                                                x-text="formattedTime()"></span>
                                        </span>
                                    </span>
                                    </button>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @once
        <script>
            function registerOtpCountdownComponent() {
                if (!window.Alpine || !window.Alpine.data) {
                    return;
                }
                if (window.__otpCountdownRegistered) {
                    return;
                }
                window.__otpCountdownRegistered = true;
                window.Alpine.data('otpCountdown', (initialSeconds) => ({
                    remaining: (() => {
                        const parsed = parseInt(initialSeconds ?? 0, 10);
                        return Number.isFinite(parsed) ? parsed : 0;
                    })(),
                    timer: null,
                    init() {
                        if (this.remaining > 0) {
                            this.start();
                        }

                        if (this.$wire) {
                            this.$wire.on('otpCooldownStarted', ({seconds}) => {
                                this.reset(seconds ?? 0);
                            });

                            this.$wire.on('otpCooldownReset', () => {
                                this.reset(0);
                            });
                        }
                    },
                    start() {
                        clearInterval(this.timer);
                        this.timer = setInterval(() => {
                            if (this.remaining > 0) {
                                this.remaining--;
                            } else {
                                clearInterval(this.timer);
                            }
                        }, 1000);
                    },
                    reset(seconds) {
                        clearInterval(this.timer);
                        const parsed = parseInt(seconds ?? 0, 10);
                        this.remaining = Number.isFinite(parsed) ? parsed : 0;
                        if (this.remaining > 0) {
                            this.start();
                        }
                    },
                    formattedTime() {
                        if (this.remaining <= 0) {
                            return '0 ' + '{{ __("auth.time.seconds") }}';
                        }
                        const minutes = Math.floor(this.remaining / 60);
                        const seconds = this.remaining % 60;
                        const parts = [];
                        if (minutes > 0) {
                            parts.push(minutes + ' ' + '{{ __("auth.time.minutes") }}');
                        }
                        if (seconds > 0) {
                            parts.push(seconds + ' ' + '{{ __("auth.time.seconds") }}');
                        }
                        return parts.join(' {{ __("auth.time.and") }} ');
                    }
                }));
            }

            document.addEventListener('alpine:init', registerOtpCountdownComponent);
            document.addEventListener('livewire:navigated', registerOtpCountdownComponent);
            registerOtpCountdownComponent();

            function initializeWebOtp() {
                if (!('OTPCredential' in window) || !navigator.credentials?.get) {
                    return;
                }

                const input = document.querySelector('#otp_code[data-webotp-input]');
                const state = window.__webOtpState || {};

                if (!input || state.input === input) {
                    return;
                }

                state.controller?.abort();
                state.input = input;
                state.controller = new AbortController();
                window.__webOtpState = state;

                navigator.credentials.get({
                    otp: {transport: ['sms']},
                    signal: state.controller.signal,
                }).then((credential) => {
                    const code = String(credential?.code ?? '').replace(/\D/g, '');

                    if (state.input !== input || !input.isConnected || code.length !== 6) {
                        return;
                    }

                    input.value = code;
                    input.dispatchEvent(new Event('input', {bubbles: true}));
                    input.dispatchEvent(new Event('change', {bubbles: true}));
                    input.focus();
                }).catch((error) => {
                    if (error?.name !== 'AbortError') {
                        console.debug('WebOTP is unavailable.', error);
                    }
                });
            }

            function registerWebOtp() {
                initializeWebOtp();

                if (window.__webOtpObserver) {
                    return;
                }

                window.__webOtpObserver = new MutationObserver(initializeWebOtp);
                window.__webOtpObserver.observe(document.body, {childList: true, subtree: true});
            }

            document.addEventListener('DOMContentLoaded', registerWebOtp, {once: true});
            document.addEventListener('livewire:navigated', registerWebOtp);
            registerWebOtp();

            function autoVerifyPhoneOtp(event) {
                const input = event.target.closest('#otp_code[data-auto-verify-otp]');
                const code = input?.value.replace(/\D/g, '');

                if (code?.length !== 6) {
                    delete input?.dataset.autoVerifying;
                    return;
                }

                if (input.dataset.autoVerifying) {
                    return;
                }

                input.dataset.autoVerifying = 'true';

                setTimeout(() => {
                    if (input.isConnected && input.value.replace(/\D/g, '').length === 6) {
                        input.closest('[x-data]')?.querySelector('[data-auto-verify-otp-button]')?.click();
                    }
                }, 350);
            }

            document.addEventListener('input', autoVerifyPhoneOtp);
        </script>
    @endonce

    <script>
        document.querySelector('#side_login').classList.add('bg-slate-200', 'dark:bg-gray-800');
        document.querySelector('#side_login').classList.remove('hover:bg-slate-200', 'dark:hover:bg-gray-800');
        document.querySelector('#side_login svg').classList.remove('text-[#6574b3]');
    </script>
</div>
