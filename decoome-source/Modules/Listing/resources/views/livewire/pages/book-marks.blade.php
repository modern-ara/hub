<div class="container mx-auto">
    @php
        $base_url = \App\Helpers\Configs::get('use_ftp', 0)
            ? rtrim((string) \App\Helpers\Configs::get('FTP_BASE_URL', ''), '/')
            : null;
    @endphp
    @persist('bookmarks_bar')
    <div x-data="{ activeTab: 'bookmarks' }" role="tablist"

         wire:ignore
         class="font-medium bg-white p-1 md:p-2 mx-auto text-center rounded-lg mb-4 w-full md:w-auto flex flex-row md:items-stretch align-middle md:justify-evenly container text-sm md:text-base dark:bg-slate-900 dark:text-white shadow-md container mx-auto">
        <a wire:click="show_bookmarks"
           :class="{ 'bg-blue-500 dark:bg-blue-700 text-white': activeTab == 'bookmarks' }" id="bookmarks_tab"
           role="tab" class="p-1 py-2 md:p-2 rounded-lg cursor-pointer w-full duration-300"
           @click="activeTab = 'bookmarks' ; saveactiveTab('bookmarks')">@lang('messages.bookmarks')
            <svg class="inline size-4  ms-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                 stroke="CurrentColor">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <path
                        d="M12.89 5.87988H5.10999C3.39999 5.87988 2 7.27987 2 8.98987V20.3499C2 21.7999 3.04 22.4199 4.31 21.7099L8.23999 19.5199C8.65999 19.2899 9.34 19.2899 9.75 19.5199L13.68 21.7099C14.95 22.4199 15.99 21.7999 15.99 20.3499V8.98987C16 7.27987 14.6 5.87988 12.89 5.87988Z"
                        stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round"></path>
                    <path
                        d="M16 8.98987V20.3499C16 21.7999 14.96 22.4099 13.69 21.7099L9.76001 19.5199C9.34001 19.2899 8.65999 19.2899 8.23999 19.5199L4.31 21.7099C3.04 22.4099 2 21.7999 2 20.3499V8.98987C2 7.27987 3.39999 5.87988 5.10999 5.87988H12.89C14.6 5.87988 16 7.27987 16 8.98987Z"
                        stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round"></path>
                    <path opacity="0.4"
                          d="M22 5.10999V16.47C22 17.92 20.96 18.53 19.69 17.83L16 15.77V8.98999C16 7.27999 14.6 5.88 12.89 5.88H8V5.10999C8 3.39999 9.39999 2 11.11 2H18.89C20.6 2 22 3.39999 22 5.10999Z"
                          stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                          stroke-linejoin="round"></path>
                </g>
            </svg>
        </a>
        <a wire:click="show_notes"
           :class="{ 'bg-blue-500 dark:bg-blue-700 dark:text-white text-white': activeTab == 'notes' }"
           role="tab" class="p-1 dark:text-white py-2 md:p-2 rounded-lg cursor-pointer w-full duration-300"
           @click="activeTab = 'notes' ; saveactiveTab('notes')">@lang('messages.notes')
            <svg class="inline size-4  ms-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <path
                        d="M21.6602 10.44L20.6802 14.62C19.8402 18.23 18.1802 19.69 15.0602 19.39C14.5602 19.35 14.0202 19.26 13.4402 19.12L11.7602 18.72C7.59018 17.73 6.30018 15.67 7.28018 11.49L8.26018 7.30001C8.46018 6.45001 8.70018 5.71001 9.00018 5.10001C10.1702 2.68001 12.1602 2.03001 15.5002 2.82001L17.1702 3.21001C21.3602 4.19001 22.6402 6.26001 21.6602 10.44Z"
                        stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round"></path>
                    <path opacity="0.4"
                          d="M15.0603 19.3901C14.4403 19.8101 13.6603 20.1601 12.7103 20.4701L11.1303 20.9901C7.16034 22.2701 5.07034 21.2001 3.78034 17.2301L2.50034 13.2801C1.22034 9.3101 2.28034 7.2101 6.25034 5.9301L7.83034 5.4101C8.24034 5.2801 8.63034 5.1701 9.00034 5.1001C8.70034 5.7101 8.46034 6.4501 8.26034 7.3001L7.28034 11.4901C6.30034 15.6701 7.59034 17.7301 11.7603 18.7201L13.4403 19.1201C14.0203 19.2601 14.5603 19.3501 15.0603 19.3901Z"
                          stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                          stroke-linejoin="round"></path>
                    <path opacity="0.4" d="M12.6406 8.52979L17.4906 9.75979" stroke="CurrentColor" stroke-width="1.5"
                          stroke-linecap="round" stroke-linejoin="round"></path>
                    <path opacity="0.4" d="M11.6602 12.3999L14.5602 13.1399" stroke="CurrentColor" stroke-width="1.5"
                          stroke-linecap="round" stroke-linejoin="round"></path>
                </g>
            </svg>
        </a>
    </div>
    @endpersist

    <script>
        /*
        function saveActiveTab(tabName) {
            location.hash = tabName;
        }

        Livewire::on('livewire:load', function () {
            const activeTab = location.hash.substring(1);
            if (activeTab) {
                this.activeTab = activeTab;
            } else {
                this.activeTab = 'bookmarks';
            }
        });
         */
    </script>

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
        @foreach ($bookmarks as $bookmark)
            <div
                class="bg-white rounded-2xl shadow hover:shadow-gray-400 duration-200 hover:dark:shadow-gray-800 dark:bg-slate-900 dark:text-white py-2 px-2">
                <a id="{{ $bookmark->id }}" href="{{ route('ad.view', ['ad' => $bookmark->ad ?? '']) }}" wire:navigate>
                    <div class="flex flex-row  relative ">
                        <div class="p-1 flex-shrink-0">
                            <img alt="{{$bookmark->ad->title}}"
                                 class="rounded-lg object-cover object-center w-32 h-32 border border-solid dark:bg-gray-700"
                                 src="{{$base_url }}/storage/@if($bookmark->ad->images()->first())uploads/{{ $bookmark->ad->slug . '/thumb.webp' }}@else{{'photos/default_image.png'}}@endif"
                                 loading="lazy">
                        </div>
                        <div class="p-3">
                            @if ($bookmark->ad->status == 'published')
                                <span
                                    class="inline-flex items-center text-neutral-800 text-xs font-medium px-2.5 py-0.5 rounded-full dark:bg-green-900 dark:text-green-300 text-center align-middle absolute bottom-0 left-0">
                                    {{str_replace('قبل' , 'پیش' , Verta($bookmark->updated_at)->formatDifference()) }}
                                    @lang('ui.saved')
                </span>
                            @endif
                            <h2 style="word-break: break-word"
                                class=" inline-block md:text-base font-medium">{{ str($bookmark->ad->title)->words('16') }}</h2>
                            <br>
                            <div class="left-2 bottom-2 absolute">
                            </div>
                        </div>
                    </div>
                    <div
                        class="text-neutral-500 dark:text-sky-100 bg-slate-100 dark:bg-gray-800 p-1 rounded-md mt-1 text-sm w-full flex px-2">
                        <div class="inline me-auto">
                            <svg class="w-5 h-5 inline" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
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
                            {{ $bookmark->ad->city->name ?? null }}
                        </div>
                        <div class="inline ms-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                 stroke="currentColor" class="w-5 h-5 inline">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/>
                            </svg>
                            {{ $bookmark->ad->numericPrice() }}
                        </div>
                    </div>
                    @if($bookmark->note)
                        <div
                            class="bg-yellow-200 text-yellow-900 text-sm p-2 mt-2 rounded-lg dark:text-neutral-950">{{ $bookmark->note ?? '' }}</div>
                    @endif
                </a>
                <div class="flex flex-row gap-2">
                    <button onclick="copyLink({{ $bookmark->id }})"
                            class="text-center hover:border-none dark:hover:text-white hover:border-blue-500 hover:text-white hover:bg-blue-500 border-slate-300 dark:border-slate-700 mx-auto inline border-2 py-2 border-solid rounded-lg w-full text-neutral-500 mt-2 dark:text-neutral-300 text-base/8">@lang('ui.share')
                        <svg class="size-6 inline-block ms-2" viewBox="0 0 24 24" fill="none"
                             xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path
                                    d="M12.7917 15.7991L14.2223 14.3676C16.5926 11.9959 16.5926 8.15054 14.2223 5.7788C11.8521 3.40707 8.0091 3.40707 5.63885 5.7788L2.77769 8.64174C0.407436 11.0135 0.407436 14.8588 2.77769 17.2306C3.87688 18.3304 5.29279 18.9202 6.73165 19"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                                <path
                                    d="M11.2083 8.20092L9.77769 9.63239C7.40744 12.0041 7.40744 15.8495 9.77769 18.2212C12.1479 20.5929 15.9909 20.5929 18.3612 18.2212L21.2223 15.3583C23.5926 12.9865 23.5926 9.14118 21.2223 6.76945C20.1231 5.66957 18.7072 5.07976 17.2683 5"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                            </g>
                        </svg>
                    </button>
                    <button wire:click="remove_bookmark({{$bookmark->ad->id}})"
                            class="text-center hover:border-none dark:hover:text-white hover:bg-rose-500 border-slate-300 dark:border-slate-700 hover:border-red-500 hover:text-white mx-auto inline border-2 py-2 border-solid rounded-lg w-full text-neutral-500 dark:text-neutral-300 mt-2 text-base/8">@lang('ui.delete')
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
            </div>
        @endforeach
    </div>

    <script>
        function copyLink(id) {
            link = document.getElementById(id).href;

            navigator.share({
                url: link,
            })
                .then(() => console.log('Successful share'))
                .catch((error) => console.log('Error sharing', error));
        }

        /*
 navigator.clipboard.writeText(link).then(() => {
     // notice
 });
  */
    </script>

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
</div>
