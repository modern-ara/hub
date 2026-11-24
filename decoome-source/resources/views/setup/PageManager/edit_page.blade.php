@extends('layout')
@section('dashboard_content')
    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
        <link href="/assets/css/quill.snow.css?v={{\App\Helpers\Configs::get('ASSETS_VERSION')}}" rel="stylesheet"/>
        <script src="/assets/js/quill.js?v={{\App\Helpers\Configs::get('ASSETS_VERSION')}}"></script>

        <style>
            .ql-picker-label svg {
                margin-right: -20px;
            }

            .ql-editor,
            .ql-editor * {
                text-align: right;
                direction: rtl;
            }

            #seo_content {
                display: none !important;
            }

        </style>

        <a class="p-2 rounded-lg font-medium text-neutral-500 bg-slate-500/15 px-4 mb-2 inline-block duration-200 w-fit items-center hover:bg-slate-500/25"
           href="{{ route('pageManager') }}">
            <svg class="size-4 inline-block me-2" viewBox="0 0 17 17" version="1.1" xmlns="http://www.w3.org/2000/svg"
                 fill="CurrentColor">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <path d="M13.207 8.472l-7.854 7.854-0.707-0.707 7.146-7.146-7.146-7.148 0.707-0.707 7.854 7.854z"
                          fill="CurrentColor"></path>
                </g>
            </svg>
            @lang('ui.back')
        </a>

        <form id="editForm" method="post">
            @csrf
            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">@lang('settings.page_name')</span></label>
                @error('name') <span
                    class="text-sm text-rose-500 w-full mb-2 block bg-rose-200 dark:bg-slate-700 p-2 rounded-md">{{ $message }}</span> @enderror
                <input name="name" type="text"
                       value="{{ $page->name }}"
                       placeholder="@lang('settings.page_name')"
                       class="w-full bg-white border-slate-300 dark:border-0 input input-bordered dark:bg-gray-800 dark:text-white">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">@lang('settings.page_slug_english')</span></label>
                @error('slug') <span
                    class="text-sm text-rose-500 w-full mb-2 block bg-rose-200 dark:bg-slate-700 p-2 rounded-md">{{ $message }}</span> @enderror
                <input value="{{ $page->slug }}" type="text"
                       name="slug"
                       placeholder="@lang('ui.slug')"
                       class="w-full bg-white border-slate-300 dark:border-0 input input-bordered dark:bg-gray-800 dark:text-white">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">@lang('settings.canonical_link_optional')</span></label>
                @error('canonical') <span
                    class="text-sm text-rose-500 w-full mb-2 block bg-rose-200 dark:bg-slate-700 p-2 rounded-md">{{ $message }}</span> @enderror
                <input value="{{ $page->canonical }}" type="text"
                       name="canonical"
                       style="direction: ltr"
                       placeholder="@lang('ui.canonical')"
                       class="w-full bg-white border-slate-300 dark:border-0 input input-bordered dark:bg-gray-800 dark:text-white">
            </div>

            {{--
            <div class="w-full form-control">
                <label for="icon" class="label"><span class="dark:text-white label-text">@lang('settings.icon')</span></label>
                <span class="bg-slate-100 dark:bg-gray-800 p-2 rounded-lg text-sm my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('settings.icon_from_svgrepo')</span>
                <textarea wire:model="icon" style="height: 250px" id="icon"
                          class="bg-white border-slate-300 textarea textarea-bordered dark:border-0 dark:bg-gray-800 dark:text-white"
                          placeholder="icon"></textarea>
            </div>
            --}}

            <hr class="mt-8 mb-4 dark:border-slate-700 border-slate-300 w-full mx-auto">

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">@lang('settings.seo_title')</span></label>
                @error('seo_title') <span
                    class="text-sm text-rose-500 w-full mb-2 block bg-rose-200 dark:bg-slate-700 p-2 rounded-md">{{ $message }}</span> @enderror
                <input name="seo_title" type="text"
                       value="{{ $page->seo_title }}"
                       placeholder="seo_title"
                       class="w-full bg-white border-slate-300 dark:border-0 input input-bordered dark:bg-gray-800 dark:text-white">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">@lang('settings.description')</span></label>
                @error('seo_description') <span
                    class="text-sm text-rose-500 w-full mb-2 block bg-rose-200 dark:bg-slate-700 p-2 rounded-md">{{ $message }}</span> @enderror
                <input name="seo_description" type="text"
                       value="{{ $page->seo_description }}"
                       placeholder="seo_description"
                       class="w-full bg-white border-slate-300 dark:border-0 input input-bordered dark:bg-gray-800 dark:text-white">
            </div>

            <textarea id="seo_content" name="seo_content"
                      value="{{ $page->seo_content }}"
                      type="text"
                      style="direction: rtl ; height: 200px"
                      class="w-full bg-white border-slate-300 dark:border-0 input input-bordered dark:bg-gray-800 dark:text-white text-left">{{ $page->seo_content }}</textarea>


            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('ui.content')</span></label>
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

            <div id="editor" class="bg-slate-100 dark:bg-gray-800">
                {!! $page->seo_content !!}
            </div>

            <script>

                const quill = new Quill('#editor', {
                    theme: 'snow',
                    modules: {
                        clipboard: {
                            matchVisual: false
                        },
                        toolbar: {
                            container: '#guideToolbar',
                            handlers: {
                                image: imageHandler
                            }
                        }
                    },
                });


                if (typeof (quill) !== 'object') {
                    location.reload();
                }

                function imageHandler() {
                    var range = this.quill.getSelection();
                    var value = prompt('@lang('ui.insert_image_url')');
                    if (value) {
                        this.quill.insertEmbed(range.index, 'image', value, Quill.sources.USER);
                    }
                }

                function changeContent() {
                    var delta = quill.getContents();
                    document.getElementById("seo_content").value = quill.root.innerHTML;
                    document.getElementById("seo_content").dispatchEvent(new Event('input'));
                }

            </script>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">@lang('settings.custom_html_code')</span></label>
                @error('html') <span
                    class="text-sm text-rose-500 w-full mb-2 block bg-rose-200 dark:bg-slate-700 p-2 rounded-md">{{ $message }}</span> @enderror
                <textarea id="html" name="html"
                          value="{{ $page->html ?? null }}"
                          type="text"
                          style="direction: ltr ; height: 200px"
                          class="w-full bg-white border-slate-300 dark:border-0 input input-bordered dark:bg-gray-800 dark:text-white text-left">{{ $page->html }}</textarea>
            </div>

            <button type="submit" onclick="changeContent()"
                    class="text-white mt-2 me-2 ms-auto bg-blue-500 dark:bg-blue-800 px-3 py-2 rounded w-full">@lang('settings.edit')
            </button>
        </form>
    </div>
@endsection