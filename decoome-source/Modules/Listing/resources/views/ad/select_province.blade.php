@extends('layout')
@section('dashboard_content')
    <div class="container mx-auto">
        <h1 class="text-center text-3xl md:text-6xl mt-4 mb-8 text-blue-500 dark:text-white">@text('ads.new_ad')</h1>
        <div class="text-center text-xl mb-4 font-semibold">@text('categories.type_province_name')</div>
        <input id="province" type="text" name="q" autocomplete="nofill" autofocus
               class="bg-white rounded-xl w-full border-gray-300 py-3 text-center dark:bg-gray-900 border-2 dark:border-gray-500 dark:text-white mb-4 md:mb-6"
               placeholder="@lang('ui.search')">
        <div id="provinces" @class([
        'grid grid-cols-1 gap-4 md:gap-6 font-semibold md:grid-cols-1 lg:grid-cols-2 2xl:grid-cols-3 dark:text-neutral-200 mb-4',
                ])>
            @foreach($provinces as $province)
                <a style="transition: 0.5s" href="{{route('ad.create')}}?province={{$province->id}}"
                   wire:navigate.hover>
                    <div
                        class="p-4 bg-white rounded-2xl dark:bg-gray-900 rtl:text-right ltr:text-left rtl:pr-12 ltr:pl-12 flex flex-row">
                        <span>{{$province->localName ?? $province->name}}</span>
                        <svg class="size-6 inline-block ms-auto ltr:rotate-180" viewBox="0 0 24 24" fill="none"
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
            function search_province() {
                var text = document.getElementById("province").value;
                var links = document.querySelectorAll("#provinces a");
                for (var i = 0; i < links.length; i++) {
                    var link = links[i];
                    if (link.textContent.toLowerCase().includes(text.toLowerCase())) {
                        link.style.display = "block";
                    } else {
                        link.style.display = "none";
                    }
                }
            }

            document.getElementById("province").addEventListener("keyup", search_province);
        </script>
    </div>
@endsection