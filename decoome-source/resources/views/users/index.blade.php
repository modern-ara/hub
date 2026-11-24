@extends('layout')
@section('dashboard_content')
    <div class="flex flex-col flex-1 container mx-auto">
        <!-- Header Section -->
        <div class="mb-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-2">مدیریت کاربران</h1>
                    <p class="text-gray-600 dark:text-gray-400">مدیریت و نظارت بر کاربران سیستم</p>
                </div>
                <a href="{{ route('users.create') }}"
                   class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-3 rounded-xl font-medium transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5"
                   wire:navigate>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    ایجاد کاربر جدید
                </a>
            </div>

            <!-- Search Section -->
            <div class="relative">
                <form class="relative">
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input value="{{ request()->q ?? '' }}"
                           type="text"
                           name="q"
                           class="w-full pl-4 pr-10 py-4 bg-white dark:bg-slate-900 border border-gray-200 dark:border-gray-700 rounded-2xl text-gray-800 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 shadow-sm hover:shadow-md"
                           placeholder="جستجو بر اساس نام یا شماره تماس...">
                </form>
            </div>
        </div>

        <!-- Users Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach ($users as $user)
                <div
                    class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1 border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <!-- User Avatar and Basic Info -->
                    <div class="p-5">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="relative">
                                @if(!empty($user->photo))
                                    <img
                                        class="w-16 h-16 rounded-2xl object-cover border border-gray-200 dark:border-gray-700"
                                        src="/storage/{{ $user->photo }}"
                                        alt="{{ $user->name }}">
                                @else
                                    <div
                                        class="w-16 h-16 bg-gray-100 dark:bg-slate-800 rounded-2xl flex items-center justify-center text-slate-500 dark:text-slate-300 border border-gray-200 dark:border-gray-700">
                                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                                            <circle cx="12" cy="7" r="4" stroke-width="1.5"></circle>
                                            <ellipse cx="12" cy="17" rx="7" ry="4" stroke-width="1.5"></ellipse>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-1 truncate">{{ $user->name }}</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ $user->phone }}</p>
                            </div>
                        </div>

                        <!-- Role Badge -->
                        <div class="mb-5">
                            @php
                                $roleConfig = [
                                    'user' => ['label' => 'کاربر عادی', 'color' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200'],
                                    'verified' => ['label' => 'کاربر مورد اعتماد', 'color' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200'],
                                    'admin' => ['label' => 'مدیر آگهی', 'color' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200'],
                                    'marketer' => ['label' => 'بازاریاب', 'color' => 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200'],
                                    'seller' => ['label' => 'فروشنده', 'color' => 'bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200'],
                                    'superuser' => ['label' => 'مدیر کل', 'color' => 'bg-rose-100 text-rose-800 dark:bg-rose-900 dark:text-rose-200']
                                ];
                                $currentRole = $roleConfig[$user->role] ?? ['label' => $user->role, 'color' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200'];
                            @endphp
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $currentRole['color'] }}">
                                {{ $currentRole['label'] }}
                            </span>
                        </div>

                        <!-- Stats -->
                        <div class="grid grid-cols-2 gap-3 mb-5">
                            <a href="{{ route('admin.ads.list') . '?user=' . $user->id }}" wire:navigate
                               class="text-center p-3 bg-gray-50 dark:bg-gray-700 rounded-xl">
                                <div
                                    class="text-lg font-bold text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 transition-colors duration-200 cursor-pointer"
                                    wire:navigate>
                                    {{ $user->ads_count }}
                                </div>
                                <div class="text-xs text-gray-600 dark:text-gray-400">@lang('ads.ad')</div>
                            </a>
                            <div class="text-center p-3 bg-gray-50 dark:bg-gray-700 rounded-xl">
                                <div
                                    class="text-xs font-bold text-green-600 dark:text-green-400 break-words leading-tight">{{ Verta($user->created_at)->format('Y/m/d') }}</div>
                                <div class="text-xs text-gray-600 dark:text-gray-400 mt-1">تاریخ عضویت</div>
                            </div>
                        </div>

                        <!-- Wallet Balances -->
                        <div class="border-t border-gray-100 dark:border-gray-700 pt-4 mb-5">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="text-sm font-semibold text-gray-800 dark:text-white">کیف پول‌ها</h4>
                                <span class="text-xs text-gray-500 dark:text-gray-400">{{ \App\Helpers\Configs::getCurrency() }}</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                <div class="flex sm:flex-col sm:text-center items-center justify-between gap-2 p-3 bg-blue-50 dark:bg-blue-950/30 rounded-xl border border-blue-100 dark:border-blue-900/50">
                                    <div class="text-xs text-gray-600 dark:text-gray-400">@lang('wallet.wallet_balance')</div>
                                    <div class="text-base font-bold text-blue-600 dark:text-blue-400 tabular-nums">
                                        {{ number_format($user->wallet?->balance ?? 0) }}
                                    </div>
                                </div>
                                <div class="flex sm:flex-col sm:text-center items-center justify-between gap-2 p-3 bg-amber-50 dark:bg-amber-950/30 rounded-xl border border-amber-100 dark:border-amber-900/50">
                                    <div class="text-xs text-gray-600 dark:text-gray-400">@lang('wallet.gift_balance')</div>
                                    <div class="text-base font-bold text-amber-600 dark:text-amber-400 tabular-nums">
                                        {{ number_format($user->wallet?->gift_balance ?? 0) }}
                                    </div>
                                </div>
                                <div class="flex sm:flex-col sm:text-center items-center justify-between gap-2 p-3 bg-emerald-50 dark:bg-emerald-950/30 rounded-xl border border-emerald-100 dark:border-emerald-900/50">
                                    <div class="text-xs text-gray-600 dark:text-gray-400">@lang('wallet.income_balance')</div>
                                    <div class="text-base font-bold text-emerald-600 dark:text-emerald-400 tabular-nums">
                                        {{ number_format($user->wallet?->income_balance ?? 0) }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="w-full">
                            <a href="{{ route('users.edit', ['user' => $user->id]) }}"
                               class="w-full bg-blue-500 hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-sm font-medium transition-colors duration-200 flex items-center justify-center gap-2"
                               wire:navigate>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                ویرایش
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Empty State -->
        @if($users->count() == 0)
            <div class="text-center py-16">
                <div
                    class="w-24 h-24 bg-gray-100 dark:bg-slate-900 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-2">هیچ کاربری یافت نشد</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-6">در حال حاضر هیچ کاربری در سیستم وجود ندارد</p>
                <a href="{{ route('users.create') }}"
                   class="inline-flex items-center gap-2 bg-blue-500 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-medium transition-colors duration-200"
                   wire:navigate>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    ایجاد اولین کاربر
                </a>
            </div>
        @endif

        <!-- Pagination -->
        @if($users->hasPages())
            <div class="mt-8 flex justify-center">
                <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-lg p-4">
                    {{ $users->links() }}
                </div>
            </div>
        @endif
    </div>
@endsection
