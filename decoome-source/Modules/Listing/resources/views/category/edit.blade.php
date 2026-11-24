@extends('listing::layouts.master')
@section('dashboard_content')
    <div class="bg-white p-5 dark:bg-slate-900 w-full rounded-2xl">
        <div class="flex flex-row items-center">
            <div class="flex-1 mx-auto block p-6 w-full">
                <form method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-control w-full">
                        <label class="label"><span
                                class="dark:text-white label-text">@lang('categories.category_title')</span></label>
                        <input name="name" value="{{ $category->name }}" type="text"
                               placeholder="@lang('categories.category_title')"
                               class=" dark:text-neutral-950 bg-white input input-bordered w-full border-slate-300"/>

                        <label class="label"><span class="dark:text-white label-text">@lang('ui.slug')</span></label>
                        <input id="slug" name="slug" value="{{ $category->slug }}" type="text"
                               placeholder="@lang('category.seo_title')"
                               class=" dark:text-neutral-950 bg-white input input-bordered w-full border-slate-300"/>

                        <p id="slug-change-alert" style="display: none"
                           class="mt-2 text-rose-500 text-sm">@lang('category.seo_warning')
                            @lang('category.seo_warning_text')</p>
                        <script>
                            document.querySelector('#slug').onkeydown = function () {
                                document.querySelector("#slug-change-alert").style.display = 'block';
                            }
                        </script>
                    </div>

                    <button type="submit"
                            class=" text-white mt-2 me-2 ms-auto bg-blue-500 dark:bg-blue-800 px-3 py-2 rounded">@lang('ui.edit')
                    </button>
                </form>
            </div>

        </div>
    </div>
@endsection
