@extends('layout')
@section('dashboard_content')
    @php
        $storageDisk = \App\Helpers\Configs::get('use_ftp', 0)
            ? 'ftp'
            : \App\Helpers\Configs::get('FILESYSTEM_DISK', 'public');
        $storageDisk = in_array($storageDisk, ['public', 'ftp'], true) ? $storageDisk : 'public';
    @endphp

    <div class="container p-4 mx-auto bg-white rounded-2xl dark:bg-slate-900"
         x-data="{ storageDriver: @js($storageDisk) }">
        <style>
            [x-cloak] {
                display: none !important;
            }
        </style>

        <div class="flex flex-row items-center gap-4">
            <a href="{{ route('tools.index') }}"
               class="inline-block p-2 rounded-full bg-slate-100 dark:bg-gray-800 text-neutral-500"
               wire:navigate>
                <svg class="size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path d="M5 12H19M19 12L13 6M19 12L13 18" stroke="CurrentColor" stroke-width="2"
                              stroke-linecap="round"
                              stroke-linejoin="round"></path>
                    </g>
                </svg>
            </a>
            <h2>@lang('settings.ftp_settings_title')</h2>
        </div>
        <hr class="my-4 border-slate-500">

        <form action="{{ route('update_configs') }}" method="post" class="*:text-left"
              style="direction: ltr !important;">
            @csrf

            <div class="w-full mb-4 form-control">
                <label class="label"><span
                        class="dark:text-white label-text">Storage Driver</span></label>
                <input type="hidden" name="use_ftp" value="{{ $storageDisk === 'ftp' ? 1 : 0 }}"
                       :value="storageDriver === 'ftp' ? 1 : 0">
                <select name="FILESYSTEM_DISK"
                        id="storage_driver"
                        x-model="storageDriver"
                        style="direction: ltr; text-align: left; padding-left: 0.75rem; padding-right: 2.5rem; background-image: url('data:image/svg+xml;charset=US-ASCII,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 4 5%22><path fill=%22%23666%22 d=%22M2 0L0 2h4zm0 5L0 3h4z%22/></svg>'); background-repeat: no-repeat; background-position: right 0.7rem center; background-size: 0.65rem auto; -webkit-appearance: none; -moz-appearance: none; appearance: none;"
                        class="duration-500 bg-white border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0 hover:font-medium">
                    <option @if($storageDisk === 'public') selected
                            @endif value="public">Inactive
                    </option>
                    <option @if($storageDisk === 'ftp') selected
                            @endif value="ftp">FTP
                    </option>
                </select>
            </div>

            <fieldset x-show="storageDriver === 'ftp'" :disabled="storageDriver !== 'ftp'" x-cloak>
                <hr class="w-full mx-auto my-12 dark:border-slate-700 border-slate-300">

                <div class="w-full mb-4 form-control">
                    <label class="label"><span
                            class="dark:text-white label-text">FTP Host</span></label>
                    <input name="FTP_HOST"
                           value="{{ \App\Helpers\Configs::get('FTP_HOST', 'localhost')}}"
                           type="text"
                           class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8 text-left"
                           autocomplete="off">
                </div>

                <div class="w-full mb-4 form-control">
                    <label class="label"><span
                            class="dark:text-white label-text">Default Files URL</span></label>
                    <input name="FTP_BASE_URL"
                           value="{{ \App\Helpers\Configs::get('FTP_BASE_URL', 'https://dl.site.com')}}"
                           type="text"
                           placeholder="https://dl.site.com"
                           class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8 text-left"
                           autocomplete="off">
                </div>

                <div class="w-full mb-4 form-control">
                    <label class="label"><span
                            class="dark:text-white label-text">FTP Username</span></label>
                    <input name="FTP_USERNAME"
                           value="{{ \App\Helpers\Configs::get('FTP_USERNAME', 'root')}}"
                           type="text"
                           class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8 text-left"
                           autocomplete="off">
                </div>

                <div class="w-full mb-4 form-control">
                    <label class="label"><span
                            class="dark:text-white label-text">FTP Password</span></label>
                    <input name="FTP_PASSWORD"
                           value="{{ \App\Helpers\Configs::get('FTP_PASSWORD', '')}}"
                           type="text"
                           class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8 text-left"
                           autocomplete="off">
                </div>

                <div class="w-full mb-4 form-control">
                    <label class="label"><span
                            class="dark:text-white label-text">FTP Port</span></label>
                    <input name="FTP_PORT"
                           value="{{ \App\Helpers\Configs::get('FTP_PORT', '21')}}"
                           type="number"
                           min="1"
                           max="65535"
                           class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8 text-left"
                           autocomplete="off">
                </div>

                <div class="w-full mb-4 form-control">
                    <label class="label"><span
                            class="dark:text-white label-text">FTP Root Path</span></label>
                    <input name="FTP_ROOT"
                           value="{{ \App\Helpers\Configs::get('FTP_ROOT', '/public_html/storage')}}"
                           type="text"
                           class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8 text-left"
                           autocomplete="off">
                </div>

                <div class="w-full mb-4 form-control">
                    <label class="label"><span
                            class="dark:text-white label-text">Passive Mode</span></label>
                    <select name="FTP_PASSIVE"
                            style="direction: ltr; text-align: left; padding-left: 0.75rem; padding-right: 2.5rem; background-image: url('data:image/svg+xml;charset=US-ASCII,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 4 5%22><path fill=%22%23666%22 d=%22M2 0L0 2h4zm0 5L0 3h4z%22/></svg>'); background-repeat: no-repeat; background-position: right 0.7rem center; background-size: 0.65rem auto; -webkit-appearance: none; -moz-appearance: none; appearance: none;"
                            class="duration-500 bg-white border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0 hover:font-medium">
                        <option @if(\App\Helpers\Configs::get('FTP_PASSIVE', '1') == '1') selected
                                @endif value="1">Active
                        </option>
                        <option @if(\App\Helpers\Configs::get('FTP_PASSIVE', '1') == '0') selected
                                @endif value="0">Inactive
                        </option>
                    </select>
                </div>

                <div class="w-full mb-4 form-control">
                    <label class="label"><span
                            class="dark:text-white label-text">SSL Connection</span></label>
                    <select name="FTP_SSL"
                            style="direction: ltr; text-align: left; padding-left: 0.75rem; padding-right: 2.5rem; background-image: url('data:image/svg+xml;charset=US-ASCII,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 4 5%22><path fill=%22%23666%22 d=%22M2 0L0 2h4zm0 5L0 3h4z%22/></svg>'); background-repeat: no-repeat; background-position: right 0.7rem center; background-size: 0.65rem auto; -webkit-appearance: none; -moz-appearance: none; appearance: none;"
                            class="duration-500 bg-white border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0 hover:font-medium">
                        <option @if(\App\Helpers\Configs::get('FTP_SSL', '0') == '0') selected
                                @endif value="0">Inactive
                        </option>
                        <option @if(\App\Helpers\Configs::get('FTP_SSL', '0') == '1') selected
                                @endif value="1">Active
                        </option>
                    </select>
                </div>

                <div class="w-full mb-4 form-control">
                    <label class="label"><span
                            class="dark:text-white label-text">Timeout (seconds)</span></label>
                    <input name="FTP_TIMEOUT"
                           value="{{ \App\Helpers\Configs::get('FTP_TIMEOUT', '30')}}"
                           type="number"
                           min="1"
                           class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8 text-left"
                           autocomplete="off">
                </div>
            </fieldset>

            <button type="submit"
                    class="relative w-full h-12 px-6 overflow-hidden transition bg-blue-500 rounded-md group text-neutral-50">
                <span>@lang('ui.apply_changes')</span>
                <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
            </button>
        </form>

        <div x-show="storageDriver === 'ftp'" x-cloak>
            @livewire('settings.ftp-tester')
        </div>

    </div>

@endsection
