<div class="min-h-screen">
    <div class="container mx-auto">
        <!-- Page Header -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-4 sm:p-6 mb-6 shadow-sm">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">

                <h1 class="text-xl sm:text-2xl font-bold text-gray-800 dark:text-white flex items-center gap-3">
                    <svg class="size-7 sm:size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path
                            d="M17 20C17 18.3431 14.7614 17 12 17C9.23858 17 7 18.3431 7 20M21 17.0004C21 15.7702 19.7659 14.7129 18 14.25M3 17.0004C3 15.7702 4.2341 14.7129 6 14.25M18 10.2361C18.6137 9.68679 19 8.8885 19 8C19 6.34315 17.6569 5 16 5C15.2316 5 14.5308 5.28885 14 5.76389M6 10.2361C5.38625 9.68679 5 8.8885 5 8C5 6.34315 6.34315 5 8 5C8.76835 5 9.46924 5.28885 10 5.76389M12 14C10.3431 14 9 12.6569 9 11C9 9.34315 10.3431 8 12 8C13.6569 8 15 9.34315 15 11C15 12.6569 13.6569 14 12 14Z"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>

                    @lang('user.created_users')

                    <span class="text-xs sm:text-sm font-normal text-gray-500 dark:text-gray-400">
                ({{ number_format($totalUsers) }} @lang('user.user'))
            </span>
                </h1>

                <a href="{{ route('dashboard') }}" wire:navigate
                   class="text-sm text-blue-600 hover:text-blue-700 dark:text-blue-400 flex items-center gap-2">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none">
                        <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2"
                              stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    @lang('user.back_to_dashboard')
                </a>

            </div>

            <!-- Search -->
            <div class="flex flex-col sm:flex-row gap-3 sm:gap-4">

                <div class="flex-1">
                    <input
                        type="text"
                        wire:model.live.debounce.300ms="search"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                        placeholder="@lang('user.search_by_name_phone_email')"
                    >
                </div>

                <a href="{{ route('marketer.create_user') }}" wire:navigate
                   class="w-full sm:w-auto justify-center px-6 py-2 bg-blue-500 hover:bg-blue-700 text-white rounded-lg transition-colors flex items-center gap-2">
                    <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 4v16m8-8H4"/>
                    </svg>

                    @lang('user.new_user')
                </a>

            </div>

        </div>


        <!-- Users List -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm overflow-hidden">

            @if($users->count() > 0)

                <!-- MOBILE VIEW (cards) -->
                <div class="md:hidden space-y-4 p-4">
                    @foreach($users as $index => $user)
                        <div class="border border-gray-200 dark:border-gray-700 rounded-xl p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center gap-2">
                                    <div
                                        class="w-10 h-10 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center">
                                <span class="text-blue-600 dark:text-blue-300 font-medium text-sm">
                                    {{ mb_substr($user->name, 0, 1) }}
                                </span>
                                    </div>
                                    <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ $user->name }}
                                    </div>
                                </div>

                                <span class="text-xs text-gray-500 dark:text-gray-400">
                            #{{ $users->firstItem() + $index }}
                        </span>
                            </div>

                            <div class="text-sm text-gray-700 dark:text-gray-300 mb-1">
                                <span class="font-medium">@lang('user.phone'):</span>
                                {{ $user->phone }}
                            </div>

                            <div class="text-sm text-gray-700 dark:text-gray-300 mb-1">
                                <span class="font-medium">@lang('forms.email'):</span>
                                {{ $user->email ?? '-' }}
                            </div>

                            <div class="text-sm text-gray-700 dark:text-gray-300 mb-1">
                                <span class="font-medium">@lang('user.registration_date'):</span>
                                {{ Verta($user->created_at)->format('Y/m/d') }}
                            </div>

                            <div>
                        <span
                            class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                            {{ $user->ads()->count() }} @lang('ads.ad')
                        </span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- DESKTOP TABLE -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full min-w-max">
                        <thead class="bg-gray-50 dark:bg-gray-800">
                        <tr>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                                #
                            </th>

                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-700"
                                wire:click="sortBy('name')">
                                <div class="flex items-center gap-2">
                                    @lang('user.full_name')
                                    @if($sortBy === 'name')
                                        <svg class="size-4 {{ $sortDirection === 'asc' ? '' : 'rotate-180' }}"
                                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M5 15l7-7 7 7"/>
                                        </svg>
                                    @endif
                                </div>
                            </th>

                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                                @lang('user.phone')
                            </th>

                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                                @lang('forms.email')
                            </th>

                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-700"
                                wire:click="sortBy('created_at')">
                                <div class="flex items-center gap-2">
                                    @lang('user.registration_date')
                                    @if($sortBy === 'created_at')
                                        <svg class="size-4 {{ $sortDirection === 'asc' ? '' : 'rotate-180' }}"
                                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M5 15l7-7 7 7"/>
                                        </svg>
                                    @endif
                                </div>
                            </th>

                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                                @lang('user.ads_count')
                            </th>
                        </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($users as $index => $user)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                    {{ $users->firstItem() + $index }}
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <div
                                            class="w-8 h-8 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center">
                                        <span class="text-blue-600 dark:text-blue-300 font-medium text-sm">
                                            {{ mb_substr($user->name, 0, 1) }}
                                        </span>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ $user->name }}
                                    </span>
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100" dir="ltr">
                                    {{ $user->phone }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                    {{ $user->email ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                    {{ Verta($user->created_at)->format('Y/m/d') }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                                <span
                                    class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                    {{ $user->ads()->count() }} @lang('ads.ad')
                                </span>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                    {{ $users->links() }}
                </div>

            @else
                <div class="p-12 text-center">
                    <svg class="size-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <p class="text-gray-500 dark:text-gray-400 text-lg mb-4">
                        @if($search)
                            @lang('user.no_users_found')
                        @else
                            @lang('user.no_users_created_yet')
                        @endif
                    </p>
                    @if(!$search)
                        <a href="{{ route('marketer.create_user') }}" wire:navigate
                           class="inline-flex items-center gap-2 px-6 py-3 bg-blue-500 hover:bg-blue-700 text-white rounded-lg transition-colors">
                            <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 4v16m8-8H4"/>
                            </svg>
                            @lang('user.create_first_user')
                        </a>
                    @endif
                </div>
            @endif
        </div>

        <!-- Stats Box -->
        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-white dark:bg-slate-900 rounded-xl p-4 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center">
                        <svg class="size-6 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">@lang('user.my_users')</p>
                        <p class="text-xl font-bold text-gray-900 dark:text-white">{{ number_format($totalUsers) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-xl p-4 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900 rounded-lg flex items-center justify-center">
                        <svg class="size-6 text-purple-600 dark:text-purple-300" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">@lang('user.registered_today')</p>
                        <p class="text-xl font-bold text-gray-900 dark:text-white">
                            @php
                                $todayUserIds = DB::table('users_extra_data')
                                    ->where('referer', auth()->user()->phone)
                                    ->pluck('user_id');
                                $todayCount = \App\Models\User::whereIn('id', $todayUserIds)
                                    ->whereDate('created_at', today())
                                    ->count();
                            @endphp
                            {{ $todayCount }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

