@extends('layout')
@section('dashboard_content')
    <div class="flex flex-col container mx-auto gap-2">
        @foreach($SubCategories as $category)
            <div class="bg-white dark:bg-gray-800 p-2 rounded-lg flex flex-row justify-around">
                <span class="text-blue-500 font-semibold">
                    {{ $category->name }}
                </span>

                <span>
                    @lang('database.id')
                     : {{ $category->id }}
                </span>

                <span class="text-sm">
                    @lang('ui.level') : 3
                </span>
            </div>
        @endforeach

        @foreach($ChildCategories as $category)
            <div class="bg-white dark:bg-gray-800 p-2 rounded-lg flex flex-row justify-around">
                <span class="text-blue-500 font-semibold">
                    {{ $category->name }}
                </span>

                <span>
                    @lang('database.id')
                     : {{ $category->id }}
                </span>

                <span class="text-sm">
                    @lang('ui.level') : 4
                </span>
            </div>
        @endforeach

    </div>
@endsection