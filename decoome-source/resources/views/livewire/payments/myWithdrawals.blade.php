<div class="bg-white p-4 sm:p-6 mt-4 rounded-2xl shadow-sm dark:bg-slate-900 dark:text-white container mx-auto">

    <h3 class="font-medium text-neutral-800 mb-4 border-b border-slate-200 pb-4 dark:text-white">
        @lang('wallet.withdrawal_history')
    </h3>

    <div class="space-y-2">
        @forelse($withdrawal_request as $request)
            <div
                class="flex items-center justify-between p-3 hover:bg-slate-500/10 rounded-lg transition-colors duration-200">
                <div class="flex items-center gap-4">
                    <div>
                        @if($request->status == 'approved')
                            <span class="flex items-center justify-center w-10 h-10 rounded-full bg-green-500/10">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-500" fill="none"
                                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                        @elseif($request->status == 'rejected')
                            <span class="flex items-center justify-center w-10 h-10 rounded-full bg-rose-500/10">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-rose-600" fill="none"
                                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </span>
                        @else
                            <span class="flex items-center justify-center w-10 h-10 rounded-full bg-amber-500/10">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-amber-600" fill="none"
                                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </span>
                        @endif
                    </div>

                    <div class="flex-grow">
                        <p class="font-medium dark:text-white text-neutral-800 text-md">{{ number_format($request->amount) }}
                            @lang('ui.currency')</p>
                        @if($request->note)
                            <p class="text-sm dark:text-white text-neutral-500 mt-1">{{ $request->note }}</p>
                        @endif
                    </div>
                </div>

                <div class="text-left">
                    <span @class([
                        'px-3 py-1 text-xs font-medium rounded-full',
                        'bg-green-500/10 text-green-500' => $request->status == 'approved',
                        'bg-rose-500/10 text-rose-500' => $request->status == 'rejected',
                        'bg-amber-500/10 text-amber-500' => $request->status == 'pending',
                    ])>
                        @if($request->status == 'approved')
                            @lang('ui.paid')
                        @elseif($request->status == 'rejected')
                            @lang('ui.rejected')
                        @else
                            @lang('ui.pending')
                        @endif
                    </span>

                    @if($request->processed_at)
                        <p class="text-xs text-neutral-950-400 mt-2 font-medium text-center">
                            {{ verta($request->processed_at)->format('Y/m/d') }}
                            {{-- \Carbon\Carbon::parse($request->processed_at)->format('Y/m/d') --}}
                        </p>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-10">
                <h3 class="mt-2 text-sm font-medium text-neutral-900">@lang('ui.no_requests')</h3>
                <p class="mt-1 text-sm text-neutral-500">@lang('wallet.no_withdrawal_requests_yet')</p>
            </div>
        @endforelse
    </div>

    @if(count($withdrawal_request) >= 20)
        <div class="flex justify-center items-center pt-4" x-intersect:enter="$wire.loadMore()">
            <div wire:loading wire:target="loadMore" class="flex items-center text-neutral-500">
                <svg class="animate-spin -me-1 ms-3 h-5 w-5 text-neutral-500" xmlns="http://www.w3.org/2000/svg"
                     fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>@lang('ui.loading_more_items')</span>
            </div>
        </div>
    @endif
</div>