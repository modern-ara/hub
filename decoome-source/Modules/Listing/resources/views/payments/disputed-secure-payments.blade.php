<div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
    <div class="mb-6 flex flex-col gap-4 border-b border-slate-200 pb-5 dark:border-slate-700 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-medium text-amber-700 dark:text-amber-400">@lang('securePayment.dispute_queue')</p>
            <h1 class="mt-1 text-balance text-2xl font-bold text-slate-900 dark:text-white">@lang('securePayment.secure_payments_need_review')</h1>
            <p class="mt-2 max-w-2xl text-pretty text-sm leading-6 text-slate-500 dark:text-slate-400">@lang('securePayment.dispute_resolution_description_full')</p>
        </div>
        <div class="rounded-xl bg-amber-50 px-4 py-3 text-center dark:bg-amber-950/40">
            <div class="tabular-nums text-2xl font-bold text-amber-800 dark:text-amber-300">{{ count($secureTransactions) }}</div>
            <div class="text-xs font-medium text-amber-700 dark:text-amber-400">@lang('securePayment.open_disputes')</div>
        </div>
    </div>

    @forelse($secureTransactions as $payment)
        @php
            $details = is_string($payment->ad_details) ? json_decode($payment->ad_details, true) : (array) $payment->ad_details;
            $attachments = is_string($payment->additional_attachments) ? json_decode($payment->additional_attachments, true) : (array) $payment->additional_attachments;
            $initialAttachments = is_string($payment->buyer_attachment) ? json_decode($payment->buyer_attachment, true) : (array) $payment->buyer_attachment;
            $title = $payment->ad?->title ?? ($details['ad_title'] ?? __('securePayment.secure_payment_title'));
        @endphp
        <article wire:key="disputed-payment-{{ $payment->id }}" class="mb-4 rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-700 dark:bg-slate-900">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                <div class="min-w-0">
                    <div class="mb-2 flex flex-wrap items-center gap-2">
                        <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-800 dark:bg-amber-950/50 dark:text-amber-300">@lang('ui.status_conflict_under_investigation')</span>
                        <span class="tabular-nums text-xs text-slate-500 dark:text-slate-400">#{{ $payment->id }} · {{ $payment->created_at?->format('Y/m/d H:i') }}</span>
                    </div>
                    <h2 class="text-balance text-lg font-bold text-slate-900 dark:text-white">{{ $title }}</h2>
                    <div class="mt-3 grid gap-2 text-sm text-slate-600 dark:text-slate-300 sm:grid-cols-2">
                        <p><span class="text-slate-500">@lang('ui.buyer'):</span> {{ $payment->buyer?->name ?? '—' }}</p>
                        <p><span class="text-slate-500">@lang('ui.seller'):</span> {{ $payment->seller?->name ?? '—' }}</p>
                        <p><span class="text-slate-500">@lang('securePayment.payment_summary'):</span> <span class="tabular-nums font-semibold">{{ number_format($payment->total_paid_amount ?: $payment->amount) }}</span></p>
                        @if($payment->tracking_code)<p><span class="text-slate-500">@lang('securePayment.shipping_info'):</span> {{ $payment->tracking_code }}</p>@endif
                    </div>
                </div>
                <button type="button" wire:click="openResolution({{ $payment->id }})" aria-label="@lang('securePayment.review_dispute') #{{ $payment->id }}" class="inline-flex shrink-0 items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-200 dark:focus:ring-offset-slate-900">
                    @lang('securePayment.review_dispute')
                </button>
            </div>

            <div class="mt-5 grid gap-4 border-t border-slate-100 pt-4 dark:border-slate-800 lg:grid-cols-2">
                <section>
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-white">@lang('securePayment.complaint_reason')</h3>
                    <p class="mt-2 whitespace-pre-line text-pretty text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $payment->buyer_note ?: __('securePayment.no_complaint_reason') }}</p>
                </section>
                <section>
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-white">@lang('securePayment.additional_information')</h3>
                    <p class="mt-2 whitespace-pre-line text-pretty text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $payment->buyer_description ?: $payment->seller_note ?: __('securePayment.no_additional_information') }}</p>
                    @if(!empty($initialAttachments) || !empty($attachments))
                        <p class="mt-3 text-xs font-medium text-slate-500 dark:text-slate-400">@lang('securePayment.evidence_attached', ['count' => count($initialAttachments) + count($attachments)])</p>
                    @endif
                </section>
            </div>
        </article>
    @empty
        <div class="rounded-2xl border border-dashed border-slate-300 px-6 py-14 text-center dark:border-slate-700">
            <h2 class="text-balance text-lg font-bold text-slate-900 dark:text-white">@lang('securePayment.no_open_disputes')</h2>
            <p class="mt-2 text-pretty text-sm text-slate-500 dark:text-slate-400">@lang('securePayment.no_open_disputes_description')</p>
        </div>
    @endforelse

    @if($showResolutionModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4" role="dialog" aria-modal="true" aria-labelledby="dispute-resolution-title" x-data x-on:keydown.escape.window="$wire.closeResolution()">
            <form wire:submit="resolveDispute" class="w-full max-w-xl rounded-2xl bg-white p-6 shadow-xl dark:bg-slate-900">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 id="dispute-resolution-title" class="text-balance text-xl font-bold text-slate-900 dark:text-white">@lang('securePayment.resolve_dispute')</h2>
                        <p class="mt-2 text-pretty text-sm leading-6 text-slate-500 dark:text-slate-400">@lang('securePayment.resolve_dispute_hint')</p>
                    </div>
                    <button type="button" wire:click="closeResolution" aria-label="@lang('ui.cancel')" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800">×</button>
                </div>

                <fieldset class="mt-6 grid gap-3 sm:grid-cols-2">
                    <label class="cursor-pointer rounded-xl border p-4 has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50 dark:border-slate-700 dark:has-[:checked]:bg-emerald-950/30">
                        <input class="sr-only" type="radio" wire:model="resolution" value="refund_buyer">
                        <span class="block font-semibold text-slate-900 dark:text-white">@lang('securePayment.refund_to_buyer')</span>
                        <span class="mt-1 block text-xs leading-5 text-slate-500 dark:text-slate-400">@lang('securePayment.refund_to_buyer_hint')</span>
                    </label>
                    <label class="cursor-pointer rounded-xl border p-4 has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50 dark:border-slate-700 dark:has-[:checked]:bg-blue-950/30">
                        <input class="sr-only" type="radio" wire:model="resolution" value="release_seller">
                        <span class="block font-semibold text-slate-900 dark:text-white">@lang('securePayment.release_to_seller')</span>
                        <span class="mt-1 block text-xs leading-5 text-slate-500 dark:text-slate-400">@lang('securePayment.release_to_seller_hint')</span>
                    </label>
                </fieldset>
                @error('resolution') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror

                <div class="mt-5">
                    <label for="admin-note" class="mb-2 block text-sm font-semibold text-slate-900 dark:text-white">@lang('securePayment.admin_note') <span class="font-normal text-slate-500">(@lang('ui.optional'))</span></label>
                    <textarea id="admin-note" wire:model="adminNote" rows="4" maxlength="2000" class="w-full rounded-xl border-slate-300 text-sm text-slate-900 focus:border-slate-500 focus:ring-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white" placeholder="@lang('securePayment.admin_note_placeholder')"></textarea>
                    @error('adminNote') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <button type="button" wire:click="closeResolution" aria-label="@lang('ui.cancel')" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">@lang('ui.cancel')</button>
                    <button type="submit" wire:loading.attr="disabled" wire:target="resolveDispute" aria-label="@lang('securePayment.resolve_dispute')" class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700 disabled:opacity-60 dark:bg-white dark:text-slate-900">
                        <span wire:loading.remove wire:target="resolveDispute">@lang('securePayment.confirm_resolution')</span>
                        <span wire:loading wire:target="resolveDispute">@lang('ui.loading')</span>
                    </button>
                </div>
            </form>
        </div>
    @endif
</div>
