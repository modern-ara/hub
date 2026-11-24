<div class="container mx-auto">

    @push('scripts')
        <script
            src="/assets/js/lottie-player.js"></script>
        <script
            src="/assets/js/venobox.min.js"></script>
    @endpush

    <h2 class="text-center lg:text-2xl font-medium">
        @lang('securePayment.payments_to_me')
    </h2>
    <div class="my-8">
        <lottie-player
            class="max-w-full mx-auto my-8"
            autoplay
            mode="normal"
            speed="0.7"
            src="https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/animations/Checklist.json"
            style="width: 8rem"
        >
        </lottie-player>
    </div>

    <div class="my-4 bg-slate-500/10 p-2 rounded-lg text-sm">
        @if(str_word_count(\App\Helpers\Configs::get('securePaymentTerms')) > 5)
            <div class="[&_strong]:font-semibold">
                {!! \App\Helpers\Configs::get('securePaymentTerms') !!}
            </div>
        @else
            <b>@lang('securePayment.secure_payment_rules_title')</b>
            <ul class="list-disc p-2 ms-2">
                <li>@lang('securePayment.one_secure_payment_per_ad')</li>
                <li>@lang('securePayment.separate_activation_required') @lang('ui.done')</li>
                <li>@lang('securePayment.only_one_payment_accepted')</li>
                <li>@lang('securePayment.no_multiple_payments')</li>
            </ul>
        @endif
    </div>

    <div class="flex flex-col gap-4 text-sm">
        @foreach($SecureTransactions as $payment)
            @php
                $AdInfo = json_decode($payment->ad_details);
                $role = 'seller';
                $uploadingPaymentId = $this->uploadingPaymentId;
                $additional_attachments = $this->additional_attachments;
                $attachment_previews = $this->attachment_previews;
            @endphp
            @include('listing::components.securePaymentsTable')
        @endforeach
    </div>

    <script>
        function confirmPayment(paymentId) {
            Swal.fire({
                title: "@lang('ui.are_you_sure')",
                text: "@lang('ui.this_action_cannot_undo')",
                icon: 'warning',
                customClass: {
                    popup: "dark:bg-slate-700 dark:text-white shadow-2xl text-md",
                    confirmButton: "bg-blue-500",
                },
                showCancelButton: true,
                confirmButtonColor: '#3b81f1',
                cancelButtonColor: '#f43f5c',
                confirmButtonText: "@lang('ui.confirm')",
                cancelButtonText: "@lang('ui.cancel')"
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.
                    call('confirm', paymentId);
                }
            });
        }

        function rejectPayment(paymentId) {
            Swal.fire({
                title: "@lang('ui.are_you_sure')",
                text: "@lang('ui.this_action_cannot_undo')",
                icon: 'warning',
                customClass: {
                    popup: "dark:bg-slate-700 dark:text-white shadow-2xl text-md",
                    confirmButton: "bg-blue-500",
                },
                showCancelButton: true,
                confirmButtonColor: '#3b81f1',
                cancelButtonColor: '#f43f5c',
                confirmButtonText: "@lang('ui.confirm')",
                cancelButtonText: "@lang('ui.cancel')"
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.
                    call('reject', paymentId);
                }
            });
        }

    </script>

    <script>
        setTimeout(function () {
            new VenoBox({
                selector: '.ad-image',
                numeration: true,
                infinigall: true,
                fitView: true,
                navTouch: true,
                maxWidth: '600px',
                share: true,
                spinner: 'swing',
                shareStyle: 'transparent',
            })
        }, 100);
    </script>

    @if($showCompleteActionModal)
        <div x-data="{ show: @entangle('showCompleteActionModal').live }"
             x-show="show"
             x-on:keydown.escape.window="show = false"
             style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-60">

            <div @click.away="show = false"
                 class="w-full max-w-lg p-6 bg-white rounded-2xl shadow-lg dark:bg-gray-800">
                <h3 class="text-lg font-bold text-neutral-900 dark:text-neutral-100">@lang('securePayment.complete_action')</h3>
                <p class="mt-2 text-sm text-neutral-600 dark:text-neutral-400">
                    @lang('securePayment.complete_action_description')
                </p>

                <form wire:submit.prevent="submitCompletion" class="mt-4 space-y-4">
                    <div>
                        <label for="shippingInfo" class="block mb-1 font-medium text-neutral-700 dark:text-neutral-300">
                            @lang('securePayment.shipping_info')
                        </label>
                        <input type="text" id="shippingInfo" wire:model="shippingInfo"
                               class="w-full p-2 border rounded-md dark:bg-slate-700 dark:border-slate-600 focus:ring-blue-500 focus:border-blue-500">
                        @error('shippingInfo') <span class="mt-1 text-sm text-rose-500">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="sellerNotes" class="block mb-1 font-medium text-neutral-700 dark:text-neutral-300">
                            @lang('securePayment.seller_notes') (@lang('ui.optional'))
                        </label>
                        <textarea id="sellerNotes" wire:model="sellerNotes" rows="3"
                                  class="w-full p-2 border rounded-md dark:bg-slate-700 dark:border-slate-600 focus:ring-blue-500 focus:border-blue-500"></textarea>
                        @error('sellerNotes') <span class="mt-1 text-sm text-rose-500">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex justify-end gap-4 pt-4">
                        <button type="button" @click="show = false"
                                class="px-4 py-2 text-neutral-700 bg-gray-200 rounded-lg dark:bg-slate-600 dark:text-neutral-200">
                            @lang('ui.cancel')
                        </button>
                        <button type="submit"
                                class="flex items-center justify-center px-4 py-2 text-white bg-blue-500 rounded-lg hover:bg-blue-600">
                        <span wire:loading.remove wire:target="submitCompletion">
                            @lang('ui.submit')
                        </span>
                            <div wire:loading wire:target="submitCompletion">
                                <svg class="w-5 h-5 text-white animate-spin" xmlns="http://www.w3.org/2000/svg"
                                     fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </div>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <script>
        function updateCountdowns() {
            document.querySelectorAll('.countdown-card').forEach(card => {
                const expireTime = new Date(card.dataset.expire);
                const now = new Date();
                const diff = expireTime - now;

                const daysEl = card.querySelector('[data-days]');
                const hoursEl = card.querySelector('[data-hours]');
                const minutesEl = card.querySelector('[data-minutes]');
                const secondsEl = card.querySelector('[data-seconds]');

                if (diff <= 0) {
                    daysEl.textContent = hoursEl.textContent = minutesEl.textContent = secondsEl.textContent = "00";
                    card.querySelector('p').textContent = "@lang('securePayment.time_expired')";
                    return;
                }

                const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
                const minutes = Math.floor((diff / (1000 * 60)) % 60);
                const seconds = Math.floor((diff / 1000) % 60);

                daysEl.textContent = String(days).padStart(2, '0');
                hoursEl.textContent = String(hours).padStart(2, '0');
                minutesEl.textContent = String(minutes).padStart(2, '0');
                secondsEl.textContent = String(seconds).padStart(2, '0');
            });
        }

        setInterval(updateCountdowns, 1000);
        updateCountdowns();
    </script>
</div>
