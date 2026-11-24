@extends('layout')
@section('dashboard_content')
    <div class="dark:bg-slate-900 bg-white rounded-2xl p-2 md:p-2.5 xl:p-4 py-4 container mx-auto">
        <h1 class="text-center font-medium md:text-lg">
            {{ $page->name }}
        </h1>

        <div class="dark:text-neutral-200 text-neutral-800">
            {!! $page->seo_content !!}
        </div>

        {!! $page->html !!}

    </div>
@endsection