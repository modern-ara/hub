<div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
    <h3 class="text-lg font-bold text-gray-700 dark:text-gray-200 mt-2 mb-4">
        {{ $editIndex !== null ? __('ui.edit_item') : __('ui.add_new_item') }}
    </h3>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <input type="text" wire:model="newItem.title" placeholder="@lang('ui.title')"
               class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8">

        <input type="url" wire:model="newItem.link" placeholder="@lang('ui.link')" style="direction: ltr"
               class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 rounded-lg placeholder:text-xs h-12 border-slate-200 text-sm placeholder:text-neutral-500 focus:border-none duration-75 focus:text-base/8 text-left">

        <select wire:model="newItem.target"
                class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
            <option value="_self">@lang('ui.open_in_current_window')</option>
            <option value="_blank">@lang('ui.open_in_new_window')</option>
        </select>

        <select wire:model="newItem.rel"
                class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
            <option value="follow">@lang('ui.follow_link')</option>
            <option value="nofollow">@lang('ui.nofollow_link')</option>
        </select>
    </div>

    <div class="mt-4">
        @error('image')
        <div class="text-rose-500 text-sm mb-2">{{ $message }}</div>
        @enderror

        @if ($editIndex !== null && $newItem['image'])
            <div class="mb-2">
                <img src="{{ $newItem['image'] }}"
                     class="w-32 h-32 object-cover rounded border border-gray-300 dark:border-slate-600 shadow-sm">
            </div>
        @endif

        @if ($image)
            <div class="mb-2">
                <img src="{{ $image->temporaryUrl() }}"
                     class="w-32 h-32 object-cover rounded border border-gray-300 dark:border-slate-600 shadow-sm">
            </div>
        @endif

        @if ($editImage)
            <div class="mb-2">
                <img src="{{ $editImage->temporaryUrl() }}"
                     class="w-32 h-32 object-cover rounded border border-gray-300 dark:border-slate-600 shadow-sm">
            </div>
        @endif

        <label class="block w-full cursor-pointer">
            <span class="text-sm text-gray-700 dark:text-gray-300 mb-1 block">@lang('ui.item_image')</span>
            <input type="file" wire:model="{{ $editIndex !== null ? 'editImage' : 'image' }}"
                   class="block w-full text-sm text-gray-600 dark:text-gray-300 file:mr-4 file:py-2 file:px-4 border-slate-500 border-2 my-2 rounded-lg
                          file:rounded-full file:border-0
                          file:text-sm file:font-semibold
                          file:bg-blue-50 file:text-blue-700
                          hover:file:bg-blue-100 dark:file:bg-slate-700 dark:file:text-white dark:hover:file:bg-slate-600">
        </label>
    </div>

    <div class="mt-4 flex gap-3">
        @if ($editIndex !== null)
            <button wire:click="updateItem"
                    class="bg-green-600 hover:bg-green-700 text-white font-semibold px-5 py-2 rounded transition">
                @lang('ui.save_changes')
            </button>
            <button wire:click="resetForm"
                    class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-5 py-2 rounded transition">
                @lang('ui.cancel')
            </button>
        @else
            <button wire:click="addItem"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded transition">
                @lang('ui.add_item')
            </button>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-8">
        @foreach($items as $index => $item)
            <div class="rounded-2xl overflow-hidden transition bg-slate-300/10 border-1 p-2">
                <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}"
                     class="w-full h-40 object-contain mx-auto">
                <div class="p-3 text-center">
                    <div class="text-sm font-semibold text-gray-800 dark:text-gray-100">{{ $item['title'] }}</div>
                    <div class="flex gap-4 justify-center mt-2">
                        <button wire:click="editItem({{ $index }})"
                                class="text-yellow-600 dark:text-yellow-400 hover:underline text-sm">@lang('ui.edit')
                        </button>
                        <button wire:click="removeItem({{ $index }})"
                                wire:confirm="@lang('ui.confirm_delete_item')"
                                class="text-rose-600 dark:text-rose-400 hover:underline text-sm">@lang('ui.delete')
                        </button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
