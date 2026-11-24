@php
    $mobileLocationEnabled = \App\Helpers\Configs::get('allow_user_to_city_filter', 1);
    $hasSearchResults = count($Sub_Categories_search_result ?? []) + count($Categories_search_result ?? []) + count($Main_categories_search_result ?? []) + count($Ads_search_result ?? []);
    $speechWarningTitle = __('ui.warning');
    $speechUnsupportedText = __('ui.browser_no_speech_support');
    $speechConfirmText = __('ui.confirm');
    $speechErrorTitle = __('ui.error');
    $speechDeniedText = __('ui.microphone_access_denied');
    $speechRecognitionErrorText = __('ui.voice_recognition_error');
    $speechOkText = __('ui.ok');

    $selectedCityIds = array_values(array_filter(explode('|', (string) request()->session()->get('selected_cities', ''))));
    $selectedCountryIds = array_values(array_filter(explode('|', (string) request()->session()->get('selected_country_ids', ''))));

    if (count($selectedCountryIds) === 1) {
        $firstCountryName = \Illuminate\Support\Facades\DB::table('countries')
            ->where('id', $selectedCountryIds[0])
            ->selectRaw('COALESCE(localName, name) as display_name')
            ->value('display_name');
        $mobileCityLabel = $firstCountryName ? ('کل ' . $firstCountryName) : __('categories.all_cities');
    } elseif (count($selectedCountryIds) > 1) {
        $mobileCityLabel = count($selectedCountryIds) . ' کشور - ' . count($selectedCityIds) . ' شهر';
    } elseif (count($selectedCityIds) > 1) {
        $firstCityName = \Illuminate\Support\Facades\DB::table('cities')
            ->where('id', $selectedCityIds[0])
            ->value('name');
        $mobileCityLabel = $firstCityName ? ($firstCityName . ' و ...') : __('categories.all_cities');
    } elseif (count($selectedCityIds) === 1) {
        $firstCityName = \Illuminate\Support\Facades\DB::table('cities')
            ->where('id', $selectedCityIds[0])
            ->value('name');
        $mobileCityLabel = $firstCityName
            ?? Cookie::get('city_name')
            ?? (auth()->check() ? auth()->user()->city_name : null)
            ?? __('categories.all_cities');
    } else {
        $mobileCityLabel = Cookie::get('city_name')
            ?? (auth()->check() ? auth()->user()->city_name : null)
            ?? __('categories.all_cities');
    }
@endphp

