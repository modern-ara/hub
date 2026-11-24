<div
    x-data="chat()"
    x-init="init()"
    class="h-[calc(100vh-7.5rem)] flex flex-col bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl overflow-hidden container mx-auto"
>
    <header
        class="bg-white dark:bg-gray-800/95 backdrop-blur-sm shadow-sm z-20 flex items-center p-2 border-b border-gray-200 dark:border-slate-700 flex-shrink-0">
        <a href="{{ route('ad.view' , ['ad' => $conversation->ad]) }}" wire:navigate
           class="flex items-center gap-3 flex-grow overflow-hidden p-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-slate-700/50">
            <div
                class="flex-shrink-0 rounded-full bg-gray-200 dark:bg-slate-700 size-10 inline-flex items-center justify-center">
                <svg class="text-neutral-500 dark:text-neutral-400 size-6" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                    <path
                        d="M5 21C5 17.134 8.13401 14 12 14C15.866 14 19 17.134 19 21M16 7C16 9.20914 14.2091 11 12 11C9.79086 11 8 9.20914 8 7C8 4.79086 9.79086 3 12 3C14.2091 3 16 4.79086 16 7Z"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </div>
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
                    <a href="{{ route('users.edit', ['user' => $conversation->Sender]) }}" target="_blank"
                       class="flex items-center gap-3 px-4 py-2 text-sm text-rose-600 hover:bg-rose-50 rounded-md"
                       role="menuitem" aria-label="محدودسازی کاربر فرستنده {{ $conversation->Sender?->name }}">
                        <span>محدودسازی فرستنده</span>
                    </a>
                    <a href="{{ route('users.edit', ['user' => $conversation->Receiver]) }}" target="_blank"
                       class="flex items-center gap-3 px-4 py-2 text-sm text-rose-600 hover:bg-rose-50 rounded-md"
                       role="menuitem" aria-label="محدودسازی کاربر گیرنده {{ $conversation->Receiver?->name }}">
                        <span>محدودسازی گیرنده</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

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
                        'bg-white dark:bg-slate-700/80 rounded-bl-none ms-auto message_to_me' => $message->user_id != $conversation->sender_id,
                        'bg-sky-100 dark:bg-sky-800/80 rounded-br-none me-auto my_message' => $message->user_id == $conversation->receiver_id,
                    ])>
                            @if($message->type === 'img')
                                <a href="{{ asset($message->body) }}" target="_blank">
                                    <img src="{{ asset($message->body) }}" alt="Image"
                                         class="rounded-lg object-cover">
                                </a>
                            @else
                                <p class="text-sm text-neutral-800 dark:text-neutral-100 px-1.5 pt-1.5"
                                   style="word-break: break-word;">
                                    {{ $message->body }}
                                </p>
                            @endif

                            <div class="flex items-center justify-end gap-1.5 mt-1 self-end p-1">
                            <span class="text-xs text-neutral-500 dark:text-neutral-400 select-none">
                                {{ \Carbon\Carbon::parse($message->send_at)->format('H:i') }}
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
                <div wire:loading wire:target="image"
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
                    <button wire:click.prevent="$set('image', null)"
                            class="px-3 py-1 text-xs font-semibold bg-gray-200 dark:bg-slate-600 rounded-full">@lang('messages.cancel')
                    </button>
                    <button wire:click.prevent="sendImage" wire:loading.attr="disabled" wire:target="sendImage, image"
                            class="px-3 py-1 text-xs font-semibold bg-sky-500 text-white rounded-full">@lang('messages.send_image')
                    </button>
                </div>
            </div>
        @endif

        @if(!$image)
            <div class="relative">
                <input
                    wire:model="message"
                    @keydown.enter.prevent="sendMessage()"
                    autocomplete="off"
                    class="w-full bg-gray-100 dark:bg-slate-700 border-none rounded-full h-12 pl-12 pr-12 text-sm text-neutral-800 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-sky-500 dark:focus:ring-sky-500 transition duration-300"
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
                <div class="absolute right-2 top-1/2 -translate-y-1/2">
                    <button
                        @click="sendMessage()"
                        aria-label="Send Message"
                        class="grid place-items-center size-9 rounded-full bg-sky-500 text-white hover:bg-sky-600 dark:bg-sky-600 dark:hover:bg-sky-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                        :disabled="$wire.get('message').trim() === ''"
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

    <script>
        function chat() {
            return {
                show_menu: false,
                init() {
                    this.scrollToBottom('auto');

                    document.addEventListener('livewire:navigated', () => {
                        this.scrollToBottom('auto');
                    });

                    Livewire.hook('message.processed', (message, component) => {
                        if (component.id !== '{{ $this->getId() }}') return;

                        if (message.updateQueue.some(update => update.payload.method === 'sendMessage' || update.payload.method === 'sendImage')) return;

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
                }
            }
        }
    </script>
</div>
