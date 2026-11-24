<div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm dark:bg-slate-900 dark:text-white container mx-auto">

    <h3 class="font-medium text-neutral-800 mb-4 border-b border-slate-200 pb-4 dark:text-white dark:border-slate-700">
        @lang('wallet.withdrawal_requests')
    </h3>

    <div class="space-y-2">
        @forelse($withdrawal_requests as $request)
            <div class="bg-slate-50 dark:bg-gray-800/50 rounded-lg transition-colors duration-200 group">
                <div class="flex items-center justify-between p-3">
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
                                @lang('wallet.toman')</p>
                            @if($request->note)
                                <p class="text-sm text-neutral-500 dark:text-neutral-400 mt-1">{{ $request->note }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="text-left">
                        <span @class(['px-3 py-1 text-xs font-medium rounded-full',
                            'bg-green-100 dark:bg-green-500/10 text-green-600 dark:text-green-400' => $request->status == 'approved',
                            'bg-rose-100 dark:bg-rose-500/10 text-rose-600 dark:text-rose-400' => $request->status == 'rejected',
                            'bg-amber-100 dark:bg-amber-500/10 text-amber-600 dark:text-amber-400' => $request->status == 'pending',
                        ])>
                            @if($request->status == 'approved')
                                @lang('wallet.paid')
                            @elseif($request->status == 'rejected')
                                @lang('wallet.rejected')
                            @else
                                @lang('wallet.pending')
                            @endif
                        </span>

                        @if($request->processed_at)
                            <p class="text-xs text-neutral-500 dark:text-neutral-400 mt-2 font-medium text-center">
                                {{ verta($request->processed_at)->format('Y/m/d') }}
                            </p>
                        @endif
                    </div>
                </div>

                <div class="text-sm px-3 pb-3 border-t border-slate-200 dark:border-slate-700/80 mt-2 p-3">
                    @if($request->bankAccountInfo)
                        {{ $request->user->name ?? 'Deleted Account' }} :: {{ $request->bankAccountInfo }}
                    @else
                        <p class="text-amber-600">@lang('wallet.bank_account_not_found')</p>
                    @endif
                </div>

                <div class="text-sm px-3 pb-3 text-neutral-600 dark:text-neutral-400">
                    @lang('ui.requested_at'): {{ verta($request->created_at)->format('Y/m/d H:i') }}
                </div>

                @if ($request->status == 'pending')
                    <div class="flex items-center gap-2 p-3 border-t border-slate-200 dark:border-slate-700">
                        <button wire:click="openApproveModal({{ $request->id }})" type="button"
                                class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-green-600 border border-transparent rounded-md shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                            @lang('wallet.approve_and_pay')
                        </button>
                        <button wire:click="openRejectModal({{ $request->id }})" type="button"
                                class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-rose-600 border border-transparent rounded-md shadow-sm hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            @lang('wallet.reject_request')
                        </button>
                        <button wire:click="deleteRequest({{ $request->id }})"
                                wire:confirm="@lang('wallet.delete_withdrawal_request_warning')" type="button"
                                aria-label="@lang('ui.delete') @lang('wallet.withdrawal_request')"
                                wire:loading.attr="disabled" wire:target="deleteRequest({{ $request->id }})"
                                class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-rose-700 bg-rose-50 border border-rose-200 rounded-md hover:bg-rose-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-rose-500 dark:bg-rose-500/10 dark:border-rose-500/30 dark:text-rose-300 dark:hover:bg-rose-500/20 disabled:opacity-50">
                            @lang('ui.delete')
                        </button>
                    </div>
                @endif
            </div>
        @empty
            <p class="text-center text-neutral-500 dark:text-neutral-400 py-8">@lang('wallet.no_withdrawal_requests')</p>
        @endforelse
    </div>


    <div x-data="{ show: @entangle('showApproveModal') }" x-show="show" x-cloak
         @keydown.escape.window="show = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-60">
        <div @click.away="show = false" class="bg-white dark:bg-gray-800 rounded-lg shadow-xl p-6 w-full max-w-md">
            <h3 class="text-lg font-medium text-neutral-900 dark:text-white">@lang('wallet.approve_payment_request')</h3>
            <p class="mt-2 text-sm text-neutral-600 dark:text-neutral-400">
                @lang('wallet.transaction_note_optional')
            </p>
            <div class="mt-4">
                <label for="note_approve" class="sr-only">@lang('wallet.note')</label>
                <textarea id="note_approve" wire:model.defer="note" rows="3"
                          class="w-full rounded-md border-slate-300 dark:bg-slate-700 dark:border-slate-600 dark:text-white"
                          placeholder="@lang('wallet.transaction_example')"></textarea>
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <button @click="show = false" type="button"
                        class="px-4 py-2 text-sm font-medium text-neutral-700 bg-slate-100 rounded-md hover:bg-slate-200 dark:bg-slate-700 dark:text-neutral-300 dark:hover:bg-slate-600">
                    @lang('ui.cancel')
                </button>
                <button wire:click="approveRequest" wire:loading.attr="disabled" wire:target="approveRequest"
                        type="button"
                        class="inline-flex justify-center px-4 py-2 text-sm font-medium text-white bg-green-600 border border-transparent rounded-md shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 disabled:opacity-50">
                    <span wire:loading.remove wire:target="approveRequest">@lang('ui.approve_payment')</span>
                    <span wire:loading wire:target="approveRequest">@lang('ui.processing')</span>
                </button>
            </div>
        </div>
    </div>


    <div x-data="{ show: @entangle('showRejectModal') }" x-show="show" x-cloak
         @keydown.escape.window="show = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-60">
        <div @click.away="show = false" class="bg-white dark:bg-gray-800 rounded-lg shadow-xl p-6 w-full max-w-md">
            <h3 class="text-lg font-medium text-neutral-900 dark:text-white">@lang('ui.reject_request')</h3>
            <p class="mt-2 text-sm text-neutral-600 dark:text-neutral-400">
                @lang('wallet.reject_reason_note')
            </p>
            <div class="mt-4">
                <label for="note_reject" class="sr-only">@lang('wallet.reject_reason_label')</label>
                <textarea id="note_reject" wire:model.defer="note" rows="3"
                          class="w-full rounded-md border-slate-300 dark:bg-slate-700 dark:border-slate-600 dark:text-white @error('note') border-red-500 @enderror"
                          placeholder="@lang('wallet.bank_info_incorrect_example')"></textarea>
                @error('note') <span class="text-rose-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <button @click="show = false" type="button"
                        class="px-4 py-2 text-sm font-medium text-neutral-700 bg-slate-100 rounded-md hover:bg-slate-200 dark:bg-slate-700 dark:text-neutral-300 dark:hover:bg-slate-600">
                    @lang('ui.cancel')
                </button>
                <button wire:click="rejectRequest" wire:loading.attr="disabled" wire:target="rejectRequest"
                        type="button"
                        class="inline-flex justify-center px-4 py-2 text-sm font-medium text-white bg-rose-600 border border-transparent rounded-md shadow-sm hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 disabled:opacity-50">
                    <span wire:loading.remove wire:target="rejectRequest">@lang('wallet.reject')</span>
                    <span wire:loading wire:target="rejectRequest">@lang('ui.processing')</span>
                </button>
            </div>
        </div>
    </div>
</div>
