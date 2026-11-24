<div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
    <h2 class="text-lg font-bold mb-4">@lang('settings.edit_robots_file')</h2>

    @if (session()->has('success'))
        <div class="bg-green-100 text-green-800 p-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div>
        <textarea wire:model.defer="content"
                  rows="15"
                  dir="ltr"
                  style="direction: ltr"
                  class="bg-slate-100 border-slate-300 textarea textarea-bordered dark:border-0 dark:bg-gray-800 dark:text-white w-full text-left"></textarea>
    </div>

    <button wire:click="save"
            class="mt-4 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-700">
        @lang('ui.save_changes')
    </button>
</div>