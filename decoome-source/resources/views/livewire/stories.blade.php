@php
    $isRtl = in_array(app()->getLocale(), ['fa', 'ar'], true);
    $baseUrl = \App\Helpers\Configs::get('use_ftp', 0) ? rtrim((string) \App\Helpers\Configs::get('FTP_BASE_URL', ''), '/') : null;
    $storiesData = $stories->map(function ($story) use ($baseUrl) {
        $mediaUrl = $story->media_path ? \Illuminate\Support\Facades\Storage::disk('public')->url($story->media_path) : null;
        if ($baseUrl && $mediaUrl && !str_starts_with($mediaUrl, $baseUrl . '/')) {
            $parsedUrl = parse_url($mediaUrl);
            $mediaUrl = $baseUrl . '/' . ltrim($parsedUrl['path'] ?? $mediaUrl, '/');
            if (isset($parsedUrl['query'])) $mediaUrl .= '?' . $parsedUrl['query'];
        }
        $normalizedPath = '/' . ltrim((string) $story->media_path, '/');
        $isAd = str_contains($normalizedPath, '/storage/uploads/') || str_starts_with($normalizedPath, '/uploads/');

        return ['id' => (string) $story->id, 'title' => (string) $story->title, 'media' => $mediaUrl, 'type' => $story->type === 'video' ? 'video' : 'image', 'link' => $story->link, 'isAd' => $isAd];
    })->filter(fn ($story) => filled($story['media']))->values()->all();
@endphp

