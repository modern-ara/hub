<div x-data="{ show_location_filter_modal : false }" class="relative">
    <button
        x-tooltip="'@lang('categories.filter_by_location')'"
        @click="$wire.init()"
        x-show="show_search === false"
        class="text-neutral-900 hidden md:flex h-10 ms-1 justify-center align-middle flex-row items-center flex rounded-full px-2 text-sm py-0 dark:text-white hover:bg-blue-600 transition hover:text-white relative"
        x-on:click="show_location_filter_modal = ! show_location_filter_modal">
        <svg
            class="svg transition size-6 inline-block p-0 m-0 text-blue-500/80 hover:text-white group-hover:text-white"
            viewBox="0 0 24 24"
            fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
            <g id="SVGRepo_iconCarrier">
                <path opacity="0.4"
                      d="M20.6191 8.45C19.5691 3.83 15.5391 1.75 11.9991 1.75C11.9991 1.75 11.9991 1.75 11.9891 1.75C8.45912 1.75 4.41912 3.82 3.36912 8.44C2.19912 13.6 5.35912 17.97 8.21912 20.72C9.27912 21.74 10.6391 22.25 11.9991 22.25C13.3591 22.25 14.7191 21.74 15.7691 20.72C18.6291 17.97 21.7891 13.61 20.6191 8.45Z"
                      fill="CurrentColor"></path>
                <path
                    d="M11.9996 13.4602C13.7393 13.4602 15.1496 12.0499 15.1496 10.3102C15.1496 8.57046 13.7393 7.16016 11.9996 7.16016C10.2599 7.16016 8.84961 8.57046 8.84961 10.3102C8.84961 12.0499 10.2599 13.4602 11.9996 13.4602Z"
                    fill="CurrentColor"></path>
            </g>
        </svg>
    </button>
</div>
