@extends('layout')
@section('dashboard_content')
    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
        <h2>@lang('settings.api_settings_title')</h2>
        <hr class="my-2">
        <form action="{{ route('update_configs') }}" method="post">
            @csrf
            <div
                class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
                @lang('settings.api_warning_note')
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.api_token_label')</span></label>
                <input id="api_token" name="api_token"
                       value="{{ \App\Helpers\Configs::get('api_token' , Str::random(50))}}" type="text"
                       style="direction: ltr"
                       class="w-full text-left bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white"
                       autocomplete="off">
            </div>

            <hr class="dark:border-gray-800 border-gray-100">

            <button type="submit"
                    class="group relative h-12 overflow-hidden rounded-md bg-blue-500 px-6 text-neutral-50 transition w-full">
                <span>@lang('ui.apply_changes')</span>
                <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
            </button>
        </form>
    </div>
@endsection
