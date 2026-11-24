<div class="container mx-auto">

    @if($top_content)
        {!! $top_content !!}
    @else
        <h1 class="text-center font-semibold md:text-lg mb-2 mt-2 md:mt-0">{{ $title }}</h1>
    @endif

    @livewire('listing::widgets.archives-categories-slider')

    @if(count($fields ?? []))
        @include('listing::ad.filters')
    @endif

    @if((count($subCategories)) && ((!\App\Helpers\Tools::isMobile() && (!\App\Helpers\Configs::get('categories_in_side_bar' , 0))) || (\App\Helpers\Tools::isMobile() && \App\Helpers\Configs::get('homeScreen_Categories_style' , 'horizontal') == 'grid')))
        <div
            class="grid grid-cols-4 md:grid-cols-6 lg:grid-cols-8 xl:grid-cols-10 gap-4 font-medium dark:text-neutral-200 mb-8 text-center container mx-auto items-stretch justify-center align-middle mt-4 text-xs">
            @foreach($subCategories as $category)
                <a href="@if($level == 1) {{ route('showMainCategoryCountry' , ['MainCategory' => $MainCategory , 'Category' => $category]) }} @elseif($level == 2) {{ route('showMainCategoryCountry' , ['MainCategory' => $MainCategory , 'Category' => $Category , 'SubCategory' => $category]) }} @elseif($level == 3) {{ route('ShowChildCategory' , ['MainCategory' => $MainCategory , 'Category' => $category->category , 'SubCategory' => $category->subCategory , 'ChildCategory' => $category]) }} @else # @endif"
                   wire:navigate>
                    <div
                        class="dark:bg-slate-900/50 hover:dark:bg-slate-900 bg-white/70 hover:bg-white duration-100 mb-2 size-16 p-4 rounded-2xl mx-auto block hover:font-semibold">
                        @if($category->svg)
                            {!! str_replace(['size-8' , 'my-2'] , '' , $category->svg) !!}
                        @else
                            <svg class="mx-auto block opacity-50" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M5.5 15.5C5.5 14.5572 5.5 14.0858 5.79289 13.7929C6.08579 13.5 6.55719 13.5 7.5 13.5H8.5C9.44281 13.5 9.91421 13.5 10.2071 13.7929C10.5 14.0858 10.5 14.5572 10.5 15.5V16.5C10.5 17.4428 10.5 17.9142 10.2071 18.2071C9.91421 18.5 9.44281 18.5 8.5 18.5C7.08579 18.5 6.37868 18.5 5.93934 18.0607C5.5 17.6213 5.5 16.9142 5.5 15.5Z"
                                        stroke="CurrentColor" stroke-width="1.5"></path>
                                    <path
                                        d="M5.5 8.5C5.5 7.08579 5.5 6.37868 5.93934 5.93934C6.37868 5.5 7.08579 5.5 8.5 5.5C9.44281 5.5 9.91421 5.5 10.2071 5.79289C10.5 6.08579 10.5 6.55719 10.5 7.5V8.5C10.5 9.44281 10.5 9.91421 10.2071 10.2071C9.91421 10.5 9.44281 10.5 8.5 10.5H7.5C6.55719 10.5 6.08579 10.5 5.79289 10.2071C5.5 9.91421 5.5 9.44281 5.5 8.5Z"
                                        stroke="CurrentColor" stroke-width="1.5"></path>
                                    <path
                                        d="M13.5 15.5C13.5 14.5572 13.5 14.0858 13.7929 13.7929C14.0858 13.5 14.5572 13.5 15.5 13.5H16.5C17.4428 13.5 17.9142 13.5 18.2071 13.7929C18.5 14.0858 18.5 14.5572 18.5 15.5C18.5 16.9142 18.5 17.6213 18.0607 18.0607C17.6213 18.5 16.9142 18.5 15.5 18.5C14.5572 18.5 14.0858 18.5 13.7929 18.2071C13.5 17.9142 13.5 17.4428 13.5 16.5V15.5Z"
                                        stroke="CurrentColor" stroke-width="1.5"></path>
                                    <path
                                        d="M13.5 7.5C13.5 6.55719 13.5 6.08579 13.7929 5.79289C14.0858 5.5 14.5572 5.5 15.5 5.5C16.9142 5.5 17.6213 5.5 18.0607 5.93934C18.5 6.37868 18.5 7.08579 18.5 8.5C18.5 9.44281 18.5 9.91421 18.2071 10.2071C17.9142 10.5 17.4428 10.5 16.5 10.5H15.5C14.5572 10.5 14.0858 10.5 13.7929 10.2071C13.5 9.91421 13.5 9.44281 13.5 8.5V7.5Z"
                                        stroke="CurrentColor" stroke-width="1.5"></path>
                                    <path opacity="0.5"
                                          d="M22 14C22 17.7712 22 19.6569 20.8284 20.8284C19.6569 22 17.7712 22 14 22"
                                          stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                    <path opacity="0.5"
                                          d="M10 22C6.22876 22 4.34315 22 3.17157 20.8284C2 19.6569 2 17.7712 2 14"
                                          stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                    <path opacity="0.5"
                                          d="M10 2C6.22876 2 4.34315 2 3.17157 3.17157C2 4.34315 2 6.22876 2 10"
                                          stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                    <path opacity="0.5"
                                          d="M14 2C17.7712 2 19.6569 2 20.8284 3.17157C22 4.34315 22 6.22876 22 10"
                                          stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                </g>
                            </svg>
                        @endif
                    </div>
                    {{ $category->name  }}
                </a>
            @endforeach
        </div>
    @elseif(\App\Helpers\Tools::isMobile() && (count($subCategories)))
        <div class="relative overflow-x-scroll max-w-full w-full block scrollbar-hide mb-4">
            <div
                class="max-w-full mx-auto shadow-xl min-w-0 dark:highlight-white/5 w-full grid overflow-y-hidden scrollbar-hide justify-start">
                <div
                    class="overflow-x-auto flex w-full flex-row overflow-y-hidden gap-4 justify-start scrollbar-hide">
                    @foreach($subCategories as $category)
                        <a class="dark:bg-slate-900/50 hover:dark:bg-slate-900 bg-white/50 py-2 hover:bg-white duration-100 w-auto shrink-0 px-4 rounded-full flex flex-row align-middle justify-center items-center"
                           href="@if($level == 1) {{ route('showMainCategoryCountry' , ['MainCategory' => $MainCategory , 'Category' => $category]) }} @elseif($level == 2) {{ route('showMainCategoryCountry' , ['MainCategory' => $MainCategory , 'Category' => $Category , 'SubCategory' => $category]) }} @else # @endif"
                           wire:navigate>
                            @if($category->svg)
                                {!! str_replace(['size-8 mx-auto block my-2 opacity-50'] , 'inline opacity-50 size-6 me-2' , $category->svg) !!}
                            @else
                                <svg class="inline opacity-50 size-6 me-2" viewBox="0 0 24 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                       stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path
                                            d="M5.5 15.5C5.5 14.5572 5.5 14.0858 5.79289 13.7929C6.08579 13.5 6.55719 13.5 7.5 13.5H8.5C9.44281 13.5 9.91421 13.5 10.2071 13.7929C10.5 14.0858 10.5 14.5572 10.5 15.5V16.5C10.5 17.4428 10.5 17.9142 10.2071 18.2071C9.91421 18.5 9.44281 18.5 8.5 18.5C7.08579 18.5 6.37868 18.5 5.93934 18.0607C5.5 17.6213 5.5 16.9142 5.5 15.5Z"
                                            stroke="CurrentColor" stroke-width="1.5"></path>
                                        <path
                                            d="M5.5 8.5C5.5 7.08579 5.5 6.37868 5.93934 5.93934C6.37868 5.5 7.08579 5.5 8.5 5.5C9.44281 5.5 9.91421 5.5 10.2071 5.79289C10.5 6.08579 10.5 6.55719 10.5 7.5V8.5C10.5 9.44281 10.5 9.91421 10.2071 10.2071C9.91421 10.5 9.44281 10.5 8.5 10.5H7.5C6.55719 10.5 6.08579 10.5 5.79289 10.2071C5.5 9.91421 5.5 9.44281 5.5 8.5Z"
                                            stroke="CurrentColor" stroke-width="1.5"></path>
                                        <path
                                            d="M13.5 15.5C13.5 14.5572 13.5 14.0858 13.7929 13.7929C14.0858 13.5 14.5572 13.5 15.5 13.5H16.5C17.4428 13.5 17.9142 13.5 18.2071 13.7929C18.5 14.0858 18.5 14.5572 18.5 15.5C18.5 16.9142 18.5 17.6213 18.0607 18.0607C17.6213 18.5 16.9142 18.5 15.5 18.5C14.5572 18.5 14.0858 18.5 13.7929 18.2071C13.5 17.9142 13.5 17.4428 13.5 16.5V15.5Z"
                                            stroke="CurrentColor" stroke-width="1.5"></path>
                                        <path
                                            d="M13.5 7.5C13.5 6.55719 13.5 6.08579 13.7929 5.79289C14.0858 5.5 14.5572 5.5 15.5 5.5C16.9142 5.5 17.6213 5.5 18.0607 5.93934C18.5 6.37868 18.5 7.08579 18.5 8.5C18.5 9.44281 18.5 9.91421 18.2071 10.2071C17.9142 10.5 17.4428 10.5 16.5 10.5H15.5C14.5572 10.5 14.0858 10.5 13.7929 10.2071C13.5 9.91421 13.5 9.44281 13.5 8.5V7.5Z"
                                            stroke="CurrentColor" stroke-width="1.5"></path>
                                        <path opacity="0.5"
                                              d="M22 14C22 17.7712 22 19.6569 20.8284 20.8284C19.6569 22 17.7712 22 14 22"
                                              stroke="CurrentColor" stroke-width="1.5"
                                              stroke-linecap="round"></path>
                                        <path opacity="0.5"
                                              d="M10 22C6.22876 22 4.34315 22 3.17157 20.8284C2 19.6569 2 17.7712 2 14"
                                              stroke="CurrentColor" stroke-width="1.5"
                                              stroke-linecap="round"></path>
                                        <path opacity="0.5"
                                              d="M10 2C6.22876 2 4.34315 2 3.17157 3.17157C2 4.34315 2 6.22876 2 10"
                                              stroke="CurrentColor" stroke-width="1.5"
                                              stroke-linecap="round"></path>
                                        <path opacity="0.5"
                                              d="M14 2C17.7712 2 19.6569 2 20.8284 3.17157C22 4.34315 22 6.22876 22 10"
                                              stroke="CurrentColor" stroke-width="1.5"
                                              stroke-linecap="round"></path>
                                    </g>
                                </svg>
                            @endif
                            {{ $category->name  }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
    <div>

        @if(\App\Helpers\Configs::get('Wholesale_module',0))
            <div x-data="{ activeTab: 'ad' }" class="font-medium dark:text-white text-xs">

                <a href="{{ route('ad.create') }}" x-show="activeTab === 'ad'" wire:navigate
                   class="ms-auto font-medium text-sm block py-3 rounded-lg text-white md:max-w-64 text-center mb-2 {{-- hover:bg-blue-600 bg-blue-500 duration-200 --}} hover:bg-[#EB8800] bg-[#FFAE11]">
                    @lang('forms.submit_product')
                </a>


                <a href="{{ route('customer.new.request') }}" x-show="activeTab === 'request'" wire:navigate
                   class="ms-auto font-medium text-sm block py-3 rounded-lg text-white md:max-w-64 text-center mb-2 {{-- hover:bg-blue-600 bg-blue-500 duration-200 --}} hover:bg-[#EB8800] bg-[#FFAE11]">
                    @lang('forms.submit_purchase_request')
                </a>

                <div role="tablist"
                     class="bg-white p-1 md:py-2 md:p-2 mx-auto text-center rounded-lg mb-4 text-blue-800 w-full md:w-auto flex flex-row md:items-stretch align-middle md:justify-evenly container md:text-base dark:bg-slate-600 dark:text-white shadow-md"
                     data-has-alpine-state="true">
                    <div
                        :class="{ 'hover:bg-blue-600 bg-blue-500 text-white dark:bg-blue-600  dark:text-white': activeTab === 'ad' }"
                        role="tab" class="p-1 py-2 md:p-2 rounded-lg cursor-pointer w-full"
                        @click="activeTab = 'ad';$wire.type = 'ad';$wire.changeType()">
                        <svg class="size-6 inline" viewBox="0 0 24 24" fill="none"
                             xmlns="http://www.w3.org/2000/svg"
                             stroke="CurrentColor">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path
                                    d="M15.5777 3.38197L17.5777 4.43152C19.7294 5.56066 20.8052 6.12523 21.4026 7.13974C22 8.15425 22 9.41667 22 11.9415V12.0585C22 14.5833 22 15.8458 21.4026 16.8603C20.8052 17.8748 19.7294 18.4393 17.5777 19.5685L15.5777 20.618C13.8221 21.5393 12.9443 22 12 22C11.0557 22 10.1779 21.5393 8.42229 20.618L6.42229 19.5685C4.27063 18.4393 3.19479 17.8748 2.5974 16.8603C2 15.8458 2 14.5833 2 12.0585V11.9415C2 9.41667 2 8.15425 2.5974 7.13974C3.19479 6.12523 4.27063 5.56066 6.42229 4.43152L8.42229 3.38197C10.1779 2.46066 11.0557 2 12 2C12.9443 2 13.8221 2.46066 15.5777 3.38197Z"
                                    stroke="CurrentColor" stroke-width="1.8" stroke-linecap="round"></path>
                                <path opacity="1"
                                      d="M21 7.5L17 9.5M12 12L3 7.5M12 12V21.5M12 12C12 12 14.7426 10.6287 16.5 9.75C16.6953 9.65237 17 9.5 17 9.5M17 9.5V13M17 9.5L7.5 4.5"
                                      stroke="CurrentColor" stroke-width="1.8" stroke-linecap="round"></path>
                            </g>
                        </svg>
                        @lang('ui.products')
                    </div>
                    <div
                        :class="{ 'hover:bg-blue-600 bg-blue-500 text-white dark:bg-blue-600  dark:text-white': activeTab === 'request' }"
                        role="tab" class="p-1 py-2 md:p-2 rounded-lg cursor-pointer w-full"
                        @click="activeTab = 'request';$wire.type = 'request';$wire.changeType()">
                        <svg class="size-6 inline" viewBox="0 0 24 24" fill="none"
                             xmlns="http://www.w3.org/2000/svg"
                             stroke="CurrentColor">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path
                                    d="M18.5 19.5L20 21M11 21H5.6C5.03995 21 4.75992 21 4.54601 20.891C4.35785 20.7951 4.20487 20.6422 4.10899 20.454C4 20.2401 4 19.9601 4 19.4V17.6841C4 17.0485 4 16.7306 4.04798 16.4656C4.27087 15.2344 5.23442 14.2709 6.46558 14.048C6.5425 14.0341 6.6237 14.0242 6.71575 14.0172C6.94079 14 7.05331 13.9914 7.20361 14.0026C7.35983 14.0143 7.4472 14.0297 7.59797 14.0722C7.74302 14.1131 8.00429 14.2315 8.52682 14.4682C9.13692 14.7446 9.8015 14.9218 10.5 14.9795M19 17.5C19 18.8807 17.8807 20 16.5 20C15.1193 20 14 18.8807 14 17.5C14 16.1193 15.1193 15 16.5 15C17.8807 15 19 16.1193 19 17.5ZM15 7C15 9.20914 13.2091 11 11 11C8.79086 11 7 9.20914 7 7C7 4.79086 8.79086 3 11 3C13.2091 3 15 4.79086 15 7Z"
                                    stroke="CurrentColor" stroke-width="1.8" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                            </g>
                        </svg>
                        @lang('ui.buyers')
                    </div>
                </div>
            </div>
        @endif

        <div
            :class="grid ? 'sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5' : 'container mx-auto'"
            id="home_items_box"
            class="grid grid-cols-2 md:grid-cols-1 gap-2 md:gap-4 mx-auto container"
            wire:loading.class="blur-sm"
            wire:target="get_ads">
            @foreach($ads as $ad)
                <a class="relative h-full" onclick="saveScrollPosition()"
                   href="{{ route('ad.view', ['ad' => $ad]) }}"
                   wire:navigate>
                    <div

                        class="rounded-2xl shadow hover:shadow-md hover:shadow-gray-300 duration-200 hover:dark:shadow-gray-800 dark:text-white py-2 px-2 skeleton bg-white relative h-full pb-8 dark:bg-slate-900">

                        <div class="relative" style="padding-top: 100%;">
                            <img alt="{{$ad->title}}"
                                 class="object-cover absolute top-0 left-0 w-full h-full border-2 border-slate-100 dark:border-slate-700 bg-slate-100 dark:bg-gray-800 rounded-lg"
                                 class=""
                                 src="{{ $ad->thumb ? '/storage/uploads/' . $ad->slug . '/thumb.webp' . '?v=' . $ad->thumb : '/storage/photos/default_image.png' }}"
                                 loading="lazy">
                        </div>

                        @if(($loop->index < $pinned_counts) && $ad->badges && in_array('pinned' , json_decode($ad->badges, true)))
                            <span
                                class="text-xs text-white px-2 me-2 py-1 rounded-md bg-gray-500 dark:bg-slate-700 font-medium absolute left-2 top-4 opacity-70">
                                                        <svg class="size-4 inline" viewBox="-2 -2 24.00 24.00"
                                                             version="1.1"
                                                             xmlns="http://www.w3.org/2000/svg"
                                                             fill="CurrentColor" transform="rotate(270)"
                                                             stroke="CurrentColor"><g id="SVGRepo_bgCarrier"
                                                                                      stroke-width="0"></g><g
                                                                id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                                stroke-linejoin="round"></g><g
                                                                id="SVGRepo_iconCarrier"> <title>stairs [#59]</title> <desc>Created with Sketch.</desc> <defs> </defs> <g
                                                                    id="Page-1" stroke="none" stroke-width="1"
                                                                    fill="none" fill-rule="evenodd"> <g
                                                                        id="Dribbble-Light-Preview"
                                                                        transform="translate(-420.000000, -7919.000000)"
                                                                        fill="CurrentColor"> <g id="icons"
                                                                                                transform="translate(56.000000, 160.000000)"> <path
                                                                                d="M382,7764 C382,7764.552 381.552,7765 381,7765 L378,7765 C376.896,7765 376,7765.895 376,7767 L376,7770 C376,7770.552 375.552,7771 375,7771 L372,7771 C370.896,7771 370,7771.895 370,7773 L370,7776 C370,7776.552 369.552,7777 369,7777 L367,7777 C366.448,7777 366,7776.552 366,7776 L366,7762 C366,7761.448 366.448,7761 367,7761 L381,7761 C381.552,7761 382,7761.448 382,7762 L382,7764 Z M382,7759 L366,7759 C364.896,7759 364,7759.895 364,7761 L364,7777 C364,7778.105 364.896,7779 366,7779 L370,7779 C371.104,7779 372,7778.105 372,7777.002 L372,7773.999 C372,7773.447 372.447,7773 372.999,7773 L376,7773 C377.105,7773 378,7772.105 378,7771 L378,7767.999 C378,7767.447 378.447,7767 378.999,7767 L382,7767 C383.105,7767 384,7766.105 384,7765 L384,7761 C384,7759.895 383.105,7759 382,7759 L382,7759 Z"
                                                                                id="stairs-[#59]"> </path> </g> </g> </g> </g></svg>
                                                        @lang('ui.step')
                                                    </span>
                        @endif

                        @if($ad->badges && in_array('special' , json_decode($ad->badges, true)))
                            <span
                                class="text-xs text-white px-2 me-2 py-1 rounded-md bg-[#E51542] font-medium absolute right-4 top-2 mt-2">
                                                    <svg class="size-4 inline-block" viewBox="0 0 24 24" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier"
                                                                                               stroke-width="0"></g><g
                                                            id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                            stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path
                                                                d="M12 3L14.0357 8.16153C14.2236 8.63799 14.3175 8.87622 14.4614 9.0771C14.5889 9.25516 14.7448 9.41106 14.9229 9.53859C15.1238 9.68245 15.362 9.77641 15.8385 9.96432L21 12L15.8385 14.0357C15.362 14.2236 15.1238 14.3175 14.9229 14.4614C14.7448 14.5889 14.5889 14.7448 14.4614 14.9229C14.3175 15.1238 14.2236 15.362 14.0357 15.8385L12 21L9.96432 15.8385C9.77641 15.362 9.68245 15.1238 9.53859 14.9229C9.41106 14.7448 9.25516 14.5889 9.0771 14.4614C8.87622 14.3175 8.63799 14.2236 8.16153 14.0357L3 12L8.16153 9.96432C8.63799 9.77641 8.87622 9.68245 9.0771 9.53859C9.25516 9.41106 9.41106 9.25516 9.53859 9.0771C9.68245 8.87622 9.77641 8.63799 9.96432 8.16153L12 3Z"
                                                                stroke="#fdd408" stroke-width="2" stroke-linecap="round"
                                                                stroke-linejoin="round"></path> </g></svg>
                                                    @lang('ads.special')
                                                    </span>
                        @endif

                        <div class="flex flex-row  relative ">
                            @if($ad->aparat_video)
                                <svg
                                    class="absolute left-2 bottom-2 me-auto dark:text-white rounded-full bg-white p-1 size-6 dark:bg-slate-900/50 z-10"
                                    viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                       stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path
                                            d="M16 10L18.5768 8.45392C19.3699 7.97803 19.7665 7.74009 20.0928 7.77051C20.3773 7.79703 20.6369 7.944 20.806 8.17433C21 8.43848 21 8.90095 21 9.8259V14.1741C21 15.099 21 15.5615 20.806 15.8257C20.6369 16.056 20.3773 16.203 20.0928 16.2295C19.7665 16.2599 19.3699 16.022 18.5768 15.5461L16 14M6.2 18H12.8C13.9201 18 14.4802 18 14.908 17.782C15.2843 17.5903 15.5903 17.2843 15.782 16.908C16 16.4802 16 15.9201 16 14.8V9.2C16 8.0799 16 7.51984 15.782 7.09202C15.5903 6.71569 15.2843 6.40973 14.908 6.21799C14.4802 6 13.9201 6 12.8 6H6.2C5.0799 6 4.51984 6 4.09202 6.21799C3.71569 6.40973 3.40973 6.71569 3.21799 7.09202C3 7.51984 3 8.07989 3 9.2V14.8C3 15.9201 3 16.4802 3.21799 16.908C3.40973 17.2843 3.71569 17.5903 4.09202 17.782C4.51984 18 5.07989 18 6.2 18Z"
                                            stroke="CurrentColor" stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                    </g>
                                </svg>
                            @endif

                            @if($ad->badges && in_array('shop' , json_decode($ad->badges, true)))
                                <svg
                                    class="absolute right-2 top-3 me-auto dark:text-white rounded-full bg-white p-1 size-6 dark:bg-slate-900/50"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                       stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path
                                            d="M3.5 11V14C3.5 17.7712 3.5 19.6569 4.67157 20.8284C5.84315 22 7.72876 22 11.5 22H12.5C16.2712 22 18.1569 22 19.3284 20.8284C20.5 19.6569 20.5 17.7712 20.5 14V11"
                                            stroke="CurrentColor" stroke-width="1.5"></path>
                                        <path
                                            d="M9.4998 2H14.4998L15.1515 8.51737C15.338 10.382 13.8737 12 11.9998 12C10.1259 12 8.6616 10.382 8.84806 8.51737L9.4998 2Z"
                                            stroke="CurrentColor" stroke-width="1.5"></path>
                                        <path
                                            d="M3.32975 5.35133C3.50783 4.46093 3.59687 4.01573 3.77791 3.65484C4.15938 2.89439 4.84579 2.33168 5.66628 2.10675C6.05567 2 6.50969 2 7.41771 2H9.50002L8.77549 9.24527C8.61911 10.8091 7.30318 12 5.73155 12C3.8011 12 2.35324 10.2339 2.73183 8.34093L3.32975 5.35133Z"
                                            stroke="CurrentColor" stroke-width="1.5"></path>
                                        <path
                                            d="M20.6703 5.35133C20.4922 4.46093 20.4031 4.01573 20.2221 3.65484C19.8406 2.89439 19.1542 2.33168 18.3337 2.10675C17.9443 2 17.4903 2 16.5823 2H14.5L15.2245 9.24527C15.3809 10.8091 16.6968 12 18.2685 12C20.1989 12 21.6468 10.2339 21.2682 8.34093L20.6703 5.35133Z"
                                            stroke="CurrentColor" stroke-width="1.5"></path>
                                        <path
                                            d="M9.5 21.5V18.5C9.5 17.5654 9.5 17.0981 9.70096 16.75C9.83261 16.522 10.022 16.3326 10.25 16.201C10.5981 16 11.0654 16 12 16C12.9346 16 13.4019 16 13.75 16.201C13.978 16.3326 14.1674 16.522 14.299 16.75C14.5 17.0981 14.5 17.5654 14.5 18.5V21.5"
                                            stroke="CurrentColor" stroke-width="1.5"
                                            stroke-linecap="round"></path>
                                    </g>
                                </svg>
                            @endif

                            <div class="p-3">
                                <h2 style="word-break: break-word"

                                    class="text-sm inline-block text-neutral-800 dark:text-white text-sm z-10 md:text-base font-medium">{{ str($ad->title)->words('11') }}</h2>
                                <br>
                                <div class="left-2 bottom-2 absolute">
                                </div>
                            </div>

                        </div>

                        <div
                            class="text-neutral-500 dark:text-sky-100 text-sm flex items-center absolute bottom-2 left-2 w-auto">
                            <div
                                class="inline me-2">
                            </div>

                            @if($ad->likes_count)
                                <div
                                    class="me-auto text-xs px-1 py-1 rounded-full flex-row flex items-center dark:text-neutral-400 text-rose-500 like_btn pr-2">
                                    <svg class="inline-block h-4 me-1"
                                         fill="CurrentColor" version="1.1"
                                         baseProfile="tiny" id="Layer_1"
                                         xmlns="http://www.w3.org/2000/svg"
                                         viewBox="-0.5 0.5 42 42" xml:space="preserve"><g
                                            id="SVGRepo_bgCarrier"
                                            stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier"
                                           stroke-linecap="round"
                                           stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path
                                                d="M20.938,10.725C14.51,0.796,1.5,6.205,1.5,17.021c0,8.122,17.836,20.827,19.438,22.479 C22.551,37.848,39.5,25.143,39.5,17.021C39.5,6.287,27.378,0.796,20.938,10.725z"></path>
                                        </g></svg>
                                    <span class="inline-block">{{ $ad->likes_count }}</span>
                                </div>
                            @endif

                            @if(!is_null($ad->price))
                                <div
                                    class="archive_ad_price inline ms-auto text-xs">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                         viewBox="0 0 24 24"
                                         stroke-width="1.5"
                                         stroke="currentColor" class="w-5 h-5 inline">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/>
                                    </svg>
                                    {{ $ad->numericPrice() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="flex-col flex gap-4">
            @foreach($requests as $ad)
                <div class="bg-white p-2 py-2 lg:px-4 rounded-lg shadow-sm dark:bg-slate-900">
                    <div
                        class="flex flex-row align-middle items-center justify-between bg-gradient-to-l from-slate-50 dark:from-gray-800 p-1 py-2 rounded-lg">
                        <svg class="size-10  inline-block "
                             viewBox="0 0 24 24"
                             fill="none"
                             xmlns="http://www.w3.org/2000/svg"
                             stroke="CurrentColor">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path
                                    d="M8 13H16C17.7107 13 19.1506 14.2804 19.3505 15.9795L20 21.5M8 13C5.2421 12.3871 3.06717 10.2687 2.38197 7.52787L2 6M8 13V18C8 19.8856 8 20.8284 8.58579 21.4142C9.17157 22 10.1144 22 12 22C13.8856 22 14.8284 22 15.4142 21.4142C16 20.8284 16 19.8856 16 18V17"
                                    stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                <circle cx="12" cy="6" r="4" stroke="CurrentColor" stroke-width="1.5"></circle>
                            </g>
                        </svg>
                        <div class="me-auto ms-2 text-sm flex flex-col">
                            {{ Str($ad->user->name)->words(4) }}
                            <span
                                class="text-neutral-800 text-sm  dark:text-white text-right">{{ Verta($ad->updated_at)->formatDifference() }}</span>
                        </div>

                        @include('wholesale::livewire.partials.purchase-request-contact-button', ['ad' => $ad])
                    </div>

                    <hr class="my-4 dark:border-slate-700 border-slate-300 w-full mx-auto">

                    <div class="inline">
                        <p class="block mb-2">
                            @lang('forms.requires_bulk_purchase')
                            <span class="font-medium text-rose-500">
                                @includeIf('wholesale::livewire.partials.purchase-request-category-name', ['ad' => $ad])
                                @if($ad->request_type ?? $ad->title)
                                    @lang('forms.of_type')
                                    {{ $ad->request_type ?? $ad->title }}
                                @endif
            </span>
                            @lang('forms.to_volume')
                            <span class="font-medium text-rose-500">
                {{ number_format($ad->quantity) ?? null }}
                                @switch($ad->unit)
                                    @case('kilogram')
                                        @lang('forms.kilogram')
                                        @break

                                    @case('metric_ton')
                                        @lang('forms.ton')
                                        @break

                                    @case('meter')
                                        @lang('forms.meter')
                                        @break

                                    @case('number')
                                        @lang('forms.number')
                                        @break

                                    @case('shell')
                                        @lang('forms.bundle')
                                        @break

                                    @case('board')
                                        @lang('forms.board')
                                        @break

                                    @case('ring')
                                        @lang('forms.ring')
                                        @break

                                    @case('unit')
                                        @lang('forms.unit')
                                        @break

                                    @case('branch')
                                        @lang('forms.branch')
                                        @break

                                    @case('strand')
                                        @lang('forms.string')
                                        @break

                                    @case('piece')
                                        @lang('forms.piece')
                                        @break

                                    @case('jean')
                                        @lang('forms.jeans')
                                        @break

                                    @case('gram')
                                        @lang('forms.gram')
                                        @break

                                    @case('mesghal')
                                        @lang('forms.mithqal')
                                        @break

                                    @case('yard')
                                        @lang('forms.yard')
                                        @break

                                    @case('head')
                                        @lang('forms.head')
                                        @break

                                    @case('origin')
                                        @lang('forms.stem')
                                        @break

                                    @case('cover')
                                        @lang('forms.volume')
                                        @break

                                    @case('leaf')
                                        @lang('forms.leaf')
                                        @break

                                    @case('pack')
                                        @lang('forms.package')
                                        @break

                                    @case('envelope')
                                        @lang('forms.envelope')
                                        @break

                                    @case('box')
                                        @lang('forms.box')
                                        @break
                                @endswitch
            </span>
                            @lang('forms.i_am')
                        </p>
                        @if($ad->request_title)
                            <h2 class="mb-2 text-lg font-semibold">{{ $ad->request_title }}</h2>
                        @endif
                        @if($ad->description)
                            <p class="mb-2 whitespace-pre-line text-sm text-slate-600 dark:text-slate-300">{{ $ad->description }}</p>
                        @endif
                        @includeIf('wholesale::livewire.partials.purchase-request-images', ['ad' => $ad])
                    </div>
                </div>
            @endforeach
        </div>

        @if((count($ads) == 0 && $type == 'ad') || count($requests) == 0 && $type == 'request')
            <div class="text-neutral-400 mt-10">
                @if($type == 'ad' && ($city_model ?? null))
                    <div
                        class="mx-auto max-w-2xl rounded-2xl border border-slate-200 bg-white p-5 text-center text-slate-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        <p class="text-lg font-semibold text-slate-900 dark:text-white">
                            در حال حاضر آگهی فعالی برای
                            "{{ $subCategory->name ?? $Category->name ?? $MainCategory->name }}"
                            در {{ $city_model->name }} ثبت نشده.
                        </p>
                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                            می‌توانید آگهی‌های استان {{ $city_model->province->name ?? '' }} یا شهرهای نزدیک را مشاهده
                            کنید.
                        </p>
                        <a href="{{ route('ad.create') }}" wire:navigate
                           class="mt-4 inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                            ثبت اولین آگهی
                        </a>
                    </div>
                @else
                    <p class="text-center text-lg font-semibold">@lang('forms.no_search_results')</p>
                @endif
                <svg id="notFoundIcon" class="w-60 mx-auto mt-10" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path
                            d="M8.9126 15.9336C10.1709 16.249 11.5985 16.2492 13.0351 15.8642C14.4717 15.4793 15.7079 14.7653 16.64 13.863"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                        <ellipse cx="14.5094" cy="9.77405" rx="1" ry="1.5" transform="rotate(-15 14.5094 9.77405)"
                                 fill="currentColor"></ellipse>
                        <ellipse cx="8.71402" cy="11.3278" rx="1" ry="1.5" transform="rotate(-15 8.71402 11.3278)"
                                 fill="currentColor"></ellipse>
                        <path
                            d="M20.7964 9.643C21.9075 13.7897 22.4631 15.863 21.5201 17.4964C20.577 19.1298 18.5037 19.6853 14.357 20.7964C10.2103 21.9075 8.13698 22.4631 6.50359 21.5201C4.87021 20.577 4.31466 18.5037 3.20356 14.357C2.09246 10.2103 1.53691 8.13698 2.47995 6.50359C3.42298 4.87021 5.49632 4.31466 9.643 3.20356C13.7897 2.09246 15.863 1.53691 17.4964 2.47995C18.5048 3.06212 19.1023 4.07505 19.6734 5.74061"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                        <path
                            d="M13 16.0004L13.478 16.9742C13.8393 17.7104 14.7249 18.0198 15.4661 17.6689C16.2223 17.311 16.5394 16.4035 16.1708 15.6524L15.7115 14.7168"
                            stroke="currentColor" stroke-width="1.5"></path>
                    </g>
                </svg>
            </div>
        @endif
        <svg viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill="none"
             class="hds-flight-icon--animation-loading mx-auto mt-10 w-12 h-12 animate-spin text-neutral-500 hidden my-16"
             wire:target="loadMore" wire:loading.class.remove="hidden">
            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
            <g id="SVGRepo_iconCarrier">
                <g fill="CurrentColor" fill-rule="evenodd" clip-rule="evenodd">
                    <path d="M8 1.5a6.5 6.5 0 100 13 6.5 6.5 0 000-13zM0 8a8 8 0 1116 0A8 8 0 010 8z"
                          opacity=".2"></path>
                    <path
                        d="M7.25.75A.75.75 0 018 0a8 8 0 018 8 .75.75 0 01-1.5 0A6.5 6.5 0 008 1.5a.75.75 0 01-.75-.75z"></path>
                </g>
            </g>
        </svg>
        @if($loadMoreButton)
            @if (($endReached ?? null))
                <p class="text-center bg-green-200 text-green-700 dark:bg-green-300 dark:text-green-800 mt-4 rounded-2xl py-2">
                    @lang('forms.all_ads_loaded')</p>
            @else
                <div x-intersect:enter="$wire.loadMore"></div>
            @endif
        @endif
    </div>

    @if($content)
        <div id="main_content"
             class="bg-white rounded-2xl p-4 dark:bg-slate-900 mx-auto mt-4 text-sm max-h-48 overflow-hidden relative duration-300">
            <div class="container mx-auto text-neutral-700 dark:text-neutral-200 relative">
                {!! $content !!}
                <div id="page_content_gradient_1"
                     class="bg-gradient from-white bg-gradient-to-t h-16 absolute top-32 w-full dark:from-slate-900">
                </div>
                <div id="page_content_gradient_2"
                     class="bg-gradient from-white bg-gradient-to-t h-16 absolute top-32 w-full dark:from-slate-900">
                </div>
                <div id="page_content_gradient_3"
                     class="bg-gradient from-white bg-gradient-to-t h-16 absolute top-32 w-full dark:from-slate-900">
                </div>
            </div>
        </div>
        <div class="mx-auto block rounded-b-full w-auto max-w-[80%] md:max-w-[50%] cursor-pointer z-20 text-center py-2"
             onclick="document.querySelector('#main_content').classList.remove('max-h-48');this.style.display = 'none';document.querySelector('#page_content_gradient_1').style.display = 'none';document.querySelector('#page_content_gradient_2').style.display = 'none';document.querySelector('#page_content_gradient_3').style.display = 'none';"
        >
                        <span class="text-sm">
                            @lang('forms.show_more')
                        </span>
            <svg class="size-6 mx-auto inline"
                 viewBox="0 0 24 24" fill="none"
                 xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <path d="M6 7L12 13L18 7" stroke="CurrentColor" stroke-width="2"></path>
                    <path d="M17 18L7 18" stroke="CurrentColor" stroke-width="2"></path>
                </g>
            </svg>
        </div>
    @endif

    <style>
        html {
            scroll-behavior: auto !important;
        }
    </style>
</div>
