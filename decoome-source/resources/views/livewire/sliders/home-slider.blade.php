<div>
    @if(count($slides ?? []))
        <div
            dir="rtl"
            x-data="{
                active: 0,
                total: {{ count($slides) }},
                timer: null,
                init() { this.resume(); },
                goTo(index) { this.active = index; this.resume(); },
                next() { this.goTo((this.active + 1) % this.total); },
                previous() { this.goTo((this.active - 1 + this.total) % this.total); },
                pause() { clearInterval(this.timer); this.timer = null; },
                resume() {
                    this.pause();
                    if (this.total > 1) this.timer = setInterval(() => this.next(), 5000);
                }
            }"
            x-init="init()"
            @mouseenter="pause()"
            @mouseleave="resume()"
            @focusin="pause()"
            @focusout="resume()"
            class="home-slider container mx-auto"
        >
            <div class="home-slider-frame relative isolate overflow-hidden rounded-2xl bg-slate-100 shadow-sm dark:bg-slate-800" style="aspect-ratio: 24 / 5;">
                @foreach(($slides ?? []) as $index => $slide)
                    <div
                        x-show="active === {{ $index }}"
                        x-transition:enter="transition-opacity duration-500 ease-out"
                        x-transition:enter-start="opacity-0"
                        x-transition:enter-end="opacity-100"
                        x-transition:leave="absolute inset-0 transition-opacity duration-300 ease-in"
                        x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0"
                        style="{{ $index === 0 ? '' : 'display: none;' }}"
                        class="absolute inset-0 flex items-center justify-center"
                    >
                        @if($slide->url)
                            <a href="{{ $slide->url }}" target="_blank" rel="noopener noreferrer" class="block h-full w-full focus:outline-none focus-visible:ring-4 focus-visible:ring-indigo-500/40" tabindex="-1" :tabindex="active === {{ $index }} ? 0 : -1">
                                <img src="/storage/{{ $slide->src }}" alt="{{ $slide->title }}" @if($index === 0) loading="eager" @else loading="lazy" @endif class="h-full w-full object-cover" style="width: 100%; height: 100%; object-fit: cover;" />
                            </a>
                        @else
                            <img src="/storage/{{ $slide->src }}" alt="{{ $slide->title }}" @if($index === 0) loading="eager" @else loading="lazy" @endif class="h-full w-full object-cover" style="width: 100%; height: 100%; object-fit: cover;" />
                        @endif
                    </div>
                @endforeach

                <div class="absolute inset-x-0 bottom-4 z-10 flex items-center justify-center px-4">
                    <div class="pointer-events-auto flex items-center gap-1.5 rounded-full border border-white/20 bg-slate-950/70 px-3 py-2 shadow-lg" role="tablist" aria-label="انتخاب اسلاید">
                        @foreach(($slides ?? []) as $index => $slide)
                            <button type="button" role="tab" aria-label="نمایش اسلاید {{ $index + 1 }}" :aria-selected="active === {{ $index }}" @click="goTo({{ $index }})" class="home-slider-dot h-2 rounded-full bg-white/55 transition-all duration-300 ease-out hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-slate-900" :class="active === {{ $index }} ? 'is-active w-8 bg-white' : 'w-2'"></button>
                        @endforeach
                    </div>
                </div>

                @if(count($slides) > 1)
                    <button type="button" @click="previous()" aria-label="اسلاید قبلی" class="absolute right-3 top-1/2 z-10 -translate-y-1/2 rounded-full border border-white/25 bg-slate-950/70 p-2 text-white shadow-lg transition-colors duration-300 hover:bg-slate-950/90 focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m9 18 6-6-6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                    <button type="button" @click="next()" aria-label="اسلاید بعدی" class="absolute left-3 top-1/2 z-10 -translate-y-1/2 rounded-full border border-white/25 bg-slate-950/70 p-2 text-white shadow-lg transition-colors duration-300 hover:bg-slate-950/90 focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m15 18-6-6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                @endif
            </div>
        </div>

        <style>
            [x-cloak] { display: none !important; }
            .home-slider {
                animation: home-slider-fade-in 480ms cubic-bezier(.22, 1, .36, 1) both;
            }
            @keyframes home-slider-fade-in {
                from {
                    opacity: 0;
                    transform: translate3d(0, 14px, 0);
                }
                to {
                    opacity: 1;
                    transform: translate3d(0, 0, 0);
                }
            }
            .home-slider-dot.is-active { box-shadow: 0 0 0 3px rgba(255,255,255,.18); }
            @media (max-width: 640px) {
                .home-slider [role="tablist"] { display: none; }
            }
            @media (prefers-reduced-motion: reduce) {
                .home-slider { animation: none; }
                .home-slider *, .home-slider *::before, .home-slider *::after { transition-duration: .01ms !important; animation-duration: .01ms !important; }
            }
        </style>

    @endif
</div>
