<div
    x-data="chat()"
    x-init="init()"
    class="h-[calc(100vh-7.5rem)] flex flex-col bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl overflow-hidden container mx-auto"
>
    <header
        class="bg-white dark:bg-gray-800/95 backdrop-blur-sm shadow-sm z-20 flex items-center p-2 border-b border-gray-200 dark:border-slate-700 flex-shrink-0">
        <a href="{{ route('ad.view' , ['ad' => $conversation->ad]) }}" wire:navigate
           class="flex items-center gap-3 flex-grow overflow-hidden p-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-slate-700/50">
            @php
                $chatUser = ((int) $conversation->sender_id === (int) auth()->id()) ? $conversation->Receiver : $conversation->Sender;
            @endphp
            @if(!empty($chatUser?->photo))
                <img
                    class="size-10 rounded-full object-cover border border-gray-200 dark:border-slate-700 flex-shrink-0"
                    src="/storage/{{ $chatUser->photo }}"
                    alt="{{ $chatUser->name ?? __('ui.deleted_user') }}">
            @else
                <div
                    class="flex-shrink-0 rounded-full bg-gray-200 dark:bg-slate-700 size-10 inline-flex items-center justify-center">
                    <svg class="text-neutral-500 dark:text-neutral-400 size-6" viewBox="0 0 24 24" fill="none"
                         xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                        <path
                            d="M5 21C5 17.134 8.13401 14 12 14C15.866 14 19 17.134 19 21M16 7C16 9.20914 14.2091 11 12 11C9.79086 11 8 9.20914 8 7C8 4.79086 9.79086 3 12 3C14.2091 3 16 4.79086 16 7Z"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"></path>
                    </svg>
                </div>
            @endif
            <div class="flex-grow overflow-hidden">
                <h2 class="text-sm font-bold text-neutral-800 dark:text-white truncate">
                    {{ Str::words($conversation->preview_text , 6) }}
                </h2>
                <p class="text-xs text-neutral-500 dark:text-neutral-400 truncate">
                    {{ $contact_name }}
                </p>
            </div>
        </a>
        <div class="relative flex-shrink-0">
            <button @click="show_menu = !show_menu" aria-label="Toggle Menu"
                    class="p-2 rounded-full text-neutral-600 dark:text-neutral-300 hover:bg-gray-100 dark:hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                <svg class="size-6" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M12 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"></path>
                </svg>
            </button>

            <div
                x-show="show_menu"
                @click.outside="show_menu = false"
                x-transition
                style="display: none;"
                class="absolute top-full left-2 mt-2 w-64 rounded-md shadow-lg bg-white dark:bg-gray-800 backdrop-blur-xl ring-1 ring-black ring-opacity-5 dark:ring-slate-700 p-2 z-50">
                <div class="py-1" role="menu" aria-orientation="vertical">
                    <a href="{{ route('ad.view' , ['ad' => $conversation->ad]) }}" wire:navigate
                       class="flex items-center gap-3 px-4 py-2 text-sm text-neutral-700 dark:text-neutral-200 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-md"
                       role="menuitem">
                        <svg class="inline-block size-5 text-neutral-500" viewBox="0 0 24 24" fill="none"
                             xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                            <path d="M20 4V20M4 12H16M4 12L8 8M4 12L8 16" stroke="currentColor" stroke-width="2"
                                  stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                        <span>@lang('ad.go_to_ad')</span>
                    </a>
                    <div class="border-t border-gray-100 dark:border-slate-700 my-1"></div>
                    <button type="button" wire:click="openReportModal"
                            class="w-full text-left flex items-center gap-3 px-4 py-2 text-sm text-rose-600 dark:text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-500/10 rounded-md"
                            role="menuitem" aria-label="گزارش تخلف این چت">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                      d="M4 1C3.44772 1 3 1.44772 3 2V22C3 22.5523 3.44772 23 4 23C4.55228 23 5 22.5523 5 22V13.5983C5.46602 13.3663 6.20273 13.0429 6.99251 12.8455C8.40911 12.4914 9.54598 12.6221 10.168 13.555C11.329 15.2964 13.5462 15.4498 15.2526 15.2798C17.0533 15.1004 18.8348 14.5107 19.7354 14.1776C20.5267 13.885 21 13.1336 21 12.3408V5.72337C21 4.17197 19.3578 3.26624 18.0489 3.85981C16.9875 4.34118 15.5774 4.87875 14.3031 5.0563C12.9699 5.24207 12.1956 4.9907 11.832 4.44544C10.5201 2.47763 8.27558 2.24466 6.66694 2.37871C6.0494 2.43018 5.47559 2.53816 5 2.65249V2C5 1.44772 4.55228 1 4 1ZM5 4.72107V11.4047C5.44083 11.2247 5.95616 11.043 6.50747 10.9052C8.09087 10.5094 10.454 10.3787 11.832 12.4455C12.3106 13.1634 13.4135 13.4531 15.0543 13.2897C16.5758 13.1381 18.1422 12.6321 19 12.3172V5.72337C19 5.67794 18.9081 5.66623 18.875 5.68126C17.7575 6.18804 16.1396 6.81972 14.5791 7.03716C13.0776 7.24639 11.2104 7.1185 10.168 5.55488C9.47989 4.52284 8.2244 4.25586 6.83304 4.3718C6.12405 4.43089 5.46427 4.58626 5 4.72107Z"
                                      fill="CurrentColor"></path>
                            </g>
                        </svg>
                        <span>گزارش تخلف</span>
                    </button>
                    @if($blocked !== 'blocker')
                        <button wire:click="block" wire:confirm="@lang('ui.are_you_sure')"
                                class="w-full text-left flex items-center gap-3 px-4 py-2 text-sm text-rose-600 dark:text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-500/10 rounded-md"
                                role="menuitem">
                            <svg class="size-5" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill="none"
                                 stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                 stroke-width="1.5">
                                <circle cy="8" cx="8" r="6.25"></circle>
                                <line x1="4.25" x2="12.25" y1="11.75" y2="3.75"></line>
                            </svg>
                            <span>@lang('chat.block_user')</span>
                        </button>
                    @else
                        <button wire:click="unblock" wire:confirm="@lang('ui.are_you_sure')"
                                class="w-full text-left flex items-center gap-3 px-4 py-2 text-sm text-sky-600 dark:text-sky-500 hover:bg-sky-50 dark:hover:bg-sky-500/10 rounded-md"
                                role="menuitem">
                            <svg class="size-5" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" fill="none"
                                 stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                 stroke-width="1.5">
                                <circle cy="8" cx="8" r="6.25"></circle>
                                <line x1="4.25" x2="12.25" y1="11.75" y2="3.75"></line>
                            </svg>
                            <span>@lang('chat.unblock_user')</span>
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </header>

    @if($showReportModal)
        <div class="fixed inset-0 z-[60] flex items-center justify-center bg-black/40 p-4" role="dialog"
             aria-modal="true" aria-label="گزارش تخلف">
            <form wire:submit="submitReport"
                  class="w-full max-w-lg rounded-2xl bg-white p-5 shadow-xl dark:bg-slate-900">
                <h3 class="text-lg font-bold dark:text-white">گزارش تخلف</h3>
                <label for="chat-report-content" class="mt-4 block text-sm font-medium dark:text-slate-200">توضیحات
                    <span class="text-rose-600">*</span></label>
                <textarea id="chat-report-content" wire:model="reportContent"
                          class="mt-1 min-h-28 w-full rounded-lg border-slate-300 dark:bg-slate-800"
                          placeholder="شرح تخلف را بنویسید" aria-label="توضیحات گزارش" required></textarea>
                @error('reportContent') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                <div class="mt-4 flex justify-end gap-2">
                    <button type="button" wire:click="$set('showReportModal', false)"
                            class="rounded-lg px-4 py-2 text-sm" aria-label="بستن گزارش">انصراف
                    </button>
                    <button type="submit" class="rounded-lg bg-amber-500 px-4 py-2 text-sm text-white"
                            aria-label="ثبت گزارش">ثبت گزارش
                    </button>
                </div>
            </form>
        </div>
    @endif

    <main
        x-ref="messages"
        id="messages-container"
        class="flex-grow overflow-y-auto p-4 bg-fixed bg-slate-100 dark:bg-slate-900 bg-[url('/storage/photos/chat-light.png')] dark:bg-[url('/storage/photos/chat-dark.png')]"
    >
        <div class="flex flex-col justify-end min-h-full">
            @if(\App\Helpers\Configs::get('conversation_rules' , 0) != 0)
                <div
                    class="mb-4 p-3 rounded-lg bg-rose-100 dark:bg-rose-900/50 text-rose-800 dark:text-rose-200 text-xs text-center mx-auto max-w-sm shadow-sm">
                    {{ \App\Helpers\Configs::get('conversation_rules') }}
                </div>
            @endif

            <div class="flex flex-col gap-y-3" wire:poll.keep-alive.10s>
                @foreach($chats as $message)
                    @if($message->type === 'admin_text')
                        <div class="p-2 bg-rose-500/20 text-rose-500 rounded-lg w-full text-center backdrop-blur-sm">
                            {{ $message->body }}
                        </div>
                    @else
                        <div @class([
                        'flex flex-col p-1.5 rounded-xl max-w-[85%] md:max-w-md w-fit shadow-sm',
                        'bg-white dark:bg-slate-700/80 rounded-bl-none ms-auto message_to_me' => $message->user_id != auth()->id(),
                        'bg-sky-100 dark:bg-sky-800/80 rounded-br-none me-auto my_message' => $message->user_id == auth()->id(),
                    ])>
                            @if($message->type === 'img')
                                <button type="button" @click="openImage('{{ asset($message->body) }}')" class="block">
                                    <img src="{{ asset($message->body) }}" alt="Image"
                                         class="rounded-lg object-cover">
                                </button>
                            @elseif(in_array($message->type, ['voice', 'admin_voice']))
                                <audio controls class="w-64 max-w-full" src="{{ asset($message->body) }}"></audio>
                            @else
                                <p class="text-sm text-neutral-800 dark:text-neutral-100 px-1.5 pt-1.5"
                                   style="word-break: break-word;">
                                    {!! preg_replace('/(https?:\/\/[^\s]+)/', '<a href="$1" target="_blank" rel="noopener noreferrer" class="text-blue-600 dark:text-blue-400 hover:underline">$1</a>', e($message->body)) !!}
                                </p>
                            @endif

                            <div class="flex items-center justify-end gap-1.5 mt-1 self-end p-1">
                            <span class="text-xs text-neutral-500 dark:text-neutral-400 select-none">
                                @formatDate(\Carbon\Carbon::parse($message->send_at))
                            </span>
                                @if($message->user_id == auth()->id())
                                    <svg class="size-4 text-sky-500" viewBox="0 0 24 24" fill="currentColor">
                                        <path
                                            d="M17.414 7.464a1 1 0 0 0-1.414 0L11 12.05l-2.45-2.45a1 1 0 0 0-1.414 1.414l3.157 3.157a1 1 0 0 0 1.414 0l5.707-5.707a1 1 0 0 0 0-1.414z"/>
                                        <path
                                            d="m11.293 15.293-1.436-1.436-1.293 1.293a1 1 0 0 0 1.414 1.414l1.315-1.315.012.012a.999.999 0 0 0 1.414 0l5.707-5.707a1 1 0 0 0-1.414-1.414l-4.99 4.99z"/>
                                    </svg>
                                @endif
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
            <div id="end-of-messages" class="h-1"></div>
        </div>
    </main>

    <footer
        class="flex-shrink-0 bg-white/80 dark:bg-gray-800/80 backdrop-blur-md border-t border-gray-200 dark:border-slate-700 p-2.5">
        @if($image)
            <div class="relative p-2 border border-gray-200 dark:border-slate-600 rounded-lg mb-2">
                <div wire:loading wire:target="image,sendImage"
                     class="absolute inset-0 bg-slate-900/50 flex items-center justify-center rounded-lg z-10">
                    <svg class="size-8 animate-spin text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                         viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </div>

                @if ($image && !$errors->has('image'))
                    <img src="{{ $image->temporaryUrl() }}" class="max-h-32 rounded-md object-contain w-full">
                @endif

                @error('image')
                <div class="text-rose-600 text-xs mt-1 p-2 bg-rose-50 dark:bg-rose-900/20 rounded-md">{{ $message }}</div>
                @enderror

                <div class="mt-2 flex justify-end gap-2">
                    <button wire:click.prevent="$set('image', null)" wire:loading.attr="disabled"
                            wire:target="sendImage"
                            class="px-3 py-1 text-xs font-semibold bg-gray-200 dark:bg-slate-600 rounded-full">@lang('chat.cancel')
                    </button>
                    <button wire:click.prevent="sendImage" wire:loading.attr="disabled" wire:target="sendImage, image"
                            class="px-3 py-1 text-xs font-semibold bg-sky-500 text-white rounded-full">@lang('chat.send_image_button')
                    </button>
                </div>
                <div wire:loading wire:target="sendImage"
                     class="mt-2 text-xs font-semibold text-sky-600 dark:text-sky-300">
                    در حال آپلود تصویر...
                </div>
            </div>
        @endif

        @if(!$image)
            <div x-show="isUploadingVoice" style="display: none;"
                 class="flex items-center gap-3 h-12 px-4 mb-2 rounded-full bg-sky-50 dark:bg-sky-900/40 text-sky-700 dark:text-sky-200">
                <svg class="size-5 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span class="text-sm font-semibold">در حال ارسال ویس...</span>
            </div>

            <div x-show="isRecording" style="display: none;"
                 class="flex items-center justify-between h-12 px-4 mb-2 rounded-full bg-rose-50 dark:bg-rose-900/50">
                <div class="flex items-center">
                    <span class="bg-rose-500 rounded-full size-3 animate-pulse"></span>
                    <span class="font-mono text-sm text-rose-700 dark:text-rose-300 me-2" x-text="recordingTimer"></span>
                </div>
                <div class="flex items-center gap-2">
                    <button @click="cancelRecording()"
                            class="text-xs font-semibold text-neutral-600 dark:text-neutral-300">
                        @lang('chat.cancel')
                    </button>
                    <button @click="stopRecording()"
                            class="grid text-white rounded-full place-items-center size-9 bg-sky-500">
                        <svg class="size-5" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M3.4,20.4l17.4-8.4c0.5-0.2,0.5-1,0-1.2L3.4,2.4C2.9,2.2,2.3,2.6,2.3,3.2l1.6,6.3c0.1,0.4,0.4,0.6,0.8,0.6h6.5 c0.3,0,0.5,0.2,0.5,0.5s-0.2,0.5-0.5,0.5H4.7c-0.4,0-0.7,0.2-0.8,0.6l-1.6,6.3C2.3,19.4,2.9,19.8,3.4,20.4z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div x-show="!isRecording" class="relative">
                <input
                    wire:model="message"
                    @keydown.enter.prevent="sendMessage()"
                    autocomplete="off"
                    :disabled="isUploadingVoice"
                    class="w-full bg-gray-100 dark:bg-slate-700 border-none rounded-full h-12 pl-20 pr-12 text-sm text-neutral-800 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-sky-500 dark:focus:ring-sky-500 transition duration-300"
                    placeholder="@lang('ui.write')"
                    x-ref="message_input"
                >
                <div class="absolute left-2 top-1/2 -translate-y-1/2">
                    <input type="file" wire:model.live="image" id="imageUpload" class="hidden">
                    <label for="imageUpload"
                           class="p-2 cursor-pointer text-neutral-500 dark:text-neutral-400 hover:text-sky-500">
                        <svg class="size-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                             xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path>
                        </svg>
                    </label>
                </div>
                <div class="absolute left-12 top-1/2 -translate-y-1/2">
                    <button
                        type="button"
                        @click="startRecording()"
                        :disabled="isUploadingVoice"
                        class="p-2 text-neutral-500 dark:text-neutral-400 hover:text-rose-500 disabled:opacity-50"
                        aria-label="Record Voice"
                    >
                        <svg class="size-6" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M12,14c1.66,0,3-1.34,3-3V5c0-1.66-1.34-3-3-3S9,3.34,9,5v6C9,12.66,10.34,14,12,14z M17,11c0,2.76-2.24,5-5,5s-5-2.24-5-5H5c0,3.53,2.61,6.43,6,6.92V21h2v-3.08c3.39-0.49,6-3.39,6-6.92H17z"/>
                        </svg>
                    </button>
                </div>
                <div class="absolute right-2 top-1/2 -translate-y-1/2">
                    <button
                        @click="sendMessage()"
                        aria-label="Send Message"
                        class="grid place-items-center size-9 rounded-full bg-sky-500 text-white hover:bg-sky-600 dark:bg-sky-600 dark:hover:bg-sky-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                        :disabled="$wire.get('message').trim() === '' || isUploadingVoice"
                    >
                        <div wire:loading.remove wire:target="sendMessage">
                            <svg class="size-5" viewBox="0 0 24 24" fill="currentColor"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M3.4,20.4l17.4-8.4c0.5-0.2,0.5-1,0-1.2L3.4,2.4C2.9,2.2,2.3,2.6,2.3,3.2l1.6,6.3c0.1,0.4,0.4,0.6,0.8,0.6h6.5 c0.3,0,0.5,0.2,0.5,0.5s-0.2,0.5-0.5,0.5H4.7c-0.4,0-0.7,0.2-0.8,0.6l-1.6,6.3C2.3,19.4,2.9,19.8,3.4,20.4z"/>
                            </svg>
                        </div>
                        <div wire:loading wire:target="sendMessage">
                            <svg class="size-5 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none"
                                 viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                      d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                    </button>
                </div>
            </div>
        @endif
    </footer>

    <div
        x-show="zoomImage"
        x-transition.opacity
        @click.self="closeImage()"
        @keydown.escape.window="closeImage()"
        style="display: none;"
        class="fixed inset-0 z-[70] bg-black/75 backdrop-blur-sm p-4 md:p-8 flex items-center justify-center"
    >
        <button type="button" @click="closeImage()"
                class="absolute top-4 right-4 text-white/90 hover:text-white text-3xl leading-none">&times;
        </button>
        <img :src="zoomImage" alt="Zoomed image"
             class="max-w-full max-h-full rounded-xl shadow-2xl object-contain">
    </div>

    <script>
        function chat() {
            return {
                show_menu: false,
                zoomImage: null,
                isRecording: false,
                isUploadingVoice: false,
                recordingTime: 0,
                recordingTimer: '00:00',
                mediaRecorder: null,
                audioChunks: [],
                recordingMimeType: 'audio/webm',
                timerInterval: null,
                init() {
                    this.scrollToBottom('auto');

                    document.addEventListener('livewire:navigated', () => {
                        this.scrollToBottom('auto');
                    });

                    Livewire.hook('message.processed', (message, component) => {
                        if (component.id !== '{{ $this->getId() }}') return;

                        if (message.updateQueue.some(update => update.payload.method === 'sendMessage' || update.payload.method === 'sendImage' || update.payload.method === 'saveVoice')) return;

                        const container = this.$refs.messages;
                        const isScrolledToBottom = container.scrollHeight - container.scrollTop - container.clientHeight < 150;

                        if (isScrolledToBottom) {
                            this.scrollToBottom('smooth');
                        }
                    });
                },
                sendMessage() {
                    if (this.$wire.get('message').trim() === '') return;

                    this.$wire.sendMessage().then(() => {
                        this.$nextTick(() => {
                            this.scrollToBottom('auto');
                        });
                    });
                },
                scrollToBottom(behavior = 'smooth') {
                    this.$nextTick(() => {
                        if (this.$refs.messages) {
                            this.$refs.messages.scrollTo({
                                top: this.$refs.messages.scrollHeight,
                                behavior: behavior
                            });
                        }
                    });
                },
                openImage(src) {
                    this.zoomImage = src;
                    document.body.classList.add('overflow-hidden');
                },
                closeImage() {
                    this.zoomImage = null;
                    document.body.classList.remove('overflow-hidden');
                },
                clientLog(type, context = {}) {
                    const payload = {
                        type,
                        context,
                        at: new Date().toISOString(),
                        userAgent: navigator.userAgent,
                    };

                    console.error('[chat voice]', payload);

                    try {
                        const key = 'chat_voice_debug_logs';
                        const logs = JSON.parse(localStorage.getItem(key) || '[]');
                        logs.push(payload);
                        localStorage.setItem(key, JSON.stringify(logs.slice(-30)));
                    } catch (e) {
                        console.error('localStorage log failed', e);
                    }

                    try {
                        this.$wire.call('logVoiceClientError', type, payload);
                    } catch (e) {
                        console.error('server log call failed', e);
                    }
                },
                async startRecording() {
                    if (this.isRecording || this.isUploadingVoice) return;
                    try {
                        const stream = await navigator.mediaDevices.getUserMedia({audio: true});

                        const preferredMimeTypes = [
                            'audio/webm;codecs=opus',
                            'audio/webm',
                            'audio/ogg;codecs=opus',
                            'audio/ogg',
                            'audio/mp4;codecs=mp4a.40.2',
                            'audio/mp4',
                        ];

                        const selectedMimeType = preferredMimeTypes.find((mimeType) => MediaRecorder.isTypeSupported(mimeType)) || '';
                        this.recordingMimeType = selectedMimeType || 'audio/webm';

                        const options = {audioBitsPerSecond: 128000};
                        if (selectedMimeType) options.mimeType = selectedMimeType;

                        this.mediaRecorder = new MediaRecorder(stream, options);

                        this.mediaRecorder.ondataavailable = event => {
                            if (event.data && event.data.size > 0) {
                                this.audioChunks.push(event.data);
                            }
                        };

                        this.mediaRecorder.onstop = () => {
                            if (this.audioChunks.length === 0) return;
                            const recorderMimeType = (this.mediaRecorder && this.mediaRecorder.mimeType)
                                ? this.mediaRecorder.mimeType
                                : this.recordingMimeType;
                            const cleanMimeType = (recorderMimeType || 'audio/webm').split(';')[0].trim();
                            const audioBlob = new Blob(this.audioChunks, {type: cleanMimeType});
                            const extension = cleanMimeType.includes('ogg')
                                ? 'ogg'
                                : (cleanMimeType.includes('mp4') ? 'm4a' : 'webm');
                            const audioFile = new File([audioBlob], `voice-${Date.now()}.${extension}`, {
                                type: cleanMimeType
                            });

                            this.isUploadingVoice = true;
                            this.$wire.upload('voice', audioFile, (uploadedFilename) => {
                                this.$wire.call('saveVoice', uploadedFilename)
                                    .then(() => {
                                        this.$nextTick(() => this.scrollToBottom('auto'));
                                    })
                                    .catch((error) => {
                                        this.clientLog('desktop saveVoice call failed', {
                                            error: error ? (error.message || JSON.stringify(error)) : 'unknown',
                                            mime: cleanMimeType,
                                            size: audioFile.size,
                                        });
                                        alert('ذخیره ویس ناموفق بود (DESKTOP_SAVE_FAIL).');
                                    })
                                    .finally(() => {
                                        this.isUploadingVoice = false;
                                    });
                            }, (error) => {
                                this.clientLog('desktop livewire upload failed', {
                                    error: error ? (error.message || JSON.stringify(error)) : 'unknown',
                                    mime: cleanMimeType,
                                    size: audioFile.size,
                                });
                                this.isUploadingVoice = false;
                                alert('ارسال ویس ناموفق بود (DESKTOP_UPLOAD_FAIL).');
                            });

                            this.audioChunks = [];
                            stream.getTracks().forEach(track => track.stop());
                        };

                        this.mediaRecorder.start(250);
                        this.isRecording = true;
                        this.startTimer();

                    } catch (err) {
                        this.clientLog('desktop microphone access failed', {
                            error: err ? (err.message || JSON.stringify(err)) : 'unknown'
                        });
                        alert('@lang('chat.microphone_permission_required')' + ' (DESKTOP_MIC_FAIL)');
                    }
                },
                stopRecording() {
                    if (!this.isRecording) return;
                    this.mediaRecorder.stop();
                    this.isRecording = false;
                    this.stopTimer();
                },
                cancelRecording() {
                    if (!this.isRecording) return;
                    this.audioChunks = [];
                    this.mediaRecorder.stop();
                    this.isRecording = false;
                    this.stopTimer();
                },
                startTimer() {
                    this.recordingTime = 0;
                    this.timerInterval = setInterval(() => {
                        this.recordingTime++;
                        const minutes = Math.floor(this.recordingTime / 60).toString().padStart(2, '0');
                        const seconds = (this.recordingTime % 60).toString().padStart(2, '0');
                        this.recordingTimer = `${minutes}:${seconds}`;
                    }, 1000);
                },
                stopTimer() {
                    clearInterval(this.timerInterval);
                    this.recordingTimer = '00:00';
                }
            }
        }
    </script>
</div>
