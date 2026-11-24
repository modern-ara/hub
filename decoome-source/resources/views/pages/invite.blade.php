@extends('layout')

@section('dashboard_content')
    @php
        $inviteUrl = route('login', ['ref' => $referral_code]);
        $invitedCount = $invitedUsers->count();
    @endphp

    <div class="container mx-auto">
        <div class="mx-auto">
            <div
                class="overflow-hidden border border-slate-200 bg-white shadow-[0_20px_50px_-30px_rgba(15,23,42,0.35)] rounded-3xl dark:border-slate-800 dark:bg-slate-900">
                <div class="px-5 py-6 sm:px-8 sm:py-8">
                    <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                        <div class="max-w-2xl">
                            <div
                                class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                @lang('ui.invite')
                            </div>

                            <h1 class="mt-4 text-md font-bold tracking-tight text-slate-900 dark:text-white">
                                @lang('ui.copy_invite_link')
                            </h1>

                            <p class="mt-3 text-sm leading-7 text-slate-600 sm:text-base dark:text-slate-400">
                                @lang('ui.earn_points_with_invites')
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3 lg:w-[28rem]">
                            <div
                                class="rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-800/70">
                                <div
                                    class="text-xs font-medium text-slate-500 dark:text-slate-400">
                                    کد دعوت شما
                                </div>
                                <div
                                    class="mt-2 text-lg font-medium text-slate-900 dark:text-white">{{ $referral_code }}</div>
                            </div>
                            <div
                                class="rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-800/70">
                                <div
                                    class="text-xs font-medium text-slate-500 dark:text-slate-400">@lang('user.invited_users')</div>
                                <div
                                    class="mt-2 text-lg font-medium text-slate-900 dark:text-white">{{ number_format($invitedCount) }}</div>
                            </div>
                            <div
                                class="rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-800/70">
                                <div class="text-xs font-medium text-slate-500 dark:text-slate-400">وضعیت لینک</div>
                                <div class="mt-2 text-lg font-medium text-emerald-600 dark:text-emerald-400">فعال
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 grid grid-cols-1 gap-4 lg:grid-cols-[1.15fr_0.85fr]">
                        <div
                            class="rounded-3xl border border-slate-200 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-800/60">
                            <div class="flex items-start gap-4">
                                <div
                                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-slate-200 bg-white text-blue-600 shadow-sm dark:border-slate-700 dark:bg-slate-900 dark:text-blue-400">
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M7.5 8.5C7.5 5.46243 9.96243 3 13 3C16.0376 3 18.5 5.46243 18.5 8.5C18.5 11.5376 16.0376 14 13 14C9.96243 14 7.5 11.5376 7.5 8.5Z"
                                            stroke="currentColor" stroke-width="1.5"/>
                                        <path d="M13 13.5C9.13401 13.5 5.5 15.367 5.5 18.3V20.5" stroke="currentColor"
                                              stroke-width="1.5" stroke-linecap="round"/>
                                        <path d="M17.5 16.5V22" stroke="currentColor" stroke-width="1.5"
                                              stroke-linecap="round"/>
                                        <path d="M14.75 19.25H20.25" stroke="currentColor" stroke-width="1.5"
                                              stroke-linecap="round"/>
                                    </svg>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <label for="invite-link"
                                           class="block text-sm font-medium text-slate-900 dark:text-white">
                                        @lang('ui.copy_invite_link_button')
                                    </label>
                                    <p class="mt-1 text-sm leading-6 text-slate-600 dark:text-slate-400">
                                        @lang('ui.invite_progress_dashboard')
                                    </p>

                                    <div class="mt-4 flex flex-col gap-3 sm:flex-row">
                                        <input type="text" id="invite-link" readonly
                                               class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200"
                                               value="{{ $inviteUrl }}">

                                        <button id="copy-button" type="button" onclick="copyInviteLink()"
                                                class="inline-flex shrink-0 items-center justify-center gap-2 rounded-2xl bg-slate-900 px-5 py-3 text-sm font-medium text-white transition hover:bg-slate-700 focus:outline-none focus:ring-4 focus:ring-slate-900/15 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-200">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                 xmlns="http://www.w3.org/2000/svg">
                                                <path d="M9 12H15" stroke="currentColor" stroke-width="1.6"
                                                      stroke-linecap="round"/>
                                                <path d="M9 16H13" stroke="currentColor" stroke-width="1.6"
                                                      stroke-linecap="round"/>
                                                <path
                                                    d="M7 3.5H14L19 8.5V20.5C19 21.3284 18.3284 22 17.5 22H7.5C6.67157 22 6 21.3284 6 20.5V5C6 4.17157 6.67157 3.5 7.5 3.5H7Z"
                                                    stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                                            </svg>
                                            <span id="button-text">@lang('ui.copy_invite_link_button')</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div
                            class="rounded-3xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                            <div class="flex items-start gap-4">
                                <div
                                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-emerald-200 bg-emerald-50 text-emerald-600 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-400">
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path d="M9.5 11.5L11.5 13.5L15 10" stroke="currentColor" stroke-width="1.7"
                                              stroke-linecap="round" stroke-linejoin="round"/>
                                        <path
                                            d="M7.5 3.5H16.5C17.6046 3.5 18.5 4.39543 18.5 5.5V18.5C18.5 19.6046 17.6046 20.5 16.5 20.5H7.5C6.39543 20.5 5.5 19.6046 5.5 18.5V5.5C5.5 4.39543 6.39543 3.5 7.5 3.5Z"
                                            stroke="currentColor" stroke-width="1.5"/>
                                    </svg>
                                </div>

                                <div>
                                    <h2 class="text-sm font-medium text-slate-900 dark:text-white">
                                        @lang('ui.invited_users_warning')
                                    </h2>
                                    <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-400">
                                        این صفحه تعداد کاربران معرفی‌شده را نمایش می‌دهد و لینک دعوت شما را همیشه در
                                        دسترس نگه می‌دارد.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div
                class="mt-6 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-[0_20px_50px_-35px_rgba(15,23,42,0.28)] dark:border-slate-800 dark:bg-slate-900">
                <div
                    class="flex items-center justify-between gap-3 border-b border-slate-200 px-5 py-4 dark:border-slate-800 sm:px-6">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">@lang('user.invited_users')</h2>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ number_format($invitedCount) }} @lang('user.invited_users')</p>
                    </div>
                </div>

                <div class="p-5 sm:p-6">
                    @if($invitedCount > 0)
                        <div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800">
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead class="bg-slate-50 dark:bg-slate-800/80">
                                    <tr>
                                        <th class="px-5 py-4 text-right text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                            #
                                        </th>
                                        <th class="px-5 py-4 text-right text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                            @lang('user.full_name')
                                        </th>
                                        <th class="px-5 py-4 text-right text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                            @lang('user.phone')
                                        </th>
                                        <th class="px-5 py-4 text-right text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                            @lang('ui.created_at')
                                        </th>
                                    </tr>
                                    </thead>
                                    <tbody
                                        class="divide-y divide-slate-200 bg-white dark:divide-slate-800 dark:bg-slate-900">
                                    @foreach($invitedUsers as $index => $user)
                                        <tr class="transition-colors hover:bg-slate-50 dark:hover:bg-slate-800/60">
                                            <td class="px-5 py-4 text-sm font-medium text-slate-500 dark:text-slate-400">
                                                {{ $index + 1 }}
                                            </td>
                                            <td class="px-5 py-4 text-sm font-medium text-slate-900 dark:text-white">
                                                <div class="flex items-center gap-3">
                                                    <div
                                                        class="flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-slate-100 text-xs font-bold text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                                        {{ mb_substr($user->name, 0, 1) }}
                                                    </div>
                                                    <span class="truncate">{{ $user->name }}</span>
                                                </div>
                                            </td>
                                            <td class="px-5 py-4 text-sm text-slate-600 dark:text-slate-300">
                                                @php
                                                    $phone = (string) $user->phone;
                                                    if (strlen($phone) >= 7) {
                                                        $phone = substr($phone, 0, 3) . '***' . substr($phone, -3);
                                                    }
                                                @endphp
                                                <span
                                                    class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-medium tracking-wide text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                                        {{ $phone }}
                                                    </span>
                                            </td>
                                            <td class="px-5 py-4 text-sm text-slate-600 dark:text-slate-300">
                                                @formatDateHuman($user->created_at)
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @else
                        <div
                            class="rounded-3xl border border-dashed border-slate-200 bg-slate-50 px-6 py-12 text-center dark:border-slate-700 dark:bg-slate-800/40">
                            <div
                                class="mx-auto flex h-14 w-14 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 shadow-sm dark:border-slate-700 dark:bg-slate-900 dark:text-slate-400">
                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M12 14C15.3137 14 18 11.3137 18 8C18 4.68629 15.3137 2 12 2C8.68629 2 6 4.68629 6 8C6 11.3137 8.68629 14 12 14Z"
                                        stroke="currentColor" stroke-width="1.5"/>
                                    <path d="M4 22C4 18.6863 7.58172 16 12 16C16.4183 16 20 18.6863 20 22"
                                          stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                </svg>
                            </div>
                            <h3 class="mt-4 text-base font-medium text-slate-900 dark:text-white">@lang('ui.no_result')</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400">
                                هنوز کسی با لینک شما ثبت‌نام نکرده است. لینک دعوت را برای دوستان‌تان ارسال کنید.
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="h-12"></div>
    </div>

    <script>
        function copyInviteLink() {
            const copyText = document.getElementById('invite-link');
            const copyButton = document.getElementById('copy-button');
            const buttonText = document.getElementById('button-text');
            const originalText = buttonText.innerText;

            const resetButton = function () {
                buttonText.innerText = originalText;
                copyButton.disabled = false;
                copyButton.classList.remove('opacity-80', 'cursor-not-allowed');
            };

            const onSuccess = function () {
                buttonText.innerText = "@lang('ui.copied')";
                copyButton.disabled = true;
                copyButton.classList.add('opacity-80', 'cursor-not-allowed');
                setTimeout(resetButton, 1800);
            };

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(copyText.value)
                    .then(onSuccess)
                    .catch(() => fallbackCopy(copyText, onSuccess));
                return;
            }

            fallbackCopy(copyText, onSuccess);
        }

        function fallbackCopy(copyText, onSuccess) {
            copyText.focus();
            copyText.select();
            copyText.setSelectionRange(0, 99999);

            try {
                document.execCommand('copy');
                onSuccess();
            } catch (err) {
                alert("@lang('ui.copy_error')");
            }
        }
    </script>
@endsection
