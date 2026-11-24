@extends('layout')
@section('dashboard_content')
    <div>
        <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
            @if(auth()->check() && auth()->user()->is_admin())
                <p class="text-center font-semibold mb-8">@lang('settings.licence_key_is_not_for_this_domain')</p>
                <svg class="size-24 mx-auto block" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path opacity="0.5"
                              d="M2 16C2 13.1716 2 11.7574 2.87868 10.8787C3.75736 10 5.17157 10 8 10H16C18.8284 10 20.2426 10 21.1213 10.8787C22 11.7574 22 13.1716 22 16C22 18.8284 22 20.2426 21.1213 21.1213C20.2426 22 18.8284 22 16 22H8C5.17157 22 3.75736 22 2.87868 21.1213C2 20.2426 2 18.8284 2 16Z"
                              fill="#ae1919"></path>
                        <path
                            d="M12.75 14C12.75 13.5858 12.4142 13.25 12 13.25C11.5858 13.25 11.25 13.5858 11.25 14V18C11.25 18.4142 11.5858 18.75 12 18.75C12.4142 18.75 12.75 18.4142 12.75 18V14Z"
                            fill="#ae1919"></path>
                        <path
                            d="M6.75 8C6.75 5.10051 9.10051 2.75 12 2.75C14.8995 2.75 17.25 5.10051 17.25 8V10.0036C17.8174 10.0089 18.3135 10.022 18.75 10.0546V8C18.75 4.27208 15.7279 1.25 12 1.25C8.27208 1.25 5.25 4.27208 5.25 8V10.0546C5.68651 10.022 6.18264 10.0089 6.75 10.0036V8Z"
                            fill="#ae1919"></path>
                    </g>
                </svg>
                <hr class="my-4">
                <h2 class="font-semibold">@lang('settings.license_access_blocked_title')</h2>

                <hr class="my-4">

                <p class="dark:bg-gray-800 bg-rose-100 p-4 rounded-lg text-sm text-rose-500 mb-2">
                    @lang('settings.license_for_different_domain')
                </p>

                <p class="dark:bg-gray-800 bg-green-100 p-4 rounded-lg text-sm text-green-500 mb-2 dark:text-green-400">
                    @lang('settings.trial_period_expired')
                </p>

                <hr class="my-4">

                <p class="text-neutral-500 text-sm mt-4">
                    @lang('ui.this_error_only_visible_to_admins') ،
                    @lang('settings.license_error_admin_note') .
                </p>
            @else
                <svg class="size-24 mx-auto block" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path opacity="0.5"
                              d="M12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22Z"
                              fill="#788ed9"></path>
                        <path
                            d="M12 17.75C12.4142 17.75 12.75 17.4142 12.75 17V11C12.75 10.5858 12.4142 10.25 12 10.25C11.5858 10.25 11.25 10.5858 11.25 11V17C11.25 17.4142 11.5858 17.75 12 17.75Z"
                            fill="#788ed9"></path>
                        <path
                            d="M12 7C12.5523 7 13 7.44772 13 8C13 8.55228 12.5523 9 12 9C11.4477 9 11 8.55228 11 8C11 7.44772 11.4477 7 12 7Z"
                            fill="#788ed9"></path>
                    </g>
                </svg>
                <h2 class="text-center mt-4 font-semibold">@lang('ui.500_error')</h2>
            @endif
        </div>
    </div>
@endsection