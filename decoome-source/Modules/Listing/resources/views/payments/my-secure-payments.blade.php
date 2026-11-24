<div>
    <div class="container mx-auto">
        @push('scripts')
            <script
                src="/assets/js/lottie-player.js"></script>
            <script
                src="/assets/js/venobox.min.js"></script>
        @endpush

        <h2 class="text-center lg:text-2xl font-medium">
            @lang('securePayment.my_secure_payments')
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
            @if(str_word_count(\App\Helpers\Configs::get('securePaymentRules')) > 5)
                <div class="[&_strong]:font-semibold">
                    {!! \App\Helpers\Configs::get('securePaymentRules') !!}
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
                    $role = 'buyer';
                    $uploadingPaymentId = $this->uploadingPaymentId;
                    $additional_attachments = $this->additional_attachments;
                    $attachment_previews = $this->attachment_previews;
                @endphp
                @include('listing::components.securePaymentsTable')
            @endforeach
        </div>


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
    </div>
    @if($showComplaintModal)
        <div x-data="{ show: @entangle('showComplaintModal').live }" x-show="show" x-cloak
             class="fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50 flex items-center justify-center"
             @keydown.escape.window="show = false">

            <div @click.away="show = false"
                 class="relative mx-auto p-5 border w-full max-w-md shadow-lg rounded-2xl bg-white dark:bg-gray-800">
                <div class="mt-3 text-center">
                    <h3 class="text-lg leading-6 font-medium text-gray-800 dark:text-gray-100">
                        @lang('securePayment.submit_complaint')
                    </h3>
                    <div class="mt-2 px-2 py-3">
                        <form wire:submit="saveComplaint">
                            <div class="mb-4">
                                <label for="buyer_note"
                                       class="block text-right text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    @lang('securePayment.complaint_reason')
                                </label>
                                <textarea wire:model="buyer_note" id="buyer_note" rows="5"
                                          placeholder="@lang('securePayment.complaint_reason_placeholder')"
                                          class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-slate-700 dark:border-slate-600 dark:text-gray-200 dark:placeholder-gray-400"></textarea>
                                @error('buyer_note') <span
                                    class="text-rose-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div class="items-center px-4 py-3 flex flex-row-reverse gap-2">
                                <button type="submit"
                                        class="px-4 py-2 bg-blue-500 text-white text-base font-medium rounded-lg w-full shadow-sm hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <span wire:loading.remove wire:target="saveComplaint">
                                        @lang('ui.submit')
                                    </span>
                                    <span wire:loading wire:target="saveComplaint">
                                        @lang('ui.please_wait')
                                    </span>
                                </button>
                                <button type="button"
                                        wire:click="$set('showComplaintModal', false)"
                                        class="px-4 py-2 bg-gray-300 text-gray-800 text-base font-medium rounded-lg w-full shadow-sm hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300 dark:bg-slate-600 dark:text-white">
                                    @lang('ui.cancel')
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if($showDescriptionModal)
        <div x-data="{ show: @entangle('showDescriptionModal').live }" x-show="show" x-cloak
             class="fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full z-50 flex items-center justify-center"
             @keydown.escape.window="show = false">

            <div @click.away="show = false"
                 class="relative mx-auto p-5 border w-full max-w-md shadow-lg rounded-2xl bg-white dark:bg-gray-800">
                <div class="mt-3 text-center">
                    <h3 class="text-lg leading-6 font-medium text-gray-800 dark:text-gray-100">
                        @lang('securePayment.buyer_description')
                    </h3>
                    <div class="mt-2 px-2 py-3">
                        <form wire:submit="saveDescription">
                            <div class="mb-4">
                                <label for="buyer_description"
                                       class="block text-right text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    @lang('securePayment.buyer_description')
                                    <span class="text-gray-500 text-xs font-normal">(@lang('ui.optional'))</span>
                                </label>
                                <textarea wire:model="buyer_description" id="buyer_description" rows="5"
                                          placeholder="@lang('securePayment.buyer_description_placeholder')"
                                          class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-slate-700 dark:border-slate-600 dark:text-gray-200 dark:placeholder-gray-400"></textarea>
                                @error('buyer_description') <span
                                    class="text-rose-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div class="items-center px-4 py-3 flex flex-row-reverse gap-2">
                                <button type="submit"
                                        class="px-4 py-2 bg-blue-500 text-white text-base font-medium rounded-lg w-full shadow-sm hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <span wire:loading.remove wire:target="saveDescription">
                                        @lang('ui.submit')
                                    </span>
                                    <span wire:loading wire:target="saveDescription">
                                        @lang('ui.please_wait')
                                    </span>
                                </button>
                                <button type="button"
                                        wire:click="closeDescriptionModal"
                                        class="px-4 py-2 bg-gray-300 text-gray-800 text-base font-medium rounded-lg w-full shadow-sm hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300 dark:bg-slate-600 dark:text-white">
                                    @lang('ui.cancel')
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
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
