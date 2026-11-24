<div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto space-y-5">
    <a href="{{ route('tools.index') }}" wire:navigate aria-label="@lang('ui.back')"
       class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">
        <svg class="size-4 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5m7 7-7-7 7-7" stroke-linecap="round" stroke-linejoin="round"/></svg>
        @lang('ui.back')
    </a>

    <div>
        <h1 class="text-xl font-bold text-slate-900 dark:text-white">@lang('ads.special_ads_management')</h1>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">@lang('statistics.active_special_ads')</p>
    </div>

    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-slate-50/80 p-4 dark:border-slate-700 dark:bg-slate-800/40"><p class="text-xs font-medium text-slate-700 dark:text-slate-300">@lang('statistics.special_ads')</p><p class="mt-1 text-2xl font-bold text-slate-800 dark:text-slate-100">{{ number_format($stats['total']) }}</p></div>
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50/80 p-4 dark:border-emerald-800/50 dark:bg-emerald-950/30"><p class="text-xs font-medium text-emerald-700 dark:text-emerald-400">@lang('statistics.active_special_ads')</p><p class="mt-1 text-2xl font-bold text-emerald-800 dark:text-emerald-300">{{ number_format($stats['active']) }}</p></div>
        <div class="rounded-2xl border border-amber-200 bg-amber-50/80 p-4 dark:border-amber-800/50 dark:bg-amber-950/30"><p class="text-xs font-medium text-amber-700 dark:text-amber-400">@lang('statistics.expiring_soon')</p><p class="mt-1 text-2xl font-bold text-amber-800 dark:text-amber-300">{{ number_format($stats['expiring_soon']) }}</p></div>
    </div>

    <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-700">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-wrap gap-2">
                @foreach(['active' => __('statistics.active_special_ads'), 'expiring_soon' => __('statistics.expiring_soon')] as $key => $label)
                    <button type="button" wire:click="setExpiryFilter('{{ $key }}')" aria-label="{{ $label }}"
                        @class(['rounded-xl px-3 py-2 text-xs font-medium transition sm:text-sm', 'bg-indigo-600 text-white shadow-sm' => $expiryFilter === $key, 'bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300' => $expiryFilter !== $key])>{{ $label }}</button>
                @endforeach
            </div>
            <input type="search" wire:model.live.debounce.400ms="search" placeholder="@lang('ui.search')" aria-label="@lang('ui.search')"
                   class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-600 dark:bg-slate-900 dark:text-white lg:max-w-sm">
        </div>
    </div>

    <div class="relative min-h-[12rem]">
        <div wire:loading.flex class="absolute inset-0 z-10 hidden items-center justify-center rounded-2xl bg-white/80 dark:bg-slate-900/80"><div class="size-10 animate-spin rounded-full border-2 border-slate-300 border-t-indigo-600"></div></div>
        <div class="space-y-3" wire:loading.class="opacity-50">
            @forelse($specialAds as $ad)
                @php($isExpiringSoon = \Carbon\Carbon::parse($ad->special_expire_at)->lte(now()->addDays(2)))
                <article wire:key="special-row-{{ $ad->id }}" class="rounded-2xl border border-slate-200 p-4 shadow-sm dark:border-slate-700">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                        <div class="min-w-0 flex-1 space-y-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span @class(['rounded-lg px-2 py-0.5 text-xs font-medium', 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300' => $isExpiringSoon, 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300' => ! $isExpiringSoon])>{{ $isExpiringSoon ? __('statistics.expiring_soon') : __('statistics.active_special_ads') }}</span>
                                <span class="rounded-lg bg-slate-100 px-2 py-0.5 text-xs text-slate-600 dark:bg-slate-700 dark:text-slate-300">@lang('ads.special')</span>
                            </div>
                            <h2 class="text-base font-semibold text-slate-900 dark:text-white"><a wire:navigate href="{{ route('ad.view', $ad) }}" class="hover:text-indigo-600 dark:hover:text-indigo-400">{{ $ad->title }}</a></h2>
                            <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-500 dark:text-slate-400">
                                @if($ad->user)<span>{{ $ad->user->name ?? '—' }} · {{ $ad->user->phone }}</span>@endif
                                @if($ad->city)<span>{{ $ad->city->name }}</span>@endif
                                <span>@lang('ads.special_views'): {{ number_format($ad->special_views) }}</span>
                            </div>
                            <p class="text-sm text-slate-600 dark:text-slate-300">@lang('ads.special_expires_at'): <span class="font-medium" style="direction: rtl">{{ Verta($ad->special_expire_at)->format('H:i - Y/m/d') }}</span></p>
                        </div>
                        <div class="flex shrink-0 flex-col gap-2 sm:flex-row lg:flex-col">
                            <div class="flex flex-wrap gap-2">
                                @foreach([1, 3, 7] as $days)<button type="button" wire:click="askExtendSpecial({{ $ad->id }}, {{ $days }})" aria-label="{{ __('ads.extend_special') }} {{ $days }} @lang('ui.day')" class="rounded-xl bg-indigo-600 px-3 py-2 text-xs font-medium text-white transition hover:bg-indigo-700">+{{ $days }} @lang('ui.day')</button>@endforeach
                            </div>
                            <button type="button" wire:click="askCancelSpecial({{ $ad->id }})" aria-label="@lang('ads.cancel_special')" class="rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-medium text-rose-700 transition hover:bg-rose-100 dark:border-rose-800 dark:bg-rose-950/40 dark:text-rose-300">@lang('ads.cancel_special')</button>
                        </div>
                    </div>
                </article>
            @empty
                <div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-slate-50 py-16 text-center dark:border-slate-600 dark:bg-slate-900/50"><p class="text-sm font-medium text-slate-600 dark:text-slate-300">@lang('ui.no_results')</p></div>
            @endforelse
        </div>
    </div>

    @if($specialAds->hasPages())<div class="rounded-2xl border border-slate-200 px-4 py-3 dark:border-slate-700">{{ $specialAds->links() }}</div>@endif

    @if($showConfirmModal)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="special-modal-title">
            <button type="button" wire:click="closeConfirmModal" aria-label="@lang('ui.cancel')" class="absolute inset-0 bg-slate-900/60"></button>
            <div class="relative w-full max-w-md overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl dark:border-slate-700 dark:bg-slate-900">
                <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-700"><h3 id="special-modal-title" class="text-base font-bold text-slate-900 dark:text-white">{{ $modalAction === 'extend' ? __('ads.extend_special') : __('ads.cancel_special') }}</h3></div>
                <div class="px-5 py-4"><p class="text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $modalAction === 'extend' ? __('ads.confirm_extend_special', ['days' => $modalDays, 'title' => $modalAdTitle]) : __('ads.confirm_cancel_special', ['title' => $modalAdTitle]) }}</p></div>
                <div class="flex flex-col-reverse gap-2 border-t border-slate-200 px-5 py-4 sm:flex-row sm:justify-end dark:border-slate-700">
                    <button type="button" wire:click="closeConfirmModal" aria-label="@lang('ui.cancel')" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-700 dark:border-slate-600 dark:text-slate-200">@lang('ui.cancel')</button>
                    <button type="button" wire:click="confirmModal" wire:loading.attr="disabled" wire:target="confirmModal" aria-label="{{ $modalAction === 'extend' ? __('ads.extend_special') : __('ads.cancel_special') }}" @class(['rounded-xl px-4 py-2.5 text-sm font-medium text-white disabled:opacity-50', 'bg-indigo-600' => $modalAction === 'extend', 'bg-rose-600' => $modalAction === 'cancel'])>{{ $modalAction === 'extend' ? __('ads.extend_special') : __('ads.cancel_special') }}</button>
                </div>
            </div>
        </div>
    @endif

    @script
    <script>
        for (const [eventName, icon] of [['success', 'success'], ['error', 'error']]) Livewire.on(eventName, (event) => {
            const payload = Array.isArray(event) ? event[0] : event;
            if (typeof Swal !== 'undefined') Swal.fire({icon, text: payload?.message ?? '', timer: icon === 'success' ? 2800 : 3500, timerProgressBar: true, showConfirmButton: false, showCloseButton: true});
        });
    </script>
    @endscript
</div>
