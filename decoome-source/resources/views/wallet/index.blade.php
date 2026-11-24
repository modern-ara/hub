@extends('layout')
@section('dashboard_content')
    <div id="wallet"
         class="flex flex-col items-center align-middle p-4 lg:p-8 rounded-2xl text-blue-500 container mx-auto py-8 xl:py-12 text-2xl bg-white dark:bg-slate-900 shadow-md">
        <div class="flex flex-row items-center align-middle mb-4">
            <h2 class="text-xl md:text-4xl">{{ number_format($balance) }}</h2>
            <span class="ms-2">{{ \App\Helpers\Configs::getCurrency() }}</span>
        </div>

        @if($blocked_balance > 0)
            <span class="text-sm p-2 rounded-lg bg-slate-500/10 mt-4">
            مبلغ
            {{ number_format($blocked_balance) }}
                {{ \App\Helpers\Configs::getCurrency() }}
            از موجودی شما در حالت معامله می‌باشد
                </span>
        @endif

        @if($gift_balance)
            <span class="text-sm p-2 rounded-lg bg-slate-500/10 mt-4">
                <svg class="inline-block size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                     stroke="CurrentColor"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier"
                                                                                             stroke-linecap="round"
                                                                                             stroke-linejoin="round"></g><g
                        id="SVGRepo_iconCarrier"> <path
                            d="M12 8V21M12 8H7.5C6.83696 8 6.20107 7.73661 5.73223 7.26777C5.26339 6.79893 5 6.16304 5 5.5C5 4.83696 5.26339 4.20107 5.73223 3.73223C6.20107 3.26339 6.83696 3 7.5 3C11 3 12 8 12 8ZM12 8H16.5C17.163 8 17.7989 7.73661 18.2678 7.26777C18.7366 6.79893 19 6.16304 19 5.5C19 4.83696 18.7366 4.20107 18.2678 3.73223C17.7989 3.26339 17.163 3 16.5 3C13 3 12 8 12 8ZM3 14H21M6.2 21H17.8C18.9201 21 19.4802 21 19.908 20.782C20.2843 20.5903 20.5903 20.2843 20.782 19.908C21 19.4802 21 18.9201 21 17.8V11.2C21 10.0799 21 9.51984 20.782 9.09202C20.5903 8.71569 20.2843 8.40973 19.908 8.21799C19.4802 8 18.9201 8 17.8 8H6.2C5.0799 8 4.51984 8 4.09202 8.21799C3.71569 8.40973 3.40973 8.71569 3.21799 9.09202C3 9.51984 3 10.0799 3 11.2V17.8C3 18.9201 3 19.4802 3.21799 19.908C3.40973 20.2843 3.71569 20.5903 4.09202 20.782C4.51984 21 5.07989 21 6.2 21Z"
                            stroke="CurrentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"></path> </g></svg>
                @lang('wallet.gift_balance') :
                <span class="font-bold">
                    {{ number_format($gift_balance) }}
                    {{ \App\Helpers\Configs::getCurrency() }}
                </span>
            </span>
        @endif

        <div class="flex flex-col md:flex-row gap-2 container mx-auto text-sm mt-4">
            <a id="wallet_charge"
               href="{{ route('wallet_top_up') }}{{ request()->user ? '?user=' . request()->user : ''}}"
               wire:navigate
               class="group relative py-2 md:py-4 overflow-hidden bg-blue-500 text-white px-6 transition w-full text-center rounded-lg shadow-md block container mx-auto">
                <svg class="inline size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                     stroke="CurrentColor">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path d="M14.2617 15.4385H9.26172" stroke="CurrentColor" stroke-width="1.5"
                              stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M11.7617 12.998V17.998" stroke="CurrentColor" stroke-width="1.5"
                              stroke-miterlimit="10"
                              stroke-linecap="round" stroke-linejoin="round"></path>
                        <path
                            d="M12.66 2.51814L12.63 2.58814L9.72996 9.31814H6.87996C6.19996 9.31814 5.54996 9.45814 4.95996 9.70814L6.70996 5.52814L6.74996 5.42814L6.81996 5.26814C6.83996 5.20814 6.85996 5.14814 6.88996 5.09814C8.19996 2.06814 9.67996 1.37814 12.66 2.51814Z"
                            stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round"></path>
                        <path
                            d="M18.05 9.51807C17.6 9.37807 17.12 9.31807 16.64 9.31807H9.72998L12.63 2.58807L12.66 2.51807C12.81 2.56807 12.95 2.63807 13.1 2.69807L15.31 3.62807C16.54 4.13807 17.4 4.66807 17.92 5.30807C18.02 5.42807 18.1 5.53807 18.17 5.66807C18.26 5.80807 18.33 5.94807 18.37 6.09807C18.41 6.18807 18.44 6.27807 18.46 6.35807C18.73 7.19807 18.57 8.22807 18.05 9.51807Z"
                            stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round"></path>
                        <path
                            d="M21.5217 14.1984V16.1484C21.5217 16.3484 21.5117 16.5484 21.5017 16.7484C21.3117 20.2384 19.3617 21.9984 15.6617 21.9984H7.86172C7.62172 21.9984 7.38172 21.9784 7.15172 21.9484C3.97172 21.7384 2.27172 20.0384 2.06172 16.8584C2.03172 16.6284 2.01172 16.3884 2.01172 16.1484V14.1984C2.01172 12.1884 3.23172 10.4584 4.97172 9.70836C5.57172 9.45836 6.21172 9.31836 6.89172 9.31836H16.6517C17.1417 9.31836 17.6217 9.38836 18.0617 9.51836C20.0517 10.1284 21.5217 11.9884 21.5217 14.1984Z"
                            stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round"></path>
                        <path
                            d="M6.71 5.52808L4.96 9.70808C3.22 10.4581 2 12.1881 2 14.1981V11.2681C2 8.42808 4.02 6.05808 6.71 5.52808Z"
                            stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round"></path>
                        <path
                            d="M21.5186 11.2677V14.1977C21.5186 11.9977 20.0586 10.1277 18.0586 9.52766C18.5786 8.22766 18.7286 7.20766 18.4786 6.35766C18.4586 6.26766 18.4286 6.17766 18.3886 6.09766C20.2486 7.05766 21.5186 9.02766 21.5186 11.2677Z"
                            stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round"></path>
                    </g>
                </svg>
                <span class="font-medium">
                    @lang('wallet.wallet_top_up')
                </span>
                <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
                @if(\App\Helpers\Configs::get('wallet_charge_bonus_percentage' , 0))
                    <span
                        class="text-center text-sm bg-rose-600 text-white py-1 px-2  rounded-lg rotate-45 animate-pulse">
                        @lang('wallet.with_bonus', ['percent' => \App\Helpers\Configs::get('wallet_charge_bonus_percentage' , 0)])
                    </span>
                @endif
            </a>

            @if(\App\Helpers\Configs::get('allow_use_gift_card' , 0))
                <a id="wallet_charge"
                   href="{{ route('RedeemGiftcard') }}{{ request()->user ? '?user=' . request()->user : ''}}"
                   wire:navigate
                   class="group relative py-2 md:py-4 overflow-hidden bg-blue-500 text-white px-6 transition w-full text-center rounded-lg shadow-md block container mx-auto">
                    <svg class="inline size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                         stroke="CurrentColor">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path opacity="0.5"
                                  d="M3.17157 18.8284C4.34315 20 6.22876 20 10 20H12L15 19.9991C18.1143 19.99 19.7653 19.8915 20.8284 18.8284C22 17.6569 22 15.7712 22 12C22 8.22876 22 6.34315 20.8284 5.17157C19.7653 4.10848 18.1143 4.01004 15 4.00093L12 4H10C6.22876 4 4.34315 4 3.17157 5.17157C2 6.34315 2 8.22876 2 12C2 15.7712 2 17.6569 3.17157 18.8284Z"
                                  stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                            <path
                                d="M9 12C9 12.5523 8.55228 13 8 13C7.44772 13 7 12.5523 7 12C7 11.4477 7.44772 11 8 11C8.55228 11 9 11.4477 9 12Z"
                                fill="CurrentColor"></path>
                            <path
                                d="M13 12C13 12.5523 12.5523 13 12 13C11.4477 13 11 12.5523 11 12C11 11.4477 11.4477 11 12 11C12.5523 11 13 11.4477 13 12Z"
                                fill="CurrentColor"></path>
                            <path d="M15 2V22" stroke="CurrentColor" stroke-width="1.5" stroke-linecap="round"></path>
                        </g>
                    </svg>
                    <span class="font-medium">
                وارد کردن کد هدیه / شارژ
            </span>
                    <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
                </a>
            @endif
        </div>

    </div>
    <div class="mb-4"></div>

    <livewire:Payments.Transactions lazy="on-load"/>

@endsection