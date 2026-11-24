<div>
    <script
        type="text/javascript"
        src="/assets/js/jalalidatepicker.min.js"
    ></script>

    <link
        rel="stylesheet"
        href="/assets/css/jalalidatepicker.min.css"
    />

    <div x-data="{ count : '1' }"
         class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto max-w-5xl overflow-hidden">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end sm:text-center">
            {{--
            <a wire:navigate href="#"
               class="text-white w-full rounded-lg py-2 inline-block bg-blue-500 px-4">
                @lang('forms.wallet_management')
                <svg class="inline-block size-6 ms-2" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path
                            d="M6.25 14.75C6.25 15.1642 6.58579 15.5 7 15.5C7.41421 15.5 7.75 15.1642 7.75 14.75V8.75C7.75 8.33579 7.41421 8 7 8C6.58579 8 6.25 8.33579 6.25 8.75V14.75Z"
                            fill="CurrentColor"></path>
                        <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M21.1884 8.00377C21.1262 7.99995 21.0584 7.99998 20.9881 8L20.9706 8.00001H18.2149C15.9435 8.00001 14 9.73607 14 12C14 14.2639 15.9435 16 18.2149 16H20.9706L20.9881 16C21.0584 16 21.1262 16 21.1884 15.9962C22.111 15.9397 22.927 15.2386 22.9956 14.2594C23.0001 14.1952 23 14.126 23 14.0619L23 14.0444V9.95556L23 9.93815C23 9.874 23.0001 9.80479 22.9956 9.74058C22.927 8.76139 22.111 8.06034 21.1884 8.00377ZM17.9706 13.0667C18.5554 13.0667 19.0294 12.5891 19.0294 12C19.0294 11.4109 18.5554 10.9333 17.9706 10.9333C17.3858 10.9333 16.9118 11.4109 16.9118 12C16.9118 12.5891 17.3858 13.0667 17.9706 13.0667Z"
                              fill="CurrentColor"></path>
                        <path opacity="0.5"
                              d="M21.1394 8.00152C21.1394 6.82091 21.0965 5.55447 20.3418 4.64658C20.2689 4.55894 20.1914 4.47384 20.1088 4.39124C19.3604 3.64288 18.4114 3.31076 17.239 3.15314C16.0998 2.99997 14.6442 2.99999 12.8064 3H10.6936C8.85583 2.99999 7.40019 2.99997 6.26098 3.15314C5.08856 3.31076 4.13961 3.64288 3.39124 4.39124C2.64288 5.13961 2.31076 6.08856 2.15314 7.26098C1.99997 8.40019 1.99999 9.85581 2 11.6936V11.8064C1.99999 13.6442 1.99997 15.0998 2.15314 16.239C2.31076 17.4114 2.64288 18.3604 3.39124 19.1088C4.13961 19.8571 5.08856 20.1892 6.26098 20.3469C7.40018 20.5 8.8558 20.5 10.6935 20.5H12.8064C14.6442 20.5 16.0998 20.5 17.239 20.3469C18.4114 20.1892 19.3604 19.8571 20.1088 19.1088C20.3133 18.9042 20.487 18.6844 20.6346 18.4486C21.0851 17.7291 21.1394 16.8473 21.1394 15.9985C21.0912 16 21.0404 16 20.9882 16L18.2149 16C15.9435 16 14 14.2639 14 12C14 9.73607 15.9435 8.00001 18.2149 8.00001L20.9881 8.00001C21.0403 7.99999 21.0912 7.99997 21.1394 8.00152Z"
                              fill="CurrentColor"></path>
                    </g>
                </svg>
            </a>
            --}}
            <a wire:navigate href="{{ route('GiftCard_usages') }}"
               class="inline-flex w-full items-center justify-center rounded-lg bg-blue-500 px-4 py-2 text-white sm:w-auto">
                @lang('wallet.usage_reports')
                <svg class="inline-block size-6 ms-2" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M5.07868 5.06891C8.87402 1.27893 15.0437 1.31923 18.8622 5.13778C22.6824 8.95797 22.7211 15.1313 18.9262 18.9262C15.1312 22.7211 8.95793 22.6824 5.13774 18.8622C2.87389 16.5984 1.93904 13.5099 2.34047 10.5812C2.39672 10.1708 2.775 9.88377 3.18537 9.94002C3.59575 9.99627 3.88282 10.3745 3.82658 10.7849C3.4866 13.2652 4.27782 15.881 6.1984 17.8016C9.44288 21.0461 14.6664 21.0646 17.8655 17.8655C21.0646 14.6664 21.046 9.44292 17.8015 6.19844C14.5587 2.95561 9.33889 2.93539 6.13935 6.12957L6.88705 6.13333C7.30126 6.13541 7.63535 6.47288 7.63327 6.88709C7.63119 7.3013 7.29372 7.63539 6.87951 7.63331L4.33396 7.62052C3.92269 7.61845 3.58981 7.28556 3.58774 6.8743L3.57495 4.32874C3.57286 3.91454 3.90696 3.57707 4.32117 3.57498C4.73538 3.5729 5.07285 3.907 5.07493 4.32121L5.07868 5.06891Z"
                              fill="CurrentColor"></path>
                        <path opacity="0.5"
                              d="M12 7.25C12.4142 7.25 12.75 7.58579 12.75 8V11.6893L15.0303 13.9697C15.3232 14.2626 15.3232 14.7374 15.0303 15.0303C14.7374 15.3232 14.2626 15.3232 13.9697 15.0303L11.5429 12.6036C11.3554 12.416 11.25 12.1617 11.25 11.8964V8C11.25 7.58579 11.5858 7.25 12 7.25Z"
                              fill="CurrentColor"></path>
                    </g>
                </svg>
            </a>
        </div>

        <hr class="mt-8 mb-4 dark:border-slate-700 border-slate-300 w-full mx-auto">

        <h2 class="mb-2 text-base font-semibold sm:text-lg">@lang('forms.gift_cards_title')</h2>
        <h3 class="mb-4 rounded-md border-r-4 border-blue-300 bg-slate-200 px-3 py-3 text-xs font-medium leading-6 dark:border-blue-600 dark:bg-slate-700 sm:text-sm">
            @lang('forms.create_new_gift_card_title')</h3>

        <div class="grid grid-cols-1 gap-x-4 md:grid-cols-2">
        <div class="w-full min-w-0 form-control mb-4">
            <label class="label"><span
                    class="dark:text-white label-text">@lang('forms.count_label')</span></label>
            <input x-model="count"
                   type="number"
                   wire:model="count"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8">
        </div>

        <div x-show="count > 1" class="w-full min-w-0 form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">@lang('forms.suffix_optional')</span></label>
            <input name="text"
                   type="text"
                   style="text-align: left ;direction: ltr"
                   wire:model="prefix"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8">
        </div>

        <div x-show="count === '1'" class="w-full min-w-0 form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">@lang('forms.gift_code_label')</span></label>
            <input name="text"
                   type="text"
                   style="text-align: left ;direction: ltr"
                   wire:model="giftCode"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8">
        </div>

        <div x-show="count === '1'" class="w-full min-w-0 form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">@lang('forms.usage_limit_label')</span></label>
            <input name="text"
                   type="text"
                   style="text-align: left ;direction: ltr"
                   wire:model="limit"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8">
        </div>


        <div class="w-full min-w-0 form-control mb-4">
            <label class="label"><span
                    class="dark:text-white label-text">@lang('forms.title_not_shown_to_user')</span></label>
            <input name="text"
                   type="text"
                   wire:model="title"
                   placeholder="@lang('ui.title')"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8">
        </div>

        <div class="w-full min-w-0 form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">@lang('forms.amount_label')</span></label>
            <input name="text"
                   id="amount"
                   type="number"
                   style="text-align: left ;direction: ltr"
                   wire:model="amount"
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
        <div class="w-full min-w-0 form-control mb-4">
            <label class="label"><span
                        class="dark:text-white label-text">@lang('forms.type_label')</span></label>
            <select id="type" name="type"
                    wire:model="status"
                    class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8">
                <option value="percent">@lang('forms.percentage_option')</option>
                <option value="amount">@lang('forms.amount_option')</option>
            </select>
        </div>
        --}}

        <div class="w-full min-w-0 form-control mb-4">
            <label class="label"><span
                    class="dark:text-white label-text">@lang('forms.expiry_default_three_months')</span></label>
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
                class="mt-2 flex w-full items-center justify-center rounded-lg bg-blue-500 px-3 py-2.5 text-sm text-white dark:bg-blue-800 sm:ms-auto sm:w-auto">@lang('ui.create_new_gift_card')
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
            <h2 class="my-3 text-sm font-medium sm:text-base">
                @lang('forms.created_gift_codes') :
            </h2>
            <p style="text-align: left; direction: ltr"
               class="max-w-full overflow-x-auto break-all rounded-lg border-2 border-dashed border-gray-500 p-3 text-xs leading-6 dark:bg-slate-900 sm:p-4 sm:text-sm">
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
