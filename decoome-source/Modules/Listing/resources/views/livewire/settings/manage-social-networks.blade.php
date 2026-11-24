<div class="p-4 xl:p-6 bg-white dark:bg-slate-900 rounded-2xl container mx-auto">
    <div class="flex flex-col gap-4 sm:flex-row sm:justify-between sm:items-center mb-6">
        <h2 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-white">@lang('socialMedia.manage_social_networks')</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 w-full sm:w-auto">
            <button wire:click="enableAll"
                    class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded flex items-center justify-center sm:justify-start">
                <svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                @lang('socialMedia.enable_all')
            </button>
            <button wire:click="disableAll"
                    class="bg-rose-500 hover:bg-rose-700 text-white font-bold py-2 px-4 rounded flex items-center justify-center sm:justify-start">
                <svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                @lang('socialMedia.disable_all')
            </button>
        </div>
    </div>

    <!-- Information Box -->
    <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mb-6">
        <div class="flex flex-col sm:flex-row items-start gap-3 sm:gap-0">
            <svg class="w-6 h-6 text-blue-500 dark:text-blue-400 mt-0.5 me-3 flex-shrink-0" fill="none"
                 stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div>
                <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-100 mb-2">@lang('socialMedia.guide_title')</h3>
                <div class="text-blue-800 dark:text-blue-200 space-y-2">
                    <ul class="list-disc list-inside space-y-1 text-sm">
                        <li>@lang('socialMedia.guide_1')</li>
                        <li>@lang('socialMedia.guide_2')</li>
                        <li>@lang('socialMedia.guide_3')</li>
                        <li>@lang('socialMedia.guide_4')</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @if (session()->has('message'))
        <div
            class="bg-green-100 dark:bg-green-900/20 border border-green-400 dark:border-green-800 text-green-700 dark:text-green-300 px-4 py-3 rounded mb-4">
            {{ session('message') }}
        </div>
    @endif

    <div class="mb-6">
        <label class="inline-flex items-center gap-2 cursor-pointer">
            <input
                type="checkbox"
                class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500"
                wire:click="toggleAllowLinkForAllAds"
                @checked($allowLinkForAllAds)
            >
            <span
                class="text-sm font-medium text-gray-700 dark:text-gray-300">فعال‌سازی لینک برای همه دسته بندی ها</span>
        </label>
        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
            اگر این گزینه فعال نباشد، باید از مدیریت دسته‌بندی برای دسته‌بندی‌های دلخواه به صورت دستی آن را فعال کنید.
        </p>
    </div>

    {{--
    <!-- Allow Multiple Links Toggle -->
    <div class="mb-6 bg-white dark:bg-slate-800 border-2 rounded-lg p-4 transition-all duration-200 cursor-pointer hover:shadow-md
        {{ $allowMultipleLinks ? 'border-blue-500 dark:border-blue-600 bg-blue-50 dark:bg-blue-900/20' : 'border-gray-200 dark:border-gray-700' }}"
         wire:click="toggleAllowMultipleLinks">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-blue-500">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                         xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 10-5.656-5.656l-1.1 1.1"></path>
                    </svg>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 dark:text-white">@lang('socialMedia.allow_multiple_links')</h4>
                    <p class="text-xs text-gray-500 dark:text-gray-400">@lang('socialMedia.allow_multiple_links_description')</p>
                </div>
            </div>
            <div class="flex items-center">
                @if($allowMultipleLinks)
                    <div class="flex items-center gap-2">
                        <span
                            class="text-blue-600 dark:text-blue-400 text-sm font-medium">@lang('socialMedia.status_enabled')</span>
                        <div class="w-5 h-5 rounded-full bg-blue-500 dark:bg-blue-600 flex items-center justify-center">
                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                      d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                    </div>
                @else
                    <div class="flex items-center gap-2">
                        <span
                            class="text-gray-400 dark:text-gray-500 text-sm font-medium">@lang('socialMedia.status_disabled')</span>
                        <div class="w-5 h-5 rounded-full border-2 border-gray-300 dark:border-gray-600"></div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    --}}

    <!-- Social Networks Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($availableNetworks as $key => $network)
            <div wire:key="network-{{ $key }}"
                 class="bg-white dark:bg-slate-800 border-2 rounded-lg p-4 transition-all duration-200 cursor-pointer hover:shadow-md
                        {{ $this->isEnabled($key) ? 'border-green-500 dark:border-green-600 bg-green-50 dark:bg-green-900/20' : 'border-gray-200 dark:border-gray-700' }}"
                 wire:click="toggleNetwork('{{ $key }}')">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        @if($key === 'instagram')
                            <div
                                class="w-10 h-10 flex items-center justify-center rounded-lg bg-gradient-to-br from-purple-600 via-pink-500 to-orange-400">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white"
                                     class="w-6 h-6">
                                    <path
                                        d="M7.5 2h9A5.5 5.5 0 0 1 22 7.5v9A5.5 5.5 0 0 1 16.5 22h-9A5.5 5.5 0 0 1 2 16.5v-9A5.5 5.5 0 0 1 7.5 2zm0 2A3.5 3.5 0 0 0 4 7.5v9A3.5 3.5 0 0 0 7.5 20h9a3.5 3.5 0 0 0 3.5-3.5v-9A3.5 3.5 0 0 0 16.5 4h-9zM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6zm5.25-.75a1.25 1.25 0 1 1-2.5 0 1.25 1.25 0 0 1 2.5 0z"/>
                                </svg>
                            </div>
                        @elseif($key === 'telegram')
                            <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-blue-500">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white"
                                     class="w-6 h-6">
                                    <path
                                        d="M9.036 15.604l-.398 5.601c.57 0 .817-.243 1.112-.533l2.665-2.549 5.525 4.039c1.013.558 1.736.264 1.995-.934l3.618-16.92c.32-1.49-.539-2.073-1.538-1.714L1.148 9.662c-1.443.558-1.421 1.358-.245 1.718l5.565 1.739 12.927-8.153c.609-.372 1.164-.167.707.205"/>
                                </svg>
                            </div>
                        @elseif($key === 'x')
                            <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-black">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="white" class="w-6 h-6"
                                     viewBox="0 0 24 24">
                                    <path
                                        d="M18.244 2H21l-6.68 7.65L22 22h-6.828l-5.35-7.094L4.828 22H2l7.242-8.3L2 2h6.828l4.926 6.515L18.244 2zM17.172 20h1.807L8.828 4H7.02l10.152 16z"/>
                                </svg>
                            </div>
                        @elseif($key === 'bale')
                            <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-green-500">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="white" class="w-6 h-6"
                                     viewBox="0 0 24 24">
                                    <path
                                        d="M12 2C6.48 2 2 6.03 2 11c0 2.8 1.5 5.3 3.86 6.94L5 22l4.58-2.3c.76.2 1.57.3 2.42.3 5.52 0 10-4.03 10-9s-4.48-9-10-9z"/>
                                </svg>
                            </div>
                        @elseif($key === 'eitaa')
                            <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-orange-500">
                                <svg class="w-6 h-6 fill-white" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="m5.968 23.942a6.624 6.624 0 0 1 -2.332-.83c-1.62-.929-2.829-2.593-3.217-4.426-.151-.717-.17-1.623-.15-7.207.019-6.009.005-5.699.291-6.689.142-.493.537-1.34.823-1.767 1.055-1.57 2.607-2.578 4.53-2.943.384-.073.94-.08 6.056-.08 6.251 0 6.045-.009 7.066.314a6.807 6.807 0 0 1 4.314 4.184c.33.937.346 1.087.369 3.555l.02 2.23-.391.268c-.558.381-1.29 1.06-2.316 2.15-1.182 1.256-2.376 2.42-2.982 2.907-1.309 1.051-2.508 1.651-3.726 1.864-.634.11-1.682.067-2.302-.095-.553-.144-.517-.168-.726.464a6.355 6.355 0 0 0 -.318 1.546l-.031.407-.146-.03c-1.215-.241-2.419-1.285-2.884-2.5a3.583 3.583 0 0 1 -.26-1.219l-.016-.34-.309-.284c-.644-.59-1.063-1.312-1.195-2.061-.212-1.193.34-2.542 1.538-3.756 1.264-1.283 3.127-2.29 4.953-2.68.658-.14 1.818-.177 2.403-.075 1.138.198 2.067.773 2.645 1.639.182.271.195.31.177.555a.812.812 0 0 1 -.183.493c-.465.651-1.848 1.348-3.336 1.68-2.625.585-4.294-.142-4.033-1.759.026-.163.04-.304.031-.313-.032-.032-.293.104-.575.3-.479.334-.903.984-1.05 1.607-.036.156-.05.406-.034.65.02.331.053.454.192.736.092.186.275.45.408.589l.24.251-.096.122a4.845 4.845 0 0 0 -.677 1.217 3.635 3.635 0 0 0 -.105 1.815c.103.461.421 1.095.739 1.468.242.285.797.764.886.764.024 0 .044-.048.044-.106.001-.23.184-.973.326-1.327.423-1.058 1.351-1.96 2.82-2.74.245-.13.952-.47 1.572-.757 1.36-.63 2.103-1.015 2.511-1.305 1.176-.833 1.903-2.065 2.14-3.625.086-.57.086-1.634 0-2.207-.368-2.438-2.195-4.096-4.818-4.37-2.925-.307-6.648 1.953-8.942 5.427-1.116 1.69-1.87 3.565-2.187 5.443-.123.728-.169 2.08-.093 2.75.193 1.704.822 3.078 1.903 4.156a6.531 6.531 0 0 0 1.87 1.313c2.368 1.13 4.99 1.155 7.295.071.996-.469 1.974-1.196 3.023-2.25 1.02-1.025 1.71-1.88 3.592-4.458 1.04-1.423 1.864-2.368 2.272-2.605l.15-.086-.019 3.091c-.018 2.993-.022 3.107-.123 3.561-.6 2.678-2.54 4.636-5.195 5.242l-.468.107-5.775.01c-4.734.008-5.85-.002-6.19-.056z"/>
                                </svg>
                            </div>
                        @elseif($key === 'rubika')
                            <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-[#1d8fcb]">
                                <svg class="w-6 h-6" viewBox="0 0 495.37 543.04">
                                    <path
                                        d="M246.07,0h1.76c.48,42.73-.25,128.44-.25,128.44-40.86-22.92-82-45.3-122.84-68.29q40.13-22.81,80.32-45.51c12.69-7.16,26.33-13.31,41-14.64Z"
                                        opacity="0.5" fill="white"/>
                                    <path
                                        d="M247.73,0h3C266.62,1.43,281,9,294.67,16.68Q332.91,38.25,371.05,60c-41,22.73-82.45,45.82-123.51,68.48-.35-42.73.63-85.77.15-128.5Z"
                                        opacity="0.7" fill="white"/>
                                    <path
                                        d="M124.77,60.11,247.61,128.4,123.92,200.66s-.06-45.85.08-68.71C123.89,108.21,124.77,60.11,124.77,60.11Z"
                                        opacity="0.5" fill="white"/>
                                    <path
                                        d="M371.19,60l.35.19c-.1,42.59,0,85.18,0,127.77-.07,4.17-.11,12.77-.11,12.77L247.62,128.45S330.2,82.76,371.23,60Z"
                                        opacity="0.7" fill="white"/>
                                    <path
                                        d="M371.44,60.21c27.28,15.51,54.37,31.36,81.47,47.17,13.11,7.36,27,15.52,34.16,29.39-38.38,21.25-115.68,64-115.68,64s-.06-8.61,0-12.78q0-63.89,0-127.77Z"
                                        opacity="0.5" fill="white"/>
                                    <path
                                        d="M46.5,105c25.65-15,78.19-44.88,78.19-44.88L124,200.66S47,158.21,8.71,137C17.05,122.13,32.11,113.12,46.5,105Z"
                                        opacity="0.7" fill="white"/>
                                    <path
                                        d="M0,193C.11,174.17-.23,154.15,8.66,137,47,158.21,123.92,200.66,123.92,200.66,82.55,224.58,41.38,248.86,0,272.81,0,246.21,0,219.62,0,193Z"
                                        opacity="0.7" fill="white"/>
                                    <path
                                        d="M487.07,136.77c7.54,14.1,8.64,30.5,8.22,46.19v90.11L371.41,200.76S448.69,158,487.07,136.77Z"
                                        opacity="0.7" fill="white"/>
                                    <path
                                        d="M0,272.81c41.35-24,82.52-48.23,123.89-72.15q-.06,70.29,0,140.56c-6.35-2.65-12.13-6.43-18.19-9.64C70.5,312.21,35.38,292.39,0,273.21v-.4Z"
                                        opacity="0.5" fill="white"/>
                                    <path
                                        d="M371.39,200.76s123.88,72.14,123.88,72.31c-41.17,22.82-123.87,68.6-123.87,68.6h0c.46-18.26-.13-36.46,0-54.73V200.76Z"
                                        opacity="0.5" fill="white"/>
                                    <path
                                        d="M0,273.21c35.36,19.21,70.43,39,105.7,58.4,6.06,3.21,11.84,7,18.19,9.64l.07.31Q67,374.79,10,408.05C6,402,4,394.86,2.53,387.8.14,376,0,364,0,352v-78.8Z"
                                        opacity="0.7" fill="white"/>
                                    <path
                                        d="M495.27,273.07c.06,27.65,0,55.3,0,82.95.4,17.73-.12,36.62-9.57,52.25-34.2-20-114.33-66.6-114.33-66.6S454.1,295.89,495.27,273.07Z"
                                        opacity="0.5" fill="white"/>
                                    <path
                                        d="M10,408Q67,374.72,124,341.53c-.25,46.83.08,93.67-.16,140.49q-40.35-22.75-80.49-45.86C30.82,428.76,18,420.53,10,408Z"
                                        opacity="0.7" fill="white"/>
                                    <path
                                        d="M124,341.53c41.28,22.78,82.33,45.76,123.6,68.54-41.2,24-123.7,72-123.76,71.95.24-46.82-.09-93.66.16-140.49Z"
                                        opacity="0.5" fill="white"/>
                                    <path
                                        d="M371.2,341.76l.2-.09c.12,46.84-.25,93.69.19,140.53l-.31.15c-32.66-19.51-65.71-38.4-98.52-57.68-8.26-4.7-25.18-14.6-25.18-14.6S330,364.21,371.2,341.76Z"
                                        opacity="0.5" fill="white"/>
                                    <path
                                        d="M371.4,341.67h0c3.65,2.49,80.13,46.62,114.33,66.6-4.86,8.3-12.56,14.39-20.32,19.84-12.52,8.42-25.88,15.47-38.9,23.05-18.31,10.35-36.5,20.91-54.92,31-.44-46.84-.07-93.69-.19-140.53Z"
                                        opacity="0.7" fill="white"/>
                                    <path
                                        d="M247.58,410.07V543c-10.25-1.51-21.42-3.87-30.5-9.08C186,516.66,154.81,499.5,123.82,482,165,458,206.38,434.12,247.58,410.07Z"
                                        opacity="0.5" fill="white"/>
                                    <path
                                        d="M247.58,410.07s16.92,9.9,25.18,14.6c32.81,19.28,65.86,38.17,98.52,57.68q-47.79,26.44-95.57,53A62.47,62.47,0,0,1,249.84,543h-2.26Z"
                                        opacity="0.7" fill="white"/>
                                    <path d="M602.83,233.66" fill="white"/>
                                </svg>
                            </div>
                        @elseif($key === 'rubino')
                            <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-[#e6007e]">
                                <svg class="w-6 h-6" viewBox="0 0 495.37 543.04">
                                    <path
                                        d="M246.07,0h1.76c.48,42.73-.25,128.44-.25,128.44-40.86-22.92-82-45.3-122.84-68.29q40.13-22.81,80.32-45.51c12.69-7.16,26.33-13.31,41-14.64Z"
                                        opacity="0.5" fill="white"/>
                                    <path
                                        d="M247.73,0h3C266.62,1.43,281,9,294.67,16.68Q332.91,38.25,371.05,60c-41,22.73-82.45,45.82-123.51,68.48-.35-42.73.63-85.77.15-128.5Z"
                                        opacity="0.7" fill="white"/>
                                    <path
                                        d="M124.77,60.11,247.61,128.4,123.92,200.66s-.06-45.85.08-68.71C123.89,108.21,124.77,60.11,124.77,60.11Z"
                                        opacity="0.5" fill="white"/>
                                    <path
                                        d="M371.19,60l.35.19c-.1,42.59,0,85.18,0,127.77-.07,4.17-.11,12.77-.11,12.77L247.62,128.45S330.2,82.76,371.23,60Z"
                                        opacity="0.7" fill="white"/>
                                    <path
                                        d="M371.44,60.21c27.28,15.51,54.37,31.36,81.47,47.17,13.11,7.36,27,15.52,34.16,29.39-38.38,21.25-115.68,64-115.68,64s-.06-8.61,0-12.78q0-63.89,0-127.77Z"
                                        opacity="0.5" fill="white"/>
                                    <path
                                        d="M46.5,105c25.65-15,78.19-44.88,78.19-44.88L124,200.66S47,158.21,8.71,137C17.05,122.13,32.11,113.12,46.5,105Z"
                                        opacity="0.7" fill="white"/>
                                    <path
                                        d="M0,193C.11,174.17-.23,154.15,8.66,137,47,158.21,123.92,200.66,123.92,200.66,82.55,224.58,41.38,248.86,0,272.81,0,246.21,0,219.62,0,193Z"
                                        opacity="0.7" fill="white"/>
                                    <path
                                        d="M487.07,136.77c7.54,14.1,8.64,30.5,8.22,46.19v90.11L371.41,200.76S448.69,158,487.07,136.77Z"
                                        opacity="0.7" fill="white"/>
                                    <path
                                        d="M0,272.81c41.35-24,82.52-48.23,123.89-72.15q-.06,70.29,0,140.56c-6.35-2.65-12.13-6.43-18.19-9.64C70.5,312.21,35.38,292.39,0,273.21v-.4Z"
                                        opacity="0.5" fill="white"/>
                                    <path
                                        d="M371.39,200.76s123.88,72.14,123.88,72.31c-41.17,22.82-123.87,68.6-123.87,68.6h0c.46-18.26-.13-36.46,0-54.73V200.76Z"
                                        opacity="0.5" fill="white"/>
                                    <path
                                        d="M0,273.21c35.36,19.21,70.43,39,105.7,58.4,6.06,3.21,11.84,7,18.19,9.64l.07.31Q67,374.79,10,408.05C6,402,4,394.86,2.53,387.8.14,376,0,364,0,352v-78.8Z"
                                        opacity="0.7" fill="white"/>
                                    <path
                                        d="M495.27,273.07c.06,27.65,0,55.3,0,82.95.4,17.73-.12,36.62-9.57,52.25-34.2-20-114.33-66.6-114.33-66.6S454.1,295.89,495.27,273.07Z"
                                        opacity="0.5" fill="white"/>
                                    <path
                                        d="M10,408Q67,374.72,124,341.53c-.25,46.83.08,93.67-.16,140.49q-40.35-22.75-80.49-45.86C30.82,428.76,18,420.53,10,408Z"
                                        opacity="0.7" fill="white"/>
                                    <path
                                        d="M124,341.53c41.28,22.78,82.33,45.76,123.6,68.54-41.2,24-123.7,72-123.76,71.95.24-46.82-.09-93.66.16-140.49Z"
                                        opacity="0.5" fill="white"/>
                                    <path
                                        d="M371.2,341.76l.2-.09c.12,46.84-.25,93.69.19,140.53l-.31.15c-32.66-19.51-65.71-38.4-98.52-57.68-8.26-4.7-25.18-14.6-25.18-14.6S330,364.21,371.2,341.76Z"
                                        opacity="0.5" fill="white"/>
                                    <path
                                        d="M371.4,341.67h0c3.65,2.49,80.13,46.62,114.33,66.6-4.86,8.3-12.56,14.39-20.32,19.84-12.52,8.42-25.88,15.47-38.9,23.05-18.31,10.35-36.5,20.91-54.92,31-.44-46.84-.07-93.69-.19-140.53Z"
                                        opacity="0.7" fill="white"/>
                                    <path
                                        d="M247.58,410.07V543c-10.25-1.51-21.42-3.87-30.5-9.08C186,516.66,154.81,499.5,123.82,482,165,458,206.38,434.12,247.58,410.07Z"
                                        opacity="0.5" fill="white"/>
                                    <path
                                        d="M247.58,410.07s16.92,9.9,25.18,14.6c32.81,19.28,65.86,38.17,98.52,57.68q-47.79,26.44-95.57,53A62.47,62.47,0,0,1,249.84,543h-2.26Z"
                                        opacity="0.7" fill="white"/>
                                    <path d="M602.83,233.66" fill="white"/>
                                </svg>
                            </div>
                        @elseif($key === 'splus')
                            <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-[#056eb7]">
                                <svg class="w-6 h-6 fill-white" xmlns="http://www.w3.org/2000/svg"
                                     viewBox="0 0 977.48 1000">
                                    <g id="File">
                                        <g>
                                            <path stroke="white" stroke-width="3"
                                                  d="M781.85,1000H768.5l-5.16-2.68c-19.45-10.12-38.68-20.64-57.91-31.17-13.83-7.58-27.68-15.15-41.59-22.57-84.85,32.86-180.36,41.17-270.3,23.33A487.32,487.32,0,0,1,5.3,564C-.25,529.33-1.86,491.78.51,452.43c2.51-27.77,5.6-48.52,10.09-68a445.54,445.54,0,0,1,24.82-80.1,441.92,441.92,0,0,1,36.93-72.61C91,201,114.82,170.86,143,142.44c15.14-14.74,27-25.29,38.92-34.5C253.8,49.46,344.81,12,437.74,2.72l3.36-.31c5.7-.54,11.42-1,17.07-2L462.32,0l56.07.24c7,1,14.11,1.82,21.18,2.63,15.68,1.82,31.9,3.69,48.25,7.54a429.23,429.23,0,0,1,68.11,19.38c21.59,7.39,44.44,17.8,71.21,32.49A491.07,491.07,0,0,1,868.22,181.09a491.73,491.73,0,0,1,57,88.35,455.74,455.74,0,0,1,31.62,80.21,457.7,457.7,0,0,1,17.07,84.17A482.63,482.63,0,0,1,971.22,562a466.52,466.52,0,0,1-33.56,117.85c-28,66.13-71.79,126.49-127,175,0,5.27.1,10.53.16,15.81.34,32.52.69,66.14-1,99.44l-.23,4.75-2.05,4.29a90.5,90.5,0,0,1-5,8.76l-7,11.18ZM666.39,891.1l9.9,5.2c17.44,9.15,34.72,18.61,52,28.08,11.59,6.34,23.2,12.7,34.84,19,.55-24.06.29-48.39.05-72.12-.09-9-.19-18-.24-27L762.88,833l8.56-7.19c53.53-44.94,95.87-101.9,122.45-164.7A420.54,420.54,0,0,0,924.13,555l0-.25A435.82,435.82,0,0,0,926.57,439a412.2,412.2,0,0,0-15.4-75.85,410.25,410.25,0,0,0-28.5-72.33A441.95,441.95,0,0,0,704,103.91c-24.12-13.23-44.6-22.59-64.24-29.33a388.73,388.73,0,0,0-62-17.64c-14.49-3.39-28.66-5-43.66-6.76-6.91-.8-13.83-1.61-20.73-2.56h-49c-6.48,1.05-12.73,1.63-18.79,2.2l-3.16.29c-83.66,8.34-165.68,42.12-230.86,95.11-10.83,8.42-21.49,17.88-35,31-25.24,25.47-46.76,52.66-63.66,80.52A397.1,397.1,0,0,0,79.5,322.34,400.24,400.24,0,0,0,57.1,394.7C53,412.42,50.24,431.2,48,456c-2.11,35.17-.67,69.22,4.34,100.52A440.86,440.86,0,0,0,402.69,920.18c84.63,16.76,174.58,8,253.39-24.79Z"
                                                  transform="translate(0.55)"/>
                                            <path stroke="white" stroke-width="3"
                                                  d="M430.51,806c-64.32,0-128.64-20.89-180.14-60.46l-3-2.5c-19.35-16.3-41.29-34.76-55.39-60l-36.62-65.56L223.07,650c10.88,5,81.14,24.5,128.92-10.23a108.76,108.76,0,0,0,37.89-62.5c4.3-20.72,2.32-44.37-6-72.55-2.73-10.15-5.72-19.63-8.71-29.1-5.1-16.22-10.38-33-13.83-50.64q-7.39-43.9.49-84a219.06,219.06,0,0,1,47.24-97.34c51.76-63.77,169-70.72,174-71l49.28-2.63-28.61,40.21c-17,24-32.24,58.64-27.69,71.8,7.24,21.84,20.81,41.6,33.14,58.09,6.42,9.1,12.7,17.44,19,25.78,10.23,13.6,20.81,27.65,30.35,42.68,15.5,26.21,26.5,50.53,34,75,10.6,37.8,13.68,73.74,9.35,107.4a224.33,224.33,0,0,1-26.19,80.19c-33,56.07-90.12,100-157.07,121.17A287.07,287.07,0,0,1,430.51,806ZM279.14,707.59l1.08.91c62.29,47.83,148.4,62.81,223.94,38.49,56-17.71,103.39-53.9,130.14-99.33A176.38,176.38,0,0,0,654.65,585c3.53-27.39.9-57-7.79-88-6.25-20.25-15.78-41.23-29-63.54-8.11-12.77-17.67-25.47-27.78-38.91-6.6-8.75-13.18-17.51-19.48-26.46-14.21-19-30.42-42.75-39.71-70.79-7.55-21.86-.71-48.24,8.92-70.37-33.54,7.41-73.57,21.67-93.9,46.88l-.42.5a171.07,171.07,0,0,0-37,76.09c-4.05,20.74-4.18,43-.31,66,2.82,14.41,7.47,29.2,12.4,44.87,3.19,10.11,6.36,20.23,9.12,30.47,10.44,35.33,12.72,66.56,6.82,94.93-6.89,35-27.21,68.19-55.71,90.92C348.52,701.11,311.52,708.08,279.14,707.59Z"
                                                  transform="translate(0.55)"/>
                                        </g>
                                    </g>
                                </svg>
                            </div>
                        @elseif($key === 'youtube')
                            <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-rose-500">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="white" class="w-6 h-6"
                                     viewBox="0 0 24 24">
                                    <path
                                        d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.2 3.5 12 3.5 12 3.5s-7.2 0-9.4.6a3 3 0 0 0-2.1 2.1C0 8.4 0 12 0 12s0 3.6.5 5.8a3 3 0 0 0 2.1 2.1c2.2.6 9.4.6 9.4.6s7.2 0 9.4-.6a3 3 0 0 0 2.1-2.1c.5-2.2.5-5.8.5-5.8s0-3.6-.5-5.8zM9.5 15.5v-7l6 3.5-6 3.5z"/>
                                </svg>
                            </div>
                        @elseif($key === 'whatsapp')
                            <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-green-600">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="white" class="w-6 h-6"
                                     viewBox="0 0 24 24">
                                    <path
                                        d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                </svg>
                            </div>
                        @elseif($key === 'facebook')
                            <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-blue-500">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="white" class="w-6 h-6"
                                     viewBox="0 0 24 24">
                                    <path
                                        d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                            </div>
                        @elseif($key === 'tiktok')
                            <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-black">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="white" class="w-6 h-6"
                                     viewBox="0 0 24 24">
                                    <path
                                        d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>
                                </svg>
                            </div>
                        @elseif($key === 'linkedin')
                            <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-blue-700">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="white" class="w-6 h-6"
                                     viewBox="0 0 24 24">
                                    <path
                                        d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                </svg>
                            </div>
                        @elseif($key === 'snapchat')
                            <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-yellow-400">
                                <svg viewBox="0 0 192 192" xmlns="http://www.w3.org/2000/svg" fill="none"
                                     class="w-6 h-6">
                                    <path stroke="white" stroke-linejoin="round" stroke-width="12"
                                          d="M95.918 22.002c-11.963-.087-24.145 4.54-32.031 13.717-6.995 7.405-9.636 17.901-9.284 27.868-.03 5.119.032 10.237.05 15.355-4.901-1.217-9.873-4.624-15.063-2.937-4.422 1.313-6.267 7.088-3.596 10.791 2.876 3.761 7.346 5.907 11.08 8.71 1.837 1.5 4.313 2.571 5.68 4.499-.001 4.62-2.425 8.897-4.722 12.786-5.597 8.802-14.342 15.531-23.705 20.18-2.39 1.035-4.59 4.144-2.473 6.499 3.862 3.622 9.327 4.778 14.195 6.486 2.047.64 5.078 1.34 4.886 4.084.335 2.923 2.205 6.066 5.492 6.078 7.873.91 16.289.522 23.345 4.741 6.917 4.006 14.037 8.473 22.255 8.96 8.188.767 16.623-.888 23.642-5.255 5.23-2.884 10.328-6.477 16.456-7.061 5.155-1.206 10.702-.151 15.685-2.072 3.193-1.367 2.762-5.244 4.104-7.808 2.532-1.747 5.77-1.948 8.59-3.102 3.687-1.47 8.335-2.599 10.268-6.413 1.148-3.038-2.312-4.698-4.453-5.88-11.38-5.874-21.631-14.921-26.121-27.191-.496-1.936-2.279-4.834.084-6.255 4.953-4.176 11.413-6.575 15.514-11.715 3.103-3.884.941-10.55-4.141-11.322-4.928-.78-9.525 1.893-14.152 3.127-.404-8.53.502-17.232-.776-25.746-2.429-13.808-13.514-25.157-26.813-29.124-4.521-1.401-9.266-2.037-13.996-2Z"/>
                                </svg>
                            </div>
                        @elseif($key === 'wechat')
                            <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-green-600">
                                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="white"
                                     class="w-6 h-6">
                                    <path
                                        d="M9.23,15.79H9.14a8.74,8.74,0,0,1-3-.54l-.81.54v-.9A6.58,6.58,0,0,1,1.5,9.11c0-3.69,3.42-6.68,7.64-6.68s7.63,3,7.63,6.68v.07"/>
                                    <path
                                        d="M22.5,14.84a5.5,5.5,0,0,1-2.86,4.69v1L18.76,20a7.63,7.63,0,0,1-2.94.58c-3.7,0-6.68-2.57-6.68-5.73s3-5.73,6.68-5.73S22.5,11.68,22.5,14.84Z"/>
                                    <circle cx="6.27" cy="7.2" r="0.95"/>
                                    <circle cx="12" cy="7.2" r="0.95"/>
                                    <circle cx="12.95" cy="13.89" r="0.95"/>
                                    <circle cx="18.68" cy="13.89" r="0.95"/>
                                </svg>
                            </div>
                        @endif
                        <div>
                            <h4 class="font-semibold text-gray-900 dark:text-white">{{ $network['name'] }}</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $key }}</p>
                        </div>
                    </div>
                    <div class="flex items-center">
                        @if($this->isEnabled($key))
                            <div class="flex items-center gap-2">
                                <span
                                    class="text-green-600 dark:text-green-400 text-sm font-medium">@lang('socialMedia.status_enabled')</span>
                                <div
                                    class="w-5 h-5 rounded-full bg-green-500 dark:bg-green-600 flex items-center justify-center">
                                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                              d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                            </div>
                        @else
                            <div class="flex items-center gap-2">
                                <span
                                    class="text-gray-400 dark:text-gray-500 text-sm font-medium">@lang('socialMedia.status_disabled')</span>
                                <div class="w-5 h-5 rounded-full border-2 border-gray-300 dark:border-gray-600"></div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Statistics -->
    <div class="mt-6 p-4 bg-gray-50 dark:bg-slate-800 rounded-lg">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                <span class="text-gray-700 dark:text-gray-300 font-medium">@lang('socialMedia.statistics_title')</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="text-center">
                    <div
                        class="text-2xl font-bold text-green-600 dark:text-green-400">{{ count($socialNetworks) }}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">@lang('socialMedia.stats_enabled')</div>
                </div>
                <div class="text-center">
                    <div
                        class="text-2xl font-bold text-gray-400 dark:text-gray-500">{{ count($availableNetworks) - count($socialNetworks) }}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">@lang('socialMedia.stats_disabled')</div>
                </div>
                <div class="text-center">
                    <div
                        class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ count($availableNetworks) }}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">@lang('socialMedia.stats_total')</div>
                </div>
            </div>
        </div>
    </div>
</div>
