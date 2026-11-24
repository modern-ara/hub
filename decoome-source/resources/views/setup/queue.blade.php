@extends('layout')
@section('dashboard_content')
    <script>
        document.querySelector('#side_tools').classList.add('bg-slate-200', 'dark:bg-gray-800');
        document.querySelector('#side_tools').classList.remove('hover:bg-slate-200', 'dark:hover:bg-gray-800');
        document.querySelector('#side_tools svg').classList.remove('text-s');
    </script>

    <div id="cron-warning-modal" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-950/60" role="dialog" aria-modal="true" aria-labelledby="cron-warning-title" aria-describedby="cron-warning-description">
        <div class="w-full max-w-lg p-6 bg-white shadow-2xl dark:bg-slate-900 rounded-2xl">
            <div class="flex items-start gap-4">
                <div class="flex items-center justify-center flex-shrink-0 w-11 h-11 bg-amber-100 rounded-full dark:bg-amber-900/30">
                    <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <h2 id="cron-warning-title" class="text-lg font-semibold text-slate-900 dark:text-white">@lang('cron.multiple_cron_warning_title')</h2>
                    <p id="cron-warning-description" class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">@lang('cron.multiple_cron_warning')</p>
                </div>
            </div>
            <button id="confirm-cron-warning" type="button" class="w-full px-4 py-3 mt-6 text-sm font-semibold text-white transition-colors bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900" aria-label="@lang('cron.confirm_warning')">
                @lang('cron.confirm_warning')
            </button>
        </div>
    </div>

    <div id="queue-page-content" class="container mx-auto overflow-hidden bg-white shadow-lg dark:bg-slate-900 rounded-2xl" aria-hidden="true" inert>
        <!-- Header Section -->
        <div class="px-6 py-8 text-white bg-gradient-to-r from-blue-600 to-blue-700 dark:from-blue-800 dark:to-blue-900">
            <div class="flex items-center gap-3 mb-4">
                <div class="p-3 bg-white/20 rounded-xl">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold">@lang('cron.cron_setup_guide')</h1>
                    <p class="mt-1 text-sm text-blue-100">@lang('cron.last_execution_time')</p>
                </div>
            </div>

            <!-- Last Execution Time Card -->
            @php
                $cronjobTime = \App\Helpers\Configs::get('cronjob_executed_at', 0, 'true');
                $isActive = false;
                $timeText = __('cron.never_executed');

                if ($cronjobTime && $cronjobTime != 0) {
                    try {
                        $date = \Carbon\Carbon::parse($cronjobTime);
                        $secondsAgo = $date->diffInSeconds(now());

                        if ($secondsAgo < 60) {
                            $isActive = true;
                            if (app()->getLocale() === 'fa' && class_exists('\Hekmatinasser\Verta\Verta')) {
                                $timeText = \Hekmatinasser\Verta\Verta::instance($date)->formatDifference();
                            } else {
                                $timeText = $date->diffForHumans();
                            }
                        } else {
                            $isActive = false;
                            $timeText = __('cron.not_configured');
                        }
                    } catch (\Exception $e) {
                        $isActive = false;
                        $timeText = __('cron.never_executed');
                    }
                } else {
                    $isActive = false;
                    $timeText = __('cron.never_executed');
                }
            @endphp
            <div class="p-4 border rounded-xl {{ $isActive ? 'bg-green-500/20 border-green-400' : 'bg-rose-500/20 border-red-400' }} backdrop-blur-sm">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="p-2 rounded-lg {{ $isActive ? 'bg-green-500/30' : 'bg-rose-500/30' }}">
                            @if($isActive)
                                <svg class="w-5 h-5 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            @else
                                <svg class="w-5 h-5 text-rose-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            @endif
                        </div>
                        <div>
                            <p class="mb-1 text-xs {{ $isActive ? 'text-green-100' : 'text-rose-100' }}">@lang('cron.last_execution_time')</p>
                            <h2 class="text-xl font-bold {{ $isActive ? 'text-green-100' : 'text-rose-100' }}">
                                {{ $timeText }}
                            </h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-6 space-y-6">
            <!-- What is Queue Section -->
            <div class="p-6 border bg-gradient-to-br from-slate-50 to-slate-100 dark:from-slate-800 dark:to-slate-900 rounded-xl border-slate-200 dark:border-slate-700">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0 p-3 bg-blue-100 rounded-lg dark:bg-blue-900/30">
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h2 class="mb-2 text-lg font-semibold text-slate-900 dark:text-white">@lang('cron.what_is_queue')</h2>
                        <p class="text-sm leading-relaxed text-slate-600 dark:text-slate-300">@lang('cron.queue_description')</p>
                    </div>
                </div>
            </div>

            <!-- Features Section -->
            <div class="p-6 bg-white border shadow-sm dark:bg-slate-800 rounded-xl border-slate-200 dark:border-slate-700">
                <div class="flex items-center gap-3 mb-4">
                    <div class="p-2 bg-green-100 rounded-lg dark:bg-green-900/30">
                        <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">@lang('cron.cron_dependent_features')</h2>
                </div>
                <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                    <div class="flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300">
                        <svg class="flex-shrink-0 w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        @lang('cron.feature_sms')
                    </div>
                    <div class="flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300">
                        <svg class="flex-shrink-0 w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        @lang('cron.feature_watermark')
                    </div>
                    <div class="flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300">
                        <svg class="flex-shrink-0 w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        @lang('cron.feature_sitemap')
                    </div>
                    <div class="flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300">
                        <svg class="flex-shrink-0 w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        @lang('cron.feature_expired_ads')
                    </div>
                    <div class="flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300">
                        <svg class="flex-shrink-0 w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        @lang('cron.feature_permanent_ads')
                    </div>
                    <div class="flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300">
                        <svg class="flex-shrink-0 w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        @lang('cron.feature_cleanup')
                    </div>
                    <div class="flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300">
                        <svg class="flex-shrink-0 w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        @lang('cron.feature_location')
                    </div>
                    <div class="flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300">
                        <svg class="flex-shrink-0 w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        @lang('cron.feature_etc')
                    </div>
                </div>
                <div class="p-3 mt-4 border rounded-lg bg-rose-50 dark:bg-rose-900/20 border-rose-200 dark:border-rose-800">
                    <p class="flex items-center gap-2 text-sm text-rose-700 dark:text-rose-300">
                        <svg class="flex-shrink-0 w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        @lang('cron.cron_required_note')
                    </p>
                </div>
            </div>

            <!-- Setup Steps -->
            <div class="p-6 bg-white border shadow-sm dark:bg-slate-800 rounded-xl border-slate-200 dark:border-slate-700">
                <div class="flex items-center gap-3 mb-6">
                    <div class="p-2 bg-purple-100 rounded-lg dark:bg-purple-900/30">
                        <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                    </div>
                    <h2 class="text-lg font-semibold text-slate-900 dark:text-white">@lang('cron.setup_steps_title')</h2>
                </div>
                <div class="space-y-3">
                    @php
                        $steps = [
                            __('cron.step_1'),
                            __('cron.step_2'),
                            __('cron.step_3'),
                            __('cron.step_4'),
                            __('cron.step_5'),
                        ];
                    @endphp
                    @foreach($steps as $index => $step)
                    <div class="flex items-start gap-4 p-4 transition-colors border rounded-lg bg-slate-50 dark:bg-slate-900/50 border-slate-200 dark:border-slate-700 hover:border-purple-300 dark:hover:border-purple-700">
                        <div class="flex items-center justify-center flex-shrink-0 w-8 h-8 text-sm font-semibold text-purple-600 bg-purple-100 rounded-full dark:bg-purple-900/30 dark:text-purple-400">
                            {{ $index + 1 }}
                        </div>
                        <p class="flex-1 pt-1 text-sm text-slate-700 dark:text-slate-300">{!! $step !!}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Project Path -->
            <div class="p-4 border border-blue-200 bg-blue-50 dark:bg-blue-900/20 dark:border-blue-800 rounded-xl">
                <div class="flex items-center gap-3">
                    <svg class="flex-shrink-0 w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                    </svg>
                    <div class="flex-1">
                        <p class="mb-1 text-sm font-medium text-blue-900 dark:text-blue-100">@lang('cron.project_path')</p>
                        <code class="text-xs bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-3 py-1.5 rounded-lg font-mono block mt-1">{{ $basePath }}</code>
                    </div>
                </div>
            </div>

            <!-- Important Note -->
            <div class="p-4 border border-amber-200 bg-amber-50 dark:bg-amber-900/20 dark:border-amber-800 rounded-xl" role="note">
                <div class="flex items-start gap-3">
                    <svg class="flex-shrink-0 w-5 h-5 mt-0.5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-sm font-medium leading-relaxed text-amber-800 dark:text-amber-200">@lang('cron.multiple_cron_warning')</p>
                </div>
            </div>

            <div class="p-6 border-2 border-yellow-400 shadow-sm bg-gradient-to-r from-yellow-50 to-amber-50 dark:from-yellow-900/20 dark:to-amber-900/20 dark:border-yellow-600 rounded-xl">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0 p-3 bg-yellow-100 rounded-lg dark:bg-yellow-900/50">
                        <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="mb-3 text-lg font-semibold text-yellow-900 dark:text-yellow-100">@lang('cron.important_note_title')</p>
                        <ul class="space-y-2 text-sm text-yellow-800 dark:text-yellow-200">
                            <li class="flex items-start gap-2">
                                <span class="mt-1 text-yellow-600 dark:text-yellow-400">•</span>
                                <span>{!! __('cron.note_1') !!}</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-1 text-yellow-600 dark:text-yellow-400">•</span>
                                <span>{!! __('cron.note_2') !!}</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-1 text-yellow-600 dark:text-yellow-400">•</span>
                                <span>{!! __('cron.note_3') !!}</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-1 text-yellow-600 dark:text-yellow-400">•</span>
                                <span>{!! __('cron.note_4') !!}</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-1 text-yellow-600 dark:text-yellow-400">•</span>
                                <span>@lang('cron.note_5')</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Suggested Command -->
            <div class="p-6 border border-green-200 bg-gradient-to-r from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 dark:border-green-800 rounded-xl">
                <div class="flex items-center gap-3 mb-4">
                    <div class="p-2 bg-green-100 rounded-lg dark:bg-green-900/50">
                        <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-green-900 dark:text-green-100">@lang('cron.suggested_command')</h3>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start">
                    <code style="direction: ltr" class="flex-1 block px-4 py-3 font-mono text-sm text-left text-green-400 break-all border rounded-lg bg-slate-900 border-slate-700">
                        {{ $path1 }}
                    </code>
                    <button type="button" onclick="copyToClipboard(@js($path1))" class="flex items-center justify-center gap-2 px-4 py-3 text-sm font-medium text-white transition-colors bg-blue-500 rounded-lg shadow-sm hover:bg-blue-600 whitespace-nowrap hover:shadow-md w-full sm:w-auto">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                        @lang('cron.copy')
                    </button>
                </div>
            </div>

            <!-- Commands Sections -->
            @php
                $sections = [
                    ['title' => __('cron.general'), 'commands' => array_filter($cronJobs ?? [], function($cmd) {
                        return (strpos($cmd, '/usr/bin/php') !== false && strpos($cmd, 'php8.2') === false) ||
                               strpos($cmd, '$(which php)') !== false;
                    }), 'color' => 'slate'],
                    ['title' => __('cron.cpanel'), 'commands' => array_filter($cronJobs ?? [], function($cmd) {
                        return strpos($cmd, '/usr/local/bin/php') !== false ||
                               strpos($cmd, '/usr/local/bin/ea-php') !== false ||
                               strpos($cmd, '/usr/local/php82') !== false ||
                               strpos($cmd, '/opt/cpanel/ea-php82') !== false;
                    }), 'color' => 'blue'],
                    ['title' => __('cron.directadmin'), 'commands' => array_filter($cronJobs ?? [], function($cmd) {
                        return strpos($cmd, '/usr/local/php-8.2') !== false;
                    }), 'color' => 'indigo'],
                    ['title' => __('cron.litespeed'), 'commands' => array_filter($cronJobs ?? [], function($cmd) {
                        return strpos($cmd, '/opt/alt/php82') !== false && strpos($cmd, '/opt/plesk') === false;
                    }), 'color' => 'purple'],
                    ['title' => __('cron.vps'), 'commands' => array_filter($cronJobs ?? [], function($cmd) {
                        // VPS commands: /usr/local/bin/php8.2 (not CloudPanel which uses /usr/bin/php8.2)
                        return strpos($cmd, '/usr/local/bin/php8.2') !== false;
                    }), 'color' => 'cyan'],
                    ['title' => __('cron.free_panels'), 'commands' => array_filter($cronJobs ?? [], function($cmd) {
                        // aaPanel: /www/server/php/82/bin/php
                        // CloudPanel: /usr/bin/php8.2 (distinguished from VPS which uses /usr/local/bin/php8.2)
                        return strpos($cmd, '/www/server/php') !== false ||
                               (strpos($cmd, '/usr/bin/php8.2') !== false && strpos($cmd, '/usr/local') === false);
                    }), 'color' => 'emerald'],
                    ['title' => __('cron.other'), 'commands' => array_filter($cronJobs ?? [], function($cmd) {
                        return strpos($cmd, '/opt/plesk/php') !== false;
                    }), 'color' => 'pink'],
                ];
            @endphp

            @foreach($sections as $index => $section)
                @if(count($section['commands']) > 0)
                @php
                    $colorClasses = [
                        'slate' => ['bg' => 'bg-slate-100 dark:bg-slate-900/30', 'text' => 'text-slate-600 dark:text-slate-400', 'button' => 'bg-blue-500 hover:bg-blue-600', 'border' => 'group-hover:border-slate-500'],
                        'blue' => ['bg' => 'bg-blue-100 dark:bg-blue-900/30', 'text' => 'text-blue-600 dark:text-blue-400', 'button' => 'bg-blue-500 hover:bg-blue-600', 'border' => 'group-hover:border-blue-500'],
                        'indigo' => ['bg' => 'bg-indigo-100 dark:bg-indigo-900/30', 'text' => 'text-indigo-600 dark:text-indigo-400', 'button' => 'bg-blue-500 hover:bg-blue-600', 'border' => 'group-hover:border-indigo-500'],
                        'purple' => ['bg' => 'bg-purple-100 dark:bg-purple-900/30', 'text' => 'text-purple-600 dark:text-purple-400', 'button' => 'bg-blue-500 hover:bg-blue-600', 'border' => 'group-hover:border-purple-500'],
                        'cyan' => ['bg' => 'bg-cyan-100 dark:bg-cyan-900/30', 'text' => 'text-cyan-600 dark:text-cyan-400', 'button' => 'bg-blue-500 hover:bg-blue-600', 'border' => 'group-hover:border-cyan-500'],
                        'emerald' => ['bg' => 'bg-emerald-100 dark:bg-emerald-900/30', 'text' => 'text-emerald-600 dark:text-emerald-400', 'button' => 'bg-blue-500 hover:bg-blue-600', 'border' => 'group-hover:border-emerald-500'],
                        'pink' => ['bg' => 'bg-pink-100 dark:bg-pink-900/30', 'text' => 'text-pink-600 dark:text-pink-400', 'button' => 'bg-blue-500 hover:bg-blue-600', 'border' => 'group-hover:border-pink-500'],
                    ];
                    $colors = $colorClasses[$section['color']] ?? $colorClasses['slate'];
                @endphp
                <div class="p-6 bg-white border shadow-sm dark:bg-slate-800 rounded-xl border-slate-200 dark:border-slate-700">
                    <div class="mb-4">
                        <h3 class="text-base font-semibold text-slate-900 dark:text-white">
                            @if($section['color'] === 'cyan')
                                <span class="px-2 py-1 text-xs bg-blue-100 rounded dark:bg-blue-900 me-2">VPS</span>
                            @endif
                            {{ $section['title'] }}
                        </h3>
                    </div>
                    <div class="space-y-2">
                        @foreach($section['commands'] as $cmd)
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start group">
                            <code style="direction: ltr" class="bg-slate-900 text-green-400 text-left py-2.5 px-4 rounded-lg block text-sm break-all flex-1 font-mono border border-slate-700 {{ $colors['border'] }} transition-colors">
                                {{ $cmd }}
                            </code>
                            <button type="button" onclick="copyToClipboard(@js($cmd))" class="{{ $colors['button'] }} text-white px-4 py-2.5 rounded-lg text-sm font-medium whitespace-nowrap transition-all shadow-sm hover:shadow-md flex items-center justify-center gap-2 w-full sm:w-auto">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                </svg>
                                @lang('cron.copy')
                            </button>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            @endforeach

            <!-- Other Alternatives -->
            @php
                $shownCommands = array_merge(
                    $sections[0]['commands'] ?? [],
                    $sections[1]['commands'] ?? [],
                    $sections[2]['commands'] ?? [],
                    $sections[3]['commands'] ?? [],
                    $sections[4]['commands'] ?? [],
                    $sections[5]['commands'] ?? [],
                    $sections[6]['commands'] ?? []
                );
                $remainingCommands = array_diff($cronJobs ?? [], $shownCommands);
            @endphp

            @if(count($remainingCommands) > 0)
            <div class="p-6 bg-white border shadow-sm dark:bg-slate-800 rounded-xl border-slate-200 dark:border-slate-700">
                <h3 class="mb-4 text-base font-semibold text-slate-900 dark:text-white">@lang('cron.other_alternatives')</h3>
                <div class="space-y-2">
                    @foreach($remainingCommands as $cronJob)
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start group">
                        <code style="direction: ltr" class="bg-slate-900 text-green-400 text-left py-2.5 px-4 rounded-lg block text-sm break-all flex-1 font-mono border border-slate-700 group-hover:border-slate-500 transition-colors">
                            {{ $cronJob }}
                        </code>
                        <button type="button" onclick="copyToClipboard(@js($cronJob))" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2.5 rounded-lg text-sm font-medium whitespace-nowrap transition-all shadow-sm hover:shadow-md flex items-center justify-center gap-2 w-full sm:w-auto">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                            </svg>
                            @lang('cron.copy')
                        </button>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Support Note -->
            <div class="p-6 border bg-gradient-to-r from-amber-50 to-yellow-50 dark:from-amber-900/20 dark:to-yellow-900/20 border-amber-200 dark:border-amber-800 rounded-xl">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
                    <div class="flex-shrink-0 p-3 rounded-lg bg-amber-100 dark:bg-amber-900/50 w-fit">
                        <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="mb-2 text-sm font-semibold text-amber-900 dark:text-amber-100">
                            <strong>@lang('cron.support_note_title')</strong>
                        </p>
                        <p class="mb-4 text-sm text-amber-800 dark:text-amber-200">@lang('cron.support_note')</p>
                        <div class="flex flex-col gap-3">
                            <code style="direction: ltr" class="bg-slate-900 text-green-400 text-left py-3 px-4 rounded-lg block text-sm font-mono border border-slate-700 break-words w-full">
                                cd {{ $basePath }} && @lang('cron.php_path_placeholder') artisan schedule:run >> /dev/null 2>&1
                            </code>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('cron-warning-modal');
            const content = document.getElementById('queue-page-content');
            const confirmButton = document.getElementById('confirm-cron-warning');

            document.body.classList.add('overflow-hidden');
            confirmButton.focus();

            confirmButton.addEventListener('click', function () {
                modal.remove();
                content.removeAttribute('aria-hidden');
                content.removeAttribute('inert');
                document.body.classList.remove('overflow-hidden');
            });
        });

        function copyToClipboard(text, event) {
            if (event) {
                event.preventDefault();
                event.stopPropagation();
            }
            navigator.clipboard.writeText(text).then(function() {
                // Show toast notification instead of alert
                const toast = document.createElement('div');
                toast.className = 'fixed top-4 end-4 bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg z-50 flex items-center gap-2 animate-slide-in';
                toast.innerHTML = `
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>{{ __('cron.copy_success') }}</span>
                `;
                document.body.appendChild(toast);
                setTimeout(() => {
                    toast.classList.add('animate-slide-out');
                    setTimeout(() => toast.remove(), 300);
                }, 2000);
            }, function(err) {
                // Fallback for older browsers
                const textarea = document.createElement('textarea');
                textarea.value = text;
                textarea.style.position = 'fixed';
                textarea.style.opacity = '0';
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand('copy');
                document.body.removeChild(textarea);
                alert('{{ __('cron.copy_success') }}');
            });
            return false;
        }
    </script>

    <style>
        @keyframes slide-in {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        @keyframes slide-out {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
        .animate-slide-in {
            animation: slide-in 0.3s ease-out;
        }
        .animate-slide-out {
            animation: slide-out 0.3s ease-out;
        }
    </style>
@endsection
