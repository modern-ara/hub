@php
    $base_url = \App\Helpers\Configs::get('use_ftp', 0)
        ? rtrim((string) \App\Helpers\Configs::get('FTP_BASE_URL', ''), '/')
        : null;
@endphp

@if(file_exists(base_path('resources/views/custom/AdImages.blade.php')))
    @include('custom.AdImages')
@elseif(\App\Helpers\Configs::get('AD_Gallery_type' , 'slide') == 'slide')
    <style>
        .ad-main-image-frame {
            width: min(100%, 400px);
            aspect-ratio: 1 / 1;
            max-height: 100%;
        }
    </style>

    @if($init && ($ad->thumb || $video))
        @if($ad->badges && in_array('fakeImages' , json_decode($ad->badges, true)))
            <div class="p-1 my-2 text-sm text-center rounded-lg bg-slate-500/5 text-slate-500">
                @lang('ads.decorative_images_note')
            </div>
        @endif

        @if($ad->images->count() == 1 && !$video)
            @php
                $image = $ad->images->first();
            @endphp

            <a href="{{ $base_url . '/storage/' . $image->path }}"
               target="_blank"
               data-gall="gallery01"
               x-data="{ imageVisible: false }"
               x-init="$nextTick(() => imageVisible = true)"
               :class="imageVisible ? 'opacity-100' : 'opacity-0'"
               class="relative mx-auto flex items-center justify-center overflow-hidden rounded-2xl bg-slate-100 transition-opacity duration-150 dark:bg-slate-800 ad-image ad-main-image-frame">
                <img src="{{ $base_url . '/storage/' . $image->path }}"
                     class="max-h-full max-w-full cursor-zoom-in rounded-2xl object-contain"
                     alt="{{ $ad->title }}">
            </a>

        @else
            @php
                $firstImage = $images->first();
            @endphp

            <div x-data="{
            currentSlide: 0,
            totalSlides: {{ ($video ? 1 : 0) + $images->count() }},
            isRTL: false,
            slides: [
                @if($video)
                {
                    type: 'video',
                    src: '{{ $base_url . $video }}',
                    thumbnail: '{{ $firstImage ? $base_url . '/storage/' . $firstImage->path : $video }}',
                    poster: '{{ $firstImage ? $base_url . '/storage/' . $firstImage->path : '' }}',
                    title: '{{ $ad->title }}'
                },
                @endif
                @foreach($images as $image)
                {
                    type: 'image',
                    src: '{{ $base_url . '/storage/' . $image->path }}',
                    thumbnail: '{{ $base_url . '/storage/' . $image->path }}',
                    title: '{{ $ad->title }}'
                }{{ !$loop->last ? ',' : '' }}
                @endforeach
            ],
            init() {
                this.isRTL = document.documentElement.dir === 'rtl' || document.body.dir === 'rtl' || getComputedStyle(document.documentElement).direction === 'rtl';
                console.log('Gallery initialized with ' + this.totalSlides + ' slides, RTL: ' + this.isRTL);
            },
            next() {
                this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
                this.scrollToThumbnail();
            },
            prev() {
                this.currentSlide = (this.currentSlide - 1 + this.totalSlides) % this.totalSlides;
                this.scrollToThumbnail();
            },
            rightButton() {
                if (this.isRTL) {
                    this.prev();
                } else {
                    this.next();
                }
            },
            leftButton() {
                if (this.isRTL) {
                    this.next();
                } else {
                    this.prev();
                }
            },
            goTo(index) {
                this.currentSlide = index;
                this.scrollToThumbnail();
            },
            scrollToThumbnail() {
                this.$nextTick(() => {
                    const container = this.$refs.thumbnailContainer;
                    const activeThumb = this.$refs['thumb_' + this.currentSlide];
                    if (container && activeThumb) {
                        activeThumb.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
                    }
                });
            }
        }"
                 class="pt-4 overflow-hidden rounded-2xl dark:border-slate-700"
                 wire:transition
                 style="transition: 1s"
                 @keydown.arrow-left.window="leftButton()"
                 @keydown.arrow-right.window="rightButton()">


                <div class="relative w-full overflow-hidden ad-main-stage"
                     style="height: 400px; max-height: 60vh;">
                    <div class="flex items-center justify-center w-full h-full p-2">
                        <template x-for="(slide, index) in slides" :key="index">
                            <div x-show="currentSlide === index"
                                 class="absolute inset-0 flex items-center justify-center p-2"
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0"
                                 x-transition:enter-end="opacity-100"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100"
                                 x-transition:leave-end="opacity-0">

                                <template x-if="slide.type === 'video'">
                                    <div class="relative flex items-center justify-center overflow-hidden rounded-2xl bg-slate-100 dark:bg-slate-800 ad-main-image-frame">
                                        <img :src="slide.thumbnail"
                                             class="max-h-full max-w-full rounded-2xl object-contain"
                                             :alt="slide.title">
                                        <div class="absolute inset-0 flex items-center justify-center">
                                            <a :href="slide.src"
                                               target="_blank"
                                               data-autoplay="true"
                                               data-vbtype="video"
                                               data-gall="gallery01"
                                               class="flex items-center justify-center p-4 transition-all duration-200 rounded-full ad-image size-16 bg-white/80 hover:bg-white text-neutral-500 hover:scale-110">
                                                <svg class="size-full" viewBox="0 0 24 24" fill="none"
                                                     xmlns="http://www.w3.org/2000/svg">
                                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                       stroke-linejoin="round"></g>
                                                    <g id="SVGRepo_iconCarrier">
                                                        <path opacity="0.4"
                                                              d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"
                                                              fill="CurrentColor"></path>
                                                        <path
                                                            d="M9.09961 12V10.52C9.09961 8.60999 10.4496 7.83999 12.0996 8.78999L13.3796 9.52999L14.6596 10.27C16.3096 11.22 16.3096 12.78 14.6596 13.73L13.3796 14.47L12.0996 15.21C10.4496 16.16 9.09961 15.38 9.09961 13.48V12Z"
                                                            fill="CurrentColor"></path>
                                                    </g>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </template>

                                <template x-if="slide.type === 'image'">
                                    <a :href="slide.src"
                                       target="_blank"
                                       data-gall="gallery01"
                                       class="flex items-center justify-center rounded-2xl bg-slate-100 dark:bg-slate-800 ad-image ad-main-image-frame">
                                        <img :src="slide.src"
                                             class="max-h-full max-w-full cursor-zoom-in rounded-2xl object-contain" :alt="slide.title">
                                    </a>
                                </template>
                            </div>
                        </template>
                    </div>

                    <template x-if="totalSlides > 1">
                        <div>
                            <button @click="leftButton()"
                                    aria-label="قبلی"
                                    class="absolute z-10 p-2 transition-all duration-200 -translate-y-1/2 rounded-full shadow-lg left-2 top-1/2 bg-white/50 hover:bg-white dark:bg-gray-800/80 dark:hover:bg-gray-800 hover:scale-110">
                                <svg class="text-gray-800 size-6 dark:text-white" viewBox="0 0 24 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2"
                                          stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                </svg>
                            </button>
                            <button @click="rightButton()"
                                    aria-label="بعدی"
                                    class="absolute z-10 p-2 transition-all duration-200 -translate-y-1/2 rounded-full shadow-lg right-2 top-1/2 bg-white/50 hover:bg-white dark:bg-gray-800/80 dark:hover:bg-gray-800 hover:scale-110">
                                <svg class="text-gray-800 size-6 dark:text-white" viewBox="0 0 24 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 18L15 12L9 6" stroke="currentColor" stroke-width="2"
                                          stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </div>
                    </template>

                    <div
                        class="absolute z-10 px-3 py-1 text-sm text-white -translate-x-1/2 rounded-full bottom-3 left-1/2 bg-black/60">
                        <span x-text="currentSlide + 1"></span> / <span x-text="totalSlides"></span>
                    </div>
                </div>

                <template x-if="totalSlides > 1">
                    <div class="p-3">
                        <div x-ref="thumbnailContainer" class="flex gap-2 pb-2 overflow-x-auto"
                             style="scroll-behavior: smooth;">
                            <template x-for="(slide, index) in slides" :key="index">
                                <div @click="goTo(index)"
                                     :x-ref="'thumb_' + index"
                                     x-data="{ imageVisible: false }"
                                     x-init="$nextTick(() => setTimeout(() => imageVisible = true, Math.min(index, 11) * 35))"
                                     :class="[currentSlide === index ? 'border-blue-500 ring-2 ring-blue-300' : 'border-transparent hover:border-gray-300', imageVisible ? 'opacity-100' : 'opacity-0']"
                                     class="relative flex-shrink-0 overflow-hidden transition-[opacity,border-color,box-shadow] duration-150 border-2 rounded-lg cursor-pointer"
                                     >
                                    <template x-if="slide.type === 'video'">
                                        <img :src="slide.thumbnail" class="object-cover size-20 md:size-24"
                                             :alt="slide.title">
                                    </template>
                                    <template x-if="slide.type === 'image'">
                                        <img :src="slide.thumbnail" class="object-cover size-20 md:size-24"
                                             :alt="slide.title">
                                    </template>
                                    <template x-if="slide.type === 'video'">
                                        <div
                                            class="absolute inset-0 flex items-center justify-center pointer-events-none bg-black/20">
                                            <svg class="text-white size-8" viewBox="0 0 24 24" fill="none"
                                                 xmlns="http://www.w3.org/2000/svg">
                                                <path opacity="0.4"
                                                      d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"
                                                      fill="CurrentColor"></path>
                                                <path
                                                    d="M9.09961 12V10.52C9.09961 8.60999 10.4496 7.83999 12.0996 8.78999L13.3796 9.52999L14.6596 10.27C16.3096 11.22 16.3096 12.78 14.6596 13.73L13.3796 14.47L12.0996 15.21C10.4496 16.16 9.09961 15.38 9.09961 13.48V12Z"
                                                    fill="CurrentColor"></path>
                                            </svg>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>
            </div>

            <style>
                #ad_slider_box [x-ref="thumbnailContainer"]::-webkit-scrollbar,
                [x-ref="thumbnailContainer"]::-webkit-scrollbar {
                    height: 6px;
                }

                #ad_slider_box [x-ref="thumbnailContainer"]::-webkit-scrollbar-track,
                [x-ref="thumbnailContainer"]::-webkit-scrollbar-track {
                    background: transparent;
                }

                #ad_slider_box [x-ref="thumbnailContainer"]::-webkit-scrollbar-thumb,
                [x-ref="thumbnailContainer"]::-webkit-scrollbar-thumb {
                    background: #cbd5e1;
                    border-radius: 3px;
                }

                #ad_slider_box [x-ref="thumbnailContainer"]::-webkit-scrollbar-thumb:hover,
                [x-ref="thumbnailContainer"]::-webkit-scrollbar-thumb:hover {
                    background: #94a3b8;
                }

                .dark #ad_slider_box [x-ref="thumbnailContainer"]::-webkit-scrollbar-thumb,
                .dark [x-ref="thumbnailContainer"]::-webkit-scrollbar-thumb {
                    background: #475569;
                }

                .dark #ad_slider_box [x-ref="thumbnailContainer"]::-webkit-scrollbar-thumb:hover,
                .dark [x-ref="thumbnailContainer"]::-webkit-scrollbar-thumb:hover {
                    background: #64748b;
                }

                @media (max-width: 767px) {
                    .ad-main-stage {
                        height: auto !important;
                        max-height: none !important;
                        aspect-ratio: 16 / 9;
                    }
                }
            </style>
        @endif

    @endif

