@extends('layout')
@section('dashboard_content')
    <div class="container mx-auto">
        <div class="mb-3">
            <a href="{{ route('conversations') }}" wire:navigate
               class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium border rounded-xl bg-white text-slate-700 border-slate-200 dark:bg-slate-900 dark:text-slate-200 dark:border-slate-700">
                <svg class="w-4 h-4 rtl:rotate-180" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                          stroke-linejoin="round"/>
                </svg>
                <span>بازگشت به چت‌ها</span>
            </a>
        </div>

        <div
            class="p-4 mb-4 border shadow-sm md:p-5 rounded-2xl bg-white/95 dark:bg-slate-900/95 border-slate-200 dark:border-slate-700">
            <div class="flex items-center gap-3">
                <div
                    class="flex items-center justify-center w-12 h-12 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200">
                    <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M8.43056 3.44162C5.70602 4.04534 3.55805 6.13983 2.88539 8.84875C2.37154 10.9181 2.37154 13.0819 2.88539 15.1513C3.55805 17.8602 5.70601 19.9547 8.43056 20.5584L8.88443 20.659C10.9366 21.1137 13.0634 21.1137 15.1156 20.659L15.5694 20.5584C18.294 19.9547 20.442 17.8602 21.1146 15.1512C21.6285 13.0819 21.6285 10.9182 21.1146 8.84875C20.442 6.13984 18.294 4.04534 15.5694 3.44162L15.1156 3.34105C13.0634 2.88632 10.9366 2.88632 8.88443 3.34105L8.43056 3.44162ZM8.53466 9.81312C8.23813 9.60127 7.82605 9.66996 7.61424 9.96655C7.40244 10.2631 7.47112 10.6753 7.76765 10.8872L10.3382 12.7237C11.3323 13.4339 12.6678 13.4339 13.6619 12.7237L16.2324 10.8872C16.5289 10.6753 16.5976 10.2631 16.3858 9.96655C16.174 9.66996 15.7619 9.60127 15.4654 9.81312L12.8949 11.6496C12.3596 12.032 11.6405 12.032 11.1052 11.6496L8.53466 9.81312Z"
                              fill="currentColor"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-lg font-semibold text-slate-900 dark:text-white">@lang('messages.notifications')</h1>
                    <p class="text-xs text-slate-600 dark:text-slate-300">@lang('ui.notifications_deleted_after_60_days')</p>
                </div>
            </div>
        </div>

        <svg xmlns="http://www.w3.org/2000/svg" class="hidden">
            <symbol id="notif-icon-security" viewBox="0 0 24 24" fill="none">
                <path opacity="0.4"
                      d="M20.9099 11.12C20.9099 16.01 17.3599 20.59 12.5099 21.93C12.1799 22.02 11.8198 22.02 11.4898 21.93C6.63984 20.59 3.08984 16.01 3.08984 11.12V6.73006C3.08984 5.91006 3.70986 4.98007 4.47986 4.67007L10.0498 2.39007C11.2998 1.88007 12.7098 1.88007 13.9598 2.39007L19.5298 4.67007C20.2898 4.98007 20.9199 5.91006 20.9199 6.73006L20.9099 11.12Z"
                      fill="#858000"></path>
                <path
                    d="M14.5 10.5C14.5 9.12 13.38 8 12 8C10.62 8 9.5 9.12 9.5 10.5C9.5 11.62 10.24 12.55 11.25 12.87V15.5C11.25 15.91 11.59 16.25 12 16.25C12.41 16.25 12.75 15.91 12.75 15.5V12.87C13.76 12.55 14.5 11.62 14.5 10.5Z"
                    fill="#858000"></path>
            </symbol>
            <symbol id="notif-icon-confirm-ad" viewBox="0 0 24 24" fill="none">
                <path opacity="0.4"
                      d="M16.19 2H7.81C4.17 2 2 4.17 2 7.81V16.18C2 19.83 4.17 22 7.81 22H16.18C19.82 22 21.99 19.83 21.99 16.19V7.81C22 4.17 19.83 2 16.19 2Z"
                      fill="#0b932d"></path>
                <path
                    d="M10.5795 15.5801C10.3795 15.5801 10.1895 15.5001 10.0495 15.3601L7.21945 12.5301C6.92945 12.2401 6.92945 11.7601 7.21945 11.4701C7.50945 11.1801 7.98945 11.1801 8.27945 11.4701L10.5795 13.7701L15.7195 8.6301C16.0095 8.3401 16.4895 8.3401 16.7795 8.6301C17.0695 8.9201 17.0695 9.4001 16.7795 9.6901L11.1095 15.3601C10.9695 15.5001 10.7795 15.5801 10.5795 15.5801Z"
                    fill="#0b932d"></path>
            </symbol>
            <symbol id="notif-icon-reject-ad" viewBox="0 0 24 24" fill="none">
                <path opacity="0.5"
                      d="M12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22Z"
                      fill="#943838"></path>
                <path
                    d="M8.96967 8.96967C9.26256 8.67678 9.73744 8.67678 10.0303 8.96967L12 10.9394L13.9697 8.96969C14.2626 8.6768 14.7374 8.6768 15.0303 8.96969C15.3232 9.26258 15.3232 9.73746 15.0303 10.0303L13.0607 12L15.0303 13.9697C15.3232 14.2625 15.3232 14.7374 15.0303 15.0303C14.7374 15.3232 14.2625 15.3232 13.9696 15.0303L12 13.0607L10.0304 15.0303C9.73746 15.3232 9.26258 15.3232 8.96969 15.0303C8.6768 14.7374 8.6768 14.2626 8.96969 13.9697L10.9394 12L8.96967 10.0303C8.67678 9.73744 8.67678 9.26256 8.96967 8.96967Z"
                    fill="#943838"></path>
            </symbol>
            <symbol id="notif-icon-global" viewBox="0 0 24 24" fill="none">
                <path opacity="0.5"
                      d="M12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22Z"
                      fill="#007063"></path>
                <path
                    d="M12 17.75C12.4142 17.75 12.75 17.4142 12.75 17V11C12.75 10.5858 12.4142 10.25 12 10.25C11.5858 10.25 11.25 10.5858 11.25 11V17C11.25 17.4142 11.5858 17.75 12 17.75Z"
                    fill="#007063"></path>
                <path
                    d="M12 7C12.5523 7 13 7.44772 13 8C13 8.55228 12.5523 9 12 9C11.4477 9 11 8.55228 11 8C11 7.44772 11.4477 7 12 7Z"
                    fill="#007063"></path>
            </symbol>
            <symbol id="notif-icon-topup" viewBox="0 0 24 24" fill="none">
                <path opacity="0.4"
                      d="M22 9V15C22 18.5 20 20 17 20H8.45001C8.80001 19.41 9 18.73 9 18C9 15.79 7.21 14 5 14C3.8 14 2.73 14.53 2 15.36V9C2 5.5 4 4 7 4H17C20 4 22 5.5 22 9Z"
                      fill="#10b750"></path>
                <path
                    d="M12 14.5C13.3807 14.5 14.5 13.3807 14.5 12C14.5 10.6193 13.3807 9.5 12 9.5C10.6193 9.5 9.5 10.6193 9.5 12C9.5 13.3807 10.6193 14.5 12 14.5Z"
                    fill="#10b750"></path>
                <path
                    d="M18.5 14.75C18.09 14.75 17.75 14.41 17.75 14V10C17.75 9.59 18.09 9.25 18.5 9.25C18.91 9.25 19.25 9.59 19.25 10V14C19.25 14.41 18.91 14.75 18.5 14.75Z"
                    fill="#10b750"></path>
                <path
                    d="M5 14C2.79 14 1 15.79 1 18C1 18.75 1.20999 19.46 1.57999 20.06C2.26999 21.22 3.54 22 5 22C6.46 22 7.73001 21.22 8.42001 20.06C8.79001 19.46 9 18.75 9 18C9 15.79 7.21 14 5 14ZM6.97 17.67L4.84 19.64C4.7 19.77 4.50999 19.84 4.32999 19.84C4.13999 19.84 3.94999 19.77 3.79999 19.62L2.81 18.63C2.52 18.34 2.52 17.86 2.81 17.57C3.1 17.28 3.58 17.28 3.87 17.57L4.35001 18.05L5.95001 16.57C6.25001 16.29 6.73001 16.31 7.01001 16.61C7.29001 16.91 7.27 17.39 6.97 17.67Z"
                    fill="#10b750"></path>
            </symbol>
            <symbol id="notif-icon-topup-reject" viewBox="0 0 24 24" fill="none">
                <path d="M2 15.3V9C2 5.5 4 4 7 4H17C20 4 22 5.5 22 9V15C22 18.5 20 20 17 20H8.5" stroke="#bb0c0c"
                      stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                <path opacity="0.4"
                      d="M12 14.5C13.3807 14.5 14.5 13.3807 14.5 12C14.5 10.6193 13.3807 9.5 12 9.5C10.6193 9.5 9.5 10.6193 9.5 12C9.5 13.3807 10.6193 14.5 12 14.5Z"
                      stroke="#bb0c0c" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"
                      stroke-linejoin="round"></path>
                <path opacity="0.4" d="M18.5 9.5V14.5" stroke="#bb0c0c" stroke-width="1.5" stroke-miterlimit="10"
                      stroke-linecap="round" stroke-linejoin="round"></path>
                <path
                    d="M9 18C9 18.75 8.78998 19.46 8.41998 20.06C7.72998 21.22 6.46 22 5 22C3.54 22 2.27002 21.22 1.58002 20.06C1.21002 19.46 1 18.75 1 18C1 15.79 2.79 14 5 14C7.21 14 9 15.79 9 18Z"
                    stroke="#bb0c0c" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"
                    stroke-linejoin="round"></path>
                <path d="M6.06897 19.0402L3.95898 16.9302" stroke="#bb0c0c" stroke-width="1.5" stroke-miterlimit="10"
                      stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M6.03967 16.96L3.92969 19.0699" stroke="#bb0c0c" stroke-width="1.5" stroke-miterlimit="10"
                      stroke-linecap="round" stroke-linejoin="round"></path>
            </symbol>
            <symbol id="notif-icon-default" viewBox="0 0 24 24" fill="none">
                <path
                    d="M7 12C3 12 3 13.79 3 16V17C3 19.76 3 22 8 22H16C20 22 21 19.76 21 17V16C21 13.79 21 12 17 12C16 12 15.72 12.21 15.2 12.6L14.18 13.68C13 14.94 11 14.94 9.81 13.68L8.8 12.6C8.28 12.21 8 12 7 12Z"
                    stroke="#34ad68" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"
                    stroke-linejoin="round"></path>
                <path d="M19 12V6C19 3.79 19 2 15 2H9C5 2 5 3.79 5 6V12" stroke="#34ad68" stroke-width="1.5"
                      stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M10.55 9.22998H13.88" stroke="#34ad68" stroke-width="1.5" stroke-linecap="round"
                      stroke-linejoin="round"></path>
                <path d="M9.71997 6.22998H14.72" stroke="#34ad68" stroke-width="1.5" stroke-linecap="round"
                      stroke-linejoin="round"></path>
            </symbol>
        </svg>

        <div class="flex flex-col gap-3">
            @forelse($notifications as $notification)
                @php
                    $iconBySubject = [
                        'login' => 'notif-icon-security',
                        'security' => 'notif-icon-security',
                        'confirm_ad' => 'notif-icon-confirm-ad',
                        'reject_ad' => 'notif-icon-reject-ad',
                        'sterlex_global_notification' => 'notif-icon-global',
                        'topUP' => 'notif-icon-topup',
                        'topUP-reject' => 'notif-icon-topup-reject',
                    ];
                    $iconId = $iconBySubject[$notification->subject] ?? 'notif-icon-default';
                @endphp
                <article
                    class="p-4 border shadow-sm rounded-2xl bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-700">
                    <div class="flex flex-col gap-3 md:flex-row md:items-center">
                        <div class="flex-shrink-0 w-8 md:w-10 text-center">
                            <svg class="inline size-7 md:size-8" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <use href="#{{ $iconId }}"></use>
                            </svg>
                        </div>

                        <div class="flex-1 min-w-0">
                            <p class="text-sm leading-6 text-slate-700 dark:text-slate-200">{{ $notification->data }}</p>
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ Verta($notification->created_at)->formatDifference() }}</p>
                        </div>

                        @if($notification->link)
                            <a class="inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-medium text-blue-700 border border-blue-200 rounded-xl bg-blue-50 dark:bg-blue-900/30 dark:text-blue-300 dark:border-blue-800 hover:bg-blue-100 dark:hover:bg-blue-900/50 transition-colors"
                               href="{{ $notification->link }}" target="_blank" rel="noopener noreferrer">
                                <span>@lang('ui.view')</span>
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M14 5H19V10" stroke="currentColor" stroke-width="1.8"
                                          stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M10 14L19 5" stroke="currentColor" stroke-width="1.8"
                                          stroke-linecap="round" stroke-linejoin="round"/>
                                    <path
                                        d="M19 14V18C19 18.5304 18.7893 19.0391 18.4142 19.4142C18.0391 19.7893 17.5304 20 17 20H6C5.46957 20 4.96086 19.7893 4.58579 19.4142C4.21071 19.0391 4 18.5304 4 18V7C4 6.46957 4.21071 5.96086 4.58579 5.58579C4.96086 5.21071 5.46957 5 6 5H10"
                                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round"/>
                                </svg>
                            </a>
                        @endif
                    </div>
                </article>
            @empty
                <div
                    class="p-6 text-center border rounded-2xl bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-700">
                    <p class="text-sm text-slate-600 dark:text-slate-300">@lang('ui.no_data')</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
