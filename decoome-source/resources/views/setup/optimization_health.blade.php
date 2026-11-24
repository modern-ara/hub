@extends('layout')

@section('dashboard_content')
    <style>
        @keyframes health-progress-fill {
            from {
                width: 0;
            }
            to {
                width: var(--health-score);
            }
        }

        .health-progress-fill {
            width: 0;
            animation: health-progress-fill 900ms ease-out forwards;
        }

        @media (prefers-reduced-motion: reduce) {
            .health-progress-fill {
                width: var(--health-score);
                animation: none;
            }
        }
    </style>

    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
        <h1 class="text-base font-semibold text-slate-900 dark:text-white">بهینه سازی و سلامت</h1>
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
            وضعیت قابلیت‌های مؤثر بر عملکرد سرور
        </p>
        <div
            class="mt-4 rounded-xl border border-blue-200 bg-blue-50 p-3 text-xs leading-6 text-blue-800 dark:border-blue-900 dark:bg-blue-950/30 dark:text-blue-300">
            فعال بودن تمام موارد اجباری نیست؛ اما استفاده از امکانات پیشرفته باعث بهبود عملکرد و سرعت وب‌سایت می‌شود.
        </div>

        <div class="mt-4 grid grid-cols-1 gap-3 md:grid-cols-2">
            @foreach([
                ['label' => 'امتیاز بهینه‌سازی', 'score' => $optimizationScore, 'color' => 'bg-blue-500', 'type' => 'optimization'],
                ['label' => 'امتیاز امنیت', 'score' => $securityScore, 'color' => 'bg-green-500', 'type' => 'security'],
            ] as $scoreItem)
                <div class="rounded-xl border border-slate-200 p-3 dark:border-slate-700">
                    <div class="mb-2 flex items-center justify-between text-xs text-slate-600 dark:text-slate-300">
                        <span class="inline-flex items-center gap-2">
                            @if($scoreItem['type'] === 'optimization')
                                <svg class="size-5 text-blue-500" viewBox="0 0 24 24" fill="none"
                                     xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor"><g id="SVGRepo_bgCarrier"
                                                                                                 stroke-width="0"></g><g
                                        id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g
                                        id="SVGRepo_iconCarrier"> <path
                                            d="M6.34315 17.6569C5.22433 16.538 4.4624 15.1126 4.15372 13.5607C3.84504 12.0089 4.00346 10.4003 4.60896 8.93853C5.21446 7.47672 6.23984 6.22729 7.55544 5.34824C8.87103 4.46919 10.4177 4 12 4C13.5823 4 15.129 4.46919 16.4446 5.34824C17.7602 6.22729 18.7855 7.47672 19.391 8.93853C19.9965 10.4003 20.155 12.0089 19.8463 13.5607C19.5376 15.1126 18.7757 16.538 17.6569 17.6569"
                                            stroke="CurrentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"></path> <path d="M12 12L16 10" stroke="CurrentColor"
                                                                                  stroke-width="2"
                                                                                  stroke-linecap="round"
                                                                                  stroke-linejoin="round"></path> </g></svg>
                            @else
                                <svg class="size-5 text-green-500" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                          d="M12 3 5 6v5c0 4.6 2.9 8.7 7 10 4.1-1.3 7-5.4 7-10V6l-7-3Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                          d="m9 12 2 2 4-4"/>
                                </svg>
                            @endif
                            <span>{{ $scoreItem['label'] }}</span>
                        </span>
                        <span class="font-semibold" dir="ltr">{{ $scoreItem['score'] }}%</span>
                    </div>
                    <div class="h-2 w-full overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700"
                         role="progressbar"
                         aria-label="{{ $scoreItem['label'] }}"
                         aria-valuemin="0"
                         aria-valuemax="100"
                         aria-valuenow="{{ $scoreItem['score'] }}">
                        <div class="health-progress-fill h-full rounded-full {{ $scoreItem['color'] }}"
                             style="--health-score: {{ $scoreItem['score'] }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700">
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-right" dir="rtl">
                    <thead class="bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-medium">قابلیت</th>
                        <th scope="col" class="px-4 py-3 font-medium">جزئیات</th>
                        <th scope="col" class="px-4 py-3 text-center font-medium">قابل فعال‌سازی در هاست اشتراکی</th>
                        <th scope="col" class="px-4 py-3 text-center font-medium">وضعیت</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @foreach($checks as $check)
                        <tr class="text-slate-700 dark:text-slate-200">
                            <th scope="row" class="px-4 py-3 font-medium text-right" dir="auto">
                                {{ $check['name'] }}
                            </th>
                            <td class="px-4 py-3 text-right text-slate-500 dark:text-slate-400" dir="auto">
                                {{ $check['detail'] ?? '—' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($check['shared_hosting'])
                                    <span class="text-green-600 dark:text-green-400">بله</span>
                                @else
                                    <span class="text-rose-600 dark:text-rose-400">خیر</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($check['enabled'])
                                    <span class="inline-flex items-center gap-2 text-green-600 dark:text-green-400">
                                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                             aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M5 13l4 4L19 7"/>
                                        </svg>
                                        <span>فعال</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-2 text-rose-600 dark:text-rose-400">
                                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                             aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                        <span>غیرفعال</span>
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
