@extends('listing::layouts.master')
@section('dashboard_content')
    <script>
        document.querySelector('#side_tools').classList.add('bg-blue-100', 'dark:bg-blue-800');
        document.querySelector('#side_tools').classList.remove('hover:bg-slate-200', 'dark:hover:bg-gray-800');
        document.querySelector('#side_tools svg').classList.remove('text-s');
    </script>
    <div class="flex flex-col flex-1">
        <div class="overflow-x-full">
            <div class=" inline-block min-w-full text-blue-500 ">
                <div class="my-1 hidden md:block" style="direction: ltr">{{ $call->links() }}</div>
                <div class="overflow-hidden rounded-t-2xl">

                    <table class="min-w-full">
                        <thead class="border-b bg-slate-200 dark:bg-slate-900">
                        <tr class=" dark:bg-gray-800">
                            <th scope="col"
                                class="text-sm font-medium text-neutral-900 dark:text-white md:px-6 py-4 text-right w-2 hidden md:inline-block">
                                #
                            </th>
                            @if (request()->user()->is_admin())
                                <th scope="col"
                                    class="text-sm font-medium text-neutral-900 dark:text-white px-2 md:px-6 py-4 text-right">
                                    @lang('user.phone')
                                </th>
                            @endif
                            <th scope="col"
                                class="text-sm font-medium text-neutral-900 dark:text-white md:px-6 py-4 text-right hidden md:inline-block ">
                                @lang('ui.link')
                            </th>
                            @if (request()->user()->is_admin())
                                <th scope="col"
                                    class="text-sm font-medium text-neutral-900 dark:text-white md:px-6 py-4 text-right hidden md:inline-block">
                                    @lang('ui.ip_address')
                                </th>
                            @endif
                            <th scope="col"
                                class="text-sm font-medium text-neutral-900 dark:text-white md:px-6 py-4 text-right">
                                @lang('ui.date')
                            </th>

                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($call as $log)
                            <tr class="bg-white border-b transition duration-300 ease-in-out hover:bg-slate-100 dark:bg-slate-700">
                                <td
                                    class="md:px-6 py-4 whitespace-nowrap text-sm font-medium text-neutral-900 hidden md:inline-block dark:text-white">
                                    {{ $loop->iteration }}</td>
                                @if (request()->user()->is_admin())
                                    <td style="direction: ltr"
                                        class=" text-sm text-blue-800 px-2 md:px-6 py-4 whitespace-nowrap text-right dark:text-white">
                                        {{ $log->number }}
                                    </td>
                                @endif
                                <td
                                    class="text-sm text-neutral-900 font-light md:px-6 py-4 whitespace-nowrap text-right hidden md:inline-block dark:text-white">
                                    @if ($log->refferlink)
                                        <a target="_blank" href="{{ $log->refferlink }}">@lang('ui.view')</a>
                                    @endif
                                </td>
                                @if (request()->user()->is_admin())
                                    <td
                                        class="text-sm text-neutral-900 font-light md:px-6 py-4 whitespace-nowrap text-right hidden md:inline-block dark:text-white">
                                        {{ $log->ip }}
                                    </td>
                                @endif
                                <td style="direction: ltr"
                                    class=" text-sm text-neutral-900 font-light md:px-6 py-4 whitespace-nowrap text-right  dark:text-white">
                                    {{ Verta($log->created_at) }}
                                </td>

                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    <div class="my-2" style="direction: ltr">{{ $call->links() }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection
