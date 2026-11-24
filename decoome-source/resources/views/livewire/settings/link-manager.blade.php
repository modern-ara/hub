<div class="bg-white dark:bg-slate-900 rounded-2xl p-4 container mx-auto">
    <div class="mb-6">
        <div class="text-lg font-semibold text-slate-800 dark:text-white">@lang('ui.link')</div>
        <div class="text-sm text-slate-500 dark:text-slate-300 mt-1">@lang('settings.link')</div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="w-full form-control">
        <label class="label"><span
                class="dark:text-white label-text">@lang('settings.title')</span></label>
        <input name="title"
               type="text"
               wire:model="title"
               placeholder="@lang('ui.title')"
               class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8">
        </div>

        <div class="w-full form-control">
        <label class="label"><span
                class="dark:text-white label-text">@lang('settings.link')</span></label>
        <input name="link"
               type="text"
               wire:model="link"
               placeholder="link"
               class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8">
        </div>

        <div class="w-full form-control">
        <label class="label"><span
                class="dark:text-white label-text text-sm">@lang('settings.icon_code_note')</span></label>
        <input name="icon"
               type="text"
               wire:model="icon"
               placeholder="icon"
               class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8">
        </div>

        <div class="w-full form-control">
            <label class="label"><span
                    class="dark:text-white label-text">@lang('settings.open_in_new_tab')</span></label>
            <select id="target" name="target"
                    wire:model="target"
                    class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                <option value="_self">@lang('settings.open_in_current_page')</option>
                <option value="_blank">@lang('settings.open_in_new_tab_option')</option>
            </select>
        </div>

        <div class="w-full form-control">
            <label class="label"><span
                    class="dark:text-white label-text">@lang('settings.follow')</span></label>
            <select id="rel" name="rel"
                    wire:model="rel"
                    class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                <option value="follow">@lang('settings.follow_option')</option>
                <option value="nofollow">@lang('settings.nofollow_option')</option>
            </select>
        </div>
    </div>

    <div class="flex flex-col md:flex-row gap-2 mt-4">
        <button wire:click="{{ $editIndex === null ? 'new()' : 'update()' }}"
                class="px-4 py-2.5 text-white w-full bg-blue-500 rounded-lg dark:bg-blue-800 hover:bg-blue-700 dark:hover:bg-blue-700 transition">
            {{ $editIndex === null ? __('settings.create') : __('ui.save') }}
            <svg class="size-6 inline-block ms-2" viewBox="0 0 24 24" fill="none"
                 xmlns="http://www.w3.org/2000/svg">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <path
                        d="M15 22.75H9C3.57 22.75 1.25 20.43 1.25 15V9C1.25 3.57 3.57 1.25 9 1.25H15C20.43 1.25 22.75 3.57 22.75 9V15C22.75 20.43 20.43 22.75 15 22.75ZM9 2.75C4.39 2.75 2.75 4.39 2.75 9V15C2.75 19.61 4.39 21.25 9 21.25H15C19.61 21.25 21.25 19.61 21.25 15V9C21.25 4.39 19.61 2.75 15 2.75H9Z"
                        fill="CurrentColor"></path>
                    <path
                        d="M10.5795 15.5801C10.3795 15.5801 10.1895 15.5001 10.0495 15.3601L7.21945 12.5301C6.92945 12.2401 6.92945 11.7601 7.21945 11.4701C7.50945 11.1801 7.98945 11.1801 8.27945 11.4701L10.5795 13.7701L15.7195 8.6301C16.0095 8.3401 16.4895 8.3401 16.7795 8.6301C17.0695 8.9201 17.0695 9.4001 16.7795 9.6901L11.1095 15.3601C10.9695 15.5001 10.7795 15.5801 10.5795 15.5801Z"
                        fill="CurrentColor"></path>
                </g>
            </svg>
        </button>
        @if($editIndex !== null)
            <button wire:click="cancelEdit()"
                    class="px-4 py-2.5 text-white w-full bg-gray-600 rounded-lg dark:bg-gray-700 hover:bg-gray-700 dark:hover:bg-gray-600 transition">
                @lang('ui.cancel')
            </button>
        @endif
    </div>

    <div class="rounded-lg flex flex-col gap-3 mt-6">
        @foreach($link_items as $link)
            <div class="bg-slate-100 dark:bg-gray-800 p-3 rounded-xl relative">
                <div class="flex flex-col gap-1 pe-16">
                    <span class="font-medium text-slate-800 dark:text-white">{{ $link['title'] }}</span>
                    <span class="text-xs text-slate-500 dark:text-slate-300 break-all">{{ $link['link'] }}</span>
                    <div class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
                        <span>{{ $link['target'] ?? '_self' }}</span>
                        <span>•</span>
                        <span>{{ $link['rel'] ?? 'follow' }}</span>
                    </div>
                </div>
                <div class="absolute top-2 left-2 flex items-center gap-2">
                    <button wire:click="edit({{ $loop->index }})"
                            class="p-1 rounded hover:bg-slate-200 dark:hover:bg-gray-700">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                             stroke="CurrentColor">
                            <path d="M14 3L21 10L11 20H4V13L14 3Z" stroke="CurrentColor" stroke-width="1.5"
                                  stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M3 21H21" stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                        </svg>
                    </button>
                    <button wire:click="delete({{ $loop->index }})"
                        wire:confirm="@lang('ui.are_you_sure')">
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
            </div>
        @endforeach
    </div>
</div>
