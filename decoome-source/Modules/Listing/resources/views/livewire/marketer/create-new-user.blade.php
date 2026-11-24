<div class="min-h-screen">
    <div class="container mx-auto px-4 py-6">
        <!-- Page Header -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 mb-6 shadow-sm">
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white flex items-center gap-3">
                    <svg class="size-8" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                         stroke="currentColor">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path
                                d="M15 12C15 13.6569 13.6569 15 12 15C10.3431 15 9 13.6569 9 12C9 10.3431 10.3431 9 12 9C13.6569 9 15 10.3431 15 12Z"
                                stroke="currentColor" stroke-width="1.5"></path>
                            <path d="M12 9V5M12 15V19M9 12H5M15 12H19"
                                  stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                            <path
                                d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"
                                stroke="currentColor" stroke-width="1.5"></path>
                        </g>
                    </svg>
                    @lang('user.create_new_user')
                </h1>
                <a href="{{ route('dashboard') }}" wire:navigate
                   class="text-sm text-blue-600 hover:text-blue-700 dark:text-blue-400 flex items-center gap-2">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                    @lang('user.back_to_dashboard')
                </a>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if($successMessage)
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative"
                 role="alert">
                <div class="flex items-center gap-3">
                    <svg class="size-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ $successMessage }}</span>
                </div>
            </div>
        @endif

        @if($errorMessage)
            <div class="mb-6 bg-rose-100 border border-red-400 text-rose-700 px-4 py-3 rounded-lg relative" role="alert">
                <div class="flex items-center gap-3">
                    <svg class="size-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ $errorMessage }}</span>
                </div>
            </div>
        @endif

        <!-- Create User Form -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-sm">
            <form wire:submit.prevent="createUser">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            @lang('user.full_name') <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" wire:model="name"
                               class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white @error('name') border-red-500 @enderror"
                               placeholder="@lang('auth.login_page.full_name_label')">
                        @error('name')
                        <p class="mt-1 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            @lang('user.phone') <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" wire:model="phone" dir="ltr"
                               class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white @error('phone') border-red-500 @enderror"
                               placeholder="09123456789" maxlength="11">
                        @error('phone')
                        <p class="mt-1 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="mt-6 flex items-center justify-between gap-4">
                    <a href="{{ route('marketer.my_users') }}" wire:navigate
                       class="px-6 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors flex items-center gap-2">
                        <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        @lang('user.view_users')
                    </a>
                    <button type="submit"
                            class="px-6 py-2 bg-blue-500 hover:bg-blue-700 text-white rounded-lg transition-colors flex items-center gap-2">
                        <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        @lang('user.create_user')
                    </button>
                </div>
            </form>
        </div>

        <!-- Info Box -->
        <div class="mt-6 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
            <div class="flex gap-3">
                <svg class="size-6 text-blue-600 dark:text-blue-400 flex-shrink-0" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="text-sm text-blue-800 dark:text-blue-200">
                    <p class="font-medium mb-1">@lang('ui.important_notes'):</p>
                    <ul class="list-disc list-inside space-y-1">
                        <li>@lang('user.users_in_referrals')</li>
                        <li>@lang('user.phone_must_be_unique')</li>
                        <li>@lang('user.phone_format_11_digits')</li>
                        <li>@lang('user.password_auto_generated')</li>
                        <li>@lang('user.user_created_as_regular')</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

