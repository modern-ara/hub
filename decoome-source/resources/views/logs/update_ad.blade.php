@extends('layout')
@section('dashboard_content')
    <div class="w-full bg-white p-4 rounded-2xl dark:bg-slate-900 container mx-auto">
        @lang('ui.user')
        <span class="bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-md">{{ $log->user->name }}</span>
        @lang('ui.on_date')
        <span class="bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-md">{{ $log->created_at }}</span>
        @lang('ui.with_ip')
        <span class="bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-md">
            @if(app()->environment() == 'demo')
                ***.***.***.****
            @else
                {{ $log->ip }}
            @endif
        </span>
        @lang('ui.changed_ad_info_to')

        <hr class="my-4">
        <h2>@lang('ui.title')</h2>
        <span class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">{{ $json->title }}</span>

        <h2>@lang('ui.description')</h2>
        <span class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">{{ $json->description }}</span>

        <h2>@lang('ui.price')</h2>
        <span class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">{{ $json->price ?? __('ui.no_price') }}</span>

        {{--

        <hr>
        @lang('user.user') :
         - {{ $log->user->phone }}
        <hr class="my-2">
        @if($log->description == 'New AD')
            @lang('ui.log_type') :
            @text('ads.new_ad')
        <br>
        @lang('ui.title') :

        <br>
        @lang('ui.description') :
            {{ $json->description }}
        @endif
        --}}
    </div>
@endsection