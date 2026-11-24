@extends('layout')
@section('dashboard_content')
    <div class="bg-white p-5 dark:bg-slate-900 w-full rounded-2xl">
        <div class="flex flex-row items-center">
            <div class="flex-1 mx-auto block p-6 w-full">
                <form method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-control w-full">
                        <label class="label"><span
                                class="dark:text-white label-text">@lang('categories.category_title')</span></label>
                        <input name="name" value="{{ old('name')  }}" type="text"
                               placeholder="@lang('categories.category_title')"
                               class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200"/>

                        <label class="label"><span
                                class="dark:text-white label-text">@lang('ui.slug')</span></label>
                        <input id="slug" name="slug" value="{{ old('slug') }}" type="text"
                               placeholder="@lang('ui.slug')"
                               class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200"/>

                        <script>
                            document.querySelector('#slug').onkeydown = function () {
                                document.querySelector("#slug-change-alert").style.display = 'block';
                            }
                        </script>
                    </div>

                    <button type="submit"
                            class=" text-white mt-2 me-2 ms-auto bg-blue-500  dark:bg-blue-800 px-3 py-2 rounded">@lang('ui.create')</button>
                </form>
            </div>

        </div>
    </div>
    </div>
@endsection