<div
    style="z-index: 99 !important; position: relative"
    x-data="{
        transcript: @entangle('keyword'),
        supportsSpeech: 'webkitSpeechRecognition' in window || 'SpeechRecognition' in window,
        isSafari: /^((?!chrome|android).)*safari/i.test(navigator.userAgent),
        isListening: false,
        activeInputId: null,
        modalFrame: { width: 0, height: 0, stroke: 3.2 },
        modalFrameVisible: false,
        modalFrameObserver: null,
        syncInputValue: function () {
            if (!this.activeInputId) {
                return;
            }
            const activeInput = document.getElementById(this.activeInputId);
            if (activeInput) {
                activeInput.value = this.transcript || '';
                activeInput.dispatchEvent(new Event('input', { bubbles: true }));
            }
        },
        focusInput: function (id, delay = 120) {
            this.activeInputId = id;
            this.$nextTick(() => {
                setTimeout(() => {
                    const input = document.getElementById(id);
                    if (!input) {
                        return;
                    }
                    input.focus();
                    const valueLength = input.value ? input.value.length : 0;
                    try {
                        input.setSelectionRange(valueLength, valueLength);
                    } catch (e) {}
                }, delay);
            });
        },
        openMobileSearch: function () {
            this.show_search = true;
            this.show_searchBar = true;
            this.show_profile = false;
            this.focusInput('mobile_search_bar', 160);
        },
        closeMobileSearch: function () {
            this.show_search = false;
            this.show_searchBar = false;
            this.isListening = false;
        },
        openDesktopSearch: function () {
            this.show_search = true;
            this.show_searchBar = true;
            this.show_profile = false;
            this.startModalFrame();
            this.focusInput('desktop_search_bar', 100);
        },
        closeDesktopSearch: function () {
            this.show_search = false;
            this.show_searchBar = false;
            this.isListening = false;
            this.stopModalFrame();
        },
        updateModalFrame: function () {
            const panel = this.$refs.desktopSearchModal;
            if (!panel) {
                return;
            }
            this.modalFrame.width = panel.offsetWidth;
            this.modalFrame.height = panel.offsetHeight;
        },
        startModalFrame: function () {
            this.modalFrameVisible = false;
            this.$nextTick(() => {
                this.updateModalFrame();
                requestAnimationFrame(() => this.updateModalFrame());
                if (window.ResizeObserver && this.$refs.desktopSearchModal) {
                    if (this.modalFrameObserver) {
                        this.modalFrameObserver.disconnect();
                    }
                    this.modalFrameObserver = new ResizeObserver(() => this.updateModalFrame());
                    this.modalFrameObserver.observe(this.$refs.desktopSearchModal);
                }
                requestAnimationFrame(() => {
                    this.modalFrameVisible = true;
                });
                setTimeout(() => {
                    this.modalFrameVisible = false;
                }, 3800);
            });
        },
        stopModalFrame: function () {
            this.modalFrameVisible = false;
            if (this.modalFrameObserver) {
                this.modalFrameObserver.disconnect();
                this.modalFrameObserver = null;
            }
        },
        startSpeechRecognition: function () {
            if (!this.supportsSpeech) {
                swal({
                    title: @js($speechWarningTitle),
                    text: @js($speechUnsupportedText),
                    icon: 'info',
                    button: @js($speechConfirmText),
                });
                return;
            }

            const SpeechRecognition = window.webkitSpeechRecognition || window.SpeechRecognition;
            const recognition = new SpeechRecognition();

            recognition.continuous = true;
            recognition.interimResults = true;
            recognition.lang = 'fa-IR';
            this.isListening = true;

            recognition.onresult = (event) => {
                let interimTranscript = '';
                for (let i = event.resultIndex; i < event.results.length; ++i) {
                    if (event.results[i].isFinal) {
                        this.transcript = event.results[i][0].transcript;
                    } else {
                        interimTranscript += event.results[i][0].transcript;
                    }
                }

                const finalValue = (this.transcript || '') + interimTranscript;
                if (this.activeInputId) {
                    const activeInput = document.getElementById(this.activeInputId);
                    if (activeInput) {
                        activeInput.value = finalValue;
                    }
                }
            };

            recognition.onerror = (event) => {
                this.isListening = false;
                swal({
                    title: @js($speechErrorTitle),
                    text: event.error === 'not-allowed' ? @js($speechDeniedText) : @js($speechRecognitionErrorText),
                    icon: 'error',
                    button: @js($speechOkText),
                });
            };

            recognition.onend = () => {
                this.isListening = false;
                this.$wire.set('keyword', this.transcript);
                this.syncInputValue();
                this.$wire.search();
            };

            recognition.start();
        }
    }"
    @keydown.escape.window="closeDesktopSearch(); closeMobileSearch()"
    x-effect="document.documentElement.classList.toggle('overflow-hidden', !!show_search)"
