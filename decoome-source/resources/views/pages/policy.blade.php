@extends('layout')
@section('dashboard_content')
    <div id="main_content" class="container p-4 mx-auto bg-white rounded-2xl dark:bg-slate-900 text-start">
        {!! nl2br($termsContent ?? \App\Helpers\Configs::getContent('terms') ?? __('settings.change_from_settings')) !!}
    </div>
@endsection
