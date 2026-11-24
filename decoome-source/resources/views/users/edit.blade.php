@extends('layout')
@section('dashboard_content')
    <div class="container mx-auto flex flex-1 flex-col space-y-5">
        <!-- Header Section -->
        <div class="border-b border-slate-200 pb-5 dark:border-slate-800">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-balance text-2xl font-bold text-slate-900 dark:text-white">@lang('user.edit_user')</h1>
                    <p class="mt-1 text-pretty text-sm text-slate-600 dark:text-slate-400">@lang('user.manage_user_info_and_settings')</p>
                </div>
                <div class="flex items-center gap-4">
                    <div
                        class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-800 dark:bg-slate-900">
                        @if(!empty($user->photo))
                            <img
                                class="size-12 rounded-xl border border-slate-200 object-cover dark:border-slate-700"
                                src="/storage/{{ $user->photo }}"
                                alt="{{ $user->name }}">
                        @else
                            <div
                                class="flex size-12 items-center justify-center rounded-xl border border-slate-200 bg-slate-100 text-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                     stroke="currentColor">
                                    <circle cx="12" cy="7" r="4" stroke-width="1.5"></circle>
                                    <ellipse cx="12" cy="17" rx="7" ry="4" stroke-width="1.5"></ellipse>
                                </svg>
                            </div>
                        @endif
                        <div>
                            <h3 class="font-semibold text-slate-800 dark:text-white">{{ $user->name }}</h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400">{{ $user->phone }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Cards Section -->
        <div>
            <h2 class="mb-3 text-lg font-semibold text-slate-900 dark:text-white">@lang('user.quick_actions')</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <a wire:navigate href="{{ route('user_balance' , $user) }}"
                   class="group rounded-xl border border-slate-200 bg-white p-4 text-slate-700 shadow-sm transition-colors hover:border-blue-300 hover:bg-blue-100 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-blue-900 dark:hover:bg-slate-800">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex size-11 items-center justify-center rounded-lg bg-blue-100 text-blue-700 dark:bg-blue-950/50 dark:text-blue-300">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M19 12C19 12.5523 18.5523 13 18 13C17.4477 13 17 12.5523 17 12C17 11.4477 17.4477 11 18 11C18.5523 11 19 11.4477 19 12Z"
                                        fill="CurrentColor"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M9.94358 3.25H13.0564C14.8942 3.24998 16.3498 3.24997 17.489 3.40314C18.6614 3.56076 19.6104 3.89288 20.3588 4.64124C21.2831 5.56563 21.5777 6.80363 21.6847 8.41008C22.2619 8.6641 22.6978 9.2013 22.7458 9.88179C22.7501 9.94199 22.75 10.0069 22.75 10.067C22.75 10.0725 22.75 10.0779 22.75 10.0833V13.9167C22.75 13.9221 22.75 13.9275 22.75 13.933C22.75 13.9931 22.7501 14.058 22.7458 14.1182C22.6978 14.7987 22.2619 15.3359 21.6847 15.5899C21.5777 17.1964 21.2831 18.4344 20.3588 19.3588C19.6104 20.1071 18.6614 20.4392 17.489 20.5969C16.3498 20.75 14.8942 20.75 13.0564 20.75H9.94359C8.10583 20.75 6.65019 20.75 5.51098 20.5969C4.33856 20.4392 3.38961 20.1071 2.64124 19.3588C1.89288 18.6104 1.56076 17.6614 1.40314 16.489C1.24997 15.3498 1.24998 13.8942 1.25 12.0564V11.9436C1.24998 10.1058 1.24997 8.65019 1.40314 7.51098C1.56076 6.33856 1.89288 5.38961 2.64124 4.64124C3.38961 3.89288 4.33856 3.56076 5.51098 3.40314C6.65019 3.24997 8.10582 3.24998 9.94358 3.25ZM20.1679 15.75H18.2308C16.0856 15.75 14.25 14.1224 14.25 12C14.25 9.87756 16.0856 8.25 18.2308 8.25H20.1679C20.0541 6.90855 19.7966 6.20043 19.2981 5.7019C18.8749 5.27869 18.2952 5.02502 17.2892 4.88976C16.2615 4.75159 14.9068 4.75 13 4.75H10C8.09318 4.75 6.73851 4.75159 5.71085 4.88976C4.70476 5.02502 4.12511 5.27869 3.7019 5.7019C3.27869 6.12511 3.02502 6.70476 2.88976 7.71085C2.75159 8.73851 2.75 10.0932 2.75 12C2.75 13.9068 2.75159 15.2615 2.88976 16.2892C3.02502 17.2952 3.27869 17.8749 3.7019 18.2981C4.12511 18.7213 4.70476 18.975 5.71085 19.1102C6.73851 19.2484 8.09318 19.25 10 19.25H13C14.9068 19.25 16.2615 19.2484 17.2892 19.1102C18.2952 18.975 18.8749 18.7213 19.2981 18.2981C19.7966 17.7996 20.0541 17.0915 20.1679 15.75ZM20.9235 9.75023C20.9032 9.75001 20.8766 9.75 20.8333 9.75H18.2308C16.8074 9.75 15.75 10.8087 15.75 12C15.75 13.1913 16.8074 14.25 18.2308 14.25H20.8333C20.8766 14.25 20.9032 14.25 20.9235 14.2498C20.936 14.2496 20.9426 14.2495 20.9457 14.2493L20.9479 14.2492C21.1541 14.2367 21.2427 14.0976 21.2495 14.0139C21.2495 14.0139 21.2497 14.0076 21.2498 13.9986C21.25 13.9808 21.25 13.9572 21.25 13.9167V10.0833C21.25 10.0428 21.25 10.0192 21.2498 10.0014C21.2497 9.99238 21.2495 9.98609 21.2495 9.98609C21.2427 9.90242 21.1541 9.7633 20.9479 9.75076C20.9479 9.75076 20.943 9.75043 20.9235 9.75023ZM7 8.25C7.41421 8.25 7.75 8.58579 7.75 9V15C7.75 15.4142 7.41421 15.75 7 15.75C6.58579 15.75 6.25 15.4142 6.25 15V9C6.25 8.58579 6.58579 8.25 7 8.25Z"
                                          fill="CurrentColor"></path>
                                </g>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold">@lang('user.wallet_management')</h3>
                            <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">@lang('user.manage_balance_and_transactions')</p>
                        </div>
                    </div>
                </a>

                <a wire:navigate href="{{ route('logs') . '?q=' . $user->phone }}"
                   class="group rounded-xl border border-slate-200 bg-white p-4 text-slate-700 shadow-sm transition-colors hover:border-blue-300 hover:bg-blue-100 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-blue-900 dark:hover:bg-slate-800">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex size-11 items-center justify-center rounded-lg bg-blue-100 text-blue-700 dark:bg-blue-950/50 dark:text-blue-300">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                      d="M5.07868 5.06891C8.87402 1.27893 15.0437 1.31923 18.8622 5.13778C22.6824 8.95797 22.7211 15.1313 18.9262 18.9262C15.1312 22.7211 8.95793 22.6824 5.13774 18.8622C2.87389 16.5984 1.93904 13.5099 2.34047 10.5812C2.39672 10.1708 2.775 9.88377 3.18537 9.94002C3.59575 9.99627 3.88282 10.3745 3.82658 10.7849C3.4866 13.2652 4.27782 15.881 6.1984 17.8016C9.44288 21.0461 14.6664 21.0646 17.8655 17.8655C21.0646 14.6664 21.046 9.44292 17.8015 6.19844C14.5587 2.95561 9.33889 2.93539 6.13935 6.12957L6.88705 6.13333C7.30126 6.13541 7.63535 6.47288 7.63327 6.88709C7.63119 7.3013 7.29372 7.63539 6.87951 7.63331L4.33396 7.62052C3.92269 7.61845 3.58981 7.28556 3.58774 6.8743L3.57495 4.32874C3.57286 3.91454 3.90696 3.57707 4.32117 3.57498C4.73538 3.5729 5.07285 3.907 5.07493 4.32121L5.07868 5.06891Z"
                                      fill="CurrentColor"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold">@lang('user.view_activities')</h3>
                            <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">@lang('user.user_activity_history')</p>
                        </div>
                    </div>
                </a>

                <a wire:navigate href="{{ route('admin.ads.list') . '?user=' . $user->id }}"
                   class="group rounded-xl border border-slate-200 bg-white p-4 text-slate-700 shadow-sm transition-colors hover:border-blue-300 hover:bg-blue-100 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-blue-900 dark:hover:bg-slate-800">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex size-11 items-center justify-center rounded-lg bg-blue-100 text-blue-700 dark:bg-blue-950/50 dark:text-blue-300">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                 stroke="CurrentColor">
                                <path d="M7 8H21M7 12H21M7 16H21M3 8H3.01M3 12H3.01M3 16H3.01" stroke="CurrentColor"
                                      stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold">@lang('user.view_ads')</h3>
                            <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">@lang('user.user_ads_list')</p>
                        </div>
                    </div>
                </a>

                <a wire:navigate href="{{ route('edit_user_shop' ,['user' => $user]) }}"
                   class="group rounded-xl border border-slate-200 bg-white p-4 text-slate-700 shadow-sm transition-colors hover:border-blue-300 hover:bg-blue-100 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-blue-900 dark:hover:bg-slate-800">
                    <div class="flex items-center gap-3">
                        <div
                            class="flex size-11 items-center justify-center rounded-lg bg-blue-100 text-blue-700 dark:bg-blue-950/50 dark:text-blue-300">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M7.30681 1.24996C6.50585 1.24969 5.95624 1.24951 5.46776 1.38342C4.44215 1.66458 3.58414 2.36798 3.1073 3.31853C2.88019 3.77127 2.77258 4.31024 2.61576 5.0957L1.99616 8.19383C1.76456 9.35186 2.08191 10.4718 2.74977 11.3115L2.74977 14.0564C2.74975 15.8942 2.74974 17.3498 2.9029 18.489C3.06053 19.6614 3.39265 20.6104 4.14101 21.3587C4.88937 22.1071 5.83832 22.4392 7.01074 22.5969C8.14996 22.75 9.60559 22.75 11.4434 22.75H12.5562C14.3939 22.75 15.8496 22.75 16.9888 22.5969C18.1612 22.4392 19.1102 22.1071 19.8585 21.3587C20.6069 20.6104 20.939 19.6614 21.0966 18.489C21.2498 17.3498 21.2498 15.8942 21.2498 14.0564V11.3115C21.9176 10.4718 22.235 9.35187 22.0034 8.19383L21.3838 5.0957C21.227 4.31024 21.1194 3.77127 20.8923 3.31853C20.4154 2.36798 19.5574 1.66458 18.5318 1.38342C18.0433 1.24951 17.4937 1.24969 16.6927 1.24996H7.30681ZM18.2682 12.75C18.7971 12.75 19.2969 12.6435 19.7498 12.4524V14C19.7498 15.9068 19.7482 17.2615 19.61 18.2891C19.4747 19.2952 19.2211 19.8749 18.7979 20.2981C18.3747 20.7213 17.795 20.975 16.7889 21.1102C16.3434 21.1701 15.8365 21.2044 15.2498 21.2239V18.4678C15.2498 18.028 15.2498 17.6486 15.2216 17.3373C15.1917 17.0082 15.1257 16.6822 14.9483 16.375C14.7508 16.0329 14.4668 15.7489 14.1248 15.5514C13.8176 15.3741 13.4916 15.308 13.1624 15.2782C12.8511 15.25 12.4718 15.25 12.032 15.25H11.9675C11.5278 15.25 11.1484 15.25 10.8371 15.2782C10.5079 15.308 10.182 15.3741 9.87477 15.5514C9.53272 15.7489 9.24869 16.0329 9.05121 16.375C8.87384 16.6822 8.80778 17.0082 8.77795 17.3373C8.74973 17.6486 8.74975 18.028 8.74977 18.4678L8.74977 21.2239C8.16304 21.2044 7.6561 21.1701 7.21062 21.1102C6.20453 20.975 5.62488 20.7213 5.20167 20.2981C4.77846 19.8749 4.52479 19.2952 4.38953 18.2891C4.25136 17.2615 4.24977 15.9068 4.24977 14V12.4523C4.70264 12.6435 5.20244 12.75 5.73132 12.75C7.00523 12.75 8.14422 12.1216 8.83783 11.1458C9.54734 12.1139 10.6929 12.75 11.9996 12.75C13.3063 12.75 14.452 12.1138 15.1615 11.1455C15.8551 12.1215 16.9942 12.75 18.2682 12.75ZM10.2498 21.248C10.6382 21.2499 11.0539 21.25 11.4998 21.25H12.4998C12.9457 21.25 13.3614 21.2499 13.7498 21.248V18.5C13.7498 18.0189 13.749 17.7082 13.7277 17.4727C13.7073 17.2476 13.6729 17.1659 13.6493 17.125C13.5835 17.011 13.4888 16.9163 13.3748 16.8505C13.3339 16.8269 13.2522 16.7925 13.027 16.772C12.7916 16.7507 12.4809 16.75 11.9998 16.75C11.5187 16.75 11.208 16.7507 10.9725 16.772C10.7474 16.7925 10.6656 16.8269 10.6248 16.8505C10.5108 16.9163 10.4161 17.011 10.3502 17.125C10.3267 17.1659 10.2922 17.2476 10.2718 17.4727C10.2505 17.7082 10.2498 18.0189 10.2498 18.5V21.248ZM8.67082 2.74999H7.41748C6.46302 2.74999 6.13246 2.75654 5.86433 2.83005C5.24897 2.99874 4.73416 3.42078 4.44806 3.99112C4.3234 4.23962 4.25214 4.56248 4.06496 5.4984L3.46703 8.48801C3.18126 9.91687 4.27415 11.25 5.73132 11.25C6.91763 11.25 7.91094 10.3511 8.02898 9.17063L8.09757 8.48474L8.10155 8.44273L8.67082 2.74999ZM9.59103 8.62499L10.1785 2.74999H13.8208L14.405 8.59198C14.5473 10.0151 13.4298 11.25 11.9996 11.25C10.5804 11.25 9.46911 10.0341 9.59103 8.62499ZM18.1352 2.83005C17.8671 2.75654 17.5365 2.74999 16.5821 2.74999H15.3285L15.9706 9.17063C16.0886 10.3511 17.0819 11.25 18.2682 11.25C19.7254 11.25 20.8183 9.91687 20.5325 8.48801L19.9346 5.4984C19.7474 4.56248 19.6762 4.23962 19.5515 3.99112C19.2654 3.42078 18.7506 2.99874 18.1352 2.83005Z"
                                          fill="CurrentColor"></path>
                                </g>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold">@lang('user.shop')</h3>
                            <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">@lang('user.manage_user_shop')</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Edit Form Section -->
        <div
            class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-6">
            <div class="mb-6 border-b border-slate-100 pb-4 dark:border-slate-800">
                <h2 class="text-balance text-xl font-bold text-slate-900 dark:text-white">@lang('user.user_information')</h2>
                <p class="mt-1 text-pretty text-sm text-slate-600 dark:text-slate-400">@lang('user.edit_personal_info_and_settings')</p>
            </div>

            <form action="{{ route('users.update',['user' => $user->id]) }}" method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="space-y-5">
                    <!-- Full Name -->
                    <div class="form-control w-full">
                        <label class="label">
                            <span
                                class="label-text font-medium text-gray-700 dark:text-gray-300">@lang('user.full_name')</span>
                        </label>
                        <input name="name"
                               value="{{ $user->name }}"
                               type="text"
                               placeholder="@lang('user.full_name')"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:placeholder:text-slate-500"/>
                    </div>

                    <!-- Phone and National Code -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="form-control w-full">
                            <label class="label">
                                <span
                                    class="label-text font-medium text-gray-700 dark:text-gray-300">@lang('user.phone')</span>
                            </label>
                            <input name="phone"
                                   value="{{ $user->phone }}"
                                   type="text"
                                   placeholder="@lang('user.phone')"
                                   class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:placeholder:text-slate-500"/>
                        </div>

                        <div class="form-control w-full">
                            <label class="label">
                                <span
                                    class="label-text font-medium text-gray-700 dark:text-gray-300">@lang('user.national_code')</span>
                            </label>
                            <input name="national_code"
                                   value="{{ $user->national_code }}"
                                   type="text"
                                   placeholder="@lang('user.national_code')"
                                   class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:placeholder:text-slate-500"/>
                        </div>
                    </div>

                    <!-- Role and Verification Level -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="form-control w-full">
                            <label class="label">
                                <span
                                    class="label-text font-medium text-gray-700 dark:text-gray-300">@lang('user.role')</span>
                            </label>
                            <select name="role"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                @if(auth()->user()->role == 'superuser')
                                    <option @if($user->role == 'superuser') selected @endif value="superuser">
                                        @lang('user.superuser_role')
                                    </option>
                                    <option @if($user->role == 'admin') selected @endif value="admin">
                                        @lang('user.admin_role')
                                    </option>
                                @endif
                                <option @if($user->role == 'marketer') selected @endif value="marketer">
                                    @lang('user.marketer_role')
                                </option>
                                <option @if($user->role == 'verified') selected @endif value="verified">
                                    @lang('user.verified_role')
                                </option>
                                @if(\App\Helpers\Configs::get('DigitalFile_module', 0))
                                    <option @if($user->role == 'seller') selected @endif value="seller">
                                        @lang('user.seller_role')
                                    </option>
                                @endif
                                <option @if($user->role == 'user' || (!$user->role)) selected @endif value="user">
                                    @lang('user.user_role')
                                </option>
                                <option @if($user->role == 'blocked') selected @endif value="blocked">
                                    @lang('user.blocked_role')
                                </option>
                                @foreach($dynamicRoles as $role)
                                    @if(!in_array($role, ['superuser', 'admin', 'marketer', 'seller', 'verified', 'user', 'blocked']))
                                        <option @if($user->role == $role) selected @endif value="{{ $role }}">
                                            - {{ ucfirst($role) }} @lang('user.custom_role')
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                        @if(\App\Helpers\Configs::get('Shahkar_module'))
                            <div class="form-control w-full">
                                <label class="label">
                                    <span
                                        class="label-text font-medium text-gray-700 dark:text-gray-300">@lang('user.verification_level')</span>
                                </label>
                                <select name="verify_level"
                                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                    <option
                                        @if(!in_array($user->verify_level , ['basicVerified' , 'fullyVerified'])) selected
                                        @endif value="">
                                        @lang('user.not_verified')
                                    </option>
                                    <option @if($user->verify_level == 'basicVerified') selected
                                            @endif value="basicVerified">
                                        @lang('user.basic_verified')
                                    </option>
                                    <option @if($user->verify_level == 'fullyVerified') selected
                                            @endif value="fullyVerified">
                                        @lang('user.fully_verified')
                                    </option>
                                </select>
                            </div>
                        @endif
                    </div>

                    @if(\App\Helpers\Configs::get('Rewards_module', 0))
                        <div x-data="{ rewardModal: null }"
                             class="rounded-2xl border border-amber-200 bg-amber-50/60 p-5 dark:border-amber-500/30 dark:bg-amber-500/10">
                            <div class="mb-3">
                                <h3 class="font-semibold text-slate-800 dark:text-white">مدیریت امتیاز</h3>
                                <p class="text-sm text-slate-600 dark:text-slate-300">موجودی فعلی امتیاز کاربر</p>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-4">
                                <div
                                    class="text-3xl font-bold text-amber-600 dark:text-amber-300">{{ number_format((int) ($user->rewards ?? 0)) }}
                                    <span class="text-sm font-normal text-slate-500">امتیاز</span></div>
                                <div class="flex flex-wrap gap-2">
                                    <button type="button" @click="rewardModal = 'increase'"
                                            aria-label="باز کردن پنجره افزایش امتیاز"
                                            class="rounded-xl bg-emerald-600 px-4 py-2.5 font-medium text-white transition hover:bg-emerald-700">
                                        افزایش امتیاز
                                    </button>
                                    <button type="button" @click="rewardModal = 'decrease'"
                                            aria-label="باز کردن پنجره کاهش امتیاز"
                                            class="rounded-xl bg-rose-600 px-4 py-2.5 font-medium text-white transition hover:bg-rose-700">
                                        کاهش امتیاز
                                    </button>
                                </div>
                            </div>

                            <div x-cloak x-show="rewardModal" x-transition @keydown.escape.window="rewardModal = null"
                                 class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/50 p-4"
                                 role="dialog" aria-modal="true">
                                <div @click.outside="rewardModal = null"
                                     class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl dark:bg-slate-900">
                                    <div class="flex items-center justify-between gap-4">
                                        <h4 class="text-lg font-bold text-slate-900 dark:text-white"
                                            x-text="rewardModal === 'increase' ? 'افزایش امتیاز' : 'کاهش امتیاز'"></h4>
                                        <button type="button" @click="rewardModal = null"
                                                aria-label="بستن پنجره مدیریت امتیاز"
                                                class="text-2xl text-slate-400 hover:text-slate-700 dark:hover:text-white">
                                            &times;
                                        </button>
                                    </div>
                                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">موجودی
                                        فعلی: {{ number_format((int) ($user->rewards ?? 0)) }} امتیاز</p>
                                    <div class="mt-5">
                                        <label
                                            x-bind:for="rewardModal === 'increase' ? 'rewards_increase' : 'rewards_decrease'"
                                            class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">مقدار
                                            امتیاز</label>
                                        <input x-show="rewardModal === 'increase'" id="rewards_increase"
                                               name="rewards_increase" type="number" min="1" step="1" value=""
                                               aria-label="مقدار افزایش امتیاز کاربر"
                                               class="w-full rounded-xl border border-emerald-200 bg-white px-4 py-3 text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:border-emerald-500/30 dark:bg-slate-800 dark:text-white">
                                        <input x-show="rewardModal === 'decrease'" id="rewards_decrease"
                                               name="rewards_decrease" type="number" min="1" step="1" value=""
                                               aria-label="مقدار کاهش امتیاز کاربر"
                                               class="w-full rounded-xl border border-rose-200 bg-white px-4 py-3 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500 dark:border-rose-500/30 dark:bg-slate-800 dark:text-white">
                                    </div>
                                    <div class="mt-5 flex justify-end gap-2">
                                        <button type="button" @click="rewardModal = null"
                                                aria-label="انصراف از تغییر امتیاز"
                                                class="rounded-xl border border-slate-200 px-4 py-2.5 text-slate-600 dark:border-slate-700 dark:text-slate-300">
                                            انصراف
                                        </button>
                                        <button type="submit" @click="rewardModal = null" aria-label="ثبت تغییر امتیاز"
                                                class="rounded-xl bg-blue-600 px-4 py-2.5 font-medium text-white hover:bg-blue-700">
                                            ثبت تغییر
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Submit Button -->
                    <div class="flex flex-wrap justify-end gap-3 border-t border-slate-100 pt-5 dark:border-slate-800">
                        @if(\App\Helpers\Configs::get('Shahkar_module', 0) && $user->national_code && \Illuminate\Support\Facades\Schema::hasTable('shahkar_blocked_national_codes'))
                            @php
                                $isNationalCodeBlocked = \Illuminate\Support\Facades\DB::table('shahkar_blocked_national_codes')
                                    ->where('national_code', $user->national_code)
                                    ->exists();
                            @endphp
                            <button type="submit"
                                    form="toggle-national-code-block-form"
                                    aria-label="{{ $isNationalCodeBlocked ? __('shahkar.unblock_user_national_code') : __('shahkar.block_user_national_code') }}"
                                    class="rounded-xl border px-5 py-2.5 font-medium transition-colors {{ $isNationalCodeBlocked ? 'border-emerald-600 text-emerald-700 hover:bg-emerald-50 dark:text-emerald-400 dark:hover:bg-emerald-950/30' : 'border-red-600 text-rose-700 hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-950/30' }}">
                                {{ $isNationalCodeBlocked ? __('shahkar.unblock_national_code') : __('shahkar.block_national_code') }}
                            </button>
                        @endif
                        <button type="submit"
                                aria-label="@lang('user.save_changes')"
                                class="flex items-center gap-2 rounded-xl bg-blue-600 px-6 py-2.5 font-medium text-white shadow-sm transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M5 13l4 4L19 7"></path>
                            </svg>
                            @lang('user.save_changes')
                        </button>
                    </div>
                </div>
            </form>

            @if(\App\Helpers\Configs::get('Shahkar_module', 0) && $user->national_code && \Illuminate\Support\Facades\Schema::hasTable('shahkar_blocked_national_codes'))
                <form id="toggle-national-code-block-form"
                      action="{{ route('shahkar_toggle_national_code_block', ['user' => $user->id]) }}"
                      method="POST"
                      onsubmit="return confirm('{{ $isNationalCodeBlocked ? __('shahkar.unblock_confirmation') : __('shahkar.block_confirmation') }}')">
                    @csrf
                </form>
            @endif
        </div>

        <!-- Shahkar Documents Section -->
        @if(\App\Helpers\Configs::get('Shahkar_module' , 0))
            @push('scripts')
                <script
                    src="/assets/js/venobox.min.js"></script>
            @endpush

            @php
                $docs = \Illuminate\Support\Facades\DB::table('shahkar_documents')->where('user_id' , $user->id)->get();
            @endphp

            @if(count($docs))
                <div
                    class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-6">
                    <div class="mb-5 border-b border-slate-100 pb-4 dark:border-slate-800">
                        <h2 class="text-balance text-xl font-bold text-slate-900 dark:text-white">@lang('user.verification_documents')</h2>
                        <p class="mt-1 text-pretty text-sm text-slate-600 dark:text-slate-400">@lang('user.documents_submitted_by_user')</p>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach($docs as $doc)
                            @php
                                $signedImageUrl = URL::temporarySignedRoute(
                                    'shahkar_private_image',
                                    now()->addMinutes(30),
                                    ['id' => $doc->id]
                                );
                            @endphp
                            <a class="gallery-item group block" data-gall="{{ $user->id }}"
                               href="{{ $signedImageUrl }}">
                                <div
                                    class="relative overflow-hidden rounded-xl border border-slate-200 shadow-sm dark:border-slate-700">
                                    <img
                                        class="w-full h-32 object-cover group-hover:scale-105 transition-transform duration-300"
                                        src="data:image/jpeg;base64,{{base64_encode(\Illuminate\Support\Facades\Storage::disk('private')->get($doc->path))}}"
                                        wire:ignore>
                                    <div
                                        class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors duration-300 flex items-center justify-center">
                                        <svg
                                            class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                        </svg>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                @push('onload_scripts')
                    <script>
                        setTimeout(function () {
                            new VenoBox({
                                selector: '.gallery-item',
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
                @endpush
            @endif
        @endif

        @if(\App\Helpers\Configs::get('Shahkar_module'))
            @include('users.partials.shahkar-requests', ['user' => $user])
        @endif

        <!-- Login As User Section -->
        <div class="rounded-2xl border border-blue-200 bg-blue-50 p-5 dark:border-blue-900 dark:bg-blue-950/20 sm:p-6">
            <div class="flex items-start gap-4">
                <div
                    class="w-12 h-12 bg-blue-100 dark:bg-blue-900/50 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 class="text-xl font-semibold text-blue-900 dark:text-blue-100">@lang('user.login_as_user')</h3>
                    <p class="mt-1 text-pretty text-sm text-blue-700 dark:text-blue-300">@lang('user.login_as_user_warning')</p>
                    <form action="{{ route('admin.users.login-as', ['user' => $user->id]) }}" method="POST">
                        @csrf
                        <button type="submit"
                                aria-label="@lang('user.login_as_user')"
                                class="mt-4 flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 font-medium text-white transition-colors hover:bg-blue-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                            </svg>
                            @lang('user.login_as_user')
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Delete User Section -->
        <div class="rounded-2xl border border-red-200 bg-rose-50 p-5 dark:border-red-900 dark:bg-rose-950/20 sm:p-6">
            <div class="flex items-start gap-4">
                <div
                    class="w-12 h-12 bg-rose-100 dark:bg-rose-900/50 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-rose-600 dark:text-rose-400" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 class="text-xl font-semibold text-rose-900 dark:text-rose-100">@lang('user.delete_user')</h3>
                    <p class="mt-1 text-pretty text-sm text-rose-700 dark:text-rose-300">@lang('user.delete_user_warning')</p>
                    <form action="{{ route('users.update',['user' => $user->id]) }}" method="POST"
                          enctype="multipart/form-data"
                          onsubmit="return confirm('@lang('user.confirm_delete_user')')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                aria-label="@lang('user.delete_user')"
                                class="mt-4 flex items-center gap-2 rounded-xl bg-rose-600 px-5 py-2.5 font-medium text-white transition-colors hover:bg-rose-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            @lang('user.delete_user')
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
