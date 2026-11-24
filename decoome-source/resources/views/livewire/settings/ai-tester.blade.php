<div class="mt-6">
    <h3 class="mb-2 text-sm font-semibold">@lang('settings.ai_test_title')</h3>
    <p class="text-xs text-neutral-500 dark:text-neutral-400 mb-3">
        @lang('settings.ai_test_description')
    </p>

    <form wire:submit.prevent="send" class="flex flex-col gap-3">
        @if($responseText)
            <div class="rounded-lg bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 text-xs p-3" style="direction:ltr !important">
                <div class="font-semibold mb-1">@lang('settings.ai_test_response_label')</div>
                <div class="whitespace-pre-wrap">{{ $responseText }}</div>
            </div>
        @endif

        @if($errorMessage)
            <div class="rounded-lg bg-rose-500/10 text-rose-600 dark:text-rose-400 text-xs p-3" style="direction:ltr !important">
                <div class="font-semibold mb-1">@lang('settings.ai_test_error_label')</div>
                <span class="ms-1">{{ $errorMessage }}</span>
            </div>
        @endif

        <button
            type="submit"
            wire:loading.attr="disabled"
            wire:target="send"
            class="relative w-full h-12 px-6 overflow-hidden transition bg-blue-500 rounded-md group text-neutral-50"
        >
            <span wire:loading.remove wire:target="send">@lang('settings.ai_test_send')</span>
            <span wire:loading wire:target="send">@lang('settings.ai_test_sending')</span>
            <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
        </button>
    </form>
</div>