@else
    @if($init && $ad->thumb)
        @if($ad->badges && in_array('fakeImages' , json_decode($ad->badges, true)))
            <div
                class="p-1 my-2 text-sm text-center rounded-lg bg-slate-500/5 text-slate-500">
                @lang('ads.decorative_images_note')
            </div>
        @endif
        <div id="ad_images_box" wire:transition
             class="p-2 rounded-2xl bg-slate-500/15 dark:border-slate-700"
             onload="" style="transition: 1s">
            <div style="direction: ltr"
                 class="grid grid-flow-row grid-cols-3 gap-4 mx-auto md:grid-cols-4 lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-7 lg:gap-4">
                @if($video)
                    <a class="relative shadow-lg transition-opacity duration-150 ad-image"
                       x-data="{ imageVisible: false }"
                       x-init="$nextTick(() => imageVisible = true)"
                       :class="imageVisible ? 'opacity-100' : 'opacity-0'"
                       data-autoplay="true"
                       data-vbtype="video"
                       data-gall="gallery01"
                       href="{{ $video }}">
                        <video src="{{ $video }}"
                               class="object-cover object-center rounded-2xl cursor-zoom-in size-32 md:size-40"
                               style="max-height: 9rem !important;"
                               muted
                               loop
                               preload="metadata"
                               wire:ignore>
                        </video>
                        <svg
                            class="absolute mx-auto rounded-full size-6 top-2 left-2 bg-white/80 text-neutral-500"
                            viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                               stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <path opacity="0.4"
                                      d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"
                                      fill="CurrentColor"></path>
                                <path
                                    d="M9.09961 12V10.52C9.09961 8.60999 10.4496 7.83999 12.0996 8.78999L13.3796 9.52999L14.6596 10.27C16.3096 11.22 16.3096 12.78 14.6596 13.73L13.3796 14.47L12.0996 15.21C10.4496 16.16 9.09961 15.38 9.09961 13.48V12Z"
                                    fill="CurrentColor"></path>
                            </g>
                        </svg>
                    </a>
                @endif
                @foreach($images as $image)
                    <a target="_blank"
                       x-data="{ imageVisible: false }"
                       x-init="$nextTick(() => setTimeout(() => imageVisible = true, {{ min($loop->index + ($video ? 1 : 0), 11) * 35 }}))"
                       :class="imageVisible ? 'opacity-100' : 'opacity-0'"
                       class="inline-block mx-auto transition-[opacity,transform,filter] duration-150 ad-image turbo hover:contrast-125 hover:scale-105"
                       data-gall="gallery01"
                       href="{{ $base_url . '/storage/' . $image->path }}"><img alt="{{ $ad->title }}"
                                                                                class="object-cover object-center rounded-lg cursor-zoom-in size-32 md:size-40"
                                                                                style="max-height: 9rem !important;"
                                                                                src="{{ $base_url . '/storage/' . $image->path }}"
                                                                                wire:ignore></a>
                @endforeach
            </div>
        </div>
    @endif
@endif
