<div class="bg-white dark:bg-slate-900 rounded-2xl p-4 py-4 container mx-auto">
    <script src="/assets/js/vivus.min.js"></script>
    @if($hasPendingPayment)
        <h2 class="text-center text-blue-500 font-semibold my-4">
            @if($latestReceiptStatus === 'pending')
                آگهی ثبت شد و رسید پرداخت در انتظار تایید مدیر است.
            @elseif($latestReceiptStatus === 'rejected')
                رسید پرداخت این آگهی رد شده است. لطفا رسید جدید ثبت کنید.
            @else
                آگهی ثبت شد اما هزینه آن هنوز پرداخت نشده است.
            @endif
        </h2>
        @if($latestReceiptStatus !== 'pending')
            <div class="text-center mb-4">
                <a href="{{ $adPaymentUrl }}"
                   class="inline-block bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded-lg"
                   wire:navigate>
                    ثبت یا ویرایش رسید پرداخت
                </a>
            </div>
        @endif
        <svg id="ad_published" class="size-32 mx-auto block my-6" viewBox="0 0 24 24" fill="none"
             xmlns="http://www.w3.org/2000/svg">
            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
            <g id="SVGRepo_iconCarrier">
                <circle opacity="0.5" cx="12" cy="12" r="10" stroke="#009e45" stroke-width="1.5"></circle>
                <path d="M8.5 12.5L10.5 14.5L15.5 9.5" stroke="#009e45" stroke-width="1.5" stroke-linecap="round"
                      stroke-linejoin="round"></path>
            </g>
        </svg>
    @elseif($ad->status == 'published')
        <h2 class="text-center text-green-500 font-semibold my-4">@lang('ads.your_ad_published_success_fully' , ['title' => $ad->title])</h2>
        <svg id="ad_published" class="size-32 mx-auto block my-6" viewBox="0 0 24 24" fill="none"
             xmlns="http://www.w3.org/2000/svg">
            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
            <g id="SVGRepo_iconCarrier">
                <circle opacity="0.5" cx="12" cy="12" r="10" stroke="#009e45" stroke-width="1.5"></circle>
                <path d="M8.5 12.5L10.5 14.5L15.5 9.5" stroke="#009e45" stroke-width="1.5" stroke-linecap="round"
                      stroke-linejoin="round"></path>
            </g>
        </svg>
    @else
        <h2 class="text-center text-blue-500 font-semibold my-4">@lang('ads.your_ad_submitted_success_fully' , ['title' => $ad->title])</h2>
        <svg id="ad_published" class="size-32 mx-auto block my-6" viewBox="0 0 24 24" fill="none"
             xmlns="http://www.w3.org/2000/svg">
            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
            <g id="SVGRepo_iconCarrier">
                <circle opacity="0.5" cx="12" cy="12" r="10" stroke="#009e45" stroke-width="1.5"></circle>
                <path d="M8.5 12.5L10.5 14.5L15.5 9.5" stroke="#009e45" stroke-width="1.5" stroke-linecap="round"
                      stroke-linejoin="round"></path>
            </g>
        </svg>
    @endif

    <script>
        new Vivus(
            'ad_published',
            {
                type: 'delayed',
                duration: 30,
                animTimingFunction: Vivus.EASE
            },
        );
    </script>

    <hr class="mt-8 mb-4 dark:border-slate-700 border-slate-300 w-full mx-auto">

    <div class="container mx-auto">
        {{--
        <a href="{{ route('ad.boost' , ['ad' => $ad]) }}"
           class="text-center bg-rose-500 py-4 text-white mx-auto border-solid rounded-lg block mt-2 w-full"
           wire:navigate>@lang('ads.upgrade_ad')
            <svg class="size-6 inline-block ms-2" viewBox="0 0 192 192" xmlns="http://www.w3.org/2000/svg"
                 fill="none"
                 stroke="CurrentColor">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <path stroke="CurrentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="12"
                          d="M92.953 57.154c22.628-22.627 57.983-35.355 76.368-33.94 1.414 18.384-11.314 53.74-33.941 76.367-22.628 22.627-48.084 39.598-62.226 45.255L47.698 119.38c5.657-14.142 22.628-39.598 45.255-62.226Zm-5.657 48.084-39.598 39.598"></path>
                    <circle cx="128.309" cy="64.225" r="12" fill="CurrentColor"
                            transform="rotate(45 128.309 64.225)"></circle>
                    <path stroke="CurrentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="12"
                          d="m115.581 119.38 1.569 17.256c.779 8.57-3.09 16.9-10.139 21.835l-16.886 11.82-1.414-32.527M73.154 76.953l-17.256-1.569a24 24 0 0 0-21.835 10.139l-11.82 16.886 32.527 1.414"></path>
                </g>
            </svg>
        </a>
        --}}
        <div class="flex flex-col md:flex-row gap-2 mt-2">
            <a href="{{ route('ad.create') }}"
               class="text-center dark:hover:text-white hover:bg-blue-500 border-blue-300 dark:border-blue-300 hover:border-blue-500 hover:text-white mx-auto inline border-2 py-2 border-solid rounded-lg w-full text-blue-500 dark:text-blue-300 text-base/8"
               wire:navigate>@text('ads.new_ad')
                <svg class="size-6 inline-block ms-2" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCurrentColorarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCurrentColorarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCurrentColorarrier">
                        <path d="M4 12H20M12 4V20" stroke="CurrentColor" stroke-width="2" stroke-linecap="round"
                              stroke-linejoin="round"></path>
                    </g>
                </svg>
            </a>
            <a href="{{ route('ad.view' , ['ad' => $ad]) }}"
               class="text-center dark:hover:text-white hover:bg-blue-500 border-blue-300 dark:border-blue-300 hover:border-blue-500 hover:text-white mx-auto inline border-2 py-2 border-solid rounded-lg w-full text-blue-500 dark:text-blue-300 text-base/8"
               wire:navigate>@lang('ui.view')
                <svg class="size-6 inline-block ms-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                     stroke="CurrentColor">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <circle cx="12" cy="12" r="3.5" stroke="CurrentColor"></circle>
                        <path d="M21 12C21 12 20 4 12 4C4 4 3 12 3 12" stroke="CurrentColor"></path>
                    </g>
                </svg>
            </a>
        </div>
    </div>
</div>
