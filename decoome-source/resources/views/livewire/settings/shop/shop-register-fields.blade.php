<div x-data="{ type: 'text' , name:'' }">
    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto" x-data="{ type: 'text' }">
        <script src="/assets/js/num2persian-min.js?v={{\App\Helpers\Configs::get('ASSETS_VERSION')}}"></script>
        <script
            type="text/javascript"
            src="/assets/js/jalalidatepicker.min.js"
        ></script>

        <link
            rel="stylesheet"
            href="/assets/css/jalalidatepicker.min.css"
        />

        <h2 class="font-semibold">
            @lang('settings.shop_registration_fields')
        </h2>
        <div class="bg-slate-100 dark:bg-gray-800">

        </div>

        @if(app()->environment() != 'demo')
            <p class="bg-rose-500 p-2 rounded-md text-sm text-white my-2">@lang('settings.field_edit_restriction_warning')</p>
        @endif

        <h2>@lang('settings.create_field_for_shop_registration')
            <span class="font-semibold"></span>
        </h2>

        <div class="gap-2 flex flex-col md:flex-row">
            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">@lang('forms.field_name')</span></label>
                <input required wire:model="field_name" id="field_name" name="field_name" value="" type="text"
                       placeholder="@lang('forms.field_name')"
                       x-model="name"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                <div>@error('field_name') {{ $message }} @enderror</div>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">@lang('forms.field_unique_id')</span></label>
                <input required wire:model="field_id" id="slug" name="field_id" value="" type="text"
                       placeholder="@lang('forms.field_name')"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                <div>@error('field_id') {{ $message }} @enderror</div>
            </div>
        </div>

        <div class="gap-2 flex flex-col md:flex-row">
            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">@lang('forms.field_type')</span></label>
                <select wire:model="field_type" id="field_type" name="field_type"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0"
                        x-model="type">
                    <option disabled value="notSelected" selected>@lang('ui.select')</option>
                    <option value="text">@lang('forms.text')</option>
                    <option value="price">@lang('ui.amount')</option>
                    <option value="number">@lang('forms.number')</option>
                    <option value="checkBox">@lang('forms.checkbox')</option>
                    <option value="iranMobile">@lang('forms.iran_mobile')</option>
                    <option value="iranLandline">@lang('forms.iran_landline')</option>
                    <option value="email">@lang('forms.email')</option>
                    <option value="url">@lang('ui.link')</option>
                    <option value="select">@lang('forms.single_select')</option>
                    <option value="multipleSelect">@lang('forms.multiple_select')</option>
                    <option value="feature">@lang('forms.feature')</option>
                    <option value="persianDate">@lang('forms.date_future')</option>
                    <option value="pDateUNow">@lang('forms.date_past')</option>
                    <option value="IRNationalCode">@lang('forms.iran_national_code')</option>
                </select>
            </div>
            <div class="w-full form-control mb-4"
                 x-show="type === 'text' || type === 'price' || type === 'number' || type === 'IrNationalCode' || type === 'iranMobile' || type === 'iranLandline' || type === 'email' || type === 'url' || type === 'multipleSelect' || type === 'persianDate'|| type === 'pDateUNow'">
                <label class="label"><span class="dark:text-white label-text">@lang('forms.required_field')</span></label>
                <select wire:model="field_require" id="field_require" name="field_require"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option value="optional">@lang('ui.optional')</option>
                    <option value="required">@lang('ui.required')</option>
                </select>
            </div>
        </div>

        <div class="w-full form-control" x-show="type === 'feature'">
            <label for="icon" class="label"><span class="dark:text-white label-text">@lang('ui.icon')</span></label>
            <span
                class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('forms.select_icon_from_svgrepo')</span>
            <textarea wire:model="icon" style="height: 250px" id="icon"
                      class="bg-slate-100 border-slate-300 textarea textarea-bordered dark:border-0 dark:bg-gray-800 dark:text-white"
                      placeholder="icon"></textarea>
        </div>


        <div class="gap-2 flex flex-col md:flex-row">
            <div x-show="type === 'number'" class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">@lang('ui.maximum')</span></label>
                <input wire:model="field_max_digits" id="field_max_digits" name="field_max_digits" type="number"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8"
                       autocomplete="off">
            </div>

            <div x-show="type === 'number'" class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">@lang('ui.minimum')</span></label>
                <input wire:model="field_min_characters" id="field_min_characters" name="field_min_characters"
                       type="number"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8"
                       autocomplete="off">
            </div>

            <div x-show="type === 'text'" class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">@lang('forms.character_limit')</span></label>
                <input wire:model="field_max_characters" id="field_max_characters" name="field_max_characters"
                       max="256"
                       type="number"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8"
                       autocomplete="off">
                <span
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('forms.default_256_characters')</span>
            </div>

            <div x-show="type === 'text'" class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">@lang('forms.minimum_characters')</span></label>
                <input wire:model="field_min_characters" id="field_min_characters" name="field_max_characters"
                       max="256"
                       type="number"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8"
                       autocomplete="off">
            </div>
        </div>

        <div x-show="type === 'select' || type === 'multipleSelect'" class="w-full form-control">
            <label for="field_options" class="label"><span
                    class="dark:text-white label-text">@lang('forms.options')</span></label>
            <span
                class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('forms.enter_options_per_line')</span>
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
            @lang('forms.landline_guidance')
        </div>

        <div x-show="type === 'iranMobile'" class="w-full form-control mb-4 text-blue-500">
            @lang('forms.mobile_guidance')
        </div>

        <div x-show="name !== '' && type !== 'notSelected'">
            <h2 class="select-multiple font-semibold mb-2 mt-2">
                @lang('forms.visual_preview') :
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
                                        ' @lang('ui.currency')';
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
                                <option disabled>@lang('ui.please_select')
                                </option>
                                <option value="">@lang('forms.option_number_1')</option>
                                <option value="">@lang('forms.option_number_1')</option>
                                <option value="">@lang('forms.option_number_2')</option>
                                <option value="">@lang('forms.option_number_3')</option>
                            </select>
                        </div>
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
                                        class="ms-3 text-sm text-neutral-900 dark:text-neutral-300 me-4">@lang('forms.option_number_1')</span>
                                <input type="checkbox"
                                       value=""
                                       class="sr-only peer ms-auto">
                                <div
                                    class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                            </label>
                            <label
                                class="inline-flex items-center cursor-pointer w-full flex-1 me-auto justify-between px-2 md:px-4 lg:px-6 py-3">
                                    <span
                                        class="ms-3 text-sm text-neutral-900 dark:text-neutral-300 me-4">@lang('forms.option_number_1')</span>
                                <input type="checkbox"
                                       value=""
                                       class="sr-only peer ms-auto">
                                <div
                                    class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                            </label>
                            <label
                                class="inline-flex items-center cursor-pointer w-full flex-1 me-auto justify-between px-2 md:px-4 lg:px-6 py-3">
                                    <span
                                        class="ms-3 text-sm text-neutral-900 dark:text-neutral-300 me-4">@lang('forms.option_number_1')</span>
                                <input type="checkbox"
                                       value=""
                                       class="sr-only peer ms-auto">
                                <div
                                    class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                            </label>
                        </div>
                    </div>

                    {{--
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
                                        class="ms-3 text-sm text-neutral-900 dark:text-neutral-300 me-4">@lang('forms.option_number_1')</span>
                                <input type="checkbox"
                                       value=""
                                       class="sr-only peer ms-auto">
                                <div
                                    class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                            </label>
                            <label
                                class="inline-flex items-center cursor-pointer w-full flex-1 me-auto justify-between px-2 md:px-4 lg:px-6 py-3">
                                    <span
                                        class="ms-3 text-sm text-neutral-900 dark:text-neutral-300 me-4">@lang('forms.option_number_1')</span>
                                <input type="checkbox"
                                       value=""
                                       class="sr-only peer ms-auto">
                                <div
                                    class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                            </label>
                            <label
                                class="inline-flex items-center cursor-pointer w-full flex-1 me-auto justify-between px-2 md:px-4 lg:px-6 py-3">
                                    <span
                                        class="ms-3 text-sm text-neutral-900 dark:text-neutral-300 me-4">@lang('forms.option_number_1')</span>
                                <input type="checkbox"
                                       value=""
                                       class="sr-only peer ms-auto">
                                <div
                                    class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                            </label>
                        </div>
                    </div>
                    --}}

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

                </div>
            </div>


            <button type="submit"
                    class="text-white mt-2 me-2 ms-auto bg-blue-500 dark:bg-blue-800 px-3 py-2 rounded w-full"
                    wire:click="add_field">@lang('ui.add')
            </button>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto mt-8">
        <span class="mb-2 block">
            @lang('forms.configured_fields') :
        </span>

        @foreach($fields as $field)
            <div class="bordered border-dashed bg-slate-100 p-2 rounded-lg flex flex-row dark:bg-gray-800">
                <span>{{ $field->name }}</span>
                <div class="flex flex-row gap-4 ms-auto">
                    {{--
                     <button class="inline" type="button" wire:click="field_order_up({{ $field->id }})">
                        <svg class="inline size-4" viewBox="0 0 24 24" fill="none"
                             xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                               stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path d="M8 8L12 4M12 4L16 8M12 4V16M4 20H20" stroke="CurrentColor"
                                      stroke-width="2" stroke-linecap="round"
                                      stroke-linejoin="round"></path>
                            </g>
                        </svg>
                    </button>
                    <button class="inline" type="button" wire:click="field_order_down({{ $field->id }})">
                        <svg class="inline size-4" viewBox="0 0 24 24" fill="none"
                             xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                               stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path d="M8 16L12 20M12 20L16 16M12 20V8M4 4H20" stroke="CurrentColor"
                                      stroke-width="2" stroke-linecap="round"
                                      stroke-linejoin="round"></path>
                            </g>
                        </svg>
                    </button>

                </div>
                <a href="{{ route('edit_custom_field' , ['field' => $field])  }}"
                   class="inline-block ms-2" wire:navigate>
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <g id="Edit / Edit_Pencil_Line_02">
                                <path id="Vector"
                                      d="M4 20.0001H20M4 20.0001V16.0001L14.8686 5.13146L14.8704 5.12976C15.2652 4.73488 15.463 4.53709 15.691 4.46301C15.8919 4.39775 16.1082 4.39775 16.3091 4.46301C16.5369 4.53704 16.7345 4.7346 17.1288 5.12892L18.8686 6.86872C19.2646 7.26474 19.4627 7.46284 19.5369 7.69117C19.6022 7.89201 19.6021 8.10835 19.5369 8.3092C19.4628 8.53736 19.265 8.73516 18.8695 9.13061L18.8686 9.13146L8 20.0001L4 20.0001Z"
                                      stroke="CurrentColor" stroke-width="2" stroke-linecap="round"
                                      stroke-linejoin="round"></path>
                            </g>
                        </g>
                    </svg>
                </a>
                --}}
                    <svg wire:confirm="@lang('ui.delete')" wire:click="remove_field({{ $field->id }})"
                         class="size-6 ms-2 inline-block" viewBox="0 0 24 24" version="1.1"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="currentColor">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier"><title>delete_line</title>
                            <g id="页面-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <g id="System" transform="translate(-336.000000, 0.000000)" fill-rule="nonzero">
                                    <g id="delete_line" transform="translate(336.000000, 0.000000)">
                                        <path
                                            d="M24,0 L24,24 L0,24 L0,0 L24,0 Z M12.5934901,23.257841 L12.5819402,23.2595131 L12.5108777,23.2950439 L12.4918791,23.2987469 L12.4918791,23.2987469 L12.4767152,23.2950439 L12.4056548,23.2595131 C12.3958229,23.2563662 12.3870493,23.2590235 12.3821421,23.2649074 L12.3780323,23.275831 L12.360941,23.7031097 L12.3658947,23.7234994 L12.3769048,23.7357139 L12.4804777,23.8096931 L12.4953491,23.8136134 L12.4953491,23.8136134 L12.5071152,23.8096931 L12.6106902,23.7357139 L12.6232938,23.7196733 L12.6232938,23.7196733 L12.6266527,23.7031097 L12.609561,23.275831 C12.6075724,23.2657013 12.6010112,23.2592993 12.5934901,23.257841 L12.5934901,23.257841 Z M12.8583906,23.1452862 L12.8445485,23.1473072 L12.6598443,23.2396597 L12.6498822,23.2499052 L12.6498822,23.2499052 L12.6471943,23.2611114 L12.6650943,23.6906389 L12.6699349,23.7034178 L12.6699349,23.7034178 L12.678386,23.7104931 L12.8793402,23.8032389 C12.8914285,23.8068999 12.9022333,23.8029875 12.9078286,23.7952264 L12.9118235,23.7811639 L12.8776777,23.1665331 C12.8752882,23.1545897 12.8674102,23.1470016 12.8583906,23.1452862 L12.8583906,23.1452862 Z M12.1430473,23.1473072 C12.1332178,23.1423925 12.1221763,23.1452606 12.1156365,23.1525954 L12.1099173,23.1665331 L12.0757714,23.7811639 C12.0751323,23.7926639 12.0828099,23.8018602 12.0926481,23.8045676 L12.108256,23.8032389 L12.3092106,23.7104931 L12.3186497,23.7024347 L12.3186497,23.7024347 L12.3225043,23.6906389 L12.340401,23.2611114 L12.337245,23.2485176 L12.337245,23.2485176 L12.3277531,23.2396597 L12.1430473,23.1473072 Z"
                                            id="MingCute" fill-rule="nonzero"></path>
                                        <path
                                            d="M20,5 C20.5523,5 21,5.44772 21,6 C21,6.55228 20.5523,7 20,7 L19.0001,7 L18.9975,7.07129 L18.9975,7.07129 L18.0638,20.1425 C17.9891,21.1891 17.1182,22 16.0689,22 L7.93116,22 C6.88189,22 6.011,21.1891 5.93624,20.1425 L5.00258,7.07129 C5.00088,7.04738 5.00002,7.02361 5,7 L4,7 C3.44772,7 3,6.55228 3,6 C3,5.44772 3.44772,5 4,5 L20,5 Z M16.9975,7 L7.00259,7 L7.93116,20 L16.0689,20 L16.9975,7 Z M14,2 C14.5523,2 15,2.44772 15,3 C15,3.55228 14.5523,4 14,4 L10,4 C9.44772,4 9,3.55228 9,3 C9,2.44772 9.44772,2 10,2 L14,2 Z"
                                            id="形状" fill="currentColor"></path>
                                    </g>
                                </g>
                            </g>
                        </g>
                    </svg>
                </div>
                @endforeach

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