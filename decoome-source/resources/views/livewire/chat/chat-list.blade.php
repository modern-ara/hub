<div class="container mx-auto">
    <div class="flex flex-row gap-4 p-4 bg-white rounded-2xl dark:bg-slate-900 h-[calc(100vh-180px)] md:h-[calc(100vh-120px)]">
        <!-- Conversations List - Left Side -->
        <div class="flex flex-col w-full max-h-full gap-3 overflow-y-auto scrollbar-hide rounded-xl xl:w-2/5"
             wire:poll.10s>
            <a href="{{ route('notifications') }}" wire:navigate
               class="group relative flex flex-row items-center gap-3 p-3 transition-all duration-200 bg-white border border-gray-200 rounded-xl dark:bg-slate-800 dark:border-gray-700">
                <div class="relative flex-shrink-0">
                    <div class="flex items-center justify-center border border-gray-200 rounded-full shadow-sm w-14 h-14 bg-gray-100 dark:bg-slate-700 dark:border-gray-700 text-slate-500 dark:text-slate-300">
                        <svg class="size-7" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 22C13.1046 22 14 21.1046 14 20H10C10 21.1046 10.8954 22 12 22Z" fill="currentColor"/>
                            <path d="M18 16V11C18 7.68629 15.7614 4.89677 12.75 4.16068V3C12.75 2.58579 12.4142 2.25 12 2.25C11.5858 2.25 11.25 2.58579 11.25 3V4.16068C8.23858 4.89677 6 7.68629 6 11V16L4.46967 17.5303C4.17678 17.8232 4.08914 18.2639 4.24753 18.6464C4.40591 19.0289 4.77939 19.278 5.1936 19.278H18.8064C19.2206 19.278 19.5941 19.0289 19.7525 18.6464C19.9109 18.2639 19.8232 17.8232 19.5303 17.5303L18 16Z" fill="currentColor"/>
                        </svg>
                    </div>
                </div>

                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <h3 class="text-sm font-medium text-gray-900 truncate dark:text-white">
                            اعلانات
                        </h3>
                    </div>
                    <p class="text-xs text-gray-600 truncate dark:text-gray-300 line-clamp-1">
                        پیام‌های عمومی و اطلاع‌رسانی سیستم
                    </p>
                </div>

                <div class="flex-shrink-0 inline-flex items-center gap-2">
                    @if((auth()->user()->notifications_count ?? 0) > 0)
                        <div class="inline-flex items-center gap-1.5 h-6 px-2.5 text-[11px] text-white rounded-full shadow-sm ring-1 ring-blue-300/70 dark:ring-blue-800 bg-blue-500 dark:bg-blue-600">
                            <span>{{ auth()->user()->notifications_count > 99 ? '99+' : auth()->user()->notifications_count }}</span>
                        </div>
                    @endif
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path opacity="0.5" d="M9.59236 3.20031C9.34886 3.40782 9.2271 3.51158 9.09706 3.59874C8.79896 3.79854 8.46417 3.93721 8.1121 4.00672C7.95851 4.03705 7.79903 4.04977 7.48008 4.07522L7.48007 4.07523C6.67869 4.13918 6.278 4.17115 5.94371 4.28923C5.17051 4.56233 4.56233 5.17051 4.28923 5.94371C4.17115 6.278 4.13918 6.67869 4.07523 7.48007L4.07522 7.48008C4.04977 7.79903 4.03705 7.95851 4.00672 8.1121C3.93721 8.46417 3.79854 8.79896 3.59874 9.09706C3.51158 9.2271 3.40781 9.34887 3.20028 9.59239L3.20027 9.5924C2.67883 10.2043 2.4181 10.5102 2.26522 10.8301C1.91159 11.57 1.91159 12.43 2.26522 13.1699C2.41811 13.4898 2.67883 13.7957 3.20027 14.4076L3.20031 14.4076C3.4078 14.6511 3.51159 14.7729 3.59874 14.9029C3.79854 15.201 3.93721 15.5358 4.00672 15.8879C4.03705 16.0415 4.04977 16.201 4.07522 16.5199L4.07523 16.5199C4.13918 17.3213 4.17115 17.722 4.28923 18.0563C4.56233 18.8295 5.17051 19.4377 5.94371 19.7108C6.27799 19.8288 6.67867 19.8608 7.48 19.9248L7.48008 19.9248C7.79903 19.9502 7.95851 19.963 8.1121 19.9933C8.46417 20.0628 8.79896 20.2015 9.09706 20.4013C9.22711 20.4884 9.34887 20.5922 9.5924 20.7997C10.2043 21.3212 10.5102 21.5819 10.8301 21.7348C11.57 22.0884 12.43 22.0884 13.1699 21.7348C13.4898 21.5819 13.7957 21.3212 14.4076 20.7997C14.6511 20.5922 14.7729 20.4884 14.9029 20.4013C15.201 20.2015 15.5358 20.0628 15.8879 19.9933C16.0415 19.963 16.201 19.9502 16.5199 19.9248L16.52 19.9248C17.3213 19.8608 17.722 19.8288 18.0563 19.7108C18.8295 19.4377 19.4377 18.8295 19.7108 18.0563C19.8288 17.722 19.8608 17.3213 19.9248 16.52L19.9248 16.5199C19.9502 16.201 19.963 16.0415 19.9933 15.8879C20.0628 15.5358 20.2015 15.201 20.4013 14.9029C20.4884 14.7729 20.5922 14.6511 20.7997 14.4076C21.3212 13.7957 21.5819 13.4898 21.7348 13.1699C22.0884 12.43 22.0884 11.57 21.7348 10.8301C21.5819 10.5102 21.3212 10.2043 20.7997 9.5924C20.5922 9.34887 20.4884 9.22711 20.4013 9.09706C20.2015 8.79896 20.0628 8.46417 19.9933 8.1121C19.963 7.95851 19.9502 7.79903 19.9248 7.48008L19.9248 7.48C19.8608 6.67867 19.8288 6.27799 19.7108 5.94371C19.4377 5.17051 18.8295 4.56233 18.0563 4.28923C17.722 4.17115 17.3213 4.13918 16.5199 4.07523L16.5199 4.07522C16.201 4.04977 16.0415 4.03705 15.8879 4.00672C15.5358 3.93721 15.201 3.79854 14.9029 3.59874C14.7729 3.51158 14.6511 3.40781 14.4076 3.20027C13.7957 2.67883 13.4898 2.41811 13.1699 2.26522C12.43 1.91159 11.57 1.91159 10.8301 2.26522C10.5102 2.4181 10.2043 2.67883 9.5924 3.20027L9.59236 3.20031Z" fill="#306cf8"></path>
                        <path d="M16.3736 9.86298C16.6914 9.54515 16.6914 9.02984 16.3736 8.71201C16.0557 8.39417 15.5404 8.39417 15.2226 8.71201L10.3723 13.5623L8.77753 11.9674C8.4597 11.6496 7.94439 11.6496 7.62656 11.9674C7.30873 12.2853 7.30873 12.8006 7.62656 13.1184L9.79685 15.2887C10.1147 15.6065 10.63 15.6065 10.9478 15.2887L16.3736 9.86298Z" fill="#306cf8"></path>
                    </svg>
                </div>
            </a>

            @foreach($conversations as $conversation)
                    @php
                        $isCurrentUserSender = (int) $conversation->sender_id === (int) auth()->id();
                        $otherUser = $isCurrentUserSender ? $conversation->Receiver : $conversation->Sender;
                        $unreadCount = $isCurrentUserSender
                            ? $conversation->sender_unread_messages_count
                            : $conversation->receiver_unread_messages_count;
                        $hasUnread = $unreadCount > 0;
                    @endphp

                    <a href="{{ route('conversation' , ['Conversation' => $conversation->slug]) }}" wire:navigate
                       class="group relative flex flex-row items-center gap-3 p-3 transition-all duration-200 bg-white border border-gray-200 rounded-xl dark:bg-slate-800 dark:border-gray-700 hover:shadow-lg hover:border-blue-300 dark:hover:border-blue-600 hover:-translate-y-0.5 {{ $hasUnread ? 'bg-blue-50 dark:bg-blue-900/20 border-blue-200 dark:border-blue-800' : '' }}">
                        <!-- Avatar -->
                        <div class="relative flex-shrink-0">
                            @if(!empty($otherUser?->photo))
                                <img
                                    class="object-cover border border-gray-200 rounded-full shadow-sm w-14 h-14 dark:border-gray-700"
                                    src="/storage/{{ $otherUser->photo }}"
                                    alt="{{ $otherUser->name ?? __('ui.deleted_user') }}">
                            @else
                                <div class="flex items-center justify-center border border-gray-200 rounded-full shadow-sm w-14 h-14 bg-gray-100 dark:bg-slate-700 dark:border-gray-700 text-slate-500 dark:text-slate-300">
                                    <svg class="size-7" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                                        <circle cx="12" cy="7" r="4" stroke-width="1.5"></circle>
                                        <ellipse cx="12" cy="17" rx="7" ry="4" stroke-width="1.5"></ellipse>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <!-- Content -->
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <h3 class="text-sm font-medium text-gray-900 truncate dark:text-white">
                                    {{ $otherUser->name ?? __('ui.deleted_user') }}
                                </h3>
                                <span class="flex-shrink-0 text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">
                                    {{ Verta($conversation->updated_at)->formatDifference() }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-600 truncate dark:text-gray-300 line-clamp-1">
                                {{ Str::words($conversation->preview_text ?? __('chat.no_message'), 8) }}
                            </p>
                        </div>

                        <!-- Active Indicator -->
                        <div class="flex-shrink-0">
                            @if($hasUnread)
                                <div class="inline-flex items-center gap-1.5 h-6 px-2.5 text-[11px] text-white rounded-full shadow-sm ring-1 ring-blue-300/70 dark:ring-blue-800 bg-blue-500 dark:bg-blue-600">
                                    <span class="inline-flex w-3.5 h-3.5 items-center justify-center rounded-full bg-white/25">
                                        <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                    </span>
                                    <span>{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
                                </div>
                            @else
                                <div class="w-2 h-2 rounded-full bg-gray-300 dark:bg-gray-600"></div>
                            @endif
                        </div>
                    </a>
            @endforeach
        </div>

        <!-- Right Side - Empty State / Chat Preview -->
        <div class="items-center justify-center hidden w-full max-h-full overflow-y-auto shadow-inner bg-gradient-to-br from-gray-50 to-gray-100 dark:from-slate-800 dark:to-slate-900 scrollbar-hide rounded-2xl lg:flex text-neutral-500">
            <div class="flex flex-col items-center justify-center max-w-md px-6 text-center">
                <!-- Icon -->
                <div class="relative mb-8">
                    <div class="absolute inset-0 rounded-full bg-gradient-to-r from-blue-400 via-purple-500 to-pink-500 blur-3xl opacity-30 animate-pulse"></div>
                    <div class="relative p-8 bg-white border border-gray-200 rounded-full shadow-xl dark:bg-slate-800 dark:border-gray-700">
                        <svg class="w-24 h-24 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                    </div>
                </div>

                <!-- Text -->
                <h3 class="mb-3 text-2xl font-medium text-gray-800 dark:text-gray-200">
                    @lang('messages.select_a_chat')
                </h3>
                <p class="mb-8 text-sm text-gray-500 dark:text-gray-400">
                    @lang('chat.select_chat_from_list')
                </p>

                <!-- Decorative Elements -->
                <div class="absolute w-32 h-32 bg-blue-200 rounded-full top-10 right-10 blur-3xl opacity-20 dark:bg-blue-900"></div>
                <div class="absolute w-40 h-40 bg-purple-200 rounded-full bottom-10 left-10 blur-3xl opacity-20 dark:bg-purple-900"></div>
            </div>
        </div>
    </div>

    <style>
        .real_container {
            min-height: 1vh !important;
        }

        /* Custom Scrollbar */
        .scrollbar-hide::-webkit-scrollbar {
            width: 6px;
        }

        .scrollbar-hide::-webkit-scrollbar-track {
            background: transparent;
        }

        .scrollbar-hide::-webkit-scrollbar-thumb {
            background: rgba(156, 163, 175, 0.3);
            border-radius: 3px;
        }

        .scrollbar-hide::-webkit-scrollbar-thumb:hover {
            background: rgba(156, 163, 175, 0.5);
        }

        .dark .scrollbar-hide::-webkit-scrollbar-thumb {
            background: rgba(75, 85, 99, 0.5);
        }

        .dark .scrollbar-hide::-webkit-scrollbar-thumb:hover {
            background: rgba(75, 85, 99, 0.7);
        }
    </style>
</div>
