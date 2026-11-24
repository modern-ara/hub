<style>
    /* موبایل: کمی بیشتر از سه کارت برای نمایش آگهی‌های بیشتر */
    .category-slider-card {
        box-sizing: border-box;
        flex: 0 0 calc((100% - 2rem) / 3.35);
        width: calc((100% - 2rem) / 3.35);
    }

    /* تبلت: 4 کارت */
    @media (min-width: 768px) and (max-width: 1023.98px) {
        .category-slider-card {
            flex-basis: calc((100% - 3rem) / 4);
            width: calc((100% - 3rem) / 4);
        }
    }

    /* دسکتاپ: کارت‌ها در گرید قرار می‌گیرند و به خط بعد می‌روند. */
    @media (min-width: 1024px) {
        .category-slider-card {
            flex-basis: auto;
            width: auto;
        }
    }
</style>

<div class="container mx-auto space-y-3 md:space-y-5">


    @php
        $base_url = \App\Helpers\Configs::get('use_ftp', 0)
            ? rtrim((string) \App\Helpers\Configs::get('FTP_BASE_URL', ''), '/')
            : null;
    @endphp

    <nav aria-label="دسته‌بندی‌های آگهی"
         class="mb-4 rounded-2xl border border-slate-200/80 bg-white p-3 shadow-sm dark:border-slate-700/80 dark:bg-slate-900 md:mb-5 md:rounded-3xl md:p-4">
        <div
            class="flex gap-3 overflow-x-auto pb-1 scrollbar-hide lg:flex-wrap lg:justify-center lg:overflow-visible lg:pb-0">
            @foreach($main_cats as $category)
                <a href="{{ route('showMainCategoryCountry', ['MainCategory' => $category]) }}"
                   wire:navigate
                   aria-label="مشاهده آگهی‌های دسته {{ $category->name }}"
                   class="group flex min-w-[84px] shrink-0 flex-col items-center justify-center rounded-2xl px-2 py-2 text-center transition hover:bg-slate-50 dark:hover:bg-slate-800/70 md:min-w-[96px] lg:w-28 lg:min-w-28">
                    <span
                        class="mb-2 flex size-14 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 dark:bg-blue-950/40 dark:text-blue-300">
                        @if($category->svg)
                            {!! str_replace(['size-8', 'my-2', 'opacity-50'], ['size-7', '', ''], $category->svg) !!}
                        @else
                            <svg class="size-7" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path
                                    d="M4 5.5A1.5 1.5 0 0 1 5.5 4h5A1.5 1.5 0 0 1 12 5.5v5a1.5 1.5 0 0 1-1.5 1.5h-5A1.5 1.5 0 0 1 4 10.5v-5ZM12 13.5a1.5 1.5 0 0 1 1.5-1.5h5a1.5 1.5 0 0 1 1.5 1.5v5a1.5 1.5 0 0 1-1.5 1.5h-5a1.5 1.5 0 0 1-1.5-1.5v-5Z"
                                    stroke="currentColor" stroke-width="1.5"/>
                                <path d="M4 16h6m-3-3v6M14 7h6m-3-3v6"
                                      stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                        @endif
                    </span>
                    <span class="line-clamp-1 text-sm font-medium text-slate-700 dark:text-slate-200">
                        {{ $category->name }}
                    </span>
                </a>
            @endforeach
        </div>
    </nav>

    @foreach($main_cats as $category)
        @php
            $ads = $category->ads()
                ->where('status', 'published')
                ->latest('published_at')
                ->limit(10)
                ->get();

            $categorySliderId = 'category-slider-' . $category->id;
        @endphp

        @if($ads->isNotEmpty())
            <section
                x-data="{
                    slider: null,
                    autoplay: null,

                    step() {
                        if (!this.slider) return;

                        const direction =
                            document.documentElement.dir === 'rtl' ? -1 : 1;

                        this.slider.scrollBy({
                            left: direction * (this.slider.clientWidth * 0.82),
                            behavior: 'smooth'
                        });
                    },

                    start() {
                        if (window.innerWidth >= 1024) return;

                        if (
                            this.autoplay ||
                            window.matchMedia('(prefers-reduced-motion: reduce)').matches
                        ) return;

                        this.autoplay = setInterval(() => this.step(), 5500);
                    },

                    stop() {
                        clearInterval(this.autoplay);
                        this.autoplay = null;
                    }
                }"

                x-init="
                    slider = $refs.slider;
                    start();
                "

                @mouseenter="stop()"
                @mouseleave="start()"
                @focusin="stop()"
                @focusout="start()"

                aria-labelledby="{{ $categorySliderId }}-title"

                id="category-section-{{ $category->id }}"
                class="
                    overflow-hidden
                    rounded-2xl
                    border
                    border-slate-200/80
                    bg-white
                    p-2
                    shadow-sm
                    dark:border-slate-700/80
                    dark:bg-slate-900
                    md:rounded-3xl
                    md:p-5
                "
            >

                <!-- Header -->
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">

                    <div class="flex min-w-0 items-center gap-3">

                        <span
                            class="
                                flex
                                size-11
                                shrink-0
                                items-center
                                justify-center
                                rounded-2xl
                                bg-blue-50
                                p-2
                                text-blue-600
                                dark:bg-blue-950/60
                                dark:text-blue-300
                            "
                        >
                            @if($category->svg)

                                {!! str_replace(
                                    ['size-8', 'my-2', 'opacity-50'],
                                    '',
                                    $category->svg
                                ) !!}

                            @else

                                <svg
                                    class="size-6"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    aria-hidden="true"
                                >
                                    <path
                                        d="M4 5.5A1.5 1.5 0 0 1 5.5 4h5A1.5 1.5 0 0 1 12 5.5v5a1.5 1.5 0 0 1-1.5 1.5h-5A1.5 1.5 0 0 1 4 10.5v-5ZM12 13.5a1.5 1.5 0 0 1 1.5-1.5h5a1.5 1.5 0 0 1 1.5 1.5v5a1.5 1.5 0 0 1-1.5 1.5h-5a1.5 1.5 0 0 1-1.5-1.5v-5Z"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                    />

                                    <path
                                        d="M4 16h6m-3-3v6M14 7h6m-3-3v6"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                        stroke-linecap="round"
                                    />
                                </svg>

                            @endif
                        </span>

                        <div class="min-w-0">

                            <h2
                                id="{{ $categorySliderId }}-title"
                                class="
                                    truncate
                                    text-lg
                                    font-semibold
                                    text-slate-900
                                    dark:text-white
                                    md:text-xl
                                "
                            >
                                {{ $category->name }}
                            </h2>

                            <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                                {{ $ads->count() }} آگهی تازه
                            </p>

                        </div>

                    </div>


                    <!-- Buttons -->
                    <div class="flex items-center gap-2">

                        <button
                            type="button"
                            @click="step()"
                            aria-label="رفتن به آگهی‌های بعدی {{ $category->name }}"
                            class="
                                hidden
                                size-10
                                items-center
                                justify-center
                                rounded-xl
                                border
                                border-slate-200
                                text-slate-600
                                transition
                                hover:border-blue-300
                                hover:bg-blue-50
                                hover:text-blue-600
                                focus:outline-none
                                focus:ring-2
                                focus:ring-blue-500/40
                                dark:border-slate-700
                                dark:text-slate-300
                                dark:hover:border-blue-700
                                dark:hover:bg-blue-950/50
                                md:flex
                                lg:hidden
                            "
                        >

                            <svg
                                class="size-5 rtl:rotate-180"
                                viewBox="0 0 24 24"
                                fill="none"
                                aria-hidden="true"
                            >
                                <path
                                    d="m9 5 7 7-7 7"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>

                        </button>


                        <a
                            href="{{ route('showMainCategoryCountry', ['MainCategory' => $category]) }}"
                            wire:navigate

                            aria-label="مشاهده همه آگهی‌های {{ $category->name }}"

                            class="
                                inline-flex
                                items-center
                                gap-1
                                rounded-xl
                                bg-blue-50
                                px-3
                                py-2
                                text-sm
                                font-medium
                                text-blue-700
                                transition
                                hover:bg-blue-100
                                focus:outline-none
                                focus:ring-2
                                focus:ring-blue-500/40
                                dark:bg-blue-950/50
                                dark:text-blue-300
                                dark:hover:bg-blue-900/60
                            "
                        >

                            <span>
                                @lang('forms.view_all')
                            </span>

                            <svg
                                class="size-4 rtl:rotate-180"
                                viewBox="0 0 24 24"
                                fill="none"
                                aria-hidden="true"
                            >
                                <path
                                    d="m9 5 7 7-7 7"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>

                        </a>

                    </div>
                </div>


                <!-- Slider -->
                <div class="relative">

                    <div
                        x-ref="slider"
                        role="region"
                        aria-label="آگهی‌های {{ $category->name }}"

                        class="
                            flex
                            snap-x
                            snap-mandatory
                            gap-3
                            overflow-x-auto
                            scroll-smooth
                            pb-2
                            scrollbar-hide
                            md:gap-4
                            lg:grid
                            lg:grid-cols-5
                            lg:overflow-visible
                        "
                    >

                        @foreach($ads as $ad)

                            @php
                                $adBadges = json_decode($ad->badges, true) ?: [];
                            @endphp


                            <a
                                href="{{ route('ad.view', ['ad' => $ad]) }}"
                                wire:navigate
                                onclick="saveScrollPosition()"

                                class="
                                    category-slider-card
                                    group
                                    flex
                                    min-w-0
                                    shrink-0
                                    snap-start
                                    flex-col
                                    overflow-hidden
                                    rounded-xl
                                    border
                                    border-slate-200/90
                                    bg-white
                                    shadow-md
                                    transition
                                    duration-200
                                    hover:-translate-y-0.5
                                    hover:border-blue-300
                                    hover:shadow-lg
                                    focus:outline-none
                                    focus:ring-2
                                    focus:ring-blue-500/50
                                    focus:ring-offset-2
                                    dark:focus:ring-offset-slate-900
                                    dark:border-slate-700/80
                                    dark:bg-slate-900
                                    dark:hover:border-blue-700
                                "
                            >

                                <!-- Image -->
                                <div
                                    class="
                                        relative
                                        aspect-[16/9]
                                        overflow-hidden
                                        bg-slate-200
                                        dark:bg-slate-700
                                    "
                                >

                                    <img
                                        src="{{ $ad->thumb
                                            ? $base_url . '/storage/uploads/' . $ad->slug . '/thumb.webp?v=' . $ad->thumb
                                            : '/storage/photos/default_image.png'
                                        }}"

                                        alt="{{ $ad->title }}"

                                        loading="lazy"

                                        class="
                                            size-full
                                            object-cover
                                            transition
                                            duration-300
                                            group-hover:scale-[1.03]
                                        "
                                    >


                                    @if(in_array('special', $adBadges))

                                        <span
                                            class="
                                                absolute
                                                right-2
                                                top-2
                                                rounded-lg
                                                bg-rose-600
                                                px-2
                                                py-1
                                                text-[11px]
                                                font-medium
                                                text-white
                                            "
                                        >
                                            ویژه
                                        </span>

                                    @elseif(in_array('pinned', $adBadges))

                                        <span
                                            class="
                                                absolute
                                                right-2
                                                top-2
                                                rounded-lg
                                                bg-slate-900/75
                                                px-2
                                                py-1
                                                text-[11px]
                                                font-medium
                                                text-white
                                            "
                                        >
                                            سنجاق‌شده
                                        </span>

                                    @endif

                                </div>


                                <!-- Content -->
                                <div
                                    class="
                                        flex
                                        min-h-[5.5rem]
                                        flex-1
                                        flex-col
                                        p-1.5
                                        md:min-h-[6.5rem]
                                        md:p-3
                                    "
                                >

                                    <h3
                                        class="
                                            line-clamp-2
                                            text-xs
                                            font-semibold
                                            leading-5
                                            text-slate-800
                                            dark:text-white
                                        "
                                    >
                                        {{ str($ad->title)->words(11) }}
                                    </h3>


                                    <div
                                        class="
                                            mt-auto
                                            flex
                                            items-end
                                            justify-between
                                            gap-2
                                            pt-2
                                            md:gap-2
                                            md:pt-3
                                        "
                                    >

                                        <span
                                            class="
                                                line-clamp-1
                                                text-xs
                                                text-slate-500
                                                dark:text-slate-400
                                            "
                                        >
                                            {{ $ad->published_at
                                                ? \Carbon\Carbon::parse($ad->published_at)->diffForHumans()
                                                : ''
                                            }}
                                        </span>


                                        @if(
                                            $ad->price !== null &&
                                            $ad->price !== '' &&
                                            $ad->price !== 'null'
                                        )

                                            <span
                                                class="
                                                    shrink-0
                                                    rounded-md
                                                    bg-slate-100
                                                    px-2
                                                    py-1
                                                    text-xs
                                                    font-semibold
                                                    text-slate-700
                                                    dark:bg-slate-700/80
                                                    dark:text-slate-100
                                                "
                                            >
                                                {{ $ad->numericPrice() }}
                                            </span>

                                        @endif

                                    </div>

                                </div>

                            </a>

                        @endforeach

                    </div>

                </div>

            </section>
        @endif
    @endforeach

</div>
