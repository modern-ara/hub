@extends('layout')
@section('dashboard_content')
    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
        <div class="flex-row flex gap-4 items-center">
            <a href="{{ route('tools.index') }}"
               class="inline-block bg-slate-100 p-2 rounded-full dark:bg-gray-800 text-neutral-500"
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
            <h2>@lang('settings.direct_config_settings')</h2>
        </div>
        <hr class="my-4 border-slate-500">
        <span
            class="bg-rose-500 text-white p-2 rounded-lg text-sm font-light my-2 block">
            @lang('settings.config_warning')
        </span>
        <form action="{{ route('update_configs') }}" method="post">
            @csrf
            @foreach($configs as $config)
                <div class="w-full form-control mb-4"
                     style="text-align: left !important;direction: ltr !important;">
                    <label class="label"><span
                            class="dark:text-white label-text text-left">{{ $config->key }}</span></label>
                    <input id="{{ $config->key }}" name="{{ $config->key }}"
                           value="{{ App\Helpers\Configs::get($config->key) }}"
                           type="text"
                           class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                </div>
            @endforeach

            <button type="submit"
                    class="group relative h-12 overflow-hidden rounded-md bg-blue-500 px-6 text-neutral-50 transition w-full">
                <span>@lang('ui.apply_changes')</span>
                <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
            </button>
        </form>
    </div>
@endsection