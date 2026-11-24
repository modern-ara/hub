@extends('layout')
@section('dashboard_content')
    <div class="bg-white p-5 dark:bg-slate-900 w-full rounded-2xl mx-auto container ">
        <div class="flex flex-row items-center">
            <div class="flex-1 mx-auto block p-6 w-full">
                <form action="{{ route('users.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-control w-full ">
                        <div class="form-control w-full">
                            <label class="label"><span
                                        class="dark:text-white label-text">@lang('user.full_name')</span></label>
                            <input name="name" type="text"
                                   value="{{old('name')}}"
                                   placeholder="@lang('user.full_name')"
                                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200"/>
                            <label class="label"><span
                                        class="dark:text-white label-text rounded-2xl">@lang('user.phone')</span></label>
                            <input id="phone" name="phone" type="text" placeholder=" شماره موبایل"
                                   value="{{old('phone')}}"
                                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200"/>
                        </div>
                        <button type="submit"
                                class=" dark:bg-blue-800 text-white mt-2 me-2 ms-auto bg-blue-500 px-3 py-2 rounded">
                            @lang('user.create_user')
                        </button>
                </form>
            </div>
        </div>
    </div>
@endsection