<div x-data="{ type: '{{ $type }}' }">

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

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">@lang('forms.field_name')</span></label>
            <input required wire:model="name" id="field_name" name="field_name" value="" type="text"
                   placeholder="@lang('forms.field_name')"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            <div>@error('name') {{ $message }} @enderror</div>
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

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">@lang('forms.show_on_ad')</span></label>
            <select wire:model="show_on_ad" id="show_on_ad" name="show_on_ad"
                    class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                <option value="1">@lang('ui.show')</option>
                <option value="0">@lang('ui.hide')</option>
            </select>
        </div>

        <div class="w-full form-control mb-4"
             x-show="type === 'text' || type === 'multipleSelect' || type === 'select' || type === 'textarea' || type === 'price' || type === 'number' || type === 'iranMobile' || type === 'iranLandline' || type === 'email' || type === 'url' || type === 'multipleSelect' || type === 'persianDate' || type === 'pDateUNow' || type === 'timeRange' || type === 'twoSteps'">
            <label class="label"><span
                    class="dark:text-white label-text">@lang('forms.field_require_label')</span></label>
            <select wire:model="field_require" id="field_require" name="field_require"
                    class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                <option value="optional">@lang('forms.optional')</option>
                <option value="required">@lang('forms.required')</option>
            </select>
        </div>

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">@lang('forms.searchable')</span></label>
            <select wire:model="searchable" id="searchable"
                    class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                <option value="1">@lang('forms.searchable_enabled')</option>
                <option value="0">@lang('forms.searchable_disabled')</option>
            </select>
            <span class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-xs font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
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
            <span class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-xs font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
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
            <label for="icon" class="label"><span class="dark:text-white label-text">@lang('ui.icon')</span></label>
            <span
                class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('forms.select_icon_from_svgrepo')</span>

            <div class="size-8 mx-auto my-4 rounded-lg w-full">
                {!! $icon !!}
            </div>

            <textarea wire:model="icon" style="height: 250px" id="icon"
                      class="bg-slate-100 border-slate-300 textarea textarea-bordered dark:border-0 dark:bg-gray-800 dark:text-white"
                      placeholder="icon"></textarea>
        </div>

        <div class="gap-2 flex flex-col md:flex-row">
            <div x-show="type === 'number' || type === 'price'" class="w-full form-control mb-4">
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
                <input wire:model="field_min_characters" id="field_min_characters2" name="field_min_characters"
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
            @lang('forms.iran_landline_guide')
        </div>

        <div x-show="type === 'iranMobile'" class="w-full form-control mb-4 text-blue-500">
            @lang('forms.iran_mobile_guide')
        </div>

        @include('listing::livewire.settings.fields.partials.conditional-logic')

        <button type="submit"
                class="text-white mt-2 me-2 ms-auto bg-blue-500 dark:bg-blue-800 px-3 py-2 rounded w-full"
                wire:click="update">@lang('ui.edit')
        </button>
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
