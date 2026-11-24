<div class="container mx-auto">

    @if(session('ad_published') || app()->isLocal())
        <div class="relative overflow-hidden rounded-3xl mb-6">
            <div class="absolute inset-0 bg-gradient-to-r from-amber-300/60 via-yellow-200/40 to-emerald-200/40"></div>
            <div class="relative p-4 md:p-6 bg-white/70 dark:bg-slate-900/70 rounded-3xl">
                <div class="flex flex-col md:flex-row items-center gap-4">
                    <div
                        class="flex items-center justify-center size-12 md:size-14 rounded-2xl bg-emerald-500 text-white shadow-lg">
                        <svg class="size-7 md:size-8" viewBox="0 0 24 24" fill="none"
                             xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                            <path d="M5 13l4 4L19 7" stroke-width="2" stroke-linecap="round"
                                  stroke-linejoin="round"></path>
                        </svg>
                    </div>
                    <div class="text-center md:text-start">
                        <p class="text-base md:text-lg font-bold text-emerald-700 dark:text-emerald-300">
                            آگهی شما با موفقیت منتشر شد
                        </p>
                        <p class="text-sm md:text-base text-slate-700 dark:text-slate-200">
                            آگهی های پیشنهادی بر اساس نیاز شما
                        </p>
                    </div>
                    <div class="md:ms-auto text-xs md:text-sm text-slate-600 dark:text-slate-300">
                        همین حالا بهترین گزینه ها را ببینید
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if($top_content)
        {!! $top_content !!}
    @else
        <h1 class="mt-2 mb-2 font-semibold text-center md:text-lg md:mt-0">{{ $title }}</h1>
    @endif

    @livewire('listing::widgets.archives-categories-slider')

    <div wire:ignore>
        @if((count($subCategories)) && (((!\App\Helpers\Tools::isMobile() || \App\Helpers\Configs::get('MainPageCategoriesStyle' , 'svg') == 'image') && (!\App\Helpers\Configs::get('categories_in_side_bar' , 0))) || (\App\Helpers\Tools::isMobile() && \App\Helpers\Configs::get('homeScreen_Categories_style' , 'horizontal') == 'grid')))
            <div
                @class([
                                    'p-1 gap-2 md:gap-4 font-medium dark:text-neutral-200 mb-8 text-center container mx-auto items-stretch justify-center align-middle mt-4 text-xs scrollbar-hide',
                                    'grid grid-cols-4 md:grid-cols-6 lg:grid-cols-8 xl:grid-cols-10' => \App\Helpers\Configs::get('MainPageCategoriesStyle' , 'svg') == 'svg',
                                    'flex items-center flex-row align-center justify-center flex-wrap' => \App\Helpers\Configs::get('MainPageCategoriesStyle' , 'svg') == 'image'
                                    ])
            >
                @php
                    if (\App\Helpers\Configs::get('MainPageCategoriesStyle' , 'svg') == 'svg'){
                        $box_styles = 'size-16 p-4 dark:bg-slate-900/50 hover:dark:bg-slate-900 bg-white/70 hover:bg-white duration-100 ';
                    } else{
                        $box_styles = 'size-24 p-1';
                    }
                @endphp
                @foreach($subCategories as $category)
                    <a href="@if($level == 1) {{ route('showMainCategoryCountry' , ['MainCategory' => $MainCategory , 'Category' => $category]) }} @elseif($level == 2) {{ route('showMainCategoryCountry' , ['MainCategory' => $MainCategory , 'Category' => $category->category , 'SubCategory' => $category]) }} @elseif($level == 3) {{ route('ShowChildCategory' , ['MainCategory' => $MainCategory , 'Category' => request()->route()->Category, 'SubCategory' => $category->subCategory , 'ChildCategory' => $category]) }} @else # @endif"
                       wire:navigate
                       x-data="{ categoryVisible: false }"
                       x-init="$nextTick(() => setTimeout(() => categoryVisible = true, {{ min($loop->index, 11) * 35 }}))"
                       :class="categoryVisible ? 'opacity-100' : 'opacity-0'"
                       class="transition-opacity duration-150">
                        <div
                            class="mb-2 {{ $box_styles }} rounded-2xl mx-auto block hover:font-semibold">
                            @if($category->image_link && \App\Helpers\Configs::get('MainPageCategoriesStyle' , 'svg') == 'image')
                                <img src="{{ '/storage/' . ($category->image_link) }}"
                                     class="size-24 mx-auto max-w-24">
                            @elseif($category->svg)
                                {!! str_replace(['size-8' , 'my-2'] , '' , $category->svg) !!}
                            @else
                                <svg class="block mx-auto opacity-50" viewBox="0 0 24 24" fill="none"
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
            <div class="relative block w-full max-w-full mb-4 overflow-x-scroll scrollbar-hide">
                <div
                    class="grid justify-start w-full max-w-full min-w-0 mx-auto overflow-y-hidden shadow-xl dark:highlight-white/5 scrollbar-hide">
                    <div
                        class="flex flex-row justify-start w-full gap-4 overflow-x-auto overflow-y-hidden scrollbar-hide">
                        @foreach($subCategories as $category)
                            <a class="flex flex-row items-center justify-center w-auto px-4 py-2 align-middle duration-100 rounded-full dark:bg-slate-900/50 hover:dark:bg-slate-900 bg-white/50 hover:bg-white shrink-0 transition-opacity duration-150"
                               href="@if($level == 1) {{ route('showMainCategoryCountry' , ['MainCategory' => $MainCategory , 'Category' => $category]) }} @elseif($level == 2) {{ route('showMainCategoryCountry' , ['MainCategory' => $MainCategory , 'Category' => $Category , 'SubCategory' => $category]) }} @else # @endif"
                               wire:navigate
                               x-data="{ categoryVisible: false }"
                               x-init="$nextTick(() => setTimeout(() => categoryVisible = true, {{ min($loop->index, 11) * 35 }}))"
                               :class="categoryVisible ? 'opacity-100' : 'opacity-0'">


                                @if($category->image_link)
                                    <img src="{{ '/storage/' . ($category->image_link) }}"
                                         class="size-6 me-2">
                                @elseif($category->svg)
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
    </div>
    <div>

        @if(\App\Helpers\Configs::get('Wholesale_module',0))
            <div x-data="{ activeTab: 'ad' }" class="text-xs font-medium dark:text-white">

                <a href="{{ route('ad.create') }}" x-show="activeTab === 'ad'" wire:navigate
                   class="ms-auto font-medium text-sm block py-3 rounded-lg text-white md:max-w-64 text-center mb-2 {{-- hover:bg-blue-600 bg-blue-500 duration-200 --}} hover:bg-[#EB8800] bg-[#FFAE11]">
                    @lang('forms.submit_product')
                </a>


                <a href="{{ route('customer.new.request') }}" x-show="activeTab === 'request'" wire:navigate
                   class="ms-auto font-medium text-sm block py-3 rounded-lg text-white md:max-w-64 text-center mb-2 {{-- hover:bg-blue-600 bg-blue-500 duration-200 --}} hover:bg-[#EB8800] bg-[#FFAE11]">
                    @lang('forms.submit_purchase_request')
                </a>

                <div role="tablist"
                     class="container flex flex-row w-full p-1 mx-auto mb-4 text-center text-blue-800 align-middle bg-white rounded-lg shadow-md md:py-2 md:p-2 md:w-auto md:items-stretch md:justify-evenly md:text-base dark:bg-slate-600 dark:text-white"
                     data-has-alpine-state="true">
                    <div
                        :class="{ 'hover:bg-blue-600 bg-blue-500 text-white dark:bg-blue-600  dark:text-white': activeTab === 'ad' }"
                        role="tab" class="w-full p-1 py-2 rounded-lg cursor-pointer md:p-2"
                        @click="activeTab = 'ad';$wire.type = 'ad';$wire.changeType()">
                        <svg class="inline size-6" viewBox="0 0 24 24" fill="none"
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
                        role="tab" class="w-full p-1 py-2 rounded-lg cursor-pointer md:p-2"
                        @click="activeTab = 'request';$wire.type = 'request';$wire.changeType()">
                        <svg class="inline size-6" viewBox="0 0 24 24" fill="none"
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

        @if(\App\Helpers\Configs::get('CarAgency_module',0))
            <div x-data="{ activeTab: 'ad' }" class="text-xs font-medium dark:text-white">

                <a href="{{ route('ad.create') }}" x-show="activeTab === 'ad'" wire:navigate
                   class="ms-auto font-medium text-sm block py-3 rounded-lg text-white md:max-w-64 text-center mb-2 {{-- hover:bg-blue-600 bg-blue-500 duration-200 --}} hover:bg-[#EB8800] bg-[#FFAE11]">
                    @lang('ui.submit_ad')
                </a>


                <a href="{{ route('carAgency.new.request') }}" x-show="activeTab === 'request'" wire:navigate
                   class="ms-auto font-medium text-sm block py-3 rounded-lg text-white md:max-w-64 text-center mb-2 {{-- hover:bg-blue-600 bg-blue-500 duration-200 --}} hover:bg-[#EB8800] bg-[#FFAE11]">
                    @lang('forms.submit_purchase_request')
                </a>

                <div role="tablist"
                     class="container flex flex-row w-full p-1 mx-auto mb-4 text-center text-blue-800 align-middle bg-white rounded-lg shadow-md md:py-2 md:p-2 md:w-auto md:items-stretch md:justify-evenly md:text-base dark:bg-slate-600 dark:text-white"
                     data-has-alpine-state="true">
                    <div
                        :class="{ 'hover:bg-blue-600 bg-blue-500 text-white dark:bg-blue-600  dark:text-white': activeTab === 'ad' }"
                        role="tab" class="w-full p-1 py-2 rounded-lg cursor-pointer md:p-2"
                        @click="activeTab = 'ad';$wire.type = 'ad';$wire.changeType()">
                        <svg class="inline size-6" fill="CurrentColor" height="200px" width="200px" version="1.1"
                             id="Layer_1" xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 512 512" xml:space="preserve"><g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <g>
                                    <g>
                                        <path
                                            d="M486.399,0h-51.2c-6.793,0-13.303,2.697-18.099,7.501L223.146,201.429l-1.553-1.553 c-14.507-14.507-33.792-22.494-54.306-22.494s-39.799,7.987-54.306,22.494l-90.522,90.505c-29.943,29.943-29.943,78.669,0,108.612 l90.513,90.513C127.478,504.013,146.764,512,167.278,512c20.514,0,39.799-7.987,54.306-22.494l90.513-90.505 c29.943-29.943,29.943-78.669,0-108.612l-1.553-1.553L414.89,184.499c4.804-4.804,7.501-11.315,7.501-18.099v-25.6h25.6 c6.793,0,13.303-2.697,18.099-7.501l38.4-38.4c4.813-4.796,7.509-11.307,7.509-18.099V25.6C511.999,11.46,500.539,0,486.399,0z M294.006,380.894l-90.513,90.513c-10.001,9.992-23.108,14.993-36.207,14.993c-13.107,0-26.206-5.001-36.207-14.993 l-90.522-90.513c-19.994-19.994-19.994-52.412,0-72.405l90.513-90.513c10.001-10.001,23.1-14.993,36.207-14.993 c13.107,0,26.206,5.001,36.207,14.993l1.553,1.553l-18.372,18.364c-10.001,10.001-10.001,26.206,0,36.207l51.2,51.2 c5.009,5,11.563,7.501,18.116,7.501c6.554,0,13.107-2.5,18.099-7.501l18.372-18.372l1.553,1.562 C314,328.482,314,360.9,294.006,380.894z M447.999,115.2h-51.2v51.2L255.982,307.2l-51.2-51.2L435.19,25.6h51.2v51.2h0.009 L447.999,115.2z"></path>
                                    </g>
                                </g>
                                <g>
                                    <g>
                                        <path
                                            d="M140.773,318.174c-28.237,0-51.2,22.963-51.2,51.2s22.963,51.2,51.2,51.2s51.2-22.963,51.2-51.2 S169.01,318.174,140.773,318.174z M140.773,394.974c-14.114,0-25.6-11.486-25.6-25.6s11.486-25.6,25.6-25.6s25.6,11.486,25.6,25.6 S154.887,394.974,140.773,394.974z"></path>
                                    </g>
                                </g>
                            </g></svg>
                        @lang('forms.sellers')
                    </div>
                    <div
                        :class="{ 'hover:bg-blue-600 bg-blue-500 text-white dark:bg-blue-600  dark:text-white': activeTab === 'request' }"
                        role="tab" class="w-full p-1 py-2 rounded-lg cursor-pointer md:p-2"
                        @click="activeTab = 'request';$wire.type = 'request';$wire.changeType()">
                        <svg class="inline size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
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
                        @lang('ui.buyers')
                    </div>
                </div>
            </div>
        @endif

        @if(count($fields ?? []))
            @include('listing::ad.filters')
        @endif

        @php($archiveGridColsClass = filter_var(\App\Helpers\Configs::get('use_vertical_card', 0), FILTER_VALIDATE_BOOLEAN) ? 'lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6 gap-1 md:gap-1' : 'lg:grid-cols-1 xl:grid-cols-2 2xl:grid-cols-3 gap-2 md:gap-4')
        <div :class="grid ? '{{ $archiveGridColsClass }}' : 'container mx-auto'"
             id="home_items_box"
             class="container grid grid-cols-1 mx-auto md:grid-cols-1" wire:loading.class="blur-sm"
             wire:target="get_ads">
            @include('listing::livewire.components.archive' , [$ads])
        </div>

        <div class="flex flex-col gap-4">
            @if(\App\Helpers\Configs::get('Wholesale_module' , 0))
                @foreach($requests as $ad)
                    <div class="p-2 py-2 bg-white rounded-lg shadow-sm lg:px-4 dark:bg-slate-900">
                        <div
                            class="flex flex-row items-center justify-between p-1 py-2 align-middle rounded-lg bg-gradient-to-l from-slate-50 dark:from-gray-800">
                            <svg class="inline-block size-10 "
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
                            <div class="flex flex-col text-sm me-auto ms-2">
                                {{ Str($ad->user->name)->words(4) }}
                                <span
                                    class="text-sm text-right text-neutral-800 dark:text-white">{{ Verta($ad->updated_at)->formatDifference() }}</span>
                            </div>

                            @include('wholesale::livewire.partials.purchase-request-contact-button', ['ad' => $ad])
                        </div>

                        <hr class="w-full mx-auto my-4 dark:border-slate-700 border-slate-300">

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
                            @if($ad->request_title)<h2 class="mb-2 text-lg font-semibold">{{ $ad->request_title }}</h2>@endif
                            @if($ad->description)<p class="mb-2 whitespace-pre-line text-sm text-slate-600 dark:text-slate-300">{{ $ad->description }}</p>@endif
                            @includeIf('wholesale::livewire.partials.purchase-request-images', ['ad' => $ad])
                        </div>
                    </div>
                @endforeach
            @endif

            @if(\App\Helpers\Configs::get('CarAgency_module'))
                @foreach($requests as $ad)
                    <div class="p-2 py-2 bg-white rounded-lg shadow-sm lg:px-4 dark:bg-slate-900">
                        <div
                            class="flex flex-row items-center justify-between p-1 py-2 align-middle rounded-lg bg-gradient-to-l from-slate-50 dark:from-gray-800">
                            <svg class="inline-block size-10 "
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
                            <div class="flex flex-col text-sm me-auto ms-2">
                                {{ Str($ad->user->name)->words(4) }}
                                <span
                                    class="text-sm text-right text-neutral-800 dark:text-white">{{ Verta($ad->updated_at)->formatDifference() }}</span>
                            </div>

                            @include('wholesale::livewire.partials.purchase-request-contact-button', ['ad' => $ad])
                        </div>

                        <hr class="w-full mx-auto my-4 dark:border-slate-700 border-slate-300">

                        <div class="inline">
                            <p class="inline-block">
                                @lang('forms.buyer')
                                <span class="font-medium">
{{ $ad->title }}
</span>
                                @lang('forms.i_am')
                            </p>
                        </div>
                    </div>
                @endforeach
            @endif

        </div>

        @if((count($ads) == 0 && $type == 'ad') || count($requests) == 0 && $type == 'request')
            <div class="mt-10 text-neutral-400">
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
                    <p class="text-lg font-semibold text-center">@lang('forms.no_search_results')</p>
                @endif
                <svg id="notFoundIcon" class="mx-auto mt-10 w-60" viewBox="0 0 24 24" fill="none"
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
             class="hidden w-12 h-12 mx-auto my-16 mt-10 hds-flight-icon--animation-loading animate-spin text-neutral-500"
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
                <p class="py-2 mt-4 text-center text-green-700 bg-green-200 dark:bg-green-300 dark:text-green-800 rounded-2xl">
                    @lang('forms.all_ads_loaded')</p>
            @else
                <div x-intersect:enter="$wire.loadMore"></div>
            @endif
        @endif
    </div>

    @if($content)
        <div id="main_content"
             class="relative p-4 mx-auto mt-4 overflow-hidden text-sm duration-300 bg-white rounded-2xl dark:bg-slate-900 max-h-48">
            <div class="container relative mx-auto text-neutral-700 dark:text-neutral-200">
                {!! $content !!}
                <div id="page_content_gradient_1"
                     class="absolute w-full h-16 bg-gradient from-white bg-gradient-to-t top-32 dark:from-slate-900">
                </div>
                <div id="page_content_gradient_2"
                     class="absolute w-full h-16 bg-gradient from-white bg-gradient-to-t top-32 dark:from-slate-900">
                </div>
                <div id="page_content_gradient_3"
                     class="absolute w-full h-16 bg-gradient from-white bg-gradient-to-t top-32 dark:from-slate-900">
                </div>
            </div>
        </div>
        <div class="mx-auto block rounded-b-full w-auto max-w-[80%] md:max-w-[50%] cursor-pointer z-20 text-center py-2"
             onclick="document.querySelector('#main_content').classList.remove('max-h-48');this.style.display = 'none';document.querySelector('#page_content_gradient_1').style.display = 'none';document.querySelector('#page_content_gradient_2').style.display = 'none';document.querySelector('#page_content_gradient_3').style.display = 'none';"
        >
<span class="text-sm">
@lang('forms.show_more')
</span>
            <svg class="inline mx-auto size-6"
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

    @if(\App\Helpers\Configs::get('Tags_module' , 0))
        @include('tags::category_tags')
    @endif

    <style>
        html {
            scroll-behavior: auto !important;
        }
    </style>
    <script>
        function getViewedAds() {
            const viewedAds = JSON.parse(localStorage.getItem('viewed_ads')) || [];

            viewedAds.forEach(function (slug) {
                const el = document.querySelector(`#ad-${slug} .viewed-label`);
                if (el) {
                    el.style.display = 'inline';
                }
            });
        }
    </script>
</div>


