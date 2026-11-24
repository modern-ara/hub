<div class="container mx-auto">
    <a href="{{ route('page.create') }}" class="bg-blue-500 rounded-lg text-white p-2 inline-block">
        @lang('ui.create_new_page')
    </a>

    <div class="overflow-x-auto bg-white mt-2 rounded-lg dark:bg-slate-900">
        <table class="table">
            <!-- head -->
            <thead>
            <tr>
                <th>@lang('ui.title')</th>
                <th>@lang('ui.date')</th>
                <th class="text-center">@lang('forms.actions')</th>
            </tr>
            </thead>
            <tbody class="*:border-slate-300 *:dark:border-slate-700 bg-white dark:bg-gray-800 shadow-sm">
            @foreach($pages as $page)
                <tr>
                    <th class="font-medium">{{ $page->name }}</th>
                    <td>{{ Verta($page->updated_at)->formatDifference() }}</td>
                    <td class="text-center flex flex-row items-center align-middle mx-auto justify-center gap-1 md:gap-2 duration-300">

                        <a href="{{ route('page_view' , [$page]) }}" target="_blank"
                           class="hover:bg-blue-500 hover:text-white text-blue-500 rounded-lg p-1 inline-block bg-blue-500/20 px-2">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                 stroke="CurrentColor">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M3 14C3 9.02944 7.02944 5 12 5C16.9706 5 21 9.02944 21 14M17 14C17 16.7614 14.7614 19 12 19C9.23858 19 7 16.7614 7 14C7 11.2386 9.23858 9 12 9C14.7614 9 17 11.2386 17 14Z"
                                        stroke="CurrentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round"></path>
                                </g>
                            </svg>
                        </a>

                        <a href="{{ route('page.edit' , [$page]) }}"
                           class="hover:bg-blue-500 hover:text-white text-blue-500 rounded-lg p-1 inline-block bg-blue-500/20 px-2 duration-300">
                            <svg class="size-6" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" fill="none">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path fill="CurrentColor" fill-rule="evenodd"
                                          d="M15.198 3.52a1.612 1.612 0 012.223 2.336L6.346 16.421l-2.854.375 1.17-3.272L15.197 3.521zm3.725-1.322a3.612 3.612 0 00-5.102-.128L3.11 12.238a1 1 0 00-.253.388l-1.8 5.037a1 1 0 001.072 1.328l4.8-.63a1 1 0 00.56-.267L18.8 7.304a3.612 3.612 0 00.122-5.106zM12 17a1 1 0 100 2h6a1 1 0 100-2h-6z"></path>
                                </g>
                            </svg>
                        </a>

                        <button wire:click="delete('{{ $page->slug }}')" wire:confirm="@lang('ui.are_you_sure')"
                                class="hover:bg-rose-500 hover:text-white text-rose-500 rounded-lg p-1 bg-rose-500/20 px-2 duration-300">
                            <svg class="size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                 stroke="CurrentColor">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path d="M4 7H20" stroke="CurrentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round"></path>
                                    <path d="M6 7V18C6 19.6569 7.34315 21 9 21H15C16.6569 21 18 19.6569 18 18V7"
                                          stroke="CurrentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round"></path>
                                    <path d="M9 5C9 3.89543 9.89543 3 11 3H13C14.1046 3 15 3.89543 15 5V7H9V5Z"
                                          stroke="CurrentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round"></path>
                                </g>
                            </svg>
                        </button>

                    </td>
                </tr>
            @endforeach

            </tbody>
        </table>
    </div>
    {{ $pages->links() }}
</div>