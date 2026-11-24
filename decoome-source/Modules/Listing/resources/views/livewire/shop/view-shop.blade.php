<div class="container mx-auto">
    <div class="relative overflow-hidden bg-white rounded-2xl dark:bg-gray-900 p-4 mb-4 border border-slate-200 dark:border-slate-800 shadow-sm">
        <div class="absolute inset-x-0 -top-6 h-20 bg-blue-50 dark:bg-blue-900/20"></div>
        <div class="relative flex flex-col items-center text-center gap-3 pt-6 pb-2">
            <div class="p-1 rounded-full bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-sm">
                <img class="w-24 h-24 rounded-full object-cover"
                     src="/storage/{{ $shop->user?->photo ?: 'photos/default_image.png' }}"
                     alt="{{ $shop->name }}">
            </div>
            <div class="inline-flex items-center gap-2 px-3 py-1 text-xs font-semibold text-blue-700 bg-blue-50 rounded-full dark:bg-blue-900/30 dark:text-blue-200">
                @text('ui.shop')
            </div>
            <h1 class="text-xl font-bold text-slate-800 dark:text-slate-100">
                {{ $shop->name }}
            </h1>
            @if($shop->description)
                <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed max-w-2xl">
                    {!! $this->linkifyDescription($shop->description) !!}
                </p>
            @endif
        </div>
    </div>
    @php($archiveGridColsClass = filter_var(\App\Helpers\Configs::get('use_vertical_card', 0), FILTER_VALIDATE_BOOLEAN) ? 'lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6 gap-1 md:gap-1' : 'lg:grid-cols-1 xl:grid-cols-2 2xl:grid-cols-3 gap-2 md:gap-4')
    <div :class="grid ? '{{ $archiveGridColsClass }}' : 'container mx-auto'"
         class="grid grid-cols-1 md:grid-cols-1 mx-auto container" wire:loading.class="blur-sm"
         wire:target="get_ads">
        @include('listing::livewire.components.archive' , [$ads])
    </div>

    @if($loadMoreBtn)
        <div x-intersect:enter="$wire.loadMore"></div>
    @endif

</div>