<div class="container mx-auto" x-init="startCustomStories()" data-custom-stories>
    @if(empty($storiesData))
        <p class="rounded-2xl bg-white p-6 text-center text-sm text-slate-600 dark:bg-slate-900 dark:text-slate-300">@lang('ui.no_result')</p>
    @else
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
            @if(\App\Helpers\Configs::get('stories_title', null))
                <h2 class="mb-4 text-base font-bold text-slate-800 dark:text-slate-100">{{ \App\Helpers\Configs::get('stories_title', null) }}</h2>
            @endif
            <div class="custom-stories-strip" dir="{{ $isRtl ? 'rtl' : 'ltr' }}" aria-label="استوری‌ها">
                @foreach($storiesData as $index => $story)
                    <button type="button" class="custom-story-trigger text-slate-700 focus-visible:outline-2 focus-visible:outline-blue-600 dark:text-slate-200" data-story-trigger="{{ $index }}" data-story-id="{{ $story['id'] }}" aria-label="مشاهده استوری {{ $story['title'] }}">
                        <span class="custom-story-ring border-2 border-blue-600 bg-blue-50 outline-2 outline-blue-50 dark:bg-slate-800 dark:outline-blue-900/30">
                            @if($story['type'] === 'video')
                                <video src="{{ $story['media'] }}" muted playsinline preload="none" aria-label="{{ $story['title'] }}"></video>
                                <span class="custom-story-play" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.7v12.6c0 .8.9 1.3 1.6.8l9.1-6.3a1 1 0 0 0 0-1.6L9.6 4.9A1 1 0 0 0 8 5.7Z"/></svg></span>
                            @else
                                <img src="{{ $story['media'] }}" alt="{{ $story['title'] }}" loading="lazy">
                            @endif
                        </span>
                        <span class="custom-story-title">{{ $story['title'] }}</span>
                    </button>
                @endforeach
            </div>
        </section>

        <div class="custom-story-modal" dir="{{ $isRtl ? 'rtl' : 'ltr' }}" data-story-modal hidden aria-hidden="true">
            <div class="custom-story-backdrop" data-story-close></div>
            <section class="custom-story-viewer" role="dialog" aria-modal="true" aria-label="نمایش استوری" tabindex="-1">
                <div class="custom-story-progress" aria-hidden="true"><span data-story-progress></span></div>
                <header class="custom-story-header">
                    <p class="custom-story-viewer-title" data-story-title></p>
                    <button type="button" class="custom-story-close" data-story-close aria-label="بستن استوری"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button>
                </header>
                <div class="custom-story-media" data-story-media></div>
                <a class="custom-story-link bg-blue-600 hover:bg-blue-700" data-story-link hidden target="_blank" rel="noopener noreferrer">@lang('ui.view')</a>
                <button type="button" class="custom-story-nav custom-story-nav-prev" data-story-prev aria-label="استوری قبلی"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg></button>
                <button type="button" class="custom-story-nav custom-story-nav-next" data-story-next aria-label="استوری بعدی"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></button>
            </section>
        </div>
    @endif

    <style>
        .custom-stories-strip{display:flex;gap:14px;overflow-x:auto;overscroll-behavior-inline:contain;padding:3px;scrollbar-width:none;scroll-snap-type:inline proximity}.custom-stories-strip::-webkit-scrollbar{display:none}.custom-story-trigger{width:76px;flex:0 0 76px;scroll-snap-align:start;text-align:center}.custom-story-ring{position:relative;display:grid;width:72px;height:72px;place-items:center;margin-inline:auto;overflow:hidden;outline-offset:2px;border-radius:999px;transition:transform 160ms ease-out}.custom-story-ring.custom-story-seen{border-color:#94a3b8!important;background:#f1f5f9;outline-color:#e2e8f0}.dark .custom-story-ring.custom-story-seen{border-color:#64748b!important;background:#1e293b;outline-color:#334155}.custom-story-trigger:hover .custom-story-ring{transform:translateY(-2px)}.custom-story-trigger:focus-visible{outline-offset:4px;border-radius:999px}.custom-story-ring img,.custom-story-ring video{width:100%;height:100%;object-fit:cover}.custom-story-play{position:absolute;display:grid;width:26px;height:26px;place-items:center;border-radius:999px;color:#fff;background:rgba(15,23,42,.7)}.custom-story-play svg{width:15px;height:15px;margin-inline-start:2px}.custom-story-title{display:-webkit-box;min-height:2.7em;margin-top:9px;overflow:hidden;color:inherit;font-size:11px;font-weight:600;line-height:1.35;-webkit-box-orient:vertical;-webkit-line-clamp:2}
        .custom-story-modal{position:fixed;z-index:100000;inset:0;display:grid;place-items:center;padding:16px;background:rgba(15,23,42,.72)}.custom-story-modal[hidden]{display:none}.custom-story-backdrop{position:absolute;inset:0}.custom-story-viewer{position:relative;display:flex;width:auto;height:min(88dvh,760px);max-width:calc(100vw - 32px);aspect-ratio:9/16;overflow:hidden;flex-direction:column;border-radius:22px;outline:none;background:#020617;box-shadow:0 24px 60px rgba(15,23,42,.35);touch-action:pan-y;will-change:transform,opacity}.custom-story-modal.is-opening .custom-story-viewer{animation:customStoryOpen 220ms cubic-bezier(.22,1,.36,1)}.custom-story-modal.is-closing .custom-story-viewer{animation:customStoryClose 160ms ease-in forwards}@keyframes customStoryOpen{from{opacity:0;transform:scale(.96)}to{opacity:1;transform:scale(1)}}@keyframes customStoryClose{to{opacity:0;transform:scale(.96)}}
        .custom-story-progress{position:absolute;z-index:3;top:max(8px,env(safe-area-inset-top));right:10px;left:10px;height:3px;overflow:hidden;border-radius:999px;background:rgba(255,255,255,.35)}.custom-story-progress span{display:block;width:100%;height:100%;transform:scaleX(0);transform-origin:right;background:#fff}[dir="ltr"] .custom-story-progress span{transform-origin:left}.custom-story-header{position:absolute;z-index:3;top:max(16px,env(safe-area-inset-top));right:14px;left:14px;display:flex;align-items:center;justify-content:space-between;gap:12px;color:#fff}.custom-story-viewer-title{overflow:hidden;margin:0;font-size:14px;font-weight:700;text-overflow:ellipsis;white-space:nowrap}.custom-story-close,.custom-story-nav{display:grid;place-items:center;border:0;border-radius:999px;color:#fff;background:rgba(15,23,42,.52)}.custom-story-close{width:40px;height:40px;flex:0 0 40px}.custom-story-close svg,.custom-story-nav svg{width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:2.2;stroke-linecap:round}.custom-story-media{display:grid;width:100%;height:100%;place-items:center;background:#020617}.custom-story-media img,.custom-story-media video{width:100%;height:100%;object-fit:contain}.custom-story-link{position:absolute;z-index:3;right:50%;bottom:calc(22px + env(safe-area-inset-bottom));transform:translateX(50%);border-radius:999px;padding:10px 18px;color:#fff;font-size:13px;font-weight:700;white-space:nowrap}.custom-story-nav{position:absolute;z-index:3;top:50%;width:42px;height:42px;transform:translateY(-50%)}.custom-story-nav-prev{inset-inline-start:14px}.custom-story-nav-next{inset-inline-end:14px}.custom-story-nav:disabled{visibility:hidden}[dir="rtl"] .custom-story-nav-prev svg,[dir="rtl"] .custom-story-nav-next svg{transform:scaleX(-1)}
        @media(max-width:768px){.custom-stories-strip{gap:12px}.custom-story-trigger{width:70px;flex-basis:70px}.custom-story-ring{width:66px;height:66px}.custom-story-modal{padding:0;background:#020617}.custom-story-viewer{width:100%;height:100dvh;max-width:none;border-radius:0;box-shadow:none}.custom-story-media img,.custom-story-media video{width:100%;height:auto;max-height:100%;object-fit:contain}.custom-story-nav{display:none}}@media(prefers-reduced-motion:reduce){.custom-story-ring,.custom-story-modal.is-opening .custom-story-viewer,.custom-story-modal.is-closing .custom-story-viewer{animation:none;transition:none}}
    </style>

    @once
        @push('onload_scripts')
            <script>
                (function(){
                    const stories=@json($storiesData),isRtl=@json($isRtl),photoDuration=5000,viewedStorageKey='asanyab:stories:viewed';
                    function initialize(root){if(!root||root.dataset.storiesReady||!stories.length)return;root.dataset.storiesReady='true';const modal=root.querySelector('[data-story-modal]'),viewer=root.querySelector('.custom-story-viewer'),mediaSlot=root.querySelector('[data-story-media]'),title=root.querySelector('[data-story-title]'),progress=root.querySelector('[data-story-progress]'),link=root.querySelector('[data-story-link]'),prev=root.querySelector('[data-story-prev]'),next=root.querySelector('[data-story-next]'),strip=root.querySelector('.custom-stories-strip');let activeIndex=0,activeMedia=null,progressFrame=null,photoTimer=null,startedAt=0,pointer=null,viewed=new Set();
                        try{const stored=JSON.parse(localStorage.getItem(viewedStorageKey)||'[]');if(Array.isArray(stored))viewed=new Set(stored.map(String))}catch(error){}
                        const syncTriggers=()=>{const triggers=[...root.querySelectorAll('[data-story-trigger]')],byId=new Map(triggers.map(trigger=>[String(trigger.dataset.storyId),trigger]));stories.forEach((story,index)=>{const trigger=byId.get(String(story.id));if(!trigger)return;trigger.dataset.storyTrigger=index;trigger.querySelector('.custom-story-ring')?.classList.toggle('custom-story-seen',viewed.has(String(story.id)));strip.appendChild(trigger)})};
                        const sortStories=()=>{stories.sort((a,b)=>Number(viewed.has(String(a.id)))-Number(viewed.has(String(b.id))));syncTriggers()};
                        const markViewed=story=>{viewed.add(String(story.id));try{localStorage.setItem(viewedStorageKey,JSON.stringify([...viewed]))}catch(error){}sortStories();activeIndex=stories.findIndex(item=>String(item.id)===String(story.id))};
                        sortStories();
                        const stopProgress=()=>{if(progressFrame)cancelAnimationFrame(progressFrame);if(photoTimer)clearTimeout(photoTimer);progressFrame=null;photoTimer=null};const setProgress=value=>{progress.style.transform=`scaleX(${Math.min(1,Math.max(0,value))})`};const showNext=()=>activeIndex<stories.length-1?render(activeIndex+1):close();const showPrevious=()=>activeIndex>0&&render(activeIndex-1);const startPhotoProgress=()=>{startedAt=performance.now();const tick=now=>{const elapsed=now-startedAt;setProgress(elapsed/photoDuration);if(elapsed<photoDuration)progressFrame=requestAnimationFrame(tick)};progressFrame=requestAnimationFrame(tick);photoTimer=setTimeout(showNext,photoDuration)};
                        const render=index=>{stopProgress();activeIndex=index;const story=stories[index];markViewed(story);title.textContent=story.title;link.hidden=!story.link;link.href=story.link||'#';mediaSlot.replaceChildren();setProgress(0);prev.disabled=activeIndex===0;next.disabled=activeIndex===stories.length-1;if(story.type==='video'){activeMedia=document.createElement('video');activeMedia.src=story.media;activeMedia.autoplay=true;activeMedia.muted=false;activeMedia.controls=false;activeMedia.playsInline=true;activeMedia.setAttribute('playsinline','');activeMedia.addEventListener('timeupdate',()=>{if(activeMedia.duration)setProgress(activeMedia.currentTime/activeMedia.duration)});activeMedia.addEventListener('ended',showNext)}else{activeMedia=new Image();activeMedia.src=story.media;activeMedia.alt=story.title;startPhotoProgress()}mediaSlot.appendChild(activeMedia);if(story.type==='video')activeMedia.play().catch(()=>{})};
                        const close=()=>{if(modal.hidden)return;stopProgress();if(activeMedia instanceof HTMLVideoElement)activeMedia.pause();modal.classList.remove('is-opening');modal.classList.add('is-closing');setTimeout(()=>{modal.hidden=true;modal.setAttribute('aria-hidden','true');modal.classList.remove('is-closing');document.documentElement.classList.remove('story-modal-open');document.body.classList.remove('story-modal-open')},160)};const open=index=>{modal.hidden=false;modal.setAttribute('aria-hidden','false');modal.classList.remove('is-closing');modal.classList.add('is-opening');document.documentElement.classList.add('story-modal-open');document.body.classList.add('story-modal-open');render(index);requestAnimationFrame(()=>viewer.focus({preventScroll:true}));setTimeout(()=>modal.classList.remove('is-opening'),240)};
                        root.querySelectorAll('[data-story-trigger]').forEach(trigger=>trigger.addEventListener('click',()=>open(Number(trigger.dataset.storyTrigger))));root.querySelectorAll('[data-story-close]').forEach(trigger=>trigger.addEventListener('click',close));prev.addEventListener('click',showPrevious);next.addEventListener('click',showNext);viewer.addEventListener('pointerdown',event=>{if(event.target.closest('a,button'))return;pointer={x:event.clientX,y:event.clientY}});viewer.addEventListener('pointerup',event=>{if(!pointer)return;const dx=event.clientX-pointer.x,dy=event.clientY-pointer.y;pointer=null;if(dy>100&&Math.abs(dy)>Math.abs(dx))close();else if(Math.abs(dx)>50&&Math.abs(dx)>Math.abs(dy))dx<0?showNext():showPrevious();else if(Math.abs(dx)<12&&Math.abs(dy)<12){const nextArea=event.clientX>window.innerWidth/2;(isRtl?!nextArea:nextArea)?showNext():showPrevious()}});viewer.addEventListener('pointercancel',()=>pointer=null);document.addEventListener('keydown',event=>{if(modal.hidden)return;if(event.key==='Escape')close();if(event.key==='ArrowRight')isRtl?showPrevious():showNext();if(event.key==='ArrowLeft')isRtl?showNext():showPrevious()})}
                    window.startCustomStories=()=>document.querySelectorAll('[data-custom-stories]').forEach(initialize);
                })();
            </script>
        @endpush
    @endonce
</div>
