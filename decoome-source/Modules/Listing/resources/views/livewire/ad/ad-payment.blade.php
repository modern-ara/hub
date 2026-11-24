<div class="max-w-3xl mx-auto">
    <!-- Header Section -->
    <div
        class="p-8 mb-6 border shadow-sm bg-slate-50/90 dark:bg-slate-900 border-slate-200/70 dark:border-slate-800 rounded-3xl">
        <div class="text-center">
            <!-- Icon -->
            <div class="flex justify-center mb-6">
                <div class="relative">
                    <div
                        class="relative p-5 shadow-sm bg-white border dark:bg-slate-800 border-slate-200 dark:border-slate-700 rounded-2xl">
                        <svg class="text-blue-600 size-16 dark:text-blue-400" fill="currentColor"
                             viewBox="0 0 508.001 508.001"
                             xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M496.1,175.188l-123.1-123l-39.8-39.8c-16.5-16.5-43.4-16.5-59.9,0l-181,180.7h-50c-23.3,0-42.3,19-42.3,42.3v230.3 c0,23.3,19,42.3,42.4,42.3H400c23.4,0,42.4-19,42.4-42.3v-176.9l53.8-53.7C504.1,227.088,518.3,197.288,496.1,175.188z M293.2,32.288c5.5-5.5,14.5-5.5,20,0l29.8,29.9l-131,130.9h-79.7L293.2,32.288z M400,479.788H42.4c-7.8,0-14.1-6.3-14.1-14.1 v-159.9h385.8v159.9h0C414.1,473.488,407.8,479.788,400,479.788z M414.1,277.588H28.3v-42.2c0-7.8,6.3-14.1,14.1-14.1H400 c7.8,0,14.1,6.3,14.1,14.1V277.588z M476.1,215.088l-33.8,33.8v-13.5c0-23.3-19-42.3-42.4-42.3h-148l111.1-111l113.2,113.1 C484.3,203.288,478.8,212.488,476.1,215.088z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Title -->
            <h2 class="mb-2 text-2xl font-bold text-gray-900 md:text-3xl dark:text-white">
                @lang('wallet.pay_ad_cost')
            </h2>
        </div>
    </div>

    @if(count($configs))
        <!-- Options Section -->
        <div
            class="p-6 mb-6 bg-white border border-gray-100 shadow-md dark:bg-slate-800 rounded-2xl dark:border-slate-700">
            <div class="space-y-4">
                @if(in_array( 'exchangeable' , $configs))
                    <!-- Exchangeable Toggle -->
                    <div
                        class="relative overflow-hidden transition-all duration-200 bg-white border rounded-lg shadow-sm dark:bg-slate-800 border-slate-200 dark:border-slate-700 hover:shadow-md">
                        <label class="flex items-center justify-between w-full px-4 py-3 cursor-pointer md:px-6">
                            <div class="flex items-center flex-1 gap-3">
                                <div
                                    class="flex items-center justify-center text-blue-600 rounded-lg w-9 h-9 bg-blue-50 dark:bg-blue-900/20 dark:text-blue-400">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg"
                                         stroke="currentColor">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                           stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path d="M8 7h8m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"
                                                  stroke="currentColor"
                                                  stroke-width="2" stroke-linecap="round"
                                                  stroke-linejoin="round"></path>
                                        </g>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-slate-900 dark:text-slate-100">
                            @text('ui.want_to_exchange')
                        </span>
                            </div>
                            <input name="exchangeable" type="checkbox" wire:model="badges" value="exchangeable"
                                   class="sr-only peer">
                            <div
                                class="relative w-11 h-6 bg-gray-200 rounded-full dark:bg-gray-700 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 transition-colors duration-200 peer-checked:bg-blue-600 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600"></div>
                        </label>
                    </div>
                @endif
            </div>
        </div>
    @endif

    @if(\App\Helpers\Configs::get('show_boosts_in_ad_submit', 1))
    <!-- Boost Section -->
    <div class="p-6 mb-6 bg-white border border-gray-100 shadow-md dark:bg-slate-800 rounded-2xl dark:border-slate-700">
        <h3 class="mb-4 text-base font-semibold text-slate-900 dark:text-slate-100">ارتقا آگهی</h3>
        <div class="space-y-4">
            @if(!empty($availableBoosts['social_share']) && \App\Helpers\Configs::get('share_ad_in_social_networls', 0) && !\App\Helpers\Configs::get('auto_share_ad_in_social_networls', 0))
                <label
                    class="relative block p-4 transition-all duration-200 bg-white border cursor-pointer group dark:bg-slate-800 rounded-2xl hover:shadow-sm {{ !empty($selectedBoosts['social_share']) ? 'border-blue-500 ring-2 ring-blue-500/20' : 'border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-500' }}">
                    <div class="flex items-start gap-4">
                        <div
                            class="flex items-center justify-center flex-shrink-0 w-11 h-11 transition-colors rounded-lg bg-blue-50 dark:bg-blue-900/30">
                            <svg class="size-6 text-blue-500" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M12 9C10.3431 9 9 7.65685 9 6C9 4.34315 10.3431 3 12 3C13.6569 3 15 4.34315 15 6C15 7.65685 13.6569 9 12 9Z"
                                    stroke="currentColor" stroke-width="1.5"></path>
                                <path
                                    d="M5.5 21C3.84315 21 2.5 19.6569 2.5 18C2.5 16.3431 3.84315 15 5.5 15C7.15685 15 8.5 16.3431 8.5 18C8.5 19.6569 7.15685 21 5.5 21Z"
                                    stroke="currentColor" stroke-width="1.5"></path>
                                <path
                                    d="M18.5 21C16.8431 21 15.5 19.6569 15.5 18C15.5 16.3431 16.8431 15 18.5 15C20.1569 15 21.5 16.3431 21.5 18C21.5 19.6569 20.1569 21 18.5 21Z"
                                    stroke="currentColor" stroke-width="1.5"></path>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <h4 class="text-base font-semibold text-slate-900 dark:text-white">انتشار در شبکه های
                                    اجتماعی</h4>
                                <span
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 whitespace-nowrap">
                                {{ number_format($boostPrices['social_share']) }} {{ \App\Helpers\Configs::getCurrency() }}
                            </span>
                            </div>
                            <p class="text-sm leading-relaxed text-slate-600 dark:text-slate-400">انتشار خودکار آگهی در
                                شبکه‌های اجتماعی.</p>
                            @php
                                $socialNetworks = [
                                    ['key' => 'share_in_bale', 'label' => 'بله', 'channel_key' => 'bale_channel_id', 'bg' => 'bg-[#00b791] text-white'],
                                    ['key' => 'share_in_eitaa', 'label' => 'ایتا', 'channel_key' => 'eitaa_channel_id', 'bg' => 'bg-[#ef7f19] text-white'],
                                    ['key' => 'share_in_rubika', 'label' => 'روبیکا', 'channel_key' => 'rubika_channel_id', 'bg' => 'bg-[#794384] text-white'],
                                    ['key' => 'share_in_telegram', 'label' => 'تلگرام', 'channel_key' => 'telegram_channel_id', 'bg' => 'bg-[#2AABEE] text-white'],
                                    ['key' => 'share_in_splus', 'label' => 'سروش+', 'channel_key' => 'splus_channel_id', 'bg' => 'bg-[#154d96] text-white'],
                                ];
                                $activeNetworks = [];
                                if ((int) \App\Helpers\Configs::get('share_ad_in_social_networls', 0) === 1) {
                                    foreach ($socialNetworks as $network) {
                                        if ((int) \App\Helpers\Configs::get($network['key'], 0) === 1) {
                                            $channelRaw = trim((string) \App\Helpers\Configs::get($network['channel_key'], ''));
                                            $channelRaw = ltrim($channelRaw, '@');
                                            if ($channelRaw === '' || $channelRaw === '#') {
                                                $channelRaw = '—';
                                            }
                                            $network['channel_id'] = $channelRaw;
                                            $activeNetworks[] = $network;
                                        }
                                    }
                                }
                            @endphp
                            @if(count($activeNetworks))
                                <div class="grid grid-cols-1 gap-2 mt-3 sm:grid-cols-2">
                                    @foreach($activeNetworks as $network)
                                        <div
                                            class="relative overflow-hidden border group rounded-2xl border-slate-200/80 dark:border-slate-700 bg-white/90 dark:bg-slate-900/60">
                                            <div class="flex items-center gap-2 px-2.5 py-2">
                                        <span
                                            class="inline-flex items-center justify-center w-7 h-7 rounded-md shadow-sm {{ $network['bg'] }}">
                                            @if($network['key'] === 'share_in_bale')
                                                <svg class="size-4 fill-current" xmlns="http://www.w3.org/2000/svg"
                                                     viewBox="0 0 1000 999.63">
                                                    <path
                                                        d="M1009.65,466.44c-1.3-21.39-5-42.79-9.7-63.78C987.56,346,964.66,291.8,933.47,242.91,863.09,132.24,747.53,51,619,24a411.57,411.57,0,0,0-57.28-9.1,443.14,443.14,0,0,0-76.38-1.7,388.45,388.45,0,0,0-61.88,7.2c-18.7,2.6-36.89,7.8-55,12.69-16.9,5.3-33.69,11.3-50.09,18.2a469.62,469.62,0,0,0-45.78,22.09,437.61,437.61,0,0,0-42.69,26.29,100.06,100.06,0,0,1-10.6,6.8c-34.19-26-68.78-51.38-104.77-74.77-9.89-6.1-19.49-13-30.59-16.7-18.19-6.4-39.48-1.5-53.78,11.5C16.55,38.57,10.66,57.37,12.26,75.26c.1,23.79-.1,47.69.2,71.48-.3,24-.1,48.18-.2,72.18s-.1,48,.1,72q-.3,42,0,83.87-.3,40.78.1,81.57c.2,34-1.6,68.18,2.19,102.07,2.7,34.89,9.9,69.48,20.3,102.77,47.38,154.85,175.24,283,330.8,328.3l.1.6c32.39,9.6,65.68,16.7,99.27,19.29,37.28,3.6,75.07,3.5,112.16-2.19,19.9-1.5,39.39-6.4,58.88-10.7A566.24,566.24,0,0,0,702,974.59c20.1-8.6,40-17.9,58.89-29.1a455,455,0,0,0,48.38-31.59,496.83,496.83,0,0,0,51.28-43.48,486.75,486.75,0,0,0,35.19-38A500,500,0,0,0,926.27,792c8.6-12.79,16.6-26.09,24.3-39.49,7.89-15.19,15.49-30.39,22.29-46.08,7.4-18.8,14.7-37.69,19.89-57.18,4.4-16,9.2-32,10.8-48.49,4.2-17.39,6.1-35.69,6.8-53.48A412.52,412.52,0,0,0,1009.65,466.44Z"
                                                        transform="translate(-12 -12.19)"/>
                                                </svg>
                                            @elseif($network['key'] === 'share_in_eitaa')
                                                <svg class="size-4 fill-current" viewBox="0 0 24 24"
                                                     xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="m5.968 23.942a6.624 6.624 0 0 1 -2.332-.83c-1.62-.929-2.829-2.593-3.217-4.426-.151-.717-.17-1.623-.15-7.207.019-6.009.005-5.699.291-6.689.142-.493.537-1.34.823-1.767 1.055-1.57 2.607-2.578 4.53-2.943.384-.073.94-.08 6.056-.08 6.251 0 6.045-.009 7.066.314a6.807 6.807 0 0 1 4.314 4.184c.33.937.346 1.087.369 3.555l.02 2.23-.391.268c-.558.381-1.29 1.06-2.316 2.15-1.182 1.256-2.376 2.42-2.982 2.907-1.309 1.051-2.508 1.651-3.726 1.864-.634.11-1.682.067-2.302-.095-.553-.144-.517-.168-.726.464a6.355 6.355 0 0 0 -.318 1.546l-.031.407-.146-.03c-1.215-.241-2.419-1.285-2.884-2.5a3.583 3.583 0 0 1 -.26-1.219l-.016-.34-.309-.284c-.644-.59-1.063-1.312-1.195-2.061-.212-1.193.34-2.542 1.538-3.756 1.264-1.283 3.127-2.29 4.953-2.68.658-.14 1.818-.177 2.403-.075 1.138.198 2.067.773 2.645 1.639.182.271.195.31.177.555a.812.812 0 0 1 -.183.493c-.465.651-1.848 1.348-3.336 1.68-2.625.585-4.294-.142-4.033-1.759.026-.163.04-.304.031-.313-.032-.032-.293.104-.575.3-.479.334-.903.984-1.05 1.607-.036.156-.05.406-.034.65.02.331.053.454.192.736.092.186.275.45.408.589l.24.251-.096.122a4.845 4.845 0 0 0 -.677 1.217 3.635 3.635 0 0 0 -.105 1.815c.103.461.421 1.095.739 1.468.242.285.797.764.886.764.024 0 .044-.048.044-.106.001-.23.184-.973.326-1.327.423-1.058 1.351-1.96 2.82-2.74.245-.13.952-.47 1.572-.757 1.36-.63 2.103-1.015 2.511-1.305 1.176-.833 1.903-2.065 2.14-3.625.086-.57.086-1.634 0-2.207-.368-2.438-2.195-4.096-4.818-4.37-2.925-.307-6.648 1.953-8.942 5.427-1.116 1.69-1.87 3.565-2.187 5.443-.123.728-.169 2.08-.093 2.75.193 1.704.822 3.078 1.903 4.156a6.531 6.531 0 0 0 1.87 1.313c2.368 1.13 4.99 1.155 7.295.071.996-.469 1.974-1.196 3.023-2.25 1.02-1.025 1.71-1.88 3.592-4.458 1.04-1.423 1.864-2.368 2.272-2.605l.15-.086-.019 3.091c-.018 2.993-.022 3.107-.123 3.561-.6 2.678-2.54 4.636-5.195 5.242l-.468.107-5.775.01c-4.734.008-5.85-.002-6.19-.056z"/>
                                                </svg>
                                            @elseif($network['key'] === 'share_in_rubika')
                                                <svg class="w-5 h-5 fill-current" xmlns="http://www.w3.org/2000/svg"
                                                     viewBox="0 0 495.37 543.04">
                                        <path
                                            d="M246.07,0h1.76c.48,42.73-.25,128.44-.25,128.44-40.86-22.92-82-45.3-122.84-68.29q40.13-22.81,80.32-45.51c12.69-7.16,26.33-13.31,41-14.64Z"
                                            opacity="0.5" fill="CurrentColor"></path>
                                        <path
                                            d="M247.73,0h3C266.62,1.43,281,9,294.67,16.68Q332.91,38.25,371.05,60c-41,22.73-82.45,45.82-123.51,68.48-.35-42.73.63-85.77.15-128.5Z"
                                            opacity="0.7" fill="CurrentColor"></path>
                                        <path
                                            d="M124.77,60.11,247.61,128.4,123.92,200.66s-.06-45.85.08-68.71C123.89,108.21,124.77,60.11,124.77,60.11Z"
                                            opacity="0.5" fill="CurrentColor"></path>
                                        <path
                                            d="M371.19,60l.35.19c-.1,42.59,0,85.18,0,127.77-.07,4.17-.11,12.77-.11,12.77L247.62,128.45S330.2,82.76,371.23,60Z"
                                            opacity="0.7" fill="CurrentColor"></path>
                                        <path
                                            d="M371.44,60.21c27.28,15.51,54.37,31.36,81.47,47.17,13.11,7.36,27,15.52,34.16,29.39-38.38,21.25-115.68,64-115.68,64s-.06-8.61,0-12.78q0-63.89,0-127.77Z"
                                            opacity="0.5" fill="CurrentColor"></path>
                                        <path
                                            d="M46.5,105c25.65-15,78.19-44.88,78.19-44.88L124,200.66S47,158.21,8.71,137C17.05,122.13,32.11,113.12,46.5,105Z"
                                            opacity="0.7" fill="CurrentColor"></path>
                                        <path
                                            d="M0,193C.11,174.17-.23,154.15,8.66,137,47,158.21,123.92,200.66,123.92,200.66,82.55,224.58,41.38,248.86,0,272.81,0,246.21,0,219.62,0,193Z"
                                            opacity="0.7" fill="CurrentColor"></path>
                                        <path
                                            d="M487.07,136.77c7.54,14.1,8.64,30.5,8.22,46.19v90.11L371.41,200.76S448.69,158,487.07,136.77Z"
                                            opacity="0.7" fill="CurrentColor"></path>
                                        <path
                                            d="M0,272.81c41.35-24,82.52-48.23,123.89-72.15q-.06,70.29,0,140.56c-6.35-2.65-12.13-6.43-18.19-9.64C70.5,312.21,35.38,292.39,0,273.21v-.4Z"
                                            opacity="0.5" fill="CurrentColor"></path>
                                        <path
                                            d="M371.39,200.76s123.88,72.14,123.88,72.31c-41.17,22.82-123.87,68.6-123.87,68.6h0c.46-18.26-.13-36.46,0-54.73V200.76Z"
                                            opacity="0.5" fill="CurrentColor"></path>
                                        <path
                                            d="M0,273.21c35.36,19.21,70.43,39,105.7,58.4,6.06,3.21,11.84,7,18.19,9.64l.07.31Q67,374.79,10,408.05C6,402,4,394.86,2.53,387.8.14,376,0,364,0,352v-78.8Z"
                                            opacity="0.7" fill="CurrentColor"></path>
                                        <path
                                            d="M495.27,273.07c.06,27.65,0,55.3,0,82.95.4,17.73-.12,36.62-9.57,52.25-34.2-20-114.33-66.6-114.33-66.6S454.1,295.89,495.27,273.07Z"
                                            opacity="0.5" fill="CurrentColor"></path>
                                        <path
                                            d="M10,408Q67,374.72,124,341.53c-.25,46.83.08,93.67-.16,140.49q-40.35-22.75-80.49-45.86C30.82,428.76,18,420.53,10,408Z"
                                            opacity="0.7" fill="CurrentColor"></path>
                                        <path
                                            d="M124,341.53c41.28,22.78,82.33,45.76,123.6,68.54-41.2,24-123.7,72-123.76,71.95.24-46.82-.09-93.66.16-140.49Z"
                                            opacity="0.5" fill="CurrentColor"></path>
                                        <path
                                            d="M371.2,341.76l.2-.09c.12,46.84-.25,93.69.19,140.53l-.31.15c-32.66-19.51-65.71-38.4-98.52-57.68-8.26-4.7-25.18-14.6-25.18-14.6S330,364.21,371.2,341.76Z"
                                            opacity="0.5" fill="CurrentColor"></path>
                                        <path
                                            d="M371.4,341.67h0c3.65,2.49,80.13,46.62,114.33,66.6-4.86,8.3-12.56,14.39-20.32,19.84-12.52,8.42-25.88,15.47-38.9,23.05-18.31,10.35-36.5,20.91-54.92,31-.44-46.84-.07-93.69-.19-140.53Z"
                                            opacity="0.7" fill="CurrentColor"></path>
                                        <path
                                            d="M247.58,410.07V543c-10.25-1.51-21.42-3.87-30.5-9.08C186,516.66,154.81,499.5,123.82,482,165,458,206.38,434.12,247.58,410.07Z"
                                            opacity="0.5" fill="CurrentColor"></path>
                                        <path
                                            d="M247.58,410.07s16.92,9.9,25.18,14.6c32.81,19.28,65.86,38.17,98.52,57.68q-47.79,26.44-95.57,53A62.47,62.47,0,0,1,249.84,543h-2.26Z"
                                            opacity="0.7" fill="CurrentColor"></path>
                                        <path d="M602.83,233.66" fill="CurrentColor"></path>
                                    </svg>
                                            @elseif($network['key'] === 'share_in_telegram')
                                                <svg class="size-4 fill-current" xmlns="http://www.w3.org/2000/svg"
                                                     viewBox="0 0 24 24">
                                                    <path
                                                        d="M9.036 15.604l-.398 5.601c.57 0 .817-.243 1.112-.533l2.665-2.549 5.525 4.039c1.013.558 1.736.264 1.995-.934l3.618-16.92c.32-1.49-.539-2.073-1.538-1.714L1.148 9.662c-1.443.558-1.421 1.358-.245 1.718l5.565 1.739 12.927-8.153c.609-.372 1.164-.167.707.205"/>
                                                </svg>
                                            @elseif($network['key'] === 'share_in_splus')
                                                <svg class="size-4 fill-current" xmlns="http://www.w3.org/2000/svg"
                                                     viewBox="0 0 977.48 1000">
                                                    <path
                                                        d="M781.85,1000H768.5l-5.16-2.68c-19.45-10.12-38.68-20.64-57.91-31.17-13.83-7.58-27.68-15.15-41.59-22.57-84.85,32.86-180.36,41.17-270.3,23.33A487.32,487.32,0,0,1,5.3,564C-.25,529.33-1.86,491.78.51,452.43c2.51-27.77,5.6-48.52,10.09-68a445.54,445.54,0,0,1,24.82-80.1,441.92,441.92,0,0,1,36.93-72.61C91,201,114.82,170.86,143,142.44c15.14-14.74,27-25.29,38.92-34.5C253.8,49.46,344.81,12,437.74,2.72l3.36-.31c5.7-.54,11.42-1,17.07-2L462.32,0l56.07.24c7,1,14.11,1.82,21.18,2.63,15.68,1.82,31.9,3.69,48.25,7.54a429.23,429.23,0,0,1,68.11,19.38c21.59,7.39,44.44,17.8,71.21,32.49A491.07,491.07,0,0,1,868.22,181.09a491.73,491.73,0,0,1,57,88.35,455.74,455.74,0,0,1,31.62,80.21,457.7,457.7,0,0,1,17.07,84.17A482.63,482.63,0,0,1,971.22,562a466.52,466.52,0,0,1-33.56,117.85c-28,66.13-71.79,126.49-127,175,0,5.27.1,10.53.16,15.81.34,32.52.69,66.14-1,99.44l-.23,4.75-2.05,4.29a90.5,90.5,0,0,1-5,8.76l-7,11.18Z"/>
                                                </svg>
                                            @endif
                                        </span>
                                                <div class="min-w-0">
                                                    <p class="text-xs font-semibold text-slate-800 dark:text-slate-100">{{ $network['label'] }}</p>
                                                    <p class="text-[10px] text-slate-500 dark:text-slate-400">کانال
                                                        انتشار</p>
                                                </div>
                                                <span
                                                    class="ltr ml-auto inline-flex items-center rounded-lg bg-slate-100 dark:bg-slate-800 px-2 py-1 text-[11px] font-medium text-slate-600 dark:text-slate-300"
                                                    dir="ltr">{{ '@' . $network['channel_id'] }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <input type="checkbox" wire:model.live="selectedBoosts.social_share"
                               class="mt-1 rounded-md border-slate-300 text-blue-600 focus:ring-blue-500">
                    </div>
                </label>
            @endif

            @if(\App\Helpers\Configs::get('allow_special_ads', 1) && !empty($availableBoosts['special']) && count($storyImages))
                <label
                    class="relative block p-4 transition-all duration-200 bg-white border cursor-pointer group dark:bg-slate-800 rounded-2xl hover:shadow-sm {{ !empty($selectedBoosts['special']) ? 'border-blue-500 ring-2 ring-blue-500/20' : 'border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-500' }}">
                    <div class="flex items-start gap-4">
                        <div
                            class="flex items-center justify-center flex-shrink-0 w-11 h-11 transition-colors rounded-lg bg-blue-50 dark:bg-blue-900/30">
                            <svg class="size-6 text-blue-500" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path opacity="0.5"
                                      d="M12.8324 21.8013C15.9583 21.1747 20 18.926 20 13.1112C20 7.8196 16.1267 4.29593 13.3415 2.67685C12.7235 2.31757 12 2.79006 12 3.50492V5.3334C12 6.77526 11.3938 9.40711 9.70932 10.5018C8.84932 11.0607 7.92052 10.2242 7.816 9.20388L7.73017 8.36604C7.6304 7.39203 6.63841 6.80075 5.85996 7.3946C4.46147 8.46144 3 10.3296 3 13.1112C3 20.2223 8.28889 22.0001 10.9333 22.0001C11.0871 22.0001 11.2488 21.9955 11.4171 21.9858C11.863 21.9296 11.4171 22.085 12.8324 21.8013Z"
                                      fill="currentColor"></path>
                                <path
                                    d="M8 18.4442C8 21.064 10.1113 21.8742 11.4171 21.9858C11.863 21.9296 11.4171 22.085 12.8324 21.8013C13.871 21.4343 15 20.4922 15 18.4442C15 17.1465 14.1814 16.3459 13.5401 15.9711C13.3439 15.8564 13.1161 16.0008 13.0985 16.2273C13.0429 16.9454 12.3534 17.5174 11.8836 16.9714C11.4685 16.4889 11.2941 15.784 11.2941 15.3331V14.7439C11.2941 14.3887 10.9365 14.1533 10.631 14.3346C9.49507 15.0085 8 16.3949 8 18.4442Z"
                                    fill="currentColor"></path>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <h4 class="text-base font-semibold text-slate-900 dark:text-white">ویژه</h4>
                                <span
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 whitespace-nowrap">
                                {{ number_format($boostPrices['special']) }} {{ \App\Helpers\Configs::getCurrency() }}
                            </span>
                            </div>
                            <p class="text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                                نمایش آگهی در بخش ویژه به مدت
                                {{ (int) \App\Helpers\Configs::get('special_period', 10) }} روز
                            </p>
                            @if(!empty($selectedBoosts['special']) && !empty($boostQuotaUsage['special']))
                                <p class="mt-1 text-xs font-medium text-emerald-600 dark:text-emerald-400">از اشتراک شما کم خواهد شد</p>
                            @endif
                        </div>
                        <input type="checkbox" wire:model.live="selectedBoosts.special"
                               class="mt-1 rounded-md border-slate-300 text-blue-600 focus:ring-blue-500">
                    </div>
                </label>
            @endif

            @if(!empty($availableBoosts['pin']))
            <div
                class="relative p-4 transition-all duration-200 bg-white border dark:bg-slate-800 rounded-2xl hover:shadow-sm {{ !empty($selectedBoosts['pin']) ? 'border-blue-500 ring-2 ring-blue-500/20' : 'border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-500' }}">
                <div class="flex items-start gap-4">
                    <div
                        class="flex items-center justify-center flex-shrink-0 w-11 h-11 transition-colors rounded-lg bg-blue-50 dark:bg-blue-900/30">
                        <svg class="text-blue-500 size-6" viewBox="0 0 76 76"
                             xmlns="http://www.w3.org/2000/svg"
                             version="1.1" baseProfile="full"
                             enable-background="new 0 0 76.00 76.00" xml:space="preserve" fill="#000000">
                            <path fill="CurrentColor" fill-opacity="1" stroke-width="0.2" stroke-linejoin="round"
                                  d="M 19,55.4166L 28.5,55.4166L 28.5,44.3333L 39.5833,44.3333L 39.5833,33.25L 50.6667,33.25L 50.6667,22.1667L 63.3333,22.1667L 63.3333,26.9167L 55.4167,26.9167L 55.4167,38L 44.3333,38L 44.3333,49.0833L 33.25,49.0833L 33.25,60.1666L 19,60.1667L 19,55.4166 Z M 34.8333,34.4375L 30.0833,39.1875L 30.0833,30.875L 21.7709,39.1876L 17.8125,35.2293L 26.125,26.9167L 17.8125,26.9167L 22.5625,22.1667L 34.8333,22.1667L 34.8333,34.4375 Z "></path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <h4 class="text-base font-semibold text-slate-900 dark:text-white">پله</h4>
                            <span
                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 whitespace-nowrap">
                                از {{ number_format($boostPrices['pin']) }} {{ \App\Helpers\Configs::getCurrency() }}
                            </span>
                        </div>
                        <p class="text-sm leading-relaxed text-slate-600 dark:text-slate-400">نمایش آگهی در بالای لیست
                            به مدت انتخابی.</p>
                        @if(!empty($selectedBoosts['pin']) && !empty($boostQuotaUsage['pin']))
                            <p class="mt-1 text-xs font-medium text-emerald-600 dark:text-emerald-400">از اشتراک شما کم خواهد شد</p>
                        @endif
                    </div>
                    <input type="checkbox" wire:model.live="selectedBoosts.pin"
                           class="mt-1 rounded-md border-slate-300 text-blue-600 focus:ring-blue-500">
                </div>

                @if($selectedBoosts['pin'] ?? false)
                    <div class="mt-3">
                        <label class="block mb-1 text-xs text-slate-600 dark:text-slate-300">مدت زمان پله</label>
                        <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                            @foreach($pinDurationOptions as $day => $label)
                                <button type="button"
                                        wire:key="pin-duration-{{ $day }}"
                                        wire:click="$set('pinDuration', {{ (int) $day }})"
                                        aria-label="انتخاب مدت پله: {{ $label }}"
                                        class="p-2.5 text-right border rounded-xl transition-all {{ (int)$pinDuration === (int)$day ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20 ring-2 ring-blue-500/30' : 'border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-500' }}">
                                    <div
                                        class="text-xs font-semibold text-slate-800 dark:text-slate-100">{{ $label }}</div>
                                    <div class="mt-1 text-[11px] text-slate-500 dark:text-slate-300">
                                        {{ number_format((int) ($pinDurationPrices[$day] ?? 0)) }} {{ \App\Helpers\Configs::getCurrency() }}
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
            @endif

            @if(!empty($availableBoosts['story']) && count($storyImages) && \App\Helpers\Configs::get('enable_story_boost' , 1))
                <div
                    class="relative p-4 transition-all duration-200 bg-white border dark:bg-slate-800 rounded-2xl hover:shadow-sm {{ !empty($selectedBoosts['story']) ? 'border-blue-500 ring-2 ring-blue-500/20' : 'border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-500' }}">
                    <div class="flex items-start gap-4">
                        <div
                            class="flex items-center justify-center flex-shrink-0 w-11 h-11 transition-colors rounded-lg bg-blue-50 dark:bg-blue-900/30">
                            <svg class="text-blue-500 size-6" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                                <path
                                    d="M11.2308 13.92C12.8281 14.5342 13.7901 15.5068 15.0001 17.0001M11.2308 13.92C9.28683 13.1726 7.82495 12.9777 6.50006 13.0001M11.2308 13.92C12.7453 12.2543 13.7409 11.053 17.5001 10.5001"
                                    stroke="CurrentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"></path>
                                <path d="M10 10H10.001" stroke="CurrentColor" stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"></path>
                                <circle cx="12" cy="12" r="6" stroke="CurrentColor" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-width="2"></circle>
                                <path
                                    d="M22 12C22 13.4222 21.7031 14.7751 21.1679 16M12 22C13.4222 22 14.7751 21.7031 16 21.1679C17.1534 20.664 18.1934 19.9487 19.0711 19.0711M2 12C2 10.5778 2.2969 9.22492 2.83209 8C3.33605 6.84656 4.0513 5.80656 4.92893 4.92893M12 2C10.5778 2 9.22492 2.2969 8 2.83209M8 21.1679C6.84656 20.664 5.80656 19.9487 4.92893 19.0711C4.0513 18.1934 3.33605 17.1534 2.83209 16M15.8321 3C16.9855 3.50396 18.0255 4.21922 18.9032 5.09685C19.7808 5.97447 20.496 7.01447 21 8.16792"
                                    stroke="CurrentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"></path>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <h4 class="text-base font-semibold text-slate-900 dark:text-white">استوری</h4>
                                <span
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 whitespace-nowrap">
                                از {{ number_format($boostPrices['story']) }} {{ \App\Helpers\Configs::getCurrency() }}
                            </span>
                            </div>
                            <p class="text-sm leading-relaxed text-slate-600 dark:text-slate-400">نمایش آگهی به صورت
                                استوری با پلن زمانی.</p>
                            @if(!empty($selectedBoosts['story']) && !empty($boostQuotaUsage['story']))
                                <p class="mt-1 text-xs font-medium text-emerald-600 dark:text-emerald-400">از اشتراک شما کم خواهد شد</p>
                            @endif
                        </div>
                        <input type="checkbox" wire:model.live="selectedBoosts.story"
                               class="mt-1 rounded-md border-slate-300 text-blue-600 focus:ring-blue-500"
                               @if(!count($storyImages)) disabled @endif>
                    </div>

                    @if(!count($storyImages))
                        <div class="mt-3 text-xs text-amber-600">برای فعال‌سازی استوری، آگهی باید حداقل یک تصویر داشته
                            باشد.
                        </div>
                    @endif

                    @if($selectedBoosts['story'] ?? false)
                        <div class="mt-3 space-y-3">
                            <div>
                                <label class="block mb-1 text-xs text-slate-600 dark:text-slate-300">مدت زمان استوری</label>
                                <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                                    @foreach($storyDurationOptions as $day => $label)
                                        <button type="button"
                                                wire:key="story-duration-{{ $day }}"
                                                wire:click="$set('storyDuration', {{ (int) $day }})"
                                                aria-label="انتخاب مدت استوری: {{ $label }}"
                                                class="p-2.5 text-right border rounded-xl transition-all {{ (int)$storyDuration === (int)$day ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20 ring-2 ring-blue-500/30' : 'border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-500' }}">
                                            <div
                                                class="text-xs font-semibold text-slate-800 dark:text-slate-100">{{ $label }}</div>
                                            <div class="mt-1 text-[11px] text-slate-500 dark:text-slate-300">
                                                {{ number_format((int) ($storyDurationPrices[$day] ?? 0)) }} {{ \App\Helpers\Configs::getCurrency() }}
                                            </div>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                            <div>
                                <label class="block mb-2 text-xs text-slate-600 dark:text-slate-300">انتخاب تصویر
                                    استوری</label>
                                <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
                                    @foreach($storyImages as $storyImage)
                                        <button type="button"
                                                wire:click="$set('storyImageId', {{ (int) $storyImage['id'] }})"
                                                class="relative overflow-hidden border-2 rounded-xl transition-all {{ (int)$storyImageId === (int)$storyImage['id'] ? 'border-blue-500 ring-2 ring-blue-500/30' : 'border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-500' }}">
                                            <img src="{{ $storyImage['url'] }}"
                                                 alt="story image {{ $storyImage['id'] }}"
                                                 class="object-cover w-full h-24">
                                            @if((int)$storyImageId === (int)$storyImage['id'])
                                                <span
                                                    class="absolute top-1 right-1 inline-flex items-center px-2 py-0.5 text-[10px] font-semibold text-white bg-blue-600 rounded">
                                                انتخاب شد
                                            </span>
                                            @endif
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
    @endif

    <!-- Price Section -->
    <div class="p-8 mb-6 bg-white border border-gray-100 shadow-md dark:bg-slate-800 rounded-2xl dark:border-slate-700">
        @if($amount)
            <!-- Price Display -->
            <div class="mb-6 text-center">
                <div
                    class="inline-flex flex-col items-center p-8 border-2 border-blue-200 bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-slate-700 dark:to-slate-800 rounded-2xl dark:border-blue-800">
                    <span class="mb-2 text-sm font-medium tracking-wide text-gray-600 uppercase dark:text-gray-400">
                        @lang('wallet.amount')
                    </span>
                    <div class="flex items-baseline gap-2">
                        <span class="text-5xl font-bold text-gray-900 dark:text-white">
                            {{ number_format($amount) }}
                        </span>
                        <span class="text-xl font-semibold text-blue-600 dark:text-blue-400">
                            {{ \App\Helpers\Configs::getCurrency() }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Wallet Status -->
            <div
                class="flex items-center justify-center gap-3 p-4 rounded-xl mb-6 {{ $canPay ? 'bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800' : 'bg-orange-50 dark:bg-orange-900/20 border border-orange-200 dark:border-orange-800' }}">
                @if($canPay)
                    <svg class="flex-shrink-0 text-green-600 size-6 dark:text-green-400" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-sm font-medium text-center text-green-700 dark:text-green-300">
                        @lang('wallet.your_wallet_balance_is_enough_to_pay')
                    </p>
                @else
                    <svg class="flex-shrink-0 text-orange-600 size-6 dark:text-orange-400" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <p class="text-sm font-medium text-center text-orange-700 dark:text-orange-300">
                        @lang('wallet.your_wallet_balance_is_not_enough_to_pay')
                    </p>
                @endif
            </div>
        @else
            <!-- Free Display -->
            <div class="text-center">
                <div
                    class="inline-flex flex-col items-center p-8 border-2 border-green-200 bg-gradient-to-br from-green-50 to-emerald-50 dark:from-slate-700 dark:to-slate-800 rounded-2xl dark:border-green-800">
                    <svg class="mb-4 text-green-500 size-16 dark:text-green-400" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path>
                    </svg>
                    <span class="text-4xl font-bold text-green-600 dark:text-green-400">
                        @lang('ads.free')
                    </span>
                </div>
            </div>
        @endif
    </div>

    @php
        $defaultPaymentMethod = $bazaarPayOnlyMode
            ? 'online'
            : ($canUseSubscriptionPayment
            ? 'subscription'
            : (($canPay && $amount)
            ? 'wallet'
            : ($canUseOnlinePayment ? 'online' : (($showReceiptOption || $hasReceiptUnderReview) ? 'receipt' : ''))));
        $onlinePaymentTitle = $bazaarPayOnlyMode ? 'پرداخت با بازارپی' : __('ads.online_payment');
        $onlinePaymentDescription = $bazaarPayOnlyMode ? 'پرداخت از طریق کیف پول بازارپی' : 'پرداخت سریع و امن از طریق درگاه بانکی';
    @endphp

    @if($amount)
        <div x-data="{ selectedPaymentMethod: '{{ $defaultPaymentMethod }}' }">
            @if($canUseSubscriptionPayment || $canPay || $canUseOnlinePayment || $showReceiptOption || $hasReceiptUnderReview)
                <div
                    class="p-6 mb-6 bg-white border border-gray-100 shadow-md dark:bg-slate-800 rounded-2xl dark:border-slate-700">
                    <label class="block mb-4 text-sm font-medium text-gray-700 dark:text-gray-300">
                        نحوه پرداخت
                    </label>

                    <div class="space-y-3">
                        @if(!$bazaarPayOnlyMode && $canUseSubscriptionPayment)
                            <div @click="selectedPaymentMethod = 'subscription'"
                                 class="group relative bg-blue-50 dark:bg-blue-900/20 border-2 border-blue-200 dark:border-blue-700 rounded-xl p-4 sm:p-5 cursor-pointer transition-all duration-300 hover:shadow-lg"
                                 :class="selectedPaymentMethod === 'subscription' ? 'ring-2 ring-blue-500 ring-offset-2 dark:ring-offset-slate-900' : ''">
                                <div class="flex items-center gap-4">
                                    <div class="w-11 h-11 bg-blue-500 rounded-xl flex items-center justify-center">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-base font-semibold text-gray-800 dark:text-white">پرداخت از
                                            سهمیه باقی مانده اشتراک</h3>
                                        <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">
                                            ثبت آگهی با استفاده از سهمیه اشتراک
                                            <span class="font-semibold text-blue-600 dark:text-blue-400">
                                                ({{ number_format((int) $adQuota) }} سهمیه باقی مانده)
                                            </span>
                                        </p>
                                    </div>
                                    <div
                                        class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition-all duration-200"
                                        :class="selectedPaymentMethod === 'subscription' ? 'border-blue-500 bg-blue-500 scale-110' : 'border-gray-300 dark:border-gray-600 bg-transparent'">
                                        <div class="w-2 h-2 rounded-full transition-all duration-200"
                                             :class="selectedPaymentMethod === 'subscription' ? 'bg-white' : 'bg-transparent'"></div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if(!$bazaarPayOnlyMode && $canPay && $amount)
                            <div @click="selectedPaymentMethod = 'wallet'"
                                 class="group relative bg-blue-50 dark:bg-blue-900/20 border-2 border-blue-200 dark:border-blue-700 rounded-xl p-4 sm:p-5 cursor-pointer transition-all duration-300 hover:shadow-lg"
                                 :class="selectedPaymentMethod === 'wallet' ? 'ring-2 ring-blue-500 ring-offset-2 dark:ring-offset-slate-900' : ''">
                                <div class="flex items-center gap-4">
                                    <div class="w-11 h-11 bg-blue-500 rounded-xl flex items-center justify-center">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M3 7a2 2 0 012-2h11a2 2 0 012 2v1h1a2 2 0 012 2v4a2 2 0 01-2 2h-1v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M18 10h3v4h-3a2 2 0 110-4z"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-base font-semibold text-gray-800 dark:text-white">پرداخت از کیف
                                            پول</h3>
                                        <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">کسر مستقیم مبلغ
                                            از موجودی کیف پول</p>
                                    </div>
                                    <div
                                        class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition-all duration-200"
                                        :class="selectedPaymentMethod === 'wallet' ? 'border-blue-500 bg-blue-500 scale-110' : 'border-gray-300 dark:border-gray-600 bg-transparent'">
                                        <div class="w-2 h-2 rounded-full transition-all duration-200"
                                             :class="selectedPaymentMethod === 'wallet' ? 'bg-white' : 'bg-transparent'"></div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($canUseOnlinePayment)
                            <div @click="selectedPaymentMethod = 'online'"
                                 class="group relative bg-blue-50 dark:bg-blue-900/20 border-2 border-blue-200 dark:border-blue-700 rounded-xl p-4 sm:p-5 cursor-pointer transition-all duration-300 hover:shadow-lg"
                                 :class="selectedPaymentMethod === 'online' ? 'ring-2 ring-blue-500 ring-offset-2 dark:ring-offset-slate-900' : ''">
                                <div class="flex items-center gap-4">
                                    <div class="w-11 h-11 bg-blue-500 rounded-xl flex items-center justify-center">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-base font-semibold text-gray-800 dark:text-white">{{ $onlinePaymentTitle }}</h3>
                                        <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">{{ $onlinePaymentDescription }}</p>
                                    </div>
                                    <div
                                        class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition-all duration-200"
                                        :class="selectedPaymentMethod === 'online' ? 'border-blue-500 bg-blue-500 scale-110' : 'border-gray-300 dark:border-gray-600 bg-transparent'">
                                        <div class="w-2 h-2 rounded-full transition-all duration-200"
                                             :class="selectedPaymentMethod === 'online' ? 'bg-white' : 'bg-transparent'"></div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if(!$bazaarPayOnlyMode && ($showReceiptOption || $hasReceiptUnderReview))
                            <div @click="selectedPaymentMethod = 'receipt'"
                                 class="group relative bg-blue-50 dark:bg-blue-900/20 border-2 border-blue-200 dark:border-blue-700 rounded-xl p-4 sm:p-5 cursor-pointer transition-all duration-300 hover:shadow-lg"
                                 :class="selectedPaymentMethod === 'receipt' ? 'ring-2 ring-blue-500 ring-offset-2 dark:ring-offset-slate-900' : ''">
                                <div class="flex items-center gap-4">
                                    <div class="w-11 h-11 bg-blue-500 rounded-xl flex items-center justify-center">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-base font-semibold text-gray-800 dark:text-white">پرداخت به حساب
                                            و ارسال رسید</h3>
                                        <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">واریز دستی و
                                            ارسال تصویر رسید</p>
                                    </div>
                                    <div
                                        class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition-all duration-200"
                                        :class="selectedPaymentMethod === 'receipt' ? 'border-blue-500 bg-blue-500 scale-110' : 'border-gray-300 dark:border-gray-600 bg-transparent'">
                                        <div class="w-2 h-2 rounded-full transition-all duration-200"
                                             :class="selectedPaymentMethod === 'receipt' ? 'bg-white' : 'bg-transparent'"></div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            @if(!$bazaarPayOnlyMode && ($showReceiptOption || $hasReceiptUnderReview))
                <div x-show="selectedPaymentMethod === 'receipt'" x-cloak
                     class="p-6 mb-6 bg-white border border-gray-100 shadow-md dark:bg-slate-800 rounded-2xl dark:border-slate-700">
                    <h3 class="mb-2 text-lg font-semibold text-slate-900 dark:text-slate-100">
                        ثبت رسید پرداخت آگهی
                    </h3>
                    <p class="mb-4 text-sm text-slate-600 dark:text-slate-300">
                        لطفا مبلغ آگهی را به صورت مستقیم واریز کرده و رسید را همینجا بارگذاری کنید.
                    </p>
                    <div class="text-xs sm:text-sm text-blue-800 dark:text-blue-200 mb-2">
                        {!! \App\Helpers\Configs::get('top_up_description') !!}
                    </div>

                    @if($hasReceiptUnderReview)
                        <div
                            class="p-4 text-sm border rounded-xl bg-amber-50 border-amber-200 text-amber-700 dark:bg-amber-900/20 dark:border-amber-700 dark:text-amber-300">
                            رسید این آگهی ثبت شده و در انتظار تایید مدیر است.
                        </div>
                    @else
                        <div class="space-y-4">
                            <div>
                                <label
                                    class="block mb-2 text-sm font-medium text-slate-700 dark:text-slate-300">مبلغ</label>
                                <input type="text"
                                       value="{{ number_format($amount) }} {{ \App\Helpers\Configs::getCurrency() }}"
                                       class="w-full px-4 py-3 text-sm border rounded-xl bg-slate-50 border-slate-200 text-slate-700 dark:bg-slate-900 dark:border-slate-700 dark:text-slate-200"
                                       disabled>
                            </div>

                            <div>
                                <label class="block mb-2 text-sm font-medium text-slate-700 dark:text-slate-300">توضیحات
                                    پرداخت</label>
                                <textarea wire:model="receiptDescription"
                                          rows="3"
                                          class="w-full px-4 py-3 text-sm border rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200"
                                          placeholder="مثال: واریز کارت به کارت بابت ثبت آگهی"></textarea>
                                @error('receiptDescription')
                                <div class="mt-2 text-xs text-rose-500">{{ $message }}</div>
                                @enderror
                            </div>

                            <div>
                                <label class="block mb-2 text-sm font-medium text-slate-700 dark:text-slate-300">رسید
                                    پرداخت</label>
                                <input type="file"
                                       wire:model="receiptPhoto"
                                       accept="image/*,.pdf"
                                       class="w-full px-4 py-3 text-sm border rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200">
                                @error('receiptPhoto')
                                <div class="mt-2 text-xs text-rose-500">{{ $message }}</div>
                                @enderror
                                <div wire:loading wire:target="receiptPhoto" class="mt-2 text-xs text-blue-500">در حال
                                    آپلود...
                                </div>
                            </div>

                            @if($this->receipt_photo_preview && strtolower($this->receiptPhoto->getClientOriginalExtension()) !== 'pdf')
                                <div class="p-2 border rounded-xl border-slate-200 dark:border-slate-700">
                                    <img src="{{ $this->receipt_photo_preview }}" alt="receipt preview"
                                         class="w-full h-auto max-h-72 object-contain rounded-lg">
                                </div>
                            @endif

                            @if($this->receiptPhoto && strtolower($this->receiptPhoto->getClientOriginalExtension()) === 'pdf')
                                <div
                                    class="p-3 text-sm border rounded-xl border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300">
                                    فایل PDF انتخاب شد: {{ $this->receiptPhoto->getClientOriginalName() }}
                                </div>
                            @endif

                        </div>
                    @endif
                </div>
            @endif

            <div class="space-y-3">
                @if(!$receiptOnlyMode && $requiredStars)
                    <button
                        wire:click="useStars"
                        wire:loading.attr="disabled"
                        wire:target="useStars"
                        aria-label="پرداخت با {{ $requiredStars }} امتیاز"
                        class="group relative w-full flex items-center justify-center gap-3 px-6 py-4 bg-gradient-to-r from-yellow-500 to-amber-500 hover:from-yellow-600 hover:to-amber-600 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 overflow-hidden disabled:opacity-70 disabled:cursor-not-allowed">
                        <div
                            class="absolute inset-0 transition-opacity opacity-0 bg-white/20 group-hover:opacity-100"></div>
                        <span class="relative z-10" wire:loading.remove wire:target="useStars">
                                @lang('ads.use_stars')
                                <span class="inline-block px-3 py-1 ml-2 text-sm rounded-full bg-white/20">
                                    {{ $requiredStars }}
                                </span>
                            </span>
                        <span class="relative z-10 inline-flex items-center gap-2" wire:loading.flex wire:target="useStars">
                            <svg class="h-5 w-5 animate-spin" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-90" d="M22 12a10 10 0 00-10-10" stroke="currentColor" stroke-width="4" stroke-linecap="round"></path>
                            </svg>
                            <span>در حال بارگذاری...</span>
                        </span>
                    </button>
                @endif

                @if(!$bazaarPayOnlyMode && !$receiptOnlyMode && $canUseSubscriptionPayment)
                    <button
                        x-show="selectedPaymentMethod === 'subscription'"
                        x-cloak
                        wire:click="useSubscription"
                        wire:loading.attr="disabled"
                        wire:target="useSubscription"
                        class="group relative w-full flex items-center justify-center gap-3 px-6 py-4 bg-blue-500 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform transition-all duration-200 overflow-hidden disabled:opacity-70 disabled:cursor-not-allowed">
                        <div
                            class="absolute inset-0 transition-opacity opacity-0 bg-white/20 group-hover:opacity-100"></div>
                        <span class="relative z-10" wire:loading.remove wire:target="useSubscription">پرداخت از سهمیه باقی مانده اشتراک</span>
                        <span class="relative z-10 inline-flex items-center gap-2" wire:loading.flex wire:target="useSubscription">
                            <svg class="h-5 w-5 animate-spin" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-90" d="M22 12a10 10 0 00-10-10" stroke="currentColor" stroke-width="4" stroke-linecap="round"></path>
                            </svg>
                            <span>در حال بارگذاری...</span>
                        </span>
                    </button>
                @endif

                @if(!$bazaarPayOnlyMode && !$receiptOnlyMode && $canPay && $amount)
                    <button
                        x-show="selectedPaymentMethod === 'wallet'"
                        x-cloak
                        wire:click="use_wallet_balance"
                        wire:loading.attr="disabled"
                        wire:target="use_wallet_balance"
                        class="group relative w-full flex items-center justify-center gap-3 px-6 py-4 bg-blue-500 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform transition-all duration-200 overflow-hidden disabled:opacity-70 disabled:cursor-not-allowed">
                        <div
                            class="absolute inset-0 transition-opacity opacity-0 bg-white/20 group-hover:opacity-100"></div>
                        <span class="relative z-10" wire:loading.remove
                              wire:target="use_wallet_balance">@lang('ads.pay_from_wallet')</span>
                        <span class="relative z-10 inline-flex items-center gap-2" wire:loading.flex
                              wire:target="use_wallet_balance">
                            <svg class="h-5 w-5 animate-spin" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-90" d="M22 12a10 10 0 00-10-10" stroke="currentColor" stroke-width="4" stroke-linecap="round"></path>
                            </svg>
                            <span>در حال بارگذاری...</span>
                        </span>
                    </button>
                @endif

                @if(!$receiptOnlyMode && $canUseOnlinePayment)
                    <button
                        x-show="selectedPaymentMethod === 'online'"
                        x-cloak
                        wire:click="directCharge"
                        wire:loading.attr="disabled"
                        wire:target="directCharge"
                        class="group relative w-full flex items-center justify-center gap-3 px-6 py-4 bg-blue-500 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform transition-all duration-200 overflow-hidden disabled:opacity-70 disabled:cursor-not-allowed">
                        <div
                            class="absolute inset-0 transition-opacity opacity-0 bg-white/20 group-hover:opacity-100"></div>
                        <span class="relative z-10" wire:loading.remove
                              wire:target="directCharge">{{ $onlinePaymentTitle }}</span>
                        <span class="relative z-10 inline-flex items-center gap-2" wire:loading.flex wire:target="directCharge">
                            <svg class="h-5 w-5 animate-spin" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-90" d="M22 12a10 10 0 00-10-10" stroke="currentColor" stroke-width="4" stroke-linecap="round"></path>
                            </svg>
                            <span>در حال بارگذاری...</span>
                        </span>
                    </button>
                @endif

                @if(!$bazaarPayOnlyMode && ($showReceiptOption || $hasReceiptUnderReview) && !$hasReceiptUnderReview)
                    <button
                        x-show="selectedPaymentMethod === 'receipt'"
                        x-cloak
                        wire:click="submitReceipt"
                        wire:loading.attr="disabled"
                        wire:target="submitReceipt,receiptPhoto"
                        @if($hasWalletBalance) disabled @endif
                        class="group relative w-full flex items-center justify-center gap-3 px-6 py-4 bg-blue-500 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform transition-all duration-200 overflow-hidden disabled:opacity-60 disabled:cursor-not-allowed">
                        <div
                            class="absolute inset-0 transition-opacity opacity-0 bg-white/20 group-hover:opacity-100"></div>
                        <span class="relative z-10" wire:loading.remove wire:target="submitReceipt,receiptPhoto">ثبت رسید و ارسال برای بررسی</span>
                        <span class="relative z-10 inline-flex items-center gap-2" wire:loading.flex wire:target="submitReceipt,receiptPhoto">
                            <svg class="h-5 w-5 animate-spin" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-90" d="M22 12a10 10 0 00-10-10" stroke="currentColor" stroke-width="4" stroke-linecap="round"></path>
                            </svg>
                            <span>در حال بارگذاری...</span>
                        </span>
                    </button>
                    @if($hasWalletBalance)
                        <div x-show="selectedPaymentMethod === 'receipt'" x-cloak
                             class="text-xs text-amber-600 dark:text-amber-400">
                            به دلیل داشتن موجودی کیف پول، ارسال رسید برای این آگهی غیرفعال است.
                        </div>
                    @endif
                @endif

                @if(!$receiptOnlyMode && $amount && !$canUseSubscriptionPayment && !($canPay && $amount) && !$canUseOnlinePayment && !($showReceiptOption || $hasReceiptUnderReview))
                    <div
                        class="p-4 text-sm border rounded-xl border-amber-200 bg-amber-50 text-amber-700 dark:border-amber-700 dark:bg-amber-900/20 dark:text-amber-300">
                        در حال حاضر روش پرداخت فعالی برای این آگهی وجود ندارد.
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="space-y-3">
            <button
                wire:click="submit()"
                wire:loading.attr="disabled"
                wire:target="submit"
                class="group relative w-full flex items-center justify-center gap-3 px-6 py-4 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 overflow-hidden disabled:opacity-70 disabled:cursor-not-allowed">
                <div class="absolute inset-0 transition-opacity opacity-0 bg-white/20 group-hover:opacity-100"></div>
                <span class="relative z-10" wire:loading.remove
                      wire:target="submit">@lang('ads.confirm_and_publish')</span>
                <span class="relative z-10 inline-flex items-center gap-2" wire:loading.flex wire:target="submit">
                    <svg class="h-5 w-5 animate-spin" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-90" d="M22 12a10 10 0 00-10-10" stroke="currentColor" stroke-width="4" stroke-linecap="round"></path>
                    </svg>
                    <span>در حال بارگذاری...</span>
                </span>
            </button>
        </div>
    @endif
</div>
