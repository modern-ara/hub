<div class="mt-6">
    <h3 class="mb-2 text-sm font-semibold">تست اتصال FTP</h3>
    <p class="mb-3 text-xs text-neutral-500 dark:text-neutral-400">
        بعد از ذخیره تنظیمات، با این دکمه اتصال FTP و آپلود یک فایل تستی بررسی می‌شود.
    </p>

    @if($uploadedPath)
        <div class="rounded-lg bg-blue-500/10 text-blue-700 dark:text-blue-400 text-xs p-3 mb-3" style="direction:ltr !important">
            فایل تستی آپلود شد: <span class="font-medium">{{ $uploadedPath }}</span>
        </div>
    @endif

    @if($errorMessage)
        <div class="rounded-lg bg-rose-500/10 text-rose-600 dark:text-rose-400 text-xs p-3 mb-3" style="direction:ltr !important">
            <span class="ms-1">{{ $errorMessage }}</span>
        </div>
    @endif

    <button
        type="button"
        wire:click="testConnectionAndUpload"
        wire:loading.attr="disabled"
        wire:target="testConnectionAndUpload"
        class="relative w-full h-12 px-6 overflow-hidden transition bg-blue-500 rounded-md group text-neutral-50"
    >
        <span wire:loading.remove wire:target="testConnectionAndUpload">تست اتصال و آپلود فایل تستی</span>
        <span wire:loading wire:target="testConnectionAndUpload">در حال تست...</span>
        <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
    </button>
</div>

