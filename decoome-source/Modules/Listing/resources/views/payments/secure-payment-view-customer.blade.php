<div class="rounded-2xl bg-white p-4 dark:bg-slate-900 container mx-auto text-sm">
    @push('scripts')
        <script
            src="/assets/js/lottie-player.js"></script>
    @endpush
    <h2 class="text-center bg-slate-200 dark:bg-slate-700 p-2 rounded-lg text-sm mb-4 block">
        @lang('securePayment.secure_payment_title')
        <span class="font-semibold text-blue-500">" {{ $ad->title }} "</span>
    </h2>

    @if(\App\Helpers\Configs::get('use_cdn_for_assets' , 0))
        <lottie-player
            class="max-w-full mx-auto my-8"
            autoplay
            mode="once"
            speed="1"
            src="https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/animations/SafeAndSecure.json"
            style="width: 16rem"
        >
        </lottie-player>
    @else
        <lottie-player
            class="max-w-full mx-auto my-8"
            autoplay
            mode="once"
            speed="1"
            src="/assets/animations/SafeAndSecure.json"
            style="width: 16rem"
        >
        </lottie-player>
    @endif

    <div class="mt-2 p-2 rounded-lg font-medium text-green-500 bg-green-500/10">
        @lang('securePayment.payment_escrow_period')
        {{ \App\Helpers\Configs::get('secure_payment_service_or_goods_due' , 7) }}
        @lang('securePayment.days_escrow_period')
        @lang('securePayment.report_problem_during_period')
        @lang('securePayment.register_problem')
    </div>

    <div class="mt-2 font-medium text-center gap-2 flex flex-col md:flex-row">
        @if(\App\Helpers\Configs::get('Chat_feature' , 0))
            <a class="bg-blue-500/20 block p-2 text-blue-500 w-full py-4 rounded-lg"
               href="{{ route('ad_conversation', ['ad' => $ad]) }}" wire:navigate>
                <svg class="size-5 me-2 inline-block" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg"
                     stroke="CurrentColor">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path
                            d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 13.5997 2.37562 15.1116 3.04346 16.4525C3.22094 16.8088 3.28001 17.2161 3.17712 17.6006L2.58151 19.8267C2.32295 20.793 3.20701 21.677 4.17335 21.4185L6.39939 20.8229C6.78393 20.72 7.19121 20.7791 7.54753 20.9565C8.88837 21.6244 10.4003 22 12 22Z"
                            stroke="CurrentColor" stroke-width="1.5"></path>
                        <path d="M8 10.5H16" stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                        <path d="M8 14H13.5" stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                    </g>
                </svg>
                @lang('messages.online_chat')
            </a>
        @endif

        <a class="bg-blue-500/20 block p-2 text-blue-500 w-full py-4 rounded-lg"
           href="{{ route('my_secure_payments') }}" wire:navigate>
            <svg class="size-5 me-2 inline-block" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                 fill="CurrentColor">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <g>
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path fill-rule="nonzero"
                              d="M11 2l7.298 2.28a1 1 0 0 1 .702.955V7h2a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1l-3.22.001c-.387.51-.857.96-1.4 1.33L11 22l-5.38-3.668A6 6 0 0 1 3 13.374V5.235a1 1 0 0 1 .702-.954L11 2zm0 2.094L5 5.97v7.404a4 4 0 0 0 1.558 3.169l.189.136L11 19.58 14.782 17H10a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1h7V5.97l-6-1.876zM11 12v3h9v-3h-9zm0-2h9V9h-9v1z"></path>
                    </g>
                </g>
            </svg>
            @lang('securePayment.my_secure_transactions')
        </a>

    </div>
</div>
