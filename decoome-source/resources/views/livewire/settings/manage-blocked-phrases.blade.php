<div>

    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
        <h2 class="mb-2">@lang('settings.blocked_phrases_settings')</h2>
        <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-300 dark:border-blue-600 font-medium">
            @lang('settings.block_new_word')
        </h3>

        <div
            class="bg-rose-500 p-2 rounded-lg text-sm font-light my-2 block text-white">
            @lang('settings.blocked_phrases_note')
        </div>

        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">
                    @lang('settings.word')
                </span></label>
            <input name="text" value=""
                   type="text"
                   wire:model="text"
                   placeholder="@lang('settings.word_placeholder')"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
        </div>

        <button wire:click="new()"
                class="px-3 py-2 mt-2 ms-auto text-white w-full bg-blue-500 rounded-lg  dark:bg-blue-800">
            @lang('ui.add')
        </button>
    </div>

    <div
        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-2 mt-4 container mx-auto">
        @foreach($words as $word)
            <div class="bg-white p-2 rounded-lg dark:bg-gray-800 w-full flex flex-row">
                <a href="" class="inline-block w-full">
                    {{ $word->phrase }}
                </a>
                <button wire:click="delete({{ $word->id }})" wire:confirm="@lang('ui.are_you_sure')">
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
            </div>
        @endforeach
    </div>
    <div x-intersect:enter="$wire.loadMore"></div>
</div>