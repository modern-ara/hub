@extends('layout')
@section('dashboard_content')

    <div x-data="{
        showDownloadButton: false,
        showBackupModal: false,
        updateType: '',
        proceedUpdate: false,
        isOnlineUpdateLoading: false,
        isOfflineUpdateLoading: false
    }" class="max-w-5xl mx-auto space-y-6">
        <!-- Version Information Card -->
        <div
            class="relative overflow-hidden transition-all duration-300 border bg-gradient-to-br from-white to-slate-50 dark:from-slate-800 dark:to-slate-900 rounded-3xl border-slate-200/50 dark:border-slate-700/50">
            <div class="relative p-6 md:p-8 lg:p-10">
                <div class="flex items-center gap-3 pb-4 mb-6 border-b border-slate-200 dark:border-slate-700">
                    <div class="p-1.5 bg-blue-500 shadow-lg rounded-xl">
                        <svg class="text-white size-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-blue-500 dark:text-blue-400">
                        @lang('update.version_info')
                    </h2>
                </div>
                <div class="space-y-4">
                    @if(!\App\Helpers\Configs::get('Agency_mode'))
                        <div
                            class="flex items-center justify-between p-4 transition-all duration-200 border bg-white/50 dark:bg-slate-800/50 rounded-xl backdrop-blur-sm border-slate-200/50 dark:border-slate-700/50 hover:bg-white dark:hover:bg-slate-800 group">
                            <div class="flex items-center gap-4">
                                <div
                                    class="p-1 bg-blue-500 rounded-lg shadow-md  transition-transform duration-200">
                                    <svg class="text-white size-8" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                           stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path
                                                d="M7 10C7 8.58579 7 7.87868 7.43934 7.43934C7.87868 7 8.58579 7 10 7H14C15.4142 7 16.1213 7 16.5607 7.43934C17 7.87868 17 8.58579 17 10V14C17 15.4142 17 16.1213 16.5607 16.5607C16.1213 17 15.4142 17 14 17H10C8.58579 17 7.87868 17 7.43934 16.5607C7 16.1213 7 15.4142 7 14V10Z"
                                                stroke="CurrentColor" stroke-width="1.5"></path>
                                            <path d="M12.4286 10L11 12H13L11.5714 14" stroke="CurrentColor"
                                                  stroke-width="1.5" stroke-linecap="round"
                                                  stroke-linejoin="round"></path>
                                            <path
                                                d="M4 12C4 8.22876 4 6.34315 5.17157 5.17157C6.34315 4 8.22876 4 12 4C15.7712 4 17.6569 4 18.8284 5.17157C20 6.34315 20 8.22876 20 12C20 15.7712 20 17.6569 18.8284 18.8284C17.6569 20 15.7712 20 12 20C8.22876 20 6.34315 20 5.17157 18.8284C4 17.6569 4 15.7712 4 12Z"
                                                stroke="CurrentColor" stroke-width="1.5"></path>
                                            <path d="M4 12H2" stroke="CurrentColor" stroke-width="1.5"
                                                  stroke-linecap="round"></path>
                                            <path d="M22 12H20" stroke="CurrentColor" stroke-width="1.5"
                                                  stroke-linecap="round"></path>
                                            <path d="M4 9H2" stroke="CurrentColor" stroke-width="1.5"
                                                  stroke-linecap="round"></path>
                                            <path d="M22 9H20" stroke="CurrentColor" stroke-width="1.5"
                                                  stroke-linecap="round"></path>
                                            <path d="M4 15H2" stroke="CurrentColor" stroke-width="1.5"
                                                  stroke-linecap="round"></path>
                                            <path d="M22 15H20" stroke="CurrentColor" stroke-width="1.5"
                                                  stroke-linecap="round"></path>
                                            <path d="M12 20L12 22" stroke="CurrentColor" stroke-width="1.5"
                                                  stroke-linecap="round"></path>
                                            <path d="M12 2L12 4" stroke="CurrentColor" stroke-width="1.5"
                                                  stroke-linecap="round"></path>
                                            <path d="M9 20L9 22" stroke="CurrentColor" stroke-width="1.5"
                                                  stroke-linecap="round"></path>
                                            <path d="M9 2L9 4" stroke="CurrentColor" stroke-width="1.5"
                                                  stroke-linecap="round"></path>
                                            <path d="M15 20L15 22" stroke="CurrentColor" stroke-width="1.5"
                                                  stroke-linecap="round"></path>
                                            <path d="M15 2L15 4" stroke="CurrentColor" stroke-width="1.5"
                                                  stroke-linecap="round"></path>
                                        </g>
                                    </svg>
                                </div>
                                <span
                                    class="font-semibold text-slate-700 dark:text-slate-200">@lang('update.asanyab_version')</span>
                            </div>
                            <span
                                class="px-4 py-2 font-mono text-sm font-semibold border rounded-lg text-slate-700 bg-white/50 border-slate-200/50 dark:bg-slate-800/50 dark:text-slate-300 dark:border-slate-700/50">
                                {{ Config::get('env.APP_VERSION') }}
                            </span>
                        </div>
                    @endif
                    <div
                        class="flex items-center justify-between p-4 transition-all duration-200 border bg-white/50 dark:bg-slate-800/50 rounded-xl backdrop-blur-sm border-slate-200/50 dark:border-slate-700/50 hover:bg-white dark:hover:bg-slate-800 group">
                        <div class="flex items-center gap-4">
                            <div
                                class="p-1 bg-blue-500 rounded-lg shadow-md  transition-transform duration-200">
                                <svg class="text-white size-8" fill="currentColor" viewBox="0 0 32 32">
                                    <path
                                        d="M13.143 23.585l10.46-5.97-4.752-2.736-10.453 6.019zM24.084 11.374l-4.757-2.736v5.417l4.758 2.737zM24.559 5.078l-4.756 2.736 4.756 2.736 4.755-2.737zM9.911 18.928l2.76-1.589v-11.934l-4.758 2.738v11.934zM7.437 1.846l-4.756 2.737 4.756 2.737 4.753-2.737zM2.204 5.406v18.452l10.464 6.022v-5.471l-5.472-3.096c-0.018-0.013-0.032-0.027-0.051-0.039-0.014-0.013-0.030-0.023-0.044-0.034l-0.001-0.003c-0.015-0.015-0.028-0.031-0.039-0.049l-0.001-0.001c-0.014-0.013-0.025-0.028-0.035-0.045l-0.001-0.001h-0.003c-0.008-0.015-0.016-0.035-0.024-0.055l-0.001-0.004c-0.007-0.015-0.015-0.032-0.022-0.051l-0.001-0.003c-0.004-0.020-0.008-0.045-0.010-0.070l-0-0.002c-0.003-0.015-0.006-0.033-0.008-0.051l-0-0.001v-12.759l-2.757-1.59zM24.085 23.857v-5.422l-10.464 5.974v5.47zM29.789 14.055v-5.417l-4.756 2.737v5.417zM30.725 7.69c0.011 0.038 0.018 0.081 0.018 0.126v0 6.513c-0 0.176-0.095 0.329-0.237 0.411l-0.002 0.001-5.468 3.149v6.241c-0 0.175-0.095 0.328-0.236 0.411l-0.002 0.001-11.416 6.57c-0.024 0.013-0.052 0.025-0.081 0.033l-0.003 0.001-0.030 0.013c-0.036 0.011-0.078 0.017-0.121 0.017s-0.085-0.006-0.125-0.018l0.003 0.001c-0.015-0.004-0.027-0.009-0.039-0.016l0.001 0.001c-0.031-0.011-0.057-0.021-0.082-0.033l0.004 0.002-11.413-6.57c-0.144-0.084-0.239-0.237-0.239-0.412v0-19.548c0-0.044 0.007-0.087 0.019-0.127l-0.001 0.003c0.004-0.015 0.013-0.025 0.018-0.040 0.009-0.029 0.019-0.053 0.030-0.076l-0.001 0.003c0.008-0.016 0.018-0.030 0.029-0.042l-0 0 0.042-0.057 0.047-0.034c0.018-0.015 0.034-0.030 0.052-0.043h0.001l5.708-3.285c0.068-0.040 0.15-0.064 0.237-0.064s0.169 0.024 0.239 0.065l-0.002-0.001 5.71 3.285c0.019 0.013 0.035 0.027 0.051 0.042l-0-0 0.048 0.034c0.016 0.018 0.025 0.038 0.042 0.057 0.012 0.012 0.022 0.026 0.031 0.041l0.001 0.001c0.010 0.020 0.020 0.044 0.029 0.069l0.001 0.004 0.016 0.040c0.011 0.035 0.018 0.076 0.018 0.118 0 0.002 0 0.004-0 0.006v-0 12.208l4.756-2.737v-6.241c0-0.001 0-0.002 0-0.002 0-0.043 0.006-0.085 0.017-0.125l-0.001 0.003c0.004-0.013 0.013-0.025 0.016-0.040 0.010-0.030 0.020-0.054 0.032-0.078l-0.002 0.004c0.009-0.015 0.023-0.025 0.032-0.042 0.015-0.019 0.027-0.038 0.042-0.054 0.014-0.013 0.029-0.025 0.045-0.035l0.001-0.001c0.018-0.013 0.033-0.029 0.052-0.040h0.001l5.708-3.286c0.068-0.040 0.15-0.064 0.237-0.064s0.169 0.024 0.239 0.065l-0.002-0.001 5.708 3.286c0.020 0.013 0.034 0.027 0.053 0.039 0.015 0.013 0.032 0.023 0.046 0.035 0.016 0.018 0.028 0.038 0.043 0.056 0.011 0.012 0.021 0.026 0.030 0.040l0.001 0.001c0.012 0.022 0.022 0.047 0.030 0.073l0.001 0.003c0.008 0.012 0.014 0.025 0.019 0.039l0 0.001z"></path>
                                </svg>
                            </div>
                            <span
                                class="font-semibold text-slate-700 dark:text-slate-200">@lang('update.laravel_version')</span>
                        </div>
                        <span
                            class="px-4 py-2 font-mono text-sm font-semibold border rounded-lg text-slate-700 bg-white/50 border-slate-200/50 dark:bg-slate-800/50 dark:text-slate-300 dark:border-slate-700/50">
                            {{ App::version() }}
                        </span>
                    </div>
                    <div
                        class="flex items-center justify-between p-4 transition-all duration-200 border bg-white/50 dark:bg-slate-800/50 rounded-xl backdrop-blur-sm border-slate-200/50 dark:border-slate-700/50 hover:bg-white dark:hover:bg-slate-800 group">
                        <div class="flex items-center gap-4">
                            <div
                                class="p-1 bg-blue-500 rounded-lg shadow-md  transition-transform duration-200">
                                <svg class="text-white size-8" viewBox="0 0 32 32" fill="currentColor">
                                    <path fill="currentColor"
                                          d="M10.372 13.069h-3.967l-1.715 8.684h2.037l0.429-2.251h1.93c1.822 0.107 3.86-1.394 3.86-3.967 0-1.501-0.858-2.359-2.573-2.466zM8.871 17.894h-1.287l0.536-3.216h1.394c0.75 0 1.287 0.322 1.287 0.965-0.107 1.823-0.965 2.144-1.93 2.251zM17.555 13.069h-1.93l0.429-2.251h-2.037l-1.715 8.684h2.037l0.965-4.824h1.608c0.751 0 0.751 0.322 0.643 0.858l-0.75 3.967h2.144l0.75-4.396c0.214-1.072-0.429-1.93-2.144-2.037zM24.738 13.069h-3.967l-1.715 8.684h2.037l0.429-2.251h1.93c1.823 0.107 3.86-1.394 3.86-3.967 0-1.501-0.858-2.359-2.573-2.466zM23.237 17.894h-1.287l0.536-3.216h1.394c0.751 0 1.287 0.322 1.287 0.965-0.107 1.823-0.965 2.144-1.93 2.251z"></path>
                                </svg>
                            </div>
                            <span
                                class="font-semibold text-slate-700 dark:text-slate-200">@lang('update.php_version')</span>
                        </div>
                        <span
                            class="px-4 py-2 font-mono text-sm font-semibold border rounded-lg text-slate-700 bg-white/50 border-slate-200/50 dark:bg-slate-800/50 dark:text-slate-300 dark:border-slate-700/50">
                            {{ phpversion() }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        @if(\App\Helpers\Configs::get('allow_online_update' , true) && !\App\Helpers\Configs::get('Agency_mode' , 0))
            <livewire:settings.update-checker lazy="on-load"/>
        @endif

        <!-- Offline Update Card -->
        <div
            class="relative overflow-hidden transition-all duration-300 border bg-gradient-to-br from-white to-slate-50 dark:from-slate-800 dark:to-slate-900 rounded-3xl border-slate-200/50 dark:border-slate-700/50">
            <div class="relative p-6 md:p-8 lg:p-10">
                <div
                    class="flex items-center justify-center gap-3 pb-4 mb-6 border-b border-slate-200 dark:border-slate-700">
                    <div class="p-1.5 bg-blue-500 shadow-lg rounded-xl">
                        <svg class="text-white size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path
                                d="M21.9844 10C21.9473 8.68893 21.8226 7.85305 21.4026 7.13974C20.8052 6.12523 19.7294 5.56066 17.5777 4.43152L15.5777 3.38197C13.8221 2.46066 12.9443 2 12 2C11.0557 2 10.1779 2.46066 8.42229 3.38197L6.42229 4.43152C4.27063 5.56066 3.19479 6.12523 2.5974 7.13974C2 8.15425 2 9.41667 2 11.9415V12.0585C2 14.5833 2 15.8458 2.5974 16.8603C3.19479 17.8748 4.27063 18.4393 6.42229 19.5685L8.42229 20.618C10.1779 21.5393 11.0557 22 12 22C12.9443 22 13.8221 21.5393 15.5777 20.618L17.5777 19.5685C19.7294 18.4393 20.8052 17.8748 21.4026 16.8603C21.8226 16.1469 21.9473 15.3111 21.9844 14"
                                stroke-width="1.5" stroke-linecap="round"></path>
                            <path d="M21 7.5L12 12M12 12L3 7.5M12 12V21.5" stroke-width="1.5"
                                  stroke-linecap="round"></path>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-blue-500 dark:text-blue-400">
                        @lang('update.offline_update_title')
                    </h2>
                </div>

                <div class="flex justify-center mb-6">
                    <div class="p-3 shadow-lg bg-white/50 dark:bg-slate-800/50 rounded-2xl">
                        <svg class="text-blue-500 size-20 dark:text-blue-400" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor">
                            <path
                                d="M21.9844 10C21.9473 8.68893 21.8226 7.85305 21.4026 7.13974C20.8052 6.12523 19.7294 5.56066 17.5777 4.43152L15.5777 3.38197C13.8221 2.46066 12.9443 2 12 2C11.0557 2 10.1779 2.46066 8.42229 3.38197L6.42229 4.43152C4.27063 5.56066 3.19479 6.12523 2.5974 7.13974C2 8.15425 2 9.41667 2 11.9415V12.0585C2 14.5833 2 15.8458 2.5974 16.8603C3.19479 17.8748 4.27063 18.4393 6.42229 19.5685L8.42229 20.618C10.1779 21.5393 11.0557 22 12 22C12.9443 22 13.8221 21.5393 15.5777 20.618L17.5777 19.5685C19.7294 18.4393 20.8052 17.8748 21.4026 16.8603C21.8226 16.1469 21.9473 15.3111 21.9844 14"
                                stroke-width="1.5" stroke-linecap="round"></path>
                            <path d="M21 7.5L12 12M12 12L3 7.5M12 12V21.5" stroke-width="1.5"
                                  stroke-linecap="round"></path>
                        </svg>
                    </div>
                </div>

                <div
                    class="p-5 mb-8 border bg-white/50 dark:bg-slate-800/50 rounded-2xl border-slate-200/50 dark:border-slate-700/50 backdrop-blur-sm">
                    <div class="flex items-start gap-3">
                        <svg class="size-6 text-blue-500 dark:text-blue-400 flex-shrink-0 mt-0.5" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        <div class="space-y-2 text-sm font-medium text-right text-slate-700 dark:text-slate-300">
                            <p>@lang('update.update_warning')</p>
                            <p class="font-semibold">@lang('update.only_source_zip')</p>
                            <p>@lang('update.dont_close_page')</p>
                        </div>
                    </div>
                </div>

                <form id="offline-update-form" method="POST" enctype="multipart/form-data" class="space-y-6"
                      x-data="{ fileName: '' }"
                      @submit="isOfflineUpdateLoading = true">
                    @csrf
                    <div class="flex justify-center">
                        <div class="relative w-full max-w-md">
                            <input x-ref="fileInput"
                                   id="zip-file-input"
                                   type="file"
                                   name="update"
                                   class="hidden"
                                   accept=".zip"
                                   @change="fileName = $event.target.files[0]?.name || ''"/>
                            <label for="zip-file-input"
                                   class="flex flex-col items-center justify-center w-full h-32 transition-all duration-200 border-2 border-dashed cursor-pointer border-slate-300 dark:border-slate-600 rounded-2xl bg-slate-50 dark:bg-slate-800/50 hover:bg-slate-100 dark:hover:bg-slate-800 hover:border-blue-500 dark:hover:border-blue-500 group"
                                   @dragover.prevent
                                   @drop.prevent="const files = $event.dataTransfer.files; if(files.length > 0) { const dt = new DataTransfer(); dt.items.add(files[0]); $refs.fileInput.files = dt.files; fileName = files[0].name; }">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6" x-show="!fileName">
                                    <svg
                                        class="mb-3 transition-colors size-10 text-slate-400 group-hover:text-blue-500 dark:group-hover:text-blue-400"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                    </svg>
                                    <p class="mb-2 text-sm text-slate-500 dark:text-slate-400"><span
                                            class="font-semibold">@lang('update.click_or_drag')</span> @lang('update.or_drag_file')
                                    </p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">@lang('update.only_zip_file')</p>
                                </div>
                                <div x-show="fileName" class="flex flex-col items-center justify-center gap-2 p-4">
                                    <svg class="text-green-500 size-12 dark:text-green-400" fill="none"
                                         stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <p class="text-sm font-semibold text-slate-700 dark:text-slate-200"
                                       x-text="fileName"></p>
                                    <button type="button"
                                            @click.stop.prevent="fileName = ''; $refs.fileInput.value = ''"
                                            class="text-xs text-rose-500 hover:text-rose-600 dark:text-rose-400 dark:hover:text-rose-300">
                                        @lang('update.remove_file')
                                    </button>
                                </div>
                            </label>
                        </div>
                    </div>
                    <button type="button"
                            @click="updateType = 'offline'; showBackupModal = true"
                            :disabled="isOfflineUpdateLoading"
                            class="group relative w-full inline-flex h-14 items-center justify-center overflow-hidden rounded-2xl bg-blue-500 px-8 font-semibold text-white shadow-lg hover:bg-blue-600 transition-all duration-300 transform hover:scale-[1.02]">
                        <span class="flex items-center gap-2">
                            @lang('settings.upload_and_install')
                            <svg class="transition-transform size-6 group-hover:translate-x-1" viewBox="0 0 24 24"
                                 fill="none">
                                <path
                                    d="M15 22.75H9C3.57 22.75 1.25 20.43 1.25 15V9C1.25 3.57 3.57 1.25 9 1.25H15C20.43 1.25 22.75 3.57 22.75 9V15C22.75 20.43 20.43 22.75 15 22.75ZM9 2.75C4.39 2.75 2.75 4.39 2.75 9V15C2.75 19.61 4.39 21.25 9 21.25H15C19.61 21.25 21.25 19.61 21.25 15V9C21.25 4.39 19.61 2.75 15 2.75H9Z"
                                    fill="currentColor"></path>
                                <path
                                    d="M10.5795 15.5801C10.3795 15.5801 10.1895 15.5001 10.0495 15.3601L7.21945 12.5301C6.92945 12.2401 6.92945 11.7601 7.21945 11.4701C7.50945 11.1801 7.98945 11.1801 8.27945 11.4701L10.5795 13.7701L15.7195 8.6301C16.0095 8.3401 16.4895 8.3401 16.7795 8.6301C17.0695 8.9201 17.0695 9.4001 16.7795 9.6901L11.1095 15.3601C10.9695 15.5001 10.7795 15.5801 10.5795 15.5801Z"
                                    fill="currentColor"></path>
                            </svg>
                        </span>
                    </button>
                    <div x-show="isOfflineUpdateLoading"
                         class="flex items-center justify-center gap-2 text-sm text-slate-600 dark:text-slate-400">
                        <svg class="size-5 animate-spin" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke-width="3"></circle>
                            <path class="opacity-75" stroke-width="3" stroke-linecap="round"
                                  d="M22 12a10 10 0 0 1-10 10"></path>
                        </svg>
                        <span>در حال آپلود...</span>
                    </div>
                </form>
            </div>
        </div>

        <!-- Backup Warning Modal -->
        <div x-show="showBackupModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm"
             @click.self="if (!(isOnlineUpdateLoading && updateType === 'online')) { showBackupModal = false }"
             style="display: none;">
            <div x-show="showBackupModal"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="relative w-full max-w-md overflow-hidden bg-white border shadow-2xl dark:bg-slate-800 rounded-3xl border-slate-200 dark:border-slate-700">
                <!-- Modal Header -->
                <div
                    class="relative p-6 border-b bg-white/50 dark:bg-slate-800/50 border-slate-200/50 dark:border-slate-700/50">
                    <div class="flex items-center gap-4">
                        <div class="p-1.5 bg-blue-500 shadow-lg rounded-xl">
                            <svg class="text-white size-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-slate-800 dark:text-slate-200">@lang('update.backup_modal_title')</h3>
                            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">@lang('update.backup_modal_subtitle')</p>
                        </div>
                    </div>
                    <button
                        @click="if (!(isOnlineUpdateLoading && updateType === 'online')) { showBackupModal = false }"
                        class="absolute p-2 transition-colors top-4 left-4 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300">
                        <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="p-6 space-y-4">
                    <div
                        class="flex items-start gap-3 p-4 border border-slate-200/50 bg-white/50 dark:bg-slate-800/50 rounded-xl dark:border-slate-700/50">
                        <svg class="size-6 text-blue-500 dark:text-blue-400 flex-shrink-0 mt-0.5" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        <div class="text-sm text-right text-slate-700 dark:text-slate-300">
                            <p class="mb-1 font-semibold">@lang('update.backup_modal_warning_title')</p>
                            <p>@lang('update.backup_modal_warning_text')</p>
                        </div>
                    </div>

                    <div class="p-4 bg-slate-50 dark:bg-slate-900/50 rounded-xl">
                        <p class="mb-3 font-semibold text-right text-slate-700 dark:text-slate-300">
                            @lang('update.backup_question')
                        </p>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="flex gap-3 p-6 pt-0">
                    <button @click="showBackupModal = false; proceedUpdate = false"
                            class="flex-1 px-4 py-3 font-semibold transition-colors rounded-xl bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-600">
                        @lang('update.no_backup')
                    </button>
                    <button @click="proceedUpdate = true;
                            if(updateType === 'online') {
                                isOnlineUpdateLoading = true;
                                $nextTick(() => {
                                    window.location.href = '{{ route('update_modules') }}';
                                });
                            } else if(updateType === 'offline') {
                                showBackupModal = false;
                                isOfflineUpdateLoading = true;
                                document.getElementById('offline-update-form').submit();
                            }"
                            :disabled="isOnlineUpdateLoading && updateType === 'online'"
                            class="flex-1 px-4 py-3 rounded-xl bg-blue-500 text-white font-semibold hover:bg-blue-600 transition-all transform hover:scale-[1.02]"
                            :class="{
                                'cursor-not-allowed opacity-80': isOnlineUpdateLoading && updateType === 'online'
                            }">
                        <span class="flex items-center justify-center gap-2"
                              x-show="!isOnlineUpdateLoading || updateType !== 'online'">
                            @lang('update.yes_backup')
                        </span>
                        <span class="flex items-center justify-center gap-2"
                              x-show="isOnlineUpdateLoading && updateType === 'online'">
                            <svg class="size-5 animate-spin" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke-width="3"></circle>
                                <path class="opacity-75" stroke-width="3" stroke-linecap="round"
                                      d="M22 12a10 10 0 0 1-10 10"></path>
                            </svg>
                            @lang('update.yes_backup')
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
