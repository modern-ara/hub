{{--
@extends('layout')
@section('dashboard_content')
    <div class="w-full sm:p-0 rounded-2xl">
        <div class="flex flex-row items-center ">
            <div class="flex-1 block max-w-xl p-4 mx-auto bg-white dark:bg-slate-900 rounded-2xl">
                <form action="" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="w-full form-control mb-4">
                        <label class="label"><span class="dark:text-white label-text">عنوان مطلب</span></label>
                        <input id="title" name="title" value="{{ old('title') }}" type="text" placeholder="عنوان مطلب"
                               class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200" />
                        <div class="mt-1 text-left text-rose-500 dark:text-white text-sm" id="title_validation"></div>
                    </div>
                    <div class="w-full form-control mb-4">
                        <label class="label">
                            <span class="label-text dark:text-white">دسته بندی مورد نظر را انتخاب نمایید</span>
                        </label>
                        <select id="main_category" name="category_id"
                                class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                            <option disabled selected>انتخاب کنید</option>
                        </select>
                    </div>
                    <div class="w-full form-control mb-4">
                        <label class="label"><span class="dark:text-white label-text">مبلغ ( اختیاری )</span></label>
                        <input id="price" name="price" value="{{ old('price') }}" type="tel" max="500000000000"
                               maxlength="12" placeholder="مبلغ آگهی را به تومان وارد نمایید"
                               class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200"
                               autocomplete="off" />
                        <div class="mt-1 text-left text-sm dark:text-white" id="pricelabel"></div>
                    </div>
                    <div class="w-full form-control">
                        <label class="label"><span class="dark:text-white label-text">توضیحات آگهی</span></label>
                        <textarea style="transition: all 1s ease-out;" id="description"  name="description"
                                  class="bg-slate-100 border-slate-300 textarea textarea-bordered dark:border-0 dark:bg-gray-800 dark:text-white"
                                  placeholder="توضیحات بهتر و طولانی تر باعث افزایش بازدید آگهی شما خواهد شد">{{ old('description') }}</textarea>
                    </div>

                    <div class="w-full form-control mt-4 ">
                        <div class="bg-blue-50 text-blue-500 border-blue-500 border-solid bordered border p-2 rounded-lg dark:bg-blue-800 dark:text-white">
                            <p>اگر تولید کننده و تامین کننده محصولی هستید یا خدماتی ارائه می‌دهید می‌توانید آگهی خود را به صورت دائمی ثبت نمایید<br>در آگهی دائمی قیمت کالا یا خدمت به مشتریان نمایش داده نمی‌شود ! و آگهی شما به صورت خودکار حذف نخواهد شد</p>
                        </div>
                    </div>

                    <div class="w-full form-control mb-4">
                        <label class="label">
                            <span class="label-text dark:text-white">نوع آگهی</span>
                        </label>
                        <label for="ad_type"></label><select id="ad_type" name="ad_type"
                                                             class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                            <option value="normal">آگهی عادی</option>
                            <option value="permanent" @if(old('ad_type') == 'permanent') {{ 'selected' }} @endif>آگهی دائمی</option>
                        </select>
                    </div>

                    @if(auth()->user()->is_admin())
                        <div class="border-dashed border-yellow-500 border-2 p-2 rounded">
                            امکانات مدیر سایت
                            <hr class="mt-2">
                            <div class="w-full form-control mb-4">
                                <label class="label"><span class="dark:text-white label-text ">شماره موبایل</span></label>
                                <input id="phone" name="phone" value="{{ old('phone') ?? auth()->user()->phone }}" type="tel"
                                       maxlength="11" placeholder="شماره کاربر را وارد نمایید"
                                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200"
                                       autocomplete="off" />
                            </div>
                        </div>
                    @endif
                    <button type="submit" class="px-3 py-2 mt-2 me-2 ms-auto text-white w-full bg-blue-500 dark:bg-blue-800 rounded-lg">مرحله بعدی</button>
                </form>
            </div>
        </div>
    </div>
@endsection
--}}