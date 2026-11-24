@extends('layout')
@section('dashboard_content')
    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto overflow-hidden">

        <div class="mx-auto mt-2 hidden w-full overflow-x-auto rounded-lg text-right font-medium md:block">
            <table
                class="w-full min-w-[900px] border-2 border-gray-300 text-sm text-neutral-700 dark:border-gray-600 dark:text-neutral-100">
                <thead>

                <tr class="bg-gray-100 dark:bg-gray-700 font-medium rounded-t-2xl">
                    <th class="whitespace-nowrap border-4 border-gray-300 px-4 py-2 dark:border-gray-600">عنوان</th>
                    <th class="whitespace-nowrap border-4 border-gray-300 px-4 py-2 dark:border-gray-600">مبلغ</th>
                    <th class="whitespace-nowrap border-4 border-gray-300 px-4 py-2 dark:border-gray-600">کد</th>
                    <th class="whitespace-nowrap border-4 border-gray-300 px-4 py-2 dark:border-gray-600">استفاده شده توسط</th>
                    <th class="whitespace-nowrap border-4 border-gray-300 px-4 py-2 dark:border-gray-600">ظرفیت باقی مانده</th>
                    <th class="whitespace-nowrap border-4 border-gray-300 px-4 py-2 dark:border-gray-600">تاریخ انقضا</th>
                </tr>
                </thead>
                <tbody>

                @foreach($giftCards as $card)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        <td class="max-w-56 break-words border-4 border-gray-300 px-4 py-2 dark:border-gray-600">
                            {{ $card->title }}
                        </td>
                        <td class="whitespace-nowrap border-4 border-gray-300 px-4 py-2 dark:border-gray-600">
                            {{ number_format($card->amount) }}
                        </td>
                        <td class="break-all border-4 border-gray-300 px-4 py-2 text-left dark:border-gray-600">
                            {{ $card->code }}
                        </td>
                        <td class="border-4 border-gray-300 px-4 py-2 text-left dark:border-gray-600">
                            @if($card->usedBy)
                                @foreach(json_decode($card->usedBy , true) as $phone)
                                    @if($loop->index != 0)
                                        <br>
                                    @endif
                                    {{ $phone }}
                                @endforeach
                            @endif
                        </td>
                        <td class="whitespace-nowrap border-4 border-gray-300 px-4 py-2 text-left dark:border-gray-600">
                            {{ $card->limit}}
                        </td>
                        <td class="whitespace-nowrap border-4 border-gray-300 px-4 py-2 text-left dark:border-gray-600">
                            @if(app()->getLocale() == 'fa')
                                {{ Verta($card->expiry_date) }}
                            @endif
                        </td>
                    </tr>
                @endforeach


                </tbody>
            </table>
        </div>

        <div class="mt-2 space-y-3 md:hidden">
            @foreach($giftCards as $card)
                <article class="overflow-hidden rounded-xl border border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-800">
                    <div class="border-b border-slate-200 px-3 py-3 dark:border-slate-700">
                        <p class="text-xs text-slate-500 dark:text-slate-400">عنوان</p>
                        <p class="mt-1 break-words text-sm font-semibold text-slate-800 dark:text-slate-100">
                            {{ $card->title }}
                        </p>
                    </div>

                    <dl class="divide-y divide-slate-200 text-sm dark:divide-slate-700">
                        <div class="flex items-start justify-between gap-4 px-3 py-3">
                            <dt class="shrink-0 text-xs text-slate-500 dark:text-slate-400">مبلغ</dt>
                            <dd class="text-left font-medium text-slate-800 dark:text-slate-100">
                                {{ number_format($card->amount) }}
                            </dd>
                        </div>
                        <div class="flex items-start justify-between gap-4 px-3 py-3">
                            <dt class="shrink-0 text-xs text-slate-500 dark:text-slate-400">کد</dt>
                            <dd class="min-w-0 break-all text-left font-medium text-slate-800 dark:text-slate-100" dir="ltr">
                                {{ $card->code }}
                            </dd>
                        </div>
                        <div class="flex items-start justify-between gap-4 px-3 py-3">
                            <dt class="shrink-0 text-xs text-slate-500 dark:text-slate-400">استفاده شده توسط</dt>
                            <dd class="min-w-0 break-all text-left text-slate-800 dark:text-slate-100" dir="ltr">
                                @if($card->usedBy)
                                    @foreach(json_decode($card->usedBy , true) as $phone)
                                        @if($loop->index != 0)
                                            <br>
                                        @endif
                                        {{ $phone }}
                                    @endforeach
                                @else
                                    -
                                @endif
                            </dd>
                        </div>
                        <div class="flex items-start justify-between gap-4 px-3 py-3">
                            <dt class="shrink-0 text-xs text-slate-500 dark:text-slate-400">ظرفیت باقی مانده</dt>
                            <dd class="text-left font-medium text-slate-800 dark:text-slate-100">
                                {{ $card->limit }}
                            </dd>
                        </div>
                        <div class="flex items-start justify-between gap-4 px-3 py-3">
                            <dt class="shrink-0 text-xs text-slate-500 dark:text-slate-400">تاریخ انقضا</dt>
                            <dd class="text-left text-slate-800 dark:text-slate-100">
                                @if(app()->getLocale() == 'fa')
                                    {{ Verta($card->expiry_date) }}
                                @else
                                    -
                                @endif
                            </dd>
                        </div>
                    </dl>
                </article>
            @endforeach
        </div>

        <div class="mt-5 overflow-x-auto">
            {{ $giftCards->links() }}
        </div>
    </div>
@endsection
