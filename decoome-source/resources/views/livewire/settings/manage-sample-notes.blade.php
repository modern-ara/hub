<div>
    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
        <h2 class="mb-2">@lang('settings.manage_sample_notes')</h2>
        <h3 class="mb-2 text-sm border-r-4 pr-2 bg-slate-200 dark:bg-slate-700 py-3 rounded-md border-blue-300 dark:border-blue-600 font-medium">
            @lang('settings.create_new_text')</h3>
        <div class="w-full form-control mb-4">
            <label class="label"><span class="dark:text-white label-text">@lang('ui.text')</span></label>
            <input name="text" value=""
                   type="text"
                   wire:model="text"
                   placeholder="@lang('ui.text')"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
        </div>

        <div class="w-full form-control mb-4">
            <label class="label"><span
                    class="dark:text-white label-text">@lang('settings.type')</span></label>
            <select id="type" name="type"
                    wire:model="type"
                    class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                <option value="note">@lang('settings.ready_note_text')</option>
                <option value="reject">@lang('settings.ready_error_text')</option>
            </select>
        </div>
        <button wire:click="new()"
                class="px-3 py-2 mt-2 ms-auto text-white w-full bg-blue-500 rounded-lg  dark:bg-blue-800">@lang('messages.create_new_sample_note')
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
    </div>

    @if(count($notes))
        <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto mt-4">
            @foreach($notes as $note)
                <div class="mb-2 bg-gray-100 dark:bg-slate-700 p-2 rounded-md flex flex-row align-middle">
                    <span>{{ $note->text }}</span>
                    @if($note->type == 'note')
                        <span class="text-yellow-500 ms-2 text-sm">@lang('settings.note_text')</span>
                    @else
                        <span class="text-rose-500 ms-2 text-sm">@lang('settings.error_text')</span>
                    @endif
                    <button class="ms-auto" wire:click="delete({{ $note->id }})"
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
            @endforeach
        </div>
    @endif
</div>
