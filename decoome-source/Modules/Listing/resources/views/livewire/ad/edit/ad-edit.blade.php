<div class="container mx-auto">
    <script>
        document.querySelector('#side_adslist').classList.add('bg-slate-200', 'dark:bg-gray-800');
        document.querySelector('#side_adslist').classList.remove('hover:bg-slate-200', 'dark:hover:bg-gray-800');
        document.querySelector('#side_adslist svg').classList.remove('text-[#6574b3]');
    </script>


    @push('scripts')
        <script
            src="/assets/js/venobox.min.js?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid()) }}"></script>
        @if((\App\Helpers\Configs::get('advance_editor_for_admin' , 0) && auth()->user()->is_admin()) || \App\Helpers\Configs::get('advance_editor' , 0))
            @if(\App\Helpers\Configs::get('use_cdn_for_assets' , 0))
                <script
                    src="https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/tinymce.min.js"></script>
                <script src="https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/langs/fa.js"></script>
            @else
                <script
                    src="/assets/vendor/tinymce/tinymce.min.js"></script>
                <script src="/assets/vendor/tinymce/langs/fa.js"></script>
            @endif
        @endif
    @endpush

    @php
        $base_url = \App\Helpers\Configs::get('use_ftp', 0)
            ? rtrim((string) \App\Helpers\Configs::get('FTP_BASE_URL', ''), '/')
            : null;
        $maxImagesCount = auth()->user()->has_subscription
            ? (int) \App\Helpers\Configs::get('vip_users_ad_images_max_count', 8)
            : (int) \App\Helpers\Configs::get('ad_images_max_count', 8);

        if (\App\Helpers\Configs::get('VIPADS_module', 0) && (int) $ad->tier > 0) {
            $planMaxImagesCount = \Modules\VIPADS\App\Models\VipAdsPlan::query()
                ->where('tier', (int) $ad->tier)
                ->max('image_count');

            if (is_numeric($planMaxImagesCount)) {
                $maxImagesCount = max(0, (int) $planMaxImagesCount);
            }
        }
    @endphp

    @if(auth()->user()->is_admin() && $report_count > 0)
        <div
            class="mb-6 overflow-hidden rounded-2xl border border-rose-200 bg-rose-50 shadow-sm dark:border-rose-900 dark:bg-rose-950/30"
            role="alert">
            <div class="flex items-center gap-3 border-b border-rose-200 px-5 py-4 dark:border-rose-900">
                <div
                    class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-rose-600 text-lg font-bold text-white">
                    !
                </div>
                <p class="text-base font-bold text-rose-800 dark:text-rose-300">
                    هشدار، این آگهی دارای {{ $report_count }} عدد گزارش تخلف بررسی‌نشده دارد!
                </p>
            </div>
            <div class="grid gap-3 px-5 py-4 text-sm sm:grid-cols-2">
                <div class="rounded-xl bg-white/70 px-4 py-3 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300">
                    تعداد کل گزارش‌های بررسی‌نشده: <span class="font-bold">{{ $report_count }} عدد</span>
                </div>
                <div class="rounded-xl bg-white/70 px-4 py-3 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300">
                    تعداد کل گزارش‌ها: <span class="font-bold">{{ $total_report_count }} عدد</span>
                </div>
            </div>
        </div>
    @endif

    @if($referrer_url)
        <div class="mb-6">
            <a href="{{ $referrer_url }}"
               wire:navigate
               class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg shadow-sm">
                <div class="flex items-center justify-center w-6 h-6 rounded-md bg-slate-100 dark:bg-slate-700">
                    <svg
                        class="w-4 h-4 text-slate-500 dark:text-slate-300 rtl:rotate-180"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2.5"
                              d="M15 19l-7-7 7-7"/>
                    </svg>
                </div>
                <span>@lang('ui.back')</span>
            </a>
        </div>
    @endif

    @if($ad->status == 'rejected')
        <div class="mb-6 overflow-hidden bg-white border-l-4  dark:bg-slate-900 border-rose-600 rounded-2xl">
            <div class="p-5">
                <div class="flex items-start gap-4">
                    <!-- Warning Icon -->
                    <div class="flex-shrink-0">
                        <div class="p-3 bg-rose-100 dark:bg-rose-900/30 rounded-xl">
                            <svg class="size-7 text-rose-600 dark:text-rose-400" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M18.3281 5.67L6.58813 17.41C6.14813 17.85 5.40813 17.79 5.04813 17.27C3.80813 15.46 3.07812 13.32 3.07812 11.12V6.73C3.07812 5.91 3.69813 4.98 4.45813 4.67L10.0281 2.39C11.2881 1.87 12.6881 1.87 13.9481 2.39L17.9981 4.04C18.6581 4.31 18.8281 5.17 18.3281 5.67Z"
                                        stroke="currentColor" stroke-width="1.5"/>
                                    <path
                                        d="M19.27 7.04159C19.92 6.49159 20.91 6.96159 20.91 7.81159V11.1216C20.91 16.0116 17.36 20.5916 12.51 21.9316C12.18 22.0216 11.82 22.0216 11.48 21.9316C10.06 21.5316 8.74001 20.8616 7.61001 19.9816C7.13001 19.6116 7.08001 18.9116 7.50001 18.4816C9.68001 16.2516 16.06 9.75159 19.27 7.04159Z"
                                        stroke="currentColor" stroke-width="1.5"/>
                                </g>
                            </svg>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="flex-1 space-y-3">
                        <div>
                            <h3 class="mb-1 text-lg font-semibold text-rose-800 dark:text-rose-300">
                                @lang('adManagement.ad_rejected_message')
                            </h3>
                            <p class="text-sm text-rose-700 dark:text-rose-400">
                                @lang('adManagement.ad_rejected_by_admin')
                            </p>
                        </div>

                        @if($reject_reason)
                            <div
                                class="p-4 mt-4 border bg-rose-50 dark:bg-rose-900/20 border-rose-200 dark:border-rose-800 rounded-xl">
                                <div class="flex items-start gap-2 mb-2">
                                    <svg class="size-5 text-rose-600 dark:text-rose-400 mt-0.5 flex-shrink-0"
                                         viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <h4 class="text-sm font-medium text-rose-800 dark:text-rose-300">
                                        @lang('adManagement.rejection_reason_label')
                                    </h4>
                                </div>
                                <p class="text-sm leading-relaxed text-rose-700 dark:text-rose-400">
                                    {{ $reject_reason }}
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- ---IMAGES--- -->
    <div class="w-full max-w-full mb-6 rounded-2xl">
        <div
            class="overflow-hidden bg-white border  dark:bg-slate-900 rounded-2xl border-slate-200 dark:border-slate-700">
            <!-- Images Section Header -->
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-blue-100 dark:bg-blue-900/30 rounded-xl">
                        <svg class="text-blue-600 size-6 dark:text-blue-400" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor">
                            <path
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-slate-800 dark:text-slate-100">@lang('adManagement.image_management_title')</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400">@lang('adManagement.image_management_subtitle')</p>
                    </div>
                </div>
            </div>

            <div class="p-6">
                <div class="flex flex-wrap justify-center max-w-full text-center" wire:loading.class="blur-sm"
                     wire:target="get_content">
                    <div class="w-full space-y-4 rounded-2xl">
                        <!-- Images Component -->
                        <div class="mb-6">
                            @livewire('listing::Ad\DashboardEditAdImages' , ['ad' => $ad])
                        </div>

                        {{-- Uploaded Video Section (Local) --}}
                        @php
                            $videoMethod = \App\Helpers\Configs::get('video_method', 'local');
                            // Support old values for backward compatibility
                            if ($videoMethod == '1') $videoMethod = 'local';
                            $vipAdsModuleEnabled = (bool) \App\Helpers\Configs::get('VIPADS_module', 0);
                            $vipadsVideoAllowed = ! $vipAdsModuleEnabled;

                            if ($vipAdsModuleEnabled && class_exists(\Modules\VIPADS\App\Models\VipAdsPlan::class)) {
                                $plan = \Modules\VIPADS\App\Models\VipAdsPlan::query()
                                    ->where('tier', (int) $ad->tier)
                                    ->orderBy('id')
                                    ->first();

                                $vipadsVideoAllowed = $plan && (int) ($plan->allow_video ?? 0) === 1;
                            }
                        @endphp
                        @if($videoMethod == 'local' && $vipadsVideoAllowed)
                            @php
                                $ad->load('videos');
                                $uploadedVideo = $ad->videos()->first();
                            @endphp
                            <div class="relative mb-6">
                                <div class="flex items-center gap-2 mb-3">
                                    <svg class="size-5 text-slate-600 dark:text-slate-400" fill="none"
                                         stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                    </svg>
                                    <span
                                        class="text-sm font-medium text-slate-700 dark:text-slate-300">@lang('ads.upload_video')</span>
                                </div>

                                @if($uploadedVideo)
                                    <div
                                        class="mb-4 overflow-hidden transition-all duration-300 bg-white border border-gray-200 rounded-xl  dark:bg-gray-800 dark:border-gray-700 hover:shadow-xl">
                                        <div class="relative group">
                                            <div class="bg-gradient-to-br from-gray-900 to-gray-800"
                                                 style="max-height: 300px;">
                                                <video class="w-full h-auto max-h-[300px] object-contain" controls
                                                       preload="metadata">
                                                    <source src="{{ $base_url . '/storage/' . $uploadedVideo->path }}"
                                                            type="video/mp4">
                                                    @lang('ads.video_not_supported')
                                                </video>
                                            </div>
                                            <div
                                                class="absolute top-4 left-4 px-3 py-1 bg-black/70 backdrop-blur-sm text-white text-xs font-medium rounded-full">
                                                @lang('ads.video_uploaded')
                                            </div>
                                            <div class="absolute top-4 right-4">
                                                <button onclick="deleteUploadedVideo({{ $uploadedVideo->id }})"
                                                        class="p-2 bg-rose-500/90 backdrop-blur-sm text-white rounded-lg hover:bg-rose-600 transition-all duration-200  hover:shadow-xl"
                                                        title="@lang('ui.delete')">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              stroke-width="2"
                                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                                            <p class="text-sm font-medium text-gray-700 dark:text-gray-300 truncate">
                                                {{ basename($uploadedVideo->path) }}
                                            </p>
                                        </div>
                                    </div>
                                @else
                                    <div
                                        class="relative overflow-hidden transition-all duration-300 bg-white border-2 border-dashed border-blue-300 rounded-xl dark:bg-gray-800 dark:border-blue-700 hover:border-blue-400 hover:bg-blue-50/50 dark:hover:bg-blue-900/20"
                                        id="video-upload-area-edit">
                                        <input type="file"
                                               id="video-file-input-edit"
                                               accept="video/mp4,video/mov,video/avi,video/webm"
                                               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                               onchange="uploadVideoFileEdit(this)">
                                        <div class="flex flex-col items-center justify-center p-12 text-center"
                                             id="video-upload-content-edit">
                                            <div class="mb-4 p-4 bg-blue-100 rounded-full dark:bg-blue-800">
                                                <svg class="w-12 h-12 text-blue-600 dark:text-blue-400" fill="none"
                                                     stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                            <h4 class="mb-2 text-lg font-semibold text-gray-800 dark:text-white">@lang('ads.click_here_to_upload_video')</h4>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">@lang('ads.video_formats')
                                                : MP4, MOV, AVI, WebM</p>
                                            <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">@lang('ads.max_size')
                                                : 100MB</p>
                                        </div>
                                        {{-- Progress Bar (hidden by default) --}}
                                        <div id="video-upload-progress-edit"
                                             class="hidden flex flex-col items-center justify-center p-12 text-center">
                                            <div class="mb-4 p-4 bg-blue-100 rounded-full dark:bg-blue-800">
                                                <svg class="w-12 h-12 text-blue-600 dark:text-blue-400 animate-spin"
                                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                                </svg>
                                            </div>
                                            <h4 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white">@lang('ads.uploading_video')</h4>
                                            <div class="w-full max-w-md">
                                                <div
                                                    class="flex justify-between mb-2 text-sm text-gray-600 dark:text-gray-400">
                                                    <span id="video-upload-percent-edit">0%</span>
                                                    <span id="video-upload-size-edit">0 MB / 0 MB</span>
                                                </div>
                                                <div
                                                    class="w-full bg-gray-200 rounded-full h-3 dark:bg-gray-700 overflow-hidden">
                                                    <div id="video-progress-bar-edit"
                                                         class="bg-blue-600 h-3 rounded-full transition-all duration-300 ease-out"
                                                         style="width: 0%"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ad Information Form -->
    <div
        class="mb-6 overflow-hidden bg-white border  dark:bg-slate-900 rounded-2xl border-slate-200 dark:border-slate-700">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-blue-100 dark:bg-blue-900/30 rounded-xl">
                    <svg class="size-6 text-blue-600 dark:text-blue-400" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor">
                        <path
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-slate-800 dark:text-slate-100">@lang('adManagement.ad_information_title')</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">@lang('adManagement.ad_information_subtitle')</p>
                </div>
            </div>
        </div>

        <div class="p-6" x-init="initSeoAnalysis()">
            <div class="w-full form-control">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('adManagement.ad_title_label')</span></label>
                @error('title')
                <div class="my-2 text-sm text-rose-500"> {{ $message }} </div>@enderror
                <input name="title" wire:model="title" value="{{ old('title') ?? $ad->title }}" type="text"
                       placeholder="@lang('adManagement.ad_title_placeholder')"
                       id="seo_title_input"
                       oninput="updateSeoAnalysis()"
                       class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"/>

                @if(\App\Helpers\Configs::get('enable_video' , 1))
                    <div class="w-full mb-4 form-control">
                        <label class="label"><span class="flex-row align-middle dark:text-white label-text">
                            <svg class="inline size-4" fill="CurrentColor" viewBox="0 0 24 24" role="img"
                                 xmlns="http://www.w3.org/2000/svg"><g
                                    id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier"
                                                                                   stroke-linecap="round"
                                                                                   stroke-linejoin="round"></g><g
                                    id="SVGRepo_iconCarrier"><path
                                        d="M12.001 1.594c-9.27-.003-13.913 11.203-7.36 17.758a10.403 10.403 0 0 0 17.76-7.355c0-5.744-4.655-10.401-10.4-10.403zM6.11 6.783c.501-2.598 3.893-3.294 5.376-1.103 1.483 2.19-.422 5.082-3.02 4.582A2.97 2.97 0 0 1 6.11 6.783zm4.322 8.988c-.504 2.597-3.897 3.288-5.377 1.096-1.48-2.192.427-5.08 3.025-4.579a2.97 2.97 0 0 1 2.352 3.483zm1.26-2.405c-1.152-.223-1.462-1.727-.491-2.387.97-.66 2.256.18 2.04 1.334a1.32 1.32 0 0 1-1.548 1.053zm6.198 3.838c-.501 2.598-3.893 3.293-5.376 1.103-1.484-2.191.421-5.082 3.02-4.583a2.97 2.97 0 0 1 2.356 3.48zm-1.967-5.502c-2.598-.501-3.293-3.896-1.102-5.38 2.19-1.483 5.081.422 4.582 3.02a2.97 2.97 0 0 1-3.48 2.36zM13.59 23.264l2.264.61a3.715 3.715 0 0 0 4.543-2.636l.64-2.402a11.383 11.383 0 0 1-7.448 4.428zm7.643-19.665L18.87 2.97a11.376 11.376 0 0 1 4.354 7.62l.65-2.459A3.715 3.715 0 0 0 21.231 3.6zM.672 13.809l-.541 2.04a3.715 3.715 0 0 0 2.636 4.543l2.107.562a11.38 11.38 0 0 1-4.203-7.145zM10.357.702 8.15.126a3.715 3.715 0 0 0-4.547 2.637l-.551 2.082A11.376 11.376 0 0 1 10.358.702z"></path></g></svg>
                            @lang('ui.video')
                        </span></label>
                        <input style="direction: ltr !important;" wire:model="video" id="video" name="video"
                               wire:change="checkVideo"
                               value="{{ old('video') }}" type="text"
                               placeholder="@lang('adManagement.video_link_placeholder')"
                               class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"/>
                    </div>

                    @if($valid_video)
                        <div class="p-1 mb-4 rounded-2xl bg-gray-50 dark:bg-gray-800 dark:border-slate-700">
                            <video controls
                                   class="mx-auto rounded-2xl block xl:max-w-[50%] lg:max-w-[60%] md:max-w-[80%] w-full max-h-[300px] md:max-h-[500px] lg:max-h-[600px]">
                                <source type="video/mp4" src="{{ $video_url }}">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    @endif
                @endif

                @if(($hasPrice || ($allowInventoryOnAd ?? false)) && !\App\Helpers\Configs::get('CustomModuleJonobGardi_module',0))
                    @include('listing::livewire.ad.partials.price-section', [
                        'allowPricing' => false,
                        'autoCheckNoPriceWhenEmpty' => true
                    ])

                    <script>
                        function normalizeDigits(input) {
                            const persianDigits = '@lang("forms.persian_digits")';
                            const arabicDigits = '@lang("forms.arabic_digits")';

                            return String(input ?? '')
                                .replace(/[۰-۹]/g, d => persianDigits.indexOf(d))
                                .replace(/[٠-٩]/g, d => arabicDigits.indexOf(d));
                        }

                        function formatNumber(num) {
                            const normalized = normalizeDigits(num).replace(/,/g, "");
                            return normalized.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                        }

                        function priceChanged() {
                            const priceInput = document.getElementById('price');
                            const priceLabel = document.getElementById('price_label');

                            if (!priceInput || !priceLabel) {
                                return;
                            }

                            const normalized = normalizeDigits(priceInput.value).replace(/,/g, '');
                            if (normalized !== '') {
                                priceLabel.textContent = (normalized.num2persian()) + ' @lang("forms.toman_currency")';
                                priceInput.value = formatNumber(normalized);
                                priceLabel.style.display = 'block';
                            } else {
                                priceLabel.style.display = 'none';
                            }
                        }

                        function initPriceLabelOnLoad() {
                            const priceInput = document.getElementById('price');
                            if (!priceInput || priceInput.value === '') {
                                return;
                            }

                            setTimeout(() => priceChanged(), 0);
                        }

                        if (document.readyState === 'loading') {
                            document.addEventListener('DOMContentLoaded', initPriceLabelOnLoad, {once: true});
                        } else {
                            initPriceLabelOnLoad();
                        }
                        if (!window.__adEditPriceInitBound) {
                            document.addEventListener('livewire:navigated', initPriceLabelOnLoad);
                            window.__adEditPriceInitBound = true;
                        }
                    </script>
                @endif

                @error('description')
                <div class="my-2 text-sm text-rose-500"> {{ $message }} </div>
                @enderror
                <div
                    class="w-full form-control @if($errors->has('description')) text-rose-500 font-medium @endif @if(\App\Helpers\Configs::get('require_ad_description') == 'hidden') hidden @endif">
                    <label class="label"><span class="dark:text-white label-text">
                            <svg class="inline size-4" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g
                                    id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g
                                    id="SVGRepo_iconCarrier"><path fill-rule="evenodd" clip-rule="evenodd"
                                                                   d="M19.186 2.09c.521.25 1.136.612 1.625 1.101.49.49.852 1.104 1.1 1.625.313.654.11 1.408-.401 1.92l-7.214 7.213c-.31.31-.688.541-1.105.675l-4.222 1.353a.75.75 0 0 1-.943-.944l1.353-4.221a2.75 2.75 0 0 1 .674-1.105l7.214-7.214c.512-.512 1.266-.714 1.92-.402zm.211 2.516a3.608 3.608 0 0 0-.828-.586l-6.994 6.994a1.002 1.002 0 0 0-.178.241L9.9 14.102l2.846-1.496c.09-.047.171-.107.242-.178l6.994-6.994a3.61 3.61 0 0 0-.586-.828zM4.999 5.5A.5.5 0 0 1 5.47 5l5.53.005a1 1 0 0 0 0-2L5.5 3A2.5 2.5 0 0 0 3 5.5v12.577c0 .76.082 1.185.319 1.627.224.419.558.754.977.978.442.236.866.318 1.627.318h12.154c.76 0 1.185-.082 1.627-.318.42-.224.754-.559.978-.978.236-.442.318-.866.318-1.627V13a1 1 0 1 0-2 0v5.077c0 .459-.021.571-.082.684a.364.364 0 0 1-.157.157c-.113.06-.225.082-.684.082H5.923c-.459 0-.57-.022-.684-.082a.363.363 0 0 1-.157-.157c-.06-.113-.082-.225-.082-.684V5.5z"
                                                                   fill="CurrentColor"></path></g></svg>
                            @text('ads.ad_description')
                        </span></label>

                    <textarea wire:model="description" style="min-height: 190px"
                              id="description"
                              name="description"
                              oninput="if(typeof updateSeoAnalysis === 'function') updateSeoAnalysis()"
                              class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8 @if((\App\Helpers\Configs::get('advance_editor_for_admin' , 0) && auth()->user()->is_admin()) || \App\Helpers\Configs::get('advance_editor' , 0)) hidden @endif"
                              placeholder="@lang('adManagement.description_placeholder')">{{ old('description') ?? $ad->description ?? '' }}</textarea>

                    @if((\App\Helpers\Configs::get('advance_editor_for_admin' , 0) && auth()->user()->is_admin()) || \App\Helpers\Configs::get('advance_editor' , 0))

                        <style>
                            #description {
                                display: none !important;
                            }
                        </style>

                        <div wire:ignore>
                            <textarea id="editor">{!! $ad->description !!}</textarea>
                        </div>

                        <script>
                            function initTinyMCE() {
                                tinymce.init({
                                    selector: '#editor',
                                    plugins: 'lists link image table code directionality a11ychecker advcode advtable advtemplate autocorrect casechange checklist editimage export footnotes formatpainter inlinecss linkchecker mediaembed mentions mergetags pageembed permanentpen powerpaste tableofcontents template tinymcespellchecker typography',
                                    //plugins: 'lists link image table code directionality a11ychecker advcode advtable advtemplate ai autocorrect casechange checklist editimage export footnotes formatpainter inlinecss linkchecker mediaembed mentions mergetags pageembed permanentpen powerpaste tableofcontents template tinycomments tinymcespellchecker typography',
                                    external_plugins: {
                                        a11ychecker: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/a11ychecker/plugin.min.js',
                                        advcode: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/advcode/plugin.min.js',
                                        advtable: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/advtable/plugin.min.js',
                                        advtemplate: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/advtemplate/plugin.min.js',
                                        //ai: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/ai/plugin.min.js',
                                        autocorrect: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/autocorrect/plugin.min.js',
                                        casechange: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/casechange/plugin.min.js',
                                        checklist: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/checklist/plugin.min.js',
                                        editimage: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/editimage/plugin.min.js',
                                        export: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/export/plugin.min.js',
                                        footnotes: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/footnotes/plugin.min.js',
                                        formatpainter: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/formatpainter/plugin.min.js',
                                        inlinecss: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/inlinecss/plugin.min.js',
                                        linkchecker: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/linkchecker/plugin.min.js',
                                        mediaembed: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/mediaembed/plugin.min.js',
                                        mentions: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/mentions/plugin.min.js',
                                        mergetags: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/mergetags/plugin.min.js',
                                        pageembed: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/pageembed/plugin.min.js',
                                        permanentpen: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/permanentpen/plugin.min.js',
                                        powerpaste: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/powerpaste/plugin.min.js',
                                        tableofcontents: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/tableofcontents/plugin.min.js',
                                        template: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/template/plugin.min.js',
                                        //tinycomments: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/tinycomments/plugin.min.js',
                                        tinymcespellchecker: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/tinymcespellchecker/plugin.min.js',
                                        typography: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/typography/plugin.min.js'
                                    },
                                    toolbar: 'undo redo | styles | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | ltr rtl | link image table media template checklist a11ycheck formatpainter footnotes pageembed permanentpen tableofcontents addcomment showcomments resolve spellchecker typography | code',
                                    skin: document.documentElement.classList.contains('dark') ? 'oxide-dark' : 'oxide',
                                    content_css: document.documentElement.classList.contains('dark') ? 'dark' : 'default',
                                    language: 'fa',
                                    directionality: 'rtl',
                                    height: 400,

                                    link_title: true,
                                    target_list: [
                                        {title: '@lang('forms.open_in_same_page')', value: ''},
                                        {title: '@lang('forms.open_in_new_page')', value: '_blank'}
                                    ],
                                    link_rel_list: [
                                        {title: '@lang('forms.no_rel')', value: ''},
                                        {title: 'nofollow', value: 'nofollow'},
                                        {title: 'sponsored', value: 'sponsored'},
                                        {title: 'ugc', value: 'ugc'}
                                    ],

                                    relative_urls: false,
                                    remove_script_host: false,
                                    convert_urls: true,

                                    automatic_uploads: true,
                                    file_picker_types: 'image',
                                    image_title: true,
                                    images_upload_handler: (blobInfo, progress) => new Promise((resolve, reject) => {
                                        const token = @json(csrf_token());

                                        const xhr = new XMLHttpRequest();
                                        xhr.withCredentials = false;
                                        xhr.open('POST', '{{ route("admin.upload.image") }}');
                                        xhr.setRequestHeader("X-CSRF-TOKEN", token);

                                        xhr.upload.onprogress = (e) => {
                                            progress(e.loaded / e.total * 100);
                                        };

                                        xhr.onload = () => {
                                            if (xhr.status < 200 || xhr.status >= 300) {
                                                reject('HTTP Error: ' + xhr.status);
                                                return;
                                            }

                                            const json = JSON.parse(xhr.responseText);
                                            if (!json || typeof json.location != 'string') {
                                                reject('Invalid JSON: ' + xhr.responseText);
                                                return;
                                            }

                                            resolve(json.location);
                                        };

                                        xhr.onerror = () => {
                                            reject('Image upload failed due to a network error or server error.');
                                        };

                                        const formData = new FormData();
                                        formData.append('file', blobInfo.blob(), blobInfo.filename());

                                        xhr.send(formData);
                                    }),

                                    setup: function (editor) {
                                        editor.on('init', function () {
                                            // Update SEO analysis when TinyMCE is initialized
                                            setTimeout(function () {
                                                if (typeof updateSeoAnalysis === 'function') {
                                                    updateSeoAnalysis();
                                                }
                                            }, 300);
                                        });

                                        editor.on('input keyup change', function () {
                                            // Update SEO analysis on content change
                                            if (typeof updateSeoAnalysis === 'function') {
                                                updateSeoAnalysis();
                                            }
                                        });
                                    }
                                });
                            }

                        </script>


                        <script>
                            function changeContent() {
                                let content = tinymce.get('editor').getContent();
                                document.getElementById("description").value = content;
                                document.getElementById("description").dispatchEvent(new Event('input'));
                                $wire.set('description', content);
                                if (typeof updateSeoAnalysis === 'function') {
                                    updateSeoAnalysis();
                                }
                            }

                        </script>

                        <div wire:ignore x-init="initTinyMCE(),changeContent()"></div>
                    @endif

                </div>
            </div>

            <!-- SEO Analysis -->
            <div wire:ignore
                 class="mt-6 bg-white border border-slate-200 dark:bg-slate-900 dark:border-slate-700 rounded-2xl">
                <div class="flex items-center gap-3 mb-4 p-4">
                    <div class="p-2 bg-blue-100 dark:bg-blue-900/30 rounded-xl">
                        <svg class="text-blue-600 size-6 dark:text-blue-400" viewBox="0 0 20 20" version="1.1"
                             xmlns="http://www.w3.org/2000/svg"
                             fill="CurrentColor">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier"><title>google [CurrentColor]</title>
                                <desc>Created with Sketch.</desc>
                                <defs></defs>
                                <g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <g id="Dribbble-Light-Preview" transform="translate(-300.000000, -7399.000000)"
                                       fill="CurrentColor">
                                        <g id="icons" transform="translate(56.000000, 160.000000)">
                                            <path
                                                d="M263.821537,7247.00386 L254.211298,7247.00386 C254.211298,7248.0033 254.211298,7250.00218 254.205172,7251.00161 L259.774046,7251.00161 C259.560644,7252.00105 258.804036,7253.40026 257.734984,7254.10487 C257.733963,7254.10387 257.732942,7254.11086 257.7309,7254.10986 C256.309581,7255.04834 254.43389,7255.26122 253.041161,7254.98137 C250.85813,7254.54762 249.130492,7252.96451 248.429023,7250.95364 C248.433107,7250.95064 248.43617,7250.92266 248.439233,7250.92066 C248.000176,7249.67336 248.000176,7248.0033 248.439233,7247.00386 L248.438212,7247.00386 C249.003881,7245.1669 250.783592,7243.49084 252.969687,7243.0321 C254.727956,7242.65931 256.71188,7243.06308 258.170978,7244.42831 C258.36498,7244.23842 260.856372,7241.80579 261.043226,7241.6079 C256.0584,7237.09344 248.076756,7238.68155 245.090149,7244.51127 L245.089128,7244.51127 C245.089128,7244.51127 245.090149,7244.51127 245.084023,7244.52226 L245.084023,7244.52226 C243.606545,7247.38565 243.667809,7250.75975 245.094233,7253.48622 C245.090149,7253.48921 245.087086,7253.49121 245.084023,7253.49421 C246.376687,7256.0028 248.729215,7257.92672 251.563684,7258.6593 C254.574796,7259.44886 258.406843,7258.90916 260.973794,7256.58747 C260.974815,7256.58847 260.975836,7256.58947 260.976857,7256.59047 C263.15172,7254.63157 264.505648,7251.29445 263.821537,7247.00386"
                                                id="google-[CurrentColor]"></path>
                                        </g>
                                    </g>
                                </g>
                            </g>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-100">@lang('adManagement.seo_analysis_title')</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">@lang('adManagement.seo_analysis_subtitle')</p>
                    </div>
                </div>

                <div class="space-y-3 p-4">
                    <!-- Title Check -->
                    <div class="flex items-start gap-3 p-3 rounded-lg" id="seo_title_card">
                        <div id="seo_title_success_icon" style="display: none;">
                            <svg class="size-5 text-green-600 dark:text-green-400" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor">
                                <path d="M20 6L9 17l-5-5" stroke-width="2" stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div id="seo_title_error_icon" style="display: none;">
                            <svg class="size-5 text-amber-600 dark:text-amber-400" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor">
                                <path d="M18 6L6 18M6 6l12 12" stroke-width="2" stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="flex-1 w-full">
                            <p class="text-sm font-medium" id="seo_title_message"></p>
                            <p class="mt-1 text-xs" id="seo_title_length"></p>
                            <!-- Progress Bar -->
                            <div class="h-2 mt-2 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700">
                                <div class="h-full transition-all duration-300 rounded-full"
                                     id="seo_title_progress"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Ad Text Check -->
                    <div class="flex items-start gap-3 p-3 rounded-lg" id="seo_description_card">
                        <div id="seo_description_success_icon" style="display: none;">
                            <svg class="size-5 text-green-600 dark:text-green-400" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor">
                                <path d="M20 6L9 17l-5-5" stroke-width="2" stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div id="seo_description_error_icon" style="display: none;">
                            <svg class="size-5 text-amber-600 dark:text-amber-400" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor">
                                <path d="M18 6L6 18M6 6l12 12" stroke-width="2" stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="flex-1 w-full">
                            <p class="text-sm font-medium" id="seo_description_message"></p>
                            <p class="mt-1 text-xs" id="seo_description_length"></p>
                            <!-- Progress Bar -->
                            <div class="h-2 mt-2 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700">
                                <div class="h-full transition-all duration-300 rounded-full"
                                     id="seo_description_progress"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Image Check -->
                    <div class="flex items-start gap-3 p-3 rounded-lg" id="seo_image_card">
                        <div id="seo_image_success_icon" style="display: none;">
                            <svg class="size-5 text-green-600 dark:text-green-400" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor">
                                <path d="M20 6L9 17l-5-5" stroke-width="2" stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div id="seo_image_error_icon" style="display: none;">
                            <svg class="size-5 text-amber-600 dark:text-amber-400" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor">
                                <path d="M18 6L6 18M6 6l12 12" stroke-width="2" stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium" id="seo_image_message"></p>
                        </div>
                    </div>
                </div>

                @if(\App\Helpers\Configs::get('Tags_module' , 0) && (auth()->user()->is_admin || \App\Helpers\Configs::get('allow_users_to_submit_tag' , 0)))
                    <div class="w-full p-4 rounded-2xl">
                        @livewire('tags::ad-tags', ['ad' => $ad])
                    </div>
                @endif
            </div>

            <!-- Action Buttons -->
            <div
                class="px-6 py-4 mt-6 -mx-6 -mb-6 border-t border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/30">
                <div class="flex flex-col gap-3 md:flex-row">
                    @if(\App\Helpers\Configs::get('CustomModuleJonobGardi_module' , 0))
                        <a href="{{route('select_percentage' ,['ad' => $ad])}}"
                           class="relative flex items-center justify-center w-full gap-2 px-5 py-3 overflow-hidden font-semibold text-blue-700 transition-all duration-200 border-2 border-blue-200 group dark:text-blue-300 bg-blue-50 dark:bg-blue-900/20 hover:bg-blue-100 dark:hover:bg-blue-900/40 dark:border-blue-800 rounded-xl"
                           wire:navigate>
                            <div
                                class="absolute inset-0 transition-transform duration-300 origin-left transform scale-x-0 bg-blue-500 dark:bg-blue-700 group-hover:scale-x-100"></div>
                            <svg class="relative transition-transform duration-500 size-5 group-hover:rotate-180"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M12 2v20M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6" stroke-width="2"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span
                                class="relative transition-colors duration-200 group-hover:text-white">@lang('adManagement.change_price_and_discount')</span>
                        </a>
                    @endif

                    <button type="submit" onclick="changeContent()"
                            class="group relative flex items-center justify-center gap-2 px-5 py-3 text-white bg-blue-500 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800 rounded-xl font-semibold transition-all duration-200  hover:shadow-xl hover:-translate-y-0.5 w-full"
                            wire:click="update">
                        <svg wire:loading.remove class="transition-transform duration-200 size-5 group-hover:rotate-12"
                             viewBox="0 0 24 24"
                             fill="none" stroke="currentColor">
                            <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" stroke-width="2"
                                  stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" stroke-width="2"
                                  stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <svg wire:loading wire:target="update" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg"
                             fill="none" class="hds-flight-icon--animation-loading size-5 animate-spin">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <g fill="CurrentColor" fill-rule="evenodd" clip-rule="evenodd">
                                    <path d="M8 1.5a6.5 6.5 0 100 13 6.5 6.5 0 000-13zM0 8a8 8 0 1116 0A8 8 0 010 8z"
                                          opacity=".2"></path>
                                    <path
                                        d="M7.25.75A.75.75 0 018 0a8 8 0 018 8 .75.75 0 01-1.5 0A6.5 6.5 0 008 1.5a.75.75 0 01-.75-.75z"></path>
                                </g>
                            </g>
                        </svg>
                        <span>@lang('adManagement.apply_changes_button')</span>
                    </button>

                    <a href="{{route('ad.delete' ,['ad' => $ad])}}"
                       class="relative flex items-center justify-center w-full gap-2 px-5 py-3 overflow-hidden font-semibold transition-all duration-200 border-2 group text-rose-700 dark:text-rose-300 bg-rose-50 dark:bg-rose-900/20 hover:bg-rose-600 dark:hover:bg-rose-700 border-rose-200 dark:border-rose-800 hover:border-rose-600 dark:hover:border-rose-700 rounded-xl"
                       wire:navigate>
                        <svg
                            class="transition-transform duration-200 size-5 group-hover:scale-110 group-hover:text-white"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path
                                d="M3 6h18M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2M10 11v6M14 11v6"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span
                            class="transition-colors duration-200 group-hover:text-white">@lang('adManagement.delete_ad_button')</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if($fields)
        <div
              class="flex flex-col w-full gap-2 p-4 mt-4 text-sm rounded-2xl dark:bg-slate-900 bg-white text-base">
            @if($details)
                @foreach($details as $field)
                    @if(in_array($field['type'], ['select' , 'text' , 'textarea' , 'twoSteps', 'timeRange']))
                        <div
                            class="flex flex-row w-full gap-2 p-1 px-3 py-2 rounded-lg me-2 text-neutral-800 bg-slate-100 dark:bg-gray-800 dark:text-white md:gap-4">
                            <div class="basis-1/2">{{ $field['key'] }} :</div>
                            <div
                                class="text-left basis-1/2 md:text-right"> {!! nl2br($field['value']) !!} {{ $field['suffix'] ?? null }}</div>
                        </div>
                    @endif

                    @if($field['type'] == 'multipleSelect')
                        <div
                            class="flex flex-row flex-wrap items-center w-full gap-2 p-1 px-3 py-2 rounded-lg me-2 text-neutral-800 bg-slate-100 dark:bg-gray-800 dark:text-white md:gap-4">
                            <span class="inline text-right">{{ $field['key'] }} </span>
                            <span class="flex flex-row flex-wrap inline-block gap-1 text-left ms-auto">
                                                    @foreach(explode('|' , $field['value']) as $value)
                                    <span class="inline text-sm rounded-md ms-2">
                                                            <svg class="inline size-4" viewBox="0 0 24 24" fill="none"
                                                                 xmlns="http://www.w3.org/2000/svg" stroke="#25a268"><g
                                                                    id="SVGRepo_bgCarrier" stroke-width="0"></g><g
                                                                    id="SVGRepo_tracerCarrier"
                                                                    stroke-linecap="round"
                                                                    stroke-linejoin="round"></g><g
                                                                    id="SVGRepo_iconCarrier"> <path
                                                                        d="M4.89163 13.2687L9.16582 17.5427L18.7085 8"
                                                                        stroke="#21b05f" stroke-width="2.5"
                                                                        stroke-linecap="round"
                                                                        stroke-linejoin="round"></path> </g></svg>
                                                            {{ $value }}
                                                        </span>
                                @endforeach
                                                </span>
                        </div>
                    @endif

                    @if($field['type'] == 'checkBox')
                        <div
                            class="flex flex-row w-full gap-2 p-1 px-3 py-2 rounded-lg me-2 text-neutral-800 bg-slate-100 dark:bg-gray-800 dark:text-white md:gap-4">
                            <span class="inline text-right">{{ $field['key'] }} :</span>
                            <span class="inline-block text-left ms-auto">

                                                    @if($field['value'] == "true")
                                    <svg class="size-6" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg"><g
                                            id="SVGRepo_bgCarrier" stroke-width="0"></g><g
                                            id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                            stroke-linejoin="round"></g><g
                                            id="SVGRepo_iconCarrier"> <path
                                                d="M12 2C6.49 2 2 6.49 2 12C2 17.51 6.49 22 12 22C17.51 22 22 17.51 22 12C22 6.49 17.51 2 12 2ZM16.78 9.7L11.11 15.37C10.97 15.51 10.78 15.59 10.58 15.59C10.38 15.59 10.19 15.51 10.05 15.37L7.22 12.54C6.93 12.25 6.93 11.77 7.22 11.48C7.51 11.19 7.99 11.19 8.28 11.48L10.58 13.78L15.72 8.64C16.01 8.35 16.49 8.35 16.78 8.64C17.07 8.93 17.07 9.4 16.78 9.7Z"
                                                fill="#25b182"></path> </g></svg>
                                @else
                                    <svg class="size-6" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg"><g
                                            id="SVGRepo_bgCarrier" stroke-width="0"></g><g
                                            id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                            stroke-linejoin="round"></g><g
                                            id="SVGRepo_iconCarrier"> <path
                                                d="M12 2C6.49 2 2 6.49 2 12C2 17.51 6.49 22 12 22C17.51 22 22 17.51 22 12C22 6.49 17.51 2 12 2ZM15.36 14.3C15.65 14.59 15.65 15.07 15.36 15.36C15.21 15.51 15.02 15.58 14.83 15.58C14.64 15.58 14.45 15.51 14.3 15.36L12 13.06L9.7 15.36C9.55 15.51 9.36 15.58 9.17 15.58C8.98 15.58 8.79 15.51 8.64 15.36C8.35 15.07 8.35 14.59 8.64 14.3L10.94 12L8.64 9.7C8.35 9.41 8.35 8.93 8.64 8.64C8.93 8.35 9.41 8.35 9.7 8.64L12 10.94L14.3 8.64C14.59 8.35 15.07 8.35 15.36 8.64C15.65 8.93 15.65 9.41 15.36 9.7L13.06 12L15.36 14.3Z"
                                                fill="#F05252"></path> </g></svg>
                                @endif
                                                </span>
                        </div>
                    @endif

                    @if($field['type'] == 'iranMobile' || $field['type'] == 'iranLandline')
                        <div
                            class="flex flex-row w-full gap-2 p-1 px-3 py-2 rounded-lg me-2 text-neutral-800 bg-slate-100 dark:bg-gray-800 dark:text-white md:gap-4">
                            <div class="basis-1/2">{{ $field['key'] }} :</div>
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', (string) $field['value']) }}"
                               class="text-left text-blue-600 basis-1/2 md:text-right">{{ $field['value'] }}</a>
                        </div>
                    @endif

                    @if($field['type'] == 'price' || $field['type'] == 'number')
                        <div
                            class="flex flex-row w-full gap-2 p-1 px-3 py-2 rounded-lg me-2 text-neutral-800 bg-slate-100 dark:bg-gray-800 dark:text-white md:gap-4">
                            <div class="basis-1/2">{{ $field['key'] }} :</div>
                            <div
                                class="text-left basis-1/2 md:text-right">{{ (is_numeric($field['value']) && $field['value'] > 9999) ? number_format(intval($field['value'])) : $field['value'] }} {{ $field['suffix'] ?? null }}</div>
                        </div>
                    @endif

                    @if($field['type'] == 'email')
                        <div
                            class="flex flex-row w-full gap-2 p-1 px-3 py-2 rounded-lg me-2 text-neutral-800 bg-slate-100 dark:bg-gray-800 dark:text-white md:gap-4">
                            <div class="basis-1/2">{{ $field['key'] }} :</div>
                            <a href="mailto:{{ $field['value'] }}"
                               class="text-left text-blue-600 basis-1/2 md:text-right">{{ $field['value'] }}</a>
                        </div>
                    @endif

                    @if($field['type'] == 'url')
                        <div
                            class="flex flex-row w-full gap-2 p-1 px-3 py-2 rounded-lg me-2 text-neutral-800 bg-slate-100 dark:bg-gray-800 dark:text-white md:gap-4">
                            <div class="basis-1/2">{{ $field['key'] }} :</div>
                            <a target="_blank" rel="nofollow" href="{{ $field['value'] }}"
                               class="text-left text-blue-600 basis-1/2 md:text-right">
                                <svg class="inline size-4 me-2" viewBox="0 0 24 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                       stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path
                                            d="M12 3C4.5885 3 3 4.5885 3 12C3 19.4115 4.5885 21 12 21C19.4115 21 21 19.4115 21 12"
                                            stroke="CurrentColor" stroke-width="2"
                                            stroke-linecap="round"></path>
                                        <path d="M20.5 3.5L15 9" stroke="CurrentColor" stroke-width="2"
                                              stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path d="M16 3H20.6717C20.853 3 21 3.14703 21 3.32837V8"
                                              stroke="CurrentColor" stroke-width="2" stroke-linecap="round"
                                              stroke-linejoin="round"></path>
                                    </g>
                                </svg>@lang('ui.visit_link')</a>
                        </div>
                    @endif
                @endforeach
            @else
                <h2 class="text-lg font-semibold text-center">@lang('adManagement.incomplete_ad_details_title')</h2>
                <svg class="block mx-auto size-16 text-neutral-500" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path d="M12 17V11" stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                        <circle cx="1" cy="1" r="1" transform="matrix(1 0 0 -1 11 9)" fill="CurrentColor"></circle>
                        <path
                            d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z"
                            stroke="CurrentColor" stroke-width="1.5"></path>
                    </g>
                </svg>
            @endif

            <a href="{{route('ad_fields' ,['ad' => $ad])}}"
               class="w-full px-3 py-2 font-light text-center text-white bg-blue-500 rounded-lg me-2 ms-auto"
               wire:navigate>@lang('adManagement.edit_details_button')
                <svg class="inline-block size-6 ms-2" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path opacity="0.5" d="M4 22H20" stroke="CurrentColor" stroke-width="1.5"
                              stroke-linecap="round"></path>
                        <path
                            d="M14.6296 2.92142L13.8881 3.66293L7.07106 10.4799C6.60933 10.9416 6.37846 11.1725 6.17992 11.4271C5.94571 11.7273 5.74491 12.0522 5.58107 12.396C5.44219 12.6874 5.33894 12.9972 5.13245 13.6167L4.25745 16.2417L4.04356 16.8833C3.94194 17.1882 4.02128 17.5243 4.2485 17.7515C4.47573 17.9787 4.81182 18.0581 5.11667 17.9564L5.75834 17.7426L8.38334 16.8675L8.3834 16.8675C9.00284 16.6611 9.31256 16.5578 9.60398 16.4189C9.94775 16.2551 10.2727 16.0543 10.5729 15.8201C10.8275 15.6215 11.0583 15.3907 11.5201 14.929L11.5201 14.9289L18.3371 8.11195L19.0786 7.37044C20.3071 6.14188 20.3071 4.14999 19.0786 2.92142C17.85 1.69286 15.8581 1.69286 14.6296 2.92142Z"
                            stroke="CurrentColor" stroke-width="1.5"></path>
                        <path opacity="0.5"
                              d="M13.8879 3.66406C13.8879 3.66406 13.9806 5.23976 15.3709 6.63008C16.7613 8.0204 18.337 8.11308 18.337 8.11308M5.75821 17.7437L4.25732 16.2428"
                              stroke="CurrentColor" stroke-width="1.5"></path>
                    </g>
                </svg>
            </a>
        </div>
    @endif

    @livewire('listing::ad.ad-features', ['ad' => $ad , 'allow_exchange' => in_array( 'exchangeable' , $configs)])

    @if(auth()->user()->is_admin())
        <div class="block max-w-full mt-4 rounded-2xl md:mt-6">
            <div>
                <div
                    class="p-4 mb-4 bg-white border shadow-sm dark:bg-slate-900 md:mb-6 rounded-2xl border-slate-200/50 dark:border-slate-700/50">
                    <div class="grid grid-cols-1 gap-3">
                        <!-- Full Name -->
                        <div
                            class="flex items-center justify-between p-3 transition-shadow duration-200 bg-white border dark:bg-slate-800/50 rounded-xl border-slate-200/50 dark:border-slate-700/30 hover:shadow-md">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-blue-100 rounded-lg dark:bg-blue-900/30">
                                    <svg class="text-blue-600 size-5 dark:text-blue-400" viewBox="0 0 24 24"
                                         fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M12 12C14.7614 12 17 9.76142 17 7C17 4.23858 14.7614 2 12 2C9.23858 2 7 4.23858 7 7C7 9.76142 9.23858 12 12 12Z"
                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round"/>
                                        <path
                                            d="M20.5899 22C20.5899 18.13 16.7399 15 11.9999 15C7.25991 15 3.40991 18.13 3.40991 22"
                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round"/>
                                    </svg>
                                </div>
                                <span
                                    class="text-sm font-medium text-slate-600 dark:text-slate-300">@lang('user.full_name')</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span
                                    class="text-sm font-semibold text-slate-800 dark:text-white">{{ $ad->user->name }}</span>
                                @if($ad->user_id != auth()->id())
                                    <button wire:click="block_user()"
                                            title="@lang('adManagement.block_user_button')"
                                            class="group flex items-center justify-center gap-1.5 px-2.5 py-1 text-xs font-medium text-rose-700 dark:text-rose-300 bg-rose-50 dark:bg-rose-900/20 hover:bg-rose-100 dark:hover:bg-rose-900/40 rounded-full border border-rose-200 dark:border-rose-800 transition-all duration-200 hover:shadow-sm">
                                        <svg class="size-3.5 transition-transform duration-200 group-hover:scale-110"
                                             viewBox="0 0 24 24" fill="currentColor">
                                            <path
                                                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8 0-1.85.63-3.55 1.69-4.9L16.9 18.31C15.55 19.37 13.85 20 12 20zm6.31-3.1L7.1 5.69C8.45 4.63 10.15 4 12 4c4.42 0 8 3.58 8 8 0 1.85-.63 3.55-1.69 4.9z"/>
                                        </svg>
                                        <span class="transition-colors duration-200">@lang('adManagement.block')</span>
                                    </button>
                                @endif
                            </div>
                        </div>

                        <!-- Updated At -->
                        <div
                            class="flex items-center justify-between p-3 transition-shadow duration-200 bg-white border dark:bg-slate-800/50 rounded-xl border-slate-200/50 dark:border-slate-700/30 hover:shadow-md">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-blue-100 rounded-lg dark:bg-blue-900/30">
                                    <svg class="text-blue-600 size-5 dark:text-blue-400" viewBox="0 0 24 24"
                                         fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8 2V5" stroke="currentColor" stroke-width="1.5"
                                              stroke-miterlimit="10" stroke-linecap="round"
                                              stroke-linejoin="round"/>
                                        <path d="M16 2V5" stroke="currentColor" stroke-width="1.5"
                                              stroke-miterlimit="10" stroke-linecap="round"
                                              stroke-linejoin="round"/>
                                        <path d="M3.5 9.09H20.5" stroke="currentColor" stroke-width="1.5"
                                              stroke-miterlimit="10" stroke-linecap="round"
                                              stroke-linejoin="round"/>
                                        <path
                                            d="M21 8.5V17C21 20 19.5 22 16 22H8C4.5 22 3 20 3 17V8.5C3 5.5 4.5 3.5 8 3.5H16C19.5 3.5 21 5.5 21 8.5Z"
                                            stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10"
                                            stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M15.6947 13.7H15.7037" stroke="currentColor" stroke-width="2"
                                              stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M15.6947 16.7H15.7037" stroke="currentColor" stroke-width="2"
                                              stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M11.9955 13.7H12.0045" stroke="currentColor" stroke-width="2"
                                              stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M11.9955 16.7H12.0045" stroke="currentColor" stroke-width="2"
                                              stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M8.29431 13.7H8.30329" stroke="currentColor" stroke-width="2"
                                              stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M8.29431 16.7H8.30329" stroke="currentColor" stroke-width="2"
                                              stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                                <span
                                    class="text-sm font-medium text-slate-600 dark:text-slate-300">@lang('ui.updated_at')</span>
                            </div>
                            <span
                                class="text-sm font-semibold text-slate-800 dark:text-white">{{ Verta($ad->updated_at)->formatDifference() }}</span>
                        </div>

                        <!-- Created At -->
                        <div
                            class="flex items-center justify-between p-3 transition-shadow duration-200 bg-white border dark:bg-slate-800/50 rounded-xl border-slate-200/50 dark:border-slate-700/30 hover:shadow-md">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-blue-100 rounded-lg dark:bg-blue-900/30">
                                    <svg class="text-blue-600 size-5 dark:text-blue-400" viewBox="0 0 24 24"
                                         fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8 2V5" stroke="currentColor" stroke-width="1.5"
                                              stroke-miterlimit="10" stroke-linecap="round"
                                              stroke-linejoin="round"/>
                                        <path d="M16 2V5" stroke="currentColor" stroke-width="1.5"
                                              stroke-miterlimit="10" stroke-linecap="round"
                                              stroke-linejoin="round"/>
                                        <path
                                            d="M21 8.5V17C21 20 19.5 22 16 22H8C4.5 22 3 20 3 17V8.5C3 5.5 4.5 3.5 8 3.5H16C19.5 3.5 21 5.5 21 8.5Z"
                                            stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10"
                                            stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M11.9955 13.7H12.0045" stroke="currentColor" stroke-width="2"
                                              stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M8.29431 13.7H8.30329" stroke="currentColor" stroke-width="2"
                                              stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M8.29431 16.7H8.30329" stroke="currentColor" stroke-width="2"
                                              stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                                <span
                                    class="text-sm font-medium text-slate-600 dark:text-slate-300">@lang('ui.created_at')</span>
                            </div>
                            <span
                                class="text-sm font-semibold text-slate-800 dark:text-white">{{ Verta($ad->created_at)->formatDifference() }}</span>
                        </div>

                        <!-- Phone -->
                        <div
                            class="flex items-center justify-between p-3 transition-shadow duration-200 bg-white border dark:bg-slate-800/50 rounded-xl border-slate-200/50 dark:border-slate-700/30 hover:shadow-md">
                            <div class="flex items-center gap-3">
                                <div class="p-2 rounded-lg bg-blue-100 dark:bg-blue-900/30">
                                    <svg class="size-5 text-blue-600 dark:text-blue-400" viewBox="0 0 24 24"
                                         fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M21.97 18.33C21.97 18.69 21.89 19.06 21.72 19.42C21.55 19.78 21.33 20.12 21.04 20.44C20.55 20.98 20.01 21.37 19.4 21.62C18.8 21.87 18.15 22 17.45 22C16.43 22 15.34 21.76 14.19 21.27C13.04 20.78 11.89 20.12 10.75 19.29C9.6 18.45 8.51 17.52 7.47 16.49C6.44 15.45 5.51 14.36 4.68 13.22C3.86 12.08 3.2 10.94 2.72 9.81C2.24 8.67 2 7.58 2 6.54C2 5.86 2.12 5.21 2.36 4.61C2.6 4 2.98 3.44 3.51 2.94C4.15 2.31 4.85 2 5.59 2C5.87 2 6.15 2.06 6.4 2.18C6.66 2.3 6.89 2.48 7.07 2.74L9.39 6.01C9.57 6.26 9.7 6.49 9.79 6.71C9.88 6.92 9.93 7.13 9.93 7.32C9.93 7.56 9.86 7.8 9.72 8.03C9.59 8.26 9.4 8.5 9.16 8.74L8.4 9.53C8.29 9.64 8.24 9.77 8.24 9.93C8.24 10.01 8.25 10.08 8.27 10.16C8.3 10.24 8.33 10.3 8.35 10.36C8.53 10.69 8.84 11.12 9.28 11.64C9.73 12.16 10.21 12.69 10.73 13.22C11.27 13.75 11.79 14.24 12.32 14.69C12.84 15.13 13.27 15.43 13.61 15.61C13.66 15.63 13.72 15.66 13.79 15.69C13.87 15.72 13.95 15.73 14.04 15.73C14.21 15.73 14.34 15.67 14.45 15.56L15.21 14.81C15.46 14.56 15.7 14.37 15.93 14.25C16.16 14.11 16.39 14.04 16.64 14.04C16.83 14.04 17.03 14.08 17.25 14.17C17.47 14.26 17.7 14.39 17.95 14.56L21.26 16.91C21.52 17.09 21.7 17.3 21.81 17.55C21.91 17.8 21.97 18.05 21.97 18.33Z"
                                            stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10"/>
                                    </svg>
                                </div>
                                <span
                                    class="text-sm font-medium text-slate-600 dark:text-slate-300">@lang('user.phone')</span>
                            </div>
                            <span class="text-sm font-semibold text-slate-800 dark:text-white"
                                  dir="ltr">{{ $ad->user->phone }}</span>
                        </div>

                        <!-- City (if exists) -->
                        @if(\App\Helpers\Configs::get('City_feature' , 1) && $ad->city)
                            <div
                                class="flex items-center justify-between p-3 transition-shadow duration-200 bg-white border dark:bg-slate-800/50 rounded-xl border-slate-200/50 dark:border-slate-700/30 hover:shadow-md">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 rounded-lg bg-rose-100 dark:bg-rose-900/30">
                                        <svg class="size-5 text-rose-600 dark:text-rose-400" viewBox="0 0 24 24"
                                             fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M12 13.43C13.7231 13.43 15.12 12.0331 15.12 10.31C15.12 8.58687 13.7231 7.19 12 7.19C10.2769 7.19 8.88 8.58687 8.88 10.31C8.88 12.0331 10.2769 13.43 12 13.43Z"
                                                stroke="currentColor" stroke-width="1.5"/>
                                            <path
                                                d="M3.62001 8.49C5.59001 -0.169998 18.42 -0.159997 20.38 8.5C21.53 13.58 18.37 17.88 15.6 20.54C13.59 22.48 10.41 22.48 8.39001 20.54C5.63001 17.88 2.47001 13.57 3.62001 8.49Z"
                                                stroke="currentColor" stroke-width="1.5"/>
                                        </svg>
                                    </div>
                                    <span
                                        class="text-sm font-medium text-slate-600 dark:text-slate-300">@lang('ui.city')</span>
                                </div>
                                <span
                                    class="text-sm font-semibold text-slate-800 dark:text-white">{{ $ad->city->name }}</span>
                            </div>
                        @endif

                        <!-- Ad Type -->
                        <div
                            class="flex flex-col gap-2 p-3 transition-shadow duration-200 bg-white border dark:bg-slate-800/50 rounded-xl border-slate-200/50 dark:border-slate-700/30 hover:shadow-md">
                            <div class="flex flex-col justify-between gap-2 md:flex-row md:items-center">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 bg-blue-100 rounded-lg dark:bg-blue-900/30">
                                        <svg class="text-blue-600 size-5 dark:text-blue-400" viewBox="0 0 24 24"
                                             fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M9 22H15C20 22 22 20 22 15V9C22 4 20 2 15 2H9C4 2 2 4 2 9V15C2 20 4 22 9 22Z"
                                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round"/>
                                            <path d="M15.75 9H8.25" stroke="currentColor" stroke-width="1.5"
                                                  stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M15.75 15H8.25" stroke="currentColor" stroke-width="1.5"
                                                  stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                    <span
                                        class="text-sm font-medium text-slate-600 dark:text-slate-300">@lang('ads.ad_type')</span>
                                </div>

                                <div class="flex items-center justify-end gap-2">
                                    <span
                                        class="text-sm font-semibold px-3 py-1 rounded-full @if($ad->type == 'permanent') bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300 @else bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-300 @endif">
                                        @if($ad->type == 'permanent')
                                            @lang('ads.permanent_ad')
                                        @else
                                            @lang('ads.temporal_ad')
                                        @endif
                                    </span>

                                    <!-- Switch Button - Compact for Desktop -->
                                    <button wire:click="change_ad_type"
                                            title="@if($ad->type == 'permanent')@lang('adManagement.convert_to_temporary_ad')@else@lang('adManagement.convert_to_permanent_ad')@endif"
                                            class="group flex items-center justify-center gap-1.5 px-2 py-1 text-xs font-medium text-blue-700 dark:text-blue-300 bg-blue-50 dark:bg-blue-900/20 hover:bg-blue-100 dark:hover:bg-blue-900/40 rounded-full border border-blue-200 dark:border-blue-800 transition-all duration-200 hover:shadow-sm">
                                        <svg class="transition-transform duration-200 size-3 group-hover:scale-110"
                                             fill="currentColor" viewBox="0 0 477.427 477.427"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <polygon
                                                points="101.82,187.52 57.673,143.372 476.213,143.372 476.213,113.372 57.181,113.372 101.82,68.733 80.607,47.519 0,128.126 80.607,208.733 "></polygon>
                                            <polygon
                                                points="396.82,268.694 375.607,289.907 420,334.301 1.213,334.301 1.213,364.301 420,364.301 375.607,408.694 396.82,429.907 477.427,349.301 "></polygon>
                                        </svg>
                                        <span
                                            class="hidden transition-colors duration-200 md:inline">@lang('adManagement.change')</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        @if($allowInventoryOnAd ?? false)
                            <div
                                class="flex flex-col gap-2 p-3 transition-shadow duration-200 bg-white border dark:bg-slate-800/50 rounded-xl border-slate-200/50 dark:border-slate-700/30 hover:shadow-md">
                                <div class="flex flex-col justify-between gap-2 md:flex-row md:items-center">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 rounded-lg bg-rose-100 dark:bg-rose-900/30">
                                            <svg class="size-5 text-rose-600 dark:text-rose-400" viewBox="0 0 24 24"
                                                 fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/>
                                                <path d="M8.5 15.5L15.5 8.5" stroke="currentColor" stroke-width="1.5"
                                                      stroke-linecap="round"/>
                                            </svg>
                                        </div>
                                        <span class="text-sm font-medium text-slate-600 dark:text-slate-300">
                                        موجودی انبار
                                    </span>
                                    </div>

                                    <div class="flex items-center justify-end gap-2">
                                    <span class="text-sm text-slate-500 dark:text-slate-400">
                                        {{ number_format((int) ($ad->inventory ?? 0)) }} عدد
                                    </span>
                                        <span class="text-sm text-slate-500 dark:text-slate-400">
                                        فروش: {{ number_format((int) ($ad->purchased_count ?? 0)) }}
                                    </span>
                                        <span
                                            class="text-sm font-semibold px-3 py-1 rounded-full @if($ad->status === 'out_of_stock') bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-300 @else bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300 @endif">
                                        @if($ad->status === 'out_of_stock')
                                                نا موجود
                                            @else
                                                موجود
                                            @endif
                                    </span>

                                        <button wire:click="toggle_out_of_stock"
                                                class="group flex items-center justify-center gap-1.5 px-2 py-1 text-xs font-medium text-rose-700 dark:text-rose-300 bg-rose-50 dark:bg-rose-900/20 hover:bg-rose-100 dark:hover:bg-rose-900/40 rounded-full border border-rose-200 dark:border-rose-800 transition-all duration-200 hover:shadow-sm">
                                            <svg class="transition-transform duration-200 size-3 group-hover:scale-110"
                                                 viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M4 12H20" stroke="currentColor" stroke-width="1.8"
                                                      stroke-linecap="round"/>
                                                <path d="M12 4L20 12L12 20" stroke="currentColor" stroke-width="1.8"
                                                      stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            <span class="hidden md:inline">@lang('adManagement.change')</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Brand (if module enabled) -->
                        @if(\App\Helpers\Configs::get('Brands_module'))
                            <div
                                class="flex items-center justify-between p-3 transition-shadow duration-200 bg-white border dark:bg-slate-800/50 rounded-xl border-slate-200/50 dark:border-slate-700/30 hover:shadow-md">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 rounded-lg bg-cyan-100 dark:bg-cyan-900/30">
                                        <svg class="size-5 text-cyan-600 dark:text-cyan-400" viewBox="0 0 24 24"
                                             fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M9 22H15C20 22 22 20 22 15V9C22 4 20 2 15 2H9C4 2 2 4 2 9V15C2 20 4 22 9 22Z"
                                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round"/>
                                            <path
                                                d="M9 10C10.1046 10 11 9.10457 11 8C11 6.89543 10.1046 6 9 6C7.89543 6 7 6.89543 7 8C7 9.10457 7.89543 10 9 10Z"
                                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round"/>
                                            <path
                                                d="M2.67004 18.9501L7.60004 15.6401C8.39004 15.1101 9.53004 15.1701 10.24 15.7801L10.57 16.0701C11.35 16.7401 12.61 16.7401 13.39 16.0701L17.55 12.5001C18.33 11.8301 19.59 11.8301 20.37 12.5001L22 13.9001"
                                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                    <span
                                        class="text-sm font-medium text-slate-600 dark:text-slate-300">{{ \App\Helpers\Configs::get('brand_title') ?? __('ui.brand') }}</span>
                                </div>
                                <span
                                    class="text-sm font-semibold text-slate-800 dark:text-white">{{ $ad->brand->name ?? __('ui.without') . ' ' . (\App\Helpers\Configs::get('brand_title') ?? __('ui.brand')) }}</span>
                            </div>
                        @endif
                        @livewire('listing::ad.edit.change-category-and-city' , [$ad])
                        @if(\App\Helpers\Configs::get('DigitalFile_module', 0))
                            @livewire('digitalfile::ad.upload-digital-file', ['ad' => $ad], key('digital-file-edit-upload-' . $ad->id))
                        @endif
                    </div>
                </div>

                @if(!$ad->deleted_at)
                    <div class="flex flex-col w-full gap-6 xl:flex-row">
                        <!-- Management and Approval/Rejection Section -->
                        <div
                            class="flex-1 p-6 transition-all duration-300 bg-white border border-gray-200 dark:border-gray-700 rounded-3xl hover:shadow-xl dark:bg-slate-900"
                            wire:loading.class="animate-pulse" wire:target="reject,confirm">

                            <!-- Section Header -->
                            <div
                                class="flex items-center gap-3 pb-4 mb-5 border-b border-gray-200 dark:border-gray-700">
                                <div class="p-2.5 bg-blue-100 dark:bg-blue-900/30 rounded-xl">
                                    <svg class="text-blue-600 size-6 dark:text-blue-400" viewBox="0 0 24 24"
                                         fill="none"
                                         xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                           stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path d="M8 2V5" stroke="currentColor" stroke-width="1.5"
                                                  stroke-miterlimit="10"
                                                  stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M16 2V5" stroke="currentColor" stroke-width="1.5"
                                                  stroke-miterlimit="10"
                                                  stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path
                                                d="M21 8.5V13.63C20.11 12.92 18.98 12.5 17.75 12.5C16.52 12.5 15.37 12.93 14.47 13.66C13.26 14.61 12.5 16.1 12.5 17.75C12.5 18.73 12.78 19.67 13.26 20.45C13.63 21.06 14.11 21.59 14.68 22H8C4.5 22 3 20 3 17V8.5C3 5.5 4.5 3.5 8 3.5H16C19.5 3.5 21 5.5 21 8.5Z"
                                                stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10"
                                                stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path opacity="0.4" d="M7 11H13" stroke="currentColor"
                                                  stroke-width="1.5"
                                                  stroke-miterlimit="10" stroke-linecap="round"
                                                  stroke-linejoin="round"></path>
                                            <path opacity="0.4" d="M7 16H9.62" stroke="currentColor"
                                                  stroke-width="1.5"
                                                  stroke-miterlimit="10" stroke-linecap="round"
                                                  stroke-linejoin="round"></path>
                                            <path
                                                d="M23 17.75C23 18.73 22.72 19.67 22.24 20.45C21.96 20.93 21.61 21.35 21.2 21.69C20.28 22.51 19.08 23 17.75 23C16.6 23 15.54 22.63 14.68 22C14.11 21.59 13.63 21.06 13.26 20.45C12.78 19.67 12.5 18.73 12.5 17.75C12.5 16.1 13.26 14.61 14.47 13.66C15.37 12.93 16.52 12.5 17.75 12.5C18.98 12.5 20.11 12.92 21 13.63C22.22 14.59 23 16.08 23 17.75Z"
                                                stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10"
                                                stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path opacity="0.4"
                                                  d="M17.75 20.25C17.75 18.87 18.87 17.75 20.25 17.75C18.87 17.75 17.75 16.63 17.75 15.25C17.75 16.63 16.63 17.75 15.25 17.75C16.63 17.75 17.75 18.87 17.75 20.25Z"
                                                  stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                  stroke-linejoin="round"></path>
                                        </g>
                                    </svg>
                                </div>
                                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100">@lang('ui.manage')</h2>
                            </div>

                            @if($ad->submit_price && $ad->payment_status !== 'paid')
                                <div
                                    class="p-4 mb-5 border rounded-xl bg-amber-50 border-amber-200 dark:bg-amber-900/20 dark:border-amber-800">
                                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                        <h3 class="text-sm font-semibold text-amber-800 dark:text-amber-300">رسید پرداخت
                                            آگهی</h3>
                                        @if($latestTopUpRequest)
                                            @if($latestTopUpRequest->status === 'pending')
                                                <span
                                                    class="px-2 py-1 text-xs rounded-full bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300">در انتظار تایید</span>
                                            @elseif($latestTopUpRequest->status === 'accepted')
                                                <span
                                                    class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300">تایید شده</span>
                                            @else
                                                <span
                                                    class="px-2 py-1 text-xs rounded-full bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-300">رد شده</span>
                                            @endif
                                        @endif
                                    </div>

                                    @if($latestTopUpRequest && $latestTopUpRequest->receipt_path)
                                        @php
                                            $receiptUrl = url(\Illuminate\Support\Facades\Storage::url($latestTopUpRequest->receipt_path));
                                            $isPdfReceipt = strtolower(pathinfo($latestTopUpRequest->receipt_path, PATHINFO_EXTENSION)) === 'pdf';
                                        @endphp
                                        <div
                                            class="flex flex-wrap items-center gap-2 text-xs text-amber-700 dark:text-amber-300">
                                            <span>مبلغ ثبت‌شده: {{ number_format($latestTopUpRequest->amount) }} {{ \App\Helpers\Configs::getCurrency() }}</span>
                                            @if($isPdfReceipt)
                                                <a href="{{ $receiptUrl }}" target="_blank"
                                                   class="inline-flex items-center px-2 py-1 text-xs text-blue-600 bg-blue-500/10 rounded-md dark:text-blue-300">
                                                    مشاهده PDF
                                                </a>
                                            @else
                                                <a href="{{ $receiptUrl }}" target="_blank"
                                                   class="inline-flex items-center px-2 py-1 text-xs text-blue-600 bg-blue-500/10 rounded-md dark:text-blue-300">
                                                    مشاهده تصویر رسید
                                                </a>
                                            @endif
                                        </div>
                                    @else
                                        <p class="text-xs text-rose-600 dark:text-rose-300">
                                            برای این آگهی هنوز رسید پرداختی ثبت نشده است.
                                        </p>
                                    @endif
                                </div>
                            @endif

                            <!-- Rejection Reason -->
                            <div class="space-y-3">
                                <p class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12 17V11" stroke="currentColor" stroke-width="1.5"
                                              stroke-linecap="round"/>
                                        <circle cx="1" cy="1" r="1" transform="matrix(1 0 0 -1 11 9)"
                                                fill="currentColor"/>
                                        <path
                                            d="M7 3.33782C8.47087 2.48697 10.1786 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 10.1786 2.48697 8.47087 3.33782 7"
                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                    </svg>
                                    @lang('adManagement.error_text_note')
                                </p>
                                <textarea
                                    class="w-full px-4 py-3 transition-all duration-200 bg-white border border-gray-300 resize-none rounded-xl dark:border-gray-600 dark:bg-slate-800 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    name="reject_reason"
                                    rows="4"
                                    id="reject_reason"
                                    wire:model="reject_reason"
                                    placeholder="@lang('adManagement.enter_problem_description')"></textarea>
                            </div>

                            <!-- Ready Errors -->
                            <div
                                class="p-4 mt-5 border rounded-xl bg-amber-50 dark:bg-amber-900/20 border-amber-200 dark:border-amber-800">
                                <div class="flex items-center gap-2 mb-3">
                                    <svg class="size-5 text-amber-500" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                           stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path d="M8 2V5" stroke="currentColor" stroke-width="1.5"
                                                  stroke-miterlimit="10"
                                                  stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M16 2V5" stroke="currentColor" stroke-width="1.5"
                                                  stroke-miterlimit="10"
                                                  stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path
                                                d="M21 8.5V13.63C20.11 12.92 18.98 12.5 17.75 12.5C16.52 12.5 15.37 12.93 14.47 13.66C13.26 14.61 12.5 16.1 12.5 17.75C12.5 18.73 12.78 19.67 13.26 20.45C13.63 21.06 14.11 21.59 14.68 22H8C4.5 22 3 20 3 17V8.5C3 5.5 4.5 3.5 8 3.5H16C19.5 3.5 21 5.5 21 8.5Z"
                                                stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10"
                                                stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path opacity="0.4" d="M7 11H13" stroke="currentColor"
                                                  stroke-width="1.5"
                                                  stroke-miterlimit="10" stroke-linecap="round"
                                                  stroke-linejoin="round"></path>
                                            <path opacity="0.4" d="M7 16H9.62" stroke="currentColor"
                                                  stroke-width="1.5"
                                                  stroke-miterlimit="10" stroke-linecap="round"
                                                  stroke-linejoin="round"></path>
                                            <path
                                                d="M23 17.75C23 18.73 22.72 19.67 22.24 20.45C21.96 20.93 21.61 21.35 21.2 21.69C20.28 22.51 19.08 23 17.75 23C16.6 23 15.54 22.63 14.68 22C14.11 21.59 13.63 21.06 13.26 20.45C12.78 19.67 12.5 18.73 12.5 17.75C12.5 16.1 13.26 14.61 14.47 13.66C15.37 12.93 16.52 12.5 17.75 12.5C18.98 12.5 20.11 12.92 21 13.63C22.22 14.59 23 16.08 23 17.75Z"
                                                stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10"
                                                stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path opacity="0.4"
                                                  d="M17.75 20.25C17.75 18.87 18.87 17.75 20.25 17.75C18.87 17.75 17.75 16.63 17.75 15.25C17.75 16.63 16.63 17.75 15.25 17.75C16.63 17.75 17.75 18.87 17.75 20.25Z"
                                                  stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                  stroke-linejoin="round"></path>
                                        </g>
                                    </svg>
                                    <span
                                        class="text-sm font-medium text-amber-700 dark:text-amber-400">@lang('adManagement.ready_errors')</span>
                                </div>
                                <div id="sample_errors" class="flex flex-wrap gap-2">
                                    @foreach($sample_errors as $error)
                                        <button wire:click="reject('{{ $error }}')"
                                                class="px-3 py-1.5 bg-amber-100 hover:bg-amber-200 dark:bg-amber-800 dark:hover:bg-amber-700 text-amber-800 dark:text-amber-100 rounded-lg text-sm transition-colors duration-200 hover:shadow-md">
                                            {{ $error }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="grid grid-cols-1 gap-3 mt-6">
                                <button wire:loading.class="cursor-not-allowed opacity-70" wire:target="reject"
                                        wire:click="reject"
                                        class="group relative px-4 py-3.5 text-white font-medium rounded-xl bg-rose-600 hover:bg-rose-700 dark:bg-rose-700 dark:hover:bg-rose-800 shadow-md transition-all duration-300 overflow-hidden"
                                        type="button">
                                        <span class="relative z-10 flex items-center justify-center gap-2">
                                            @lang('adManagement.submit_error_and_reject')
                                            <svg class="transition-transform duration-300 size-5 group-hover:rotate-12"
                                                 viewBox="0 0 24 24" fill="none"
                                                 xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                   stroke-linejoin="round"></g>
                                                <g id="SVGRepo_iconCarrier">
                                                    <path opacity="0.5"
                                                          d="M16 4C18.175 4.01211 19.3529 4.10856 20.1213 4.87694C21 5.75562 21 7.16983 21 9.99826V15.9983C21 18.8267 21 20.2409 20.1213 21.1196C19.2426 21.9983 17.8284 21.9983 15 21.9983H9C6.17157 21.9983 4.75736 21.9983 3.87868 21.1196C3 20.2409 3 18.8267 3 15.9983V9.99826C3 7.16983 3 5.75562 3.87868 4.87694C4.64706 4.10856 5.82497 4.01211 8 4"
                                                          stroke="CurrentColor" stroke-width="1.5"></path>
                                                    <path
                                                        d="M8 3.5C8 2.67157 8.67157 2 9.5 2H14.5C15.3284 2 16 2.67157 16 3.5V4.5C16 5.32843 15.3284 6 14.5 6H9.5C8.67157 6 8 5.32843 8 4.5V3.5Z"
                                                        stroke="CurrentColor" stroke-width="1.5"></path>
                                                    <path d="M14.5 11L9.50004 16M9.50002 11L14.5 16"
                                                          stroke="CurrentColor"
                                                          stroke-width="1.5" stroke-linecap="round"></path>
                                                </g>
                                            </svg>
                                        </span>
                                </button>

                                @if($latestTopUpRequest && in_array($latestTopUpRequest->status, ['pending', 'accepted']))
                                    <button wire:loading.class="cursor-not-allowed opacity-70"
                                            wire:target="reject_fake_receipt"
                                            wire:click="reject_fake_receipt"
                                            class="group relative px-4 py-3.5 text-white font-medium rounded-xl bg-amber-600 hover:bg-amber-700 dark:bg-amber-700 dark:hover:bg-amber-800 shadow-md transition-all duration-300 overflow-hidden"
                                            type="button">
                                            <span class="relative z-10 flex items-center justify-center gap-2">
                                                رد آگهی + رد رسید فیک
                                                <svg
                                                    class="transition-transform duration-300 size-5 group-hover:rotate-12"
                                                    viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                                    stroke="CurrentColor">
                                                    <path d="M12 9V13M12 17H12.01" stroke="CurrentColor"
                                                          stroke-width="1.5"
                                                          stroke-linecap="round" stroke-linejoin="round"></path>
                                                    <path
                                                        d="M10.6157 3.8918L2.39067 18.0058C1.53467 19.4758 2.59867 21.3 4.30967 21.3H19.6897C21.4007 21.3 22.4647 19.4758 21.6087 18.0058L13.3837 3.8918C12.5287 2.4228 11.4707 2.4228 10.6157 3.8918Z"
                                                        stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round"></path>
                                                </svg>
                                            </span>
                                    </button>
                                @endif

                                <button wire:loading.class="cursor-not-allowed opacity-70" wire:target="confirm"
                                        wire:click="confirm()"
                                        class="group relative px-4 py-3.5 text-white font-medium rounded-xl bg-blue-500 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800 shadow-md transition-all duration-300 overflow-hidden"
                                        type="button">
                                        <span class="relative z-10 flex items-center justify-center gap-2">
                                            @lang('adManagement.confirm_and_publish_ad')
                                            <svg class="transition-transform duration-300 size-5 group-hover:scale-110"
                                                 viewBox="0 0 24 24" fill="none"
                                                 xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                   stroke-linejoin="round"></g>
                                                <g id="SVGRepo_iconCarrier">
                                                    <path opacity="0.5"
                                                          d="M16 4C18.175 4.01211 19.3529 4.10856 20.1213 4.87694C21 5.75562 21 7.16983 21 9.99826V15.9983C21 18.8267 21 20.2409 20.1213 21.1196C19.2426 21.9983 17.8284 21.9983 15 21.9983H9C6.17157 21.9983 4.75736 21.9983 3.87868 21.1196C3 20.2409 3 18.8267 3 15.9983V9.99826C3 7.16983 3 5.75562 3.87868 4.87694C4.64706 4.10856 5.82497 4.01211 8 4"
                                                          stroke="CurrentColor" stroke-width="1.5"></path>
                                                    <path d="M9 13.4L10.7143 15L15 11" stroke="CurrentColor"
                                                          stroke-width="1.5"
                                                          stroke-linecap="round" stroke-linejoin="round"></path>
                                                    <path
                                                        d="M8 3.5C8 2.67157 8.67157 2 9.5 2H14.5C15.3284 2 16 2.67157 16 3.5V4.5C16 5.32843 15.3284 6 14.5 6H9.5C8.67157 6 8 5.32843 8 4.5V3.5Z"
                                                        stroke="CurrentColor" stroke-width="1.5"></path>
                                                </g>
                                            </svg>
                                        </span>
                                </button>
                            </div>
                        </div>

                        <!-- Tools and Actions Section -->
                        <div class="w-full space-y-4 basis-2/5 xl:basis-2/5">

                            <!-- Likes Card -->
                            <div
                                class="p-5 transition-all duration-300 bg-white border border-gray-200 dark:bg-slate-900 dark:border-gray-700 rounded-2xl hover:shadow-xl">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 bg-pink-100 dark:bg-pink-900/30 rounded-xl">
                                            <svg class="text-pink-600 size-6 dark:text-pink-400" viewBox="0 0 24 24"
                                                 fill="currentColor">
                                                <path
                                                    d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="text-sm font-medium text-gray-700 dark:text-gray-300">@lang('adManagement.likes_count_label')</h3>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">تعداد
                                                علاقه‌مندی‌ها</p>
                                        </div>
                                    </div>
                                    <span
                                        class="px-3 py-1 text-xs font-medium text-pink-600 rounded-full bg-pink-50 dark:bg-pink-900/20 dark:text-pink-400">
                                            {{ $ad->likes_count ?? 0 }}
                                        </span>
                                </div>
                                <input wire:model="likes_count" wire:change="update_likes" name="likes_count"
                                       value="@if($ad->likes_count != 0) {{ $ad->likes_count }} @endif"
                                       type="number"
                                       placeholder="0"
                                       class="w-full px-4 py-3 text-2xl font-bold text-center transition-all duration-200 border border-gray-200 rounded-xl dark:border-gray-700 bg-gray-50 dark:bg-slate-800 focus:ring-2 focus:ring-pink-500 focus:border-transparent"/>
                            </div>

                            <!-- Link Card -->
                            <div
                                class="p-5 transition-all duration-300 bg-white border border-gray-200  dark:bg-slate-900 dark:border-gray-700 rounded-2xl hover:shadow-xl">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 bg-blue-100 dark:bg-blue-900/30 rounded-xl">
                                            <svg class="text-blue-600 size-6 dark:text-blue-400" viewBox="0 0 24 24"
                                                 fill="none" stroke="currentColor">
                                                <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"
                                                      stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"
                                                      stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="text-sm font-medium text-gray-700 dark:text-gray-300">@lang('adManagement.ad_link_title')</h3>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">@lang('adManagement.ad_external_link')</p>
                                        </div>
                                    </div>
                                    @if($ad->link)
                                        <a href="{{ $ad->link }}" target="_blank"
                                           class="px-2 py-1 text-xs font-medium text-blue-600 transition-colors rounded-full bg-blue-50 dark:bg-blue-900/20 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900/40">
                                            @lang('adManagement.view')
                                        </a>
                                    @endif
                                </div>
                                <input wire:model="ad_link" wire:change="update_link" name="ad_link"
                                       value="{{ $ad->link }}"
                                       type="url"
                                       dir="ltr"
                                       placeholder="https://example.com"
                                       class="w-full px-4 py-3 font-medium text-left transition-all duration-200 border border-gray-200 rounded-xl dark:border-gray-700 bg-gray-50 dark:bg-slate-800 focus:ring-2 focus:ring-blue-500 focus:border-transparent"/>
                            </div>

                            <!-- Actions Grid -->
                            <div class="grid grid-cols-2 gap-3">
                                <!-- Location -->
                                <a href="{{route('select_location' ,['ad' => $ad])}}"
                                   class="flex flex-col items-center justify-center gap-3 p-4 transition-all duration-300 bg-white border border-gray-200 group dark:bg-slate-900 dark:border-gray-700 rounded-2xl  hover:border-blue-300 dark:hover:border-blue-700"
                                   wire:navigate>
                                    <div
                                        class="p-3 transition-transform duration-300 bg-blue-50 dark:bg-blue-900/20 rounded-xl group-hover:scale-110">
                                        <svg class="text-blue-600 size-7 dark:text-blue-400" viewBox="0 0 24 24"
                                             fill="none" stroke="currentColor">
                                            <path
                                                d="M12 13.4299C13.7231 13.4299 15.12 12.0331 15.12 10.3099C15.12 8.58681 13.7231 7.18994 12 7.18994C10.2769 7.18994 8.88 8.58681 8.88 10.3099C8.88 12.0331 10.2769 13.4299 12 13.4299Z"
                                                stroke-width="1.5"/>
                                            <path
                                                d="M3.62001 8.49C5.59001 -0.169998 18.42 -0.159997 20.38 8.5C21.53 13.58 18.37 17.88 15.6 20.54C13.59 22.48 10.41 22.48 8.39001 20.54C5.63001 17.88 2.47001 13.57 3.62001 8.49Z"
                                                stroke-width="1.5"/>
                                        </svg>
                                    </div>
                                    <span
                                        class="text-sm font-medium text-center text-gray-700 dark:text-gray-300">@lang('categories.location')</span>
                                </a>

                                @if(\App\Helpers\Configs::get('Brands_module'))
                                    <!-- Brand -->
                                    <a href="{{route('select_brand', ['ad' => $ad])}}"
                                       class="flex flex-col items-center justify-center gap-3 p-4 transition-all duration-300 bg-white border border-gray-200 group dark:bg-slate-900 dark:border-gray-700 rounded-2xl  hover:border-blue-300 dark:hover:border-blue-700"
                                       wire:navigate>
                                        <div
                                            class="p-3 transition-transform duration-300 bg-blue-50 dark:bg-blue-900/20 rounded-xl group-hover:scale-110">
                                            <svg class="text-blue-600 size-7 dark:text-blue-400"
                                                 viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                <path
                                                    d="M19 3H16C14.8954 3 14 3.89543 14 5V8C14 9.10457 14.8954 10 16 10H19C20.1046 10 21 9.10457 21 8V5C21 3.89543 20.1046 3 19 3Z"
                                                    stroke-width="1.5"/>
                                                <path
                                                    d="M8 3H5C3.89543 3 3 3.89543 3 5V8C3 9.10457 3.89543 10 5 10H8C9.10457 10 10 9.10457 10 8V5C10 3.89543 9.10457 3 8 3Z"
                                                    stroke-width="1.5"/>
                                                <path
                                                    d="M19 14H16C14.8954 14 14 14.8954 14 16V19C14 20.1046 14.8954 21 16 21H19C20.1046 21 21 20.1046 21 19V16C21 14.8954 20.1046 14 19 14Z"
                                                    stroke-width="1.5"/>
                                                <path
                                                    d="M8 14H5C3.89543 14 3 14.8954 3 16V19C3 20.1046 3.89543 21 5 21H8C9.10457 21 10 20.1046 10 19V16C10 14.8954 9.10457 14 8 14Z"
                                                    stroke-width="1.5"/>
                                            </svg>
                                        </div>
                                        <span
                                            class="text-sm font-medium text-center text-gray-700 dark:text-gray-300">{{ \App\Helpers\Configs::get('brand_title' , __('ui.brand')) }}</span>
                                    </a>
                                @endif

                                <!-- Wallet -->
                                <a href="{{route('user_balance' ,['user' => $ad->user])}}"
                                   class="flex flex-col items-center justify-center gap-3 p-4 transition-all duration-300 bg-white border border-gray-200 group dark:bg-slate-900 dark:border-gray-700 rounded-2xl  hover:border-blue-300 dark:hover:border-blue-700"
                                   wire:navigate>
                                    <div
                                        class="p-3 transition-transform duration-300 bg-blue-50 dark:bg-blue-900/20 rounded-xl group-hover:scale-110">
                                        <svg class="size-7 text-blue-600 dark:text-blue-400"
                                             viewBox="0 0 24 24" fill="currentColor">
                                            <path
                                                d="M6.25 14.75C6.25 15.1642 6.58579 15.5 7 15.5C7.41421 15.5 7.75 15.1642 7.75 14.75V8.75C7.75 8.33579 7.41421 8 7 8C6.58579 8 6.25 8.33579 6.25 8.75V14.75Z"/>
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                  d="M21.1884 8.00377C21.1262 7.99995 21.0584 7.99998 20.9881 8L20.9706 8.00001H18.2149C15.9435 8.00001 14 9.73607 14 12C14 14.2639 15.9435 16 18.2149 16H20.9706L20.9881 16C21.0584 16 21.1262 16 21.1884 15.9962C22.111 15.9397 22.927 15.2386 22.9956 14.2594C23.0001 14.1952 23 14.126 23 14.0619L23 14.0444V9.95556L23 9.93815C23 9.874 23.0001 9.80479 22.9956 9.74058C22.927 8.76139 22.111 8.06034 21.1884 8.00377ZM17.9706 13.0667C18.5554 13.0667 19.0294 12.5891 19.0294 12C19.0294 11.4109 18.5554 10.9333 17.9706 10.9333C17.3858 10.9333 16.9118 11.4109 16.9118 12C16.9118 12.5891 17.3858 13.0667 17.9706 13.0667Z"/>
                                            <path opacity="0.5"
                                                  d="M21.1394 8.00152C21.1394 6.82091 21.0965 5.55447 20.3418 4.64658C20.2689 4.55894 20.1914 4.47384 20.1088 4.39124C19.3604 3.64288 18.4114 3.31076 17.239 3.15314C16.0998 2.99997 14.6442 2.99999 12.8064 3H10.6936C8.85583 2.99999 7.40019 2.99997 6.26098 3.15314C5.08856 3.31076 4.13961 3.64288 3.39124 4.39124C2.64288 5.13961 2.31076 6.08856 2.15314 7.26098C1.99997 8.40019 1.99999 9.85581 2 11.6936V11.8064C1.99999 13.6442 1.99997 15.0998 2.15314 16.239C2.31076 17.4114 2.64288 18.3604 3.39124 19.1088C4.13961 19.8571 5.08856 20.1892 6.26098 20.3469C7.40018 20.5 8.8558 20.5 10.6935 20.5H12.8064C14.6442 20.5 16.0998 20.5 17.239 20.3469C18.4114 20.1892 19.3604 19.8571 20.1088 19.1088C20.3133 18.9042 20.487 18.6844 20.6346 18.4486C21.0851 17.7291 21.1394 16.8473 21.1394 15.9985C21.0912 16 21.0404 16 20.9882 16L18.2149 16C15.9435 16 14 14.2639 14 12C14 9.73607 15.9435 8.00001 18.2149 8.00001L20.9881 8.00001C21.0403 7.99999 21.0912 7.99997 21.1394 8.00152Z"/>
                                        </svg>
                                    </div>
                                    <span
                                        class="text-sm font-medium text-center text-gray-700 dark:text-gray-300">@lang('adManagement.wallet')</span>
                                </a>

                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <script>

        function loadVenoBox() {
            // Remove all existing VenoBox instances
            document.querySelectorAll('.ad-image').forEach(function (element) {
                if (element.venobox) {
                    try {
                        element.venobox.destroy();
                    } catch (e) {
                        console.log('VenoBox destroy error:', e);
                    }
                }
            });

            // Clear any existing VenoBox data
            document.querySelectorAll('.ad-image').forEach(function (element) {
                element.removeAttribute('data-venobox');
                element.classList.remove('venobox');
            });

            // Create new instance
            new VenoBox({
                selector: '.ad-image',
                numeration: true,
                infinigall: true,
                maxWidth: '600px',
                share: false,
                spinner: 'wander'
            });
        }

        // Listen for reinitialize event from sortable
        window.addEventListener('reinitialize-venobox', function () {
            setTimeout(function () {
                loadVenoBox();
            }, 200);
        });

        // Also listen for Livewire updates
        document.addEventListener('livewire:updated', function () {
            setTimeout(function () {
                loadVenoBox();
            }, 200);
        });

        // Listen for Livewire component updates specifically
        document.addEventListener('livewire:component-updated', function (event) {
            if (event.detail.component.name === 'listing::ad.dashboard-edit-ad-images') {
                setTimeout(function () {
                    loadVenoBox();
                }, 200);
            }
        });

        // SEO Analysis Functions
        const seoTranslations = {
            titleInStandardRange: '{{ __('adManagement.title_in_standard_range') }}',
            titleTooShort: '{{ __('adManagement.title_too_short') }}',
            titleTooLong: '{{ __('adManagement.title_too_long') }}',
            titleLengthLabel: '{{ __('adManagement.title_length_label', ['count' => ':count']) }}',
            adTextSufficient: '{{ __('adManagement.ad_text_sufficient') }}',
            adTextInsufficient: '{{ __('adManagement.ad_text_insufficient') }}',
            wordCountLabel: '{{ __('adManagement.word_count_label', ['count' => ':count']) }}',
            adHasImage: '{{ __('adManagement.ad_has_image') }}',
            adNoImage: '{{ __('adManagement.ad_no_image') }}'
        };

        function initSeoAnalysis() {
            // Wait for page to fully load
            function runSeoAnalysis() {
                setTimeout(function () {
                    if (typeof updateSeoAnalysis === 'function') {
                        updateSeoAnalysis();
                    }
                }, 500);
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', runSeoAnalysis);
            } else {
                runSeoAnalysis();
            }

            // Also listen for Livewire load events
            if (typeof Livewire !== 'undefined') {
                Livewire.hook('morph.updated', function () {
                    setTimeout(function () {
                        if (typeof updateSeoAnalysis === 'function') {
                            updateSeoAnalysis();
                        }
                    }, 300);
                });
            }
        }

        function getDescriptionContent() {
            let content = '';

            // Check if TinyMCE is available and has content
            if (typeof tinymce !== 'undefined') {
                const editor = tinymce.get('editor');
                if (editor) {
                    try {
                        // Get plain text from TinyMCE
                        content = editor.getContent({format: 'text'});
                        if (content && content.trim()) {
                            return content;
                        }
                    } catch (e) {
                        // TinyMCE might not be ready yet
                        console.log('TinyMCE not ready:', e);
                    }
                }
            }

            // Fallback to textarea
            const descInput = document.getElementById('description');
            if (descInput) {
                content = descInput.value || '';
                // Strip HTML tags if present
                if (content) {
                    const tempDiv = document.createElement('div');
                    tempDiv.innerHTML = content;
                    content = tempDiv.textContent || tempDiv.innerText || '';
                }
                return content;
            }

            return '';
        }

        function updateSeoAnalysis() {
            const titleInput = document.getElementById('seo_title_input');
            const descriptionContent = getDescriptionContent();
            const hasImage = {{ !empty($ad->thumb) ? 'true' : 'false' }};

            if (titleInput) {
                updateTitleAnalysis(titleInput.value);
            }
            updateDescriptionAnalysis(descriptionContent);
            updateImageAnalysis(hasImage);
        }

        function updateTitleAnalysis(title) {
            const length = title ? title.length : 0;
            let status = 'success';
            let progress = 100;

            if (length < 30) {
                status = 'error';
                progress = (length / 30) * 50;
            } else if (length > 60) {
                status = 'error';
                progress = 100;
            } else {
                progress = 50 + ((length - 30) / 30) * 50;
            }

            const card = document.getElementById('seo_title_card');
            const successIcon = document.getElementById('seo_title_success_icon');
            const errorIcon = document.getElementById('seo_title_error_icon');
            const message = document.getElementById('seo_title_message');
            const lengthText = document.getElementById('seo_title_length');
            const progressBar = document.getElementById('seo_title_progress');

            if (status === 'success') {
                card.className = 'flex items-start gap-3 p-3 rounded-lg bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800';
                successIcon.style.display = 'block';
                errorIcon.style.display = 'none';
                message.className = 'text-sm font-medium text-green-800 dark:text-green-300';
                message.textContent = seoTranslations.titleInStandardRange;
                lengthText.className = 'mt-1 text-xs text-green-600 dark:text-green-400';
                progressBar.className = 'h-full transition-all duration-300 rounded-full bg-green-500';
            } else {
                card.className = 'flex items-start gap-3 p-3 rounded-lg bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800';
                successIcon.style.display = 'none';
                errorIcon.style.display = 'block';
                message.className = 'text-sm font-medium text-amber-800 dark:text-amber-300';
                if (length < 30) {
                    message.textContent = seoTranslations.titleTooShort;
                } else {
                    message.textContent = seoTranslations.titleTooLong;
                }
                lengthText.className = 'mt-1 text-xs text-amber-600 dark:text-amber-400';
                progressBar.className = 'h-full transition-all duration-300 rounded-full bg-amber-500';
            }

            lengthText.textContent = seoTranslations.titleLengthLabel.replace(':count', length);
            progressBar.style.width = Math.min(progress, 100) + '%';
        }

        function updateDescriptionAnalysis(description) {
            const text = description ? description.trim() : '';
            const wordCount = text ? text.split(/\s+/).length : 0;
            const status = wordCount >= 400 ? 'success' : 'error';
            const progress = Math.min((wordCount / 400) * 100, 100);

            const card = document.getElementById('seo_description_card');
            const successIcon = document.getElementById('seo_description_success_icon');
            const errorIcon = document.getElementById('seo_description_error_icon');
            const message = document.getElementById('seo_description_message');
            const lengthText = document.getElementById('seo_description_length');
            const progressBar = document.getElementById('seo_description_progress');

            if (status === 'success') {
                card.className = 'flex items-start gap-3 p-3 rounded-lg bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800';
                successIcon.style.display = 'block';
                errorIcon.style.display = 'none';
                message.className = 'text-sm font-medium text-green-800 dark:text-green-300';
                message.textContent = seoTranslations.adTextSufficient;
                lengthText.className = 'mt-1 text-xs text-green-600 dark:text-green-400';
                progressBar.className = 'h-full transition-all duration-300 rounded-full bg-green-500';
            } else {
                card.className = 'flex items-start gap-3 p-3 rounded-lg bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800';
                successIcon.style.display = 'none';
                errorIcon.style.display = 'block';
                message.className = 'text-sm font-medium text-amber-800 dark:text-amber-300';
                message.textContent = seoTranslations.adTextInsufficient;
                lengthText.className = 'mt-1 text-xs text-amber-600 dark:text-amber-400';
                progressBar.className = 'h-full transition-all duration-300 rounded-full bg-amber-500';
            }

            lengthText.textContent = seoTranslations.wordCountLabel.replace(':count', wordCount);
            progressBar.style.width = progress + '%';
        }

        function updateImageAnalysis(hasImage) {
            const status = hasImage ? 'success' : 'error';
            const card = document.getElementById('seo_image_card');
            const successIcon = document.getElementById('seo_image_success_icon');
            const errorIcon = document.getElementById('seo_image_error_icon');
            const message = document.getElementById('seo_image_message');

            if (status === 'success') {
                card.className = 'flex items-start gap-3 p-3 rounded-lg bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800';
                successIcon.style.display = 'block';
                errorIcon.style.display = 'none';
                message.className = 'text-sm font-medium text-blue-800 dark:text-blue-300';
                message.textContent = seoTranslations.adHasImage;
            } else {
                card.className = 'flex items-start gap-3 p-3 rounded-lg bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800';
                successIcon.style.display = 'none';
                errorIcon.style.display = 'block';
                message.className = 'text-sm font-medium text-amber-800 dark:text-amber-300';
                message.textContent = seoTranslations.adNoImage;
            }
        }

        // Video upload function for edit page
        function uploadVideoFileEdit(input) {
            if (!input.files || !input.files[0]) {
                return;
            }

            const file = input.files[0];
            const maxSize = 100 * 1024 * 1024; // 100MB
            const allowedTypes = ['video/mp4', 'video/quicktime', 'video/x-msvideo', 'video/webm'];

            if (file.size > maxSize) {
                alert('@lang('ads.max_size'): 100MB');
                input.value = '';
                return;
            }

            if (!allowedTypes.includes(file.type)) {
                alert('@lang('ads.video_formats'): MP4, MOV, AVI, WebM');
                input.value = '';
                return;
            }

            const formData = new FormData();
            formData.append('file', file);
            formData.append('_token', '{{ csrf_token() }}');

            // Show progress bar
            const uploadArea = document.getElementById('video-upload-area-edit');
            const uploadContent = document.getElementById('video-upload-content-edit');
            const progressDiv = document.getElementById('video-upload-progress-edit');
            const progressBar = document.getElementById('video-progress-bar-edit');
            const percentSpan = document.getElementById('video-upload-percent-edit');
            const sizeSpan = document.getElementById('video-upload-size-edit');

            if (uploadContent) uploadContent.classList.add('hidden');
            if (progressDiv) progressDiv.classList.remove('hidden');

            const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);
            sizeSpan.textContent = `0 MB / ${fileSizeMB} MB`;

            // Use XMLHttpRequest for progress tracking
            const xhr = new XMLHttpRequest();

            // Update progress
            xhr.upload.addEventListener('progress', function (e) {
                if (e.lengthComputable) {
                    const percentComplete = Math.round((e.loaded / e.total) * 100);
                    const uploadedMB = (e.loaded / (1024 * 1024)).toFixed(2);

                    progressBar.style.width = percentComplete + '%';
                    percentSpan.textContent = percentComplete + '%';
                    sizeSpan.textContent = `${uploadedMB} MB / ${fileSizeMB} MB`;
                }
            });

            // Handle completion
            xhr.addEventListener('load', function () {
                if (xhr.status === 200) {
                    try {
                        const data = JSON.parse(xhr.responseText);
                        if (data.success) {
                            progressBar.style.width = '100%';
                            percentSpan.textContent = '100%';
                            setTimeout(() => {
                                location.reload();
                            }, 500);
                        } else {
                            alert(data.error || '@lang('ads.error_deleting_video')');
                            location.reload();
                        }
                    } catch (e) {
                        alert('@lang('ads.error_processing_server_response')');
                        location.reload();
                    }
                } else {
                    alert('@lang('ads.error_uploading_video')');
                    location.reload();
                }
            });

            // Handle errors
            xhr.addEventListener('error', function () {
                alert('@lang('ads.error_uploading_video')');
                location.reload();
            });

            // Send request
            xhr.open('POST', '{{ route('ajaxStoreVideo', ['ad' => $ad]) }}');
            xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');
            xhr.send(formData);
        }

        // Delete uploaded video function
        function deleteUploadedVideo(videoId) {
            if (!confirm('@lang('ads.confirm_delete_video')')) {
                return;
            }

            const url = '{{ route('deleteVideo', ['ad' => $ad, 'video' => 'VIDEO_ID']) }}'.replace('VIDEO_ID', videoId);
            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                },
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.error || '@lang('ads.error_deleting_video')');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('@lang('ads.error_deleting_video')');
                });
        }
    </script>

    <div x-init="loadVenoBox()" class="h-14 md:hidden"></div>
</div>
