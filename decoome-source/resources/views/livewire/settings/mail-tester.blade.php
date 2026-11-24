<div class="mt-6">
    <h3 class="mb-2 text-sm font-semibold">@lang('settings.mail_test_title')</h3>
    <p class="text-xs text-neutral-500 dark:text-neutral-400 mb-3">
        @lang('settings.mail_test_description')
    </p>

    <form wire:submit.prevent="send" class="flex flex-col gap-3">
        <div class="w-full text-left form-control" style="direction: ltr">
            <label class="label">
                <span class="dark:text-white label-text">@lang('settings.mail_test_address_label')</span>
            </label>
            <input
                type="email"
                wire:model.defer="testEmail"
                placeholder="@lang('settings.mail_test_address_placeholder')"
                class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200"
                required
            >
            @error('testEmail')
                <span class="text-rose-500 text-xs mt-1">{{ $message }}</span>
            @enderror
        </div>

        @if($errorMessage)
            <div class="rounded-lg bg-rose-500/10 text-rose-600 dark:text-rose-400 text-xs p-3" style="direction:ltr !important">
                <span class="ms-1">{{ $errorMessage }}</span>
            </div>
        @endif

        <button
            type="submit"
            wire:loading.attr="disabled"
            wire:target="send"
            class="relative w-full h-12 px-6 overflow-hidden transition bg-blue-500 rounded-md group text-neutral-50"
        >
            <span wire:loading.remove wire:target="send">@lang('settings.mail_test_send')</span>
            <span wire:loading wire:target="send">@lang('settings.mail_test_sending')</span>
            <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
        </button>
    </form>
</div>
