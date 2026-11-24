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
            <h2>@lang('settings.ai_settings_title')</h2>
        </div>
        <hr class="my-4 border-slate-500">

        <form action="{{ route('update_configs') }}" method="post"
              x-data="{ ai_service_provider : '{{ \App\Helpers\Configs::get('ai_service_provider' , 'openai') }}' }">
            @csrf

            <div class="flex flex-col gap-2 lg:flex-row">
                <div class="w-full form-control mb-4">
                    <label class="label"><span class="dark:text-white label-text">
                        @lang('settings.use_ai_feature')
                    </span></label>
                    <select name="use_ai"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">

                        <option @if(\App\Helpers\Configs::get('use_ai' , '0') == '0') selected
                                @endif value="0">@lang('settings.inactive')
                        </option>

                        <option @if(\App\Helpers\Configs::get('use_ai' , '0') == '1') selected
                                @endif value="1">@lang('settings.active')
                        </option>

                    </select>
                </div>

                <div class="w-full form-control mb-4">
                    <label class="label"><span class="dark:text-white label-text">
                        @lang('settings.ai_service_provider')
                    </span></label>
                    <select id="ai_service_provider" name="ai_service_provider" x-model="ai_service_provider"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">

                        <option @if(\App\Helpers\Configs::get('ai_service_provider') == 'gapgpt') selected
                                @endif value="gapgpt">GapGPT.app - پرداخت ریالی
                        </option>

                        <option @if(\App\Helpers\Configs::get('ai_service_provider') == 'openai') selected
                                @endif value="openai">OpenAI.com
                        </option>

                    </select>
                </div>
            </div>

            @if(\App\Helpers\Configs::get('Listing_module'))
                <span
                    class="bg-rose-500/10 p-2 rounded-lg text-sm font-light my-2 block text-rose-500">
                    با توجه به هزینه بسیار بالای مدل های تصویری ، در تائید آگهی با هوش مصنوعی تصاویر به هوش مصنوعی ارسال نخواهد شد
                </span>
            @endif


            <div x-show="ai_service_provider === 'gapgpt'" class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">
                        کلید API وبسایت GAPGPT.app
                    </span></label>
                <input name="gap_gpt_api_key"
                       value="{{ App\Helpers\Configs::get('gap_gpt_api_key' , "0000000000000000000000000") }}"
                       type="text"
                       style="text-align: left"
                       placeholder="gap_gpt_api_key"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>

            <div x-show="ai_service_provider === 'openai'" class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">
                        کلید API وبسایت openai.com
                    </span></label>
                <input name="openai_api_key"
                       value="{{ App\Helpers\Configs::get('openai_api_key' , "0000000000000000000000000") }}"
                       type="text"
                       style="text-align: left"
                       placeholder="openai_api_key"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>


            <div x-show="ai_service_provider === 'openai'" class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">
                        مدل هوش مصنوعی
                    </span></label>
                <select name="ad_review_ai_model"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">

                    {{-- OpenAI GPT Models --}}
                    <option
                        @if(\App\Helpers\Configs::get('ad_review_ai_model' , 'gpt-3.5-turbo') == 'gapgpt-qwen-3.5') selected
                        @endif value="gapgpt-qwen-3.5">gapgpt-qwen-3.5
                    </option>
                    <option
                        @if(\App\Helpers\Configs::get('ad_review_ai_model' , 'gpt-3.5-turbo') == 'gpt-3.5-turbo') selected
                        @endif value="gpt-3.5-turbo">gpt-3.5-turbo
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'gpt-4o-mini') selected
                            @endif value="gpt-4o-mini">gpt-4o-mini
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'gpt-4o') selected
                            @endif value="gpt-4o">gpt-4o
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'gpt-4.1-nano') selected
                            @endif value="gpt-4.1-nano">gpt-4.1-nano
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'gpt-4.1-mini') selected
                            @endif value="gpt-4.1-mini">gpt-4.1-mini
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'gpt-4.1') selected
                            @endif value="gpt-4.1">gpt-4.1
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'gpt-4.5-preview') selected
                            @endif value="gpt-4.5-preview">gpt-4.5-preview
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'gpt-5-nano') selected
                            @endif value="gpt-5-nano">gpt-5-nano
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'gpt-5-mini') selected
                            @endif value="gpt-5-mini">gpt-5-mini
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'gpt-5-codex') selected
                            @endif value="gpt-5-codex">gpt-5-codex
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'gpt-5-chat-latest') selected
                            @endif value="gpt-5-chat-latest">gpt-5-chat-latest
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'gpt-5') selected
                            @endif value="gpt-5">gpt-5
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'chatgpt-4o-latest') selected
                            @endif value="chatgpt-4o-latest">chatgpt-4o-latest
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'codex-mini-latest') selected
                            @endif value="codex-mini-latest">codex-mini-latest
                    </option>

                    {{-- OpenAI o-series (Reasoning Models) --}}
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'o1-mini') selected
                            @endif value="o1-mini">o1-mini
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'o1') selected @endif value="o1">o1
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'o3-mini') selected
                            @endif value="o3-mini">o3-mini
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'o3-mini-low') selected
                            @endif value="o3-mini-low">o3-mini-low
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'o3-mini-high') selected
                            @endif value="o3-mini-high">o3-mini-high
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'o3') selected @endif value="o3">o3
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'o4-mini') selected
                            @endif value="o4-mini">o4-mini
                    </option>

                    {{-- xAI Grok Models --}}
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'grok-3-mini') selected
                            @endif value="grok-3-mini">grok-3-mini
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'grok-3-mini-fast') selected
                            @endif value="grok-3-mini-fast">grok-3-mini-fast
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'grok-3-fast') selected
                            @endif value="grok-3-fast">grok-3-fast
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'grok-3') selected
                            @endif value="grok-3">grok-3
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'grok-4') selected
                            @endif value="grok-4">grok-4
                    </option>

                    {{-- Google Gemini Models --}}
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'gemini-2.0-flash-lite-001') selected
                            @endif value="gemini-2.0-flash-lite-001">gemini-2.0-flash-lite-001
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'gemini-2.0-flash-lite') selected
                            @endif value="gemini-2.0-flash-lite">gemini-2.0-flash-lite
                    </option>
                    <option
                        @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'gemini-2.0-flash-lite-preview') selected
                        @endif value="gemini-2.0-flash-lite-preview">gemini-2.0-flash-lite-preview
                    </option>
                    <option
                        @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'gemini-2.0-flash-lite-preview-02-05') selected
                        @endif value="gemini-2.0-flash-lite-preview-02-05">gemini-2.0-flash-lite-preview-02-05
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'gemini-2.0-flash-001') selected
                            @endif value="gemini-2.0-flash-001">gemini-2.0-flash-001
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'gemini-2.0-flash') selected
                            @endif value="gemini-2.0-flash">gemini-2.0-flash
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'gemini-2.5-flash-lite') selected
                            @endif value="gemini-2.5-flash-lite">gemini-2.5-flash-lite
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'gemini-2.5-flash') selected
                            @endif value="gemini-2.5-flash">gemini-2.5-flash
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'gemini-1.5-pro-002') selected
                            @endif value="gemini-1.5-pro-002">gemini-1.5-pro-002
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'gemini-1.5-pro') selected
                            @endif value="gemini-1.5-pro">gemini-1.5-pro
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'gemini-1.5-pro-latest') selected
                            @endif value="gemini-1.5-pro-latest">gemini-1.5-pro-latest
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'gemini-2.5-pro') selected
                            @endif value="gemini-2.5-pro">gemini-2.5-pro
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'gemma-3-27b-it') selected
                            @endif value="gemma-3-27b-it">gemma-3-27b-it
                    </option>

                    {{-- Anthropic Claude Models --}}
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'claude-3-5-haiku-20241022') selected
                            @endif value="claude-3-5-haiku-20241022">claude-3-5-haiku-20241022
                    </option>
                    <option
                        @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'claude-sonnet-4-5-20250929') selected
                        @endif value="claude-sonnet-4-5-20250929">claude-sonnet-4-5-20250929
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'claude-sonnet-4-20250514') selected
                            @endif value="claude-sonnet-4-20250514">claude-sonnet-4-20250514
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'claude-opus-4-1-20250805') selected
                            @endif value="claude-opus-4-1-20250805">claude-opus-4-1-20250805
                    </option>

                    {{-- DeepSeek Models --}}
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'deepseek-chat') selected
                            @endif value="deepseek-chat">deepseek-chat
                    </option>
                    <option @if(\App\Helpers\Configs::get('ad_review_ai_model') == 'deepseek-reasoner') selected
                            @endif value="deepseek-reasoner">deepseek-reasoner
                    </option>

                </select>
            </div>

            <div x-show="ai_service_provider === 'gapgpt'" class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">
                        مدل هوش مصنوعی برای GAPGPT
                    </span></label>
                <select name="gapgpt_model"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option
                        @if(\App\Helpers\Configs::get('gapgpt_model' , 'chatgpt-4o-latest') == 'chatgpt-4o-latest') selected
                        @endif value="chatgpt-4o-latest">chatgpt-4o-latest
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'claude-3-5-haiku-20241022') selected
                            @endif value="claude-3-5-haiku-20241022">claude-3-5-haiku-20241022
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'claude-3-5-sonnet-20241022') selected
                            @endif value="claude-3-5-sonnet-20241022">claude-3-5-sonnet-20241022
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'claude-3-7-sonnet-20250219') selected
                            @endif value="claude-3-7-sonnet-20250219">claude-3-7-sonnet-20250219
                    </option>
                    <option
                        @if(\App\Helpers\Configs::get('gapgpt_model') == 'claude-3-7-sonnet-20250219-thinking') selected
                        @endif value="claude-3-7-sonnet-20250219-thinking">claude-3-7-sonnet-20250219-thinking
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'claude-opus-4-1-20250805') selected
                            @endif value="claude-opus-4-1-20250805">claude-opus-4-1-20250805
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'claude-opus-4-20250514') selected
                            @endif value="claude-opus-4-20250514">claude-opus-4-20250514
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'claude-opus-4-5-20251101') selected
                            @endif value="claude-opus-4-5-20251101">claude-opus-4-5-20251101
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'claude-opus-4-6') selected
                            @endif value="claude-opus-4-6">claude-opus-4-6
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'claude-sonnet-4-20250514') selected
                            @endif value="claude-sonnet-4-20250514">claude-sonnet-4-20250514
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'claude-sonnet-4-5-20250929') selected
                            @endif value="claude-sonnet-4-5-20250929">claude-sonnet-4-5-20250929
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'codex-mini-latest') selected
                            @endif value="codex-mini-latest">codex-mini-latest
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'deepseek-chat') selected
                            @endif value="deepseek-chat">deepseek-chat
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'deepseek-reasoner') selected
                            @endif value="deepseek-reasoner">deepseek-reasoner
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gapgpt-deepseek-v3') selected
                            @endif value="gapgpt-deepseek-v3">gapgpt-deepseek-v3
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gemini-2.0-flash-lite') selected
                            @endif value="gemini-2.0-flash-lite">gemini-2.0-flash-lite
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gemini-2.0-flash-live-001') selected
                            @endif value="gemini-2.0-flash-live-001">gemini-2.0-flash-live-001
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gemini-2.5-flash') selected
                            @endif value="gemini-2.5-flash">gemini-2.5-flash
                    </option>
                    <option
                        @if(\App\Helpers\Configs::get('gapgpt_model') == 'gemini-2.5-flash-exp-native-audio-thinking-dialog') selected
                        @endif value="gemini-2.5-flash-exp-native-audio-thinking-dialog">
                        gemini-2.5-flash-exp-native-audio-thinking-dialog
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gemini-2.5-flash-lite') selected
                            @endif value="gemini-2.5-flash-lite">gemini-2.5-flash-lite
                    </option>
                    <option
                        @if(\App\Helpers\Configs::get('gapgpt_model') == 'gemini-2.5-flash-preview-native-audio-dialog') selected
                        @endif value="gemini-2.5-flash-preview-native-audio-dialog">
                        gemini-2.5-flash-preview-native-audio-dialog
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gemini-2.5-pro') selected
                            @endif value="gemini-2.5-pro">gemini-2.5-pro
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gemini-3-pro-preview') selected
                            @endif value="gemini-3-pro-preview">gemini-3-pro-preview
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gemini-live-2.5-flash-preview') selected
                            @endif value="gemini-live-2.5-flash-preview">gemini-live-2.5-flash-preview
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gemma-3-27b-it') selected
                            @endif value="gemma-3-27b-it">gemma-3-27b-it
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gpt-4.1') selected @endif value="gpt-4.1">
                        gpt-4.1
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gpt-4.1-mini') selected
                            @endif value="gpt-4.1-mini">gpt-4.1-mini
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gpt-4.1-nano') selected
                            @endif value="gpt-4.1-nano">gpt-4.1-nano
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gpt-4.5-preview') selected
                            @endif value="gpt-4.5-preview">gpt-4.5-preview
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gpt-4o') selected @endif value="gpt-4o">
                        gpt-4o
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gpt-4o-audio-preview') selected
                            @endif value="gpt-4o-audio-preview">gpt-4o-audio-preview
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gpt-4o-mini') selected
                            @endif value="gpt-4o-mini">gpt-4o-mini
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gpt-5') selected @endif value="gpt-5">
                        gpt-5
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gpt-5-chat-latest') selected
                            @endif value="gpt-5-chat-latest">gpt-5-chat-latest
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gpt-5-codex') selected
                            @endif value="gpt-5-codex">gpt-5-codex
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gpt-5-mini') selected
                            @endif value="gpt-5-mini">gpt-5-mini
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gpt-5-nano') selected
                            @endif value="gpt-5-nano">gpt-5-nano
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gpt-5.1') selected @endif value="gpt-5.1">
                        gpt-5.1
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gpt-5.1-chat-latest') selected
                            @endif value="gpt-5.1-chat-latest">gpt-5.1-chat-latest
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gpt-5.1-codex') selected
                            @endif value="gpt-5.1-codex">gpt-5.1-codex
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gpt-5.1-codex-mini') selected
                            @endif value="gpt-5.1-codex-mini">gpt-5.1-codex-mini
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gpt-5.2') selected @endif value="gpt-5.2">
                        gpt-5.2
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gpt-5.2-chat-latest') selected
                            @endif value="gpt-5.2-chat-latest">gpt-5.2-chat-latest
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'gpt-5.2-pro') selected
                            @endif value="gpt-5.2-pro">gpt-5.2-pro
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'grok-3') selected @endif value="grok-3">
                        grok-3
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'grok-3-fast') selected
                            @endif value="grok-3-fast">grok-3-fast
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'grok-3-mini') selected
                            @endif value="grok-3-mini">grok-3-mini
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'grok-3-mini-fast') selected
                            @endif value="grok-3-mini-fast">grok-3-mini-fast
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'grok-4') selected @endif value="grok-4">
                        grok-4
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'o1') selected @endif value="o1">o1
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'o1-mini') selected @endif value="o1-mini">
                        o1-mini
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'o3') selected @endif value="o3">o3
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'o3-mini') selected @endif value="o3-mini">
                        o3-mini
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'o3-mini-high') selected
                            @endif value="o3-mini-high">o3-mini-high
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'o3-mini-low') selected
                            @endif value="o3-mini-low">o3-mini-low
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'o4-mini') selected @endif value="o4-mini">
                        o4-mini
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'qwen3-235b-a22b') selected
                            @endif value="qwen3-235b-a22b">qwen3-235b-a22b
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'qwen3-235b-a22b-instruct-2507') selected
                            @endif value="qwen3-235b-a22b-instruct-2507">qwen3-235b-a22b-instruct-2507
                    </option>
                    <option @if(\App\Helpers\Configs::get('gapgpt_model') == 'qwen3-coder-480b-a35b-instruct') selected
                            @endif value="qwen3-coder-480b-a35b-instruct">qwen3-coder-480b-a35b-instruct
                    </option>
                </select>
            </div>


            @if(\App\Helpers\Configs::get('Listing_module'))
                <div class="w-full form-control mb-4">
                    <label class="label"><span class="dark:text-white label-text">
                        بررسی خودکار آگهی با هوش مصنوعی پس از ثبت آگهی ( فقط محتوا - شامل تصاویر نمی باشد ! )
                    </span></label>
                    <select id="autoReviewAdUsingAI" name="autoReviewAdUsingAI"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">

                        <option @if(\App\Helpers\Configs::get('autoReviewAdUsingAI' , '0') == '0') selected
                                @endif value="0">غیر فعال
                        </option>

                        <option @if(\App\Helpers\Configs::get('autoReviewAdUsingAI' , '0') == '1') selected
                                @endif value="1">فعال
                        </option>

                    </select>
                </div>

                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">پرامپت بررسی آگهی با هوش مصنوعی</span></label>
                    <textarea style="transition: all 1s ease-out;" id="ai_custom_ad_review_prompt"
                              name="ai_custom_ad_review_prompt"
                              class="bg-slate-100 border-slate-300 textarea textarea-bordered dark:border-0 dark:bg-gray-800 dark:text-white"
                              placeholder="پرامپت هوش مصنوعی">{{ \App\Helpers\Configs::get('ai_custom_ad_review_prompt' , null) }}</textarea>
                </div>
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
                    پرامپت به معنی توضیحات ارسالی به هوش مصنوعی جهت بررسی آگهی می باشد ، در صورت وارد نکردن پرامپت از پرامپت پیشفرض استفاده خواهد شد
                </span>
            @endif

            <button type="submit"
                    class="group relative h-12 overflow-hidden rounded-md bg-blue-500 px-6 text-neutral-50 transition w-full">
                <span>@lang('ui.apply_changes')</span>
                <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
            </button>
        </form>

        @livewire('settings.ai-tester')
    </div>
@endsection
