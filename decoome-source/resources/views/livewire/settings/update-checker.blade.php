<div
    class="relative overflow-hidden transition-all duration-300 border bg-gradient-to-br from-white to-slate-50 dark:from-slate-800 dark:to-slate-900 rounded-3xl border-slate-200/50 dark:border-slate-700/50">
    <div class="relative p-6 text-center md:p-8 lg:p-10">
        @if($show_beta_updates)
        <div class="flex items-center justify-between gap-4 p-4 mb-6 border rounded-2xl bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700">
            <div class="text-right">
                <p class="font-semibold text-slate-800 dark:text-slate-100">@lang('settings.beta_updates')</p>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">@lang('settings.beta_updates_short_note')</p>
            </div>

            <button type="button"
                    wire:click="toggleBetaUpdates"
                    wire:loading.attr="disabled"
                    role="switch"
                    aria-label="@lang('settings.beta_updates')"
                    aria-checked="{{ $install_beta_updates ? 'true' : 'false' }}"
                    class="relative inline-flex h-7 w-12 shrink-0 items-center rounded-full transition-colors disabled:cursor-wait disabled:opacity-60 {{ $install_beta_updates ? 'bg-blue-500' : 'bg-slate-300 dark:bg-slate-600' }}">
                <span class="inline-block size-5 rounded-full bg-white shadow-sm transition-transform {{ $install_beta_updates ? '-translate-x-6' : '-translate-x-1' }}"></span>
            </button>
        </div>
        @endif

        @if($new_version == 0 && empty($module_updates))
            <div class="flex justify-center mb-6">
                <div class="p-3 shadow-lg bg-white/50 dark:bg-slate-800/50 rounded-2xl">
                    <svg class="text-blue-500 size-20 dark:text-blue-400" fill="CurrentColor"
                         viewBox="0 0 24 24">
                        <path
                            d="M11.953 2C6.465 2 2 6.486 2 12s4.486 10 10 10 10-4.486 10-10S17.493 2 11.953 2zM12 20c-4.411 0-8-3.589-8-8s3.567-8 7.953-8C16.391 4 20 7.589 20 12s-3.589 8-8 8z"></path>
                        <path d="M11 7h2v7h-2zm0 8h2v2h-2z"></path>
                    </svg>
                </div>
            </div>

            <div
                class="p-5 mb-6 border bg-white/50 dark:bg-slate-800/50 rounded-2xl border-slate-200/50 dark:border-slate-700/50 backdrop-blur-sm">
                <div class="flex items-start gap-3">
                    <svg class="size-6 text-blue-500 dark:text-blue-400 flex-shrink-0 mt-0.5" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <div class="text-sm font-medium text-right text-slate-700 dark:text-slate-300">
                        @if(!$remote_url_access_enabled)
                            <p>@lang('settings.update_required_function_disabled', ['function' => $remote_url_access_function])</p>
                        @else
                            <p class="mb-2">@lang('update.github_connection_error')</p>
                            <p>@lang('update.github_connection_error_description')</p>
                        @endif
                    </div>
                </div>
            </div>

        @elseif($update_available || app()->isLocal())
            <div class="flex items-center justify-center gap-3 mb-6">
                <div class="p-1.5 bg-blue-500 shadow-lg rounded-xl">
                    <svg class="text-white size-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-blue-500">
                    @lang('settings.online_update')
                </h2>
            </div>

            <div class="flex justify-center mb-6">
                <div class="p-3 shadow-lg bg-white/50 dark:bg-slate-800/50 rounded-2xl animate-pulse">
                    <svg class="text-blue-500 size-20 dark:text-blue-400" version="1.1"
                         viewBox="0 0 512 512" fill="currentColor">
                        <polygon
                            points="154.219,205.188 166.219,335.031 110.922,405.563 96.406,296.563"></polygon>
                        <polygon
                            points="357.781,205.188 345.766,335.031 401.063,405.563 415.594,296.563"></polygon>
                        <path
                            d="M323.813,62.219C305.125,23.328,275.656,0,256,0s-49.125,23.344-67.813,62.219H323.813z"></path>
                        <path
                            d="M331.328,80.469H180.672c-6.641,19.156-10.594,41.094-10.047,65.188 c1.609,69.063,18.047,190.984,18.047,190.984l122.641-0.016l12,0.016c0,0,16.453-121.938,18.031-190.984 C341.922,121.563,337.969,99.609,331.328,80.469z M256,231.031c-23.578,0-42.688-19.094-42.688-42.672s19.125-42.672,42.688-42.672 s42.672,19.094,42.656,42.672C298.672,211.938,279.563,231.031,256,231.031z"></path>
                    </svg>
                </div>
            </div>

            <div
                class="p-5 mb-6 border bg-white/50 dark:bg-slate-800/50 rounded-2xl border-slate-200/50 dark:border-slate-700/50">
                <p class="mb-2 text-lg font-semibold text-slate-700 dark:text-slate-300">
                    @if($new_version != $current_version)
                        @lang('update.update_ready', ['version' => $new_version])
                    @else
                        @lang('settings.updates_available')
                    @endif

                </p>
                <div
                    class="flex items-center justify-center gap-2 mt-3 text-sm text-slate-600 dark:text-slate-400 text-center">
                    <svg class="size-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <span>@lang('update.backup_recommendation')</span>
                </div>
            </div>

            @if(!empty($module_updates))
                <div class="mb-6 overflow-hidden text-right border rounded-2xl border-slate-200 dark:border-slate-700">
                    <div class="px-4 py-3 bg-slate-50 dark:bg-slate-800">
                        <h3 class="font-semibold text-slate-800 dark:text-slate-100">@lang('settings.module_updates_details')</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <caption class="sr-only">@lang('settings.module_updates_details')</caption>
                            <thead class="border-y bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-700">
                            <tr class="text-slate-600 dark:text-slate-300">
                                <th scope="col" class="px-4 py-3 font-medium whitespace-nowrap">@lang('settings.module_name')</th>
                                <th scope="col" class="px-4 py-3 font-medium whitespace-nowrap">@lang('settings.current_version')</th>
                                <th scope="col" class="px-4 py-3 font-medium whitespace-nowrap">@lang('settings.update_version')</th>
                            </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 dark:divide-slate-700 bg-white dark:bg-slate-900">
                            @foreach($module_updates as $moduleUpdate)
                                <tr wire:key="module-update-{{ $moduleUpdate['name'] }}" class="text-slate-700 dark:text-slate-200">
                                    <td class="px-4 py-3 font-medium whitespace-nowrap">{{ $moduleUpdate['name'] }}</td>
                                    <td class="px-4 py-3 font-mono whitespace-nowrap" dir="ltr">{{ $moduleUpdate['current_version'] }}</td>
                                    <td class="px-4 py-3 font-mono font-semibold text-blue-600 dark:text-blue-400 whitespace-nowrap" dir="ltr">{{ $moduleUpdate['new_version'] }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <button type="button"
                    @click="updateType = 'online'; showBackupModal = true"
                    aria-label="@lang('settings.online_update')"
                    class="group relative w-full inline-flex h-14 items-center justify-center overflow-hidden rounded-2xl bg-blue-500 px-8 font-semibold text-white shadow-lg hover:bg-blue-600 transition-all duration-300 transform hover:scale-[1.02]">
                <span class="flex items-center gap-2">
                    @lang('settings.online_update')
                    <svg class="transition-transform size-6 group-hover:translate-x-1" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                    </svg>
                </span>
            </button>

            <div x-show="showDownloadButton === true" x-transition
                 class="p-4 mt-6 border rounded-2xl bg-white/50 dark:bg-slate-800/50 border-slate-200/50 dark:border-slate-700/50">
                <div class="flex items-start gap-3">
                    <svg class="size-5 text-blue-500 dark:text-blue-400 flex-shrink-0 mt-0.5" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <p class="text-sm font-medium text-slate-700 dark:text-slate-300">
                        @lang('update.slow_github_connection')
                    </p>
                </div>
            </div>

        @else
            <div class="flex flex-col items-center justify-center py-8">
                <div class="p-3 mb-4 shadow-lg bg-white/50 dark:bg-slate-800/50 rounded-2xl">
                    <svg class="text-blue-500 size-20 dark:text-blue-400" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-blue-500 dark:text-blue-400">
                    @lang('settings.latest_version_is_installed')
                </h2>
            </div>
        @endif

        @if($has_update_connection_error && !empty($update_sources))
            <div class="mt-6 overflow-hidden text-right border rounded-2xl border-slate-200 dark:border-slate-700">
                <div class="px-4 py-3 bg-slate-50 dark:bg-slate-800">
                    <h3 class="font-semibold text-slate-800 dark:text-slate-100">@lang('settings.update_connection_status')</h3>
                </div>
                <ul class="divide-y divide-slate-200 dark:divide-slate-700 bg-white dark:bg-slate-900">
                    @foreach($update_sources as $source)
                        <li wire:key="update-source-{{ md5($source['url']) }}" class="p-4">
                            <div class="flex items-start justify-between gap-3">
                                <a href="{{ $source['url'] }}" target="_blank" rel="noopener noreferrer"
                                   class="font-mono text-sm break-all text-blue-600 dark:text-blue-400 hover:underline" dir="ltr">
                                    {{ $source['url'] }}
                                </a>
                                <span class="shrink-0 text-sm font-medium {{ $source['connected'] ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                    {{ $source['connected'] ? __('settings.connection_successful') : __('settings.connection_failed') }}
                                </span>
                            </div>
                            @if(!$source['connected'] && $source['message'])
                                <p class="mt-2 text-xs text-slate-500 dark:text-slate-400" dir="ltr">{{ $source['message'] }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</div>
