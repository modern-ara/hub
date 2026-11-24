<div class="container mx-auto">
    <div class="relative overflow-hidden rounded-3xl border border-slate-200/70 dark:border-slate-800 bg-gradient-to-br from-slate-50 to-white dark:from-slate-900 dark:to-slate-950 p-6 lg:p-8 mb-6 lg:mb-8">
        <div class="absolute -top-16 -left-16 w-56 h-56 rounded-full bg-blue-500/10 blur-3xl"></div>
        <div class="absolute -bottom-16 -right-16 w-56 h-56 rounded-full bg-blue-400/10 blur-3xl"></div>
        <div class="relative">
            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
                <div>
                    <div class="text-xs tracking-widest text-slate-500 dark:text-slate-400 uppercase">
                        @lang('ui.manage_conversations')
                    </div>
                    <h1 class="text-2xl font-black text-slate-900 dark:text-white lg:text-3xl mt-1">
                        مدیریت گفتگوها
                    </h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">
                        مدیریت و نظارت بر تمام گفتگوهای کاربران
                    </p>
                </div>
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/80 dark:bg-slate-900/70 border border-slate-200/70 dark:border-slate-800 text-slate-700 dark:text-slate-200 text-sm font-semibold">
                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-blue-500 text-white text-xs">
                        {{ count($conversations) }}
                    </span>
                    @lang('ui.conversations')
                </div>
            </div>
        </div>
    </div>

    @if(count($conversations) > 0)
        <div class="grid grid-cols-1 gap-4 lg:gap-6 lg:grid-cols-2 xl:grid-cols-3">
            @foreach($conversations as $conversation)
                <div class="group relative overflow-hidden bg-white dark:bg-slate-900 border border-slate-200/70 dark:border-slate-800 rounded-2xl hover:shadow-lg transition-all duration-200">
                    <div class="p-5 lg:p-6">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <h3 class="mt-1 text-base font-bold text-slate-900 dark:text-white line-clamp-2">
                                    {{ str($conversation->ad->title ?? 'بدون عنوان')->words(8) }}
                                </h3>
                                <div class="mt-2 inline-flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </span>
                                    <span style="direction: ltr; display: inline-block;">
                                        {{ Verta($conversation->chats_max_send_at ?? $conversation->created_at)->format('Y/m/d - H:i') }}
                                    </span>
                                </div>
                            </div>
                            <div class="shrink-0">
                                <div class="w-10 h-10 rounded-2xl bg-blue-500/10 text-blue-700 dark:text-blue-300 dark:bg-blue-900/30 flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 grid grid-cols-1 gap-3">
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-blue-200/70 bg-blue-50/60 dark:bg-blue-900/20 dark:border-blue-900/40 p-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    @if(!empty($conversation->Receiver?->photo))
                                        <img
                                            class="w-10 h-10 rounded-full object-cover border border-blue-200 dark:border-blue-900/60"
                                            src="/storage/{{ $conversation->Receiver->photo }}"
                                            alt="{{ $conversation->Receiver->name }}">
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-white dark:bg-slate-800 text-blue-600 dark:text-blue-300 flex items-center justify-center border border-blue-200 dark:border-blue-900/60">
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                                                <circle cx="12" cy="7" r="4" stroke-width="1.5"></circle>
                                                <ellipse cx="12" cy="17" rx="7" ry="4" stroke-width="1.5"></ellipse>
                                            </svg>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="text-[11px] uppercase tracking-widest text-blue-700 dark:text-blue-300">@lang('ui.seller')</div>
                                        <div class="text-sm font-semibold text-slate-900 dark:text-white truncate">
                                            {{ $conversation->Receiver->name }}
                                        </div>
                                    </div>
                                </div>
                                <a href="tel:{{ $conversation->Receiver->phone }}"
                                   class="inline-flex items-center gap-1 text-xs font-medium text-blue-700 dark:text-blue-300">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                    {{ $conversation->Receiver->phone }}
                                </a>
                            </div>

                            <div class="flex items-center justify-between gap-3 rounded-xl border border-blue-200/70 bg-blue-50/60 dark:bg-blue-900/20 dark:border-blue-900/40 p-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    @if(!empty($conversation->Sender?->photo))
                                        <img
                                            class="w-10 h-10 rounded-full object-cover border border-blue-200 dark:border-blue-900/60"
                                            src="/storage/{{ $conversation->Sender->photo }}"
                                            alt="{{ $conversation->Sender->name }}">
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-white dark:bg-slate-800 text-blue-600 dark:text-blue-300 flex items-center justify-center border border-blue-200 dark:border-blue-900/60">
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                                                <circle cx="12" cy="7" r="4" stroke-width="1.5"></circle>
                                                <ellipse cx="12" cy="17" rx="7" ry="4" stroke-width="1.5"></ellipse>
                                            </svg>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="text-[11px] uppercase tracking-widest text-blue-700 dark:text-blue-300">@lang('ui.buyer')</div>
                                        <div class="text-sm font-semibold text-slate-900 dark:text-white truncate">
                                            {{ $conversation->Sender->name }}
                                        </div>
                                    </div>
                                </div>
                                <a href="tel:{{ $conversation->Sender->phone }}"
                                   class="inline-flex items-center gap-1 text-xs font-medium text-blue-700 dark:text-blue-300">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                    {{ $conversation->Sender->phone }}
                                </a>
                            </div>
                        </div>

                        <div class="mt-5 flex items-center gap-2">
                            <a href="{{ route('monitor_conversation' , $conversation) }}" target="_blank" rel="noopener"
                               class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold text-white bg-blue-500 rounded-lg hover:bg-blue-700 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                @lang('ui.view_conversation')
                            </a>
                            <button wire:click="delete({{ $conversation->id }})"
                                    wire:confirm="@lang('ui.are_you_sure')"
                                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold text-blue-700 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition"
                                    title="@lang('ui.delete')">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                <span class="hidden sm:inline">@lang('ui.delete')</span>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="flex flex-col items-center justify-center py-16 text-center rounded-3xl border border-dashed border-slate-200 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-900/40">
            <div class="relative mb-6">
                <div class="relative p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/70 dark:border-slate-800">
                    <svg class="w-16 h-16 text-slate-400 dark:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                </div>
            </div>
            <h3 class="mb-2 text-xl font-bold text-slate-900 dark:text-white">
                گفتگویی وجود ندارد
            </h3>
            <p class="max-w-md text-slate-500 dark:text-slate-400">
                @lang('ui.no_data')
            </p>
        </div>
    @endif
</div>