>
    <div class="font-medium mx-auto text-neutral-950 text-sm"
         :class="show_searchBar ? 'px-2 my-2' : 'block'"
         style="transition-duration: 0.4s"
         :class="show_search ? '' : 'container'"
         x-transition>
        <div class="relative">
            <div
                class="md:hidden w-full h-10 rounded-xl border border-gray-200/80 dark:border-slate-700 bg-slate-100 dark:bg-slate-800 overflow-hidden flex items-center dark:shadow-none"
                dir="ltr">
                @if($mobileLocationEnabled)
                    <button type="button"
                            x-show="show_search === false"
                            @click="window.dispatchEvent(new CustomEvent('open-location-filter-modal'))"
                            class="shrink-0 w-auto max-w-28 h-full p-2 border-r border-slate-300 dark:border-slate-600 inline-flex items-center gap-1 text-xs text-neutral-600 dark:text-neutral-300 hover:text-neutral-900 dark:hover:text-white transition">
                        <svg class="svg transition size-5 inline-block p-0 m-0 text-neutral-500" viewBox="0 0 24 24"
                             fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path opacity="0.4"
                                      d="M20.6191 8.45C19.5691 3.83 15.5391 1.75 11.9991 1.75C11.9991 1.75 11.9991 1.75 11.9891 1.75C8.45912 1.75 4.41912 3.82 3.36912 8.44C2.19912 13.6 5.35912 17.97 8.21912 20.72C9.27912 21.74 10.6391 22.25 11.9991 22.25C13.3591 22.25 14.7191 21.74 15.7691 20.72C18.6291 17.97 21.7891 13.61 20.6191 8.45Z"
                                      fill="CurrentColor"></path>
                                <path
                                    d="M11.9996 13.4602C13.7393 13.4602 15.1496 12.0499 15.1496 10.3102C15.1496 8.57046 13.7393 7.16016 11.9996 7.16016C10.2599 7.16016 8.84961 8.57046 8.84961 10.3102C8.84961 12.0499 10.2599 13.4602 11.9996 13.4602Z"
                                    fill="CurrentColor"></path>
                            </g>
                        </svg>
                        <span
                            class="truncate whitespace-nowrap rtl:[direction:rtl] ltr:[direction:ltr] rtl:text-right ltr:text-left">{{ $mobileCityLabel }}</span>
                    </button>
                @endif

                <button type="button"
                        class="flex-1 min-w-0 h-full px-3 inline-flex items-center gap-2 text-neutral-500"
                        @click="openMobileSearch()">
                    <svg class="size-5 shrink-0 text-neutral-400" viewBox="0 0 24 24" fill="none"
                         xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                        <path
                            d="M15.7955 15.8111L21 21M18 10.5C18 14.6421 14.6421 18 10.5 18C6.35786 18 3 14.6421 3 10.5C3 6.35786 6.35786 3 10.5 3C14.6421 3 18 6.35786 18 10.5Z"
                            stroke="CurrentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"></path>
                    </svg>
                    <span class="truncate text-right flex-1">{{ $keyword ?: __('ui.search') }}</span>
                </button>
            </div>

            <form @submit.prevent wire:submit="query()" class="relative hidden md:block"
                  @keyup.enter="show_search= false , show_searchBar= false">
                <input x-on:click="openDesktopSearch()" x-on:focus="openDesktopSearch()"
                       style="z-index: 99 !important;" id="search_bar"
                       x-model="transcript"
                       readonly
                       :class="show_searchBar ? 'py-2' : ''"
                       type="text" name="q"
                       value="{{ $keyword }}"
                       class="desktop-search-placeholder-center bg-slate-100 border-gray-200/80 md:border-gray-100 h-10 w-full py-0 text-right dark:bg-slate-800 dark:border-slate-700 border md:border-none dark:text-white rounded-xl md:rounded-full text-sm pr-1 dark:shadow-none focus:ring ring-gray-100 dark:ring-slate-700 placeholder:text-neutral-500 placeholder:font-light placeholder:text-sm md:placeholder:text-center md:ps-4 md:pe-8 leading-[2.5rem]"
                       placeholder="@text('ui.search_ad')">
                <button x-show="supportsSpeech && !isSafari"
                        class="speech_search absolute left-1 top-1 text-neutral-500 p-1 rounded-full bg-slate-500/10 md:hidden hidden"
                        type="button"
                        x-on:click="show_search = true"
                        @click="startSpeechRecognition()">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                         stroke="CurrentColor">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <rect x="9" y="3" width="6" height="11" rx="3" stroke="CurrentColor" stroke-width="2"
                                  stroke-linejoin="round"></rect>
                            <path
                                d="M5 11C5 12.8565 5.7375 14.637 7.05025 15.9497C8.36301 17.2625 10.1435 18 12 18C13.8565 18 15.637 17.2625 16.9497 15.9497C18.2625 14.637 19 12.8565 19 11"
                                stroke="CurrentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                            <path d="M12 21V19" stroke="CurrentColor" stroke-width="2" stroke-linecap="round"
                                  stroke-linejoin="round"></path>
                        </g>
                    </svg>
                </button>
            </form>
        </div>

        <template x-teleport="body">
            <div
                x-show="show_search"
                x-cloak
                class="fixed inset-0 z-[10045] hidden md:block"
                style="display: none; z-index: 12000 !important;"
            >
                <div
                    class="absolute inset-0 bg-slate-950/35"
                    x-show="show_search"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    @click="closeDesktopSearch()"
                ></div>

                <div class="absolute inset-x-0 top-6 px-4 md:top-8 lg:top-10">
                    <div
                        class="search-modal-panel relative mx-auto w-full max-w-3xl overflow-hidden rounded-[1.5rem] border border-slate-200/70 bg-white shadow-[0_30px_100px_-52px_rgba(15,23,42,0.85)] ring-1 ring-white/70 backdrop-blur-xl dark:border-slate-700/80 dark:bg-slate-900 dark:ring-white/10"
                        x-ref="desktopSearchModal"
                        x-show="show_search"
                        x-transition:enter="transition ease-out duration-500"
                        x-transition:enter-start="opacity-0 translate-y-8 scale-[0.97]"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        x-transition:leave="transition ease-in duration-250"
                        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                        x-transition:leave-end="opacity-0 translate-y-6 scale-[0.985]"
                        @click.stop
                    >
                        <svg
                            x-show="show_search && modalFrameVisible"
                            x-cloak
                            class="search-modal-frame pointer-events-none absolute inset-0 z-20 h-full w-full overflow-visible rounded-[1.5rem]"
                            :viewBox="`0 0 ${modalFrame.width} ${modalFrame.height}`"
                            preserveAspectRatio="none"
                            aria-hidden="true"
                        >
                            <defs>
                                <linearGradient id="search-modal-frame-gradient" x1="0%" y1="0%" x2="100%" y2="0%">
                                    <stop offset="0%" stop-color="#2563eb"/>
                                    <stop offset="50%" stop-color="#06b6d4"/>
                                    <stop offset="100%" stop-color="#8b5cf6"/>
                                </linearGradient>
                            </defs>
                            <rect
                                class="search-modal-frame-path"
                                :x="modalFrame.stroke / 2"
                                :y="modalFrame.stroke / 2"
                                :width="Math.max(modalFrame.width - modalFrame.stroke, 0)"
                                :height="Math.max(modalFrame.height - modalFrame.stroke, 0)"
                                rx="24"
                                ry="24"
                                pathLength="3600"
                            ></rect>
                        </svg>

                        <div class="relative border-b border-slate-200/70 px-4 pb-4 pt-4 dark:border-slate-700/70">
                            <div class="flex items-center gap-2">
                                <div class="relative flex-1">
                                    <input
                                        id="desktop_search_bar"
                                        type="text"
                                        wire:model.live.debounce.300ms="keyword"
                                        wire:keydown.enter.prevent="query"
                                        x-model="transcript"
                                        class="search-widget-input h-12 w-full rounded-[1rem] border border-slate-200/80 bg-white/90 pe-4 ps-12 text-right text-sm font-normal text-slate-800 shadow-[inset_0_1px_0_rgba(255,255,255,0.8)] transition focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-950/70 dark:text-white dark:focus:border-blue-500/40 dark:focus:ring-blue-500/10"
                                        placeholder="@text('ui.search_ad')"
                                    >
                                    <span
                                        class="pointer-events-none absolute left-3 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-xl bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-300">
                                        <svg wire:loading.remove wire:target="keyword,search,query" class="h-4 w-4"
                                             viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                                            <path
                                                d="M15.7955 15.8111L21 21M18 10.5C18 14.6421 14.6421 18 10.5 18C6.35786 18 3 14.6421 3 10.5C3 6.35786 6.35786 3 10.5 3C14.6421 3 18 6.35786 18 10.5Z"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <span wire:loading.inline-flex wire:target="keyword,search,query"
                                              class="search-input-spinner h-4 w-4 rounded-full border-2 border-slate-300 border-t-blue-500 dark:border-slate-600 dark:border-t-blue-400"></span>
                                    </span>
                                </div>

                                <button
                                    x-show="supportsSpeech && !isSafari"
                                    x-cloak
                                    type="button"
                                    @click="startSpeechRecognition()"
                                    :class="isListening ? 'border-rose-200 bg-rose-50 text-rose-600 dark:border-rose-500/30 dark:bg-rose-500/10 dark:text-rose-300' : 'border-slate-200 bg-white/85 text-slate-600 dark:border-slate-700 dark:bg-slate-950/70 dark:text-slate-300'"
                                    class="relative inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-[1rem] border transition duration-200 hover:border-slate-300 dark:hover:border-slate-600"
                                >
                                    <span :class="isListening ? 'search-widget-ping' : ''"
                                          class="pointer-events-none absolute h-12 w-12 rounded-[1rem]"></span>
                                    <svg class="relative h-5 w-5" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                                        <rect x="9" y="3" width="6" height="11" rx="3" stroke-width="2"
                                              stroke-linejoin="round"></rect>
                                        <path
                                            d="M5 11C5 12.8565 5.7375 14.637 7.05025 15.9497C8.36301 17.2625 10.1435 18 12 18C13.8565 18 15.637 17.2625 16.9497 15.9497C18.2625 14.637 19 12.8565 19 11"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path d="M12 21V19" stroke-width="2" stroke-linecap="round"
                                              stroke-linejoin="round"></path>
                                    </svg>
                                </button>

                                <button
                                    type="button"
                                    class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white/85 text-slate-500 transition duration-200 hover:border-slate-300 hover:text-slate-800 dark:border-slate-700 dark:bg-slate-950/70 dark:text-slate-300 dark:hover:border-slate-600 dark:hover:text-white"
                                    @click="closeDesktopSearch()"
                                >
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7 7L17 17M7 17L17 7" stroke="currentColor" stroke-width="1.8"
                                              stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div
                            class="relative h-[min(32rem,calc(100vh-9rem))] min-h-[20rem] overflow-y-auto px-3 pb-3 pt-3 md:px-4 lg:h-[min(36rem,calc(100vh-11rem))]">
                            <div wire:loading.class="hidden" wire:target="keyword,search,query">
                                @if($hasSearchResults > 0)
                                    <div class="search-results-stage">
                                        @include('livewire.partials.search-results-list', ['searchResultListWrapperClass' => 'mx-auto search-results-wrapper'])
                                    </div>
                                @elseif($keyword)
                                    <div
                                        class="search-empty-state rounded-[1.25rem] border border-slate-200/80 bg-slate-50/90 px-4 py-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                                        <div
                                            class="text-sm font-normal text-slate-500 dark:text-slate-400">@lang('ui.no_result')</div>
                                    </div>
                                @else
                                    <div
                                        class="search-empty-state rounded-[1.25rem] border border-slate-200/80 bg-slate-50/90 px-4 py-6 text-center dark:border-slate-700 dark:bg-slate-800/60">
                                        <div class="text-sm font-normal text-slate-500 dark:text-slate-400">عبارت مورد
                                            نظر را وارد کنید
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <template x-teleport="body">
            <div
                x-show="show_search"
                x-cloak
                class="fixed inset-0 z-[10050] md:hidden"
                style="display: none;"
            >
                <div
                    class="absolute inset-0 bg-slate-950/35"
                    x-show="show_search"
                    x-transition:enter="transition ease-out duration-250"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    @click="closeMobileSearch()"
                ></div>

                <div
                    class="absolute inset-x-0 bottom-0 top-0 overflow-hidden bg-slate-100 dark:bg-slate-950"
                    x-show="show_search"
                    x-transition:enter="transition ease-out duration-450"
                    x-transition:enter-start="opacity-0 translate-y-8"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-250"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 translate-y-6"
                >
                    <div class="relative flex h-full flex-col px-3 pb-3 pt-3">
                        <div class="mx-auto mb-3 h-1.5 w-12 rounded-full bg-slate-300 dark:bg-slate-700"></div>

                        <div
                            class="rounded-[1.25rem] border border-slate-200/80 bg-white/90 p-2.5 shadow-[0_28px_80px_-46px_rgba(15,23,42,0.65)] dark:border-slate-700 dark:bg-slate-900">
                            <div class="flex items-center gap-2">
                                <button
                                    type="button"
                                    @click="closeMobileSearch()"
                                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-slate-500 transition hover:text-slate-800 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-300 dark:hover:text-white"
                                >
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7 7L17 17M7 17L17 7" stroke="currentColor" stroke-width="1.8"
                                              stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>

                                <div class="relative flex-1">
                                    <input
                                        id="mobile_search_bar"
                                        type="text"
                                        wire:model.debounce.300ms="keyword"
                                        wire:keydown.enter.prevent="query"
                                        x-model="transcript"
                                        class="search-widget-input h-11 w-full rounded-[1rem] border border-slate-200/80 bg-slate-50/90 pe-4 ps-11 text-right text-sm font-normal text-slate-800 transition focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:focus:border-blue-500/40 dark:focus:ring-blue-500/10"
                                        placeholder="@text('ui.search_ad')"
                                    >
                                    <span
                                        class="pointer-events-none absolute left-3 top-1/2 flex h-7 w-7 -translate-y-1/2 items-center justify-center rounded-lg bg-slate-100 text-slate-400 dark:bg-slate-800 dark:text-slate-400">
                                        <svg wire:loading.remove wire:target="keyword,search,query" class="h-3.5 w-3.5"
                                             viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                                            <path
                                                d="M15.7955 15.8111L21 21M18 10.5C18 14.6421 14.6421 18 10.5 18C6.35786 18 3 14.6421 3 10.5C3 6.35786 6.35786 3 10.5 3C14.6421 3 18 6.35786 18 10.5Z"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <span wire:loading.inline-flex wire:target="keyword,search,query"
                                              class="search-input-spinner h-3.5 w-3.5 rounded-full border-2 border-slate-300 border-t-blue-500 dark:border-slate-600 dark:border-t-blue-400"></span>
                                    </span>
                                </div>

                                <button
                                    x-show="supportsSpeech && !isSafari"
                                    x-cloak
                                    type="button"
                                    @click="startSpeechRecognition()"
                                    :class="isListening ? 'border-rose-200 bg-rose-50 text-rose-600 dark:border-rose-500/30 dark:bg-rose-500/10 dark:text-rose-300' : 'border-slate-200 bg-slate-50 text-slate-500 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-300'"
                                    class="relative inline-flex h-10 w-10 items-center justify-center rounded-xl border transition"
                                >
                                    <span :class="isListening ? 'search-widget-ping' : ''"
                                          class="pointer-events-none absolute h-10 w-10 rounded-xl"></span>
                                    <svg class="relative h-4 w-4" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                                        <rect x="9" y="3" width="6" height="11" rx="3" stroke-width="2"
                                              stroke-linejoin="round"></rect>
                                        <path
                                            d="M5 11C5 12.8565 5.7375 14.637 7.05025 15.9497C8.36301 17.2625 10.1435 18 12 18C13.8565 18 15.637 17.2625 16.9497 15.9497C18.2625 14.637 19 12.8565 19 11"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path d="M12 21V19" stroke-width="2" stroke-linecap="round"
                                              stroke-linejoin="round"></path>
                                    </svg>
                                </button>
                            </div>

                        </div>

                        <div class="mt-3 flex-1 overflow-y-auto">
                            @if($keyword)
                                <div
                                    wire:loading.flex
                                    wire:target="keyword,search,query"
                                    class="search-loading-panel items-center justify-center rounded-[1.25rem] border border-slate-200/80 bg-white/85 p-6 dark:border-slate-700 dark:bg-slate-900/80"
                                >
                                    <div class="text-center">
                                        <span
                                            class="mx-auto block h-10 w-10 rounded-full border-4 border-blue-100 border-t-blue-600 animate-spin dark:border-slate-700 dark:border-t-blue-400"></span>
                                        <p class="mt-3 text-sm font-normal text-slate-500 dark:text-slate-300">در حال
                                            جستجو...</p>
                                    </div>
                                </div>
                            @endif

                            <div wire:loading.class="hidden" wire:target="keyword,search,query">
                                @if($hasSearchResults > 0)
                                    <div class="search-results-stage pb-4">
                                        @include('livewire.partials.search-results-list', ['searchResultListWrapperClass' => 'search-results-wrapper'])
                                    </div>
                                @elseif($keyword)
                                    <div
                                        class="search-empty-state rounded-[1.25rem] border border-slate-200/80 bg-white/85 px-4 py-6 text-center dark:border-slate-700 dark:bg-slate-900/80">
                                        <div
                                            class="text-sm font-normal text-slate-500 dark:text-slate-400">@lang('ui.no_result')</div>
                                    </div>
                                @else
                                    <div
                                        class="search-empty-state rounded-[1.25rem] border border-slate-200/80 bg-white/85 px-4 py-6 text-center dark:border-slate-700 dark:bg-slate-900/80">
                                        <div class="text-sm font-normal text-slate-500 dark:text-slate-400">عبارت مورد
                                            نظر را وارد کنید
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <script>
        document.addEventListener('livewire:navigated', () => {
            document.documentElement.classList.remove('overflow-hidden');
        });
    </script>

    <style>
        .search-widget-shell {
            --search-accent: #2563eb;
            --search-surface: rgba(255, 255, 255, 0.92);
            --search-surface-dark: rgba(15, 23, 42, 0.9);
        }

        .search-widget-trigger,
        .search-modal-panel,
        .search-loading-panel,
        .search-empty-state,
        .search-results-stage {
            animation: searchWidgetRise 0.55s cubic-bezier(.22, 1, .36, 1);
        }

        .search-widget-input::placeholder {
            color: rgb(100 116 139 / 0.8);
            font-weight: 500;
        }

        .search-widget-ping {
            animation: searchWidgetPulse 1.6s ease-out infinite;
            background: rgba(239, 68, 68, 0.14);
        }

        .search-results-wrapper > * {
            animation: searchWidgetRise 0.45s cubic-bezier(.22, 1, .36, 1);
        }

        .search-input-spinner {
            animation: searchWidgetSpinner 0.85s linear infinite;
        }

        .search-modal-frame {
            opacity: 0;
            filter: drop-shadow(0 0 0 rgba(59, 130, 246, 0));
            animation: searchModalFrameGlow 3700ms ease-in-out forwards;
        }

        .dark .search-modal-frame {
            animation-name: searchModalFrameGlowDark;
        }

        .search-modal-frame-path {
            fill: none;
            stroke: url(#search-modal-frame-gradient);
            stroke-width: 3.2;
            opacity: 0.72;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-dasharray: 70 99999;
            stroke-dashoffset: 0;
            vector-effect: non-scaling-stroke;
            animation: searchModalFrameDraw 3700ms linear forwards;
        }

        .dark .search-modal-frame-path {
            opacity: 1;
        }

        @keyframes searchWidgetRise {
            0% {
                opacity: 0;
                transform: translate3d(0, 18px, 0) scale(0.985);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes searchWidgetPulse {
            0% {
                opacity: 0;
                transform: scale(0.92);
            }
            45% {
                opacity: 1;
            }
            100% {
                opacity: 0;
                transform: scale(1.18);
            }
        }

        @keyframes searchWidgetSpinner {
            to {
                transform: rotate(360deg);
            }
        }

        @keyframes searchModalFrameDraw {
            0% {
                stroke-dasharray: 70 99999;
                stroke-dashoffset: 0;
            }
            22% {
                stroke-dasharray: 420 99999;
                stroke-dashoffset: -792;
            }
            44% {
                stroke-dasharray: 920 99999;
                stroke-dashoffset: -1584;
            }
            66% {
                stroke-dasharray: 1480 99999;
                stroke-dashoffset: -2376;
            }
            78% {
                stroke-dasharray: 2250 99999;
                stroke-dashoffset: -2808;
            }
            92% {
                stroke-dasharray: 3200 99999;
                stroke-dashoffset: -3312;
            }
            100% {
                stroke-dasharray: 3600 0;
                stroke-dashoffset: -3600;
            }
        }

        @keyframes searchModalFrameGlow {
            0% {
                opacity: 0;
                filter: drop-shadow(0 0 0 rgba(59, 130, 246, 0));
            }
            8% {
                opacity: 0.88;
                filter: drop-shadow(0 0 5px rgba(59, 130, 246, 0.16));
            }
            32% {
                opacity: 0.88;
                filter: drop-shadow(0 0 12px rgba(59, 130, 246, 0.26));
            }
            56% {
                opacity: 0.88;
                filter: drop-shadow(0 0 6px rgba(59, 130, 246, 0.14));
            }
            78% {
                opacity: 0.88;
                filter: drop-shadow(0 0 14px rgba(59, 130, 246, 0.28));
            }
            100% {
                opacity: 0;
                filter: drop-shadow(0 0 0 rgba(59, 130, 246, 0));
            }
        }

        @keyframes searchModalFrameGlowDark {
            0% {
                opacity: 0;
                filter: drop-shadow(0 0 0 rgba(59, 130, 246, 0));
            }
            8% {
                opacity: 1;
                filter: drop-shadow(0 0 6px rgba(59, 130, 246, 0.28));
            }
            32% {
                opacity: 1;
                filter: drop-shadow(0 0 16px rgba(59, 130, 246, 0.44));
            }
            56% {
                opacity: 1;
                filter: drop-shadow(0 0 8px rgba(59, 130, 246, 0.24));
            }
            78% {
                opacity: 1;
                filter: drop-shadow(0 0 20px rgba(59, 130, 246, 0.5));
            }
            100% {
                opacity: 0;
                filter: drop-shadow(0 0 0 rgba(59, 130, 246, 0));
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .search-widget-trigger,
            .search-modal-panel,
            .search-loading-panel,
            .search-empty-state,
            .search-results-stage,
            .search-results-wrapper > *,
            .search-widget-ping,
            .search-modal-frame,
            .search-modal-frame-path {
                animation: none !important;
                transition: none !important;
            }
        }

        @media (min-width: 768px) {
            .desktop-search-placeholder-center::placeholder {
                text-align: center;
            }
        }
    </style>
</div>
