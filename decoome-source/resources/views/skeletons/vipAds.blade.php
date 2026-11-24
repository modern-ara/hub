<div class="container mx-auto">
    <div
        class="bg-white dark:bg-gray-800 p-2 py-4 rounded-2xl dark:text-neutral-200 text-neutral-600 shadow-sm my-4"
        style="max-height: 400px !important; min-height: 400px !important;">
        <div class="flex items-center align-middle mb-2 flex-wrap">
            <h2 class="font-semibold text-xl ms-8 text-blue-500 dark:text-blue-700">جایگاه ویژه</h2>
            <svg class="size-8 ms-4 animate-pulse text-blue-500 dark:text-blue-700" viewBox="0 0 24 24" fill="none"
                 xmlns="http://www.w3.org/2000/svg">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <path opacity="0.5"
                          d="M12.8324 21.8013C15.9583 21.1747 20 18.926 20 13.1112C20 7.8196 16.1267 4.29593 13.3415 2.67685C12.7235 2.31757 12 2.79006 12 3.50492V5.3334C12 6.77526 11.3938 9.40711 9.70932 10.5018C8.84932 11.0607 7.92052 10.2242 7.816 9.20388L7.73017 8.36604C7.6304 7.39203 6.63841 6.80075 5.85996 7.3946C4.46147 8.46144 3 10.3296 3 13.1112C3 20.2223 8.28889 22.0001 10.9333 22.0001C11.0871 22.0001 11.2488 21.9955 11.4171 21.9858C11.863 21.9296 11.4171 22.085 12.8324 21.8013Z"
                          fill="currentColor"></path>
                    <path
                        d="M8 18.4442C8 21.064 10.1113 21.8742 11.4171 21.9858C11.863 21.9296 11.4171 22.085 12.8324 21.8013C13.871 21.4343 15 20.4922 15 18.4442C15 17.1465 14.1814 16.3459 13.5401 15.9711C13.3439 15.8564 13.1161 16.0008 13.0985 16.2273C13.0429 16.9454 12.3534 17.5174 11.8836 16.9714C11.4685 16.4889 11.2941 15.784 11.2941 15.3331V14.7439C11.2941 14.3887 10.9365 14.1533 10.631 14.3346C9.49507 15.0085 8 16.3949 8 18.4442Z"
                        fill="currentColor"></path>
                </g>
            </svg>

            <div class="hidden md:block ms-auto md:flex flex-row align-middle gap-6">
                <button onclick="document.querySelector('#carousel_vip_ads').scrollLeft += 670;">
                    <svg class="size-6 opacity-50" viewBox="0 0 24 24" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path opacity="0.5" fill-rule="evenodd" clip-rule="evenodd"
                                  d="M3.25 12C3.25 11.5858 3.58579 11.25 4 11.25H13.25V12.75H4C3.58579 12.75 3.25 12.4142 3.25 12Z"
                                  fill="CurrentColor"></path>
                            <path
                                d="M13.25 12.75V18C13.25 18.3034 13.4327 18.5768 13.713 18.6929C13.9932 18.809 14.3158 18.7449 14.5303 18.5304L20.5303 12.5304C20.671 12.3897 20.75 12.1989 20.75 12C20.75 11.8011 20.671 11.6103 20.5303 11.4697L14.5303 5.46969C14.3158 5.25519 13.9932 5.19103 13.713 5.30711C13.4327 5.4232 13.25 5.69668 13.25 6.00002V11.25V12.75Z"
                                fill="CurrentColor"></path>
                        </g>
                    </svg>
                </button>

                <button onclick="document.querySelector('#carousel_vip_ads').scrollLeft -= 670;">
                    <svg class="size-6 opacity-50" viewBox="0 0 24 24" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path opacity="0.5" fill-rule="evenodd" clip-rule="evenodd"
                                  d="M20.75 12C20.75 11.5858 20.4142 11.25 20 11.25H10.75V12.75H20C20.4142 12.75 20.75 12.4142 20.75 12Z"
                                  fill="CurrentColor"></path>
                            <path
                                d="M10.75 18C10.75 18.3034 10.5673 18.5768 10.287 18.6929C10.0068 18.809 9.68417 18.7449 9.46967 18.5304L3.46967 12.5304C3.32902 12.3897 3.25 12.1989 3.25 12C3.25 11.8011 3.32902 11.6103 3.46967 11.4697L9.46967 5.46969C9.68417 5.25519 10.0068 5.19103 10.287 5.30711C10.5673 5.4232 10.75 5.69668 10.75 6.00002V18Z"
                                fill="CurrentColor"></path>
                        </g>
                    </svg>
                </button>
            </div>

            <a href="{{ route('special_ads') }}" wire:navigate
               class="text-sm text-blue-500 bg-blue-100 ms-auto md:ms-4 me-4 p-2 px-2 rounded-md flex flex-row align-middle items-center justify-center hover:bg-blue-200 dark:bg-blue-500/20 md:hover:px-6 duration-200 dark:hover:bg-blue-500">
                <p>مشاهده همه</p>
                <svg class="inline size-4 ms-4 hidden sm:block" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path
                            d="M16.1795 3.26875C15.7889 2.87823 15.1558 2.87823 14.7652 3.26875L8.12078 9.91322C6.94952 11.0845 6.94916 12.9833 8.11996 14.155L14.6903 20.7304C15.0808 21.121 15.714 21.121 16.1045 20.7304C16.495 20.3399 16.495 19.7067 16.1045 19.3162L9.53246 12.7442C9.14194 12.3536 9.14194 11.7205 9.53246 11.33L16.1795 4.68297C16.57 4.29244 16.57 3.65928 16.1795 3.26875Z"
                            fill="CurrentColor"></path>
                    </g>
                </svg>
            </a>
        </div>
        <div class="relative max-w-full w-full block overflow-x-hidden scrollbar-hide">
            <div
                class="max-w-full mx-auto shadow-xl min-w-0 dark:highlight-white/5 w-full grid overflow-y-hidden overflow-x-hidden px-2 scrollbar-hide">
                <div id="carousel_vip_ads"
                     class="flex w-full flex-row overflow-y-hidden overflow-x-auto gap-2 scrollbar-hide rounded-lg p-1 align-middle content-center items-center justify-center h-80">

                    <svg
                        class="hds-flight-icon--animation-loading size-24 mx-auto animate-spin text-blue-500/50"
                        viewBox="0 0 16 16"
                        xmlns="http://www.w3.org/2000/svg" fill="none">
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
        </div>
    </div>
</div>
