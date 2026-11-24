@if (session('sweet-success'))
    <script>
        window.onload = function () {
            Swal.fire({
                icon: 'success',
                scrollbarPadding: false,
                customClass: {
                    popup: "dark:bg-slate-700 dark:text-white shadow-2xl",
                    confirmButton: "bg-blue-500",
                },
                text: '{{ session('sweet-success') }}',
                confirmButtonText: '@lang('ui.confirm')',
                showCloseButton: true
            })
        }
    </script>
@endif

@if (session('sweet-info'))
    <script>
        window.onload = function () {
            Swal.fire({
                icon: 'info',
                scrollbarPadding: false,
                customClass: {
                    popup: "dark:bg-slate-700 dark:text-white shadow-2xl",
                    confirmButton: "bg-blue-500",
                },
                text: '{{ session('sweet-info') }}',
                confirmButtonText: '@lang('ui.confirm')',
                showCloseButton: true
            })
        }
    </script>
@endif

@if (session('sweet-error'))
    <script>
        window.onload = function () {
            Swal.fire({
                icon: 'error',
                scrollbarPadding: false,
                customClass: {
                    popup: "dark:bg-slate-700 dark:text-white shadow-2xl",
                    confirmButton: "bg-blue-500",
                },
                text: '{{ session('sweet-error') }}',
                confirmButtonText: '@lang('ui.confirm')',
                showCloseButton: true
            })
        }
    </script>
@endif

@if (session('alert'))
    <div
        class="font-medium bg-green-500/10 dark:bg-green-500/40 text-green-500 dark:text-white px-2 mb-4 md:mb-6 text-center py-4 rounded-2xl text-sm animate__animated animate__backInDown">
        <svg xmlns="http://www.w3.org/2000/svg"
             class="size-6 inline stroke-current " fill="none"
             viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span>{{ session('alert') }}</span>
    </div>
@endif

@if (session('error'))
    <div
        class="bg-rose-500 text-white px-2 mb-4 md:mb-6 text-center py-4 rounded-2xl dark:bg-rose-500  text-sm animate__animated animate__backInDown"
    ">
    <svg xmlns="http://www.w3.org/2000/svg"
         class="size-6 inline stroke-current " fill="none"
         viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round"
              d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0M3.124 7.5A8.969 8.969 0 015.292 3m13.416 0a8.969 8.969 0 012.168 4.5"/>
    </svg>
    <span>{{ session('error') }}</span>
    </div>
@endif

@if (!str_contains(request()->getRequestUri(), 'settings') && $errors->any() && !($fields ?? null))
    <div
        class="bg-rose-500 text-white px-2 mb-4 md:mb-6 text-center py-4 rounded-2xl dark:bg-rose-500  text-sm animate__animated animate__backInDown">
        <svg xmlns="http://www.w3.org/2000/svg"
             class="size-6 inline stroke-current " fill="none"
             viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0M3.124 7.5A8.969 8.969 0 015.292 3m13.416 0a8.969 8.969 0 012.168 4.5"/>
        </svg>
        <hr class="my-2 border-red-500">
        <ul>
            @foreach ($errors->all() as $error)
                <li class="mb-1">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
