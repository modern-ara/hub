<div x-data="{ transaction{{$payment->id}}show: false }" class="relative px-2 md:px-4">
    <!-- Elegant Minimal Button -->
    <button
        @click="transaction{{$payment->id}}show = !transaction{{$payment->id}}show"
        class="group w-full flex items-center justify-center gap-2 py-3 text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-slate-200 transition-all duration-200 relative">
        <!-- Left Icon -->
        <svg class="size-4 transition-transform duration-300"
             :class="transaction{{$payment->id}}show ? 'rotate-180' : ''"
             viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path
                d="M5.70711 9.71069C5.31658 10.1012 5.31658 10.7344 5.70711 11.1249L10.5993 16.0123C11.3805 16.7927 12.6463 16.7924 13.4271 16.0117L18.3174 11.1213C18.708 10.7308 18.708 10.0976 18.3174 9.70708C17.9269 9.31655 17.2937 9.31655 16.9032 9.70708L12.7176 13.8927C12.3271 14.2833 11.6939 14.2832 11.3034 13.8927L7.12132 9.71069C6.7308 9.32016 6.09763 9.32016 5.70711 9.71069Z"
                fill="currentColor"></path>
        </svg>

        <!-- Text -->
        <span>@lang('securePayment.ad_info_at_transaction_start')</span>
    </button>

    <!-- Content Panel -->
    <div
        x-show="transaction{{$payment->id}}show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        x-init="
            $watch('transaction{{$payment->id}}show', value => {
                if (value && typeof VenoBox !== 'undefined') {
                    setTimeout(() => {
                        const selector = '.ad-image-gallery-{{$payment->id}}';
                        const images = document.querySelectorAll(selector);
                        if (images.length > 0 && !images[0].hasAttribute('data-venobox-initialized')) {
                            images.forEach(img => img.setAttribute('data-venobox-initialized', 'true'));
                            new VenoBox({
                                selector: selector,
                                numeration: true,
                                infinigall: true,
                                fitView: true,
                                navTouch: true,
                                maxWidth: '600px',
                                share: true,
                                spinner: 'swing',
                                shareStyle: 'transparent',
                            });
                        }
                    }, 300);
                }
            });
        "
        class="mt-4 pb-2"
        style="display: none"
    >
        <div class="space-y-4">
            <!-- Minimal Warning -->
            <div
                class="flex items-start gap-2.5 px-3 py-2.5 rounded-lg bg-amber-50/50 dark:bg-amber-900/10 border-l-4 border-amber-400 dark:border-amber-500">
                <svg class="size-4 text-amber-600 dark:text-amber-400 flex-shrink-0 mt-0.5" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <div class="flex-1 text-xs leading-relaxed text-amber-800 dark:text-amber-300">
                    <span class="font-semibold">@lang('settings.transaction_info_warning')</span>
                    <span class="font-medium">@lang('settings.transaction_basis_note')</span>
                </div>
            </div>

            <!-- Minimal Data Table -->
            <div class="space-y-1">
                <!-- Title -->
                <div
                    class="flex items-start gap-4 py-2.5 px-3 rounded-lg bg-white dark:bg-slate-900 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                    <span
                        class="text-xs font-semibold text-slate-500 dark:text-slate-400 min-w-[80px]">@lang('ads.ad_title')</span>
                    <span class="text-xs text-slate-700 dark:text-slate-300 flex-1">{{ $AdInfo->ad_title }}</span>
                </div>

                <!-- Description -->
                <div
                    class="flex items-start gap-4 py-2.5 px-3 rounded-lg bg-white dark:bg-slate-900 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                    <span
                        class="text-xs font-semibold text-slate-500 dark:text-slate-400 min-w-[80px]">@lang('ui.description')</span>
                    <div
                        class="text-xs text-slate-700 dark:text-slate-300 flex-1 leading-relaxed">{!! nl2br($AdInfo->ad_description) !!}</div>
                </div>

                @if(auth()->user()->is_admin())
                    <!-- Seller -->
                    <div
                        class="flex items-start gap-4 py-2.5 px-3 rounded-lg bg-white dark:bg-slate-900 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                        <span
                            class="text-xs font-semibold text-slate-500 dark:text-slate-400 min-w-[80px]">@lang('settings.seller')</span>
                        <span
                            class="text-xs text-slate-700 dark:text-slate-300 flex-1">{{ $AdInfo->seller_name . ' ' . $AdInfo->seller_phone ?? null . ' ' . $AdInfo->seller_national_id }}</span>
                    </div>

                    <!-- Buyer -->
                    <div
                        class="flex items-start gap-4 py-2.5 px-3 rounded-lg bg-white dark:bg-slate-900 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                        <span
                            class="text-xs font-semibold text-slate-500 dark:text-slate-400 min-w-[80px]">@lang('settings.buyer')</span>
                        <span
                            class="text-xs text-slate-700 dark:text-slate-300 flex-1">{{ $AdInfo->buyer_name . ' ' . $AdInfo->buyer_phone ?? null . ' ' . $AdInfo->buyer_national_id }}</span>
                    </div>
                @endif

                @foreach($AdInfo->ad_fields as $field)
                    <div
                        class="flex items-start gap-4 py-2.5 px-3 rounded-lg bg-white dark:bg-slate-900 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                        <span
                            class="text-xs font-semibold text-slate-500 dark:text-slate-400 min-w-[80px]">{{ $field[0] }}</span>
                        <span class="text-xs text-slate-700 dark:text-slate-300 flex-1">{{ $field[1] }}</span>
                    </div>
                @endforeach
            </div>

            <!-- Gallery -->
            @php
                $images = \Modules\Listing\App\Models\Image::withTrashed()->whereIn('id', $AdInfo->ad_images)->get();
            @endphp

            @if(count($images))
                <div style="direction: ltr"
                     class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 lg:grid-cols-6 gap-2.5 p-2">
                    @foreach($images as $image)
                        <a target="_blank"
                           class="ad-image ad-image-gallery-{{$payment->id}} group relative overflow-hidden rounded-lg border border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600 transition-all duration-200 hover:scale-[1.02] p-1.5"
                           data-gall="gallery{{$payment->id}}"
                           href="{{ '/storage/' . $image->path }}">
                            <img
                                class="w-full h-28 sm:h-32 md:h-36 object-cover rounded transition-transform duration-300 group-hover:scale-105"
                                src="{{ '/storage/' . $image->path }}"
                                alt=""
                                wire:ignore>
                            <div
                                class="absolute inset-0 bg-black/0 group-hover:bg-black/5 transition-colors pointer-events-none"></div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
