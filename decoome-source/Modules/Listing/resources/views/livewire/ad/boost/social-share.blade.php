<div class="container mx-auto bg-white rounded-2xl dark:bg-slate-900">
    <div class="px-4 py-8 text-center">
        <div
            class="inline-flex items-center justify-center w-20 h-20 mb-6 rounded-full bg-gradient-to-br from-green-500/10 to-emerald-500/10">
            <svg class="text-green-600 size-10 dark:text-green-400" viewBox="0 0 24 24" fill="none"
                 xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M12 9C10.3431 9 9 7.65685 9 6C9 4.34315 10.3431 3 12 3C13.6569 3 15 4.34315 15 6C15 7.65685 13.6569 9 12 9Z"
                    stroke="CurrentColor" stroke-width="1.5"></path>
                <path
                    d="M5.5 21C3.84315 21 2.5 19.6569 2.5 18C2.5 16.3431 3.84315 15 5.5 15C7.15685 15 8.5 16.3431 8.5 18C8.5 19.6569 7.15685 21 5.5 21Z"
                    stroke="CurrentColor" stroke-width="1.5"></path>
                <path
                    d="M18.5 21C16.8431 21 15.5 19.6569 15.5 18C15.5 16.3431 16.8431 15 18.5 15C20.1569 15 21.5 16.3431 21.5 18C21.5 19.6569 20.1569 21 18.5 21Z"
                    stroke="CurrentColor" stroke-width="1.5"></path>
                <path opacity="0.5"
                      d="M20 13C20 10.6106 18.9525 8.46589 17.2916 7M4 13C4 10.6106 5.04752 8.46589 6.70838 7M10 20.748C10.6392 20.9125 11.3094 21 12 21C12.6906 21 13.3608 20.9125 14 20.748"
                      stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
            </svg>
        </div>
        <h2 class="mb-2 text-2xl font-bold text-slate-900 dark:text-white">انتشار آگهی در شبکه‌های اجتماعی</h2>
        <p class="mb-6 text-sm text-slate-600 dark:text-slate-400">
            <span class="font-semibold text-blue-600 dark:text-blue-400">"{{ $ad->title }}"</span>
        </p>
    </div>

    @php
        $socialNetworks = [
            ['key' => 'share_in_bale', 'label' => 'بله', 'bg' => 'bg-[#00b791] text-white', 'channel_key' => 'bale_channel_id', 'base_url' => 'https://ble.ir/'],
            ['key' => 'share_in_eitaa', 'label' => 'ایتا', 'bg' => 'bg-[#ef7f19] text-white', 'channel_key' => 'eitaa_channel_id', 'base_url' => 'https://eitaa.com/'],
            ['key' => 'share_in_rubika', 'label' => 'روبیکا', 'bg' => 'bg-[#794384] text-white', 'channel_key' => 'rubika_channel_id', 'base_url' => 'https://rubika.ir/'],
            ['key' => 'share_in_telegram', 'label' => 'تلگرام', 'bg' => 'bg-[#2AABEE] text-white', 'channel_key' => 'telegram_channel_id', 'base_url' => 'https://t.me/'],
            ['key' => 'share_in_splus', 'label' => 'سروش پلاس', 'bg' => 'bg-[#154d96] text-white', 'channel_key' => 'splus_channel_id', 'base_url' => 'https://splus.ir/'],
        ];

        $activeNetworks = [];
        if (\App\Helpers\Configs::get('share_ad_in_social_networls', 0)) {
            foreach ($socialNetworks as $network) {
                if ((int) \App\Helpers\Configs::get($network['key'], 0) === 1) {
                    $channelIdRaw = trim((string) \App\Helpers\Configs::get($network['channel_key'], ''));
                    $channelIdRaw = $channelIdRaw === '#' ? '' : $channelIdRaw;
                    $normalizedId = ltrim($channelIdRaw, '@');
                    $link = null;

                    if ($normalizedId !== '' && ! is_numeric($normalizedId)) {
                        $link = rtrim($network['base_url'], '/').'/'.$normalizedId;
                    }

                    $network['channel_id'] = $channelIdRaw !== '' ? $channelIdRaw : '-';
                    $network['channel_link'] = $link;
                    $activeNetworks[] = $network;
                }
            }
        }
    @endphp

    <div class="mx-4 mb-6">
        <div class="p-5 border rounded-2xl bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700">
            <h3 class="mb-4 text-base font-bold text-slate-800 dark:text-slate-100">آگهی شما به طور خودکار در شبکه های
                اجتماعی زیر منتشر خواهد شد</h3>
            @if(count($activeNetworks))
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($activeNetworks as $network)
                        <div
                            class="group relative flex items-start gap-3 p-4 transition-all duration-200 border bg-white/95 border-slate-200 rounded-2xl hover:shadow-md hover:-translate-y-0.5 dark:bg-slate-900 dark:border-slate-700 dark:hover:border-slate-600">
                            <div
                                class="flex items-center justify-center w-14 h-14 rounded-2xl shadow-sm {{ $network['bg'] }}">
                                @if($network['key'] === 'share_in_bale')
                                    <svg class="size-7 fill-current" xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 1000 999.63">
                                        <g id="File">
                                            <path fill="CurrentColor"
                                                  d="M1009.65,466.44c-1.3-21.39-5-42.79-9.7-63.78C987.56,346,964.66,291.8,933.47,242.91,863.09,132.24,747.53,51,619,24a411.57,411.57,0,0,0-57.28-9.1,443.14,443.14,0,0,0-76.38-1.7,388.45,388.45,0,0,0-61.88,7.2c-18.7,2.6-36.89,7.8-55,12.69-16.9,5.3-33.69,11.3-50.09,18.2a469.62,469.62,0,0,0-45.78,22.09,437.61,437.61,0,0,0-42.69,26.29,100.06,100.06,0,0,1-10.6,6.8c-34.19-26-68.78-51.38-104.77-74.77-9.89-6.1-19.49-13-30.59-16.7-18.19-6.4-39.48-1.5-53.78,11.5C16.55,38.57,10.66,57.37,12.26,75.26c.1,23.79-.1,47.69.2,71.48-.3,24-.1,48.18-.2,72.18s-.1,48,.1,72q-.3,42,0,83.87-.3,40.78.1,81.57c.2,34-1.6,68.18,2.19,102.07,2.7,34.89,9.9,69.48,20.3,102.77,47.38,154.85,175.24,283,330.8,328.3l.1.6c32.39,9.6,65.68,16.7,99.27,19.29,37.28,3.6,75.07,3.5,112.16-2.19,19.9-1.5,39.39-6.4,58.88-10.7A566.24,566.24,0,0,0,702,974.59c20.1-8.6,40-17.9,58.89-29.1a455,455,0,0,0,48.38-31.59,496.83,496.83,0,0,0,51.28-43.48,486.75,486.75,0,0,0,35.19-38A500,500,0,0,0,926.27,792c8.6-12.79,16.6-26.09,24.3-39.49,7.89-15.19,15.49-30.39,22.29-46.08,7.4-18.8,14.7-37.69,19.89-57.18,4.4-16,9.2-32,10.8-48.49,4.2-17.39,6.1-35.69,6.8-53.48A412.52,412.52,0,0,0,1009.65,466.44ZM826.51,400.86c-6.1,16.2-16.8,30.09-29.5,41.69-11.09,11-22.09,22.09-33.19,33.19-11.79,11.79-23.59,23.49-35.28,35.39-11.3,11.19-22.6,22.39-33.89,33.79-12.3,12.29-24.7,24.59-36.89,36.89-14,14.09-28.09,28-42.09,42.08-13.2,13.3-26.49,26.49-39.79,39.79s-26.79,26.69-40.09,40.09c-12.29,11.79-23.49,24.89-37.38,35a105.49,105.49,0,0,1-57.89,16c-23.59-1.5-46.68-10.79-63.68-27.39q-78.42-78.42-156.95-157c-12.79-12.7-21.39-29.09-26-46.39-4.8-23.89-2-49.48,10.3-70.77,9.39-16.5,23.79-29.6,40.18-39a107.88,107.88,0,0,1,57.89-9.7c21.39,3.2,41.88,13,56.88,28.79,28.39,28.39,56.68,56.88,85.27,85.18,8.6-8.2,16.9-16.8,25.1-25.3,12-11.49,23.79-23.29,35.28-35.39,11.4-10.59,22.3-21.79,33.09-33.09,7.7-6.89,14.7-14.49,22.1-21.79,12-11.7,23.69-23.59,35.39-35.49,11.29-10.79,22.19-22,33.09-33,11.79-11.49,23.29-23.29,35-34.89a106.64,106.64,0,0,1,42.18-26.39A107.77,107.77,0,0,1,768,274.5c25.7,9.8,46.29,30,57.59,54.88C833.9,352.28,834.9,377.87,826.51,400.86Z"
                                                  transform="translate(-12 -12.19)"/>
                                        </g>
                                    </svg>
                                @elseif($network['key'] === 'share_in_eitaa')
                                    <svg class="size-7 fill-current" viewBox="0 0 24 24"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="m5.968 23.942a6.624 6.624 0 0 1 -2.332-.83c-1.62-.929-2.829-2.593-3.217-4.426-.151-.717-.17-1.623-.15-7.207.019-6.009.005-5.699.291-6.689.142-.493.537-1.34.823-1.767 1.055-1.57 2.607-2.578 4.53-2.943.384-.073.94-.08 6.056-.08 6.251 0 6.045-.009 7.066.314a6.807 6.807 0 0 1 4.314 4.184c.33.937.346 1.087.369 3.555l.02 2.23-.391.268c-.558.381-1.29 1.06-2.316 2.15-1.182 1.256-2.376 2.42-2.982 2.907-1.309 1.051-2.508 1.651-3.726 1.864-.634.11-1.682.067-2.302-.095-.553-.144-.517-.168-.726.464a6.355 6.355 0 0 0 -.318 1.546l-.031.407-.146-.03c-1.215-.241-2.419-1.285-2.884-2.5a3.583 3.583 0 0 1 -.26-1.219l-.016-.34-.309-.284c-.644-.59-1.063-1.312-1.195-2.061-.212-1.193.34-2.542 1.538-3.756 1.264-1.283 3.127-2.29 4.953-2.68.658-.14 1.818-.177 2.403-.075 1.138.198 2.067.773 2.645 1.639.182.271.195.31.177.555a.812.812 0 0 1 -.183.493c-.465.651-1.848 1.348-3.336 1.68-2.625.585-4.294-.142-4.033-1.759.026-.163.04-.304.031-.313-.032-.032-.293.104-.575.3-.479.334-.903.984-1.05 1.607-.036.156-.05.406-.034.65.02.331.053.454.192.736.092.186.275.45.408.589l.24.251-.096.122a4.845 4.845 0 0 0 -.677 1.217 3.635 3.635 0 0 0 -.105 1.815c.103.461.421 1.095.739 1.468.242.285.797.764.886.764.024 0 .044-.048.044-.106.001-.23.184-.973.326-1.327.423-1.058 1.351-1.96 2.82-2.74.245-.13.952-.47 1.572-.757 1.36-.63 2.103-1.015 2.511-1.305 1.176-.833 1.903-2.065 2.14-3.625.086-.57.086-1.634 0-2.207-.368-2.438-2.195-4.096-4.818-4.37-2.925-.307-6.648 1.953-8.942 5.427-1.116 1.69-1.87 3.565-2.187 5.443-.123.728-.169 2.08-.093 2.75.193 1.704.822 3.078 1.903 4.156a6.531 6.531 0 0 0 1.87 1.313c2.368 1.13 4.99 1.155 7.295.071.996-.469 1.974-1.196 3.023-2.25 1.02-1.025 1.71-1.88 3.592-4.458 1.04-1.423 1.864-2.368 2.272-2.605l.15-.086-.019 3.091c-.018 2.993-.022 3.107-.123 3.561-.6 2.678-2.54 4.636-5.195 5.242l-.468.107-5.775.01c-4.734.008-5.85-.002-6.19-.056z"/>
                                    </svg>
                                @elseif($network['key'] === 'share_in_rubika')
                                    <svg class="size-7 fill-current" xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 495.37 543.04">
                                        <path
                                            d="M246.07,0h1.76c.48,42.73-.25,128.44-.25,128.44-40.86-22.92-82-45.3-122.84-68.29q40.13-22.81,80.32-45.51c12.69-7.16,26.33-13.31,41-14.64Z"
                                            opacity="0.5" fill="CurrentColor"/>
                                        <path
                                            d="M247.73,0h3C266.62,1.43,281,9,294.67,16.68Q332.91,38.25,371.05,60c-41,22.73-82.45,45.82-123.51,68.48-.35-42.73.63-85.77.15-128.5Z"
                                            opacity="0.7" fill="CurrentColor"/>
                                        <path
                                            d="M124.77,60.11,247.61,128.4,123.92,200.66s-.06-45.85.08-68.71C123.89,108.21,124.77,60.11,124.77,60.11Z"
                                            opacity="0.5" fill="CurrentColor"/>
                                        <path
                                            d="M371.19,60l.35.19c-.1,42.59,0,85.18,0,127.77-.07,4.17-.11,12.77-.11,12.77L247.62,128.45S330.2,82.76,371.23,60Z"
                                            opacity="0.7" fill="CurrentColor"/>
                                        <path
                                            d="M371.44,60.21c27.28,15.51,54.37,31.36,81.47,47.17,13.11,7.36,27,15.52,34.16,29.39-38.38,21.25-115.68,64-115.68,64s-.06-8.61,0-12.78q0-63.89,0-127.77Z"
                                            opacity="0.5" fill="CurrentColor"/>
                                        <path
                                            d="M46.5,105c25.65-15,78.19-44.88,78.19-44.88L124,200.66S47,158.21,8.71,137C17.05,122.13,32.11,113.12,46.5,105Z"
                                            opacity="0.7" fill="CurrentColor"/>
                                        <path
                                            d="M0,193C.11,174.17-.23,154.15,8.66,137,47,158.21,123.92,200.66,123.92,200.66,82.55,224.58,41.38,248.86,0,272.81,0,246.21,0,219.62,0,193Z"
                                            opacity="0.7" fill="CurrentColor"/>
                                        <path
                                            d="M487.07,136.77c7.54,14.1,8.64,30.5,8.22,46.19v90.11L371.41,200.76S448.69,158,487.07,136.77Z"
                                            opacity="0.7" fill="CurrentColor"/>
                                        <path
                                            d="M0,272.81c41.35-24,82.52-48.23,123.89-72.15q-.06,70.29,0,140.56c-6.35-2.65-12.13-6.43-18.19-9.64C70.5,312.21,35.38,292.39,0,273.21v-.4Z"
                                            opacity="0.5" fill="CurrentColor"/>
                                        <path
                                            d="M371.39,200.76s123.88,72.14,123.88,72.31c-41.17,22.82-123.87,68.6-123.87,68.6h0c.46-18.26-.13-36.46,0-54.73V200.76Z"
                                            opacity="0.5" fill="CurrentColor"/>
                                        <path
                                            d="M0,273.21c35.36,19.21,70.43,39,105.7,58.4,6.06,3.21,11.84,7,18.19,9.64l.07.31Q67,374.79,10,408.05C6,402,4,394.86,2.53,387.8.14,376,0,364,0,352v-78.8Z"
                                            opacity="0.7" fill="CurrentColor"/>
                                        <path
                                            d="M495.27,273.07c.06,27.65,0,55.3,0,82.95.4,17.73-.12,36.62-9.57,52.25-34.2-20-114.33-66.6-114.33-66.6S454.1,295.89,495.27,273.07Z"
                                            opacity="0.5" fill="CurrentColor"/>
                                        <path
                                            d="M10,408Q67,374.72,124,341.53c-.25,46.83.08,93.67-.16,140.49q-40.35-22.75-80.49-45.86C30.82,428.76,18,420.53,10,408Z"
                                            opacity="0.7" fill="CurrentColor"/>
                                        <path
                                            d="M124,341.53c41.28,22.78,82.33,45.76,123.6,68.54-41.2,24-123.7,72-123.76,71.95.24-46.82-.09-93.66.16-140.49Z"
                                            opacity="0.5" fill="CurrentColor"/>
                                        <path
                                            d="M371.2,341.76l.2-.09c.12,46.84-.25,93.69.19,140.53l-.31.15c-32.66-19.51-65.71-38.4-98.52-57.68-8.26-4.7-25.18-14.6-25.18-14.6S330,364.21,371.2,341.76Z"
                                            opacity="0.5" fill="CurrentColor"/>
                                        <path
                                            d="M371.4,341.67h0c3.65,2.49,80.13,46.62,114.33,66.6-4.86,8.3-12.56,14.39-20.32,19.84-12.52,8.42-25.88,15.47-38.9,23.05-18.31,10.35-36.5,20.91-54.92,31-.44-46.84-.07-93.69-.19-140.53Z"
                                            opacity="0.7" fill="CurrentColor"/>
                                        <path
                                            d="M247.58,410.07V543c-10.25-1.51-21.42-3.87-30.5-9.08C186,516.66,154.81,499.5,123.82,482,165,458,206.38,434.12,247.58,410.07Z"
                                            opacity="0.5" fill="CurrentColor"/>
                                        <path
                                            d="M247.58,410.07s16.92,9.9,25.18,14.6c32.81,19.28,65.86,38.17,98.52,57.68q-47.79,26.44-95.57,53A62.47,62.47,0,0,1,249.84,543h-2.26Z"
                                            opacity="0.7" fill="CurrentColor"/>
                                        <path d="M602.83,233.66" fill="CurrentColor"/>
                                    </svg>
                                @elseif($network['key'] === 'share_in_telegram')
                                    <svg class="size-7 fill-current" xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 24 24">
                                        <path
                                            d="M9.036 15.604l-.398 5.601c.57 0 .817-.243 1.112-.533l2.665-2.549 5.525 4.039c1.013.558 1.736.264 1.995-.934l3.618-16.92c.32-1.49-.539-2.073-1.538-1.714L1.148 9.662c-1.443.558-1.421 1.358-.245 1.718l5.565 1.739 12.927-8.153c.609-.372 1.164-.167.707.205"/>
                                    </svg>
                                @elseif($network['key'] === 'share_in_splus')
                                    <svg class="size-7 fill-current" xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 977.48 1000">
                                        <g id="File">
                                            <g>
                                                <path stroke="currentColor" stroke-width="3"
                                                      d="M781.85,1000H768.5l-5.16-2.68c-19.45-10.12-38.68-20.64-57.91-31.17-13.83-7.58-27.68-15.15-41.59-22.57-84.85,32.86-180.36,41.17-270.3,23.33A487.32,487.32,0,0,1,5.3,564C-.25,529.33-1.86,491.78.51,452.43c2.51-27.77,5.6-48.52,10.09-68a445.54,445.54,0,0,1,24.82-80.1,441.92,441.92,0,0,1,36.93-72.61C91,201,114.82,170.86,143,142.44c15.14-14.74,27-25.29,38.92-34.5C253.8,49.46,344.81,12,437.74,2.72l3.36-.31c5.7-.54,11.42-1,17.07-2L462.32,0l56.07.24c7,1,14.11,1.82,21.18,2.63,15.68,1.82,31.9,3.69,48.25,7.54a429.23,429.23,0,0,1,68.11,19.38c21.59,7.39,44.44,17.8,71.21,32.49A491.07,491.07,0,0,1,868.22,181.09a491.73,491.73,0,0,1,57,88.35,455.74,455.74,0,0,1,31.62,80.21,457.7,457.7,0,0,1,17.07,84.17A482.63,482.63,0,0,1,971.22,562a466.52,466.52,0,0,1-33.56,117.85c-28,66.13-71.79,126.49-127,175,0,5.27.1,10.53.16,15.81.34,32.52.69,66.14-1,99.44l-.23,4.75-2.05,4.29a90.5,90.5,0,0,1-5,8.76l-7,11.18ZM666.39,891.1l9.9,5.2c17.44,9.15,34.72,18.61,52,28.08,11.59,6.34,23.2,12.7,34.84,19,.55-24.06.29-48.39.05-72.12-.09-9-.19-18-.24-27L762.88,833l8.56-7.19c53.53-44.94,95.87-101.9,122.45-164.7A420.54,420.54,0,0,0,924.13,555l0-.25A435.82,435.82,0,0,0,926.57,439a412.2,412.2,0,0,0-15.4-75.85,410.25,410.25,0,0,0-28.5-72.33A441.95,441.95,0,0,0,704,103.91c-24.12-13.23-44.6-22.59-64.24-29.33a388.73,388.73,0,0,0-62-17.64c-14.49-3.39-28.66-5-43.66-6.76-6.91-.8-13.83-1.61-20.73-2.56h-49c-6.48,1.05-12.73,1.63-18.79,2.2l-3.16.29c-83.66,8.34-165.68,42.12-230.86,95.11-10.83,8.42-21.49,17.88-35,31-25.24,25.47-46.76,52.66-63.66,80.52A397.1,397.1,0,0,0,79.5,322.34,400.24,400.24,0,0,0,57.1,394.7C53,412.42,50.24,431.2,48,456c-2.11,35.17-.67,69.22,4.34,100.52A440.86,440.86,0,0,0,402.69,920.18c84.63,16.76,174.58,8,253.39-24.79Z"
                                                      transform="translate(0.55)"/>
                                                <path stroke="currentColor" stroke-width="3"
                                                      d="M430.51,806c-64.32,0-128.64-20.89-180.14-60.46l-3-2.5c-19.35-16.3-41.29-34.76-55.39-60l-36.62-65.56L223.07,650c10.88,5,81.14,24.5,128.92-10.23a108.76,108.76,0,0,0,37.89-62.5c4.3-20.72,2.32-44.37-6-72.55-2.73-10.15-5.72-19.63-8.71-29.1-5.1-16.22-10.38-33-13.83-50.64q-7.39-43.9.49-84a219.06,219.06,0,0,1,47.24-97.34c51.76-63.77,169-70.72,174-71l49.28-2.63-28.61,40.21c-17,24-32.24,58.64-27.69,71.8,7.24,21.84,20.81,41.6,33.14,58.09,6.42,9.1,12.7,17.44,19,25.78,10.23,13.6,20.81,27.65,30.35,42.68,15.5,26.21,26.5,50.53,34,75,10.6,37.8,13.68,73.74,9.35,107.4a224.33,224.33,0,0,1-26.19,80.19c-33,56.07-90.12,100-157.07,121.17A287.07,287.07,0,0,1,430.51,806ZM279.14,707.59l1.08.91c62.29,47.83,148.4,62.81,223.94,38.49,56-17.71,103.39-53.9,130.14-99.33A176.38,176.38,0,0,0,654.65,585c3.53-27.39.9-57-7.79-88-6.25-20.25-15.78-41.23-29-63.54-8.11-12.77-17.67-25.47-27.78-38.91-6.6-8.75-13.18-17.51-19.48-26.46-14.21-19-30.42-42.75-39.71-70.79-7.55-21.86-.71-48.24,8.92-70.37-33.54,7.41-73.57,21.67-93.9,46.88l-.42.5a171.07,171.07,0,0,0-37,76.09c-4.05,20.74-4.18,43-.31,66,2.82,14.41,7.47,29.2,12.4,44.87,3.19,10.11,6.36,20.23,9.12,30.47,10.44,35.33,12.72,66.56,6.82,94.93-6.89,35-27.21,68.19-55.71,90.92C348.52,701.11,311.52,708.08,279.14,707.59Z"
                                                      transform="translate(0.55)"/>
                                            </g>
                                        </g>
                                    </svg>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-2 h-14 max-h-14">
                                    <div
                                        class="flex flex-col justify-center h-14 max-h-14 min-w-0 overflow-hidden px-2.5 py-1.5 rounded-lg bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200">
                                        <p class="text-sm font-bold text-slate-900 dark:text-slate-100 truncate">{{ $network['label'] }}</p>
                                        <p class="text-xs font-semibold ltr text-left truncate" dir="ltr"
                                           title="{{ $network['channel_id'] }}">{{  '@' . $network['channel_id'] }}</p>
                                    </div>

                                    @if($network['channel_link'])
                                        <a href="{{ $network['channel_link'] }}"
                                           target="_blank"
                                           aria-label="باز کردن لینک {{ $network['label'] }}"
                                           title="باز کردن لینک"
                                           class="inline-flex shrink-0 items-center justify-center w-9 h-9 text-blue-600 transition rounded-xl bg-blue-50 hover:bg-blue-100 hover:text-blue-700 dark:bg-blue-900/30 dark:text-blue-300 dark:hover:bg-blue-900/50">
                                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M14 5h5m0 0v5m0-5L10 14"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M5 9v10h10"></path>
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    @if($successMessage !== '')
        <div class="mx-4 mb-6">
            <div
                class="p-4 text-sm border rounded-xl border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-700 dark:bg-emerald-900/20 dark:text-emerald-300">
                {{ $successMessage }}
            </div>
        </div>
    @endif

    @if(!$paymentCompleted)
        <div class="mx-4 mb-6">
            <div class="p-5 border rounded-2xl bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700">
                <h3 class="mb-2 text-base font-bold text-slate-900 dark:text-slate-100">زمان انتشار</h3>
                <p class="mb-4 text-xs text-slate-600 dark:text-slate-400">
                    زمان دلخواه انتشار را انتخاب کنید.
                </p>

                @php
                    $shareScheduleOptions = collect($this->shareScheduleOptions)
                        ->partition(fn ($slot) => ! $slot['isTomorrow'])
                        ->flatten(1);
                @endphp

                <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-5"
                     wire:loading.class="opacity-70 pointer-events-none"
                     wire:target="selectShareSchedule">
                    @foreach($shareScheduleOptions as $slot)
                        <button
                            type="button"
                            wire:click="selectShareSchedule('{{ $slot['value'] }}')"
                            wire:loading.attr="disabled"
                            wire:target="selectShareSchedule"
                            wire:key="share-schedule-{{ $slot['value'] }}"
                            class="relative px-3 py-3 text-sm font-medium transition-all duration-200 border rounded-xl disabled:opacity-60 disabled:cursor-not-allowed
                            {{ $shareSchedule === $slot['value']
                                ? 'bg-blue-500 text-white border-blue-500 shadow-md'
                                : 'bg-white text-slate-700 border-slate-200 hover:border-blue-300 hover:bg-blue-50 dark:bg-slate-900 dark:text-slate-200 dark:border-slate-700 dark:hover:border-blue-500 dark:hover:bg-slate-700'
                            }}">
                            <span>{{ $slot['label'] }}</span>
                            @if($slot['isTomorrow'])
                                <span
                                    class="mr-1 text-xs {{ $shareSchedule === $slot['value'] ? 'text-blue-100' : 'text-amber-600 dark:text-amber-300' }}">
                                    (فردا)
                                </span>
                            @endif
                        </button>
                    @endforeach
                </div>

                <div wire:loading.flex wire:target="selectShareSchedule"
                     class="items-center gap-2 mt-3 text-xs text-blue-600 dark:text-blue-300">
                    <svg class="animate-spin size-4" viewBox="0 0 24 24" fill="none">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4A4 4 0 008 12H4z"></path>
                    </svg>
                    <span>در حال اعمال زمان انتشار...</span>
                </div>
            </div>
        </div>
    @endif

    @if(!$paymentCompleted)
        <div class="mx-4 mb-6 space-y-4">
            <div
                class="flex items-center justify-center gap-2 p-4 rounded-xl bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 text-amber-900 dark:text-amber-300">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>@lang('ads.payable_amount')</span>
                <span class="font-semibold">{{ number_format($amount) }}</span>
            </div>
        </div>
    @endif

    @php
        $defaultPaymentMethod = $bazaarPayOnlyMode
            ? 'online'
            : (($canPay && $amount)
            ? 'wallet'
            : ($canUseOnlinePayment ? 'online' : (($showReceiptOption || $hasReceiptUnderReview) ? 'receipt' : '')));
        $onlinePaymentTitle = $bazaarPayOnlyMode ? 'پرداخت با بازارپی' : __('ads.online_payment');
        $onlinePaymentDescription = $bazaarPayOnlyMode ? 'پرداخت از طریق کیف پول بازارپی' : 'پرداخت سریع و امن از طریق درگاه بانکی';
    @endphp

    <div x-data="{ selectedPaymentMethod: '{{ $defaultPaymentMethod }}' }" class="px-4">
        @if(!$paymentCompleted && ($canPay || $canUseOnlinePayment || $showReceiptOption || $hasReceiptUnderReview))
            <div
                class="p-6 mb-6 bg-white border border-gray-100 shadow-md dark:bg-slate-800 rounded-2xl dark:border-slate-700">
                <label class="block mb-4 text-sm font-medium text-gray-700 dark:text-gray-300">
                    نحوه پرداخت
                </label>

                <div class="space-y-3">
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
                                    <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">
                                        کسر مستقیم مبلغ از موجودی کیف پول - موجودی
                                        شما: {{ number_format($fullBalance) }} {{ \App\Helpers\Configs::getCurrency() }}
                                    </p>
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
                                    <h3 class="text-base font-semibold text-gray-800 dark:text-white">پرداخت به حساب و
                                        ارسال رسید</h3>
                                    <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">واریز دستی و ارسال
                                        تصویر رسید</p>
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

        @if(!$bazaarPayOnlyMode && !$paymentCompleted && ($showReceiptOption || $hasReceiptUnderReview))
            <div x-show="selectedPaymentMethod === 'receipt'" x-cloak
                 class="p-6 mb-6 bg-white border border-gray-100 shadow-md dark:bg-slate-800 rounded-2xl dark:border-slate-700">
                <h3 class="mb-2 text-lg font-semibold text-slate-900 dark:text-slate-100">ثبت رسید پرداخت ارتقا</h3>
                <p class="mb-4 text-sm text-slate-600 dark:text-slate-300">لطفا مبلغ را واریز کرده و رسید را همینجا
                    بارگذاری کنید.</p>
                <div class="text-xs sm:text-sm text-blue-800 dark:text-blue-200 mb-2">
                    {!! \App\Helpers\Configs::get('top_up_description') !!}
                </div>

                @if($hasReceiptUnderReview)
                    <div
                        class="p-4 text-sm border rounded-xl bg-amber-50 border-amber-200 text-amber-700 dark:bg-amber-900/20 dark:border-amber-700 dark:text-amber-300">
                        رسید این ارتقا ثبت شده و در انتظار تایید مدیر است.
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
                                      placeholder="مثال: واریز بابت انتشار شبکه اجتماعی"></textarea>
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

        @if(!$paymentCompleted)
            <div class="space-y-3 pb-6">
                @if(!$receiptOnlyMode && $requiredStars)
                    <button
                        wire:click="useStars"
                        wire:loading.attr="disabled"
                        wire:target="useStars"
                        aria-label="پرداخت با {{ $requiredStars }} امتیاز"
                        class="group relative w-full flex items-center justify-center gap-3 px-6 py-4 bg-amber-500 text-white font-semibold rounded-xl shadow-lg hover:bg-amber-600 hover:shadow-xl transition-all duration-200 overflow-hidden disabled:opacity-60 disabled:cursor-not-allowed">
                        <span class="relative z-10" wire:loading.remove wire:target="useStars">
                            @lang('ads.use_stars')
                            <span class="inline-block px-3 py-1 ml-2 text-sm rounded-full bg-white/20">{{ $requiredStars }}</span>
                        </span>
                        <span class="relative z-10" wire:loading wire:target="useStars">در حال پرداخت...</span>
                    </button>
                @endif

                @if($receiptOnlyMode && !$hasReceiptUnderReview)
                    <div
                        class="p-4 text-sm border rounded-xl border-amber-200 bg-amber-50 text-amber-700 dark:border-amber-700 dark:bg-amber-900/20 dark:text-amber-300">
                        برای این ارتقا یک رسید ثبت شده و تا زمان بررسی، امکان انتخاب روش پرداخت دیگر وجود ندارد.
                    </div>
                @else
                    @if(!$bazaarPayOnlyMode && $canPay && $amount)
                        <button
                            x-show="selectedPaymentMethod === 'wallet'"
                            x-cloak
                            wire:click="use_wallet_balance"
                            wire:loading.attr="disabled"
                            wire:target="use_wallet_balance"
                            class="group relative w-full flex items-center justify-center gap-3 px-6 py-4 bg-blue-500 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform transition-all duration-200 overflow-hidden disabled:opacity-60 disabled:cursor-not-allowed">
                            <div
                                class="absolute inset-0 transition-opacity opacity-0 bg-white/20 group-hover:opacity-100"></div>
                            <span class="relative z-10">
                            <span wire:loading.remove
                                  wire:target="use_wallet_balance">@lang('ads.pay_from_wallet')</span>
                            <span wire:loading wire:target="use_wallet_balance">در حال پردازش...</span>
                        </span>
                        </button>
                    @endif

                    @if($canUseOnlinePayment)
                        <button
                            x-show="selectedPaymentMethod === 'online'"
                            x-cloak
                            wire:click="directCharge"
                            wire:loading.attr="disabled"
                            wire:target="directCharge"
                            class="group relative w-full flex items-center justify-center gap-3 px-6 py-4 bg-blue-500 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform transition-all duration-200 overflow-hidden disabled:opacity-60 disabled:cursor-not-allowed">
                            <div
                                class="absolute inset-0 transition-opacity opacity-0 bg-white/20 group-hover:opacity-100"></div>
                            <span class="relative z-10">
                            <span wire:loading.remove wire:target="directCharge">{{ $onlinePaymentTitle }}</span>
                            <span wire:loading wire:target="directCharge">در حال انتقال...</span>
                        </span>
                        </button>
                    @endif

                    @if(!$bazaarPayOnlyMode && (($showReceiptOption || $hasReceiptUnderReview) && !$hasReceiptUnderReview))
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
                            <span class="relative z-10">ثبت رسید و ارسال برای بررسی</span>
                        </button>
                        @if($hasWalletBalance)
                            <div x-show="selectedPaymentMethod === 'receipt'" x-cloak
                                 class="text-xs text-amber-600 dark:text-amber-400">
                                به دلیل داشتن موجودی کیف پول، ارسال رسید برای این ارتقا غیرفعال است.
                            </div>
                        @endif
                    @endif

                    @if(!$canPay && !$canUseOnlinePayment && !($showReceiptOption || $hasReceiptUnderReview))
                        <div
                            class="p-4 text-sm border rounded-xl border-amber-200 bg-amber-50 text-amber-700 dark:border-amber-700 dark:bg-amber-900/20 dark:text-amber-300">
                            در حال حاضر روش پرداخت فعالی برای این ارتقا وجود ندارد.
                        </div>
                    @endif
                @endif
                <a href="{{ route('ad_boost', ['ad' => $ad]) }}" wire:navigate
                   class="w-full inline-flex items-center justify-center px-6 py-3 font-medium rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-800 dark:bg-slate-700 dark:hover:bg-slate-600 dark:text-slate-100 transition-all duration-200">
                    بازگشت
                </a>
            </div>
        @endif
    </div>
</div>
