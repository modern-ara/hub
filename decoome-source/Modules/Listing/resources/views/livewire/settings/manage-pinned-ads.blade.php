<div class="container mx-auto space-y-5">
    {{-- Header --}}
    <a href="{{ route('tools.index') }}"
       class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-700">
        <svg class="size-4 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M19 12H5M12 19l-7-7 7-7" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        @lang('ui.back')
    </a>
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-bold text-slate-900 dark:text-white">@lang('ads.pinned_ads_management')</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">@lang('statistics.active_pinned_ads')</p>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-700 dark:bg-slate-900">
            <p class="text-xs font-medium text-slate-500 dark:text-slate-400">@lang('statistics.pinned_ads')</p>
            <p class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($stats['total']) }}</p>
        </div>
        <div
            class="rounded-2xl border border-emerald-200 bg-emerald-50/80 p-4 dark:border-emerald-800/50 dark:bg-emerald-950/30">
            <p class="text-xs font-medium text-emerald-700 dark:text-emerald-400">@lang('statistics.active_pinned_ads')</p>
            <p class="mt-1 text-2xl font-bold text-emerald-800 dark:text-emerald-300">{{ number_format($stats['active']) }}</p>
        </div>
        <div
            class="rounded-2xl border border-amber-200 bg-amber-50/80 p-4 dark:border-amber-800/50 dark:bg-amber-950/30">
            <p class="text-xs font-medium text-amber-700 dark:text-amber-400">@lang('statistics.expiring_soon')</p>
            <p class="mt-1 text-2xl font-bold text-amber-800 dark:text-amber-300">{{ number_format($stats['expiring_soon']) }}</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-700 dark:bg-slate-900">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-wrap gap-2">
                @foreach([
                    'active' => __('statistics.active_pinned_ads'),
                    'expiring_soon' => __('statistics.expiring_soon'),
                ] as $filterKey => $filterLabel)
                    <button type="button"
                            wire:click="setExpiryFilter('{{ $filterKey }}')"
                        @class([
                            'rounded-xl px-3 py-2 text-xs font-medium transition sm:text-sm',
                            'bg-indigo-600 text-white shadow-sm' => $expiryFilter === $filterKey,
                            'bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600' => $expiryFilter !== $filterKey,
                        ])>
                        {{ $filterLabel }}
                    </button>
                @endforeach
            </div>

            <div class="w-full lg:max-w-sm">
                <input type="search"
                       wire:model.live.debounce.400ms="search"
                       placeholder="@lang('ui.search')"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-600 dark:bg-slate-900 dark:text-white">
            </div>
        </div>
    </div>

    {{-- List --}}
    <div class="relative min-h-[12rem]">
        <div wire:loading.flex
             class="absolute inset-0 z-10 hidden items-center justify-center rounded-2xl bg-white/80 dark:bg-slate-900/80">
            <div class="size-10 animate-spin rounded-full border-2 border-slate-300 border-t-indigo-600"></div>
        </div>

        <div class="space-y-3" wire:loading.class="opacity-50">
            @forelse($pinnedAds as $ad)
                @php
                    $expireAt = \Carbon\Carbon::parse($ad->pin_expire_at);
                    $isExpiringSoon = $expireAt->lte(now()->addDays(2));
                @endphp

                <article wire:key="pin-row-{{ $ad->id }}"
                         class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700 dark:bg-slate-900">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                        {{-- Ad info --}}
                        <div class="min-w-0 flex-1 space-y-2">
                            <div class="flex flex-wrap items-center gap-2">
                                @if($isExpiringSoon)
                                    <span
                                        class="rounded-lg bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-700 dark:bg-amber-900/40 dark:text-amber-300">@lang('statistics.expiring_soon')</span>
                                @else
                                    <span
                                        class="rounded-lg bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">@lang('statistics.active_pinned_ads')</span>
                                @endif
                                <span
                                    class="rounded-lg bg-slate-100 px-2 py-0.5 text-xs text-slate-600 dark:bg-slate-700 dark:text-slate-300">@lang('ads.published')</span>
                            </div>

                            <h2 class="text-base font-semibold text-slate-900 dark:text-white">
                                <a href="{{ route('ad.view', $ad) }}"
                                   class="hover:text-indigo-600 dark:hover:text-indigo-400">
                                    {{ $ad->title }}
                                </a>
                            </h2>

                            <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-500 dark:text-slate-400">
                                @if($ad->user)
                                    <span>{{ $ad->user->name ?? '—' }} · {{ $ad->user->phone }}</span>
                                @endif
                                @if($ad->city)
                                    <span>{{ $ad->city->name }}</span>
                                @endif
                                <span>@lang('ads.pin_views'): {{ number_format($ad->pin_views) }}</span>
                            </div>

                            <p class="text-sm text-slate-600 dark:text-slate-300">
                                @lang('ads.pin_expires_at'):
                                <span class="font-medium"
                                      style="direction: rtl">{{ Verta($ad->pin_expire_at)->format('H:i - Y/m/d') }}</span>
                            </p>
                        </div>

                        {{-- Actions --}}
                        <div class="flex shrink-0 flex-col gap-2 sm:flex-row lg:flex-col lg:items-stretch">
                            <p class="text-xs font-medium text-slate-500 dark:text-slate-400 lg:sr-only">@lang('ui.actions')</p>

                            <div class="flex flex-wrap gap-2">
                                <button type="button"
                                        wire:click="askExtendPin({{ $ad->id }}, 1, @js($ad->title))"
                                        class="rounded-xl bg-indigo-600 px-3 py-2 text-xs font-medium text-white transition hover:bg-indigo-700">
                                    +1 @lang('ui.day')
                                </button>
                                <button type="button"
                                        wire:click="askExtendPin({{ $ad->id }}, 3, @js($ad->title))"
                                        class="rounded-xl bg-indigo-600 px-3 py-2 text-xs font-medium text-white transition hover:bg-indigo-700">
                                    +3 @lang('ui.day')
                                </button>
                                <button type="button"
                                        wire:click="askExtendPin({{ $ad->id }}, 7, @js($ad->title))"
                                        class="rounded-xl bg-indigo-600 px-3 py-2 text-xs font-medium text-white transition hover:bg-indigo-700">
                                    +7 @lang('ui.day')
                                </button>
                            </div>

                            <button type="button"
                                    wire:click="askCancelPin({{ $ad->id }}, @js($ad->title))"
                                    class="rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-medium text-rose-700 transition hover:bg-rose-100 dark:border-rose-800 dark:bg-rose-950/40 dark:text-rose-300 dark:hover:bg-rose-950/60">
                                @lang('ads.cancel_pin')
                            </button>
                        </div>
                    </div>
                </article>
            @empty
                <div
                    class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-slate-50 py-16 text-center dark:border-slate-600 dark:bg-slate-900/50">
                    <svg class="mb-3 size-12 text-slate-300 dark:text-slate-600" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.5">
                        <path d="M4 19V5M4 19H20M4 19L8 15M20 19V9M20 19L16 15M16 15V5H8V15" stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                    <p class="text-sm font-medium text-slate-600 dark:text-slate-300">@lang('ui.no_results')</p>
                </div>
            @endforelse
        </div>
    </div>

    @if($pinnedAds->hasPages())
        <div class="rounded-2xl border border-slate-200 bg-white px-4 py-3 dark:border-slate-700 dark:bg-slate-900">
            {{ $pinnedAds->links() }}
        </div>
    @endif

    @if($showConfirmModal)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4"
             role="dialog"
             aria-modal="true">
            <button type="button"
                    wire:click="closeConfirmModal"
                    class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></button>

            <div
                class="relative w-full max-w-md overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl dark:border-slate-700 dark:bg-slate-900">
                <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-700">
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">
                        @if($modalAction === 'extend')
                            @lang('ads.extend_pin')
                        @else
                            @lang('ads.cancel_pin')
                        @endif
                    </h3>
                </div>

                <div class="px-5 py-4">
                    <p class="text-sm leading-6 text-slate-600 dark:text-slate-300">
                        @if($modalAction === 'extend')
                            {{ __('ads.confirm_extend_pin', ['days' => $modalDays, 'title' => $modalAdTitle]) }}
                        @else
                            {{ __('ads.confirm_cancel_pin', ['title' => $modalAdTitle]) }}
                        @endif
                    </p>
                </div>

                <div
                    class="flex flex-col-reverse gap-2 border-t border-slate-200 px-5 py-4 sm:flex-row sm:justify-end dark:border-slate-700">
                    <button type="button"
                            wire:click="closeConfirmModal"
                            wire:loading.attr="disabled"
                            wire:target="confirmModal"
                            class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 disabled:opacity-50 dark:border-slate-600 dark:text-slate-200 dark:hover:bg-slate-700">
                        @lang('ui.cancel')
                    </button>
                    <button type="button"
                            wire:click="confirmModal"
                            wire:loading.attr="disabled"
                            wire:target="confirmModal,extendPin,cancelPin"
                        @class([
                            'rounded-xl px-4 py-2.5 text-sm font-medium text-white transition disabled:opacity-50',
                            'bg-indigo-600 hover:bg-indigo-700' => $modalAction === 'extend',
                            'bg-rose-600 hover:bg-rose-700' => $modalAction === 'cancel',
                        ])>
                        <span wire:loading.remove wire:target="confirmModal,extendPin,cancelPin">
                            @if($modalAction === 'extend')
                                @lang('ads.extend_pin')
                            @else
                                @lang('ads.cancel_pin')
                            @endif
                        </span>
                        <span wire:loading wire:target="confirmModal,extendPin,cancelPin">...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    @script
    <script>
        Livewire.on('success', (event) => {
            const payload = Array.isArray(event) ? event[0] : event;
            if (typeof Swal === 'undefined') return;
            Swal.fire({
                icon: 'success',
                text: payload?.message ?? '',
                timer: 2800,
                timerProgressBar: true,
                showConfirmButton: false,
                showCloseButton: true,
                customClass: {popup: 'dark:bg-slate-700 dark:text-white shadow-2xl'},
            });
        });

        Livewire.on('error', (event) => {
            const payload = Array.isArray(event) ? event[0] : event;
            if (typeof Swal === 'undefined') return;
            Swal.fire({
                icon: 'error',
                text: payload?.message ?? '',
                timer: 3500,
                timerProgressBar: true,
                showConfirmButton: false,
                showCloseButton: true,
                customClass: {popup: 'dark:bg-slate-700 dark:text-white shadow-2xl'},
            });
        });
    </script>
    @endscript
</div>
