@extends('layout')
@section('dashboard_content')
    <div class="container mx-auto">
        <svg id="city_svg" style="transition: 0.5s" class="mx-auto text-blue-500" width="150px" height="150px"
             viewBox="0 0 24 24"
             fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd"
                  d="M2 21.25C1.58579 21.25 1.25 21.5858 1.25 22C1.25 22.4142 1.58579 22.75 2 22.75H22C22.4142 22.75 22.75 22.4142 22.75 22C22.75 21.5858 22.4142 21.25 22 21.25H21H18.5H17V16C17 14.1144 17 13.1716 16.4142 12.5858C15.8284 12 14.8856 12 13 12H11C9.11438 12 8.17157 12 7.58579 12.5858C7 13.1716 7 14.1144 7 16V21.25H5.5H3H2ZM9.25 15C9.25 14.5858 9.58579 14.25 10 14.25H14C14.4142 14.25 14.75 14.5858 14.75 15C14.75 15.4142 14.4142 15.75 14 15.75H10C9.58579 15.75 9.25 15.4142 9.25 15ZM9.25 18C9.25 17.5858 9.58579 17.25 10 17.25H14C14.4142 17.25 14.75 17.5858 14.75 18C14.75 18.4142 14.4142 18.75 14 18.75H10C9.58579 18.75 9.25 18.4142 9.25 18Z"
                  fill="CurrentColor"/>
            <g opacity="0.5">
                <path
                    d="M8 4.5C8.94281 4.5 9.41421 4.5 9.70711 4.79289C10 5.08579 10 5.55719 10 6.5L9.99999 8.29243C10.1568 8.36863 10.2931 8.46469 10.4142 8.58579C10.8183 8.98987 10.9436 9.56385 10.9825 10.5V12C9.10855 12 8.16976 12.0018 7.58579 12.5858C7 13.1716 7 14.1144 7 16V21.25H3V12C3 10.1144 3 9.17157 3.58579 8.58579C3.70688 8.46469 3.84322 8.36864 4 8.29243V6.5C4 5.55719 4 5.08579 4.29289 4.79289C4.58579 4.5 5.05719 4.5 6 4.5H6.25V3C6.25 2.58579 6.58579 2.25 7 2.25C7.41421 2.25 7.75 2.58579 7.75 3V4.5H8Z"
                    fill="CurrentColor"/>
                <path
                    d="M20.6439 5.24676C20.2877 4.73284 19.66 4.49743 18.4045 4.02663C15.9493 3.10592 14.7216 2.64555 13.8608 3.2421C13 3.83864 13 5.14974 13 7.77195V12C14.8856 12 15.8284 12 16.4142 12.5858C17 13.1716 17 14.1144 17 16V21.25H21V7.77195C21 6.4311 21 5.76068 20.6439 5.24676Z"
                    fill="CurrentColor"/>
            </g>
        </svg>
        <h1 class="text-center text-3xl md:text-6xl mt-4 mb-8 text-blue-500 dark:text-white">@text('ads.new_ad')</h1>
        <div class="text-center text-xl mb-4 font-semibold">@lang('categories.type_city_name')</div>
        <input id="city" type="text" name="q"
               class="bg-white rounded-xl w-full border-gray-300 py-3 text-center dark:bg-gray-900 border-2 dark:border-gray-500 dark:text-white mb-4 md:mb-6"
               placeholder="@lang('ui.search')">
        <div id="cities" @class([
        'grid grid-cols-1 gap-4 md:gap-6 font-semibold md:grid-cols-1 lg:grid-cols-2 2xl:grid-cols-3 dark:text-neutral-200 mb-4',
        'hidden' => $hideCities
                ])>
            @if($user_city)
                <a style="transition: 0.5s" href="{{route('select.category')}}?city={{$user_city->id}}"
                   wire:navigate.hover>
                    <div class="p-4 bg-white rounded-2xl dark:bg-gray-900 text-center mb-4 relative font-semibold">
                        <div
                            class="absolute top-0 right-0 bg-rose-500 text-white rounded-2xl p-1 text-xs font-medium">@lang('categories.your_city')</div>
                        {{$user_city->name}}
                    </div>
                </a>
            @endif
            @foreach($cities as $city)
                <a
                    style="transition: 0.5s" href="{{route('select.category')}}?city={{$city->id}}"
                    wire:navigate.hover>
                    <div @class([
                                ' bg-white rounded-2xl dark:bg-gray-900 rtl:text-right ltr:text-left rtl:pr-12 ltr:pl-12 flex flex-row',
                                'p-4' => !$city->neighborhoods_count,
                                'p-2 flex items-center' => $city->neighborhoods_count

                            ])>
                        <span class="me-auto">{{$city->name}}</span>

                        @if($city->neighborhoods_count)
                            <span
                                class="select_neighborhood_label text-sm inline font-medium bg-green-500/15 ms-auto me-2 text-green-500 rounded-full p-2">با امکان انتخاب محله</span>
                        @endif

                        <svg class="size-6 inline-block me-2 ltr:rotate-180" viewBox="0 0 24 24" fill="none"
                             xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path
                                    d="M16.1795 3.26875C15.7889 2.87823 15.1558 2.87823 14.7652 3.26875L8.12078 9.91322C6.94952 11.0845 6.94916 12.9833 8.11996 14.155L14.6903 20.7304C15.0808 21.121 15.714 21.121 16.1045 20.7304C16.495 20.3399 16.495 19.7067 16.1045 19.3162L9.53246 12.7442C9.14194 12.3536 9.14194 11.7205 9.53246 11.33L16.1795 4.68297C16.57 4.29244 16.57 3.65928 16.1795 3.26875Z"
                                    fill="CurrentColor"></path>
                            </g>
                        </svg>
                    </div>
                </a>
            @endforeach
        </div>
        <script>
            function search_city() {
                var text = document.getElementById("city").value;
                var links = document.querySelectorAll("#cities a");
                //var featured = document.getElementById("featured");
                for (var i = 0; i < links.length; i++) {
                    var link = links[i];
                    if (link.textContent.toLowerCase().includes(text.toLowerCase())) {
                        link.style.display = "block";
                        //featured.style.display = 'block'
                    } else {
                        link.style.display = "none";
                        //featured.style.display = 'none'
                    }
                }
                if (text !== '') {
                    document.getElementById("cities").classList.remove('hidden');
                    document.querySelector("#city_svg").setAttribute("width", "0px");
                    document.querySelector("#city_svg").setAttribute("height", "0px");
                } else {
                    document.querySelector("#city_svg").setAttribute("width", "150px");
                    document.querySelector("#city_svg").setAttribute("height", "150px");
                    @if($hideCities)
                    document.getElementById("cities").classList.add('hidden');
                    @endif
                }
            }

            document.getElementById("city").addEventListener("keyup", search_city);
        </script>
    </div>
@endsection