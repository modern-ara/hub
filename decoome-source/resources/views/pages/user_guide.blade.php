@extends('layout')
@section('dashboard_content')
    <div id="main_content" class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto text-start">
        {!! nl2br($guideContent ?? \App\Helpers\Configs::get('guide', __('settings.change_from_settings'))) !!}
    </div>
@endsection
