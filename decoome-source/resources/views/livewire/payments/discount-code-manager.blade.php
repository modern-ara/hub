<div x-data="{ type:'percentage'}">
    <script
        type="text/javascript"
        src="/assets/js/jalalidatepicker.min.js"
    ></script>

    <link
        rel="stylesheet"
        href="/assets/css/jalalidatepicker.min.css"
    />


    <div x-data="{ count : '1' }" class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
        <h2 class="mb-2">@lang('forms.discount_codes_title')</h2>
        <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-500 dark:border-blue-600 font-medium">
            @lang('forms.create_new_discount_code_title')
        </h3>

        <div class="w-full flex justify-center gap-4">
            <label class="flex-1 cursor-pointer relative">
                <input type="radio" name="discount_type" value="fixed" class="hidden peer" wire:model="type"
                       x-model="type">
                <div
                    class="w-full bg-slate-200 peer-checked:bg-blue-500 peer-checked:text-white px-6 py-4 text-center rounded-md peer-checked:font-medium transition relative">
                    @lang('forms.fixed_amount')
                    <span class="absolute top-2 right-2 text-blue-500 hidden peer-checked:inline-block">
                ✅
            </span>
                </div>
            </label>
            <label class="flex-1 cursor-pointer relative">
                <input type="radio" name="discount_type" value="percentage" class="hidden peer" wire:model="type"
                       x-model="type">
                <div
                    class="w-full bg-slate-200 peer-checked:bg-blue-500 peer-checked:text-white px-6 py-4 text-center rounded-md peer-checked:font-medium transition relative">
                    @lang('forms.percentage')
                    <span class="absolute top-2 right-2 text-blue-500 hidden peer-checked:inline-block">
                ✅
            </span>
                </div>
            </label>
        </div>

        <hr class="dark:border-slate-700 border-slate-300 w-full mx-auto my-6">

        <div class="flex flex-col md:flex-row gap-2 md:gap-4">
            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('forms.count_label')</span></label>
                <input x-model="count"
                       type="number"
                       wire:model="count"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8">
            </div>

            <div x-show="count === '1'" class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('forms.usage_limit_per_user')</span></label>
                <input name="text"
                       type="text"
                       style="text-align: left ;direction: ltr"
                       wire:model="limit"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8">
            </div>

            <div x-show="count > 1" class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">@lang('forms.suffix_optional')</span></label>
                <input name="text"
                       type="text"
                       style="text-align: left ;direction: ltr"
                       wire:model="prefix"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8">
            </div>

            <div x-show="count === '1'" class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">@lang('forms.discount_code_label')</span></label>
                <input name="text"
                       type="text"
                       style="text-align: left ;direction: ltr"
                       wire:model="giftCode"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8">
            </div>
        </div>

        <div class="flex flex-col md:flex-row gap-2 md:gap-4">

            <div class="w-full form-control mb-4" x-show="type === 'fixed'">
                <label class="label"><span class="dark:text-white label-text">@lang('forms.amount_label')</span></label>
                <input name="text"
                       id="amount"
                       type="number"
                       style="text-align: left ;direction: ltr"
                       wire:model="amount"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8">
                <span id="price_label" class="mt-4 text-xs" style="text-align: left"></span>
            </div>

            <div class="w-full form-control mb-4" x-show="type === 'percentage'">
                <label class="label"><span class="dark:text-white label-text">@lang('forms.percentage_label')</span></label>
                <input name="text"
                       id="amount"
                       type="number"
                       min="1"
                       max="100"
                       wire:model="percentage"
                       style="text-align: left ;direction: ltr"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8">
            </div>

            <div class="w-full form-control mb-4" x-show="type === 'percentage'">
                <label class="label"><span class="dark:text-white label-text">@lang('forms.maximum_discount_amount_label')</span></label>
                <input name="text"
                       type="number"
                       style="text-align: left ;direction: ltr"
                       wire:model="maximum_discount_amount"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8">
                <span id="price_label" class="mt-4 text-xs" style="text-align: left"></span>
            </div>
        </div>

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">@lang('forms.minimum_amount_required')</span></label>
            <input name="text"
                   type="number"
                   style="text-align: left ;direction: ltr"
                   wire:model="minimum_amount"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8">
            <span id="price_label" class="mt-4 text-xs" style="text-align: left"></span>
        </div>

        <script>
            function getBoostPrice() {
                if (document.getElementById('amount').value !== '') {
                    document.getElementById('price_label').textContent = (document.getElementById('amount').value.num2persian()) +
                        ' @lang('wallet.toman')';
                    document.getElementById('price_label').style.display = 'block';
                } else {
                    document.getElementById('price_label').style.display = 'none';
                }
            }

            document.getElementById('amount').onkeyup = function () {
                getBoostPrice();
            };
        </script>

        {{--
        <div class="w-full form-control mb-4">
            <label class="label"><span
                        class="dark:text-white label-text">@lang('ui.type')</span></label>
            <select id="type" name="type"
                    wire:model="status"
                    class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8">
                <option value="percent">@lang('forms.percentage')</option>
                <option value="amount">@lang('forms.fixed_amount')</option>
            </select>
        </div>
        --}}

        <div class="flex flex-col md:flex-row gap-2 md:gap-4">
            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('forms.title_not_shown_to_user')</span></label>
                <input name="text"
                       type="text"
                       wire:model="title"
                       placeholder="@lang('ui.title')"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('forms.expiry_default_one_month')</span></label>
                <input type="text"
                       wire:model="expiry"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8"
                       data-jdp
                       data-jdp-min-date="today"
                       placeholder="@lang('forms.show_date_from_today')"
                       data-jdp-only-date>
            </div>
        </div>

        <button wire:click="new()"
                class="px-3 py-2 mt-2 ms-auto text-white w-full bg-blue-500 rounded-lg  dark:bg-blue-800">@lang('ui.create_discount_code')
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
        @if($result)
            <h2 class="my-2">
                @lang('forms.created_discount_codes') :
            </h2>
            <p style="text-align: left" class="dark:bg-slate-900 p-4 rounded-lg border-gray-500 border-2 border-dashed">
                @foreach($result as $item)
                    {{ $item }}
                    <br>
                @endforeach
            </p>

        @endif
    </div>


    <script>
        jalaliDatepicker.startWatch({
            minDate: "attr",
            maxDate: "attr",
            time: true,
        });
    </script>

</div>