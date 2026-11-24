<div class="mx-auto container">

    <div
        class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
        @lang('settings.archived_ads_info')
    </div>

    <button wire:click="bulkRemove()" wire:confirm="@lang('ui.are_you_sure')"
            class="bg-rose-500 container mx-auto block w-full text-white mb-4 rounded-lg py-2">
        @lang('ui.delete_all')
        <svg class="size-6 inline" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" version="1.1" fill="none"
             stroke="CurrentColor"
             stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5">
            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
            <g id="SVGRepo_iconCarrier">
                <path d="m1.75 9.75 2.5 2.5m3.5-4 2.5-2.5m-4.5 4 2.5 2.5 6-6.5"></path>
            </g>
        </svg>
    </button>

    @persist('admin_ads_switcher')
    <div x-data="{ activeTab: 'awaiting' }" role="tablist"
         class="bg-white p-1 md:p-2 mx-auto text-center rounded-lg mb-4 text-blue-800 w-full md:w-auto flex flex-row md:items-stretch align-middle md:justify-evenly container text-sm md:text-base dark:bg-slate-900 dark:text-white shadow-md">
        <a wire:click="show_awaiting"
           :class="{ 'bg-blue-500 dark:bg-blue-700 dark:text-white text-white': activeTab === 'awaiting' }"
           role="tab" class="p-1 py-2 md:p-2 rounded-lg cursor-pointer w-full duration-300"
           @click="activeTab = 'awaiting'">
            @lang('ads.awaiting')
            <svg class="hidden md:inline size-4  ms-2" viewBox="0 0 24 24" fill="none"
                 xmlns="http://www.w3.org/2000/svg">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <path opacity="0.5"
                          d="M3.46447 20.5355C4.92893 22 7.28595 22 12 22C16.714 22 19.0711 22 20.5355 20.5355C22 19.0711 22 16.714 22 12C22 7.28595 22 4.92893 20.5355 3.46447C19.0711 2 16.714 2 12 2C7.28595 2 4.92893 2 3.46447 3.46447C2 4.92893 2 7.28595 2 12C2 16.714 2 19.0711 3.46447 20.5355Z"
                          fill="CurrentColor"></path>
                    <path fill-rule="evenodd" clip-rule="evenodd"
                          d="M12 7.25C12.4142 7.25 12.75 7.58579 12.75 8V11.6893L15.0303 13.9697C15.3232 14.2626 15.3232 14.7374 15.0303 15.0303C14.7374 15.3232 14.2626 15.3232 13.9697 15.0303L11.4697 12.5303C11.329 12.3897 11.25 12.1989 11.25 12V8C11.25 7.58579 11.5858 7.25 12 7.25Z"
                          fill="CurrentColor"></path>
                </g>
            </svg>
        </a>
        <a wire:click="show_confirmed"
           :class="{ 'bg-blue-500 dark:bg-blue-700 dark:text-white text-white': activeTab === 'published' }"
           role="tab" class="p-1 py-2 md:p-2 rounded-lg cursor-pointer w-full duration-300"
           @click="activeTab = 'published'">
            @lang('ads.published')
            <svg class="hidden md:inline size-4  ms-2" viewBox="0 0 24 24" fill="none"
                 xmlns="http://www.w3.org/2000/svg">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <path opacity="0.4"
                          d="M16.19 2H7.81C4.17 2 2 4.17 2 7.81V16.18C2 19.83 4.17 22 7.81 22H16.18C19.82 22 21.99 19.83 21.99 16.19V7.81C22 4.17 19.83 2 16.19 2Z"
                          fill="CurrentColor"></path>
                    <path
                        d="M10.5795 15.5801C10.3795 15.5801 10.1895 15.5001 10.0495 15.3601L7.21945 12.5301C6.92945 12.2401 6.92945 11.7601 7.21945 11.4701C7.50945 11.1801 7.98945 11.1801 8.27945 11.4701L10.5795 13.7701L15.7195 8.6301C16.0095 8.3401 16.4895 8.3401 16.7795 8.6301C17.0695 8.9201 17.0695 9.4001 16.7795 9.6901L11.1095 15.3601C10.9695 15.5001 10.7795 15.5801 10.5795 15.5801Z"
                        fill="CurrentColor"></path>
                </g>
            </svg>
        </a>
        <a wire:click="show_rejected"
           :class="{ 'bg-blue-500 dark:bg-blue-700 dark:text-white text-white': activeTab === 'rejected' }" role="tab"
           class="p-1 py-2 md:p-2 rounded-lg cursor-pointer w-full duration-300"
           @click="activeTab = 'rejected'">@lang('ads.rejected')
            <svg class="hidden md:inline size-4  ms-2" viewBox="0 0 24 24" fill="none"
                 xmlns="http://www.w3.org/2000/svg">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <path opacity="0.5"
                          d="M12 2C7.28595 2 4.92893 2 3.46447 3.46447C2 4.92893 2 7.28595 2 12C2 16.714 2 19.0711 3.46447 20.5355C4.92893 22 7.28595 22 12 22C16.714 22 19.0711 22 20.5355 20.5355C22 19.0711 22 16.714 22 12C22 7.28595 22 4.92893 20.5355 3.46447C19.0711 2 16.714 2 12 2Z"
                          fill="CurrentColor"></path>
                    <path
                        d="M12 6.25C12.4142 6.25 12.75 6.58579 12.75 7V13C12.75 13.4142 12.4142 13.75 12 13.75C11.5858 13.75 11.25 13.4142 11.25 13V7C11.25 6.58579 11.5858 6.25 12 6.25Z"
                        fill="CurrentColor"></path>
                    <path
                        d="M12 17C12.5523 17 13 16.5523 13 16C13 15.4477 12.5523 15 12 15C11.4477 15 11 15.4477 11 16C11 16.5523 11.4477 17 12 17Z"
                        fill="CurrentColor"></path>
                </g>
            </svg>
        </a>
    </div>
    @endpersist

    <div class="relative">
        <div class="absolute right-0 top-8 w-full z-50" wire:loading>
            <svg viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill="none"
                 class="hds-flight-icon--animation-loading mx-auto mt-32 w-20 h-20 animate-spin text-neutral-500">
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
        </div>
    </div>

    <div class="grid grid-cols-1  md:grid-cols-1 lg:grid-cols-1 xl:grid-cols-2 2xl:grid-cols-3 gap-4 md:gap-6"
         wire:loading.class="blur-sm">
        @foreach ($ads as $ad)
            <div
                class="bg-white rounded-2xl shadow hover:shadow-gray-400 duration-200 hover:dark:shadow-gray-800 dark:bg-slate-900 dark:text-white py-2 px-2">
                <a id="{{ $ad->id }}" href="{{ route('ad.edit', ['ad' => $ad]) }}" wire:navigate>
                    <div class="flex flex-row  relative">
                        <div class="p-1 flex-shrink-0">
                            @if($ad->status != 'awaiting' || (!count($ad->images)))
                                <img alt="{{$ad->title}}"
                                     class="rounded-lg object-cover object-center w-32 h-32 border border-solid dark:bg-gray-700"
                                     src="/storage/@if($ad->thumb)uploads/{{ $ad->slug . '/thumb.webp' }}@else{{'photos/default_image.png'}}@endif"
                                     loading="lazy">
                            @endif
                        </div>
                        <div class="p-3">
                            @if ($ad->status == 'published')
                                <span
                                    class="inline-flex items-center text-neutral-800 text-xs font-medium px-2.5 py-0.5 rounded-full dark:bg-green-900 dark:text-green-300 text-center align-middle absolute bottom-0 left-0">
                     {{ Verta($ad->updated_at)->formatDifference() }}
                </span>
                            @endif
                            <h2 style="word-break: break-word"
                                class=" inline-block md:text-base font-medium">{{ str($ad->title)->words('16') }}</h2>
                            <br>
                            <div class="left-2 bottom-2 absolute">
                            </div>
                        </div>
                    </div>

                    @if($ad->status == 'awaiting' && count($ad->images))
                        <div class="flex flex-row gap-4 my-2 flex-wrap justify-between items-stretch p-2 rounded-lg">
                            @foreach($ad->images as $image)
                                <img class="size-24 inline rounded-lg" src="{{ '/storage/' . $image->path }}" alt="">
                            @endforeach
                        </div>
                    @endif

                    @if($ad->reject_reason && ($ad->status == 'rejected'))
                        <div
                            class="bg-rose-200 text-rose-900 text-sm p-2 mt-2 rounded-lg dark:bg-rose-800 dark:text-white">
                            @lang('adManagement.rejection_reason_label') : {{ $ad->reject_reason ?? '' }}</div>
                    @endif

                    @if($ad->status == 'awaiting')
                        <div style="word-break: break-word"
                             class="bg-green-200 text-green-900 text-sm p-2 mt-2 rounded-lg dark:bg-green-800 dark:text-white">{{ $ad->description ?? '' }}</div>
                    @endif

                    <div
                        class="text-neutral-500 dark:text-sky-100 bg-slate-100 dark:bg-slate-900 p-1 rounded-md mt-1 text-sm w-full flex px-2">
                        <div class="inline me-auto">
                            <svg class="w-5 h-5 inline" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                n
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M12 13.4299C13.7231 13.4299 15.12 12.0331 15.12 10.3099C15.12 8.58681 13.7231 7.18994 12 7.18994C10.2769 7.18994 8.88 8.58681 8.88 10.3099C8.88 12.0331 10.2769 13.4299 12 13.4299Z"
                                        stroke="currentColor" stroke-width="1.5"></path>
                                    <path
                                        d="M3.62001 8.49C5.59001 -0.169998 18.42 -0.159997 20.38 8.5C21.53 13.58 18.37 17.88 15.6 20.54C13.59 22.48 10.41 22.48 8.39001 20.54C5.63001 17.88 2.47001 13.57 3.62001 8.49Z"
                                        stroke="currentColor" stroke-width="1.5"></path>
                                </g>
                            </svg>
                            {{ $ad->city_name }}
                        </div>
                        @if($ad->price)
                            <div class="inline ms-auto">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5"
                                     stroke="currentColor" class="w-5 h-5 inline">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/>
                                </svg>
                                {{ $ad->numericPrice() }}
                            </div>
                        @endif
                    </div>

                </a>
                <div class="flex flex-row gap-2">
                    <a href="{{ route('ad.view' , ['ad' => $ad]) }}"
                       class="text-center hover:border-none dark:hover:text-white hover:border-blue-500 hover:text-white hover:bg-blue-500 border-slate-300 dark:border-slate-700 mx-auto inline border-2 py-2 border-solid rounded-lg w-full text-neutral-500 mt-2 dark:text-neutral-300 text-base/8"
                       wire:navigate>@lang('ui.view')
                        <svg class="size-6 inline-block ms-2" viewBox="0 0 24 24" fill="none"
                             xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path d="M10 22C6.22876 22 4.34315 22 3.17157 20.8284C2 19.6569 2 18.7712 2 15"
                                      stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                <path d="M22 15C22 18.7712 22 19.6569 20.8284 20.8284C19.6569 22 17.7712 22 14 22"
                                      stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                <path d="M14 2C17.7712 2 19.6569 2 20.8284 3.17157C22 4.34315 22 5.22876 22 9"
                                      stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                <path d="M10 2C6.22876 2 4.34315 2 3.17157 3.17157C2 4.34315 2 5.22876 2 9"
                                      stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                <path
                                    d="M5.89243 14.0598C5.29748 13.3697 5 13.0246 5 12C5 10.9754 5.29747 10.6303 5.89242 9.94021C7.08037 8.56222 9.07268 7 12 7C14.9273 7 16.9196 8.56222 18.1076 9.94021C18.7025 10.6303 19 10.9754 19 12C19 13.0246 18.7025 13.3697 18.1076 14.0598C16.9196 15.4378 14.9273 17 12 17C9.07268 17 7.08038 15.4378 5.89243 14.0598Z"
                                    stroke="CurrentColor" stroke-width="1.5"></path>
                                <circle cx="12" cy="12" r="2" stroke="CurrentColor" stroke-width="1.5"></circle>
                            </g>
                        </svg>
                    </a>
                    <button wire:click="forceDelete('{{ $ad->id }}')" wire:confirm="@lang('ui.are_you_sure')"
                            class="text-center hover:border-none dark:hover:text-white hover:bg-rose-500 border-slate-300 dark:border-slate-700 hover:border-red-500 hover:text-white mx-auto inline border-2 py-2 border-solid rounded-lg w-full text-neutral-500 dark:text-neutral-300 mt-2 text-base/8"
                            wire:navigate>@lang('ui.force_delete')
                        <svg class="size-6 inline-block ms-2" viewBox="0 0 24 24" version="1.1"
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
                    </button>
                </div>
                <button wire:click="restore('{{ $ad->id }}')" wire:confirm="@lang('ui.are_you_sure')"
                        class="text-yellow-400 w-full block text-center dark:hover:text-white border-slate-300 font-semibold dark:border-slate-700 hover:text-white mx-auto border-2 py-2 border-solid rounded-lg dark:text-neutral-300 mt-2 text-base/8"
                        wire:navigate>@text('ui.restore')
                    <svg class=" size-6 inline-block" fill="CurrentColor" viewBox="0 0 64 64" version="1.1"
                         xmlns="http://www.w3.org/2000/svg"
                         xml:space="preserve" xmlns:serif="http://www.serif.com/"
                         style="fill-rule:evenodd;clip-rule:evenodd;stroke-linejoin:round;stroke-miterlimit:2;"><g
                            id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <rect id="Icons" x="-192" y="-256" width="1280" height="800" style="fill:none;"></rect>
                            <g id="Icons1" serif:id="Icons">
                                <g id="Strike"></g>
                                <g id="H1"></g>
                                <g id="H2"></g>
                                <g id="H3"></g>
                                <g id="list-ul"></g>
                                <g id="hamburger-1"></g>
                                <g id="hamburger-2"></g>
                                <g id="list-ol"></g>
                                <g id="list-task"></g>
                                <g id="trash"></g>
                                <g id="vertical-menu"></g>
                                <g id="horizontal-menu"></g>
                                <g id="sidebar-2"></g>
                                <g id="Pen"></g>
                                <g id="Pen1" serif:id="Pen"></g>
                                <g id="clock"></g>
                                <g id="external-link"></g>
                                <g id="hr"></g>
                                <g id="info"></g>
                                <g id="warning"></g>
                                <g id="plus-circle"></g>
                                <g id="minus-circle"></g>
                                <g id="vue"></g>
                                <g id="cog"></g>
                                <g id="logo"></g>
                                <path
                                    d="M49.71,20.332l0,29.11c-0.043,3.347 -2.864,6.296 -6.277,6.427c-7.463,0.096 -14.927,0.002 -22.391,0.002c-3.396,-0.043 -6.385,-2.959 -6.429,-6.429l0,-29.11l-4.443,0l0,-4l9.106,0l0,-1.992c0.043,-3.347 2.865,-6.296 6.278,-6.428c3.071,-0.039 10.144,-0.039 13.215,0c3.346,0.129 6.234,3.013 6.277,6.428l0,1.992l9.106,0l0,4l-4.442,0Zm-4,0l-27.099,0c-0.014,9.72 -0.122,19.44 0.003,29.159c0.048,1.251 1.125,2.331 2.379,2.379c7.445,0.096 14.892,0.096 22.337,0c1.273,-0.049 2.363,-1.162 2.38,-2.454l0,-29.084Zm-11.545,28.938l-4.005,0l0,-19.109l-7.414,7.413l-2.832,-2.832l12.246,-12.246l0.001,0.001l0.001,-0.001l12.247,12.246l-2.833,2.832l-7.411,-7.411l0,19.107Zm6.845,-32.938c-0.014,-0.831 0,-1.973 0,-1.973c0,0 -0.059,-2.418 -2.344,-2.448c-3.003,-0.038 -10.007,-0.038 -13.01,0c-1.273,0.049 -2.363,1.163 -2.38,2.455l0,1.966l17.734,0Z"
                                    style="fill-rule:nonzero;"></path>
                                <g id="radio-check"></g>
                                <g id="eye-slash"></g>
                                <g id="eye"></g>
                                <g id="toggle-off"></g>
                                <g id="shredder"></g>
                                <g id="spinner--loading--dots-" serif:id="spinner [loading, dots]"></g>
                                <g id="react"></g>
                                <g id="check-selected"></g>
                                <g id="turn-off"></g>
                                <g id="code-block"></g>
                                <g id="user"></g>
                                <g id="coffee-bean"></g>
                                <g id="coffee-beans">
                                    <g id="coffee-bean1" serif:id="coffee-bean"></g>
                                </g>
                                <g id="coffee-bean-filled"></g>
                                <g id="coffee-beans-filled">
                                    <g id="coffee-bean2" serif:id="coffee-bean"></g>
                                </g>
                                <g id="clipboard"></g>
                                <g id="clipboard-paste"></g>
                                <g id="clipboard-copy"></g>
                                <g id="Layer1"></g>
                            </g>
                        </g></svg>
                </button>
            </div>
        @endforeach

        {{--
        @if($bookmark->ads->count() == 0)
            <div class="text-neutral-400 mt-10">
                <p class="text-center text-lg font-semibold">@lang('dashboard.no_results_message')</p>
                <svg id="notFoundIcon" class="w-60 mx-auto mt-10" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M8.9126 15.9336C10.1709 16.249 11.5985 16.2492 13.0351 15.8642C14.4717 15.4793 15.7079 14.7653 16.64 13.863" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path> <ellipse cx="14.5094" cy="9.77405" rx="1" ry="1.5" transform="rotate(-15 14.5094 9.77405)" fill="currentColor"></ellipse> <ellipse cx="8.71402" cy="11.3278" rx="1" ry="1.5" transform="rotate(-15 8.71402 11.3278)" fill="currentColor"></ellipse> <path d="M20.7964 9.643C21.9075 13.7897 22.4631 15.863 21.5201 17.4964C20.577 19.1298 18.5037 19.6853 14.357 20.7964C10.2103 21.9075 8.13698 22.4631 6.50359 21.5201C4.87021 20.577 4.31466 18.5037 3.20356 14.357C2.09246 10.2103 1.53691 8.13698 2.47995 6.50359C3.42298 4.87021 5.49632 4.31466 9.643 3.20356C13.7897 2.09246 15.863 1.53691 17.4964 2.47995C18.5048 3.06212 19.1023 4.07505 19.6734 5.74061" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path> <path d="M13 16.0004L13.478 16.9742C13.8393 17.7104 14.7249 18.0198 15.4661 17.6689C16.2223 17.311 16.5394 16.4035 16.1708 15.6524L15.7115 14.7168" stroke="currentColor" stroke-width="1.5"></path> </g></svg>
            </div>
        @endif

        @if($loadMoreButton)
            @if ($endReached)
                <p class="text-center bg-green-200 text-green-700 dark:bg-green-300 dark:text-green-800 mt-4 rounded-2xl py-2"> @lang('dashboard.all_ads_loaded_message')</p>
            @else
                <button class="block mt-4 mx-auto rounded-md bg-blue-400 dark:bg-blue-800 text-white py-2 w-48" id="loadmore" wire:click="loadMore">
                    @lang('dashboard.load_more_button')
                </button>
            @endif
        @endif

        <script>
            var container = document.querySelector("#loadmore");
            if(!isSafari){
                // i hate Safari
                container.addEventListener("scroll", function() {
                    var scrollTop = window.scrollY;
                    var scrollHeight = document.body.scrollHeight;
                    if (scrollTop + container.clientHeight >= scrollHeight) {
                        document.querySelector('#loadmore').click();
                    }
                });

                window.onscroll = function(ev) {
                    if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight) {
                        document.querySelector('#loadmore').click();
                        Livewire.emit('loadMore');
                    }
                };
            }
        </script>
        --}}
    </div>


    @if($no_result)
        <div wire:loading.class="blur-sm"
             class="text-center bg-white dark:bg-slate-900 py-20 rounded-2xl mx-auto container text-neutral-500 dark:text-neutral-300">
            <p class="text-center text-lg font-semibold"> @lang('ui.no_result')</p>
            <svg class="size-24 inline-block mx-auto  mx-auto" viewBox="0 0 24 24" fill="none"
                 xmlns="http://www.w3.org/2000/svg">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                          d="M11.5 21H12.5C16.2712 21 18.1569 21 19.3284 19.8284C20.5 18.6569 20.5 16.7713 20.5 13V6.99805C20.3548 7.00008 20.1509 7.00005 20 7.00002H4C3.84905 7.00005 3.6452 7.00008 3.5 6.99805V13C3.5 16.7713 3.5 18.6569 4.67157 19.8284C5.84315 21 7.72876 21 11.5 21ZM9.07612 11.1173C9 11.3011 9 11.5341 9 12C9 12.4659 9 12.6989 9.07612 12.8827C9.17761 13.1277 9.37229 13.3224 9.61732 13.4239C9.80109 13.5 10.0341 13.5 10.5 13.5H13.5C13.9659 13.5 14.1989 13.5 14.3827 13.4239C14.6277 13.3224 14.8224 13.1277 14.9239 12.8827C15 12.6989 15 12.4659 15 12C15 11.5341 15 11.3011 14.9239 11.1173C14.8224 10.8723 14.6277 10.6776 14.3827 10.5761C14.1989 10.5 13.9659 10.5 13.5 10.5H10.5C10.0341 10.5 9.80109 10.5 9.61732 10.5761C9.37229 10.6776 9.17761 10.8723 9.07612 11.1173Z"
                          fill="CurrentColor"></path>
                    <g opacity="0.5">
                        <path
                            d="M2 5C2 4.05719 2 3.58579 2.29289 3.29289C2.58579 3 3.05719 3 4 3H20C20.9428 3 21.4142 3 21.7071 3.29289C22 3.58579 22 4.05719 22 5C22 5.94281 22 6.41421 21.7071 6.70711C21.4142 7 20.9428 7 20 7H4C3.05719 7 2.58579 7 2.29289 6.70711C2 6.41421 2 5.94281 2 5Z"
                            fill="CurrentColor"></path>
                    </g>
                </g>
            </svg>
        </div>
    @endif

    @if($show_load_more_button)
        <div x-intersect:enter="$wire.load_more"></div>
    @endif

</div>
