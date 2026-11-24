@extends('layout')
@section('dashboard_content')
    <div class="bg-white rounded-2xl p-4 dark:bg-gray-900 container mx-auto">
        <h2>دسته بندی آگهی
            " {{ $ad->title }} "
            را انتخاب نمایید
        </h2>
        <form method="post">
            @csrf

            <div class="w-full form-control my-4">
                <select id="sub_category" name="subCategory_id"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option disabled selected>انتخاب کنید</option>
                    @foreach ($subCats as $subcategory)
                        <option {{ old('category_id')==$subcategory->id ? 'selected' : '' }}
                                value="{{ $subcategory->id }}">{{ $subcategory->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit"
                    class="px-3 py-2 mt-2 me-2 ms-auto text-white w-full bg-blue-500 dark:bg-blue-800 rounded-lg">
                @lang('ui.submit')
            </button>
        </form>
    </div>
@endsection