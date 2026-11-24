<div x-data="{ type: 'text' , name:'' }">

    <script src="/assets/js/num2persian-min.js?v={{\App\Helpers\Configs::get('ASSETS_VERSION')}}"></script>
    <script
        type="text/javascript"
        src="/assets/js/jalalidatepicker.min.js"
    ></script>

    <link
        rel="stylesheet"
        href="/assets/css/jalalidatepicker.min.css"
    />

    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
        <p class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
            @lang('forms.custom_field_warning')
        </p>

        <h2>@lang('forms.create_custom_field_for_category')
            <span class="font-semibold">{{ $category->name }}</span>
        </h2>

        <div class="gap-2 flex flex-col md:flex-row">
            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('forms.field_name_label')</span></label>
                <input required wire:model="field_name" id="field_name" name="field_name" value="" type="text"
                       placeholder="@lang('forms.field_name_placeholder')"
                       x-model="name"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                <div>@error('field_name') {{ $message }} @enderror</div>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('forms.field_id_label')</span></label>
                <input required wire:model="field_id" id="slug" name="field_id" value="" type="text"
                       placeholder="@lang('forms.field_name_placeholder')"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                <div>@error('field_id') {{ $message }} @enderror</div>
            </div>
        </div>

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">متن راهنما</span></label>
            <textarea wire:model="help_text" id="help_text" name="help_text"
                      class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs border-slate-200"
                      rows="3"
                      placeholder="متن راهنمای نمایش داده شده به کاربر برای این فیلد"></textarea>
            <span
                class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-xs font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
                این متن به عنوان راهنما در زیر برچسب فیلد نمایش داده می‌شود
            </span>
        </div>

        <div class="gap-2 flex flex-col md:flex-row">
            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('forms.field_type_label')</span></label>
                <select wire:model="field_type" id="field_type" name="field_type"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0"
                        x-model="type">
                    <option disabled value="notSelected" selected>@lang('ui.select')</option>
                    <option value="text">@lang('forms.text')</option>
                    <option value="textarea">@lang('forms.textarea')</option>
                    <option value="price">@lang('forms.price')</option>
                    <option value="number">@lang('forms.number')</option>
                    <option value="checkBox">@lang('forms.checkbox')</option>
                    <option value="twoSteps">@lang('forms.two_steps')</option>
                    <option value="iranMobile">@lang('forms.iran_mobile')</option>
                    <option value="iranLandline">@lang('forms.iran_landline')</option>
                    <option value="email">@lang('forms.email')</option>
                    <option value="url">@lang('forms.url')</option>
                    <option value="select">@lang('forms.select')</option>
                    <option value="multipleSelect">@lang('forms.multiple_select')</option>
                    <option value="feature">@lang('forms.feature')</option>
                    <option value="persianDate">@lang('forms.persian_date')</option>
                    <option value="pDateUNow">@lang('forms.persian_date_past')</option>
                    <option value="timeRange">@lang('forms.time_range')</option>
                </select>
            </div>


            <div class="w-full form-control mb-4"
                 x-show="type === 'text' || type === 'multipleSelect' || type === 'select' || type === 'textarea' || type === 'price' || type === 'number' || type === 'iranMobile' || type === 'iranLandline' || type === 'email' || type === 'url' || type === 'multipleSelect' || type === 'persianDate' || type === 'pDateUNow' || type === 'timeRange' || type === 'twoSteps'">
                <label class="label"><span class="dark:text-white label-text">@lang('forms.field_require_label')</span></label>
                <select wire:model="field_require" id="field_require" name="field_require"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option value="optional">@lang('forms.optional')</option>
                    <option value="required">@lang('forms.required')</option>
                </select>
            </div>
        </div>

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">@lang('forms.searchable')</span></label>
            <select wire:model="searchable" id="searchable"
                    class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                <option value="1">@lang('forms.searchable_enabled')</option>
                <option value="0">@lang('forms.searchable_disabled')</option>
            </select>
            <span
                class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-xs font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
                @lang('forms.searchable_hint')
            </span>
        </div>

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">فیلد مدیریتی</span></label>
            <select wire:model="admin_only" id="admin_only"
                    class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                <option value="0">غیرفعال</option>
                <option value="1">فعال</option>
            </select>
            <span
                class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-xs font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
                اگر این گزینه را فعال کنید، این فیلد مخصوص مدیر می‌شود و فقط مدیر اجازه ویرایش این فیلد را دارد.
            </span>
        </div>

        <div x-show="type === 'twoSteps'" style="display: none" class="gap-2">
            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">@lang('forms.list_label')</span></label>
                <select wire:model="list_id"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option value="">@lang('forms.select_option_dash')</option>
                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}">{{ $brand->name }} ({{ $brand->id }})</option>
                    @endforeach
                </select>
            </div>

            <a target="_blank" href="{{ route('settings.fields.models') }}"
               class="bg-blue-500 text-white p-2 w-full block text-center rounded-lg">
                @lang('forms.manage_lists')
            </a>
        </div>


        <div class="w-full form-control" x-show="type === 'feature'">
            <label for="icon" class="label"><span
                    class="dark:text-white label-text">@lang('forms.icon_label')</span></label>
            <span
                class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('forms.icon_description') <a
                    href="https://www.svgrepo.com"
                    target="_blank">SVG REPO</a> @lang('forms.select_from_svg_repo')</span>
            <textarea wire:model="icon" style="height: 250px" id="icon"
                      class="bg-slate-100 border-slate-300 textarea textarea-bordered dark:border-0 dark:bg-gray-800 dark:text-white"
                      placeholder="icon"></textarea>
        </div>


        <div class="gap-2 flex flex-col md:flex-row">
            <div x-show="type === 'number'" class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('forms.maximum_label')</span></label>
                <input wire:model="field_max_digits" id="field_max_digits" name="field_max_digits" type="number"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8"
                       autocomplete="off">
            </div>

            <div x-show="type === 'number'" class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('forms.minimum_label')</span></label>
                <input wire:model="field_min_characters" id="field_min_characters" name="field_min_characters"
                       type="number"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8"
                       autocomplete="off">
            </div>

            <div x-show="type === 'text' || type === 'textarea'" class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('forms.character_limit_label')</span></label>
                <input wire:model="field_max_characters" id="field_max_characters" name="field_max_characters"
                       max="256"
                       type="number"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8"
                       autocomplete="off">
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('forms.default_256_characters')</span>
            </div>

            <div x-show="type === 'text' || type === 'textarea'" class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('forms.minimum_characters_label')</span></label>
                <input wire:model="field_min_characters" id="field_min_characters" name="field_max_characters"
                       max="256"
                       type="number"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8"
                       autocomplete="off">
            </div>
        </div>

        <div x-show="type === 'select' || type === 'multipleSelect'" class="w-full form-control">
            <label for="field_options" class="label"><span
                    class="dark:text-white label-text">@lang('forms.options_label')</span></label>
            <span
                class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('forms.options_description')</span>
            <textarea wire:model="field_options" style="height: 250px" id="field_options"
                      class="bg-slate-100 border-slate-300 textarea textarea-bordered dark:border-0 dark:bg-gray-800 dark:text-white"
                      placeholder="Options Here"></textarea>
        </div>

        <div x-show="type === 'number'" class="w-full form-control mb-4">
            <label class="label"><span
                    class="dark:text-white label-text">@lang('forms.suffix_example')</span></label>
            <input wire:model="suffix" id="suffix" name="suffix" max="256" type="text"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8"
                   autocomplete="off">
        </div>

        <div x-show="type === 'iranLandline'" class="w-full form-control mb-4 text-blue-500">
            @lang('forms.iran_landline_guide')
        </div>

        <div x-show="type === 'iranMobile'" class="w-full form-control mb-4 text-blue-500">
            @lang('forms.iran_mobile_guide')
        </div>

        @include('listing::livewire.settings.fields.partials.conditional-logic')

        <div x-show="name !== '' && type !== 'notSelected'">
            <h2 class="select-multiple font-semibold mb-2 mt-2">
                @lang('forms.preview_appearance_label') :
            </h2>
            <div class="border-2 border-blue-300 p-2 rounded-lg py-12">
                <div class="container mx-auto w-full lg:max-w-[70%] xl:max-w-[40%]">

                    {{-- START --}}

                    <div
                        x-show="type === 'text' || type === 'url' || type === 'email' || type === 'iranLandline' || type === 'iranMobile' || type === 'text'">
                        <label class="label">
                            <span x-text="name" class="label-text dark:text-white"></span>
                        </label>
                        <input type="text" placeholder="{{ $field_name }}"
                               class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200"
                               autocomplete="off"/>
                    </div>

                    <div
                        x-show="type === 'textarea'">
                        <label class="label">
                            <span x-text="name" class="label-text dark:text-white"></span>
                        </label>
                        <textarea style="min-height: 200px"
                                  type="text"
                                  class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200"></textarea>
                    </div>

                    <div x-show="type === 'number'">
                        <label class="label">
                            <span x-text="name" class="label-text dark:text-white"></span>
                        </label>
                        <input type="tel" placeholder="{{ $field_name }}"
                               class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200"
                               autocomplete="off"/>
                    </div>


                    <div x-show="type === 'price'">
                        <label class="label">
                            <span x-text="name" class="label-text dark:text-white"></span>
                        </label>
                        <input
                            id="sample_price_field"
                            value="5000000" type="tel"
                            placeholder="{{ $field_name }}"
                            class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200"
                            autocomplete="off"/>
                        <div class="text-left text-sm text-neutral-500 dark:text-neutral-300 mt-2"
                             id="price_label">
                            @lang('forms.five_million_toman')
                        </div>

                        <script>
                            document.getElementById('sample_price_field').onkeyup = function () {
                                if (document.getElementById('sample_price_field').value !== '') {
                                    document.getElementById('price_label').textContent = (document.getElementById('sample_price_field').value.num2persian()) +
                                        ' @lang("forms.toman_currency")';
                                    document.getElementById('price_label').style.display = 'block';
                                } else {
                                    document.getElementById('price_label').style.display = 'none';
                                }
                            };
                        </script>
                    </div>

                    <div x-show="type === 'checkBox'">
                        <div
                            class="border-2 dark:border-slate-700 border-slate-300 dark:bg-gray-800 rounded-lg flex flex-row">
                            <label
                                class="inline-flex items-center cursor-pointer w-full flex-1 me-auto justify-between px-2 md:px-4 lg:px-6 py-3">
                                <span x-text="name"
                                      class="ms-3 text-sm font-medium text-neutral-900 dark:text-neutral-300 me-4"></span>
                                <input type="checkbox" value="true"
                                       class="sr-only peer ms-auto">
                                <div
                                    class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                            </label>
                        </div>
                    </div>

                    <div x-show="type === 'select'">
                        <div class="w-full">
                            <label class="label">
                                <span x-text="name" class="label-text dark:text-white"></span>
                            </label>
                            <select
                                class="bg-slate-100 dark:border-slate-700 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0 w-full">
                                <option disabled>@lang('forms.select_option_dash')
                                </option>
                                <option value="">@lang('forms.option_number') 1</option>
                                <option value="">@lang('forms.option_number') 2</option>
                                <option value="">@lang('forms.option_number') 3</option>
                            </select>
                        </div>
                    </div>

                    <div x-show="type === 'twoSteps'">
                        <label class="label">
                            <span x-text="name" class="label-text dark:text-white"></span>
                        </label>
                        <input type="text" placeholder="@lang('forms.select_option_dash')"
                               class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200"
                               autocomplete="off"
                               readonly/>
                    </div>

                    <div x-show="type === 'feature'">
                        <div
                            class="border-2 dark:border-slate-700 border-slate-300 dark:bg-gray-800 rounded-lg flex flex-row">
                            <label
                                class="inline-flex items-center cursor-pointer w-full flex-1 me-auto justify-between px-2 md:px-4 lg:px-6 py-3">
                                <span
                                    class="ms-3 text-sm font-medium text-neutral-900 dark:text-neutral-300 me-4 flex flex-row items-center align-middle">
                                    <svg class="inline size-6 me-2 opacity-70" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier"
                                                                               stroke-width="0"></g><g
                                            id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                            stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path
                                                fill-rule="evenodd" clip-rule="evenodd"
                                                d="M11.9627 1.25H12.0373C13.1272 1.24999 13.9973 1.24999 14.6973 1.31505C15.4163 1.38189 16.0299 1.52229 16.5822 1.84933C17.2442 2.24135 17.7916 2.80379 18.1713 3.47825C18.4866 4.03833 18.6221 4.66002 18.6868 5.39256C18.75 6.10791 18.75 6.99812 18.75 8.11816V8.49849C19.0975 8.33917 19.4836 8.25 19.8948 8.25C21.5165 8.25 22.75 9.63751 22.75 11.2456V15.8571C22.75 15.8924 22.75 15.9272 22.75 15.9616C22.7502 16.924 22.7503 17.5289 22.6394 18.047C22.3 19.6331 21.2115 20.9345 19.75 21.4787V22C19.75 22.4142 19.4142 22.75 19 22.75C18.5858 22.75 18.25 22.4142 18.25 22V21.7416C17.9717 21.7502 17.6569 21.7501 17.2898 21.75C17.2532 21.75 17.2162 21.75 17.1786 21.75H6.82145C6.78387 21.75 6.74682 21.75 6.71029 21.75C5.82825 21.7502 5.24814 21.7503 4.75002 21.6313V22C4.75002 22.4142 4.41423 22.75 4.00002 22.75C3.58581 22.75 3.25002 22.4142 3.25002 22V21C3.25002 20.9837 3.25054 20.9675 3.25157 20.9514C2.30161 20.2819 1.61716 19.2458 1.36064 18.047C1.24979 17.5289 1.24987 16.924 1.25001 15.9616C1.25001 15.9272 1.25002 15.8924 1.25002 15.8571V11.2456C1.25002 9.63751 2.4835 8.25 4.10528 8.25C4.5164 8.25 4.90257 8.33917 5.25002 8.49849V8.11813C5.25001 6.99811 5.25001 6.1079 5.31322 5.39256C5.37795 4.66002 5.51348 4.03833 5.82876 3.47825C6.20843 2.80379 6.75585 2.24135 7.41788 1.84933C7.97018 1.52229 8.58371 1.38189 9.30272 1.31505C10.0027 1.24999 10.8728 1.24999 11.9627 1.25ZM6.70123 10C6.86835 10.3828 6.96055 10.806 6.96055 11.2456V15.5833H17.0395V11.2456C17.0395 10.806 17.1317 10.3828 17.2988 10H17.25V8.15385C17.25 6.99009 17.2493 6.16617 17.1926 5.5246C17.1368 4.89264 17.0312 4.51078 16.8641 4.21406C16.6119 3.76591 16.2504 3.39613 15.8179 3.14002C15.5348 2.97239 15.1699 2.86545 14.5585 2.80862C13.9361 2.75076 13.1357 2.75 12 2.75C10.8643 2.75 10.064 2.75076 9.44155 2.80862C8.83017 2.86545 8.46525 2.97239 8.18216 3.14002C7.74965 3.39613 7.38816 3.76592 7.13589 4.21406C6.96886 4.51078 6.86324 4.89264 6.8074 5.5246C6.7507 6.16617 6.75002 6.99009 6.75002 8.15385V10H6.70123ZM4.10528 9.75C3.40165 9.75 2.75002 10.3733 2.75002 11.2456V15.8571C2.75002 16.9583 2.75421 17.3909 2.82744 17.7332C3.09231 18.971 3.98894 19.9022 5.09298 20.171C5.39548 20.2446 5.78173 20.25 6.82145 20.25H17.1786C18.2183 20.25 18.6046 20.2446 18.9071 20.171C20.0111 19.9022 20.9077 18.971 21.1726 17.7332C21.2458 17.3909 21.25 16.9583 21.25 15.8571V11.2456C21.25 10.3733 20.5984 9.75 19.8948 9.75C19.1911 9.75 18.5395 10.3733 18.5395 11.2456V16.3333C18.5395 16.7475 18.2037 17.0833 17.7895 17.0833H6.21055C5.79633 17.0833 5.46055 16.7475 5.46055 16.3333V11.2456C5.46055 10.3733 4.80891 9.75 4.10528 9.75Z"
                                                fill="#1C274C"></path> </g></svg>
                                    <span x-text="name"></span>
                                </span>
                                <input type="checkbox"
                                       value="true"
                                       class="sr-only peer ms-auto">
                                <div
                                    class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                            </label>
                        </div>
                    </div>

                    <div x-show="type === 'multipleSelect'">
                        <div
                            class="border-2 dark:border-slate-700 border-slate-300 dark:bg-gray-800 rounded-lg flex flex-col">
                            <label class="label">
                                <span x-text="name" class="label-text dark:text-white ms-2 my-2 font-medium"></span>
                            </label>
                            <hr class="my-1 dark:border-slate-700 border-slate-200 opacity-20 mx-auto w-[95%]">
                            <label
                                class="inline-flex items-center cursor-pointer w-full flex-1 me-auto justify-between px-2 md:px-4 lg:px-6 py-3">
                                    <span
                                        class="ms-3 text-sm text-neutral-900 dark:text-neutral-300 me-4">@lang('forms.option_number') 1</span>
                                <input type="checkbox"
                                       value=""
                                       class="sr-only peer ms-auto">
                                <div
                                    class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                            </label>
                            <label
                                class="inline-flex items-center cursor-pointer w-full flex-1 me-auto justify-between px-2 md:px-4 lg:px-6 py-3">
                                    <span
                                        class="ms-3 text-sm text-neutral-900 dark:text-neutral-300 me-4">@lang('forms.option_number') 1</span>
                                <input type="checkbox"
                                       value=""
                                       class="sr-only peer ms-auto">
                                <div
                                    class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                            </label>
                            <label
                                class="inline-flex items-center cursor-pointer w-full flex-1 me-auto justify-between px-2 md:px-4 lg:px-6 py-3">
                                    <span
                                        class="ms-3 text-sm text-neutral-900 dark:text-neutral-300 me-4">@lang('forms.option_number') 1</span>
                                <input type="checkbox"
                                       value=""
                                       class="sr-only peer ms-auto">
                                <div
                                    class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                            </label>
                        </div>
                    </div>

                    <div x-show="type === 'persianDate' || type === 'pDateUNow'">
                        <label class="label">
                            <span x-text="name" class="label-text dark:text-white ms-2 my-2 font-medium"></span>
                        </label>
                        <input
                            value="{{ Verta(now())->format('Y/m/d') ?? null }}"
                            type="text"
                            class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200"
                            data-jdp
                            data-jdp-only-date
                            autocomplete="off"/>
                    </div>

                    <div x-show="type === 'timeRange'">
                        <label class="label">
                            <span x-text="name" class="label-text dark:text-white ms-2 my-2 font-medium"></span>
                        </label>
                        <div class="grid grid-cols-1 gap-2 md:grid-cols-2">
                            <div>
                                <label class="label">
                                    <span class="label-text dark:text-white">@lang('filters.from')</span>
                                </label>
                                <input
                                    type="time"
                                    class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200"
                                    autocomplete="off"/>
                            </div>
                            <div>
                                <label class="label">
                                    <span class="label-text dark:text-white">@lang('filters.to')</span>
                                </label>
                                <input
                                    type="time"
                                    class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200"
                                    autocomplete="off"/>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <button type="submit"
                    class="text-white mt-2 me-2 ms-auto bg-blue-500 dark:bg-blue-800 px-3 py-2 rounded w-full"
                    wire:click="add_field">@lang('forms.add_field_button')
            </button>
        </div>
    </div>
    <script>
        function renderDatepicker() {
            jalaliDatepicker.startWatch({
                minDate: "attr",
                maxDate: "attr",
                time: true,
            });
        }
    </script>

</div>
