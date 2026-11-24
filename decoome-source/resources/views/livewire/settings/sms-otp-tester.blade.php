<div class="mt-6">
    <h3 class="mb-2 text-sm font-semibold">تست ارسال OTP</h3>
    <p class="text-xs text-neutral-500 dark:text-neutral-400 mb-3">
        یک کد رندوم ارسال می‌شود و وضعیت، پارامترهای غیرحساس و پاسخ API نمایش داده می‌شود.
    </p>

    <form wire:submit.prevent="send" class="flex flex-col gap-3">
        <div class="w-full text-left form-control" style="direction: ltr">
            <label class="label">
                <span class="dark:text-white label-text">شماره موبایل</span>
            </label>
            <input
                type="text"
                wire:model.defer="phone"
                placeholder="مثال: 09123456789"
                class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200"
                required
            >
            @error('phone')
                <span class="text-rose-500 text-xs mt-1">{{ $message }}</span>
            @enderror
        </div>

        @if($successMessage)
            <div class="rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-xs p-3">
                <span class="ms-1">{{ $successMessage }}</span>
            </div>
        @endif

        @if($errorMessage)
            <div class="rounded-lg bg-rose-500/10 text-rose-600 dark:text-rose-400 text-xs p-3" style="direction:ltr !important">
                <span class="ms-1">{{ $errorMessage }}</span>
            </div>
        @endif

        @if($result)
            <div class="rounded-lg bg-slate-100 p-3 text-xs text-slate-700 dark:bg-slate-800 dark:text-slate-200" dir="ltr">
                <div class="mb-2 font-semibold" dir="rtl">وضعیت: {{ ($result['successful'] ?? false) ? 'موفق' : 'ناموفق' }}</div>
                <pre class="max-h-80 overflow-auto whitespace-pre-wrap break-words">{{ json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
            </div>
        @endif

        <button
            type="submit"
            wire:loading.attr="disabled"
            wire:target="send"
            class="relative w-full h-12 px-6 overflow-hidden transition bg-blue-500 rounded-md group text-neutral-50"
            aria-label="ارسال کد تست پیامک"
        >
            <span wire:loading.remove wire:target="send">ارسال کد</span>
            <span wire:loading wire:target="send">در حال ارسال...</span>
            <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
        </button>
    </form>
</div>
