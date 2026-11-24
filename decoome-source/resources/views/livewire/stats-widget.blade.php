@if($listingModuleEnabled)
    <div>
        <hr class="mt-8 mb-4 dark:border-slate-700 border-slate-300 w-full mx-auto">
        <p style="direction: rtl" class="text-xs pr-2 text-neutral-500 mt-4">
            @lang('ui.visit_stats')
            {{ \App\Helpers\Configs::get('site_name') }}
            {{ number_format($views) }}
        </p>
    </div>
@endif
