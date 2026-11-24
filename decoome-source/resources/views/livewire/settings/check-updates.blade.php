<div>
    @if (!$check_failed && auth()->user()->can('update'))
        @if ($update_available)
            <div
                class="relative mb-4 overflow-hidden border-2 border-blue-300 bg-gradient-to-r from-blue-50/90 to-white dark:from-blue-500/10 dark:to-slate-900 dark:border-blue-500/50 rounded-2xl p-4 shadow-sm">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div class="flex items-start gap-3">
                        <div
                            class="flex items-center justify-center text-blue-700 bg-blue-50 ring-1 ring-blue-200/70 rounded-2xl size-11 dark:bg-blue-500/10 dark:text-blue-200 dark:ring-blue-400/30">
                            <svg class="size-6" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"
                                 fill="CurrentColor">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <rect x="0" fill="none" width="20" height="20"></rect>
                                    <g>
                                        <path
                                            d="M5.7 9c.4-2 2.2-3.5 4.3-3.5 1.5 0 2.7.7 3.5 1.8l1.7-2C14 3.9 12.1 3 10 3 6.5 3 3.6 5.6 3.1 9H1l3.5 4L8 9H5.7zm9.8-2L12 11h2.3c-.5 2-2.2 3.5-4.3 3.5-1.5 0-2.7-.7-3.5-1.8l-1.7 1.9C6 16.1 7.9 17 10 17c3.5 0 6.4-2.6 6.9-6H19l-3.5-4z"></path>
                                    </g>
                                </g>
                            </svg>
                        </div>
                        <div class="grid gap-0.5">
                            <div class="text-sm font-semibold text-blue-800 dark:text-blue-200">بروزرسانی جدید موجود است
                            </div>
                            <div class="text-xs text-slate-600 dark:text-slate-400">برای برخورداری از آخرین امکانات و
                                بهبود ها نسخه جدید را نصب کنید.
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('check_update') }}"
                       class="inline-flex items-center justify-center gap-2 px-4 py-2 text-xs font-semibold text-white transition rounded-lg shadow-sm bg-blue-500 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-400">
                        نصب بروزرسانی
                    </a>
                </div>
            </div>
        @endif
    @endif
</div>
