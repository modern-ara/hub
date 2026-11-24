<div class="container mx-auto">
    @php
        $base_url = \App\Helpers\Configs::get('use_ftp', 0)
            ? rtrim((string) \App\Helpers\Configs::get('FTP_BASE_URL', ''), '/')
            : null;
        $themeColor = \App\Helpers\Configs::get('theme_color', '#2563eb');
        $accentColor = strtolower((string) $themeColor) === '#ffffff' ? '#2563eb' : $themeColor;
    @endphp

    @if(count($ads))
        <style>
            .special-ads-widget {
                --special-accent: {{ $accentColor }};
            }

            .special-ads-scroll {
                scrollbar-width: none;
                scroll-snap-type: x mandatory;
            }

            .special-ads-scroll::-webkit-scrollbar {
                display: none;
            }

            .special-ad-item {
                scroll-snap-align: start;
                animation: special-card-fade-in 480ms cubic-bezier(.22, 1, .36, 1) both;
                animation-delay: calc(var(--special-order) * 70ms);
            }

            @keyframes special-card-fade-in {
                from {
                    opacity: 0;
                    transform: translate3d(0, 14px, 0);
                }

                to {
                    opacity: 1;
                    transform: translate3d(0, 0, 0);
                }
            }

            @media (prefers-reduced-motion: reduce) {
                .special-ad-item {
                    animation: none;
                }
            }

            .special-ad-item:hover,
            .special-ad-item:focus-visible {
                border-color: color-mix(in srgb, var(--special-accent) 42%, transparent);
                box-shadow: 0 16px 32px -24px color-mix(in srgb, var(--special-accent) 42%, #0f172a);
            }

            .special-accent-bg {
                background-color: color-mix(in srgb, var(--special-accent) 10%, white);
            }

            .special-accent-text {
                color: var(--special-accent);
            }

            .dark .special-accent-bg {
                background-color: color-mix(in srgb, var(--special-accent) 16%, #0f172a);
            }
        </style>

        <section class="special-ads-widget my-4 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-[0_8px_30px_-24px_rgba(15,23,42,0.35)] dark:border-slate-800 dark:bg-slate-900"
                 aria-labelledby="special-ads-title">
            <header class="flex items-center gap-3 px-4 pb-3 pt-4 sm:px-5 sm:pb-4 sm:pt-5">
                <span class="special-accent-bg special-accent-text flex size-10 shrink-0 items-center justify-center rounded-xl" aria-hidden="true">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M13 2.8c2.8 1.7 6.5 5 6.5 10 0 5.8-4.2 8.4-7.5 8.4-3.6 0-7.5-2.3-7.5-7.8 0-2.5 1.2-4.3 2.6-5.5.5-.4 1.2-.1 1.2.6.1 1.5.7 2.5 1.6 2.5 1.5 0 2.5-2.5 2.2-7.1-.1-.8.4-1.4.9-1.1Z" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M9.3 17.5c0 2 1.3 3.3 2.9 3.6 1.5-.4 2.7-1.6 2.7-3.4 0-1.4-.7-2.3-1.5-2.9-.3-.2-.7 0-.8.4-.2.7-.5 1.2-1 1.2-.6 0-1-.5-1.1-1.4-.1-.4-.5-.5-.8-.2-.3.6-.4 1.6-.4 2.7Z" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>

                <div class="min-w-0 flex-1">
                    <h2 id="special-ads-title" class="text-[15px] font-bold leading-6 text-slate-900 dark:text-white sm:text-base">
                        @lang('forms.special_position')
                    </h2>
                </div>

                <a href="{{ route('special_ads') }}" wire:navigate aria-label="@lang('forms.view_all')"
                   class="group inline-flex shrink-0 items-center gap-1.5 rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-slate-300 hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500/30 dark:border-slate-700 dark:text-slate-300 dark:hover:border-slate-600 dark:hover:bg-slate-800 sm:text-sm">
                    <span>@lang('forms.view_all')</span>
                    <svg class="size-4 transition-transform group-hover:-translate-x-0.5 rtl:rotate-0 ltr:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="m15 5-7 7 7 7" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </header>

            <div class="relative border-t border-slate-100 bg-slate-50/70 px-3 py-4 dark:border-slate-800 dark:bg-slate-950/30 sm:px-5 sm:py-5" wire:ignore>
                <button type="button" data-special-prev
                        aria-label="{{ trim(str_replace(['&laquo;', '&raquo;'], '', __('pagination.previous'))) }}"
                        class="absolute start-2 top-1/2 z-10 hidden size-10 -translate-y-1/2 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 shadow-[0_8px_20px_-12px_rgba(15,23,42,0.5)] transition hover:scale-105 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:text-white sm:flex">
                    <svg class="size-4 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="m15 5-7 7 7 7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>

                <button type="button" data-special-next
                        aria-label="{{ trim(str_replace(['&laquo;', '&raquo;'], '', __('pagination.next'))) }}"
                        class="absolute end-2 top-1/2 z-10 hidden size-10 -translate-y-1/2 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 shadow-[0_8px_20px_-12px_rgba(15,23,42,0.5)] transition hover:scale-105 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500/30 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:text-white sm:flex">
                    <svg class="size-4 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="m9 5 7 7-7 7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>

                <div id="carousel_vip_ads" class="special-ads-scroll flex cursor-grab gap-3 overflow-x-auto px-0.5 pb-1 select-none sm:gap-4">
                    @foreach($ads as $ad)
                        <a href="{{ route('ad.view', ['ad' => $ad]) }}" wire:navigate aria-label="{{ $ad->title }}"
                           style="--special-order: {{ $loop->index }}"
                           class="special-ad-item group flex w-[210px] shrink-0 flex-col overflow-hidden rounded-2xl border border-slate-200/90 bg-white p-2.5 text-right shadow-[0_5px_18px_-16px_rgba(15,23,42,0.45)] transition duration-300 hover:-translate-y-1 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500/30 dark:border-slate-700/80 dark:bg-slate-800 sm:w-[224px]">
                            <div class="relative aspect-[4/3] overflow-hidden rounded-xl bg-slate-100 dark:bg-slate-900">
                                <img class="size-full object-cover object-center transition duration-500 group-hover:scale-[1.04]"
                                     src="{{ $ad->thumb ? $base_url . '/storage/uploads/' . $ad->slug . '/special.webp?v=' . $ad->thumb : '/storage/photos/default_image.png' }}"
                                     @if($ad->thumb) onerror="this.onerror=null;this.src='{{ $base_url . '/storage/uploads/' . $ad->slug . '/special.jpg?v=' . $ad->thumb }}';" @endif
                                     alt="{{ $ad->title }}" loading="lazy">

                                <span class="special-accent-bg special-accent-text absolute start-2 top-2 rounded-lg px-2 py-1 text-[10px] font-bold shadow-sm">
                                    @lang('ads.special')
                                </span>

                                @if($ad->status === 'out_of_stock')
                                    <span class="absolute inset-x-2 bottom-2 rounded-lg bg-rose-600 px-2 py-1.5 text-center text-[11px] font-bold text-white shadow-sm">
                                        {{ \App\Helpers\Configs::get('out_of_stock_label') ?? __('wallet.out_of_stock') }}
                                    </span>
                                @endif
                            </div>

                            <div class="flex flex-1 flex-col px-1 pb-1 pt-3">
                                <h3 class="line-clamp-2 min-h-12 text-sm font-semibold leading-6 text-slate-800 transition group-hover:text-slate-950 dark:text-slate-100 dark:group-hover:text-white">
                                    {{ str($ad->title)->words('8') }}
                                </h3>

                                @if($ad->price)
                                    <div class="mt-2 flex min-h-7 items-center">
                                        <span class="special-accent-text truncate text-sm font-extrabold">{{ $ad->numericPrice() }}</span>
                                    </div>
                                @else
                                    <div class="mt-2 min-h-7"></div>
                                @endif

                                <div class="mt-2 flex items-center gap-2 border-t border-slate-100 pt-2.5 text-[11px] text-slate-400 dark:border-slate-700/80 dark:text-slate-500">
                                    <span class="flex min-w-0 flex-1 items-center gap-1.5 truncate" title="{{ $ad->city_name }}">
                                        <svg class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 21s7-6.4 7-12a7 7 0 1 0-14 0c0 5.6 7 12 7 12Z" stroke-width="1.7"/><circle cx="12" cy="9" r="2.4" stroke-width="1.7"/></svg>
                                        <span class="truncate">{{ $ad->city_name }}</span>
                                    </span>
                                    <span class="size-1 rounded-full bg-slate-300 dark:bg-slate-600" aria-hidden="true"></span>
                                    <span class="shrink-0">{{ Verta($ad->published_at)->formatDifference() }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <script>
            (() => {
                const initializeSpecialAds = () => {
                    const slider = document.querySelector('#carousel_vip_ads');
                    if (!slider || slider.dataset.dragInitialized === 'true') return;

                    slider.dataset.dragInitialized = 'true';
                    let isDown = false;
                    let startX = 0;
                    let initialScroll = 0;
                    let isDragging = false;

                    const endDrag = () => {
                        isDown = false;
                        slider.classList.remove('cursor-grabbing');
                        requestAnimationFrame(() => isDragging = false);
                    };

                    const cards = [...slider.querySelectorAll('.special-ad-item')];
                    const widget = slider.closest('.special-ads-widget');

                    const getVisibleCardIndex = () => {
                        const sliderRect = slider.getBoundingClientRect();
                        const isRtl = getComputedStyle(slider).direction === 'rtl';
                        const sliderEdge = isRtl ? sliderRect.right : sliderRect.left;
                        let closestIndex = 0;
                        let closestDistance = Number.POSITIVE_INFINITY;

                        cards.forEach((card, index) => {
                            const cardRect = card.getBoundingClientRect();
                            const cardEdge = isRtl ? cardRect.right : cardRect.left;
                            const distance = Math.abs(cardEdge - sliderEdge);

                            if (distance < closestDistance) {
                                closestDistance = distance;
                                closestIndex = index;
                            }
                        });

                        return closestIndex;
                    };

                    const goToCard = offset => {
                        if (!cards.length) return;
                        const targetIndex = Math.min(Math.max(getVisibleCardIndex() + offset, 0), cards.length - 1);
                        cards[targetIndex].scrollIntoView({behavior: 'smooth', block: 'nearest', inline: 'start'});
                    };

                    widget?.querySelector('[data-special-prev]')?.addEventListener('click', () => goToCard(-1));
                    widget?.querySelector('[data-special-next]')?.addEventListener('click', () => goToCard(1));

                    slider.addEventListener('mousedown', event => {
                        isDown = true;
                        isDragging = false;
                        startX = event.pageX;
                        initialScroll = slider.scrollLeft;
                        slider.classList.add('cursor-grabbing');
                    });
                    slider.addEventListener('mousemove', event => {
                        if (!isDown) return;
                        event.preventDefault();
                        const distance = event.pageX - startX;
                        if (Math.abs(distance) > 8) isDragging = true;
                        slider.scrollLeft = initialScroll - distance;
                    });
                    slider.addEventListener('mouseup', endDrag);
                    slider.addEventListener('mouseleave', endDrag);
                    slider.querySelectorAll('a').forEach(link => link.addEventListener('click', event => {
                        if (isDragging) event.preventDefault();
                    }));
                };

                initializeSpecialAds();
                document.addEventListener('livewire:navigated', initializeSpecialAds);
            })();
        </script>
    @endif
</div>
