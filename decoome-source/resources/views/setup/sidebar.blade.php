@extends('layout')
@section('dashboard_content')
    <link href="/assets/css/quill.snow.css"
          rel="stylesheet"/>
    <script src="/assets/js/quill.js"></script>
    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto" x-data="{show_about_us:true}">
        <form action="{{ route('update_configs') }}" method="post">
            @csrf

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">نمایش بازدید‌ها در سایدبار</span></label>
                <select id="show_stats_in_sidebar" name="show_stats_in_sidebar"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('show_stats_in_sidebar' , 0) == '0') selected
                            @endif value="0">غیر فعال
                    </option>
                    <option @if(\App\Helpers\Configs::get('show_stats_in_sidebar' , 0) != '0') selected
                            @endif value="1">فعال
                    </option>
                </select>
            </div>

            @if(!\App\Helpers\Configs::get('Wholesale_module' , 0))
                <div class="w-full form-control mb-8">
                    <label class="label"><span
                            class="dark:text-white label-text">نمایش دسته بندی‌ها در ساید بار</span></label>
                    <select id="categories_in_side_bar" name="categories_in_side_bar"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                        <option @if(\App\Helpers\Configs::get('categories_in_side_bar' , 0) != '0') selected
                                @endif value="1">نمایش
                        </option>
                        <option @if(\App\Helpers\Configs::get('categories_in_side_bar' , 0) == '0') selected
                                @endif value="0">مخفی
                        </option>
                    </select>
                </div>
            @endif

            <div class="w-full form-control mb-8">
                <label class="label"><span class="dark:text-white label-text">نمایش شرایط و قوانین</span></label>
                <select id="show_terms_in_sidebar" name="show_terms_in_sidebar"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('show_terms_in_sidebar' , 1) != '0') selected
                            @endif value="1">نمایش
                    </option>
                    <option @if(\App\Helpers\Configs::get('show_terms_in_sidebar' , 1) == '0') selected
                            @endif value="0">مخفی
                    </option>
                </select>
            </div>

            <div class="w-full form-control mb-8">
                <label class="label"><span class="dark:text-white label-text">نمایش صفحه راهنما</span></label>
                <select id="show_guide_is_sidebar" name="show_guide_is_sidebar"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('show_guide_is_sidebar' , 0) != '0') selected
                            @endif value="1">نمایش
                    </option>
                    <option @if(\App\Helpers\Configs::get('show_guide_is_sidebar' , 0) == '0') selected
                            @endif value="0">مخفی
                    </option>
                </select>
            </div>

            <div class="w-full form-control mb-8">
                <label class="label"><span class="dark:text-white label-text">نمایش تماس با ما</span></label>
                <select id="show_contact_us_in_sidebar" name="show_contact_us_in_sidebar"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('show_contact_us_in_sidebar' , 1) != '0') selected
                            @endif value="1">نمایش
                    </option>
                    <option @if(\App\Helpers\Configs::get('show_contact_us_in_sidebar' , 0) == '0') selected
                            @endif value="0">مخفی
                    </option>
                </select>
            </div>

            <div class="w-full form-control mb-8">
                <label class="label"><span class="dark:text-white label-text">نمایش درباره ما</span></label>
                <select x-model="show_about_us" id="show_about_us_in_sidebar" name="show_about_us_in_sidebar"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('show_about_us_in_sidebar' , 1) != '0') selected
                            @endif value="1">نمایش
                    </option>
                    <option @if(\App\Helpers\Configs::get('show_about_us_in_sidebar' , 0) == '0') selected
                            @endif value="0">مخفی
                    </option>
                </select>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">متن صفحه راهنما</span></label>
                <textarea id="guide" name="guide"
                          class="w-full h-72 bg-white border-slate-300 dark:border-0 input input-bordered dark:bg-gray-800 dark:text-white hidden"
                          placeholder="راهنما">{{ App\Helpers\Configs::get('guide') }}</textarea>
            </div>


            <div id="guideToolbar">
  <span class="ql-formats">
    <select class="ql-font"></select>
    <select class="ql-size"></select>
  </span>

                <span class="ql-formats">
      <select class="ql-font"></select>
      <select class="ql-header">
        <option value="1">Heading 1</option>
        <option value="2">Heading 2</option>
        <option value="3">Heading 3</option>
        <option value="4">Heading 4</option>
        <option value="5">Heading 5</option>
        <option value="6">Heading 6</option>
        <option value="">Normal</option>
      </select>
    </span>

                <span class="ql-formats">
    <button class="ql-bold"></button>
    <button class="ql-italic"></button>
    <button class="ql-underline"></button>
    <button class="ql-strike"></button>
  </span>
                <span class="ql-formats">
    <select class="ql-color"></select>
    <select class="ql-background"></select>
  </span>
                <span class="ql-formats">
    <button class="ql-script" value="sub"></button>
    <button class="ql-script" value="super"></button>
  </span>
                <span class="ql-formats">


    <button class="ql-blockquote"></button>
    <button class="ql-code-block"></button>
  </span>
                <span class="ql-formats">
    <button class="ql-list" value="ordered"></button>
    <button class="ql-list" value="bullet"></button>
    <button class="ql-indent" value="-1"></button>
    <button class="ql-indent" value="+1"></button>
  </span>
                <span class="ql-formats">
    <button class="ql-direction" value="rtl"></button>
    <select class="ql-align"></select>
  </span>
                <span class="ql-formats">
    <button class="ql-link"></button>
    <button class="ql-image"></button>
    <button class="ql-video"></button>
  </span>
                <span class="ql-formats">
    <button class="ql-clean"></button>
  </span>
            </div>
            <div id="editor_guide" class="bg-slate-100 dark:bg-gray-800">
                {!! \App\Helpers\Configs::get('guide') !!}
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">متن صفحه شرایط و قوانین</span></label>
                <textarea id="terms" name="terms"
                          class="w-full h-72 bg-white border-slate-300 dark:border-0 input input-bordered dark:bg-gray-800 dark:text-white hidden"
                          placeholder="@lang('ui.terms')">{{ App\Helpers\Configs::get('terms') }}</textarea>
            </div>


            <div id="termsToolbar">
  <span class="ql-formats">
    <select class="ql-font"></select>
    <select class="ql-size"></select>
  </span>

                <span class="ql-formats">
      <select class="ql-font"></select>
      <select class="ql-header">
        <option value="1">Heading 1</option>
        <option value="2">Heading 2</option>
        <option value="3">Heading 3</option>
        <option value="4">Heading 4</option>
        <option value="5">Heading 5</option>
        <option value="6">Heading 6</option>
        <option value="">Normal</option>
      </select>
    </span>

                <span class="ql-formats">
    <button class="ql-bold"></button>
    <button class="ql-italic"></button>
    <button class="ql-underline"></button>
    <button class="ql-strike"></button>
  </span>
                <span class="ql-formats">
    <select class="ql-color"></select>
    <select class="ql-background"></select>
  </span>
                <span class="ql-formats">
    <button class="ql-script" value="sub"></button>
    <button class="ql-script" value="super"></button>
  </span>
                <span class="ql-formats">

    <button class="ql-blockquote"></button>
    <button class="ql-code-block"></button>
  </span>
                <span class="ql-formats">
    <button class="ql-list" value="ordered"></button>
    <button class="ql-list" value="bullet"></button>
    <button class="ql-indent" value="-1"></button>
    <button class="ql-indent" value="+1"></button>
  </span>
                <span class="ql-formats">
    <button class="ql-direction" value="rtl"></button>
    <select class="ql-align"></select>
  </span>
                <span class="ql-formats">
    <button class="ql-link"></button>
    <button class="ql-image"></button>
    <button class="ql-video"></button>
  </span>
                <span class="ql-formats">
    <button class="ql-clean"></button>
  </span>
            </div>
            <div id="editor_terms" class="bg-slate-100 dark:bg-gray-800">
                {!! \App\Helpers\Configs::get('terms') !!}
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">متن تماس با ما</span></label>
                <textarea id="contact_us" name="contact_us"
                          class="w-full h-72 bg-white border-slate-300 dark:border-0 input input-bordered dark:bg-gray-800 dark:text-white hidden"
                          placeholder="تماس با ما">{{ App\Helpers\Configs::get('contact_us') }}</textarea>
            </div>

            <div id="contact_usToolbar">
  <span class="ql-formats">
    <select class="ql-font"></select>
    <select class="ql-size"></select>
  </span>

                <span class="ql-formats">
      <select class="ql-font"></select>
      <select class="ql-header">
        <option value="1">Heading 1</option>
        <option value="2">Heading 2</option>
        <option value="3">Heading 3</option>
        <option value="4">Heading 4</option>
        <option value="5">Heading 5</option>
        <option value="6">Heading 6</option>
        <option value="">Normal</option>
      </select>
    </span>

                <span class="ql-formats">
    <button class="ql-bold"></button>
    <button class="ql-italic"></button>
    <button class="ql-underline"></button>
    <button class="ql-strike"></button>
  </span>
                <span class="ql-formats">
    <select class="ql-color"></select>
    <select class="ql-background"></select>
  </span>
                <span class="ql-formats">
    <button class="ql-script" value="sub"></button>
    <button class="ql-script" value="super"></button>
  </span>
                <span class="ql-formats">


    <button class="ql-blockquote"></button>
    <button class="ql-code-block"></button>
  </span>
                <span class="ql-formats">
    <button class="ql-list" value="ordered"></button>
    <button class="ql-list" value="bullet"></button>
    <button class="ql-indent" value="-1"></button>
    <button class="ql-indent" value="+1"></button>
  </span>
                <span class="ql-formats">
    <button class="ql-direction" value="rtl"></button>
    <select class="ql-align"></select>
  </span>
                <span class="ql-formats">
    <button class="ql-link"></button>
    <button class="ql-image"></button>
    <button class="ql-video"></button>
  </span>
                <span class="ql-formats">
    <button class="ql-clean"></button>
  </span>
            </div>
            <div id="editor_contact_us" class="bg-slate-100 dark:bg-gray-800">
                {!! \App\Helpers\Configs::get('contact_us') !!}
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">متن درباره ما</span></label>
                <textarea id="about_us" name="about_us"
                          class="w-full h-72 bg-white border-slate-300 dark:border-0 input input-bordered dark:bg-gray-800 dark:text-white hidden"
                          placeholder="درباره ما">{{ App\Helpers\Configs::get('about_us') }}</textarea>
            </div>

            <div id="about_usToolbar">
  <span class="ql-formats">
    <select class="ql-font"></select>
    <select class="ql-size"></select>
  </span>

                <span class="ql-formats">
      <select class="ql-font"></select>
      <select class="ql-header">
        <option value="1">Heading 1</option>
        <option value="2">Heading 2</option>
        <option value="3">Heading 3</option>
        <option value="4">Heading 4</option>
        <option value="5">Heading 5</option>
        <option value="6">Heading 6</option>
        <option value="">Normal</option>
      </select>
    </span>

                <span class="ql-formats">
    <button class="ql-bold"></button>
    <button class="ql-italic"></button>
    <button class="ql-underline"></button>
    <button class="ql-strike"></button>
  </span>
                <span class="ql-formats">
    <select class="ql-color"></select>
    <select class="ql-background"></select>
  </span>
                <span class="ql-formats">
    <button class="ql-script" value="sub"></button>
    <button class="ql-script" value="super"></button>
  </span>
                <span class="ql-formats">


    <button class="ql-blockquote"></button>
    <button class="ql-code-block"></button>
  </span>
                <span class="ql-formats">
    <button class="ql-list" value="ordered"></button>
    <button class="ql-list" value="bullet"></button>
    <button class="ql-indent" value="-1"></button>
    <button class="ql-indent" value="+1"></button>
  </span>
                <span class="ql-formats">
    <button class="ql-direction" value="rtl"></button>
    <select class="ql-align"></select>
  </span>
                <span class="ql-formats">
    <button class="ql-link"></button>
    <button class="ql-image"></button>
    <button class="ql-video"></button>
  </span>
                <span class="ql-formats">
    <button class="ql-clean"></button>
  </span>
            </div>
            <div id="editor_about_us" class="bg-slate-100 dark:bg-gray-800">
                {!! \App\Helpers\Configs::get('about_us') !!}
            </div>

            <button type="submit" onclick="changeContent()"
                    class="px-3 py-2 mt-2 ms-auto text-white w-full bg-blue-500 rounded-lg  dark:bg-blue-800">@lang('ui.apply_changes')
                <svg class="size-6 inline-block ms-2" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path
                            d="M15 22.75H9C3.57 22.75 1.25 20.43 1.25 15V9C1.25 3.57 3.57 1.25 9 1.25H15C20.43 1.25 22.75 3.57 22.75 9V15C22.75 20.43 20.43 22.75 15 22.75ZM9 2.75C4.39 2.75 2.75 4.39 2.75 9V15C2.75 19.61 4.39 21.25 9 21.25H15C19.61 21.25 21.25 19.61 21.25 15V9C21.25 4.39 19.61 2.75 15 2.75H9Z"
                            fill="CurrentColor"></path>
                        <path
                            d="M10.5795 15.5801C10.3795 15.5801 10.1895 15.5001 10.0495 15.3601L7.21945 12.5301C6.92945 12.2401 6.92945 11.7601 7.21945 11.4701C7.50945 11.1801 7.98945 11.1801 8.27945 11.4701L10.5795 13.7701L15.7195 8.6301C16.0095 8.3401 16.4895 8.3401 16.7795 8.6301C17.0695 8.9201 17.0695 9.4001 16.7795 9.6901L11.1095 15.3601C10.9695 15.5001 10.7795 15.5801 10.5795 15.5801Z"
                            fill="CurrentColor"></path>
                    </g>
                </svg>
            </button>
        </form>


        <script>
            const terms = new Quill('#editor_terms', {
                theme: 'snow',
                modules: {
                    toolbar: {
                        container: '#termsToolbar',
                        handlers: {
                            image: imageHandler
                        }
                    }
                },
            });

            const contact_us = new Quill('#editor_contact_us', {
                theme: 'snow',
                modules: {
                    toolbar: {
                        container: '#contact_usToolbar',
                        handlers: {
                            image: imageHandler
                        }
                    }
                },
            });

            const about_us = new Quill('#editor_about_us', {
                theme: 'snow',
                modules: {
                    toolbar: {
                        container: '#about_usToolbar',
                        handlers: {
                            image: imageHandler
                        }
                    }
                },
            });

            const guide = new Quill('#editor_guide', {
                theme: 'snow',
                modules: {
                    toolbar: {
                        container: '#guideToolbar',
                        handlers: {
                            image: imageHandler
                        }
                    }
                },
            });

            function changeContent() {
                //var terms_data = terms.getContents();
                //var contact_us_data = contact_us.getContents();
                //var about_us_data = about_us.getContents();
                document.getElementById("terms").textContent = terms.root.innerHTML;
                document.getElementById("about_us").textContent = about_us.root.innerHTML;
                document.getElementById("contact_us").textContent = contact_us.root.innerHTML;
                document.getElementById("guide").textContent = guide.root.innerHTML;
            }

            function imageHandler() {
                var range = this.quill.getSelection();
                var value = prompt('@lang('ui.insert_image_url')');
                if (value) {
                    this.quill.insertEmbed(range.index, 'image', value, Quill.sources.USER);
                }
            }

        </script>

    </div>
@endsection
