<div class="bg-white dark:bg-slate-900 rounded-2xl p-4 container mx-auto">

    <div class="w-full form-control mb-4">
        <label class="label"><span
                class="dark:text-white label-text">@lang('settings.title')</span></label>
        <input name="text"
               type="text"
               wire:model="title"
               placeholder="@lang('ui.title')"
               class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8">
    </div>

    <div class="w-full form-control mb-4">
        <label class="label"><span
                class="dark:text-white label-text">@lang('settings.answer')</span></label>
        <textarea name="answer"
                  type="text"
                  wire:model="answer"
                  placeholder="@lang('settings.answer_placeholder')"
                  class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8"
                  style="min-height: 250px">{{ $answer }}</textarea>
    </div>

    @if($editingIndex === null)
        <button wire:click="new()"
                class="px-3 py-2 mt-2 ms-auto text-white w-full bg-blue-500 rounded-lg  dark:bg-blue-800">
            @lang('settings.create')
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
    @else
        <div class="flex gap-2 mt-2">
            <button wire:click="update()"
                    class="px-3 py-2 ms-auto text-white w-full bg-blue-500 rounded-lg  dark:bg-blue-800">
                @lang('ui.update')
            </button>
            <button wire:click="cancelEdit()"
                    class="px-3 py-2 text-white w-full bg-slate-500 rounded-lg dark:bg-slate-700">
                @lang('ui.cancel')
            </button>
        </div>
    @endif

    <div class="rounded-lg flex flex-col gap-4 mt-4">
        @foreach($faq_items as $faq)
            <div class="bg-slate-100 dark:bg-gray-800 p-2 rounded-lg relative">
                <span class="font-medium">{{ $faq['title'] }}</span>
                <hr class="border-slate-500/10 my-4">
                {!! nl2br($faq['answer']) !!}

                <div class="absolute top-2 left-2 flex flow-row gap-2">

                    @if(!$loop->first)
                        <button wire:click="moveUp({{ $loop->index }})"
                                class="text-xs bg-slate-500/20 rounded block size-6 p-0.5 text-slate-500">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path d="M8 8L12 4M12 4L16 8M12 4V16M4 20H20" stroke="CurrentColor" stroke-width="2"
                                          stroke-linecap="round" stroke-linejoin="round"></path>
                                </g>
                            </svg>
                        </button>
                    @endif
                    @if(!$loop->last)
                        <button wire:click="moveDown({{ $loop->index }})"
                                class="text-xs bg-slate-500/20 rounded block size-6 p-0.5 text-slate-500">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                 stroke="CurrentColor">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path d="M8 16L12 20M12 20L16 16M12 20V8M4 4H20" stroke="CurrentColor"
                                          stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </g>
                            </svg>
                        </button>
                    @endif

                    <button wire:click="edit({{ $loop->index }})">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                             stroke="CurrentColor">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path d="M12 20H21" stroke="CurrentColor" stroke-width="2" stroke-linecap="round"
                                      stroke-linejoin="round"></path>
                                <path
                                    d="M16.5 3.5C17.3284 2.67157 18.6716 2.67157 19.5 3.5C20.3284 4.32843 20.3284 5.67157 19.5 6.5L7 19L3 20L4 16L16.5 3.5Z"
                                    stroke="CurrentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                            </g>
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
