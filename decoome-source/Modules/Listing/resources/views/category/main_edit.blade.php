@extends('layout')
@section('dashboard_content')
    <div class="bg-white p-5 dark:bg-slate-900 w-full rounded-2xl">
        <div class="flex flex-row items-center">
            <div class="flex-1 mx-auto block p-6 w-full">
                <form method="POST" enctype="multipart/form-data">
                    @csrf
                    {{--
                    <div class="form-control w-full ">
                        <label class="label mt-2">
                            <span class="label-text">@lang('category.category_type')</span>
                        </label>

                        <select name="type" class="select select-bordered border-slate-300">
                            <option disabled selected>@lang('ui.select')</option>
                            <option {{ $category->type == 'exclusive' ? 'selected' :'' }} value="exclusive">@lang('category.exclusive')</option>
                            <option {{ $category->type == 'ad' ? 'selected' :'' }} value="ad">@lang('category.ad_based')</option>
                        </select>
                        </div>
                        --}}

                    <div class="form-control w-full">
                        <label class="label mt-2"><span
                                class="dark:text-white label-text">@lang('categories.category_title')</span></label>
                        <input name="name" value="{{ $category->name }}" type="text"
                               placeholder="@lang('categories.category_title')"
                               class=" dark:text-neutral-950 bg-white input input-bordered w-full border-slate-300"/>

                        <label class="label mt-2"><span
                                class="dark:text-white label-text">@lang('ui.slug')</span></label>
                        <input name="slug" id="slug" value="{{ $category->slug }}" type="text"
                               placeholder="@lang('category.preferably_english')"
                               class=" dark:text-neutral-950 bg-white input input-bordered w-full border-slate-300"/>

                        <p id="slug-change-alert" style="display: none"
                           class="mt-2 text-rose-500">@lang('category.seo_warning') @lang('category.seo_warning_text')</p>
                        <script>
                            document.querySelector('#slug').onkeydown = function () {
                                document.querySelector("#slug-change-alert").style.display = 'block';
                            }
                        </script>

                        {{--
                                                <label class="label mt-2"><span class="dark:text-white label-text">@lang('category.seo_title')</span></label>
                                                <input name="seo_title" value="{{ $category->seo_title }}" type="text" placeholder="@lang('category.seo_title')"
                                                       class=" dark:text-neutral-950 bg-white input input-bordered w-full border-slate-300" />

                                                <label class="label mt-2"><span class="dark:text-white label-text">@lang('category.seo_description')</span></label>
                                                <input name="seo_description" value="{{ $category->seo_description }}" type="text"
                                                       placeholder="@lang('category.seo_description')"
                                                       class=" dark:text-neutral-950 bg-white input input-bordered w-full border-slate-300" />


                                                <label class="label mt-2"><span class="dark:text-white label-text">@lang('category.exclusive_contact')</span></label>
                                                <input name="number" value="{{ $category->number }}" type="text"
                                                    placeholder="@lang('category.exclusive_contact')"
                                                    class=" dark:text-neutral-950 bg-white input input-bordered w-full border-slate-300" />

                                                <label class="label mt-2"><span class="dark:text-white label-text">@lang('category.sponsor_name')</span></label>
                                                <input name="name" value="{{ $category->name }}" type="text"
                                                    placeholder="@lang('category.sponsor_name_placeholder')"
                                                    class=" dark:text-neutral-950 bg-white input input-bordered w-full border-slate-300" />


                                                <label class="label mt-2"><span class="dark:text-white label-text">@lang('category.first_faq_question')</span></label>
                                                <input name="first_faq_question" value="{{ $category->first_faq_question }}" type="text"
                                                       placeholder="@lang('category.first_faq_question')"
                                                       class=" dark:text-neutral-950 bg-white input input-bordered w-full border-slate-300" />


                                                <label class="label mt-2"><span class="dark:text-white label-text">@lang('category.first_faq_answer')</span></label>
                                                <input name="first_faq_answer" value="{{ $category->first_faq_question }}" type="text"
                                                       placeholder="@lang('category.first_faq_answer')"
                                                       class=" dark:text-neutral-950 bg-white input input-bordered w-full border-slate-300" />


                                                <label class="label mt-2"><span class="dark:text-white label-text">@lang('category.second_faq_question')</span></label>
                                                <input name="secound_faq_question" value="{{ $category->secound_faq_question }}" type="text"
                                                       placeholder="@lang('category.second_faq_question')"
                                                       class=" dark:text-neutral-950 bg-white input input-bordered w-full border-slate-300" />


                                                <label class="label mt-2"><span class="dark:text-white label-text">@lang('category.second_faq_answer')</span></label>
                                                <input name="secound_faq_answer" value="{{ $category->secound_faq_answer }}" type="text"
                                                       placeholder="@lang('category.second_faq_answer')"
                                                       class=" dark:text-neutral-950 bg-white input input-bordered w-full border-slate-300" />



                                                <label class="label mt-2"><span class="dark:text-white label-text">@lang('category.category_description')</span></label>
                                                <textarea name="content" class=" dark:text-neutral-950 bg-white textarea textarea-bordered border-slate-300"
                                                          placeholder="@lang('category.category_content')">{{ $category->content }}</textarea>
                                                           --}}

                    </div>
                    <button type="submit"
                            class=" dark:bg-blue-800 text-white mt-2 me-2 ms-auto bg-blue-500 px-3 py-2 rounded">@lang('ui.edit')
                    </button>
                    <a href="{{ route('new_custom_field' , ['category' => $category , 'level' => 1]) }}"
                       wire:navigate>@lang('category.new_field')
                    </a>
                </form>
            </div>
        </div>
    </div>
    <h2 class="text-center mt-4">@lang('category.subcategories_of') {{ $category->name }}</h2>
    <a href="{{ route('category_new' , ['main_category' => $category]) }}"
       class=" bordered border-blue-600 bg-blue-500  dark:bg-blue-800 text-white px-3 py-2 rounded-md" wire:navigate>
        @lang('category.create_new_category')
    </a>
    <table class="w-full mt-4 rounded-2xl">
        <thead class="bg-white border-b dark:bg-slate-700">
        <tr>
            <td class="text-sm font-medium text-neutral-900 px-6 py-4 text-right dark:text-white bg-slate-200 dark:bg-slate-900 rounded-tr-2xl">
                @lang('categories.category_title')
            </td>
            <td class="text-sm font-medium text-neutral-900 px-6 py-4 text-right dark:text-white bg-slate-200 dark:bg-slate-900 rounded-tl-2xl">
                @lang('forms.actions')
            </td>
        </tr>
        </thead>
        <tbody>
        @foreach($sub_cats as $sub_cat)
            <tr class="bg-gray-50 border-b transition duration-300 ease-in-out hover:bg-slate-100 dark:bg-gray-700 ">
                <td class="text-sm text-/blue-800 px-6 py-4 whitespace-nowrap text-right">
                    {{ $sub_cat->name }}
                </td>
                <td class="text-sm text-/blue-800 px-6 py-4 whitespace-nowrap text-right">
                    <a class=" rounded p-2 text-white bg-blue-500  dark:bg-blue-800"
                       href="{{route('category_edit', ['category' => $sub_cat->slug , 'level' => 2])}}">@lang('ui.edit')</a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
